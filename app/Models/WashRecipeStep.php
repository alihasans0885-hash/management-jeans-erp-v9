<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WashRecipeStep extends Model
{
    protected $guarded = ['id'];

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(WashRecipe::class, 'wash_recipe_id');
    }

    public function chemical(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
