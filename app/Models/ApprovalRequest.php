<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApprovalRequest extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'amount' => 'decimal:2',
        'actioned_at' => 'datetime',
    ];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    public function getReferenceRecordAttribute()
    {
        if ($this->approval_type === 'requisition') {
            return StoreRequisition::with(['items.product', 'warehouse'])->find($this->reference_id);
        }
        if ($this->approval_type === 'purchase_order') {
            return Purchase::with(['items.product', 'supplier'])->find($this->reference_id);
        }
        return null;
    }
}
