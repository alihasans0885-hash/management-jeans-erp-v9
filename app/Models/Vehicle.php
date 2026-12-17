<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'capacity_tons' => 'decimal:2',
        'current_meter_reading' => 'decimal:2',
    ];

    public function trips(): HasMany
    {
        return $this->hasMany(TransportTrip::class);
    }

    public function gatePasses(): HasMany
    {
        return $this->hasMany(GatePass::class, 'vehicle_no', 'vehicle_no');
    }

    public function getActiveTripAttribute()
    {
        return $this->trips()->whereIn('status', ['loading', 'in_transit'])->latest()->first();
    }
}
