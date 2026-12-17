<?php

namespace App\Http\Controllers;

use App\Models\{Permission, Role, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Hash};
use Illuminate\Support\Str;

/** Super Admin creates department logins and controls dashboard access. */
class AccessController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        return view('admin.access', ['users' => User::with('roles')->orderBy('name')->get(), 'names' => DepartmentDashboardController::NAMES]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'department' => 'required|in:' . implode(',', array_keys(DepartmentDashboardController::NAMES)),
        ]);
        $password = Str::password(12, symbols: false);

        DB::transaction(function () use ($data, $password, $request) {
            $user = new User;
            // "role" must be set: the column defaults to Super Admin.
            $user->forceFill(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($password),
                'role' => 'Staff', 'is_active' => true, 'organization_id' => $request->user()->organization_id,
                'branch_id' => $request->user()->branch_id])->save();
            $user->roles()->attach(Role::where('slug', 'dept-' . $data['department'])->firstOrFail());
            $this->setDashboard($user, $data['department'], $request->boolean('dashboard'));
            $this->setCorrection($user, $request->boolean('can_correct'));
        });

        return back()->with('credentials', [$data['email'], $password]);
    }

    public function update(Request $request, User $user)
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        abort_if($user->isSuperAdmin(), 422, 'Super Admin accounts are not changed here.');

        if ($request->input('action') === 'password') {
            $password = Str::password(12, symbols: false);
            $user->forceFill(['password' => Hash::make($password), 'remember_token' => null])->save();

            return back()->with('credentials', [$user->email, $password]);
        }

        $department = $request->input('department');
        abort_unless(isset(DepartmentDashboardController::NAMES[$department]), 422);
        $this->setDashboard($user, $department, $request->boolean('dashboard'));
        $this->setCorrection($user, $request->boolean('can_correct'));

        return back()->with('success', 'Staff access & correction permissions updated.');
    }

    private function setDashboard(User $user, string $department, bool $allowed): void
    {
        $permission = Permission::where('slug', "$department.dashboard")->firstOrFail();
        $user->permissionOverrides()->syncWithoutDetaching([$permission->id => ['is_granted' => $allowed]]);
    }

    private function setCorrection(User $user, bool $allowed): void
    {
        $permission = Permission::firstOrCreate(
            ['slug' => 'system.correct_records'],
            ['name' => 'Edit & Delete Records (Correction Access)', 'module' => 'System']
        );
        $user->permissionOverrides()->syncWithoutDetaching([
            $permission->id => ['is_granted' => $allowed, 'granted_by' => auth()->id()],
        ]);
    }
}
