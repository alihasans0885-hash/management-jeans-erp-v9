@if ($invoice->due_amount > 0)
    <form method="POST" action="{{ $action }}" class="erp-pay">
        @csrf
        <h3>Record payment</h3>
        @error('amount')<p role="alert">{{ $message }}</p>@enderror
        <label>Amount<input type="number" name="amount" step="0.01" min="0.01" max="{{ $invoice->due_amount }}" value="{{ old('amount', $invoice->due_amount) }}" required></label>
        <label>Method<select name="payment_method">
            <option value="cash">Cash</option><option value="bank_transfer">Bank transfer</option><option value="cheque">Cheque</option><option value="mobile_banking">Mobile banking</option>
        </select></label>
        <label>Date<input type="date" name="payment_date" value="{{ old('payment_date', now()->toDateString()) }}" required></label>
        <label>Reference<input type="text" name="transaction_reference" maxlength="100" value="{{ old('transaction_reference') }}"></label>
        <button type="submit">Save payment</button>
    </form>
@endif
