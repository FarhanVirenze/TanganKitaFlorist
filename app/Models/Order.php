<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'type',
        'total_price',
        'status',
        'processing_at',
        'ready_at',
        'completed_at',
        'payment_method',
        'payment_proof',
        'pickup_date',
        'notes',
        'card_message',
        'discount_amount',
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'total_price' => 'decimal:2',
        'processing_at' => 'datetime',
        'ready_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
