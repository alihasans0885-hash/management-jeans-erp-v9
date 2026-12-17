<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Branch;
use App\Models\Organization;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->isSuperAdmin() && !in_array(strtolower(trim($user->role ?? '')), ['super admin', 'admin', 'administrator', 'organization admin', 'owner', 'director', 'managing director', 'plant head'])) {
            abort(403, 'Unauthorized. Super Admin or Organization Admin clearance required.');
        }

        // Always use the primary active organization
        $organization = Organization::first();
        if (!$organization) {
            $organization = Organization::create([
                'name' => 'JMCL',
                'code' => 'JMCL-MAIN',
                'tagline' => 'Jeans Manufacturing Company Ltd.',
                'sub_title' => 'Executive Analytics & Industrial Business Intelligence',
                'address' => 'Jeans Manufacturing Company Ltd. • Mollik Tower, 3-14 Zoo Road, Dhaka 1216',
                'email' => 'admin@jmcl.com',
                'phone' => '+880 1700-000000',
                'currency' => 'BDT',
                'currency_symbol' => '৳',
            ]);
        }

        $loginSettings = [
            'login_title' => Setting::get('login_title', $organization->name ?? 'JMCL'),
            'login_badge' => Setting::get('login_badge', 'Cloud ERP'),
            'login_subtitle' => Setting::get('login_subtitle', $organization->sub_title ?? 'Enterprise Cloud ERP & Business Intelligence Suite'),
            'login_button_text' => Setting::get('login_button_text', 'Access ' . ($organization->name ?? 'JMCL') . ' ERP'),
        ];

        $currentUser = auth()->user();
        $users = User::with('branch')->orderBy('id', 'asc')->get();
        $branches = Branch::where('is_active', true)->get();
        $activityLogs = ActivityLog::with('user')->latest('created_at')->limit(30)->get();

        return view('settings.index', compact('organization', 'loginSettings', 'currentUser', 'users', 'branches', 'activityLogs'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            abort(401);
        }
        $roleLower = strtolower(trim($user->role ?? ''));
        $isAuthorized = $user->isSuperAdmin() 
            || in_array($roleLower, ['super admin', 'super-admin', 'admin', 'administrator', 'organization admin', 'owner', 'director', 'manager'])
            || ($user->roles && $user->roles->whereIn('slug', ['super-admin', 'admin'])->isNotEmpty());

        if (!$isAuthorized) {
            abort(403, 'Unauthorized. Super Admin or Organization Admin clearance required.');
        }

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'login_title' => 'nullable|string|max:255',
            'login_badge' => 'nullable|string|max:50',
            'login_subtitle' => 'nullable|string|max:255',
            'login_button_text' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:1000',
            'company_email' => 'required|string|max:255',
            'company_phone' => 'nullable|string|max:50',
            'currency' => 'required|string|max:10',
            'currency_symbol' => 'nullable|string|max:10',
            'tax_number' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            // Optional personal admin user profile updates directly in this form
            'admin_user_name' => 'nullable|string|max:255',
            'admin_user_role' => 'nullable|string|max:100',
            'admin_user_email' => 'nullable|string|max:255',
            'admin_user_password' => 'nullable|string|min:6',
        ]);

        $org = Organization::first();
        if (!$org) {
            $org = new Organization(['code' => 'JMCL-MAIN']);
        }

        $logoPath = $org->logo;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $logoPath = $file->store('company', 'public');
            
            // Physical sync for local server
            try {
                $publicCompanyDir = public_path('storage/company');
                if (!file_exists($publicCompanyDir)) {
                    mkdir($publicCompanyDir, 0755, true);
                }
                copy(storage_path('app/public/' . $logoPath), public_path('storage/' . $logoPath));
            } catch (\Throwable $e) {}
        }

        $currency = strtoupper(trim($validated['currency']));
        $currencySymbol = $validated['currency_symbol'] ?? match($currency) {
            'BDT' => '৳',
            'EUR' => '€',
            'GBP' => '£',
            'INR' => '₹',
            default => '$',
        };

        $orgData = [
            'name' => $validated['company_name'],
            'tagline' => $validated['tagline'] ?? 'Jeans Manufacturing Company Ltd.',
            'sub_title' => $validated['sub_title'] ?? 'Executive Analytics & Industrial Business Intelligence',
            'address' => $validated['address'] ?? '',
            'email' => $validated['company_email'],
            'phone' => $validated['company_phone'] ?? '',
            'currency' => $currency,
            'currency_symbol' => $currencySymbol,
            'tax_number' => $validated['tax_number'] ?? '',
            'logo' => $logoPath,
        ];

        $org->fill($orgData);
        $org->save();

        // Also sync to all organization records to prevent ID mismatch anywhere
        Organization::query()->update($orgData);

        // Update settings table
        Setting::set('company_name', $validated['company_name']);
        Setting::set('company_tagline', $validated['tagline'] ?? '');
        Setting::set('company_address', $validated['address'] ?? '');
        Setting::set('company_email', $validated['company_email']);
        Setting::set('company_phone', $validated['company_phone'] ?? '');
        Setting::set('default_currency', $currency);
        Setting::set('currency_symbol', $currencySymbol);
        if ($logoPath) {
            Setting::set('company_logo', $logoPath);
        }

        // Login Screen Custom Branding
        Setting::set('login_title', $validated['login_title'] ?? $validated['company_name']);
        Setting::set('login_badge', $validated['login_badge'] ?? 'Cloud ERP');
        Setting::set('login_subtitle', $validated['login_subtitle'] ?? ($validated['sub_title'] ?? 'Enterprise Cloud ERP & Business Intelligence Suite'));
        Setting::set('login_button_text', $validated['login_button_text'] ?? ('Access ' . $validated['company_name'] . ' ERP'));

        // If admin profile fields are provided in the company form, update them immediately
        if (!empty($validated['admin_user_name'])) {
            $user->name = $validated['admin_user_name'];
        }
        if (!empty($validated['admin_user_role'])) {
            $user->role = $validated['admin_user_role'];
        }
        if (!empty($validated['admin_user_email'])) {
            $user->email = $validated['admin_user_email'];
        }
        if (!empty($validated['admin_user_password'])) {
            $user->password = Hash::make($validated['admin_user_password']);
        }
        $user->save();

        // Also sync any other admin accounts with old demo/placeholder names
        User::where('name', 'Marcus Sterling')->update([
            'name' => $user->name,
            'role' => $user->role,
        ]);

        // Flush all branding and sidebar caches immediately
        Cache::forget('active_organization_branding_data');
        Cache::forget('active_organization_branding');
        Cache::forget('login_branding_data');
        Cache::forget('sidebar_dynamic_badges');
        Cache::flush();

        return redirect()->route('settings.index', ['tab' => $request->input('_tab', 'general')])
            ->with('success', 'Company Profile, Business Email, Phone, Currency, and Administrator Identity successfully saved and updated across the entire ERP!');
    }

    /**
     * Update Current Admin User Profile (Name, Role, Email, Password)
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:6|confirmed';
        }

        $validated = $request->validate($rules);

        $user->name = $validated['name'];
        $user->role = $validated['role'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        // Also sync any other admin accounts with old demo/placeholder names
        User::where('name', 'Marcus Sterling')->update([
            'name' => $user->name,
            'role' => $user->role,
        ]);

        Cache::flush();
        Cache::forget('active_organization_branding_data');
        Cache::forget('active_organization_branding');
        Cache::forget('login_branding_data');

        ActivityLog::log('update', 'User Profile', "Updated user profile credentials for {$user->name} ({$user->role})", $user->id);

        return redirect()->route('settings.index', ['tab' => 'profile'])->with('success', "Your Admin Profile has been successfully updated! Display Name is now '{$user->name}' and Role is '{$user->role}'.");
    }

    /**
     * Create New User / Employee from Settings
     */
    public function storeUser(Request $request)
    {
        if (!auth()->user()->isSuperAdmin() && auth()->user()->role !== 'Organization Admin') {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|string|max:100',
            'password' => 'required|string|min:6',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        $org = Organization::first();

        $newUser = User::create([
            'organization_id' => $org?->id,
            'branch_id' => $validated['branch_id'] ?? null,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        ActivityLog::log('create', 'User Management', "Created new user account: {$newUser->name} ({$newUser->email})", auth()->id());

        return redirect()->route('settings.index', ['tab' => 'users'])->with('success', "New User '{$newUser->name}' created successfully with role '{$newUser->role}'.");
    }

    /**
     * Update Existing User from Settings
     */
    public function updateUser(Request $request, $id)
    {
        if (!auth()->user()->isSuperAdmin() && auth()->user()->role !== 'Organization Admin') {
            abort(403, 'Unauthorized.');
        }

        $user = User::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|string|max:100',
            'branch_id' => 'nullable|exists:branches,id',
            'is_active' => 'nullable|boolean',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:6';
        }

        $validated = $request->validate($rules);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        if (isset($validated['branch_id'])) {
            $user->branch_id = $validated['branch_id'];
        }
        if ($request->has('is_active')) {
            $user->is_active = $request->boolean('is_active');
        }
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();

        ActivityLog::log('update', 'User Management', "Updated user account ID #{$user->id}: {$user->name}", auth()->id());

        return redirect()->route('settings.index', ['tab' => 'users'])->with('success', "User '{$user->name}' updated successfully.");
    }
}
