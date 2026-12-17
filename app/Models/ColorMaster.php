<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ColorMaster extends Model
{
    use SoftDeletes;
    protected $table = 'color_master';
    protected $guarded = ['id'];

    public function shades(): HasMany
    {
        return $this->hasMany(ShadeMaster::class, 'color_id');
    }
}
