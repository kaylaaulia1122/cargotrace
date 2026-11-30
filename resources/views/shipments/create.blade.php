@extends('layouts.app')

@section('title', 'Create New Consignment')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Breadcrumb -->
    <nav class="flex items-center text-xs font-semibold text-stone-500 space-x-2">
        <a href="{{ route('dashboard') }}" class="hover:text-stone-900">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
        <a href="{{ route('shipments.index') }}" class="hover:text-stone-900">Shipments</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
        <span class="text-stone-900 font-bold">New Consignment</span>
    </nav>

    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6 sm:p-8">
        <div class="pb-6 border-b border-stone-200 mb-6">
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-stone-900">Create New Consignment</h1>
            <p class="text-xs text-stone-500 mt-1">Register new multimodal freight shipment with state tracking</p>
        </div>

        <form action="{{ route('shipments.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Section 1: Customer & Carrier -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Consignee Customer *</label>
                    <select name="customer_id" required class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                        <option value="">-- Select Customer --</option>
                        @foreach ($customers as $c)
                        <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }} ({{ $c->company_name ?? 'Individual' }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Carrier / Line Operator *</label>
                    <select name="carrier_id" required class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                        <option value="">-- Select Carrier --</option>
                        @foreach ($carriers as $car)
                        <option value="{{ $car->id }}" {{ old('carrier_id') == $car->id ? 'selected' : '' }}>
                            [{{ $car->type }}] {{ $car->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Section 2: Origin & Destination -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Origin Facility / Port *</label>
                    <select name="origin_location_id" required class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                        <option value="">-- Select Origin --</option>
                        @foreach ($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('origin_location_id') == $loc->id ? 'selected' : '' }}>
                            [{{ $loc->type }}] {{ $loc->code }} - {{ $loc->name }} ({{ $loc->city }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Destination Port / Hub *</label>
                    <select name="destination_location_id" required class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                        <option value="">-- Select Destination --</option>
                        @foreach ($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('destination_location_id') == $loc->id ? 'selected' : '' }}>
                            [{{ $loc->type }}] {{ $loc->code }} - {{ $loc->name }} ({{ $loc->city }})
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Section 3: Cargo Details -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Cargo Classification *</label>
                    <input type="text" name="cargo_type" required value="{{ old('cargo_type', 'Electronics & Instrumentation') }}"
                        placeholder="e.g. Pharmaceuticals, Textiles, Solar Panels"
                        class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Total Weight (kg) *</label>
                    <input type="number" step="0.01" min="0.1" name="total_weight_kg" id="input_total_weight_kg" required value="{{ old('total_weight_kg', '850.00') }}"
                        class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Volume (CBM)</label>
                    <input type="number" step="0.01" min="0.01" name="total_volume_cbm" value="{{ old('total_volume_cbm', '3.50') }}"
                        class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>
            </div>

            <!-- Section 4: Schedule / Schedule Targets -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Client Reference (PO / BL)</label>
                    <input type="text" name="reference_number" value="{{ old('reference_number') }}" placeholder="e.g. PO-2026-9912"
                        class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Expected Departure *</label>
                    <input type="datetime-local" name="expected_departure" required value="{{ old('expected_departure', now()->format('Y-m-d\TH:i')) }}"
                        class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Expected Arrival *</label>
                    <input type="datetime-local" name="expected_arrival" required value="{{ old('expected_arrival', now()->addDays(2)->format('Y-m-d\TH:i')) }}"
                        class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Handling Notes &amp; Special Directives</label>
                <textarea name="notes" rows="2" placeholder="e.g. Hazardous Materials classification, Cold chain parameters, bonded transit..."
                    class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl">{{ old('notes') }}</textarea>
            </div>

            <!-- Section 5: Manifest Items Repeater -->
            <div class="pt-4 border-t border-stone-200">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-sm font-bold text-stone-900">Customs Manifest Line Items</h3>
                        <p class="text-[11px] text-stone-500">Provide at least one line item for shipping declaration</p>
                    </div>
                    <button type="button" onclick="addItemRow()" class="inline-flex items-center px-3 py-1 text-xs font-bold text-terracotta-700 bg-terracotta-50 hover:bg-terracotta-100 rounded-lg border border-terracotta-200 transition-colors">
                        <i data-lucide="plus" class="w-3.5 h-3.5 mr-1"></i> Add Line Item
                    </button>
                </div>

                <div id="items-container" class="space-y-3">
                    <div class="item-row grid grid-cols-1 sm:grid-cols-6 gap-2 bg-stone-50 p-3 rounded-xl border border-stone-200 text-xs items-center">
                        <div class="sm:col-span-2">
                            <label class="text-[10px] uppercase font-bold text-stone-400 block mb-0.5">Description</label>
                            <input type="text" name="items[0][description]" required value="Precision Integrated Circuits"
                                class="w-full px-2.5 py-1.5 bg-white border border-stone-300 rounded-lg">
                        </div>
                        <div>
                            <label class="text-[10px] uppercase font-bold text-stone-400 block mb-0.5">Package Type</label>
                            <select name="items[0][package_type]" class="w-full px-2 py-1.5 bg-white border border-stone-300 rounded-lg">
                                <option value="BOX">BOX</option>
                                <option value="PALLET" selected>PALLET</option>
                                <option value="CONTAINER">CONTAINER</option>
                                <option value="CRATE">CRATE</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] uppercase font-bold text-stone-400 block mb-0.5">Qty</label>
                            <input type="number" min="1" name="items[0][quantity]" value="10"
                                class="w-full px-2 py-1.5 bg-white border border-stone-300 rounded-lg font-mono">
                        </div>
                        <div>
                            <label class="text-[10px] uppercase font-bold text-stone-400 block mb-0.5">Weight (kg)</label>
                            <input type="number" step="0.1" name="items[0][weight_kg]" value="850.0"
                                class="w-full px-2 py-1.5 bg-white border border-stone-300 rounded-lg font-mono">
                        </div>
                        <div>
                            <label class="text-[10px] uppercase font-bold text-stone-400 block mb-0.5">HS Code</label>
                            <input type="text" name="items[0][hs_code]" value="8542.31.00"
                                class="w-full px-2 py-1.5 bg-white border border-stone-300 rounded-lg font-mono">
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-stone-200 flex items-center justify-end gap-3">
                <a href="{{ route('shipments.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-stone-600 hover:text-stone-900 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-terracotta-700 hover:bg-terracotta-800 shadow-md shadow-terracotta-700/20 transition-colors">
                    Issue Consignment &amp; Start Tracking
                </button>
            </div>
        </form>
    </div>

</div>

@push('scripts')
<script>
    let itemIndex = 1;

    // Sinkronisasi otomatis berat baris pertama dari Total Weight
    const totalWeightInput = document.getElementById('input_total_weight_kg');
    if (totalWeightInput) {
        totalWeightInput.addEventListener('input', function() {
            const firstRowWeight = document.querySelector('input[name="items[0][weight_kg]"]');
            if (firstRowWeight) {
                firstRowWeight.value = this.value;
            }
        });
    }

    function addItemRow() {
        const container = document.getElementById('items-container');
        const row = document.createElement('div');
        row.className = 'item-row grid grid-cols-1 sm:grid-cols-6 gap-2 bg-stone-50 p-3 rounded-xl border border-stone-200 text-xs items-center';
        row.innerHTML = `
            <div class="sm:col-span-2">
                <label class="text-[10px] uppercase font-bold text-stone-400 block mb-0.5">Description</label>
                <input type="text" name="items[${itemIndex}][description]" required placeholder="Item description"
                    class="w-full px-2.5 py-1.5 bg-white border border-stone-300 rounded-lg">
            </div>
            <div>
                <label class="text-[10px] uppercase font-bold text-stone-400 block mb-0.5">Package Type</label>
                <select name="items[${itemIndex}][package_type]" class="w-full px-2 py-1.5 bg-white border border-stone-300 rounded-lg">
                    <option value="BOX">BOX</option>
                    <option value="PALLET">PALLET</option>
                    <option value="CONTAINER">CONTAINER</option>
                    <option value="CRATE">CRATE</option>
                </select>
            </div>
            <div>
                <label class="text-[10px] uppercase font-bold text-stone-400 block mb-0.5">Qty</label>
                <input type="number" min="1" name="items[${itemIndex}][quantity]" value="1"
                    class="w-full px-2 py-1.5 bg-white border border-stone-300 rounded-lg font-mono">
            </div>
            <div>
                <label class="text-[10px] uppercase font-bold text-stone-400 block mb-0.5">Weight (kg)</label>
                <input type="number" step="0.1" name="items[${itemIndex}][weight_kg]" value="10.0"
                    class="w-full px-2 py-1.5 bg-white border border-stone-300 rounded-lg font-mono">
            </div>
            <div class="flex items-center gap-1.5">
                <div class="flex-grow">
                    <label class="text-[10px] uppercase font-bold text-stone-400 block mb-0.5">HS Code</label>
                    <input type="text" name="items[${itemIndex}][hs_code]" placeholder="HS Code"
                        class="w-full px-2 py-1.5 bg-white border border-stone-300 rounded-lg font-mono">
                </div>
                <button type="button" onclick="this.closest('.item-row').remove()" class="p-1.5 text-stone-400 hover:text-red-700 mt-3" title="Remove">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                </button>
            </div>
        `;
        container.appendChild(row);
        itemIndex++;
        lucide.createIcons();
    }
</script>
@endpush
@endsection
