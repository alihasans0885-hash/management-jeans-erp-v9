<x-app-layout>
    <x-slot name="title">Transport & Logistics Fleet - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Transport Fleet, Freight Trips & Security Gate Passes</x-slot>

    <!-- Top KPI Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Fleet Vehicles</span>
            <h3 class="text-xl font-black text-slate-900 mt-1">{{ $metrics['total_vehicles'] }} <span class="text-xs font-bold text-slate-400">Units</span></h3>
            <span class="text-[10px] text-slate-500">Trucks, vans & container haulers</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">On The Road (Active)</span>
            <h3 class="text-xl font-black text-amber-600 mt-1">{{ $metrics['active_on_trip'] }}</h3>
            <span class="text-[10px] text-amber-600 font-semibold">Currently executing freight trips</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Available at Yard</span>
            <h3 class="text-xl font-black text-emerald-600 mt-1">{{ $metrics['available_vehicles'] }}</h3>
            <span class="text-[10px] text-emerald-600 font-semibold">Ready for dispatch</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Fleet Expenses</span>
            <h3 class="text-xl font-black text-[#635BFF] mt-1"><span x-text="currencySymbol">$</span>{{ number_format($metrics['total_fleet_cost'], 2) }}</h3>
            <span class="text-[10px] text-slate-500">{{ $metrics['total_trips'] }} total delivery trips run</span>
        </div>
    </div>

    <!-- Tabbed Navigation -->
    <div x-data="{ tab: 'trips' }">
        <div class="flex items-center justify-between border-b border-[#E5EAF2] mb-6">
            <div class="flex items-center gap-4">
                <button @click="tab = 'trips'" :class="tab === 'trips' ? 'border-[#635BFF] text-[#635BFF]' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="py-3 px-1 border-b-2 font-bold text-xs flex items-center gap-2 transition">
                    <i data-lucide="navigation" class="w-4 h-4"></i>
                    <span>Logistics Trips & Dispatch</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-indigo-50 text-[#635BFF]">{{ $trips->total() }}</span>
                </button>
                <button @click="tab = 'fleet'" :class="tab === 'fleet' ? 'border-[#635BFF] text-[#635BFF]' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="py-3 px-1 border-b-2 font-bold text-xs flex items-center gap-2 transition">
                    <i data-lucide="truck" class="w-4 h-4"></i>
                    <span>Fleet Vehicles</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-slate-100 text-slate-600">{{ $vehicles->count() }}</span>
                </button>
                <button @click="tab = 'gatepasses'" :class="tab === 'gatepasses' ? 'border-[#635BFF] text-[#635BFF]' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="py-3 px-1 border-b-2 font-bold text-xs flex items-center gap-2 transition">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    <span>Security Gate Passes</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-emerald-50 text-emerald-600">{{ $gatePasses->count() }}</span>
                </button>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" onclick="document.getElementById('vehicleModal').classList.remove('hidden')"
                        class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Add Vehicle</span>
                </button>
                <button type="button" onclick="document.getElementById('tripModal').classList.remove('hidden')"
                        class="px-3.5 py-1.5 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="send" class="w-3.5 h-3.5"></i>
                    <span>Dispatch Trip</span>
                </button>
                <button type="button" onclick="document.getElementById('gatePassModal').classList.remove('hidden')"
                        class="px-3 py-1.5 rounded-xl bg-slate-800 text-white text-xs font-bold hover:bg-black transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="shield" class="w-3.5 h-3.5"></i>
                    <span>Manual Gate Pass</span>
                </button>
            </div>
        </div>

        <!-- TAB 1: Trips -->
        <div x-show="tab === 'trips'">
            <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
                <div class="p-4 border-b border-[#E5EAF2] flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Transport Trip Schedule & Freight Tracking</h4>
                        <p class="text-xs text-slate-400">Inbound material transport and outward customer delivery routes</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-[#E5EAF2] text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                                <th class="py-3 px-4">Trip #</th>
                                <th class="py-3 px-4">Vehicle & Driver</th>
                                <th class="py-3 px-4">Route (Origin &rarr; Destination)</th>
                                <th class="py-3 px-4">Type</th>
                                <th class="py-3 px-4">Departure</th>
                                <th class="py-3 px-4 text-right">Trip Cost</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5EAF2]">
                            @forelse($trips as $trip)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3 px-4 font-mono font-bold text-[#635BFF]">
                                        {{ $trip->trip_no }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-slate-900">{{ $trip->vehicle?->vehicle_no ?? 'Unassigned' }}</div>
                                        <div class="text-[10px] text-slate-400">Driver: {{ $trip->driver_name }} ({{ $trip->driver_phone ?? 'N/A' }})</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-slate-800">{{ $trip->from_location }} &rarr; {{ $trip->to_destination }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $trip->distance_km > 0 ? $trip->distance_km.' KM distance' : 'Local transport' }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 uppercase">
                                            {{ str_replace('_', ' ', $trip->trip_type) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-slate-600">
                                        {{ \Carbon\Carbon::parse($trip->departure_time)->format('M d, H:i') }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">
                                        <span x-text="currencySymbol">$</span>{{ number_format($trip->total_trip_cost, 2) }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if($trip->status === 'delivered' || $trip->status === 'completed')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600">Delivered</span>
                                        @elseif($trip->status === 'in_transit')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600">In Transit</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">{{ ucfirst($trip->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        @if($trip->status === 'in_transit')
                                            <form method="POST" action="{{ route('transport.trips.status', $trip->id) }}" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="delivered">
                                                <button type="submit" class="px-2 py-1 rounded bg-emerald-50 text-emerald-600 hover:bg-emerald-100 font-bold text-[10px] transition">
                                                    Mark Delivered
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-6 text-center text-slate-400">
                                        No transport trips recorded. Click "Dispatch Trip" to launch fleet delivery.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($trips->hasPages())
                    <div class="p-4 border-t border-[#E5EAF2]">
                        {{ $trips->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- TAB 2: Fleet Vehicles -->
        <div x-show="tab === 'fleet'" style="display: none;">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @forelse($vehicles as $vehicle)
                    <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#E5EAF2] hover:border-indigo-200 transition">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-slate-100 text-slate-700 uppercase">
                                {{ str_replace('_', ' ', $vehicle->vehicle_type) }}
                            </span>
                            @if($vehicle->status === 'available')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600">Available</span>
                            @elseif($vehicle->status === 'on_trip')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600">On The Road</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">Maintenance</span>
                            @endif
                        </div>

                        <h4 class="text-base font-black text-slate-900 mb-0.5">{{ $vehicle->vehicle_no }}</h4>
                        <p class="text-xs text-slate-400 mb-3">{{ $vehicle->model_name ?? 'Heavy Commercial Unit' }}</p>

                        <div class="space-y-1.5 text-xs text-slate-600 border-t border-slate-100 pt-3">
                            <div class="flex justify-between">
                                <span class="text-slate-400">Payload Capacity:</span>
                                <span class="font-bold text-slate-800">{{ $vehicle->capacity_tons }} Metric Tons</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Assigned Driver:</span>
                                <span class="font-bold text-slate-800">{{ $vehicle->driver_name ?? 'Designated Driver' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Driver Phone:</span>
                                <span class="font-mono text-slate-700">{{ $vehicle->driver_phone ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Ownership:</span>
                                <span class="font-semibold text-slate-700 capitalize">{{ str_replace('_', ' ', $vehicle->ownership_type) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Lifetime Trips:</span>
                                <span class="font-bold text-[#635BFF]">{{ $vehicle->trips_count }} Trips</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 bg-white rounded-2xl p-8 text-center text-slate-400 border border-[#E5EAF2]">
                        <i data-lucide="truck" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                        <p class="text-sm font-semibold">No vehicles registered in JMCL Fleet yet.</p>
                        <button type="button" onclick="document.getElementById('vehicleModal').classList.remove('hidden')"
                                class="mt-3 px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold">
                            Add First Vehicle
                        </button>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- TAB 3: Gate Passes -->
        <div x-show="tab === 'gatepasses'" style="display: none;">
            <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
                <div class="p-4 border-b border-[#E5EAF2] flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Security Gate Passes (Outward / Inward Verification)</h4>
                        <p class="text-xs text-slate-400">Factory main entrance clearance documentation</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-[#E5EAF2] text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                                <th class="py-3 px-4">Gate Pass #</th>
                                <th class="py-3 px-4">Pass Type</th>
                                <th class="py-3 px-4">Vehicle #</th>
                                <th class="py-3 px-4">Driver Name</th>
                                <th class="py-3 px-4">Destination</th>
                                <th class="py-3 px-4">Cargo / Material Summary</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4">Cleared At</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5EAF2]">
                            @forelse($gatePasses as $gp)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3 px-4 font-mono font-bold text-slate-900">{{ $gp->gate_pass_no }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                            {{ $gp->pass_type === 'outward_goods' ? 'bg-amber-50 text-amber-600' : 'bg-blue-50 text-blue-600' }}">
                                            {{ str_replace('_', ' ', $gp->pass_type) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 font-bold text-slate-800">{{ $gp->vehicle_no }}</td>
                                    <td class="py-3 px-4 text-slate-700">{{ $gp->driver_name }}</td>
                                    <td class="py-3 px-4 text-slate-600">{{ $gp->destination ?? 'Factory Exit' }}</td>
                                    <td class="py-3 px-4 text-slate-600 max-w-xs truncate">{{ $gp->items_summary }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600">
                                            Gate Cleared
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-slate-500 font-mono">
                                        {{ $gp->departed_at ? \Carbon\Carbon::parse($gp->departed_at)->format('M d, H:i') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-6 text-center text-slate-400">
                                        No security gate passes issued yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <!-- Modal: Add Vehicle -->
    <div id="vehicleModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl p-6 max-w-lg w-full shadow-2xl border border-slate-100 mx-4">
            <h3 class="text-base font-bold text-slate-900 mb-1">Add Fleet Vehicle</h3>
            <p class="text-xs text-slate-500 mb-4">Register company truck, covered van or transport container.</p>
            <form method="POST" action="{{ route('transport.vehicles.store') }}">
                @csrf
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Vehicle License Plate # <span class="text-rose-500">*</span></label>
                        <input type="text" name="vehicle_no" required placeholder="e.g. DHAKA-METRO-TA-11-2045"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono font-bold focus:ring-2 focus:ring-[#635BFF]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Vehicle Type <span class="text-rose-500">*</span></label>
                        <select name="vehicle_type" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold">
                            <option value="covered_van">Covered Van</option>
                            <option value="truck_5ton">5-Ton Commercial Truck</option>
                            <option value="truck_10ton">10-Ton Heavy Truck</option>
                            <option value="trailer">Trailer / Container Hauler</option>
                            <option value="pickup">Pickup Van (1.5 Ton)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Model / Make</label>
                        <input type="text" name="model_name" placeholder="Isuzu Forward"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Capacity (Tons) <span class="text-rose-500">*</span></label>
                        <input type="number" step="0.1" min="0.5" name="capacity_tons" value="5.0" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-center">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Fuel Type</label>
                        <select name="fuel_type" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold">
                            <option value="diesel">Diesel</option>
                            <option value="cng">CNG</option>
                            <option value="petrol">Petrol / Octane</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Primary Driver Name</label>
                        <input type="text" name="driver_name" placeholder="Driver Full Name"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Driver Phone Number</label>
                        <input type="text" name="driver_phone" placeholder="+880 1711-XXXXXX"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ownership Type</label>
                        <select name="ownership_type" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold">
                            <option value="company_owned">Company Owned (JMCL)</option>
                            <option value="rented_third_party">Rented / Third-Party Freight</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Transporter / Logistics Co.</label>
                        <input type="text" name="transporter_company" placeholder="JMCL In-house Fleet"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('vehicleModal').classList.add('hidden')"
                            class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700">
                        Save Vehicle
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Dispatch Trip -->
    <div id="tripModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl p-6 max-w-lg w-full shadow-2xl border border-slate-100 mx-4">
            <h3 class="text-base font-bold text-slate-900 mb-1">Dispatch Transport Trip</h3>
            <p class="text-xs text-slate-500 mb-4">Assign vehicle, route, costs, and generate Security Outward Gate Pass automatically.</p>
            <form method="POST" action="{{ route('transport.trips.store') }}">
                @csrf
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Assign Fleet Vehicle <span class="text-rose-500">*</span></label>
                        <select name="vehicle_id" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold">
                            @foreach($vehicles as $veh)
                                <option value="{{ $veh->id }}" {{ $veh->status === 'available' ? '' : 'disabled' }}>
                                    {{ $veh->vehicle_no }} ({{ $veh->capacity_tons }}T) - {{ ucfirst($veh->status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Trip Mission Type</label>
                        <select name="trip_type" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold">
                            <option value="delivery_to_customer">Customer Finished Goods Delivery</option>
                            <option value="raw_material_inbound">Raw Material Inbound Transport</option>
                            <option value="inter_warehouse_transfer">Inter-Warehouse Stock Transfer</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Origin Location <span class="text-rose-500">*</span></label>
                        <input type="text" name="from_location" value="Mallik Tower, 3–14 Zoo Road, Dhaka 1216, Bangladesh" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Destination Address <span class="text-rose-500">*</span></label>
                        <input type="text" name="to_destination" placeholder="Client Warehouse / Port / Hub" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Departure Time <span class="text-rose-500">*</span></label>
                        <input type="datetime-local" name="departure_time" value="{{ date('Y-m-d\TH:i') }}" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Estimated Distance (KM)</label>
                        <input type="number" step="1" min="0" name="distance_km" placeholder="e.g. 85"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Fuel Cost (<span x-text="currencySymbol">$</span>)</label>
                        <input type="number" step="0.01" min="0" name="fuel_cost" value="0"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Toll & Charges (<span x-text="currencySymbol">$</span>)</label>
                        <input type="number" step="0.01" min="0" name="toll_and_charges" value="0"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Driver Allowance (<span x-text="currencySymbol">$</span>)</label>
                        <input type="number" step="0.01" min="0" name="driver_allowance" value="0"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('tripModal').classList.add('hidden')"
                            class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700">
                        Dispatch & Issue Pass
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Manual Gate Pass -->
    <div id="gatePassModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-slate-100 mx-4">
            <h3 class="text-base font-bold text-slate-900 mb-1">Issue Security Gate Pass</h3>
            <p class="text-xs text-slate-500 mb-4">Main gate clearance documentation for materials and transport.</p>
            <form method="POST" action="{{ route('transport.gatePasses.store') }}">
                @csrf
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pass Category</label>
                        <select name="pass_type" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold">
                            <option value="outward_goods">Outward Finished Goods</option>
                            <option value="inward_materials">Inward Raw Materials</option>
                            <option value="returnable_gate_pass">Returnable Gate Pass</option>
                            <option value="scrap_outward">Scrap / Waste Outward</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Vehicle No. <span class="text-rose-500">*</span></label>
                        <input type="text" name="vehicle_no" required placeholder="DHAKA-METRO..."
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono font-bold">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Driver Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="driver_name" required placeholder="Driver Name"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Destination</label>
                        <input type="text" name="destination" placeholder="Client / Depot address"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Items / Materials Summary <span class="text-rose-500">*</span></label>
                    <textarea name="items_summary" rows="2" required placeholder="Description of cargo loaded, carton counts, seal numbers..."
                              class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('gatePassModal').classList.add('hidden')"
                            class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-black">
                        Issue Gate Pass
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>