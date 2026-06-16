<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CustomElement;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'price',
        'description',
        'image_path',
        'stock_status',
        'stock_quantity',
        'is_active',
        'flower_type',
        'color',
        'paper_type',
        'theme',
        'size',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'stock_quantity' => 'integer',
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    public function scopeReadyMade($query)
    {
        return $query->where('category', 'ready_made');
    }

    // Methods
    public function isAvailable()
    {
        return $this->stock_status === 'in_stock' && $this->stock_quantity > 0;
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * Calculate real-time stock from custom_elements based on product composition.
     * This considers the actual stock of flowers, colors, and paper used in the product.
     */
    public function getCalculatedStockAttribute()
    {
        // Get size multiplier
        $size = CustomElement::where('type', 'size')->where('name', $this->size)->first();
        $multiplier = $size ? (int) $size->price_modifier : 1;
        
        if ($multiplier <= 0) {
            return 0;
        }

        $minStock = PHP_INT_MAX;
        
        // Get flowers used in this product
        if ($this->flower_type) {
            $flowerNames = array_map('trim', explode(',', $this->flower_type));
            $flowerCount = count($flowerNames);
            
            foreach ($flowerNames as $flowerName) {
                $flower = CustomElement::where('type', 'flower')->where('name', $flowerName)->first();
                if ($flower && $flower->stock_quantity !== null) {
                    // Calculate how many bouquets can be made from this flower
                    // Each bouquet uses (multiplier / flowerCount) stems of each flower type
                    $bouquetsFromThisFlower = floor(($flower->stock_quantity * $flowerCount) / $multiplier);
                    $minStock = min($minStock, $bouquetsFromThisFlower);
                }
            }
        }
        
        // Get colors used in this product
        if ($this->color) {
            $colorNames = array_map('trim', explode(',', $this->color));
            $colorCount = count($colorNames);
            
            foreach ($colorNames as $colorName) {
                $color = CustomElement::where('type', 'color')->where('name', $colorName)->first();
                if ($color && $color->stock_quantity !== null) {
                    $bouquetsFromThisColor = floor(($color->stock_quantity * $colorCount) / $multiplier);
                    $minStock = min($minStock, $bouquetsFromThisColor);
                }
            }
        }
        
        // Get paper used in this product
        if ($this->paper_type) {
            $paper = CustomElement::where('type', 'paper')->where('name', $this->paper_type)->first();
            if ($paper && $paper->stock_quantity !== null) {
                $minStock = min($minStock, $paper->stock_quantity);
            }
        }
        
        return $minStock === PHP_INT_MAX ? $this->stock_quantity : $minStock;
    }

    /**
     * Synchronize the database stock_quantity with the real-time calculated stock.
     */
    public function syncStockQuantity()
    {
        $this->stock_quantity = $this->calculated_stock;
        $this->saveQuietly(); // Use saveQuietly to avoid triggering observers if any
    }

    /**
     * Synchronize stock for all products that use a specific material name.
     */
    public static function syncAllRelatedStock($materialName)
    {
        if (!$materialName) return;

        // Search for products containing this material in flower_type, color, or paper_type
        $products = self::where('flower_type', 'like', "%{$materialName}%")
            ->orWhere('color', 'like', "%{$materialName}%")
            ->orWhere('paper_type', 'like', "%{$materialName}%")
            ->get();

        foreach ($products as $product) {
            $product->syncStockQuantity();
        }
    }
}
