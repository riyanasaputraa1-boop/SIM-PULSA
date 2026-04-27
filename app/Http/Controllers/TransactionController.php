<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Tampilkan riwayat transaksi.
     * Admin: semua transaksi + filter status & tanggal.
     * User: hanya transaksi miliknya.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $query = Transaction::with(['product.provider', 'user'])->latest();

        // User hanya melihat transaksinya sendiri
        if (!$isAdmin) {
            $query->where('user_id', $user->id);
        }

        // Filter status (admin & user)
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Filter tanggal (admin)
        if ($isAdmin) {
            if ($date = $request->input('date')) {
                $query->whereDate('created_at', $date);
            }
            // Search by user name or phone
            if ($search = $request->input('search')) {
                $query->where(function ($q) use ($search) {
                    $q->where('customer_phone', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($q2) use ($search) {
                          $q2->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('product', function ($q2) use ($search) {
                          $q2->where('name', 'like', "%{$search}%");
                      });
                });
            }
        }

        $transactions = $query->paginate(15)->withQueryString();

        // Statistik ringkasan untuk admin
        $stats = null;
        if ($isAdmin) {
            $statsQuery = Transaction::query();
            if ($date = $request->input('date')) {
                $statsQuery->whereDate('created_at', $date);
            }

            $stats = [
                'total' => (clone $statsQuery)->count(),
                'success' => (clone $statsQuery)->where('status', 'success')->count(),
                'pending' => (clone $statsQuery)->where('status', 'pending')->count(),
                'failed' => (clone $statsQuery)->where('status', 'failed')->count(),
                'revenue' => (clone $statsQuery)->where('status', 'success')->sum('total_price'),
            ];
        }

        return view('transactions.index', compact('transactions', 'isAdmin', 'stats'));
    }

    /**
     * Tampilkan form pembelian untuk produk tertentu.
     */
    public function create(Product $product)
    {
        // Pastikan produk masih aktif
        if (!$product->is_active) {
            return redirect()->route('dashboard')
                ->with('error', 'Produk tidak tersedia.');
        }

        $product->load('provider');

        return view('transactions.create', compact('product'));
    }

    /**
     * Proses pembelian menggunakan Database Transaction.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_phone' => 'required|string|regex:/^[0-9]{10,15}$/',
            'payment_method' => 'required|string|in:QRIS',
        ], [
            'customer_phone.regex' => 'Nomor HP harus berupa angka 10-15 digit.',
            'customer_phone.required' => 'Nomor HP tujuan wajib diisi.',
            'payment_method.required' => 'Silakan pilih metode pembayaran.',
            'payment_method.in' => 'Pilihan metode pembayaran tidak valid.',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // Pastikan produk masih aktif
        if (!$product->is_active) {
            return back()->with('error', 'Produk tidak tersedia.');
        }

        try {
            DB::beginTransaction();

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'customer_phone' => $validated['customer_phone'],
                'payment_method' => $validated['payment_method'],
                'status' => 'pending',
                'total_price' => $product->price,
            ]);

            DB::commit();

            return redirect()->route('transactions.qris', $transaction)
                ->with('success', 'Transaksi dibuat. Silakan selesaikan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memproses transaksi. Silakan coba lagi.');
        }
    }

    /**
     * Tampilkan detail transaksi.
     * Admin bisa lihat semua, User hanya miliknya.
     */
    public function show(Transaction $transaction)
    {
        $user = Auth::user();

        if (!$user->isAdmin() && $transaction->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
        }

        $transaction->load('product.provider', 'user');

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Tampilkan antarmuka pemindaian QRIS (3 menit hitung mundur).
     */
    public function qris(Transaction $transaction)
    {
        $user = Auth::user();

        // Hanya pembeli yang boleh melihat halaman pembayarannya
        if ($transaction->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke pembayaran transaksi ini.');
        }

        // Kalau transaksi tak lagi pending, jangan tampilkan panel bayar
        if ($transaction->status !== 'pending') {
            return redirect()->route('transactions.show', $transaction)
                ->with('info', 'Transaksi ini sudah bukan berstatus pending.');
        }

        $transaction->load('product.provider');
        return view('transactions.qris', compact('transaction'));
    }

    /**
     * Admin: Update status transaksi (pending → success / failed).
     */
    public function updateStatus(Request $request, Transaction $transaction)
    {
        // Hanya admin yang bisa mengubah status
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:success,failed',
        ]);

        try {
            DB::beginTransaction();

            $transaction->update([
                'status' => $validated['status'],
            ]);

            DB::commit();

            $statusLabel = $validated['status'] === 'success' ? 'Sukses' : 'Gagal';

            return back()->with('success', "Status transaksi #{$transaction->id} diubah menjadi {$statusLabel}.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengubah status transaksi.');
        }
    }
}
