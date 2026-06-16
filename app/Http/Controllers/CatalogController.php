<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('category', 'ready_made')
            ->active()
            ->inStock();

        if ($request->has('price_max') && $request->price_max != '') {
            $query->where('price', '<=', $request->price_max);
        }

        if ($request->has('theme') && $request->theme != '') {
            $query->where('theme', 'like', '%' . $request->theme . '%');
        }

        if ($request->has('sort')) {
            if ($request->sort == 'price_asc') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort == 'price_desc') {
                $query->orderBy('price', 'desc');
            }
        }

        $products = $query->get();

        $isFirstOrder = false;
        if (Auth::check()) {
            $isFirstOrder = !\App\Models\Order::where('user_id', Auth::id())->exists();
        }

        return view('catalog.index', compact('products', 'isFirstOrder'));
    }
}
