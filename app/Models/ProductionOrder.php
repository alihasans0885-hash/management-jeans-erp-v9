<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionOrder extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'target_quantity' => 'decimal:2',
        'produced_quantity' => 'decimal:2',
        'scrap_quantity' => 'decimal:2',
        'planned_start_date' => 'date',
        'due_date' => 'date',
        'actual_start_date' => 'date',
        'completion_date' => 'date',
        'total_material_cost' => 'decimal:2',
        'total_labor_cost' => 'decimal:2',
        'total_overhead_cost' => 'decimal:2',
        'total_production_cost' => 'decimal:2',
        'unit_cost' => 'decimal:2',
    ];

    public function bom(): BelongsTo
    {
        return $this->belongsTo(Bom::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function rmWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'rm_warehouse_id');
    }

    public function assignedEngineer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_engineer_id');
    }

    public function materialIssues(): HasMany
    {
        return $this->hasMany(ProductionMaterialIssue::class);
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(QualityInspection::class);
    }

    public function getProgressPercentAttribute(): int
    {
        return match ($this->status) {
            'planned' => 10,
            'material_issued' => 35,
            'in_production' => 65,
            'qc_pending' => 85,
            'completed' => 100,
            'cancelled' => 0,
            default => 0,
        };
    }
}
