<?php

namespace App\Services;

use App\Models\Order;
use App\Models\CustomElement;

class StockService
{
    /**
     * Calculate stock status for a specific order.
     * Returns: 'Tersedia', 'Terbatas', or 'Habis'
     */
    public function getOrderStockStatus(Order $order): string
    {
        $status = 'Tersedia';

        if ($order->type === 'custom') {
            foreach ($order->orderItems as $item) {
                if ($item->custom_details) {
                    $details = $item->custom_details;
                    
                    if (is_string($details)) {
                        $details = json_decode($details, true) ?: [];
                    }

                    if (!is_array($details)) continue;
                    
                    // We check names for flower, color, and paper (cellophane)
                    // In a more advanced system, we might use IDs
                    $elementNames = array_filter([
                        $details['flower'] ?? null,
                        $details['color'] ?? null,
                        $details['paper'] ?? $details['cellophane'] ?? null,
                    ], fn($val) => is_scalar($val) && !empty($val));

                    if (empty($elementNames)) continue;

                    $elements = CustomElement::whereIn('name', $elementNames)->get();

                    foreach ($elements as $element) {
                        if ($element->stock_quantity !== null) {
                            if ($element->stock_quantity <= 0) {
                                return 'Habis';
                            } elseif ($element->stock_quantity < 5) {
                                $status = 'Terbatas';
                            }
                        }
                    }
                }
            }
        } else {
            // Ready-made orders check product stock
            foreach ($order->orderItems as $item) {
                if ($item->product) {
                    if ($item->product->stock_quantity <= 0) {
                        return 'Habis';
                    } elseif ($item->product->stock_quantity < 5) {
                        $status = 'Terbatas';
                    }
                }
            }
        }

        return $status;
    }

    /**
     * Calculate available stock count for a specific order.
     * Returns: integer (bottleneck quantity)
     */
    public function getOrderStockCount(Order $order): int
    {
        if ($order->type === 'custom') {
            $details = null;
            foreach ($order->orderItems as $item) {
                if ($item->custom_details) {
                    $details = $item->custom_details;
                    break; 
                }
            }

            if (!$details) return 0;

            if (is_string($details)) {
                $details = json_decode($details, true) ?: [];
            }
            if (!is_array($details)) return 0;

            // Extract IDs if available, otherwise names
            $elementIds = [];
            $elementNames = [];

            foreach (['flower', 'color', 'paper', 'cellophane', 'size'] as $type) {
                $idKey = $type . ($type === 'flower' || $type === 'color' ? '_ids' : '_id');
                if (isset($details[$idKey])) {
                    $ids = is_array($details[$idKey]) ? $details[$idKey] : [$details[$idKey]];
                    $elementIds = array_merge($elementIds, $ids);
                } else {
                    $name = $details[$type] ?? null;
                    if ($name && is_scalar($name)) {
                        $elementNames[] = $name;
                    }
                }
            }

            $elementIds = array_filter(array_unique($elementIds));
            $elementNames = array_filter(array_unique($elementNames));

            $elements = collect();
            if (!empty($elementIds)) {
                $elements = $elements->concat(CustomElement::whereIn('id', $elementIds)->get());
            }
            if (!empty($elementNames)) {
                $elements = $elements->concat(CustomElement::whereIn('name', $elementNames)->get());
            }

            // Deduplicate by ID
            $elements = $elements->unique('id');

            // Calculate Bottleneck Stock
            $multiplier = 1;
            $sizeElement = $elements->where('type', 'size')->first();
            if ($sizeElement) {
                $multiplier = (float) $sizeElement->price_modifier ?: 1;
            }

            $flowerElements = $elements->where('type', 'flower');
            $colorElements = $elements->where('type', 'color');
            $paperElements = $elements->where('type', 'paper');

            // Flower bottleneck
            $minFlowerStock = null;
            foreach ($flowerElements as $fe) {
                if ($minFlowerStock === null || $fe->stock_quantity < $minFlowerStock) {
                    $minFlowerStock = $fe->stock_quantity;
                }
            }
            $maxFromFlowers = ($minFlowerStock !== null) ? floor(($minFlowerStock * $flowerElements->count()) / $multiplier) : 999999;

            // Color bottleneck
            $minColorStock = null;
            foreach ($colorElements as $ce) {
                if ($minColorStock === null || $ce->stock_quantity < $minColorStock) {
                    $minColorStock = $ce->stock_quantity;
                }
            }
            $maxFromColors = ($minColorStock !== null) ? floor(($minColorStock * $colorElements->count()) / $multiplier) : 999999;

            // Paper bottleneck
            $minPaperStock = null;
            foreach ($paperElements as $pe) {
                if ($minPaperStock === null || $pe->stock_quantity < $minPaperStock) {
                    $minPaperStock = $pe->stock_quantity;
                }
            }
            $maxFromPaper = ($minPaperStock !== null) ? $minPaperStock : 999999; // No multiplier for paper usually?

            // Final bottleneck
            $calculatedProductStock = min($maxFromFlowers, $maxFromColors, $maxFromPaper);
            
            return ($calculatedProductStock === 999999) ? 0 : (int)$calculatedProductStock;

        } else {
            // Ready-made orders check product stock
            $minStock = 999999;
            $hasProduct = false;
            foreach ($order->orderItems as $item) {
                if ($item->product) {
                    $hasProduct = true;
                    if ($item->product->stock_quantity < $minStock) {
                        $minStock = $item->product->stock_quantity;
                    }
                }
            }
            if (!$hasProduct) return 0;
            return $minStock === 999999 ? 0 : $minStock;
        }
    }

