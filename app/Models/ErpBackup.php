<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ErpBackup extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'metadata' => 'array',
        'file_size' => 'integer',
        'tables_count' => 'integer',
        'records_count' => 'integer',
        'files_count' => 'integer',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function restores(): HasMany
    {
        return $this->hasMany(ErpRestore::class, 'safety_backup_id');
    }

    public function getDownloadUrlAttribute(): string
    {
        return route('admin.backups.download', $this->id);
    }
}
