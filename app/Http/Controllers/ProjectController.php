<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Project;
use App\Models\ProjectCost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with(['customer', 'costs'])->latest()->paginate(15);
        $customers = Customer::all();

        return view('projects.index', compact('projects', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'customer_id' => 'nullable|exists:customers,id',
            'budget' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
        ]);

        Project::create([
            'name' => $validated['name'],
            'code' => 'PRJ-' . strtoupper(Str::random(6)),
            'customer_id' => $validated['customer_id'],
            'budget' => $validated['budget'],
            'cost' => 0,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => 'in_progress',
            'progress_percent' => 10,
        ]);

        return back()->with('success', 'Project created and initialized.');
    }

    public function show(Project $project)
    {
        $project->load(['customer', 'costs']);
        return view('projects.show', compact('project'));
    }

    public function addCost(Request $request, Project $project)
    {
        $validated = $request->validate([
            'cost_type' => 'required|in:material,labor,expense,other',
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
        ]);

        ProjectCost::create(array_merge($validated, ['project_id' => $project->id]));
        $project->cost = $project->costs()->sum('amount');
        $project->save();

        return back()->with('success', 'Cost entry added to project.');
    }
}