    /**
     * Get a comprehensive stock summary for an order.
     * Includes both product stock and material stock.
     */
    public function getRelatedStockSummary(Order $order): array
    {
        $summary = [];

        foreach ($order->orderItems as $item) {
            // 1. Add Product Stock (if ready-made)
            if ($order->type === 'ready_made' && $item->product) {
                $status = $this->getStatusFromQuantity($item->product->stock_quantity);
                $summary[] = [
                    'name' => $item->product->name,
                    'type' => 'Produk Ready-Made',
                    'stock' => $item->product->stock_quantity,
                    'status' => $status,
                    'image' => $item->product->image_path,
                ];

                // 2. Add Material Stock for Ready-Made Product
                $materialNames = array_filter([
                    $item->product->flower_type,
                    $item->product->color,
                    $item->product->paper_type,
                    $item->product->size,
                ], fn($val) => is_scalar($val) && !empty($val));

                if (!empty($materialNames)) {
                    $elements = CustomElement::whereIn('name', $materialNames)->get();
                    foreach ($elements as $element) {
                        // Exclude 'size' from stock summary as requested
                        if ($element->type === 'size') {
                            continue;
                        }

                        $summary[] = [
                            'name' => $element->name,
                            'type' => $this->getElementTypeName($element->type),
                            'stock' => $element->stock_quantity,
                            'status' => $this->getStatusFromQuantity($element->stock_quantity),
                            'image' => $element->image_path,
                        ];
                    }
                }
            }

            // 3. Add Custom Order Elements and Product Stock
            if ($order->type === 'custom' && $item->custom_details) {
                $details = $item->custom_details;
                if (is_string($details)) {
                    $details = json_decode($details, true) ?: [];
                }

                if (is_array($details)) {
                    // Extract IDs if available, otherwise names
                    $elementIds = [];
                    $elementNames = [];

                    foreach (['flower', 'color', 'paper', 'cellophane', 'size'] as $type) {
                        $idKey = $type . ($type === 'flower' || $type === 'color' ? '_ids' : '_id');
                        if (isset($details[$idKey])) {
                            $ids = is_array($details[$idKey]) ? $details[$idKey] : [$details[$idKey]];
                            $elementIds = array_merge($elementIds, $ids);
                        } else {
                            $name = $details[$type] ?? null;
                            if ($name && is_scalar($name)) {
                                $elementNames[] = $name;
                            }
                        }
                    }

                    $elementIds = array_filter(array_unique($elementIds));
                    $elementNames = array_filter(array_unique($elementNames));

                    $elements = collect();
                    if (!empty($elementIds)) {
                        $elements = $elements->concat(CustomElement::whereIn('id', $elementIds)->get());
                    }
                    if (!empty($elementNames)) {
                        $elements = $elements->concat(CustomElement::whereIn('name', $elementNames)->get());
                    }

                    // Deduplicate by ID
                    $elements = $elements->unique('id');

                    // Calculate Bottleneck Stock following customer view logic
                    $multiplier = 1;
                    $sizeElement = $elements->where('type', 'size')->first();
                    if ($sizeElement) {
                        $multiplier = (float) $sizeElement->price_modifier ?: 1;
                    }

                    $flowerElements = $elements->where('type', 'flower');
                    $colorElements = $elements->where('type', 'color');
                    $paperElements = $elements->where('type', 'paper');

                    // Flower bottleneck
                    $minFlowerStock = null;
                    foreach ($flowerElements as $fe) {
                        if ($minFlowerStock === null || $fe->stock_quantity < $minFlowerStock) {
                            $minFlowerStock = $fe->stock_quantity;
                        }
                    }
                    $maxFromFlowers = ($minFlowerStock !== null) ? floor(($minFlowerStock * $flowerElements->count()) / $multiplier) : INF;

                    // Color bottleneck
                    $minColorStock = null;
                    foreach ($colorElements as $ce) {
                        if ($minColorStock === null || $ce->stock_quantity < $minColorStock) {
                            $minColorStock = $ce->stock_quantity;
                        }
                    }
                    $maxFromColors = ($minColorStock !== null) ? floor(($minColorStock * $colorElements->count()) / $multiplier) : INF;

                    // Paper bottleneck
                    $minPaperStock = null;
                    foreach ($paperElements as $pe) {
                        if ($minPaperStock === null || $pe->stock_quantity < $minPaperStock) {
                            $minPaperStock = $pe->stock_quantity;
                        }
                    }
                    $maxFromPaper = ($minPaperStock !== null) ? $minPaperStock : INF;

                    // Final bottleneck
                    $calculatedProductStock = min($maxFromFlowers, $maxFromColors, $maxFromPaper);
                    if ($calculatedProductStock === INF) $calculatedProductStock = 0;

                    // Add Produk Custom Stock
                    $productName = ($item->product) ? $item->product->name : 'Custom Bouquet';
                    $productImage = ($item->product) ? $item->product->image_path : null;
                    
                    $summary[] = [
                        'name' => $productName,
                        'type' => 'Produk Custom',
                        'stock' => $calculatedProductStock,
                        'status' => $this->getStatusFromQuantity($calculatedProductStock),
                        'image' => $productImage,
                    ];

                    // Add individual elements (excluding size)
                    foreach ($elements as $element) {
                        if ($element->type === 'size') {
                            continue;
                        }

                        $summary[] = [
                            'name' => $element->name,
                            'type' => $this->getElementTypeName($element->type),
                            'stock' => $element->stock_quantity,
                            'status' => $this->getStatusFromQuantity($element->stock_quantity),
                            'image' => $element->image_path,
                        ];
                    }
                }
            }
        }

        // Final deduplication for summary across items
        return collect($summary)->unique(function ($item) {
            return $item['name'] . '-' . $item['type'];
        })->values()->all();
    }

