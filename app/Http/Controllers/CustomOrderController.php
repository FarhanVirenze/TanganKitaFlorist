<?php

namespace App\Http\Controllers;

use App\Models\CustomElement;
use Illuminate\Http\Request;

class CustomOrderController extends Controller
{
    public function create()
    {
        $flowers = CustomElement::where('type', 'flower')->where('is_active', true)->with('colors')->get();
        $papers = CustomElement::where('type', 'paper')->where('is_active', true)->get();
        $colors = CustomElement::where('type', 'color')->where('is_active', true)->get();
        $sizes = CustomElement::where('type', 'size')->where('is_active', true)->get();

        return view('custom.create', compact('flowers', 'papers', 'colors', 'sizes'));
    }
}
