<?php

namespace App\Http\Controllers;

use App\Models\DeliveryChallan;
use App\Models\GatePass;
use App\Models\TransportTrip;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransportController extends Controller
{
    public function index(Request $request)
    {
        $vehicles = Vehicle::withCount('trips')->latest()->get();
        $trips = TransportTrip::with(['vehicle', 'deliveryChallan'])->latest()->paginate(15);
        $gatePasses = GatePass::with('issuer')->latest()->limit(10)->get();

        $metrics = [
            'total_vehicles' => $vehicles->count(),
            'active_on_trip' => $vehicles->where('status', 'on_trip')->count(),
            'available_vehicles' => $vehicles->where('status', 'available')->count(),
            'total_trips' => TransportTrip::count(),
            'total_fleet_cost' => TransportTrip::sum('total_trip_cost'),
        ];

        return view('transport.index', compact('vehicles', 'trips', 'gatePasses', 'metrics'));
    }

    public function storeVehicle(Request $request)
    {
        $validated = $request->validate([
            'vehicle_no' => 'required|string|unique:vehicles,vehicle_no',
            'vehicle_type' => 'required|string',
            'model_name' => 'nullable|string',
            'capacity_tons' => 'required|numeric|min:0.5',
            'fuel_type' => 'required|string',
            'driver_name' => 'nullable|string',
            'driver_phone' => 'nullable|string',
            'driver_license' => 'nullable|string',
            'ownership_type' => 'required|in:company_owned,rented_third_party',
            'transporter_company' => 'nullable|string',
        ]);

        Vehicle::create(array_merge($validated, ['status' => 'available']));

        return back()->with('success', "Vehicle {$validated['vehicle_no']} added to EANS Fleet.");
    }

    public function storeTrip(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'from_location' => 'required|string',
            'to_destination' => 'required|string',
            'departure_time' => 'required|date',
            'trip_type' => 'required|string',
            'delivery_challan_id' => 'nullable|exists:delivery_challans,id',
            'fuel_cost' => 'nullable|numeric|min:0',
            'toll_and_charges' => 'nullable|numeric|min:0',
            'driver_allowance' => 'nullable|numeric|min:0',
            'distance_km' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
            $tripNo = 'TRIP-' . date('Ym') . '-' . strtoupper(substr(uniqid(), -4));

            $fuel = (float) ($validated['fuel_cost'] ?? 0);
            $toll = (float) ($validated['toll_and_charges'] ?? 0);
            $allowance = (float) ($validated['driver_allowance'] ?? 0);
            $totalCost = $fuel + $toll + $allowance;

            $trip = TransportTrip::create([
                'trip_no' => $tripNo,
                'vehicle_id' => $vehicle->id,
                'driver_name' => $vehicle->driver_name ?? 'Designated Driver',
                'driver_phone' => $vehicle->driver_phone ?? null,
                'from_location' => $validated['from_location'],
                'to_destination' => $validated['to_destination'],
                'departure_time' => $validated['departure_time'],
                'trip_type' => $validated['trip_type'],
                'delivery_challan_id' => $validated['delivery_challan_id'] ?? null,
                'fuel_cost' => $fuel,
                'toll_and_charges' => $toll,
                'driver_allowance' => $allowance,
                'total_trip_cost' => $totalCost,
                'distance_km' => $validated['distance_km'] ?? 0,
                'status' => 'in_transit',
                'notes' => $validated['notes'] ?? null,
            ]);

            $vehicle->status = 'on_trip';
            $vehicle->save();

            // Auto-generate Security Outward Gate Pass
            GatePass::create([
                'gate_pass_no' => 'GP-' . date('Ymd') . '-' . rand(1000, 9999),
                'pass_type' => 'outward_goods',
                'transport_trip_id' => $trip->id,
                'vehicle_no' => $vehicle->vehicle_no,
                'driver_name' => $trip->driver_name,
                'destination' => $trip->to_destination,
                'items_summary' => "Commercial Dispatch on Trip #{$trip->trip_no}",
                'issued_by' => auth()->id(),
                'status' => 'cleared_gate',
                'departed_at' => now(),
            ]);

            return back()->with('success', "Trip #{$trip->trip_no} dispatched with Security Gate Pass.");
        });
    }

    public function updateTripStatus(Request $request, TransportTrip $trip)
    {
        $validated = $request->validate([
            'status' => 'required|in:loading,in_transit,delivered,completed,cancelled',
        ]);

        $trip->status = $validated['status'];
        if ($validated['status'] === 'delivered' || $validated['status'] === 'completed') {
            $trip->actual_arrival = now();
            if ($trip->vehicle) {
                $trip->vehicle->status = 'available';
                $trip->vehicle->save();
            }
        }
        $trip->save();

        return back()->with('success', "Trip #{$trip->trip_no} updated to {$trip->status}.");
    }

    public function storeGatePass(Request $request)
    {
        $validated = $request->validate([
            'pass_type' => 'required|string',
            'vehicle_no' => 'required|string',
            'driver_name' => 'required|string',
            'destination' => 'nullable|string',
            'challan_no' => 'nullable|string',
            'items_summary' => 'required|string',
            'security_seal_no' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        GatePass::create(array_merge($validated, [
            'gate_pass_no' => 'GP-' . date('Ymd') . '-' . rand(1000, 9999),
            'issued_by' => auth()->id(),
            'status' => 'cleared_gate',
            'departed_at' => now(),
        ]));

        return back()->with('success', 'Security Gate Pass issued.');
    }
}
