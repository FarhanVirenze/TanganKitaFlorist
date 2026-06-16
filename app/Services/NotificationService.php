<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Order;

class NotificationService
{
    /**
     * Create a notification for a specific user.
     */
    public function create($userId, $type, $title, $message, $orderId = null, $relatedData = null)
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'order_id' => $orderId,
            'related_data' => $relatedData,
        ]);
    }

    /**
     * Notify all florists.
     */
    public function notifyFlorists($type, $title, $message, $orderId = null, $relatedData = null)
    {
        $florists = User::where('role', 'florist')->get();
        foreach ($florists as $florist) {
            $this->create($florist->id, $type, $title, $message, $orderId, $relatedData);
        }
    }

    /**
     * Notify the owner.
     */
    public function notifyOwner($type, $title, $message, $orderId = null, $relatedData = null)
    {
        $owners = User::where('role', 'owner')->get();
        foreach ($owners as $owner) {
            $this->create($owner->id, $type, $title, $message, $orderId, $relatedData);
        }
    }

    /**
     * Notify a specific customer about their order status change.
     */
    public function notifyOrderStatusChange(Order $order)
    {
        $statusMap = [
            'pending' => 'Menunggu diproses',
            'processing' => 'Sedang diproses',
            'ready' => 'Siap diambil',
            'ready_to_pickup' => 'Siap diambil',
            'completed' => 'Pesanan selesai',
            'cancelled' => 'Pesanan dibatalkan',
        ];

        $statusText = $statusMap[$order->status] ?? ucfirst($order->status);
        $orderNumber = '#' . ltrim($order->order_number, '#');
        $title = "Update Pesanan {$orderNumber}";
        $message = "Status pesanan {$orderNumber} telah berubah menjadi: {$statusText}.";

        // Notify customer
        $this->create($order->user_id, 'status_changed', $title, $message, $order->id);
        
        // ALSO notify florists
        $this->notifyFlorists('status_changed', $title, $message, $order->id);
        
        // If status is completed, also send pickup confirmation notification
        if ($order->status === 'completed') {
            $this->notifyOrderPickedUp($order);
        }
    }

    /**
     * Notify about order pickup completion (Customer & Florists).
     */
    public function notifyOrderPickedUp(Order $order)
    {
        $orderNumber = '#' . ltrim($order->order_number, '#');
        
        // Notify customer
        $customerTitle = "Pesanan {$orderNumber} Sudah Diambil";
        $customerMessage = "Terima kasih telah mengambil pesanan Anda! Pesanan {$orderNumber} telah selesai!";
        $this->create($order->user_id, 'order_picked_up', $customerTitle, $customerMessage, $order->id);
        
        // Notify florists
        $floristTitle = "Pesanan {$orderNumber} Diambil Customer";
        $floristMessage = "Customer {$order->user->name} telah mengambil pesanan {$orderNumber}. Pesanan selesai!";
        $this->notifyFlorists('order_picked_up', $floristTitle, $floristMessage, $order->id);
    }

    /**
     * Notify about payment received (Customer & Florists).
     */
    public function notifyPaymentReceived(Order $order)
    {
        $orderNumber = '#' . ltrim($order->order_number, '#');
        $title = "Pembayaran Diterima {$orderNumber}";
        $message = "Pembayaran untuk pesanan {$orderNumber} telah berhasil dikonfirmasi.";

        // Notify customer
        $this->create($order->user_id, 'payment_received', $title, $message, $order->id);
        
        // Notify florists
        $floristMessage = "Pembayaran diterima untuk pesanan {$orderNumber} dari {$order->user->name}.";
        $this->notifyFlorists('payment_received', $title, $floristMessage, $order->id);
    }

    /**
     * Check stock levels for items in the order and notify if low.
     */
    public function checkLowStock(Order $order)
    {
        $threshold = 5;
        $order->load('orderItems.product');

        foreach ($order->orderItems as $item) {
            if ($item->product && $item->product->stock_quantity !== null && $item->product->stock_quantity < $threshold) {
                $title = "Stok Menipis: {$item->product->name}";
                $message = "Stok untuk produk {$item->product->name} tersisa {$item->product->stock_quantity} unit. Segera restock!";
                $this->notifyFlorists('stock_low', $title, $message, null, ['product_id' => $item->product->id]);
            }
            
            if ($item->custom_details) {
                $details = $item->custom_details;
                $elementIds = array_merge(
                    $details['flower_ids'] ?? [],
                    $details['color_ids'] ?? [],
                    [$details['paper_id'] ?? null]
                );

                foreach (array_filter($elementIds) as $id) {
                    $element = \App\Models\CustomElement::find($id);
                    if ($element && $element->stock_quantity !== null && $element->stock_quantity < $threshold) {
                        $title = "Stok Bahan Menipis: {$element->name}";
                        $message = "Stok untuk bahan {$element->name} tersisa {$element->stock_quantity} unit. Segera restock!";
                        $this->notifyFlorists('stock_low', $title, $message, null, ['element_id' => $element->id]);
                    }
                }
            }
        }
    }

    /**
     * Notify florists about a new order.
     */
    public function notifyNewOrder(Order $order)
    {
        $orderNumber = '#' . ltrim($order->order_number, '#');

        // Notify Customer
        $customerTitle = "Pesanan Berhasil Dibuat {$orderNumber}";
        $customerMessage = "Pesanan Anda {$orderNumber} telah berhasil dibuat. Terima kasih telah berbelanja!";
        $this->create($order->user_id, 'new_order', $customerTitle, $customerMessage, $order->id);
        
        // Notify Florists
        $title = "Pesanan Baru {$orderNumber}";
        $message = "Ada pesanan baru dari {$order->user->name} yang perlu diproses.";
        
        return $this->notifyFlorists('new_order', $title, $message, $order->id);
    }

    /**
     * Check all orders for deadline reminders (6 hours before and overdue).
     */
    public function checkOrderDeadlines()
    {
        $now = now();
        
        // Get orders that are pending or processing (not completed/ready)
        $orders = Order::whereIn('status', ['pending', 'processing'])
            ->whereNotNull('pickup_date')
            ->with('user')
            ->get();

        foreach ($orders as $order) {
            // Calculate deadline (1 day before pickup for custom, same day for ready-made)
            if ($order->type === 'custom') {
                $deadline = $order->pickup_date->copy()->subDay()->setTimeFrom($order->created_at);
            } else {
                $deadline = $order->pickup_date->copy()->setTimeFrom($order->created_at);
            }

            $hoursUntilDeadline = (int)round($now->diffInHours($deadline, false));

            // Check if already notified (avoid duplicate notifications)
            $existingReminder = Notification::where('order_id', $order->id)
                ->where('type', 'deadline_reminder')
                ->where('created_at', '>=', $now->copy()->subHours(5))
                ->exists();

            $existingOverdue = Notification::where('order_id', $order->id)
                ->where('type', 'deadline_overdue')
                ->where('created_at', '>=', $now->copy()->subHours(12))
                ->exists();

            // Notify 6 hours before deadline
            if ($hoursUntilDeadline <= 6 && $hoursUntilDeadline > 0 && !$existingReminder) {
                $this->notifyDeadlineReminder($order, $hoursUntilDeadline);
            }

            // Notify if deadline has passed
            if ($hoursUntilDeadline <= 0 && !$existingOverdue) {
                $this->notifyDeadlineOverdue($order);
            }
        }
    }

    /**
     * Notify florists about approaching deadline (6 hours).
     */
    public function notifyDeadlineReminder(Order $order, $hoursRemaining)
    {
        $orderNumber = '#' . ltrim($order->order_number, '#');
        $hours = intval(round($hoursRemaining));
        $title = "⏰ Deadline {$hours} Jam Lagi: {$orderNumber}";
        $message = "Pesanan {$orderNumber} dari {$order->user->name} harus selesai dalam {$hours} jam! Status saat ini: " . ucfirst(str_replace('_', ' ', $order->status)) . ".";
        
        $this->notifyFlorists('deadline_reminder', $title, $message, $order->id);
    }

    /**
     * Notify florists about overdue orders.
     */
    public function notifyDeadlineOverdue(Order $order)
    {
        $orderNumber = '#' . ltrim($order->order_number, '#');
        $title = "⚠️ DEADLINE TERLEWAT: {$orderNumber}";
        $message = "Pesanan {$orderNumber} dari {$order->user->name} sudah MELEWATI deadline! Status masih: " . ucfirst(str_replace('_', ' ', $order->status)) . ". Segera selesaikan!";
        
        $this->notifyFlorists('deadline_overdue', $title, $message, $order->id);
    }
}
