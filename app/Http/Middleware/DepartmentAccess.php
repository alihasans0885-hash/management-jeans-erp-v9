<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Limits each user to their department's modules and allowed actions. */
class DepartmentAccess
{
    public const MODULES = [
        'management' => ['', 'dashboard', 'reports'],
        'store' => ['inventory', 'fabric-rolls', 'products', 'requisitions', 'barcodes', 'scanner', 'warehouses', 'transfers', 'boxes', 'categories', 'brands', 'print'],
        'purchase' => ['purchases', 'suppliers', 'approvals', 'quotations', 'purchase-quotations'],
        'production' => ['production', 'boms', 'costing', 'floor-tracker', 'washing', 'dyeing', 'qc'],
        'sales' => ['sales', 'customers', 'challans', 'returns', 'pos', 'transport'],
        'accounts' => ['accounts', 'expenses', 'journals', 'reports/financial'],
        'it' => ['it-assets', 'maintenance', 'services'],
        'hr' => ['employees', 'services', 'projects'],
    ];

    public static function moduleFor(string $path): ?string
    {
        $path = trim($path, '/');
        $first = explode('/', $path)[0];
        if (str_starts_with($path, 'reports/financial')) {
            return 'accounts';
        }
        foreach (self::MODULES as $module => $segments) {
            if (in_array($first, $segments, true)) {
                return $module;
            }
        }

        return null;
    }

    public function handle(Request $request, Closure $next)
    {
        if (session()->has('locale')) {
            app()->setLocale(session('locale'));
        }
        $user = $request->user();
        if (! $user || $user->isSuperAdmin() || $request->is('logout', 'global-search', 'quick-entry', 'documents/*', 'lang/*')) {
            $response = $next($request);
            $this->logWriteAction($request, $user, $response);

            return $response;
        }

        if ($request->is('department/*')) {
            abort_unless($user->hasPermissionTo($request->segment(2) . '.dashboard'), 403, 'Ask the Super Admin for dashboard access.');

            return $next($request);
        }

        $module = self::moduleFor($request->path());
        abort_if($module === null, 403, 'Only the Super Admin can open this page.');

        $path = $request->path();
        $action = match (true) {
            $request->isMethod('delete') || (! $request->isMethodSafe() && preg_match('/delete|destroy|remove|cancel|void/', $path)) => 'delete',
            $request->isMethod('put') || $request->isMethod('patch') || str_ends_with($path, '/edit')
                || (! $request->isMethodSafe() && preg_match('/update|status|adjust|approve|reject/', $path)) => 'edit',
            ! $request->isMethodSafe() || str_ends_with($path, '/create') => 'create',
            default => 'view',
        };

        // Only Super Admin or staff explicitly granted Correction Access can edit/delete records.
        if (in_array($action, ['edit', 'delete'], true) && ! $user->hasPermissionTo('system.correct_records')) {
            abort(403, 'Only the Super Admin or authorized Correction Staff can edit or delete records.');
        }

        if ($user->hasPermissionTo("$module.$action") || (in_array($action, ['edit', 'delete'], true) && $user->hasPermissionTo('system.correct_records') && $user->hasPermissionTo("$module.view"))) {
            $response = $next($request);
            $this->logWriteAction($request, $user, $response, $module);

            return $response;
        }

        // Send staff without dashboard access to their own department.
        if ($module === 'management' && $request->isMethodSafe()) {
            foreach (['inventory' => 'store', 'purchases' => 'purchase', 'production' => 'production', 'sales' => 'sales', 'expenses' => 'accounts', 'it-assets' => 'it', 'employees' => 'hr'] as $url => $own) {
                if ($user->hasPermissionTo("$own.view")) {
                    return redirect("/$url");
                }
            }
        }

        abort(403, 'Your department does not have permission for this action. Contact the Super Admin.');
    }

    private function logWriteAction(Request $request, $user, $response, ?string $module = null): void
    {
        if (! $user || $request->isMethodSafe() || $response->getStatusCode() >= 400) {
            return;
        }
        if ($request->is('logout', 'dashboard/ai-summary', 'scanner/lookup')) {
            return;
        }

        $path = trim($request->path(), '/');
        $dept = $module ? ucfirst($module) : (self::moduleFor($path) ? ucfirst(self::moduleFor($path)) : 'Admin');
        if (str_starts_with($path, 'warehouses') || str_starts_with($path, 'transfers')) {
            $dept = 'Warehouse';
        }

        $input = collect($request->except(['_token', '_method', 'password', 'password_confirmation']))
            ->filter(fn ($v) => ! is_array($v) && ! is_object($v) && trim((string) $v) !== '')
            ->take(5)
            ->map(fn ($v, $k) => "{$k}: " . mb_strimwidth((string) $v, 0, 40, '…'))
            ->implode(', ');

        try {
            \App\Models\ActivityLog::log(
                "{$dept}: " . strtoupper($request->method()) . " /{$path}",
                $dept,
                $input !== '' ? $input : "Submitted action on /{$path}",
                $user->id
            );
        } catch (\Throwable) {
            // Never block business request if audit logging fails
        }
    }
}
