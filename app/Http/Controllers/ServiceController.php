<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\ServiceTicket;
use App\Models\User;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $tickets = ServiceTicket::with(['customer', 'technician'])->latest()->paginate(15);
        $customers = Customer::all();
        $technicians = User::all();

        return view('services.index', compact('tickets', 'customers', 'technicians'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_name' => 'required|string',
            'serial_no' => 'nullable|string',
            'issue_description' => 'required|string',
            'service_charge' => 'nullable|numeric|min:0',
            'parts_cost' => 'nullable|numeric|min:0',
            'priority' => 'required|in:low,medium,high,urgent',
            'technician_id' => 'nullable|exists:users,id',
        ]);

        $serviceCharge = (float) ($validated['service_charge'] ?? 0);
        $partsCost = (float) ($validated['parts_cost'] ?? 0);

        ServiceTicket::create(array_merge($validated, [
            'ticket_no' => 'SRV-' . date('Ymd') . '-' . rand(1000, 9999),
            'service_charge' => $serviceCharge,
            'parts_cost' => $partsCost,
            'total_amount' => $serviceCharge + $partsCost,
            'status' => 'pending',
            'received_date' => now()->toDateString(),
        ]));

        return back()->with('success', 'Workshop service ticket logged.');
    }

    public function updateStatus(Request $request, ServiceTicket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,diagnosing,in_progress,waiting_parts,completed,delivered',
        ]);

        $ticket->status = $validated['status'];
        if ($validated['status'] === 'completed') {
            $ticket->completed_date = now()->toDateString();
        } elseif ($validated['status'] === 'delivered') {
            $ticket->delivered_date = now()->toDateString();
        }
        $ticket->save();

        return back()->with('success', "Ticket #{$ticket->ticket_no} updated to {$ticket->status}.");
    }
}
