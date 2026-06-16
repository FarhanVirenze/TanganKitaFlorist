<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OwnerController extends Controller
{
    public function dashboard()
    {
        // Redirect to catalog as primary dashboard
        return redirect()->route('owner.catalog.index');
    }

    public function exportPdf(Request $request)
    {
        // Reuse the logic from reports method to get consistent data
        $period = $request->get('period', 'monthly');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        if ($period !== 'custom') {
            $now = Carbon::now();
            switch ($period) {
                case 'weekly':
                    $startDate = $now->copy()->startOfWeek()->toDateTimeString();
                    $endDate = $now->copy()->endOfWeek()->toDateTimeString();
                    break;
                case 'yearly':
                    $startDate = $now->copy()->startOfYear()->toDateTimeString();
                    $endDate = $now->copy()->endOfYear()->toDateTimeString();
                    break;
                case 'monthly':
                default:
                    $startDate = $now->copy()->startOfMonth()->toDateTimeString();
                    $endDate = $now->copy()->endOfMonth()->toDateTimeString();
                    break;
            }
        }

        $ordersQuery = Order::whereNotIn('status', ['cancelled']);
        if ($startDate) $ordersQuery->where('created_at', '>=', $startDate);
        if ($endDate) $ordersQuery->where('created_at', '<=', $endDate);
        
        $orders = $ordersQuery->get();
        $stats = $this->calculateStats($orders);
        $timelineData = $this->getTimelineData($period, $startDate, $endDate);
        
        $paymentMethods = Order::select('payment_method', DB::raw('count(*) as count'))
            ->whereIn('id', $orders->pluck('id'))
            ->whereNotNull('payment_method')
            ->where('payment_method', '!=', 'cash')
            ->groupBy('payment_method')
            ->orderByDesc('count')
            ->get()
            ->map(function($item) {
                $labels = [
                    'transfer_bank' => 'Transfer Bank',
                    'qris' => 'QRIS',
                    'e_wallet' => 'E-Wallet',
                ];
                $item->label = $labels[$item->payment_method] ?? ucfirst(str_replace('_', ' ', $item->payment_method));
                return $item;
            });

        // Comparison Data (if present in request)
        $comparison = null;
        if ($request->has('comp1_start')) {
            $comp1Start = $request->get('comp1_start');
            $comp1End = $request->get('comp1_end');
            $comp2Start = $request->get('comp2_start');
            $comp2End = $request->get('comp2_end');

            $comparison = [
                'p1' => $this->calculateStats(Order::whereNotIn('status', ['cancelled'])->whereBetween('created_at', [Carbon::parse($comp1Start)->startOfDay(), Carbon::parse($comp1End)->endOfDay()])->get()),
                'p2' => $this->calculateStats(Order::whereNotIn('status', ['cancelled'])->whereBetween('created_at', [Carbon::parse($comp2Start)->startOfDay(), Carbon::parse($comp2End)->endOfDay()])->get()),
                'p1_dates' => ['start' => $comp1Start, 'end' => $comp1End],
                'p2_dates' => ['start' => $comp2Start, 'end' => $comp2End],
            ];
        }

        return view('owner.reports_pdf', compact('stats', 'timelineData', 'paymentMethods', 'comparison', 'period', 'startDate', 'endDate'));
    }

    public function exportExcel(Request $request)
    {
        // Reuse the logic from reports method to get consistent data
        $period = $request->get('period', 'monthly');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        if ($period !== 'custom') {
            $now = Carbon::now();
            switch ($period) {
                case 'weekly':
                    $startDate = $now->copy()->startOfWeek()->toDateTimeString();
                    $endDate = $now->copy()->endOfWeek()->toDateTimeString();
                    break;
                case 'yearly':
                    $startDate = $now->copy()->startOfYear()->toDateTimeString();
                    $endDate = $now->copy()->endOfYear()->toDateTimeString();
                    break;
                case 'monthly':
                default:
                    $startDate = $now->copy()->startOfMonth()->toDateTimeString();
                    $endDate = $now->copy()->endOfMonth()->toDateTimeString();
                    break;
            }
        }

        $ordersQuery = Order::whereNotIn('status', ['cancelled']);
        if ($startDate) $ordersQuery->where('created_at', '>=', $startDate);
        if ($endDate) $ordersQuery->where('created_at', '<=', $endDate);
        
        $orders = $ordersQuery->get();
        $stats = $this->calculateStats($orders);
        $timelineData = $this->getTimelineData($period, $startDate, $endDate);
        
        $paymentMethods = Order::select('payment_method', DB::raw('count(*) as count'))
            ->whereIn('id', $orders->pluck('id'))
            ->whereNotNull('payment_method')
            ->where('payment_method', '!=', 'cash')
            ->groupBy('payment_method')
            ->orderByDesc('count')
            ->get()
            ->map(function($item) {
                $labels = [
                    'transfer_bank' => 'Transfer Bank',
                    'qris' => 'QRIS',
                    'e_wallet' => 'E-Wallet',
                ];
                $item->label = $labels[$item->payment_method] ?? ucfirst(str_replace('_', ' ', $item->payment_method));
                return $item;
            });

        // Comparison Data (if present in request)
        $comparison = null;
        if ($request->has('comp1_start')) {
            $comp1Start = $request->get('comp1_start');
            $comp1End = $request->get('comp1_end');
            $comp2Start = $request->get('comp2_start');
            $comp2End = $request->get('comp2_end');

            $comparison = [
                'p1' => $this->calculateStats(Order::whereNotIn('status', ['cancelled'])->whereBetween('created_at', [Carbon::parse($comp1Start)->startOfDay(), Carbon::parse($comp1End)->endOfDay()])->get()),
                'p2' => $this->calculateStats(Order::whereNotIn('status', ['cancelled'])->whereBetween('created_at', [Carbon::parse($comp2Start)->startOfDay(), Carbon::parse($comp2End)->endOfDay()])->get()),
                'p1_dates' => ['start' => $comp1Start, 'end' => $comp1End],
                'p2_dates' => ['start' => $comp2Start, 'end' => $comp2End],
            ];
        }

        $filename = "Laporan_Penjualan_" . now()->format('Y-m-d_H-i-s') . ".xls";
        
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        return view('owner.reports_excel', compact('stats', 'timelineData', 'paymentMethods', 'comparison', 'period', 'startDate', 'endDate'));
    }

    public function reports(Request $request)
    {
        // 1. Unified Filter Handling
        $period = $request->get('period', 'monthly');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        // Calculate dates for current period
        if ($period !== 'custom') {
            $now = Carbon::now();
            switch ($period) {
                case 'weekly':
                    $startDate = $now->copy()->startOfWeek()->toDateTimeString();
                    $endDate = $now->copy()->endOfWeek()->toDateTimeString();
                    break;
                case 'yearly':
                    $startDate = $now->copy()->startOfYear()->toDateTimeString();
                    $endDate = $now->copy()->endOfYear()->toDateTimeString();
                    break;
                case 'monthly':
                default:
                    $startDate = $now->copy()->startOfMonth()->toDateTimeString();
                    $endDate = $now->copy()->endOfMonth()->toDateTimeString();
                    break;
            }
        }

        // 2. Fetch Main Data
        $ordersQuery = Order::whereNotIn('status', ['cancelled']);
        if ($startDate) $ordersQuery->where('created_at', '>=', $startDate);
        if ($endDate) $ordersQuery->where('created_at', '<=', $endDate);
        
        $orders = $ordersQuery->get();
        $stats = $this->calculateStats($orders);
        $timelineData = $this->getTimelineData($period, $startDate, $endDate);
        
        $paymentMethods = Order::select('payment_method', DB::raw('count(*) as count'))
            ->whereIn('id', $orders->pluck('id'))
            ->whereNotNull('payment_method')
            ->where('payment_method', '!=', 'cash')
            ->groupBy('payment_method')
            ->orderByDesc('count')
            ->get()
            ->map(function($item) {
                // Map payment method values to display labels
                $labels = [
                    'transfer_bank' => 'Transfer Bank',
                    'qris' => 'QRIS',
                    'e_wallet' => 'E-Wallet',
                ];
                $item->label = $labels[$item->payment_method] ?? ucfirst(str_replace('_', ' ', $item->payment_method));
                return $item;
            });
        
        $stats['top_payment'] = $paymentMethods->first()->label ?? '-';
        $stats['total_customers'] = $orders->pluck('user_id')->unique()->count();
        $stats['total_florists'] = \App\Models\User::where('role', 'florist')->count();

        // 3. Comparison Logic (Bandingkan Keuntungan)
        $compPeriod = $request->get('comp_period', 'monthly');
        $comp1Start = $request->get('comp1_start');
        $comp1End = $request->get('comp1_end');
        $comp2Start = $request->get('comp2_start');
        $comp2End = $request->get('comp2_end');

        // Defaults for comparison if not provided (Current Month vs Last Month)
        if (!$comp1Start) {
            $now = Carbon::now();
            $comp1Start = $now->copy()->startOfMonth()->format('Y-m-d');
            $comp1End = $now->copy()->endOfMonth()->format('Y-m-d');
            $comp2Start = $now->copy()->subMonth()->startOfMonth()->format('Y-m-d');
            $comp2End = $now->copy()->subMonth()->endOfMonth()->format('Y-m-d');
        }

        $comparison = [
            'p1' => $this->calculateStats(Order::whereNotIn('status', ['cancelled'])->whereBetween('created_at', [Carbon::parse($comp1Start)->startOfDay(), Carbon::parse($comp1End)->endOfDay()])->get()),
            'p2' => $this->calculateStats(Order::whereNotIn('status', ['cancelled'])->whereBetween('created_at', [Carbon::parse($comp2Start)->startOfDay(), Carbon::parse($comp2End)->endOfDay()])->get()),
            'p1_dates' => ['start' => $comp1Start, 'end' => $comp1End],
            'p2_dates' => ['start' => $comp2Start, 'end' => $comp2End],
            'period_type' => $compPeriod
        ];

        // Format dates for UI inputs
        $startDate = $startDate ? Carbon::parse($startDate)->format('Y-m-d') : '';
        $endDate = $endDate ? Carbon::parse($endDate)->format('Y-m-d') : '';

        return view('owner.reports', compact('stats', 'timelineData', 'paymentMethods', 'comparison', 'period', 'startDate', 'endDate'));
    }

    private function calculateStats($orders)
    {
        $orderIds = $orders->pluck('id');
        
        return [
            'total_revenue' => $orders->sum('total_price'),
            'total_transactions' => $orders->count(),
            'custom_orders' => $orders->where('type', 'custom')->count(),
            'ready_made_orders' => $orders->where('type', 'ready_made')->count(),
            'avg_transaction' => $orders->count() > 0 ? $orders->sum('total_price') / $orders->count() : 0,
        ];
    }

    private function getTimelineData($period, $start = null, $end = null)
    {
        Carbon::setLocale('id');
        
        $query = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->select(
                DB::raw('SUM(order_items.price * order_items.quantity) as revenue'),
                DB::raw('COUNT(DISTINCT orders.id) as count')
            )->whereNotIn('orders.status', ['cancelled']);

        $placeholders = [];
        $startStr = Carbon::parse($start)->startOfDay();
        $endStr = Carbon::parse($end)->endOfDay();

        if ($period === 'weekly') {
            // Monday to Sunday
            $current = $startStr->copy()->startOfWeek();
            for ($i = 0; $i < 7; $i++) {
                $lbl = $current->translatedFormat('d M (D)');
                $placeholders[$lbl] = ['label' => $lbl, 'revenue' => 0, 'count' => 0, 'sort' => $current->format('Y-m-d')];
                $current->addDay();
            }
            $query->addSelect(DB::raw("DATE(orders.created_at) as sort"))
                ->whereBetween('orders.created_at', [$startStr, $endStr]);
        } elseif ($period === 'monthly') {
            // 1 to End of Month
            $current = $startStr->copy()->startOfMonth();
            $daysInMonth = $current->daysInMonth;
            for ($i = 0; $i < $daysInMonth; $i++) {
                $lbl = $current->translatedFormat('d M');
                $placeholders[$lbl] = ['label' => $lbl, 'revenue' => 0, 'count' => 0, 'sort' => $current->format('Y-m-d')];
                $current->addDay();
            }
            $query->addSelect(DB::raw("DATE(orders.created_at) as sort"))
                ->whereBetween('orders.created_at', [$startStr, $endStr]);
        } elseif ($period === 'yearly') {
            // Jan to Dec (Full Names)
            $current = $startStr->copy()->startOfYear();
            for ($i = 0; $i < 12; $i++) {
                $lbl = $current->translatedFormat('F Y');
                $placeholders[$lbl] = ['label' => $lbl, 'revenue' => 0, 'count' => 0, 'sort' => $current->format('Y-m')];
                $current->addMonth();
            }
            $query->addSelect(DB::raw("DATE_FORMAT(orders.created_at, '%Y-%m') as sort"))
                ->whereYear('orders.created_at', $startStr->year);
        } elseif ($period === 'custom') {
            $diffDays = $startStr->diffInDays($endStr);
            if ($diffDays <= 45) {
                $current = $startStr->copy();
                while ($current <= $endStr) {
                    $lbl = $current->translatedFormat('d M');
                    $placeholders[$lbl] = ['label' => $lbl, 'revenue' => 0, 'count' => 0, 'sort' => $current->format('Y-m-d')];
                    $current->addDay();
                }
            } else {
                $current = $startStr->copy()->startOfMonth();
                while ($current <= $endStr) {
                    $lbl = $current->translatedFormat('M Y');
                    $placeholders[$lbl] = ['label' => $lbl, 'revenue' => 0, 'count' => 0, 'sort' => $current->format('Y-m')];
                    $current->addMonth();
                }
            }
            $query->addSelect(DB::raw("DATE_FORMAT(orders.created_at, '%Y-%m-%d') as sort"))
                ->whereBetween('orders.created_at', [$startStr, $endStr]);
        }

        $results = $query->groupBy('sort')->get();

        // Merge results with placeholders using the 'sort' key as the unique identifier
        foreach ($results as $res) {
            $matchingKey = null;
            
            // Find placeholder with matching sort key
            foreach ($placeholders as $lbl => $p) {
                if ($p['sort'] === $res->sort) {
                    $matchingKey = $lbl;
                    break;
                }
            }

            if ($matchingKey) {
                $placeholders[$matchingKey]['revenue'] = (float)$res->revenue;
                $placeholders[$matchingKey]['count'] = (int)$res->count;
            } else {
                // For custom periods or edge cases where sort doesn't match placeholders exactly
                $placeholders[$res->label] = [
                    'label' => $res->label,
                    'revenue' => (float)$res->revenue,
                    'count' => (int)$res->count,
                    'sort' => $res->sort
                ];
            }
        }

        // Sort placeholders by 'sort' key
        usort($placeholders, function($a, $b) {
            return strcmp($a['sort'], $b['sort']);
        });

        return array_values($placeholders);
    }
    
    public function productAnalysis(Request $request)
    {
        // 1. Unified Filter Handling
        $period = $request->get('period', 'monthly');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        if ($period !== 'custom') {
            $now = Carbon::now();
            switch ($period) {
                case 'weekly':
                    $startDate = $now->copy()->startOfWeek()->toDateTimeString();
                    $endDate = $now->copy()->endOfWeek()->toDateTimeString();
                    break;
                case 'yearly':
                    $startDate = $now->copy()->startOfYear()->toDateTimeString();
                    $endDate = $now->copy()->endOfYear()->toDateTimeString();
                    break;
                case 'monthly':
                default:
                    $startDate = $now->copy()->startOfMonth()->toDateTimeString();
                    $endDate = $now->copy()->endOfMonth()->toDateTimeString();
                    break;
            }
        }

        // 2. Fetch ALL Active Ready-Made Products
        $products = Product::readyMade()->where('is_active', true)->get();

        // 3. Aggregate Sales Data for the period
        $salesData = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->select(
                'order_items.product_id',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.price * order_items.quantity) as total_revenue')
            )
            ->whereNotIn('orders.status', ['cancelled'])
            ->whereBetween('orders.created_at', [Carbon::parse($startDate)->startOfDay(), Carbon::parse($endDate)->endOfDay()])
            ->groupBy('order_items.product_id')
            ->get()
            ->keyBy('product_id');

        // 4. Map Sales to Products
        $performance = $products->map(function($product) use ($salesData) {
            $sales = $salesData->get($product->id);
            return (object)[
                'product' => $product,
                'total_qty' => $sales ? (int)$sales->total_qty : 0,
                'total_revenue' => $sales ? (float)$sales->total_revenue : 0
            ];
        });

        // 5. Categorize
        $bestSellers = $performance->sortByDesc('total_qty')->take(10);
        $leastSelling = $performance->sortBy('total_qty')->take(10);

        // 6. Comparison Logic
        $productAId = $request->get('product_a');
        $productBId = $request->get('product_b');
        $comparisonData = null;

        if ($productAId && $productBId) {
            $comparisonData = [
                'product_a' => $this->getProductStats($productAId, $startDate, $endDate),
                'product_b' => $this->getProductStats($productBId, $startDate, $endDate),
                'timeline' => $this->getProductTimelineData($period, $startDate, $endDate, [$productAId, $productBId])
            ];
        }

        // Format dates for UI
        $startDate = Carbon::parse($startDate)->format('Y-m-d');
        $endDate = Carbon::parse($endDate)->format('Y-m-d');
        $allProducts = $products; // Already fetched in step 2

        return view('owner.product_analysis', compact(
            'period', 'startDate', 'endDate', 'bestSellers', 
            'leastSelling', 'allProducts', 'productAId', 'productBId', 'comparisonData'
        ));
    }

    private function getProductStats($productId, $start, $end)
    {
        $product = Product::find($productId);
        if (!$product) return null;

        $stats = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->select(
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.price * order_items.quantity) as total_revenue')
            )
            ->where('order_items.product_id', $productId)
            ->whereNotIn('orders.status', ['cancelled'])
            ->whereBetween('orders.created_at', [Carbon::parse($start)->startOfDay(), Carbon::parse($end)->endOfDay()])
            ->first();

        return (object)[
            'product' => $product,
            'total_qty' => $stats->total_qty ?? 0,
            'total_revenue' => $stats->total_revenue ?? 0,
        ];
    }

    private function getProductTimelineData($period, $start, $end, $productIds)
    {
        Carbon::setLocale('id');
        $startStr = Carbon::parse($start)->startOfDay();
        $endStr = Carbon::parse($end)->endOfDay();
        
        $placeholders = [];
        if ($period === 'weekly') {
            $current = $startStr->copy()->startOfWeek();
            for ($i = 0; $i < 7; $i++) {
                $lbl = $current->translatedFormat('d M (D)');
                $placeholders[$lbl] = ['label' => $lbl, 'a_qty' => 0, 'b_qty' => 0, 'sort' => $current->format('Y-m-d')];
                $current->addDay();
            }
        } elseif ($period === 'monthly') {
            $current = $startStr->copy()->startOfMonth();
            $daysInMonth = $current->daysInMonth;
            for ($i = 0; $i < $daysInMonth; $i++) {
                $lbl = $current->translatedFormat('d M');
                $placeholders[$lbl] = ['label' => $lbl, 'a_qty' => 0, 'b_qty' => 0, 'sort' => $current->format('Y-m-d')];
                $current->addDay();
            }
        } elseif ($period === 'yearly') {
            $current = $startStr->copy()->startOfYear();
            for ($i = 0; $i < 12; $i++) {
                $lbl = $current->translatedFormat('F Y');
                $placeholders[$lbl] = ['label' => $lbl, 'a_qty' => 0, 'b_qty' => 0, 'sort' => $current->format('Y-m')];
                $current->addMonth();
            }
        } else { // custom
            $current = $startStr->copy();
            $diffDays = $startStr->diffInDays($endStr);
            if ($diffDays > 31) {
                // Monthly view for long custom ranges
                while ($current <= $endStr) {
                    $lbl = $current->translatedFormat('M Y');
                    $placeholders[$lbl] = ['label' => $lbl, 'a_qty' => 0, 'b_qty' => 0, 'sort' => $current->format('Y-m')];
                    $current->addMonth();
                }
            } else {
                while ($current <= $endStr) {
                    $lbl = $current->translatedFormat('d M');
                    $placeholders[$lbl] = ['label' => $lbl, 'a_qty' => 0, 'b_qty' => 0, 'sort' => $current->format('Y-m-d')];
                    $current->addDay();
                }
            }
        }

        foreach ($productIds as $index => $pid) {
            $key = ($index === 0) ? 'a_qty' : 'b_qty';
            $sales = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('order_items.product_id', $pid)
                ->whereNotIn('orders.status', ['cancelled'])
                ->whereBetween('orders.created_at', [$startStr, $endStr]);

            if ($period === 'yearly' || ($period === 'custom' && $startStr->diffInDays($endStr) > 31)) {
                $results = $sales->select(
                    DB::raw('SUM(order_items.quantity) as qty'),
                    DB::raw("DATE_FORMAT(orders.created_at, '%Y-%m') as sort")
                )->groupBy('sort')->get();
            } else {
                $results = $sales->select(
                    DB::raw('SUM(order_items.quantity) as qty'),
                    DB::raw("DATE(orders.created_at) as sort")
                )->groupBy('sort')->get();
            }

            foreach ($results as $res) {
                foreach ($placeholders as &$p) {
                    if ($p['sort'] == $res->sort) {
                        $p[$key] = (int)$res->qty;
                    }
                }
            }
        }

        return array_values($placeholders);
    }
}
