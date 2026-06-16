<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OwnerProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::readyMade()->latest();

        // Search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by theme
        if ($request->filled('theme')) {
            $query->where('theme', $request->theme);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $products = $query->paginate(15);
        $themes = \App\Models\CustomElement::where('type', 'theme')->active()->get();

        return view('owner.products.index', compact('products', 'themes'));
    }

    public function create()
    {
        $themes = \App\Models\CustomElement::where('type', 'theme')->active()->get();
        $sizes = \App\Models\CustomElement::where('type', 'size')->active()->get();
        $flowers = \App\Models\CustomElement::where('type', 'flower')->active()->get();
        $colors = \App\Models\CustomElement::where('type', 'color')->active()->get();
        $papers = \App\Models\CustomElement::where('type', 'paper')->active()->get();
        
        return view('owner.products.create', compact('themes', 'sizes', 'flowers', 'colors', 'papers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'theme' => 'required|string',
            'price' => 'required|numeric|min:0',
            'size' => 'required|string',
            'flower_type' => 'required|array',
            'flower_type.*' => 'string',
            'color' => 'required|array',
            'color.*' => 'string',
            'paper_type' => 'nullable|string',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        // Pre-process flower_type and color arrays to strings
        if (isset($validated['flower_type']) && is_array($validated['flower_type'])) {
            $validated['flower_type'] = implode(', ', $validated['flower_type']);
        }
        if (isset($validated['color']) && is_array($validated['color'])) {
            $validated['color'] = implode(', ', $validated['color']);
        }

        $validated['category'] = 'ready_made';
        $validated['slug'] = Str::slug($validated['name']) . '-' . time();
        $validated['is_active'] = true;
        $validated['stock_status'] = $validated['stock_quantity'] > 0 ? 'in_stock' : 'out_of_stock';

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('products'), $filename);
            $validated['image_path'] = 'products/' . $filename;
        }

        Product::create($validated);

        return redirect()->route('owner.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $themes = \App\Models\CustomElement::where('type', 'theme')->active()->get();
        $sizes = \App\Models\CustomElement::where('type', 'size')->active()->get();
        $flowers = \App\Models\CustomElement::where('type', 'flower')->active()->get();
        $colors = \App\Models\CustomElement::where('type', 'color')->active()->get();
        $papers = \App\Models\CustomElement::where('type', 'paper')->active()->get();
        
        return view('owner.products.edit', compact('product', 'themes', 'sizes', 'flowers', 'colors', 'papers'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'theme' => 'required|string',
            'price' => 'required|numeric|min:0',
            'size' => 'required|string',
            'flower_type' => 'required|array',
            'flower_type.*' => 'string',
            'color' => 'required|array',
            'color.*' => 'string',
            'paper_type' => 'nullable|string',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $validated['stock_status'] = $validated['stock_quantity'] > 0 ? 'in_stock' : 'out_of_stock';
        
        // Pre-process flower_type and color arrays to strings
        if (isset($validated['flower_type']) && is_array($validated['flower_type'])) {
            $validated['flower_type'] = implode(', ', $validated['flower_type']);
        }
        if (isset($validated['color']) && is_array($validated['color'])) {
            $validated['color'] = implode(', ', $validated['color']);
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('products'), $filename);
            $validated['image_path'] = 'products/' . $filename;
        }

        $product->update($validated);

        return redirect()->route('owner.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('owner.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    public function toggleActive(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);

        $status = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Produk berhasil {$status}!");
    }
}
