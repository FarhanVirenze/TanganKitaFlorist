<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\CustomElement;
use Illuminate\Http\Request;

class OwnerCatalogController extends Controller
{
    public function index()
    {
        // Get statistics
        $stats = [
            'total_elements' => CustomElement::count(),
            'flowers' => CustomElement::where('type', 'flower')->count(),
            'colors' => CustomElement::where('type', 'color')->count(),
            'sizes' => CustomElement::where('type', 'size')->count(),
            'themes' => CustomElement::where('type', 'theme')->count(),
        ];

        // Get elements by type
        $flowers = CustomElement::where('type', 'flower')->with('colors')->get();
        $colors = CustomElement::where('type', 'color')->get();
        $sizes = CustomElement::where('type', 'size')->get();
        $papers = CustomElement::where('type', 'paper')->get();
        $themes = CustomElement::where('type', 'theme')->get();

        return view('owner.catalog.index', compact('stats', 'flowers', 'colors', 'sizes', 'papers', 'themes'));
    }

    public function exportData()
    {
        // TODO: Implement export functionality
        return back()->with('info', 'Export functionality coming soon');
    }
}
