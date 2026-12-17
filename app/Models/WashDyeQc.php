<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WashDyeQc extends Model
{
    protected $guarded = ['id'];

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }

    public function washOrder(): BelongsTo
    {
        return $this->belongsTo(WashOrder::class, 'wash_order_id');
    }

    public function dyeOrder(): BelongsTo
    {
        return $this->belongsTo(DyeOrder::class, 'dye_order_id');
    }
}
