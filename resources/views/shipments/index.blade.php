@extends('layouts.app')

@section('title', 'Shipments Directory')

@section('content')
<div class="space-y-6">

    <!-- Page Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-stone-900">Shipments Directory</h1>
            <p class="text-xs text-stone-500 mt-1">Multi-modal global consignments with deterministic telemetry</p>
        </div>

        @if (Auth::user()->isAdmin() || Auth::user()->isStaff())
        <div>
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-terracotta-700 hover:bg-terracotta-800 shadow-md shadow-terracotta-700/20 transition-colors">
                <i data-lucide="plus" class="w-4 h-4 mr-1.5"></i>
                Create Shipment
            </a>
        </div>
        @endif
    </div>

    <!-- Filter & Search Toolbar Card -->
    <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
        <form method="GET" action="{{ route('shipments.index') }}" class="space-y-3">
            <!-- Row 1: Search, Status, Carrier, Delay, Sort Field -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <!-- Search Text -->
                <div class="relative lg:col-span-2">
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search tracking #, reference, cargo, client..."
                        class="w-full pl-9 pr-3 py-2 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                    <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5 pointer-events-none"></i>
                </div>

                <!-- Status Filter -->
                <div>
                    <select name="status" class="w-full px-3 py-2 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                        <option value="">All Statuses</option>
                        @foreach (['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'] as $st)
                        <option value="{{ $st }}" {{ ($filters['status'] ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Carrier Filter -->
                <div>
                    <select name="carrier_id" class="w-full px-3 py-2 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                        <option value="">All Carriers</option>
                        @foreach ($carriers as $c)
                        <option value="{{ $c->id }}" {{ ($filters['carrier_id'] ?? '') == $c->id ? 'selected' : '' }}>
                            [{{ $c->type }}] {{ $c->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Delay Status Filter -->
                <div>
                    <select name="is_delayed" class="w-full px-3 py-2 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                        <option value="">All Schedules</option>
                        <option value="1" {{ ($filters['is_delayed'] ?? '') === '1' ? 'selected' : '' }}>Delayed Only</option>
                        <option value="0" {{ ($filters['is_delayed'] ?? '') === '0' ? 'selected' : '' }}>On-Time Only</option>
                    </select>
                </div>

                <!-- Sort Field -->
                <div>
                    <select name="sort_by" class="w-full px-3 py-2 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                        <option value="created_at" {{ ($filters['sort_by'] ?? 'created_at') === 'created_at' ? 'selected' : '' }}>Sort: Created Date</option>
                        <option value="expected_departure" {{ ($filters['sort_by'] ?? '') === 'expected_departure' ? 'selected' : '' }}>Sort: Departure</option>
                        <option value="expected_arrival" {{ ($filters['sort_by'] ?? '') === 'expected_arrival' ? 'selected' : '' }}>Sort: Expected ETA</option>
                        <option value="total_weight_kg" {{ ($filters['sort_by'] ?? '') === 'total_weight_kg' ? 'selected' : '' }}>Sort: Weight (kg)</option>
                        <option value="status" {{ ($filters['sort_by'] ?? '') === 'status' ? 'selected' : '' }}>Sort: Status</option>
                    </select>
                </div>
            </div>

            <!-- Row 2: Origin, Destination, Date Range, Sort Direction, Actions -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 pt-3 border-t border-stone-100 items-center">
                <div>
                    <select name="origin_id" class="w-full px-3 py-2 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                        <option value="">All Origins</option>
                        @foreach ($locations as $loc)
                        <option value="{{ $loc->id }}" {{ ($filters['origin_id'] ?? '') == $loc->id ? 'selected' : '' }}>
                            [{{ $loc->code }}] {{ $loc->city }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <select name="destination_id" class="w-full px-3 py-2 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                        <option value="">All Destinations</option>
                        @foreach ($locations as $loc)
                        <option value="{{ $loc->id }}" {{ ($filters['destination_id'] ?? '') == $loc->id ? 'selected' : '' }}>
                            [{{ $loc->code }}] {{ $loc->city }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" title="Departure From"
                        class="w-full px-3 py-2 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                </div>

                <div>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" title="Departure To"
                        class="w-full px-3 py-2 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                </div>

                <div>
                    <select name="sort_order" class="w-full px-3 py-2 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                        <option value="desc" {{ ($filters['sort_order'] ?? 'desc') === 'desc' ? 'selected' : '' }}>Order: Descending</option>
                        <option value="asc" {{ ($filters['sort_order'] ?? '') === 'asc' ? 'selected' : '' }}>Order: Ascending</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-grow inline-flex justify-center items-center px-4 py-2 text-xs font-bold text-white bg-stone-900 hover:bg-stone-800 rounded-xl transition-colors">
                        Filter
                    </button>
                    <a href="{{ route('shipments.index') }}" class="p-2 text-stone-400 hover:text-stone-700 rounded-xl border border-stone-200 hover:bg-stone-50 transition-colors" title="Reset Filters">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Shipments Table -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-200 text-stone-600 font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-4">Tracking #</th>
                        <th class="py-3.5 px-4">Client</th>
                        <th class="py-3.5 px-4">Carrier &amp; Mode</th>
                        <th class="py-3.5 px-4">Route</th>
                        <th class="py-3.5 px-4">Weight / Cargo</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Schedule / ETA</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-medium">
                    @forelse ($shipments as $shipment)
                    <tr class="hover:bg-warm-50/70 transition-colors">
                        <!-- Tracking & Ref -->
                        <td class="py-3.5 px-4">
                            <a href="{{ route('shipments.show', $shipment->id) }}" class="font-mono font-bold text-terracotta-700 hover:underline">
                                {{ $shipment->tracking_number }}
                            </a>
                            @if ($shipment->reference_number)
                            <div class="text-[10px] text-stone-400 font-mono mt-0.5">{{ $shipment->reference_number }}</div>
                            @endif
                        </td>

                        <!-- Client -->
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-stone-900">{{ $shipment->customer->name }}</div>
                            <div class="text-[10px] text-stone-500">{{ $shipment->customer->company_name ?? 'Individual' }}</div>
                        </td>

                        <!-- Carrier -->
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-semibold bg-stone-100 text-stone-700">
                                <i data-lucide="{{ $shipment->carrier->type === 'AIR' ? 'plane' : ($shipment->carrier->type === 'SEA' ? 'ship' : 'truck') }}" class="w-3.5 h-3.5 text-stone-500"></i>
                                {{ $shipment->carrier->name }}
                            </span>
                        </td>

                        <!-- Route -->
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-1.5 font-bold text-stone-900">
                                <span>{{ $shipment->origin->code }}</span>
                                <i data-lucide="arrow-right" class="w-3 h-3 text-stone-400"></i>
                                <span>{{ $shipment->destination->code }}</span>
                            </div>
                            <div class="text-[10px] text-stone-400 truncate max-w-[140px]">
                                {{ $shipment->origin->city }} &rarr; {{ $shipment->destination->city }}
                            </div>
                        </td>

                        <!-- Cargo -->
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-stone-800">{{ number_format($shipment->total_weight_kg, 1) }} kg</div>
                            <div class="text-[10px] text-stone-500 truncate max-w-[130px]">{{ $shipment->cargo_type }}</div>
                        </td>

                        <!-- Status -->
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $shipment->status_badge_class }}">
                                {{ $shipment->status }}
                            </span>
                        </td>

                        <!-- Delay / Schedule -->
                        <td class="py-3.5 px-4">
                            @if ($shipment->is_delayed)
                            <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $shipment->delay_badge_class }}">
                                <i data-lucide="alert-circle" class="w-3 h-3"></i>
                                +{{ $shipment->delay_hours }}h ({{ $shipment->delay_severity }})
                            </div>
                            <div class="text-[10px] text-stone-400 mt-0.5">ETA: {{ $shipment->estimated_arrival?->format('d M H:i') }}</div>
                            @else
                            <div class="text-[11px] font-semibold text-emerald-700 flex items-center gap-1">
                                <i data-lucide="check" class="w-3 h-3"></i>
                                On Schedule
                            </div>
                            <div class="text-[10px] text-stone-400 mt-0.5">ETA: {{ $shipment->expected_arrival?->format('d M H:i') }}</div>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('shipments.show', $shipment->id) }}" class="p-1.5 text-stone-600 hover:text-terracotta-700 hover:bg-stone-100 rounded-lg transition-colors" title="View Telemetry & Map">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>

                                @if (Auth::user()->isAdmin() || Auth::user()->isStaff())
                                <a href="{{ route('shipments.edit', $shipment->id) }}" class="p-1.5 text-stone-600 hover:text-blue-700 hover:bg-stone-100 rounded-lg transition-colors" title="Edit Shipment">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </a>
                                @endif

                                @if (Auth::user()->isAdmin())
                                <form action="{{ route('shipments.destroy', $shipment->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this shipment?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-stone-400 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors" title="Delete Shipment">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-stone-400">
                            <i data-lucide="package-x" class="w-10 h-10 mx-auto text-stone-300 mb-2"></i>
                            <div class="font-bold text-stone-600">No shipments match your criteria.</div>
                            <div class="text-[11px] text-stone-400 mt-1">Try clearing filters or creating a new shipment.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($shipments->hasPages())
        <div class="p-4 border-t border-stone-200 bg-stone-50">
            {{ $shipments->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
