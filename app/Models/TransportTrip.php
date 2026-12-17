<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransportTrip extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'departure_time' => 'datetime',
        'expected_arrival' => 'datetime',
        'actual_arrival' => 'datetime',
        'fuel_cost' => 'decimal:2',
        'toll_and_charges' => 'decimal:2',
        'driver_allowance' => 'decimal:2',
        'total_trip_cost' => 'decimal:2',
        'distance_km' => 'decimal:2',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function deliveryChallan(): BelongsTo
    {
        return $this->belongsTo(DeliveryChallan::class);
    }

    public function gatePasses(): HasMany
    {
        return $this->hasMany(GatePass::class);
    }
}
