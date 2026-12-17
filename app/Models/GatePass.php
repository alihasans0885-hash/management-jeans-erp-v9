<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GatePass extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'departed_at' => 'datetime',
    ];

    public function transportTrip(): BelongsTo
    {
        return $this->belongsTo(TransportTrip::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
