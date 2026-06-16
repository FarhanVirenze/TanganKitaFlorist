<?php

use Illuminate\Support\Facades\Route;
use App\Models\Notification;

// Temporary route to fix pickup notification messages
Route::get('/fix-pickup-notifications', function () {
    // Update customer notifications
    $customerUpdated = Notification::where('type', 'order_picked_up')
        ->where('title', 'like', '%✅%')
        ->update([
            'title' => \DB::raw("REPLACE(title, ' ✅', '')"),
        ]);
    
    // Update messages to remove "Semoga Anda menyukai buket dari kami!"
    $messageUpdated = Notification::where('type', 'order_picked_up')
        ->where('message', 'like', '%Semoga Anda menyukai buket dari kami%')
        ->get();
    
    foreach ($messageUpdated as $notif) {
        $newMessage = str_replace(' Semoga Anda menyukai buket dari kami!', '!', $notif->message);
        $notif->update(['message' => $newMessage]);
    }
    
    return "Fixed! Updated {$customerUpdated} notification titles and " . count($messageUpdated) . " messages.";
});
