<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\CustomElement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Services\NotificationService;

class CheckoutController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index(Request $request)
    {
        $product = null;
        if ($request->has('product_id')) {
            $product = Product::find($request->product_id);
        }
        
        $isFirstOrder = false;
        if (Auth::check()) {
            $prevOrders = Order::where('user_id', Auth::id())->exists();
            if (!$prevOrders) {
                $isFirstOrder = true;
            }
        }
        
        return view('checkout.index', compact('product', 'isFirstOrder'));
    }

    public function store(Request $request)
    {
        if (empty(Auth::user()->phone)) {
            return back()->withErrors(['phone' => 'Silakan lengkapi nomor telepon Anda di profil terlebih dahulu sebelum melakukan pemesanan.']);
        }

        $request->validate([
            'pickup_date' => 'required|date',
            'card_message' => 'required|string',
        ]);
        
        // Determine type and prefix
        $type = $request->input('type');
        if (!$type) {
            $type = 'ready_made'; // Default fallback
        }
        
        $prefix = ($type === 'custom') ? '#CB' : '#RM';
        $year = date('Y');
        
        // Generate sequential number: #PREFIX-YEAR-XXX (e.g. #RM-2025-001)
        $count = Order::where('type', $type)
                      ->whereYear('created_at', $year)
                      ->count();
        
        $nextNumber = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
        $orderNumber = $prefix . '-' . $year . '-' . $nextNumber;

        // Double check uniqueness just in case of race condition
        while(Order::where('order_number', $orderNumber)->exists()) {
             $count++;
             $nextNumber = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
             $orderNumber = $prefix . '-' . $year . '-' . $nextNumber;
        }

        // Calculate Discount (First Order Logic)
        $grossTotal = $request->total_price ?? 0;
        $discountAmount = 0;
        
        $prevOrders = Order::where('user_id', Auth::id())->exists();
        if (!$prevOrders) {
            $discountAmount = $grossTotal * 0.20; // 20% Discount
        }
        
        $netTotal = $grossTotal - $discountAmount;

        // Use transaction to ensure stock decrement is atomic
        DB::beginTransaction();
        
        try {
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => Auth::id(),
                'type' => $type,
                'total_price' => $netTotal, // Saving the discounted price
                'discount_amount' => $discountAmount,
                'status' => 'pending',
                'pickup_date' => $request->pickup_date,
                'notes' => $request->notes,
                'card_message' => $request->card_message,
            ]);

            $quantity = $request->input('quantity', 1);
            $unitPrice = ($request->total_price ?? 0) / $quantity;
            
            if ($request->product_id) {
                // Ready-Made Order
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $request->product_id,
                    'quantity' => $quantity,
                    'price' => $unitPrice,
                ]);
                
                // Decrement product stock AND its component materials
                $product = Product::find($request->product_id);
                if ($product) {
                    // 1. Decrement the product's own stock counter
                    if ($product->stock_quantity !== null) {
                        $product->decrement('stock_quantity', $quantity);
                    }

                    // 2. Decrement the underlying materials (CustomElements)
                    // Get size multiplier
                    $sizeElement = CustomElement::where('type', 'size')->where('name', $product->size)->first();
                    $multiplier = $sizeElement ? (float) $sizeElement->price_modifier : 1;
                    $stemsNeeded = $multiplier * $quantity;

                    // Flower deduction
                    if ($product->flower_type) {
                        $flowerNames = array_map('trim', explode(',', $product->flower_type));
                        $flowerCount = count($flowerNames);
                        $stemsPerFlower = ceil($stemsNeeded / $flowerCount);
                        
                        foreach ($flowerNames as $name) {
                            CustomElement::where('type', 'flower')->where('name', $name)->decrement('stock_quantity', $stemsPerFlower);
                            Product::syncAllRelatedStock($name);
                        }
                    }

                    // Color deduction
                    if ($product->color) {
                        $colorNames = array_map('trim', explode(',', $product->color));
                        $colorCount = count($colorNames);
                        $stemsPerColor = ceil($stemsNeeded / $colorCount);
                        
                        foreach ($colorNames as $name) {
                            CustomElement::where('type', 'color')->where('name', $name)->decrement('stock_quantity', $stemsPerColor);
                            Product::syncAllRelatedStock($name);
                        }
                    }

                    // Paper deduction
                    if ($product->paper_type) {
                        CustomElement::where('type', 'paper')->where('name', $product->paper_type)->decrement('stock_quantity', $quantity);
                        Product::syncAllRelatedStock($product->paper_type);
                    }
                }
            } 
            else if ($request->custom_details) {
                // Custom Order
                OrderItem::create([
                    'order_id' => $order->id,
                    'quantity' => $quantity,
                    'price' => $unitPrice,
                    'custom_details' => $request->custom_details, 
                ]);
                
                // Decrement element stock based on custom_details
                $details = json_decode($request->custom_details, true);
                
                if ($details) {
                    $multiplier = $details['multiplier'] ?? 1;
                    $stemsNeeded = $multiplier * $quantity;
                    
                    // Decrement flower stock
                    if (!empty($details['flower_ids'])) {
                        $flowerCount = count($details['flower_ids']);
                        $stemsPerFlower = ceil($stemsNeeded / $flowerCount);
                        
                        foreach ($details['flower_ids'] as $flowerId) {
                            $flower = CustomElement::find($flowerId);
                            if ($flower && $flower->stock_quantity !== null) {
                                $flower->decrement('stock_quantity', $stemsPerFlower);
                                Product::syncAllRelatedStock($flower->name);
                            }
                        }
                    }
                    
                    // Decrement color stock
                    if (!empty($details['color_ids'])) {
                        $colorCount = count($details['color_ids']);
                        $stemsPerColor = ceil($stemsNeeded / $colorCount);
                        
                        foreach ($details['color_ids'] as $colorId) {
                            $color = CustomElement::find($colorId);
                            if ($color && $color->stock_quantity !== null) {
                                $color->decrement('stock_quantity', $stemsPerColor);
                                Product::syncAllRelatedStock($color->name);
                            }
                        }
                    }
                    
                    // Decrement paper stock (1 paper per bouquet)
                    if (!empty($details['paper_id'])) {
                        $paper = CustomElement::find($details['paper_id']);
                        if ($paper && $paper->stock_quantity !== null) {
                            $paper->decrement('stock_quantity', $quantity);
                            Product::syncAllRelatedStock($paper->name);
                        }
                    }
                    
                    // Note: Size typically has no stock (it's a multiplier, not a physical item)
                }
            }
            
            DB::commit();
            
            // Send notifications
            $this->notificationService->checkLowStock($order);
            
            return redirect()->route('payment.show', $order);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.']);
        }
    }
}
