<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Employee;
use App\Models\Payroll;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['branch', 'payrolls' => fn($q) => $q->latest()->limit(3)])->get();
        $branches = Branch::all();
        $totalMonthlyPayroll = Employee::where('status', 'active')->sum('basic_salary');

        return view('employees.index', compact('employees', 'branches', 'totalMonthlyPayroll'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'department' => 'required|string',
            'designation' => 'required|string',
            'basic_salary' => 'required|numeric|min:0',
            'joining_date' => 'required|date',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        $empCount = Employee::count() + 1;
        $employeeId = 'EMP-' . str_pad($empCount, 4, '0', STR_PAD_LEFT);

        Employee::create(array_merge($validated, [
            'employee_id' => $employeeId,
            'status' => 'active',
        ]));

        return back()->with('success', "Employee record for {$validated['name']} registered.");
    }

    public function generatePayroll(Request $request)
    {
        $validated = $request->validate([
            'month_year' => 'required|string', // e.g. "2026-11"
        ]);

        $activeEmployees = Employee::where('status', 'active')->get();
        $count = 0;

        foreach ($activeEmployees as $emp) {
            $existing = Payroll::where('employee_id', $emp->id)
                ->where('month_year', $validated['month_year'])
                ->first();

            if (!$existing) {
                Payroll::create([
                    'employee_id' => $emp->id,
                    'month_year' => $validated['month_year'],
                    'basic_salary' => $emp->basic_salary,
                    'allowance' => 0,
                    'bonus' => 0,
                    'deduction' => 0,
                    'net_salary' => $emp->basic_salary,
                    'payment_status' => 'paid',
                    'payment_date' => now()->toDateString(),
                    'payment_method' => 'bank_transfer',
                ]);
                $count++;
            }
        }

        return back()->with('success', "Payroll generated for {$count} active employees for {$validated['month_year']}.");
    }
}
