@extends('layouts.app')

@section('title', 'Edit Consignment #' . $shipment->tracking_number)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Breadcrumb -->
    <nav class="flex items-center text-xs font-semibold text-stone-500 space-x-2">
        <a href="{{ route('dashboard') }}" class="hover:text-stone-900">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
        <a href="{{ route('shipments.index') }}" class="hover:text-stone-900">Shipments</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
        <a href="{{ route('shipments.show', $shipment->id) }}" class="font-mono text-stone-700 hover:text-stone-900">{{ $shipment->tracking_number }}</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
        <span class="text-stone-900 font-bold">Edit</span>
    </nav>

    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6 sm:p-8">
        <div class="pb-6 border-b border-stone-200 mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-stone-900">Edit Shipment</h1>
                <p class="text-xs text-stone-500 mt-1">Consignment #<span class="font-mono font-bold text-terracotta-700">{{ $shipment->tracking_number }}</span></p>
            </div>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase border {{ $shipment->status_badge_class }}">
                Current: {{ $shipment->status }}
            </span>
        </div>

        <form action="{{ route('shipments.update', $shipment->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Lifecycle Status</label>
                    <select name="status" class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500/20">
                        @foreach (['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'] as $st)
                        <option value="{{ $st }}" {{ old('status', $shipment->status) === $st ? 'selected' : '' }}>
                            {{ $st }}
                        </option>
                        @endforeach
                    </select>
                    <span class="text-[10px] text-stone-400 mt-1 block">Validated via State Machine rules</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Carrier</label>
                    <select name="carrier_id" class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl focus:outline-none">
                        @foreach ($carriers as $car)
                        <option value="{{ $car->id }}" {{ old('carrier_id', $shipment->carrier_id) == $car->id ? 'selected' : '' }}>
                            [{{ $car->type }}] {{ $car->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Reference Number</label>
                    <input type="text" name="reference_number" value="{{ old('reference_number', $shipment->reference_number) }}"
                        class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Cargo Classification</label>
                    <input type="text" name="cargo_type" value="{{ old('cargo_type', $shipment->cargo_type) }}"
                        class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl">
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Total Weight (kg)</label>
                    <input type="number" step="0.01" name="total_weight_kg" value="{{ old('total_weight_kg', $shipment->total_weight_kg) }}"
                        class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Volume (CBM)</label>
                    <input type="number" step="0.01" name="total_volume_cbm" value="{{ old('total_volume_cbm', $shipment->total_volume_cbm) }}"
                        class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Expected Departure</label>
                    <input type="datetime-local" name="expected_departure" value="{{ old('expected_departure', $shipment->expected_departure?->format('Y-m-d\TH:i')) }}"
                        class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Expected Arrival</label>
                    <input type="datetime-local" name="expected_arrival" value="{{ old('expected_arrival', $shipment->expected_arrival?->format('Y-m-d\TH:i')) }}"
                        class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Estimated Arrival (ETA)</label>
                    <input type="datetime-local" name="estimated_arrival" value="{{ old('estimated_arrival', $shipment->estimated_arrival?->format('Y-m-d\TH:i')) }}"
                        class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Handling Directives &amp; Operational Notes</label>
                <textarea name="notes" rows="3" class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl">{{ old('notes', $shipment->notes) }}</textarea>
            </div>

            <div class="pt-6 border-t border-stone-200 flex items-center justify-end gap-3">
                <a href="{{ route('shipments.show', $shipment->id) }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-stone-600 hover:text-stone-900 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-terracotta-700 hover:bg-terracotta-800 shadow-md shadow-terracotta-700/20 transition-colors">
                    Save Changes &amp; Recalculate ETA
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
