<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErpRestore extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'backup_created_at' => 'datetime',
        'details' => 'array',
        'tables_restored' => 'integer',
        'files_restored' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }

    public function safetyBackup(): BelongsTo
    {
        return $this->belongsTo(ErpBackup::class, 'safety_backup_id');
    }
}
