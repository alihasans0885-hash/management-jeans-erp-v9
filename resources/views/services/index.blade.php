<x-app-layout>
    <x-slot name="title">Services & Workshop</x-slot>
    <x-slot name="headerTitle">Workshop Maintenance & Repair Service Center</x-slot>

    <!-- Top Action / Add Ticket Modal -->
    <div class="flex items-center justify-between mb-6" x-data="{ ticketModal: false }">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Repair Job Pipeline</h3>
            <p class="text-xs text-slate-500">Track RMA diagnostics, hardware repairs, parts billing and customer delivery</p>
        </div>
        <button type="button" @click="ticketModal = true" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Log Service Ticket</span>
        </button>

        <!-- ADD SERVICE TICKET MODAL -->
        <div x-show="ticketModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200" @click.away="ticketModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Open Hardware Service Ticket</h3>
                    <button type="button" @click="ticketModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                <form action="{{ route('services.store') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Customer / Owner *</label>
                        <select name="customer_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                            @foreach ($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Product Name *</label>
                            <input type="text" name="product_name" required placeholder="e.g. MacBook Pro 16 M3" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Serial / IMEI #</label>
                            <input type="text" name="serial_no" placeholder="SN-884129" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Labor Service Fee ({{ $org['currency_symbol'] ?? '৳' }})</label>
                            <input type="number" step="0.01" name="service_charge" value="50.00" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Priority</label>
                            <select name="priority" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 font-bold">
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                                <option value="low">Low</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Reported Issue Description *</label>
                        <textarea name="issue_description" rows="2" required placeholder="Symptoms reported by client..." class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50"></textarea>
                    </div>
                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="ticketModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#635BFF] text-white font-bold hover:bg-[#5249e0] transition">Create Ticket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tickets Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Ticket #</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4">Device</th>
                        <th class="py-3 px-4">Issue Description</th>
                        <th class="py-3 px-4 text-center">Priority</th>
                        <th class="py-3 px-4 text-right">Service Cost</th>
                        <th class="py-3 px-4 text-center">Repair Pipeline Status</th>
                        <th class="py-3 px-4 text-right">Update Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($tickets as $t)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-[#635BFF]">{{ $t->ticket_no }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $t->customer->name ?? 'Customer' }}</td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-900 block">{{ $t->product_name }}</span>
                                <span class="text-[10px] font-mono text-slate-400">SN: {{ $t->serial_no ?? 'N/A' }}</span>
                            </td>
                            <td class="py-3 px-4 text-slate-600 max-w-xs truncate">{{ $t->issue_description }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    {{ $t->priority === 'urgent' ? 'bg-red-100 text-red-700' : ($t->priority === 'high' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
                                    {{ $t->priority }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-black text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($t->total_amount, 2) }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    {{ $t->status === 'completed' || $t->status === 'delivered' ? 'bg-emerald-100 text-emerald-700' : ($t->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ str_replace('_', ' ', $t->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <form action="{{ route('services.status', $t->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="py-1 px-2 rounded-lg border border-slate-200 text-[10px] font-bold bg-white text-slate-700">
                                        <option value="pending" {{ $t->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="diagnosing" {{ $t->status === 'diagnosing' ? 'selected' : '' }}>Diagnosing</option>
                                        <option value="in_progress" {{ $t->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="waiting_parts" {{ $t->status === 'waiting_parts' ? 'selected' : '' }}>Waiting Parts</option>
                                        <option value="completed" {{ $t->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="delivered" {{ $t->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">No active workshop repair tickets.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($tickets->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
