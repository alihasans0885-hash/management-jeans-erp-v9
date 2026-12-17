<x-app-layout>
    <x-slot name="title">Edit Vendor</x-slot>
    <x-slot name="headerTitle">Edit Vendor Profile</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('suppliers.show', $supplier->id) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Vendor Overview</span>
            </a>
        </div>

        <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-6 sm:p-8 space-y-5">
            @csrf
            @method('PUT')

            <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Edit Vendor Information</h3>
                    <p class="text-xs text-slate-500">Update company credentials, tax identity, and contacts.</p>
                </div>
                <span class="text-xs font-mono font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-md">ID: SUP-{{ str_pad($supplier->id, 4, '0', STR_PAD_LEFT) }}</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Company / Vendor Name *</label>
                    <input type="text" name="name" value="{{ old('name', $supplier->name) }}" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Trade / Legal Name</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $supplier->company_name) }}" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tax / VAT ID</label>
                    <input type="text" name="tax_id" value="{{ old('tax_id', $supplier->tax_id) }}" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Office / Warehouse Address</label>
                    <input type="text" name="address" value="{{ old('address', $supplier->address) }}" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <button type="button" onclick="if(confirm('Archive this vendor?')) document.getElementById('delete-supplier-form').submit();" class="text-xs font-bold text-rose-600 hover:text-rose-800 transition flex items-center gap-1">
                    <i data-lucide="trash-2" class="w-4 h-4"></i> Archive Vendor
                </button>
                <div class="flex items-center gap-3">
                    <a href="{{ route('suppliers.show', $supplier->id) }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Cancel</a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition shadow-md shadow-[#635BFF]/30 flex items-center gap-1.5">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Update Vendor</span>
                    </button>
                </div>
            </div>
        </form>

        <form id="delete-supplier-form" action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</x-app-layout>
