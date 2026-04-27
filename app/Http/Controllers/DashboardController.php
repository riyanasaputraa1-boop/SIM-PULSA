<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Provider;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard berdasarkan role user.
     * Admin: statistik penjualan.
     * User: katalog produk pulsa & data.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        return $this->userDashboard();
    }

    /**
     * Dashboard Admin (Penjual): statistik penjualan.
     */
    private function adminDashboard()
    {
        $totalRevenue = Transaction::where('status', 'success')->sum('total_price');
        $activeProducts = Product::where('is_active', true)->count();
        $successTransactions = Transaction::where('status', 'success')->count();
        $pendingTransactions = Transaction::where('status', 'pending')->count();
        $failedTransactions = Transaction::where('status', 'failed')->count();
        $totalTransactions = Transaction::count();

        // 5 transaksi terbaru
        $recentTransactions = Transaction::with(['user', 'product.provider'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalRevenue',
            'activeProducts',
            'successTransactions',
            'pendingTransactions',
            'failedTransactions',
            'totalTransactions',
            'recentTransactions'
        ));
    }

    /**
     * Dashboard User (Pembeli): Grid katalog Provider.
     */
    private function userDashboard()
    {
        $type = request('type', 'pulsa');

        $providers = Provider::whereHas('products', function ($query) use ($type) {
            $query->where('is_active', true)->where('type', $type);
        })->withCount(['products' => function ($query) use ($type) {
            $query->where('is_active', true)->where('type', $type);
        }])->get();

        return view('dashboard.user', compact('providers', 'type'));
    }

    /**
     * Tampilkan produk spesifik dari suatu Provider di User Dashboard.
     */
    public function showProducts(Request $request, Provider $provider)
    {
        $type = $request->input('type', 'pulsa');

        $products = Product::where('provider_id', $provider->id)
            ->where('is_active', true)
            ->where('type', $type)
            ->orderBy('nominal')
            ->get();

        return view('dashboard.show_products', compact('provider', 'products', 'type'));
    }
}
