<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FloristSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('role', 'customer')->first();
        if (!$customer) return;

        $florist = User::where('role', 'florist')->first();
        if (!$florist) return;

        $products = Product::where('category', 'ready_made')->get();
        if ($products->isEmpty()) return;

        // --- Custom Orders ---
        
        // 1. Paid (Pending for Florist)
        $order1 = Order::create([
            'order_number' => 'CB-2025-051',
            'user_id' => $customer->id,
            'type' => 'custom',
            'total_price' => 200000,
            'status' => 'paid',
            'pickup_date' => now()->addDays(2),
            'notes' => 'Untuk pernikahan, warna matching dengan dress',
            'card_message' => 'Congratulations to our marriage',
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => null, // Purely custom
            'quantity' => 1,
            'price' => 200000,
            'custom_details' => [
                'flower' => 'Rose',
                'color' => 'Merah',
                'size' => 'Large',
                'cellophane' => 'Kraft Paper',
            ],
        ]);

        // 2. Processing
        $order2 = Order::create([
            'order_number' => 'CB-2025-050',
            'user_id' => $customer->id,
            'type' => 'custom',
            'total_price' => 83000,
            'status' => 'processing',
            'processing_at' => now()->subHours(12),
            'pickup_date' => now()->addDays(1),
            'notes' => 'Mohon buatkan buket untuk anniversary 5 tahun pernikahan. Dominasi warna putih dengan mawar. Terima kasih!',
            'card_message' => 'Congratulation to our 5th anniversary',
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => null,
            'quantity' => 1,
            'price' => 83000,
            'custom_details' => [
                'flower' => 'Lily',
                'color' => 'Putih',
                'size' => 'Medium',
                'cellophane' => 'Transparan',
            ],
        ]);

        // --- Ready Made Orders ---

        // 3. Ready to Pickup
        $order3 = Order::create([
            'order_number' => 'RM-2025-051',
            'user_id' => $customer->id,
            'type' => 'ready_made',
            'total_price' => 125000,
            'status' => 'ready',
            'processing_at' => now()->subDays(1),
            'ready_at' => now()->subHours(3),
            'pickup_date' => now(),
            'notes' => 'Siap diambil sore ini',
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $products->first()->id,
            'quantity' => 1,
            'price' => 125000,
        ]);

        // 4. Completed
        $order4 = Order::create([
            'order_number' => 'RM-2025-050',
            'user_id' => $customer->id,
            'type' => 'ready_made',
            'total_price' => 175000,
            'status' => 'completed',
            'processing_at' => now()->subDays(2),
            'ready_at' => now()->subDays(1),
            'completed_at' => now()->subHours(1),
            'pickup_date' => now()->subDays(1),
        ]);

        OrderItem::create([
            'order_id' => $order4->id,
            'product_id' => $products->last()->id,
            'quantity' => 1,
            'price' => 175000,
        ]);

        // --- Notifications ---

        Notification::create([
            'user_id' => $florist->id,
            'type' => 'payment_received',
            'title' => 'Pembayaran Diterima',
            'message' => 'Pesanan custom #CB-2025-051 senilai Rp 200.000 telah dibayar',
            'order_id' => $order1->id,
            'created_at' => now()->subDays(2),
        ]);

        Notification::create([
            'user_id' => $florist->id,
            'type' => 'new_order',
            'title' => 'Pesanan Baru',
            'message' => 'Pesanan custom #CB-2025-051 dari Haris Mudrik',
            'order_id' => $order1->id,
            'created_at' => now()->subMinutes(5),
        ]);

        Notification::create([
            'user_id' => $florist->id,
            'type' => 'status_changed',
            'title' => 'Pesanan Ready to Pick Up',
            'message' => '#RM-2025-051 bisa diambil hari ini 14:00 WIB',
            'order_id' => $order3->id,
            'created_at' => now()->subHours(3),
        ]);

        Notification::create([
            'user_id' => $florist->id,
            'type' => 'deadline_reminder',
            'title' => 'Reminder Deadline',
            'message' => 'Pesanan #CB-2025-050 deadline besok!',
            'order_id' => $order2->id,
            'created_at' => now()->subHours(8),
        ]);
        
        Notification::create([
            'user_id' => $florist->id,
            'type' => 'status_changed',
            'title' => 'Pesanan Diproses',
            'message' => 'Pesanan #CB-2025-050 sedang dibuat',
            'order_id' => $order2->id,
            'created_at' => now()->subHours(12),
        ]);
    }
}
