<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

$out = "";
$out .= "--- ORDERS ---\n";
$orders = Order::all(['id', 'order_number', 'type', 'total_price', 'status']);
foreach ($orders as $o) {
    $out .= "ID: {$o->id} | No: {$o->order_number} | Type: {$o->type} | Price: {$o->total_price} | Status: {$o->status}\n";
}

$out .= "\n--- ORDER ITEMS ---\n";
$items = OrderItem::all(['id', 'order_id', 'quantity', 'price']);
foreach ($items as $i) {
    $out .= "ID: {$i->id} | OrderID: {$i->order_id} | Qty: {$i->quantity} | Price: {$i->price} | Subtotal: " . ($i->price * $i->quantity) . "\n";
}

$revenue = OrderItem::sum(DB::raw('price * quantity'));
$out .= "\nTotal Calculated Revenue (SUM items): $revenue\n";

$orderRevenue = Order::sum('total_price');
$out .= "Total Order Revenue (SUM orders): $orderRevenue\n";

file_put_contents('debug_output.txt', $out);
echo "Done. Check debug_output.txt\n";
