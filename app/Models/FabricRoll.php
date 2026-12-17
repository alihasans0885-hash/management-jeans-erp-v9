<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FabricRoll extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'roll_weight' => 'decimal:2',
        'original_length' => 'decimal:2',
        'remaining_length' => 'decimal:2',
        'received_date' => 'date',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available' && $this->remaining_length > 0;
    }
}
