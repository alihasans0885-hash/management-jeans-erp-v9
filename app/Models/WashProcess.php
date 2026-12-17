<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WashProcess extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    public function recipes(): HasMany
    {
        return $this->hasMany(WashRecipe::class);
    }
}
