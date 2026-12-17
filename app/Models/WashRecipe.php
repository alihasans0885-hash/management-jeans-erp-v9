<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WashRecipe extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    public function process(): BelongsTo
    {
        return $this->belongsTo(WashProcess::class, 'wash_process_id');
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class, 'machine_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function steps(): HasMany
    {
        return $this->hasMany(WashRecipeStep::class, 'wash_recipe_id')->orderBy('step_number');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(WashOrder::class, 'wash_recipe_id');
    }
}