    /**
     * Map material type to human-readable label.
     */
    private function getElementTypeName(string $type): string
    {
        $types = [
            'flower' => 'Jenis Bunga',
            'color' => 'Warna Bunga',
            'paper' => 'Kertas Cellophane',
            'size' => 'Ukuran',
            'theme' => 'Tema Design',
        ];

        return $types[$type] ?? 'Material';
    }

    /**
     * Helper to get status string from quantity.
     */
    public function getStatusFromQuantity($quantity): string
    {
        if ($quantity === null) return 'Tersedia';
        if ($quantity <= 0) return 'Habis';
        if ($quantity < 5) return 'Terbatas';
        return 'Tersedia';
    }

    /**
     * Get detailed stock availability for custom elements.
     */
    public function getDetailedCustomStock($customDetails): array
    {
        if (is_string($customDetails)) {
            $customDetails = json_decode($customDetails, true) ?: [];
        }

        if (!is_array($customDetails)) {
            return [];
        }

        $result = [];

        foreach (['flower', 'color', 'paper', 'cellophane', 'size'] as $type) {
            $idKey = $type . ($type === 'flower' || $type === 'color' ? '_ids' : '_id');
            $nameKey = $type;
            
            $resultKey = $type === 'cellophane' ? 'paper' : $type;
            
            // Skip if this is 'cellophane' and we already have a valid 'paper' entry
            if ($type === 'cellophane' && isset($result['paper']) && $result['paper']['name'] !== '-') {
                continue;
            }

            $element = null;
            $name = $customDetails[$nameKey] ?? '-';

            // Try to find by ID first
            if (isset($customDetails[$idKey])) {
                $ids = is_array($customDetails[$idKey]) ? $customDetails[$idKey] : [$customDetails[$idKey]];
                $ids = array_filter($ids);
                if (!empty($ids)) {
                    // Get the first one for the main image/status
                    $element = CustomElement::find($ids[0]);
                }
            }

            // Fallback to name if not found by ID
            if (!$element && $name !== '-') {
                $element = CustomElement::where('name', $name)->first();
            }

            if ($element) {
                $status = $this->getStatusFromQuantity($element->stock_quantity);
                $result[$resultKey] = [
                    'name' => $name,
                    'status' => $status,
                    'stock' => $element->stock_quantity,
                    'image' => $element->image_path
                ];
            } else {
                // Only set if not already set by a previous key (e.g. 'paper')
                if (!isset($result[$resultKey]) || $result[$resultKey]['name'] === '-') {
                    $result[$resultKey] = [
                        'name' => $name,
                        'status' => 'Tidak Ditemukan',
                        'stock' => 0
                    ];
                }
            }
        }

        return $result;
    }
    /**
     * Get stock information for all custom elements.
     */
    public function getAllCustomStock(): array
    {
        $elements = CustomElement::all();
        $summary = [];

        foreach ($elements as $element) {
            $summary[] = [
                'name' => $element->name,
                'type' => $this->getElementTypeName($element->type),
                'stock' => $element->stock_quantity,
                'status' => $this->getStatusFromQuantity($element->stock_quantity),
                'image' => $element->image_path,
            ];
        }

        return $summary;
    }
}
