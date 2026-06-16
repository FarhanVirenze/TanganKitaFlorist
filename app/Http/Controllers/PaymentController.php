<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

use App\Services\NotificationService;

class PaymentController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function show(Order $order)
    {
        return view('payment.show', compact('order'));
    }

    public function process(Request $request, Order $order)
    {
        $order->update([
            'payment_method' => $request->payment_method,
            'status' => 'pending',
        ]);

        // Notify florists about the new order (created first, appears second in list)
        $this->notificationService->notifyNewOrder($order);
        
        // Notify florists and customer about payment confirmation (created second, appears first in list)
        $this->notificationService->notifyPaymentReceived($order);


        return redirect()->route('orders.invoice', $order)
            ->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }
}
