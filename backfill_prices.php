<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OrderItem;
use App\Models\Order;

$items = OrderItem::all();
foreach ($items as $item) {
    if ($item->order && $item->quantity > 0) {
        // If price equals the order's total_price AND quantity > 1, 
        // it's almost certainly the bugged data where price was stored as total.
        // To be safe, we just set price = total_price / quantity for ALL items 
        // if there's only one item per order (which seems to be the case here).
        $expectedUnitPrice = $item->order->total_price / $item->quantity;
        
        // Only update if it's currently stored as total_price
        if (abs($item->price - $item->order->total_price) < 0.01 && $item->quantity > 1) {
            echo "Updating Item ID: {$item->id} (Order {$item->order_id}): Setting price from {$item->price} to {$expectedUnitPrice}\n";
            $item->price = $expectedUnitPrice;
            $item->save();
        }
    }
}
echo "Backfill completed.\n";
