<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Machine extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'installation_date' => 'date',
        'last_maintenance_date' => 'date',
        'next_maintenance_due' => 'date',
    ];

    public function logs(): HasMany
    {
        return $this->hasMany(MaintenanceLog::class);
    }
}
