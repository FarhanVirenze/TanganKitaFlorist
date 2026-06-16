<?php

namespace App\Http\Controllers;

use App\Models\CustomElement;
use Illuminate\Http\Request;

class OwnerCustomElementController extends Controller
{
    public function index()
    {
        $elements = CustomElement::with('colors')->latest()->get()->groupBy('type');
        $types = CustomElement::types();
        $availableColors = CustomElement::where('type', 'color')->get();

        return view('owner.custom-elements.index', compact('elements', 'types', 'availableColors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:flower,color,size,paper,theme',
            'name' => 'required|string|max:255',
            'price_modifier' => 'nullable|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $validated['is_active'] = true;
        $validated['price_modifier'] = $validated['price_modifier'] ?? 0;

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('elements'), $filename);
            $validated['image_path'] = 'elements/' . $filename;
        }

        $element = CustomElement::create($validated);

        if ($validated['type'] === 'flower' && $request->has('colors')) {
            $element->colors()->sync($request->input('colors'));
        }

        // Sync product stocks if this element is already in use (though store is for new elements)
        \App\Models\Product::syncAllRelatedStock($element->name);

        // Redirect back to referrer or catalog
        $redirect = $request->input('redirect');
        
        if ($redirect === 'catalog' || str_contains($request->header('referer'), 'owner/catalog')) {
            return redirect()->route('owner.catalog.index')
                ->with('success', 'Elemen berhasil ditambahkan!');
        }
        
        return redirect()->route('owner.custom-elements.index')
            ->with('success', 'Elemen berhasil ditambahkan!');
    }

    public function update(Request $request, CustomElement $element)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price_modifier' => 'nullable|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $validated['price_modifier'] = $validated['price_modifier'] ?? 0;

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('elements'), $filename);
            $validated['image_path'] = 'elements/' . $filename;
        }

        $element->update($validated);

        if ($element->type === 'flower') {
            $element->colors()->sync($request->input('colors', []));
        }

        // Sync all products using this element
        \App\Models\Product::syncAllRelatedStock($element->name);

        // Redirect back to referrer or catalog
        if (str_contains($request->header('referer'), 'catalog')) {
            return redirect()->route('owner.catalog.index')
                ->with('success', 'Elemen berhasil diperbarui!');
        }

        return redirect()->route('owner.custom-elements.index')
            ->with('success', 'Elemen berhasil diperbarui!');
    }

    public function destroy(CustomElement $element)
    {
        $name = $element->name;
        $element->delete();

        // Sync products (they will now show 0 or default stock for this component if not found)
        \App\Models\Product::syncAllRelatedStock($name);

        return redirect()->route('owner.custom-elements.index')
            ->with('success', 'Elemen berhasil dihapus!');
    }
}
