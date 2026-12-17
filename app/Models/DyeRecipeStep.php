<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DyeRecipeStep extends Model
{
    protected $guarded = ['id'];

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(DyeRecipe::class, 'dye_recipe_id');
    }

    public function dyeProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
