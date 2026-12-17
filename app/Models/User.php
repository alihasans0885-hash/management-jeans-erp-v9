<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function departments(): BelongsToMany
    {
        return $this->belongsToMany(Department::class, 'department_user')
            ->withPivot('is_primary', 'role_title')
            ->withTimestamps();
    }

    public function warehouses(): BelongsToMany
    {
        return $this->belongsToMany(Warehouse::class, 'user_warehouses')
            ->withPivot('is_primary', 'can_view', 'can_issue', 'can_transfer', 'can_adjust')
            ->withTimestamps();
    }

    public function permissionOverrides(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'user_permissions')
            ->withPivot('is_granted', 'granted_by')
            ->withTimestamps();
    }

    public function tasksAssigned(): HasMany
    {
        return $this->hasMany(ErpTask::class, 'assigned_to');
    }

    public function tasksCreated(): HasMany
    {
        return $this->hasMany(ErpTask::class, 'created_by');
    }

    public function isSuperAdmin(): bool
    {
        if ($this->id === 1) {
            return true;
        }

        $roleLower = strtolower(trim($this->role ?? ''));
        if (in_array($roleLower, ['super admin', 'super-admin', 'superadmin', 'admin', 'administrator', 'system admin', 'organization admin', 'owner', 'director', 'managing director', 'plant head'])) {
            return true;
        }

        return $this->roles()->whereIn('slug', ['super-admin', 'admin', 'administrator'])->exists();
    }

    public function hasRole(string $roleSlug): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->roles->contains('slug', $roleSlug) || strtolower($this->role ?? '') === strtolower(str_replace('-', ' ', $roleSlug));
    }

    public function hasPermissionTo(string $permissionSlug): bool
    {
        // 1. Super Admin has unrestricted bypass
        if ($this->isSuperAdmin()) {
            return true;
        }

        // 2. Check direct user-specific permission override first
        $override = $this->permissionOverrides()->where('slug', $permissionSlug)->first();
        if ($override) {
            return (bool) $override->pivot->is_granted;
        }

        // 3. Fallback to assigned roles' permissions
        return $this->roles()->whereHas('permissions', function ($query) use ($permissionSlug) {
            $query->where('slug', $permissionSlug);
        })->exists();
    }

    public function canAccessWarehouse(int $warehouseId, string $action = 'view'): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        $warehouse = $this->warehouses()->where('warehouses.id', $warehouseId)->first();
        if (!$warehouse) {
            return false;
        }

        $column = 'can_' . $action;
        return (bool) ($warehouse->pivot->$column ?? true);
    }
}
