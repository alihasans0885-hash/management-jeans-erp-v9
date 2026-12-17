<x-app-layout>
    <x-slot name="title">Add Supplier</x-slot>
    <x-slot name="headerTitle">Onboard New Supplier / Vendor</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('suppliers.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Suppliers</span>
            </a>
        </div>

        <form action="{{ route('suppliers.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-6 sm:p-8 space-y-5">
            @csrf

            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-base font-bold text-slate-900">Supplier Company Profile</h3>
                <p class="text-xs text-slate-500">Record supplier procurement contact, tax registration and opening balances.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Supplier / Vendor Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Apex Micro Distribution" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Corporate Entity</label>
                    <input type="text" name="company_name" placeholder="Apex Global Corp" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" placeholder="orders@vendor.com" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" placeholder="+1 (800) 000-0000" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tax / VAT Registration ID</label>
                    <input type="text" name="tax_id" placeholder="SUP-TX-9901" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Opening Payable Due ({{ $org['currency_symbol'] ?? '৳' }})</label>
                    <input type="number" step="0.01" name="opening_balance" value="0.00" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Warehouse / Freight Address</label>
                <textarea name="address" rows="2" placeholder="Industrial zone, freight gate..." class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs bg-slate-50"></textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('suppliers.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#EF4444] text-white text-xs font-bold hover:bg-rose-600 transition shadow-md shadow-rose-500/30 flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Register Supplier</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
