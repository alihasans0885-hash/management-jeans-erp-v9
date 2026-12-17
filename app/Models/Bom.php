<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bom extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'batch_size' => 'decimal:2',
        'labor_cost' => 'decimal:2',
        'overhead_cost' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BomItem::class);
    }

    public function productionOrders(): HasMany
    {
        return $this->hasMany(ProductionOrder::class);
    }

    public function getTotalCostAttribute(): float
    {
        $materialCost = $this->items->sum('total_cost');
        return (float) ($materialCost + $this->labor_cost + $this->overhead_cost);
    }

    public function getCostPerUnitAttribute(): float
    {
        $size = max(1, (float) $this->batch_size);
        return (float) ($this->total_cost / $size);
    }
}
