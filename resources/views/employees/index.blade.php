<x-app-layout>
    <x-slot name="title">Employees & Payroll</x-slot>
    <x-slot name="headerTitle">Human Resources & Payroll Management</x-slot>

    <!-- Top Action / Add Employee Modal -->
    <div class="flex items-center justify-between mb-6" x-data="{ empModal: false, payrollModal: false }">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Personnel & Staff Directory</h3>
            <p class="text-xs text-slate-500">Employee records, salary structures and monthly automated payroll generation</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="payrollModal = true" class="px-3.5 py-2 rounded-xl bg-purple-50 text-[#635BFF] text-xs font-bold hover:bg-purple-100 transition flex items-center gap-1.5 border border-purple-200">
                <i data-lucide="receipt" class="w-4 h-4"></i>
                <span>Generate Monthly Payroll</span>
            </button>
            <button type="button" @click="empModal = true" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Enroll Employee</span>
            </button>
        </div>

        <!-- GENERATE PAYROLL MODAL -->
        <div x-show="payrollModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-200" @click.away="payrollModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Run Automated Monthly Payroll</h3>
                    <button type="button" @click="payrollModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                <form action="{{ route('employees.payroll') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Target Payroll Month *</label>
                        <input type="month" name="month_year" value="{{ date('Y-m') }}" required class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 font-bold">
                    </div>
                    <p class="text-slate-500 text-[11px] leading-relaxed">
                        This will generate payslips for all active employees based on their configured salary structures.
                    </p>
                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="payrollModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#635BFF] text-white font-bold hover:bg-[#5249e0] transition">Run Payroll</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ADD EMPLOYEE MODAL -->
        <div x-show="empModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200" @click.away="empModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Enroll New Employee</h3>
                    <button type="button" @click="empModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                <form action="{{ route('employees.store') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Full Name *</label>
                        <input type="text" name="name" required placeholder="Employee Name" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Department *</label>
                            <input type="text" name="department" required placeholder="Sales, Tech, HR..." class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Designation *</label>
                            <input type="text" name="designation" required placeholder="Job title" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Base Monthly Salary ({{ $org['currency_symbol'] ?? '৳' }}) *</label>
                            <input type="number" step="0.01" name="basic_salary" required placeholder="0.00" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Joining Date *</label>
                            <input type="date" name="joining_date" value="{{ date('Y-m-d') }}" required class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Corporate Email</label>
                            <input type="email" name="email" placeholder="staff@inomanage.com" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Phone</label>
                            <input type="text" name="phone" placeholder="+1 (555) 000-0000" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                        </div>
                    </div>
                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="empModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#635BFF] text-white font-bold hover:bg-[#5249e0] transition">Save Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4 font-mono">Employee ID</th>
                        <th class="py-3 px-4">Name</th>
                        <th class="py-3 px-4">Department</th>
                        <th class="py-3 px-4">Designation</th>
                        <th class="py-3 px-4">Contact</th>
                        <th class="py-3 px-4 text-right">Basic Salary</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($employees as $emp)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-slate-700">{{ $emp->employee_id }}</td>
                            <td class="py-3 px-4 font-bold text-slate-900">{{ $emp->name }}</td>
                            <td class="py-3 px-4 text-slate-600 font-medium">{{ $emp->department }}</td>
                            <td class="py-3 px-4 text-slate-500">{{ $emp->designation }}</td>
                            <td class="py-3 px-4 text-slate-500">{{ $emp->phone ?? $emp->email ?? '—' }}</td>
                            <td class="py-3 px-4 text-right font-black text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($emp->basic_salary, 2) }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-700">
                                    {{ $emp->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
