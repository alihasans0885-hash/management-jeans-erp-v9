<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WashOrder extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    public function productionOrder(): BelongsTo
    {
        return $this->belongsTo(ProductionOrder::class, 'production_order_id');
    }

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(WashRecipe::class, 'wash_recipe_id');
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class, 'machine_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function consumptions(): HasMany
    {
        return $this->hasMany(WashDyeConsumption::class, 'wash_order_id');
    }

    public function qc(): HasOne
    {
        return $this->hasOne(WashDyeQc::class, 'wash_order_id');
    }
}
