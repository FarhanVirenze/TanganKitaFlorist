<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Notification;

$notifications = Notification::all();
foreach ($notifications as $n) {
    echo "ID {$n->id}: [{$n->title}]\n";
}
