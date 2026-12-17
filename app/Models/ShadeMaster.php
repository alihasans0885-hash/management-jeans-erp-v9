<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShadeMaster extends Model
{
    use SoftDeletes;
    protected $table = 'shade_master';
    protected $guarded = ['id'];

    public function color(): BelongsTo
    {
        return $this->belongsTo(ColorMaster::class, 'color_id');
    }
}
