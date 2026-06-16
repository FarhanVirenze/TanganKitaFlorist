<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CustomOrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\FloristController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\ProfileController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Temporary route to backfill pickup notifications for completed orders
Route::get('/backfill-pickup-notifications', function () {
    $notificationService = app(\App\Services\NotificationService::class);
    
    $completedOrders = \App\Models\Order::where('status', 'completed')
        ->with('user')
        ->get();
    
    $created = 0;
    
    foreach ($completedOrders as $order) {
        $exists = \App\Models\Notification::where('order_id', $order->id)
            ->where('type', 'order_picked_up')
            ->exists();
        
        if (!$exists) {
            $notificationService->notifyOrderPickedUp($order);
            $created++;
        }
    }
    
    return "Backfill selesai! {$created} order completed sudah ditambahkan notifikasi 'Pesanan Sudah Diambil'.";
});

// Temporary route to fix pickup notification messages (remove emoji and update text)
Route::get('/fix-pickup-notifications', function () {
    $updated = 0;
    
    // Get all order_picked_up notifications
    $notifications = \App\Models\Notification::where('type', 'order_picked_up')->get();
    
    foreach ($notifications as $notif) {
        $titleChanged = false;
        $messageChanged = false;
        
        // Remove ✅ from title
        if (str_contains($notif->title, '✅')) {
            $notif->title = str_replace(' ✅', '', $notif->title);
            $notif->title = str_replace('✅', '', $notif->title);
            $titleChanged = true;
        }
        
        // Update message to simpler version
        if (str_contains($notif->message, 'Semoga Anda menyukai buket dari kami')) {
            $notif->message = preg_replace('/Semoga Anda menyukai buket dari kami!?/', '', $notif->message);
            $notif->message = rtrim($notif->message, ' ');
            $messageChanged = true;
        }
        
        if ($titleChanged || $messageChanged) {
            $notif->save();
            $updated++;
        }
    }
    
    return "Fixed! Updated {$updated} notifications.";
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Google OAuth
Route::get('auth/google', [\App\Http\Controllers\Auth\SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [\App\Http\Controllers\Auth\SocialiteController::class, 'handleGoogleCallback']);

// Customer Routes (Protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/custom-order', [CustomOrderController::class, 'create'])->name('custom.create');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    
    Route::get('/payment/{order}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{order}', [PaymentController::class, 'process'])->name('payment.process');
    
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}/status', [OrderController::class, 'status'])->name('orders.status');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/info', [ProfileController::class, 'updateInfo'])->name('profile.update-info');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'userIndex'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
});

// Florist Routes
Route::middleware(['auth', 'role:florist'])->prefix('florist')->name('florist.')->group(function () {
    Route::get('/dashboard', [FloristController::class, 'dashboard'])->name('dashboard');
    
    // Orders
    Route::get('/orders/custom', [FloristController::class, 'customOrders'])->name('orders.custom');
    Route::get('/orders/ready-made', [FloristController::class, 'readyMadeOrders'])->name('orders.ready_made');
    Route::get('/orders/{order}', [FloristController::class, 'showOrder'])->name('orders.show');
    Route::post('/orders/{order}/status', [FloristController::class, 'updateStatus'])->name('orders.update-status');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/info', [ProfileController::class, 'updateInfo'])->name('profile.update-info');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
});

// Owner Routes
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');
    Route::get('/reports', [OwnerController::class, 'reports'])->name('reports');
    Route::get('/reports/pdf', [OwnerController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/excel', [OwnerController::class, 'exportExcel'])->name('reports.excel');
    Route::get('/product-analysis', [OwnerController::class, 'productAnalysis'])->name('product-analysis');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/info', [ProfileController::class, 'updateInfo'])->name('profile.update-info');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
    
    // Catalog Management
    Route::get('/catalog', [App\Http\Controllers\OwnerCatalogController::class, 'index'])->name('catalog.index');
    Route::get('/catalog/export', [App\Http\Controllers\OwnerCatalogController::class, 'exportData'])->name('catalog.export');
    
    // Ready-Made Products
    Route::get('/products', [App\Http\Controllers\OwnerProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [App\Http\Controllers\OwnerProductController::class, 'create'])->name('products.create');
    Route::post('/products', [App\Http\Controllers\OwnerProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [App\Http\Controllers\OwnerProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [App\Http\Controllers\OwnerProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [App\Http\Controllers\OwnerProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{product}/toggle-active', [App\Http\Controllers\OwnerProductController::class, 'toggleActive'])->name('products.toggle-active');
    
    // Custom Elements
    Route::get('/custom-elements', [App\Http\Controllers\OwnerCustomElementController::class, 'index'])->name('custom-elements.index');
    Route::post('/custom-elements', [App\Http\Controllers\OwnerCustomElementController::class, 'store'])->name('custom-elements.store');
    Route::put('/custom-elements/{element}', [App\Http\Controllers\OwnerCustomElementController::class, 'update'])->name('custom-elements.update');
    Route::delete('/custom-elements/{element}', [App\Http\Controllers\OwnerCustomElementController::class, 'destroy'])->name('custom-elements.destroy');
});
