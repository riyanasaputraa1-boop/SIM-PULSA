<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProviderController extends Controller
{
    /**
     * Display a listing of providers.
     */
    public function index()
    {
        $providers = Provider::withCount('products')->latest()->get();

        return view('admin.providers.index', compact('providers'));
    }

    /**
     * Show the form for creating a new provider.
     */
    public function create()
    {
        return view('admin.providers.create');
    }

    /**
     * Store a newly created provider.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:providers,name',
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('providers', 'public');
        }

        Provider::create($validated);

        return redirect()->route('admin.providers.index')
            ->with('success', 'Provider berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified provider.
     */
    public function edit(Provider $provider)
    {
        return view('admin.providers.edit', compact('provider'));
    }

    /**
     * Update the specified provider.
     */
    public function update(Request $request, Provider $provider)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:providers,name,' . $provider->id,
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($provider->logo) {
                Storage::disk('public')->delete($provider->logo);
            }
            $validated['logo'] = $request->file('logo')->store('providers', 'public');
        }

        $provider->update($validated);

        return redirect()->route('admin.providers.index')
            ->with('success', 'Provider berhasil diperbarui!');
    }

    /**
     * Remove the specified provider.
     */
    public function destroy(Provider $provider)
    {
        if ($provider->logo) {
            Storage::disk('public')->delete($provider->logo);
        }

        $provider->delete();

        return redirect()->route('admin.providers.index')
            ->with('success', 'Provider berhasil dihapus!');
    }
}
