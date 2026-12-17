<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    /** Records a payment and updates the invoice and party balance together. */
    public function record(Sale|Purchase $invoice, array $data): Payment
    {
        return DB::transaction(function () use ($invoice, $data) {
            $invoice = $invoice->newQuery()->lockForUpdate()->findOrFail($invoice->getKey());
            $amount = round((float) $data['amount'], 2);

            if ($amount > round((float) $invoice->due_amount, 2)) {
                throw ValidationException::withMessages(['amount' => 'Amount is more than the due balance.']);
            }

            $isSale = $invoice instanceof Sale;
            $due = round($invoice->due_amount - $amount, 2);

            $invoice->forceFill([
                'paid_amount' => round($invoice->paid_amount + $amount, 2),
                'due_amount' => $due,
                'payment_status' => $due <= 0 ? 'paid' : 'partial',
            ])->save();

            $party = $isSale ? $invoice->customer : $invoice->supplier;
            $party?->forceFill(['current_balance' => max(0, $party->current_balance - $amount)])->save();

            return Payment::create([
                'organization_id' => $invoice->organization_id,
                'payment_no' => 'PAY-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'payment_type' => $isSale ? 'customer_due' : 'supplier_due',
                'payable_type' => $invoice::class,
                'payable_id' => $invoice->getKey(),
                'customer_id' => $isSale ? $invoice->customer_id : null,
                'supplier_id' => $isSale ? null : $invoice->supplier_id,
                'amount' => $amount,
                'payment_method' => $data['payment_method'],
                'transaction_reference' => $data['transaction_reference'] ?? null,
                'payment_date' => $data['payment_date'],
                'user_id' => auth()->id(),
            ]);
        });
    }
}
