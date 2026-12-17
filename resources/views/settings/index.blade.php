@extends('layouts.app')

@section('title', 'System Settings & Admin Control')

@section('content')
<div class="space-y-6" x-data="{ 
    tab: '{{ session('tab') ?? (request('tab') ?? ($errors->hasAny(['company_name','tagline','sub_title','address','company_email','company_phone','currency','currency_symbol','tax_number','logo','login_title','login_badge','login_subtitle','login_button_text']) ? 'general' : ($errors->hasAny(['name','role','email','password']) ? 'profile' : 'general'))) }}',
    adminName: '{{ addslashes(auth()->user()->name ?? 'Administrator') }}',
    adminRole: '{{ addslashes(auth()->user()->role ?? 'Super Admin') }}',
    showAddUserModal: false,
    showEditUserModal: false,
    editUser: {
        id: null,
        name: '',
        email: '',
        role: '',
        branch_id: '',
        is_active: true
    },
    openEditModal(user) {
        this.editUser = { ...user };
        this.showEditUserModal = true;
    }
}">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">System Settings & Administration</h1>
            <p class="text-sm text-slate-500 mt-1">Manage your admin profile, corporate identity, login portal, user credentials, and security audit trails.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span> System Operational
            </span>
        </div>
    </div>

    <!-- Global Alert Messages -->
    @if(session('success'))
    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-start gap-3 shadow-xs">
        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5"></i>
        <div class="flex-1 font-medium">{{ session('success') }}</div>
    </div>
    @endif

    @if($errors->any())
    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm shadow-xs">
        <div class="flex items-center gap-2 font-semibold mb-1">
            <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600"></i>
            <span>Please resolve the following input errors:</span>
        </div>
        <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-700 ml-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Navigation Tabs -->
    <div class="flex border-b border-slate-200 gap-2 sm:gap-6 overflow-x-auto">
        <button @click="tab = 'general'; window.history.replaceState(null, '', '?tab=general')" :class="tab === 'general' ? 'border-[#635BFF] text-[#635BFF] font-semibold' : 'border-transparent text-slate-500 hover:text-slate-800'" class="pb-3 text-sm border-b-2 flex items-center gap-2 transition-colors whitespace-nowrap cursor-pointer">
            <i data-lucide="building-2" class="w-4 h-4"></i> Company Profile & Branding
        </button>
        <button @click="tab = 'profile'; window.history.replaceState(null, '', '?tab=profile')" :class="tab === 'profile' ? 'border-[#635BFF] text-[#635BFF] font-semibold' : 'border-transparent text-slate-500 hover:text-slate-800'" class="pb-3 text-sm border-b-2 flex items-center gap-2 transition-colors whitespace-nowrap cursor-pointer">
            <i data-lucide="user-check" class="w-4 h-4"></i> My Admin Profile & Role
        </button>
        <button @click="tab = 'users'; window.history.replaceState(null, '', '?tab=users')" :class="tab === 'users' ? 'border-[#635BFF] text-[#635BFF] font-semibold' : 'border-transparent text-slate-500 hover:text-slate-800'" class="pb-3 text-sm border-b-2 flex items-center gap-2 transition-colors whitespace-nowrap cursor-pointer">
            <i data-lucide="users" class="w-4 h-4"></i> Team & Access Control
        </button>
        <button @click="tab = 'audit'; window.history.replaceState(null, '', '?tab=audit')" :class="tab === 'audit' ? 'border-[#635BFF] text-[#635BFF] font-semibold' : 'border-transparent text-slate-500 hover:text-slate-800'" class="pb-3 text-sm border-b-2 flex items-center gap-2 transition-colors whitespace-nowrap cursor-pointer">
            <i data-lucide="shield-check" class="w-4 h-4"></i> Audit Trail & Logs
        </button>
        <button @click="tab = 'system'; window.history.replaceState(null, '', '?tab=system')" :class="tab === 'system' ? 'border-[#635BFF] text-[#635BFF] font-semibold' : 'border-transparent text-slate-500 hover:text-slate-800'" class="pb-3 text-sm border-b-2 flex items-center gap-2 transition-colors whitespace-nowrap cursor-pointer">
            <i data-lucide="server" class="w-4 h-4"></i> System Diagnostics
        </button>
    </div>

    <!-- TAB 1: Admin Profile & Role -->
    <div x-show="tab === 'profile'" x-cloak class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left 2 Cols: Form -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200/80 shadow-xs p-6">
                <div class="mb-6">
                    <h3 class="text-base font-semibold text-slate-900">Administrator Profile & Security Credentials</h3>
                    <p class="text-sm text-slate-500 mt-1">Edit your administrative display name, role designation, email, and password. Changes reflect immediately across the ERP top header, sidebar navigation, and audit trails.</p>
                </div>

                <form action="{{ route('settings.profile.update') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" name="_tab" value="profile">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                Admin Full Name (Header & Sidebar) *
                            </label>
                            <input type="text" name="name" x-model="adminName" required
                                value="{{ old('name', auth()->user()->name ?: 'JMCL Admin') }}"
                                placeholder="e.g. JMCL Admin or Your Name"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                            <p class="text-[11px] text-slate-400 mt-1">Displayed in the top-right header and bottom-left sidebar.</p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                Security Role / Designation *
                            </label>
                            <input type="text" name="role" x-model="adminRole" required
                                value="{{ old('role', auth()->user()->role ?? 'Super Admin') }}"
                                placeholder="e.g. Super Admin, Managing Director, Plant Manager"
                                list="common-roles"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                            <datalist id="common-roles">
                                <option value="Super Admin">
                                <option value="Managing Director">
                                <option value="Chief Operations Officer">
                                <option value="Plant General Manager">
                                <option value="Production Director">
                                <option value="Supply Chain & Store Director">
                                <option value="Quality Assurance Head">
                                <option value="ERP System Administrator">
                            </datalist>
                            <p class="text-[11px] text-slate-400 mt-1">Displayed below your name as your enterprise role badge.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Login & Notification Email Address *
                        </label>
                        <input type="email" name="email" required
                            value="{{ old('email', auth()->user()->email ?? 'admin@jmcl.com') }}"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                        <p class="text-[11px] text-slate-400 mt-1">Used for workspace login credentials and critical ERP alerts.</p>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Security & Password (Optional)</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">New Password</label>
                                <input type="password" name="password" minlength="6" placeholder="Leave blank to keep current password"
                                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Confirm New Password</label>
                                <input type="password" name="password_confirmation" minlength="6" placeholder="Confirm new password"
                                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-200 flex items-center justify-end">
                        <button type="submit" class="px-6 py-2.5 bg-[#635BFF] hover:bg-[#5249e0] text-white font-semibold text-sm rounded-lg shadow-sm transition-all flex items-center gap-2 cursor-pointer">
                            <i data-lucide="check-circle" class="w-4 h-4"></i> Save Admin Profile & Role
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Col: Live Appearance Preview -->
            <div class="space-y-6">
                <!-- Preview Card -->
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6">
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <i data-lucide="eye" class="w-4 h-4 text-[#635BFF]"></i> Live Branding Preview
                    </h3>

                    <!-- Top Header Preview -->
                    <div class="mb-5">
                        <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block mb-2">1. Top Navbar Header Pill</span>
                        <div class="p-3 bg-slate-100 rounded-lg border border-slate-200 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-[#3478F6] text-white flex items-center justify-center text-xs font-bold shadow-xs">
                                    <span x-text="adminName ? adminName.charAt(0).toUpperCase() : 'A'"></span>
                                </div>
                                <div class="leading-tight">
                                    <div class="text-xs font-bold text-slate-800" x-text="adminName || 'Admin User'"></div>
                                    <div class="text-[10px] text-slate-500 font-medium" x-text="adminRole || 'Super Admin'"></div>
                                </div>
                            </div>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400"></i>
                        </div>
                    </div>

                    <!-- Sidebar Footer Preview -->
                    <div>
                        <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block mb-2">2. Dark Navy Sidebar Footer Pill</span>
                        <div class="p-3 bg-[#0C1425] rounded-xl border border-[#1E2D4A] flex items-center justify-between text-white">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center text-xs font-black shadow-md ring-1 ring-blue-400/30">
                                    <span x-text="adminName ? adminName.charAt(0).toUpperCase() : 'A'"></span>
                                </div>
                                <div class="leading-tight overflow-hidden">
                                    <div class="text-xs font-semibold text-white truncate" x-text="adminName || 'Admin User'"></div>
                                    <div class="text-[10px] text-[#7E8FAD] truncate" x-text="adminRole || 'Super Admin'"></div>
                                </div>
                            </div>
                            <i data-lucide="chevrons-up-down" class="w-3.5 h-3.5 text-[#738198]"></i>
                        </div>
                    </div>

                    <div class="mt-5 p-3 rounded-lg bg-blue-50 border border-blue-100 text-blue-700 text-xs">
                        <i data-lucide="info" class="w-4 h-4 inline mr-1 text-blue-600"></i>
                        Updates saved here take effect immediately on next page load without server restart.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 2: Company Profile & Localization -->
    <div x-show="tab === 'general'" x-cloak class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6">
            <div class="max-w-4xl">
                <h3 class="text-base font-semibold text-slate-900 mb-1">Company Details & Localization</h3>
                <p class="text-sm text-slate-500 mb-6">These details appear on sales invoices, quotations, delivery challans, customer receipts, and system headers.</p>

                <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <input type="hidden" name="_tab" value="general">
                    
                    <!-- 1. ADMINISTRATOR DISPLAY IDENTITY (HEADER & SIDEBAR) -->
                    <div class="p-5 bg-gradient-to-r from-blue-50/70 to-indigo-50/70 border border-blue-200/80 rounded-xl space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-[#3478F6] text-white flex items-center justify-center shadow-xs">
                                    <i data-lucide="user-check" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-900">Administrator Display Identity (Header & Sidebar)</h4>
                                    <p class="text-xs text-slate-500">Change your administrative display name and role designation shown in the top-right header and bottom-left sidebar.</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-100 text-blue-700 border border-blue-200">
                                Live Preview Active
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Admin Display Name *</label>
                                <input type="text" name="admin_user_name" x-model="adminName"
                                    value="{{ old('admin_user_name', auth()->user()->name ?: 'JMCL Admin') }}"
                                    placeholder="e.g. JMCL Admin or Your Name"
                                    class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3478F6] shadow-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Security Role / Title *</label>
                                <input type="text" name="admin_user_role" x-model="adminRole"
                                    value="{{ old('admin_user_role', auth()->user()->role ?? 'Super Admin') }}"
                                    placeholder="e.g. Super Admin, Managing Director, Plant Manager"
                                    class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3478F6] shadow-xs">
                            </div>
                        </div>

                        <!-- Visual Live Preview of Header & Sidebar -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                            <!-- Top Header Preview -->
                            <div class="p-3 bg-white border border-slate-200 rounded-lg shadow-xs flex items-center gap-3">
                                <div class="w-7 h-7 rounded-lg bg-[#3478F6] text-white flex items-center justify-center text-xs font-bold shrink-0">
                                    <span x-text="(adminName || 'J').charAt(0).toUpperCase()">J</span>
                                </div>
                                <div class="overflow-hidden leading-tight">
                                    <div class="text-[10px] text-slate-400 font-medium">Top Header Preview:</div>
                                    <span class="text-xs font-bold text-slate-800 truncate block" x-text="adminName || 'JMCL Admin'">JMCL Admin</span>
                                    <span class="text-[10px] text-slate-500 font-medium" x-text="adminRole || 'Super Admin'">Super Admin</span>
                                </div>
                            </div>
                            <!-- Bottom Sidebar Preview -->
                            <div class="p-3 bg-[#0C1425] border border-[#1E2D4A] rounded-lg shadow-xs flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center text-xs font-black shrink-0">
                                    <span x-text="(adminName || 'J').charAt(0).toUpperCase()">J</span>
                                </div>
                                <div class="overflow-hidden leading-tight">
                                    <div class="text-[10px] text-[#7E8FAD] font-medium">Sidebar Preview:</div>
                                    <p class="text-xs font-semibold text-white truncate" x-text="adminName || 'JMCL Admin'">JMCL Admin</p>
                                    <p class="text-[10px] text-[#7E8FAD] truncate" x-text="adminRole || 'Super Admin'">Super Admin</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. LOGO UPLOAD SECTION -->
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl flex items-center gap-5">
                        <div class="shrink-0">
                            @if(!empty($organization->logo))
                                <img src="{{ asset('storage/' . $organization->logo) }}" alt="Logo" class="w-16 h-16 object-contain rounded-lg border border-slate-200 bg-white p-1">
                            @else
                                <div class="w-16 h-16 rounded-lg bg-indigo-600 text-white font-black text-xl flex items-center justify-center">
                                    {{ strtoupper(substr($organization->name ?? 'JMCL', 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Company Brand Logo (Sidebar & Invoices)</label>
                            <input type="file" name="logo" accept="image/*" class="text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                            <p class="text-[11px] text-slate-400 mt-0.5">Supports PNG, JPG, WebP, SVG (Recommended square ratio, max 2MB).</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Company / Website Name (Sidebar Brand) *</label>
                            <input type="text" name="company_name" value="{{ old('company_name', $organization->name ?? 'JMCL') }}" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Sidebar Tagline (Under Brand Name)</label>
                            <input type="text" name="tagline" value="{{ old('tagline', $organization->tagline ?? 'Jeans Manufacturing Company Ltd.') }}"
                                placeholder="e.g. Jeans Manufacturing Company Ltd."
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Top Header Subtitle / Slogan</label>
                            <input type="text" name="sub_title" value="{{ old('sub_title', $organization->sub_title ?? 'Executive Analytics & Industrial Business Intelligence') }}"
                                placeholder="e.g. Executive Analytics & Industrial Business Intelligence"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Factory / Plant Address (Header Subtext) *</label>
                            <input type="text" name="address" value="{{ old('address', $organization->address ?? 'Jeans Manufacturing Company Ltd. • Joydebpur Complex, Dhaka') }}" required
                                placeholder="e.g. Jeans Manufacturing Company Ltd. • Joydebpur Complex, Dhaka"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Business Email *</label>
                            <input type="email" name="company_email" value="{{ old('company_email', $organization->email ?? 'admin@jmcl.com') }}" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Phone Number</label>
                            <input type="text" name="company_phone" value="{{ old('company_phone', $organization->phone ?? '+880 1700-000000') }}"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Base System Currency *</label>
                            <select name="currency" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                                <option value="BDT" {{ ($organization->currency ?? 'BDT') == 'BDT' ? 'selected' : '' }}>BDT (৳ - Bangladeshi Taka)</option>
                                <option value="USD" {{ ($organization->currency ?? '') == 'USD' ? 'selected' : '' }}>USD ($ - US Dollar)</option>
                                <option value="EUR" {{ ($organization->currency ?? '') == 'EUR' ? 'selected' : '' }}>EUR (€ - Euro)</option>
                                <option value="GBP" {{ ($organization->currency ?? '') == 'GBP' ? 'selected' : '' }}>GBP (£ - British Pound)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tax / VAT Registration No.</label>
                        <input type="text" name="tax_number" value="{{ old('tax_number', $organization->tax_number ?? 'TAX-BD-9948201') }}"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                    </div>

                    <!-- LOGIN SCREEN BRANDING SECTION -->
                    <div class="mt-8 pt-6 border-t border-slate-200">
                        <div class="flex items-center gap-2 mb-1">
                            <i data-lucide="shield-check" class="w-4 h-4 text-[#635BFF]"></i>
                            <h4 class="text-sm font-bold text-slate-900">Login Screen Customization (/login)</h4>
                        </div>
                        <p class="text-xs text-slate-500 mb-4">Customize the public authentication portal. Uploading your company logo above will automatically apply it to the login screen.</p>

                        <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Login Brand Title *</label>
                                    <input type="text" name="login_title" value="{{ old('login_title', $loginSettings['login_title'] ?? ($organization->name ?? 'JMCL')) }}" required
                                        placeholder="e.g. JMCL"
                                        class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Login Badge Text</label>
                                    <input type="text" name="login_badge" value="{{ old('login_badge', $loginSettings['login_badge'] ?? 'Cloud ERP') }}"
                                        placeholder="e.g. Cloud ERP"
                                        class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Login Subtitle / Slogan</label>
                                    <input type="text" name="login_subtitle" value="{{ old('login_subtitle', $loginSettings['login_subtitle'] ?? 'Enterprise Cloud ERP & Business Intelligence Suite') }}"
                                        placeholder="e.g. Enterprise Cloud ERP & Business Intelligence Suite"
                                        class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Login Button Text</label>
                                    <input type="text" name="login_button_text" value="{{ old('login_button_text', $loginSettings['login_button_text'] ?? ('Access ' . ($organization->name ?? 'JMCL') . ' ERP')) }}"
                                        placeholder="e.g. Access JMCL ERP"
                                        class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-200 flex items-center justify-between">
                        <div class="text-xs text-slate-500">
                            <i data-lucide="check-circle" class="w-3.5 h-3.5 inline mr-1 text-emerald-600"></i>
                            All settings apply immediately across the entire ERP upon saving.
                        </div>
                        <button type="submit" class="px-7 py-3 bg-[#3478F6] hover:bg-[#2563EB] text-white font-bold text-sm rounded-xl shadow-md hover:shadow-lg transition-all flex items-center gap-2 cursor-pointer">
                            <i data-lucide="save" class="w-4 h-4"></i> Save Company, Admin & Login Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TAB 3: Users & Team -->
    <div x-show="tab === 'users'" x-cloak class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">Enterprise Users & Access Credentials</h3>
                    <p class="text-sm text-slate-500 mt-0.5">Manage employee roles, access clearances, and add new system users.</p>
                </div>
                <div class="flex items-center gap-3">
                    <button @click="showAddUserModal = true" class="px-4 py-2 bg-[#635BFF] hover:bg-[#5249e0] text-white text-xs font-semibold rounded-lg shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                        <i data-lucide="user-plus" class="w-3.5 h-3.5"></i> Add New Employee / User
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50/75 text-xs uppercase font-semibold text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3">Employee / User</th>
                            <th class="px-6 py-3">Email Address</th>
                            <th class="px-6 py-3">Security Role</th>
                            <th class="px-6 py-3">Assigned Branch</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Joined</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($users as $u)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 font-medium text-slate-900 flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center font-bold text-[#635BFF] text-xs">
                                    {{ strtoupper(substr($u->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-900">{{ $u->name }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono">ID: USR-{{ str_pad($u->id, 4, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-700 font-mono text-xs">{{ $u->email }}</td>
                            <td class="px-6 py-4">
                                @if(str_contains(strtolower($u->role ?? ''), 'super') || $u->is_super_admin)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                        {{ $u->role ?? 'Super Admin' }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        {{ $u->role ?? 'Operator' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600 text-xs">
                                {{ $u->branch ? $u->branch->name : 'Global Head Office' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($u->is_active ?? true)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Active
                                </span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                    Disabled
                                </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500">
                                {{ $u->created_at ? $u->created_at->format('M d, Y') : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button type="button" @click="openEditModal({
                                    id: {{ $u->id }},
                                    name: '{{ addslashes($u->name) }}',
                                    email: '{{ addslashes($u->email) }}',
                                    role: '{{ addslashes($u->role ?? 'Operator') }}',
                                    branch_id: '{{ $u->branch_id ?? '' }}',
                                    is_active: {{ ($u->is_active ?? true) ? 'true' : 'false' }}
                                })" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold text-[#635BFF] hover:bg-indigo-50 rounded border border-indigo-200 transition cursor-pointer">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Edit
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 4: Audit Trail -->
    <div x-show="tab === 'audit'" x-cloak class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-200/80">
                <h3 class="text-base font-semibold text-slate-900">Real-Time Security & Financial Audit Logs</h3>
                <p class="text-sm text-slate-500 mt-0.5">Immutable record of high-value business actions, logins, stock movements, and financial postings.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50/75 text-xs uppercase font-semibold text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3">Timestamp</th>
                            <th class="px-6 py-3">Initiated By</th>
                            <th class="px-6 py-3">Action Type</th>
                            <th class="px-6 py-3">Description</th>
                            <th class="px-6 py-3">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 font-mono text-xs">
                        @forelse($activityLogs as $log)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-3 text-slate-500 whitespace-nowrap">
                                {{ $log->created_at->format('Y-m-d H:i:s') }}
                            </td>
                            <td class="px-6 py-3 text-slate-900 font-sans font-semibold">
                                {{ $log->user ? $log->user->name : 'System Core' }}
                            </td>
                            <td class="px-6 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-800 border border-slate-200 uppercase">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="px-6 py-3 font-sans text-slate-700">
                                {{ $log->description }}
                            </td>
                            <td class="px-6 py-3 text-slate-400">
                                {{ $log->ip_address ?? '127.0.0.1' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400 font-sans">
                                No activity log records captured yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 5: System Diagnostics -->
    <div x-show="tab === 'system'" x-cloak class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6">
                <h3 class="text-base font-semibold text-slate-900 mb-4 flex items-center gap-2">
                    <i data-lucide="cpu" class="w-5 h-5 text-[#635BFF]"></i> Environment & Runtime
                </h3>
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="py-2.5 flex justify-between">
                        <dt class="text-slate-500">Framework</dt>
                        <dd class="font-semibold text-slate-800">Laravel {{ app()->version() }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="text-slate-500">PHP Version</dt>
                        <dd class="font-mono text-slate-800">{{ PHP_VERSION }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="text-slate-500">Database Driver</dt>
                        <dd class="font-mono text-slate-800 uppercase">{{ config('database.default') }} (SQLite / MySQL Compatible)</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="text-slate-500">App Environment</dt>
                        <dd class="font-mono text-emerald-600 font-semibold">{{ app()->environment() }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="text-slate-500">Cache Driver</dt>
                        <dd class="font-mono text-slate-800">{{ config('cache.default') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6">
                <h3 class="text-base font-semibold text-slate-900 mb-4 flex items-center gap-2">
                    <i data-lucide="layers" class="w-5 h-5 text-[#635BFF]"></i> ERP Modules Status
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-sm py-1.5 border-b border-slate-100">
                        <span class="text-slate-700 font-medium">Sales, POS & Challans</span>
                        <span class="px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Enabled</span>
                    </div>
                    <div class="flex items-center justify-between text-sm py-1.5 border-b border-slate-100">
                        <span class="text-slate-700 font-medium">Procurement & AP Ledger</span>
                        <span class="px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Enabled</span>
                    </div>
                    <div class="flex items-center justify-between text-sm py-1.5 border-b border-slate-100">
                        <span class="text-slate-700 font-medium">Multi-Warehouse Inventory & Transfers</span>
                        <span class="px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Enabled</span>
                    </div>
                    <div class="flex items-center justify-between text-sm py-1.5 border-b border-slate-100">
                        <span class="text-slate-700 font-medium">Double-Entry Accounting & Financial Statements</span>
                        <span class="px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Enabled</span>
                    </div>
                    <div class="flex items-center justify-between text-sm py-1.5">
                        <span class="text-slate-700 font-medium">HR, Payroll, Workshop & Job Costing</span>
                        <span class="px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Enabled</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: Add New User -->
    <div x-show="showAddUserModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
            <div @click="showAddUserModal = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-200">
                <div class="p-6">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                            <i data-lucide="user-plus" class="w-5 h-5 text-[#635BFF]"></i> Create New Employee / User
                        </h3>
                        <button @click="showAddUserModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <form action="{{ route('settings.users.store') }}" method="POST" class="mt-4 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Full Name *</label>
                            <input type="text" name="name" required placeholder="e.g. Mohammad Rahim"
                                class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Login Email *</label>
                            <input type="email" name="email" required placeholder="e.g. rahim@jmclbd.com"
                                class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Role / Designation *</label>
                                <select name="role" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                                    <option value="Super Admin">Super Admin</option>
                                    <option value="Managing Director">Managing Director</option>
                                    <option value="Plant Manager">Plant Manager</option>
                                    <option value="Production Manager">Production Manager</option>
                                    <option value="Cutting Master">Cutting Master</option>
                                    <option value="Sewing Supervisor">Sewing Supervisor</option>
                                    <option value="Washing Manager">Washing Manager</option>
                                    <option value="Finishing Supervisor">Finishing Supervisor</option>
                                    <option value="Store Manager">Store Manager</option>
                                    <option value="Quality Inspector">Quality Inspector</option>
                                    <option value="Accounts Officer">Accounts Officer</option>
                                    <option value="Operator">Operator</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Initial Password *</label>
                                <input type="password" name="password" required minlength="6" placeholder="Min 6 characters"
                                    class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Assigned Branch</label>
                            <select name="branch_id" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                                <option value="">Global Head Office</option>
                                @foreach($branches as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                            <button type="button" @click="showAddUserModal = false" class="px-4 py-2 border border-slate-200 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-50">Cancel</button>
                            <button type="submit" class="px-5 py-2 bg-[#635BFF] hover:bg-[#5249e0] text-white rounded-lg text-xs font-semibold shadow-xs">Create User Account</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: Edit User -->
    <div x-show="showEditUserModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
            <div @click="showEditUserModal = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-200">
                <div class="p-6">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                            <i data-lucide="edit-3" class="w-5 h-5 text-[#635BFF]"></i> Edit Employee / User
                        </h3>
                        <button @click="showEditUserModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <form :action="'{{ url('/settings/users') }}/' + editUser.id" method="POST" class="mt-4 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Full Name *</label>
                            <input type="text" name="name" x-model="editUser.name" required
                                class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Login Email *</label>
                            <input type="email" name="email" x-model="editUser.email" required
                                class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Role / Designation *</label>
                                <input type="text" name="role" x-model="editUser.role" required list="edit-roles"
                                    class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                                <datalist id="edit-roles">
                                    <option value="Super Admin">
                                    <option value="Managing Director">
                                    <option value="Plant Manager">
                                    <option value="Production Manager">
                                    <option value="Cutting Master">
                                    <option value="Sewing Supervisor">
                                    <option value="Washing Manager">
                                    <option value="Finishing Supervisor">
                                    <option value="Store Manager">
                                    <option value="Quality Inspector">
                                    <option value="Accounts Officer">
                                    <option value="Operator">
                                </datalist>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Reset Password (Optional)</label>
                                <input type="password" name="password" minlength="6" placeholder="Leave blank to keep"
                                    class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Assigned Branch</label>
                                <select name="branch_id" x-model="editUser.branch_id" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#635BFF]">
                                    <option value="">Global Head Office</option>
                                    @foreach($branches as $b)
                                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="pt-5">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" :checked="editUser.is_active" class="rounded text-[#635BFF] focus:ring-[#635BFF] w-4 h-4">
                                    <span class="text-xs font-semibold text-slate-700">Account Active</span>
                                </label>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                            <button type="button" @click="showEditUserModal = false" class="px-4 py-2 border border-slate-200 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-50">Cancel</button>
                            <button type="submit" class="px-5 py-2 bg-[#635BFF] hover:bg-[#5249e0] text-white rounded-lg text-xs font-semibold shadow-xs">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
