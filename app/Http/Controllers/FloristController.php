<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\NotificationService;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FloristController extends Controller
{
    protected $notificationService;
    protected $stockService;

    public function __construct(NotificationService $notificationService, StockService $stockService)
    {
        $this->notificationService = $notificationService;
        $this->stockService = $stockService;
    }

    /**
     * Display the florist dashboard.
     */
    public function dashboard(Request $request) {
        $stats = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'ready' => Order::where('status', 'ready_to_pickup')->count(),
            'completed' => Order::where('status', 'completed')
                ->whereMonth('completed_at', now()->month)
                ->count(),
        ];

        // Filter Logic
        $type = $request->get('type', 'all');
        $period = $request->get('period', 'all');
        $status = $request->get('status', 'all');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = Order::with(['user', 'orderItems.product']);

        if ($type !== 'all') {
            $query->where('type', $type);
        }

        // Status Filter
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        // Date Filters (created_at)
        if ($period === 'today') {
            $query->whereBetween('created_at', [now()->startOfDay(), now()->endOfDay()]);
        } elseif ($period === 'this_week') {
            $query->whereBetween('created_at', [now()->startOfWeek()->startOfDay(), now()->endOfWeek()->endOfDay()]);
        } elseif ($period === 'this_month') {
            $query->whereBetween('created_at', [now()->startOfMonth()->startOfDay(), now()->endOfMonth()->endOfDay()]);
        } elseif ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ]);
        }

        $latestOrders = $query->latest()->take(20)->get();

        // Perform real-time stock check for each order using Service
        $latestOrders->each(function ($order) {
            $order->stock_status = $this->stockService->getOrderStockStatus($order);
            $order->stock_quantity = $this->stockService->getOrderStockCount($order);
        });

        // Check for deadline reminders and overdue orders
        $this->notificationService->checkOrderDeadlines();

        $recentNotifications = Auth::user() ? Auth::user()->notifications()->recent()->take(5)->get() : collect();

        return view('florist.dashboard', compact('stats', 'latestOrders', 'recentNotifications', 'type', 'period', 'status', 'startDate', 'endDate'));
    }

    /**
     * Display custom orders.
     */
    public function customOrders(Request $request)
    {
        $status = $request->get('status', 'all');
        $period = $request->get('period', 'all');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $search = $request->get('search');
        
        $query = Order::where('type', 'custom')->with(['user', 'orderItems.product']);
        
        // Apply search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Apply date filters logic helper (Targeting created_at for daily tracking)
        $applyDateFilters = function($q) use ($period, $startDate, $endDate) {
            if ($period === 'today') {
                $q->whereBetween('created_at', [now()->startOfDay(), now()->endOfDay()]);
            } elseif ($period === 'this_week') {
                $q->whereBetween('created_at', [now()->startOfWeek()->startOfDay(), now()->endOfWeek()->endOfDay()]);
            } elseif ($period === 'this_month') {
                $q->whereBetween('created_at', [now()->startOfMonth()->startOfDay(), now()->endOfMonth()->endOfDay()]);
            } elseif ($startDate && $endDate) {
                $q->whereBetween('created_at', [
                    $startDate . ' 00:00:00',
                    $endDate . ' 23:59:59'
                ]);
            }
        };

        $applyDateFilters($query);

        // Status Counts (respecting date filters but NOT status filter)
        $statusCounts = [];
        foreach (['all', 'pending', 'processing', 'ready_to_pickup', 'completed'] as $s) {
            $countQuery = Order::where('type', 'custom');
            if ($s !== 'all') {
                $countQuery->where('status', $s);
            }
            if ($search) {
                $countQuery->where(function($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                      ->orWhereHas('user', function($uq) use ($search) {
                          $uq->where('name', 'like', "%{$search}%");
                      });
                });
            }
            $applyDateFilters($countQuery);
            $statusCounts[$s] = $countQuery->count();
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(10);
        
        // Add stock status and detailed stock to each order
        $orders->getCollection()->transform(function ($order) {
            $order->stock_status = $this->stockService->getOrderStockStatus($order);
            
            // Get detailed stock for materials
            $order->detailed_stock = [];
            if ($order->orderItems->first() && $order->orderItems->first()->custom_details) {
                $order->detailed_stock = $this->stockService->getDetailedCustomStock($order->orderItems->first()->custom_details);
            }
            return $order;
        });

        // Calculate daily workload (still using pickup_date as it represents deadines)
        $dailyWorkload = Order::where('type', 'custom')
            ->whereIn('status', ['pending', 'processing'])
            ->whereNotNull('pickup_date')
            ->where('pickup_date', '>=', now()->startOfDay())
            ->selectRaw('pickup_date, count(*) as count')
            ->groupBy('pickup_date')
            ->orderBy('pickup_date')
            ->take(7)
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->pickup_date->format('d M'),
                    'count' => $item->count,
                    'is_today' => $item->pickup_date->isToday()
                ];
            });
        
        return view('florist.orders.custom', compact('orders', 'status', 'period', 'startDate', 'endDate', 'search', 'dailyWorkload', 'statusCounts'));
    }

    /**
     * Display ready-made orders.
     */
    public function readyMadeOrders(Request $request)
    {
        $status = $request->get('status', 'all');
        $period = $request->get('period', 'all');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $search = $request->get('search');
        
        $query = Order::where('type', 'ready_made')->with(['user', 'orderItems.product']);
        
        // Apply search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Apply date filters logic helper (Targeting created_at for daily tracking)
        $applyDateFilters = function($q) use ($period, $startDate, $endDate) {
            if ($period === 'today') {
                $q->whereBetween('created_at', [now()->startOfDay(), now()->endOfDay()]);
            } elseif ($period === 'this_week') {
                $q->whereBetween('created_at', [now()->startOfWeek()->startOfDay(), now()->endOfWeek()->endOfDay()]);
            } elseif ($period === 'this_month') {
                $q->whereBetween('created_at', [now()->startOfMonth()->startOfDay(), now()->endOfMonth()->endOfDay()]);
            } elseif ($startDate && $endDate) {
                $q->whereBetween('created_at', [
                    $startDate . ' 00:00:00',
                    $endDate . ' 23:59:59'
                ]);
            }
        };

        $applyDateFilters($query);

        // Status Counts
        $statusCounts = [];
        foreach (['all', 'pending', 'processing', 'ready_to_pickup', 'completed'] as $s) {
            $countQuery = Order::where('type', 'ready_made');
            if ($s !== 'all') {
                $countQuery->where('status', $s);
            }
            if ($search) {
                $countQuery->where(function($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                      ->orWhereHas('user', function($uq) use ($search) {
                          $uq->where('name', 'like', "%{$search}%");
                      });
                });
            }
            $applyDateFilters($countQuery);
            $statusCounts[$s] = $countQuery->count();
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(10);

        // Add stock status to each order
        $orders->getCollection()->transform(function ($order) {
            $order->stock_status = $this->stockService->getOrderStockStatus($order);
            return $order;
        });
        
        return view('florist.orders.ready_made', compact('orders', 'status', 'period', 'startDate', 'endDate', 'search', 'statusCounts'));
    }

    /**
     * Show order details.
     */
    public function showOrder(Order $order)
    {
        $order->load(['user', 'orderItems.product']);
        
        $stockStatus = $this->stockService->getOrderStockStatus($order);
        
        $stockSummary = $this->stockService->getRelatedStockSummary($order);
        
        $detailedStock = [];
        if ($order->type === 'custom' && $order->orderItems->first() && $order->orderItems->first()->custom_details) {
            $detailedStock = $this->stockService->getDetailedCustomStock($order->orderItems->first()->custom_details);
        }
        
        return view('florist.orders.show', compact('order', 'stockStatus', 'detailedStock', 'stockSummary'));
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:processing,ready_to_pickup,completed,cancelled',
        ]);

        $newStatus = $request->status;
        $oldStatus = $order->status;

        $order->status = $newStatus;

        // Define status order for comparison
        $statusOrder = ['pending', 'processing', 'ready_to_pickup', 'completed'];
        $newStatusIndex = array_search($newStatus, $statusOrder);

        // Set timestamps based on status progression
        // All previous steps should be marked as completed with current time if not already set
        
        // Processing timestamp
        if ($newStatusIndex >= 1) {
            // Status is at or past processing
            if (!$order->processing_at) {
                $order->processing_at = now();
            }
        } else {
            // Status is before processing (e.g., pending)
            $order->processing_at = null;
        }

        // Ready to pickup timestamp
        if ($newStatusIndex >= 2) {
            // Status is at or past ready_to_pickup
            if (!$order->ready_at) {
                $order->ready_at = now();
            }
        } else {
            // Status is before ready_to_pickup
            $order->ready_at = null;
        }

        // Completed timestamp
        if ($newStatusIndex >= 3) {
            // Status is completed
            if (!$order->completed_at) {
                $order->completed_at = now();
            }
        } else {
            // Status is before completed
            $order->completed_at = null;
        }

        $order->save();

        // Send notification to customer
        $this->notificationService->notifyOrderStatusChange($order);

        return back()->with('success', "Status pesanan {$order->order_number} berhasil diubah menjadi {$newStatus}.");
    }
}
