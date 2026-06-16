<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomElement extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'name',
        'price_modifier',
        'image_path',
        'is_active',
        'stock_quantity',
        'description',
    ];

    protected $casts = [
        'price_modifier' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeInStock($query)
    {
        return $query->where(function($q) {
            $q->whereNull('stock_quantity')
              ->orWhere('stock_quantity', '>', 0);
        });
    }

    // Accessors
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price_modifier, 0, ',', '.');
    }

    // Types
    const TYPE_FLOWER = 'flower';
    const TYPE_COLOR = 'color';
    const TYPE_SIZE = 'size';
    const TYPE_PAPER = 'paper';
    const TYPE_THEME = 'theme';

    public static function types()
    {
        return [
            self::TYPE_FLOWER => 'Jenis Bunga',
            self::TYPE_COLOR => 'Warna',
            self::TYPE_SIZE => 'Ukuran',
            self::TYPE_PAPER => 'Kertas Cellophane',
            self::TYPE_THEME => 'Tema Buket',
        ];
    }

    /**
     * Get the colors associated with the flower.
     */
    public function colors()
    {
        return $this->belongsToMany(CustomElement::class, 'flower_color', 'flower_id', 'color_id');
    }

    /**
     * Get the flowers associated with the color.
     */
    public function flowers()
    {
        return $this->belongsToMany(CustomElement::class, 'flower_color', 'color_id', 'flower_id');
    }
}
