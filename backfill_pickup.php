<?php

use Illuminate\Support\Facades\Route;
use App\Models\Order;
use App\Models\Notification;

Route::get('/backfill-pickup-notifications', function () {
    $notificationService = app(\App\Services\NotificationService::class);
    
    // Get all completed orders
    $completedOrders = Order::where('status', 'completed')
        ->with('user')
        ->get();
    
    $created = 0;
    
    foreach ($completedOrders as $order) {
        // Check if pickup notification already exists for this order
        $exists = Notification::where('order_id', $order->id)
            ->where('type', 'order_picked_up')
            ->exists();
        
        if (!$exists) {
            // Create notification for customer and florists
            $notificationService->notifyOrderPickedUp($order);
            $created++;
        }
    }
    
    return "Backfill selesai! {$created} order completed sudah ditambahkan notifikasi 'Pesanan Sudah Diambil'.";
});
