<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Provider;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of products with search and pagination.
     */
    public function index(Request $request)
    {
        $query = Product::with('provider');

        // Search by name, provider name, or type
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhereHas('provider', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by type
        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        // Filter by provider
        if ($providerId = $request->input('provider_id')) {
            $query->where('provider_id', $providerId);
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $providers = Provider::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'providers'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $providers = Provider::orderBy('name')->get();

        return view('admin.products.create', compact('providers'));
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:pulsa,data',
            'nominal' => 'required|integer|min:1',
            'price' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $providers = Provider::orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'providers'));
    }

    /**
     * Update the specified product.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:pulsa,data',
            'nominal' => 'required|integer|min:1',
            'price' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
