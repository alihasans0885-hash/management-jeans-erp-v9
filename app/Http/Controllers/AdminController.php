<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\ErpTask;
use App\Models\Permission;
use App\Models\Role;
use App\Models\SecurityLog;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\ApprovalWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /**
     * Display the Enterprise Admin Control Dashboard
     */
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'inactive_users' => User::where('is_active', false)->count(),
            'total_departments' => Department::count(),
            'total_roles' => Role::count(),
            'total_permissions' => Permission::count(),
            'pending_tasks' => ErpTask::where('status', 'pending')->count(),
            'in_progress_tasks' => ErpTask::where('status', 'in_progress')->count(),
            'overdue_tasks' => ErpTask::where('status', '!=', 'completed')->where('due_date', '<', now()->toDateString())->count(),
            'total_workflows' => ApprovalWorkflow::count(),
            'security_alerts' => SecurityLog::where('severity', 'danger')->count(),
        ];

        $recentUsers = User::with(['roles', 'departments'])->latest()->take(5)->get();
        $departments = Department::withCount(['users', 'tasks'])->orderBy('name')->get();
        $recentTasks = ErpTask::with(['assignedTo', 'department'])->latest()->take(6)->get();
        $securityLogs = SecurityLog::with('user')->latest()->take(8)->get();
        $workflows = ApprovalWorkflow::with(['department', 'stages'])->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'departments', 'recentTasks', 'securityLogs', 'workflows'));
    }

    /**
     * User Management: List
     */
    public function users(Request $request)
    {
        $query = User::with(['roles', 'departments', 'warehouses']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%");
            });
        }

        if ($deptId = $request->input('department_id')) {
            $query->whereHas('departments', fn($q) => $q->where('departments.id', $deptId));
        }

        if ($roleId = $request->input('role_id')) {
            $query->whereHas('roles', fn($q) => $q->where('roles.id', $roleId));
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $roles = Role::orderBy('name')->get();
        $warehouses = Warehouse::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'departments', 'roles', 'warehouses'));
    }

    /**
     * Store new User
     */
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role_ids' => 'required|array',
            'role_ids.*' => 'exists:roles,id',
            'department_ids' => 'nullable|array',
            'department_ids.*' => 'exists:departments,id',
            'warehouse_ids' => 'nullable|array',
            'warehouse_ids.*' => 'exists:warehouses,id',
            'is_active' => 'boolean',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => Role::whereIn('id', $validated['role_ids'])->value('name') ?? 'Employee',
                'is_active' => $request->boolean('is_active', true),
            ]);

            $user->roles()->sync($validated['role_ids']);

            if (!empty($validated['department_ids'])) {
                $user->departments()->sync($validated['department_ids']);
            }

            if (!empty($validated['warehouse_ids'])) {
                $whData = [];
                foreach ($validated['warehouse_ids'] as $whId) {
                    $whData[$whId] = ['can_view' => true, 'can_issue' => true, 'can_transfer' => true, 'can_adjust' => false];
                }
                $user->warehouses()->sync($whData);
            }

            SecurityLog::create([
                'user_id' => auth()->id(),
                'event_type' => 'user_created',
                'ip_address' => $request->ip(),
                'description' => "New ERP user {$user->name} ({$user->email}) created with assigned roles.",
                'severity' => 'info',
            ]);
        });

        return redirect()->route('admin.users.index')->with('success', 'Enterprise User successfully created!');
    }

    /**
     * Update User & Permissions
     */
    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:6',
            'role_ids' => 'required|array',
            'role_ids.*' => 'exists:roles,id',
            'department_ids' => 'nullable|array',
            'department_ids.*' => 'exists:departments,id',
            'warehouse_ids' => 'nullable|array',
            'warehouse_ids.*' => 'exists:warehouses,id',
            'is_active' => 'boolean',
        ]);

        DB::transaction(function () use ($user, $validated, $request) {
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => Role::whereIn('id', $validated['role_ids'])->value('name') ?? $user->role,
                'is_active' => $request->boolean('is_active', true),
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $user->update($userData);
            $user->roles()->sync($validated['role_ids']);

            if (isset($validated['department_ids'])) {
                $user->departments()->sync($validated['department_ids']);
            }

            if (isset($validated['warehouse_ids'])) {
                $whData = [];
                foreach ($validated['warehouse_ids'] as $whId) {
                    $whData[$whId] = ['can_view' => true, 'can_issue' => true, 'can_transfer' => true, 'can_adjust' => false];
                }
                $user->warehouses()->sync($whData);
            }

            SecurityLog::create([
                'user_id' => auth()->id(),
                'event_type' => 'user_updated',
                'ip_address' => $request->ip(),
                'description' => "User {$user->name} profile, roles, and warehouse assignments updated.",
                'severity' => 'info',
            ]);
        });

        return redirect()->route('admin.users.index')->with('success', "User {$user->name} updated successfully.");
    }

    /**
     * Toggle User active status
     */
    public function toggleUserStatus(User $user)
    {
        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Super Administrator status cannot be disabled.');
        }

        $user->update(['is_active' => !$user->is_active]);

        SecurityLog::create([
            'user_id' => auth()->id(),
            'event_type' => $user->is_active ? 'account_activated' : 'account_disabled',
            'ip_address' => request()->ip(),
            'description' => "User {$user->name} account status changed to " . ($user->is_active ? 'Active' : 'Inactive'),
            'severity' => $user->is_active ? 'info' : 'warning',
        ]);

        return back()->with('success', "User account status toggled successfully.");
    }

    /**
     * User granular permission overrides
     */
    public function userPermissions(User $user)
    {
        $permissionsByModule = Permission::all()->groupBy('module');
        $userOverrides = DB::table('user_permissions')
            ->where('user_id', $user->id)
            ->pluck('is_granted', 'permission_id')
            ->toArray();

        // Effective permissions from user roles
        $rolePermissionIds = $user->roles()->with('permissions')->get()->flatMap->permissions->pluck('id')->unique()->toArray();

        return view('admin.users.permissions', compact('user', 'permissionsByModule', 'userOverrides', 'rolePermissionIds'));
    }

    /**
     * Save user permission overrides
     */
    public function saveUserPermissions(Request $request, User $user)
    {
        $overrides = $request->input('overrides', []); // permission_id => 'granted', 'denied', or 'default'

        DB::transaction(function () use ($user, $overrides) {
            DB::table('user_permissions')->where('user_id', $user->id)->delete();

            $insertData = [];
            foreach ($overrides as $permId => $val) {
                if ($val === 'granted') {
                    $insertData[] = [
                        'user_id' => $user->id,
                        'permission_id' => $permId,
                        'is_granted' => true,
                        'granted_by' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                } elseif ($val === 'denied') {
                    $insertData[] = [
                        'user_id' => $user->id,
                        'permission_id' => $permId,
                        'is_granted' => false,
                        'granted_by' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            if (!empty($insertData)) {
                DB::table('user_permissions')->insert($insertData);
            }

            SecurityLog::create([
                'user_id' => auth()->id(),
                'event_type' => 'permission_overridden',
                'ip_address' => request()->ip(),
                'description' => "Direct permission overrides modified for user {$user->name}.",
                'severity' => 'warning',
            ]);
        });

        return redirect()->route('admin.users.index')->with('success', "Custom permission overrides applied for {$user->name}.");
    }

    /**
     * Department Management
     */
    public function departments()
    {
        $departments = Department::with(['head', 'manager', 'parent', 'subDepartments', 'users'])
            ->withCount(['users', 'tasks'])
            ->orderBy('name')
            ->get();
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('admin.departments.index', compact('departments', 'users'));
    }

    public function storeDepartment(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:30|unique:departments,code',
            'description' => 'nullable|string',
            'head_user_id' => 'nullable|exists:users,id',
            'manager_user_id' => 'nullable|exists:users,id',
            'parent_id' => 'nullable|exists:departments,id',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        Department::create($validated);

        return redirect()->route('admin.departments.index')->with('success', 'Department created successfully!');
    }

    public function updateDepartment(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'code' => ['required', 'string', 'max:30', Rule::unique('departments')->ignore($department->id)],
            'description' => 'nullable|string',
            'head_user_id' => 'nullable|exists:users,id',
            'manager_user_id' => 'nullable|exists:users,id',
            'parent_id' => 'nullable|exists:departments,id',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $department->update($validated);

        return redirect()->route('admin.departments.index')->with('success', 'Department updated successfully!');
    }

    /**
     * Roles & Permission Matrix
     */
    public function roles()
    {
        $roles = Role::withCount('permissions', 'users')->orderBy('name')->get();
        $permissionsByModule = Permission::all()->groupBy('module');

        return view('admin.roles.index', compact('roles', 'permissionsByModule'));
    }

    public function roleMatrix(Role $role)
    {
        $roles = Role::orderBy('name')->get();
        $permissionsByModule = Permission::all()->groupBy('module');
        $assignedPermissionIds = $role->permissions()->pluck('permissions.id')->toArray();

        return view('admin.roles.matrix', compact('role', 'roles', 'permissionsByModule', 'assignedPermissionIds'));
    }

    public function updateRoleMatrix(Request $request, Role $role)
    {
        $permissionIds = $request->input('permission_ids', []);
        $role->permissions()->sync($permissionIds);

        SecurityLog::create([
            'user_id' => auth()->id(),
            'event_type' => 'role_permissions_updated',
            'ip_address' => $request->ip(),
            'description' => "Permissions matrix updated for role: {$role->name} (" . count($permissionIds) . " permissions assigned).",
            'severity' => 'warning',
        ]);

        return back()->with('success', "Permission matrix for {$role->name} saved successfully!");
    }

    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|max:100|unique:roles,slug',
            'description' => 'nullable|string',
        ]);

        $role = Role::create($validated);

        if ($cloneId = $request->input('clone_role_id')) {
            $sourceRole = Role::find($cloneId);
            if ($sourceRole) {
                $role->permissions()->sync($sourceRole->permissions()->pluck('permissions.id'));
            }
        }

        return redirect()->route('admin.roles.index')->with('success', "Role {$role->name} created successfully!");
    }

    /**
     * Employee Task Assignments (Kanban & List)
     */
    public function tasks(Request $request)
    {
        $query = ErpTask::with(['department', 'assignedTo', 'createdBy']);

        if ($deptId = $request->input('department_id')) {
            $query->where('department_id', $deptId);
        }
        if ($userId = $request->input('assigned_to')) {
            $query->where('assigned_to', $userId);
        }
        if ($priority = $request->input('priority')) {
            $query->where('priority', $priority);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $tasks = $query->orderBy('due_date')->get();
        $departments = Department::where('is_active', true)->get();
        $users = User::where('is_active', true)->get();

        // Group into Kanban columns
        $kanban = [
            'pending' => $tasks->where('status', 'pending'),
            'in_progress' => $tasks->where('status', 'in_progress'),
            'on_hold' => $tasks->where('status', 'on_hold'),
            'completed' => $tasks->where('status', 'completed'),
        ];

        return view('admin.tasks.index', compact('tasks', 'kanban', 'departments', 'users'));
    }

    public function storeTask(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'assigned_to' => 'nullable|exists:users,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
            'related_module' => 'nullable|string',
            'related_reference' => 'nullable|string',
        ]);

        $taskNo = 'TSK-' . date('Ym') . '-' . str_pad((ErpTask::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT);

        ErpTask::create(array_merge($validated, [
            'task_no' => $taskNo,
            'created_by' => auth()->id(),
            'status' => 'pending',
            'progress_percent' => 0,
        ]));

        return back()->with('success', "Task {$taskNo} assigned successfully!");
    }

    public function updateTaskStatus(Request $request, ErpTask $task)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,on_hold,completed,cancelled',
            'progress_percent' => 'nullable|integer|min:0|max:100',
        ]);

        $updateData = ['status' => $validated['status']];
        if (isset($validated['progress_percent'])) {
            $updateData['progress_percent'] = $validated['progress_percent'];
        }
        if ($validated['status'] === 'completed') {
            $updateData['completed_at'] = now();
            $updateData['progress_percent'] = 100;
        }

        $task->update($updateData);

        return back()->with('success', "Task {$task->task_no} status updated.");
    }

    /**
     * Approval Workflows Builder
     */
    public function workflows()
    {
        $workflows = ApprovalWorkflow::with(['department', 'stages.role', 'stages.user'])->get();
        $departments = Department::where('is_active', true)->get();
        $roles = Role::orderBy('name')->get();
        $users = User::where('is_active', true)->get();

        return view('admin.workflows.index', compact('workflows', 'departments', 'roles', 'users'));
    }

    public function storeWorkflow(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'module' => 'required|string|max:50',
            'department_id' => 'nullable|exists:departments,id',
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0',
            'stages' => 'required|array|min:1',
            'stages.*.stage_name' => 'required|string|max:100',
            'stages.*.approver_type' => 'required|in:role,user,department_head',
            'stages.*.role_id' => 'nullable|exists:roles,id',
            'stages.*.user_id' => 'nullable|exists:users,id',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $workflow = ApprovalWorkflow::create([
                'name' => $validated['name'],
                'module' => $validated['module'],
                'department_id' => $validated['department_id'] ?? null,
                'min_amount' => $validated['min_amount'] ?? 0,
                'max_amount' => $validated['max_amount'] ?? null,
                'is_active' => true,
            ]);

            foreach ($validated['stages'] as $index => $stage) {
                $workflow->stages()->create([
                    'stage_order' => $index + 1,
                    'stage_name' => $stage['stage_name'],
                    'approver_type' => $stage['approver_type'],
                    'role_id' => $stage['role_id'] ?? null,
                    'user_id' => $stage['user_id'] ?? null,
                    'can_reject' => true,
                ]);
            }
        });

        return back()->with('success', 'Enterprise Approval Workflow successfully created!');
    }

    /**
     * Security & Audit Logs
     */
    public function securityLogs(Request $request)
    {
        $query = SecurityLog::with('user');

        if ($eventType = $request->input('event_type')) {
            $query->where('event_type', $eventType);
        }
        if ($severity = $request->input('severity')) {
            $query->where('severity', $severity);
        }
        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        $logs = $query->latest()->paginate(25)->withQueryString();
        $users = User::orderBy('name')->get();
        $eventTypes = SecurityLog::select('event_type')->distinct()->pluck('event_type');

        return view('admin.security.index', compact('logs', 'users', 'eventTypes'));
    }
}
