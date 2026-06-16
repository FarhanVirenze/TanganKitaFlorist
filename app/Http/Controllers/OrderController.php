<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->orders()->latest();

        // Stats
        $stats = [
            'all' => Auth::user()->orders()->count(),
            'pending' => Auth::user()->orders()->where('status', 'pending')->count(),
            'processing' => Auth::user()->orders()->where('status', 'processing')->count(),
            'ready' => Auth::user()->orders()->where('status', 'ready_to_pickup')->count(),
            'completed' => Auth::user()->orders()->where('status', 'completed')->count(),
        ];

        // Filtering
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
             $query->whereBetween('created_at', [
                 $request->start_date . ' 00:00:00', 
                 $request->end_date . ' 23:59:59'
             ]);
        }

        $orders = $query->get();

        return view('orders.index', compact('orders', 'stats'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        return view('orders.show', compact('order'));
    }

    public function status(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        return view('orders.status', compact('order'));
    }

    public function invoice(Order $order)
    {
        $user = Auth::user();
        if ($order->user_id !== $user->id && !$user->hasAnyRole(['owner', 'florist'])) {
            abort(403);
        }
        $order->load(['user', 'orderItems.product']);
        return view('orders.invoice', compact('order'));
    }
}
