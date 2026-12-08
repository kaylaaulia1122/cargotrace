@extends('layouts.app')

@section('title', 'Shipment #' . $shipment->tracking_number)

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <nav class="flex items-center text-xs font-semibold text-stone-500 space-x-2">
            <a href="{{ route('dashboard') }}" class="hover:text-stone-900">Dashboard</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
            <a href="{{ route('shipments.index') }}" class="hover:text-stone-900">Shipments</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
            <span class="font-mono text-terracotta-700 font-bold">{{ $shipment->tracking_number }}</span>
        </nav>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Digital Waybill / Bill of Lading (Printable) -->
            <a href="{{ route('shipments.waybill', $shipment->id) }}" target="_blank"
                class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold text-stone-800 bg-white hover:bg-stone-50 border border-stone-300 shadow-sm transition-colors">
                <i data-lucide="printer" class="w-4 h-4 mr-1.5 text-stone-600"></i>
                {{ $shipment->carrier->type === 'AIR' ? 'Air Waybill (AWB)' : ($shipment->carrier->type === 'SEA' ? 'Ocean B/L' : 'Surat Jalan Darat') }}
            </a>

            @if (Auth::user()->isAdmin() || Auth::user()->isStaff())
            @if (!$shipment->isDelivered())
            <!-- Simulated IoT GPS Radar Ping -->
            <form action="{{ route('shipments.simulatePing', $shipment->id) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition-colors shadow-sm" title="Simulate real-time GPS telemetry radar ping along designated corridor">
                    <i data-lucide="satellite" class="w-4 h-4 mr-1.5 text-emerald-600 animate-pulse"></i>
                    Simulate Radar Ping
                </button>
            </form>
            @endif

            <button type="button" onclick="document.getElementById('modal-tracking').classList.remove('hidden')"
                class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-terracotta-700 hover:bg-terracotta-800 shadow-sm transition-colors">
                <i data-lucide="map-pin" class="w-4 h-4 mr-1.5"></i>
                Add Checkpoint
            </button>
            <button type="button" onclick="document.getElementById('modal-exception').classList.remove('hidden')"
                class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 transition-colors">
                <i data-lucide="alert-triangle" class="w-4 h-4 mr-1.5"></i>
                Report Exception
            </button>
            <a href="{{ route('shipments.edit', $shipment->id) }}" class="p-2 text-stone-500 hover:text-stone-900 hover:bg-stone-100 rounded-xl border border-stone-200" title="Edit">
                <i data-lucide="edit-3" class="w-4 h-4"></i>
            </a>
            @endif
        </div>
    </div>

    <!-- Shipment Overview Header Card -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div>
                <div class="flex flex-wrap items-center gap-2.5 mb-2">
                    <span class="text-xl sm:text-2xl font-mono font-extrabold text-stone-900 tracking-tight">
                        {{ $shipment->tracking_number }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase border {{ $shipment->status_badge_class }}">
                        {{ $shipment->status }}
                    </span>
                    @if ($shipment->is_delayed)
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold uppercase border {{ $shipment->delay_badge_class }}">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        Delay: +{{ $shipment->delay_hours }}h ({{ $shipment->delay_severity }})
                    </span>
                    @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold text-emerald-800 bg-emerald-50 border border-emerald-200">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        On Schedule
                    </span>
                    @endif
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs text-stone-600 mt-4">
                    <div>
                        <span class="text-stone-400 block text-[11px] uppercase font-bold">Consignee Client</span>
                        <span class="font-bold text-stone-900">{{ $shipment->customer->name }}</span>
                        <span class="block text-[11px] text-stone-500">{{ $shipment->customer->company_name ?? 'Individual' }}</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block text-[11px] uppercase font-bold">Carrier &amp; Corridors</span>
                        <span class="font-bold text-stone-900 flex items-center gap-1">
                            <i data-lucide="{{ $shipment->carrier->type === 'AIR' ? 'plane' : ($shipment->carrier->type === 'SEA' ? 'ship' : 'truck') }}" class="w-3.5 h-3.5 text-stone-500"></i>
                            {{ $shipment->carrier->name }}
                        </span>
                        <span class="block text-[11px] text-stone-500">{{ $shipment->carrier->type }} Freight</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block text-[11px] uppercase font-bold">Cargo Manifest</span>
                        <span class="font-bold text-stone-900">{{ $shipment->cargo_type }}</span>
                        <span class="block text-[11px] text-stone-500">{{ number_format($shipment->total_weight_kg, 1) }} kg &bull; {{ $shipment->items->count() }} items</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block text-[11px] uppercase font-bold">Current Telemetry</span>
                        <span class="font-bold text-stone-900 truncate block">{{ $shipment->current_location_name ?? 'Origin Hub' }}</span>
                        <span class="block text-[11px] text-stone-500 font-mono">
                            {{ $shipment->current_latitude ? round($shipment->current_latitude, 4) . ', ' . round($shipment->current_longitude, 4) : 'Coordinated via GPS' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Route Summary Pill -->
            <div class="bg-stone-50 p-4 rounded-xl border border-stone-200 flex items-center gap-6 self-start lg:self-center">
                <div class="text-center">
                    <div class="text-lg font-black text-stone-900 font-mono">{{ $shipment->origin->code }}</div>
                    <div class="text-[10px] text-stone-500 max-w-[80px] truncate">{{ $shipment->origin->city }}</div>
                    <div class="text-[10px] text-stone-400 font-mono mt-1">{{ $shipment->expected_departure->format('d M H:i') }}</div>
                </div>
                <div class="flex flex-col items-center">
                    <i data-lucide="{{ $shipment->carrier->type === 'AIR' ? 'plane' : ($shipment->carrier->type === 'SEA' ? 'ship' : 'truck') }}" class="w-5 h-5 text-terracotta-700 animate-pulse"></i>
                    <div class="w-16 h-0.5 bg-stone-300 relative my-1">
                        <div class="absolute -top-1 right-0 w-2 h-2 rounded-full bg-terracotta-700"></div>
                    </div>
                    <span class="text-[9px] font-bold text-stone-400 uppercase tracking-wider">{{ $shipment->carrier->type }}</span>
                </div>
                <div class="text-center">
                    <div class="text-lg font-black text-stone-900 font-mono">{{ $shipment->destination->code }}</div>
                    <div class="text-[10px] text-stone-500 max-w-[80px] truncate">{{ $shipment->destination->city }}</div>
                    <div class="text-[10px] {{ $shipment->is_delayed ? 'text-amber-700 font-bold' : 'text-stone-400' }} font-mono mt-1">
                        {{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('d M H:i') : $shipment->expected_arrival->format('d M H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Visual Stepper: Lifecycle State Machine -->
        <div class="mt-8 pt-6 border-t border-stone-100">
            @php
                $stepList = [
                    'CREATED' => ['label' => 'Created', 'desc' => 'Order registered', 'icon' => 'file-text'],
                    'BOOKED' => ['label' => 'Booked', 'desc' => 'Carrier scheduled', 'icon' => 'calendar-check'],
                    'PICKED_UP' => ['label' => 'Picked Up', 'desc' => 'Cargo in custody', 'icon' => 'package-check'],
                    'IN_TRANSIT' => ['label' => 'In Transit', 'desc' => 'Underway corridor', 'icon' => 'navigation'],
                    'DELIVERED' => ['label' => 'Delivered', 'desc' => 'Sign-off complete', 'icon' => 'check-circle-2'],
                ];
                $statusesArr = array_keys($stepList);
                $currentIdx = array_search($shipment->status, $statusesArr);
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                @foreach ($stepList as $code => $step)
                @php
                    $thisIdx = array_search($code, $statusesArr);
                    $isPassed = $thisIdx < $currentIdx;
                    $isCurrent = $thisIdx === $currentIdx;
                @endphp
                <div class="relative flex items-center gap-3 p-3 rounded-xl border {{ $isCurrent ? 'bg-terracotta-50 border-terracotta-300 ring-2 ring-terracotta-500/20' : ($isPassed ? 'bg-emerald-50/60 border-emerald-200' : 'bg-stone-50/60 border-stone-200 opacity-60') }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 {{ $isCurrent ? 'bg-terracotta-700 text-white shadow-sm' : ($isPassed ? 'bg-emerald-600 text-white' : 'bg-stone-200 text-stone-500') }}">
                        <i data-lucide="{{ $isPassed ? 'check' : $step['icon'] }}" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-bold {{ $isCurrent ? 'text-terracotta-900' : ($isPassed ? 'text-emerald-900' : 'text-stone-700') }}">
                            {{ $step['label'] }}
                        </div>
                        <div class="text-[10px] text-stone-500 truncate">{{ $step['desc'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Active Exceptions Banner (if any) -->
    @if ($shipment->exceptions->whereIn('status', ['OPEN', 'INVESTIGATING'])->count() > 0)
    <div class="bg-red-50 border border-red-200 rounded-2xl p-5 shadow-sm space-y-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-red-900 font-bold text-sm">
                <i data-lucide="alert-octagon" class="w-5 h-5 text-red-600"></i>
                Active Operational Exception Flagged
            </div>
            <span class="text-xs text-red-700 font-semibold">Priority Action Required</span>
        </div>
        @foreach ($shipment->exceptions->whereIn('status', ['OPEN', 'INVESTIGATING']) as $ex)
        <div class="bg-white p-4 rounded-xl border border-red-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-bold text-red-700 uppercase tracking-wide">{{ $ex->exception_type }}</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border {{ $ex->severity_badge_class }}">{{ $ex->severity }}</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border {{ $ex->status_badge_class }}">{{ $ex->status }}</span>
                    <span class="text-stone-400 font-mono text-[10px]">Detected: {{ $ex->detected_at->format('d M H:i') }}</span>
                </div>
                <p class="text-stone-700 mt-1 font-medium">{{ $ex->description }}</p>
            </div>

            @if (Auth::user()->isAdmin() || Auth::user()->isStaff())
            <form action="{{ route('exceptions.update', $ex->id) }}" method="POST" class="flex items-center gap-2 flex-shrink-0">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="RESOLVED">
                <input type="text" name="resolution_notes" placeholder="Resolution note..." required
                    class="px-2.5 py-1 text-xs border border-stone-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-emerald-500">
                <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg transition-colors whitespace-nowrap">
                    Resolve
                </button>
            </form>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    <!-- Main Grid: Leaflet Map & Weather on Left (2 cols), Append-Only Timeline on Right (1 col) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left 2 Cols: Leaflet Interactive Map & Open-Meteo Weather -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Leaflet.js Map Card with Expand/Fullscreen Feature -->
            <div id="shipment-map-card" class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden p-5 transition-all duration-300">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                            <i data-lucide="map" class="w-4 h-4 text-terracotta-700"></i>
                            Multimodal Route &amp; Real-Time Telemetry Map
                        </h3>
                        <p class="text-xs text-stone-500">Live GPS checkpoints and planned transport trajectory</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="btn-toggle-expand-shipment-map" onclick="toggleExpandShipmentMap(this)"
                            class="px-3 py-1.5 rounded-lg font-bold bg-stone-100 hover:bg-stone-200 text-stone-800 border border-stone-200 text-xs transition-all flex items-center gap-1.5 shadow-sm"
                            title="Perluas / Perkecil Tampilan Peta Rute Kargo (Fullscreen View)">
                            <i class="bi bi-arrows-fullscreen text-xs text-terracotta-700"></i>
                            <span>Perluas Peta</span>
                        </button>
                    </div>
                </div>

                <!-- Leaflet Map Container -->
                <div id="shipment-map" class="w-full h-96 rounded-xl border border-stone-200 bg-stone-100 transition-all duration-300"></div>

                <!-- Map Legend -->
                <div class="mt-4 pt-3 border-t border-stone-100 flex flex-wrap items-center justify-between text-xs text-stone-600 gap-3">
                    <div class="flex flex-wrap items-center gap-4">
                        <span class="flex items-center gap-1.5 font-medium">
                            <span class="w-3 h-3 rounded-full bg-blue-600"></span> Origin Hub
                        </span>
                        <span class="flex items-center gap-1.5 font-medium">
                            <span class="w-3 h-3 rounded-full bg-amber-600"></span> Transit Checkpoints
                        </span>
                        <span class="flex items-center gap-1.5 font-medium">
                            <span class="w-3 h-3 rounded-full bg-emerald-600"></span> Destination Hub
                        </span>
                        <span class="flex items-center gap-1.5 font-mono text-[11px] text-terracotta-700">
                            Mode: <b>{{ $shipment->carrier->type }} Freight</b>
                        </span>
                    </div>
                    <div class="text-[11px] text-stone-400 font-mono">
                        Leaflet.js &bull; &copy; OpenStreetMap Contributors
                    </div>
                </div>
            </div>

            <!-- Open-Meteo Weather Integration Card -->
            <div class="bg-gradient-to-br from-white to-stone-50 rounded-2xl border border-stone-200 shadow-sm p-5">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-orange-100 text-orange-700 flex items-center justify-center">
                            <i data-lucide="cloud-sun" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-stone-900">Open-Meteo Weather Telemetry</h3>
                            <p class="text-[11px] text-stone-500">Current ambient atmospheric conditions at cargo coordinates</p>
                        </div>
                    </div>
                    <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded {{ $weather['available'] ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-stone-100 text-stone-500' }}">
                        {{ $weather['available'] ? 'Live External API' : 'Cached Fallback' }}
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                    <div class="p-3 bg-white rounded-xl border border-stone-200">
                        <span class="text-stone-400 block text-[10px] uppercase font-bold">Temperature</span>
                        <div class="text-xl font-black text-stone-900 mt-1 font-mono">
                            {{ $weather['temperature'] !== null ? $weather['temperature'] . '°C' : '--' }}
                        </div>
                        <span class="text-[10px] text-stone-500">Cargo Ambient Sensor</span>
                    </div>

                    <div class="p-3 bg-white rounded-xl border border-stone-200">
                        <span class="text-stone-400 block text-[10px] uppercase font-bold">Wind Velocity</span>
                        <div class="text-xl font-black text-stone-900 mt-1 font-mono">
                            {{ $weather['windspeed'] !== null ? $weather['windspeed'] . ' km/h' : '--' }}
                        </div>
                        <span class="text-[10px] text-stone-500">Surface Airflow</span>
                    </div>

                    <div class="p-3 bg-white rounded-xl border border-stone-200">
                        <span class="text-stone-400 block text-[10px] uppercase font-bold">Atmospheric Condition</span>
                        <div class="text-sm font-bold text-terracotta-700 mt-1.5 flex items-center gap-1.5 truncate">
                            <i data-lucide="{{ $weather['icon'] ?? 'sun' }}" class="w-4 h-4 flex-shrink-0"></i>
                            <span class="truncate">{{ $weather['condition'] }}</span>
                        </div>
                        <span class="text-[10px] text-stone-500">WMO Code: {{ $weather['code'] ?? '0' }}</span>
                    </div>

                    <div class="p-3 bg-white rounded-xl border border-stone-200">
                        <span class="text-stone-400 block text-[10px] uppercase font-bold">Daylight Phase</span>
                        <div class="text-sm font-bold text-stone-800 mt-1.5 flex items-center gap-1.5">
                            <i data-lucide="{{ ($weather['is_day'] ?? 1) ? 'sun' : 'moon' }}" class="w-4 h-4 text-amber-500"></i>
                            {{ ($weather['is_day'] ?? 1) ? 'Daytime Ops' : 'Night Navigation' }}
                        </div>
                        <span class="text-[10px] text-stone-500">Solar Elevation</span>
                    </div>
                </div>

                @if(!empty($weather['hourly']))
                <div class="mt-4 pt-3 border-t border-stone-200">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] uppercase font-bold text-stone-500 tracking-wider">Hourly Temperature Forecast (Open-Meteo &bull; hourly=temperature_2m)</span>
                        <span class="text-[10px] text-stone-400 font-mono">Next 6 Hours</span>
                    </div>
                    <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                        @foreach($weather['hourly'] as $hourlyItem)
                        <div class="bg-stone-50 rounded-xl p-2.5 text-center border border-stone-200/70">
                            <span class="text-[10px] text-stone-500 font-medium block">{{ $hourlyItem['time'] }}</span>
                            <span class="text-sm font-bold font-mono text-terracotta-700 block mt-0.5">{{ $hourlyItem['temp'] }}°C</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="mt-3 text-[10px] text-stone-400 italic">
                    * Meteorological data queried automatically via Laravel HTTP Client with timeout failover from Open-Meteo API.
                </div>
            </div>

            <!-- Cargo Manifest Items Table (Multi-Currency Enabled) -->
            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-stone-900 flex items-center gap-2">
                        <i data-lucide="package" class="w-4 h-4 text-stone-600"></i>
                        Cargo Items &amp; Customs Manifest
                    </h3>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-stone-100 text-stone-700 font-mono text-[11px] font-bold">
                        <span>Valuation: <b>{{ $currencyService->getActiveCurrency() }}</b></span>
                        <span class="text-stone-400">&bull;</span>
                        <span class="text-stone-500 text-[10px]">1 USD = {{ number_format($currencyService->convert(1, 'USD', $currencyService->getActiveCurrency()), 2) }} {{ $currencyService->getActiveCurrency() }}</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-stone-50 border-b border-stone-200 text-stone-600 font-bold uppercase tracking-wider text-[10px]">
                                <th class="py-2.5 px-3">Item Description</th>
                                <th class="py-2.5 px-3">Package</th>
                                <th class="py-2.5 px-3 text-center">Qty</th>
                                <th class="py-2.5 px-3 text-right">Weight (kg)</th>
                                <th class="py-2.5 px-3">HS Code</th>
                                <th class="py-2.5 px-3 text-right">Base USD ($)</th>
                                <th class="py-2.5 px-3 text-right font-extrabold text-stone-900">Value ({{ $currencyService->getActiveCurrency() }})</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 font-medium">
                            @php
                                $totalValuationUsd = 0;
                            @endphp
                            @forelse ($shipment->items as $item)
                            @php
                                $totalValuationUsd += (float) ($item->value_amount ?? 0);
                            @endphp
                            <tr>
                                <td class="py-2.5 px-3 text-stone-900 font-semibold">{{ $item->description }}</td>
                                <td class="py-2.5 px-3 text-stone-600 font-mono">{{ $item->package_type }}</td>
                                <td class="py-2.5 px-3 text-stone-800 font-mono text-center">{{ $item->quantity }}</td>
                                <td class="py-2.5 px-3 text-right text-stone-800 font-mono">{{ number_format($item->weight_kg, 2) }}</td>
                                <td class="py-2.5 px-3 text-stone-500 font-mono">{{ $item->hs_code ?? '--' }}</td>
                                <td class="py-2.5 px-3 text-right text-stone-500 font-mono">
                                    {{ $item->value_amount ? '$' . number_format($item->value_amount, 2) : '--' }}
                                </td>
                                <td class="py-2.5 px-3 text-right text-terracotta-800 font-bold font-mono">
                                    {{ $item->value_amount ? $currencyService->format((float)$item->value_amount) : '--' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center text-stone-400">No individual item details specified.</td>
                            </tr>
                            @endforelse
                        </tbody>
                        @if ($totalValuationUsd > 0)
                        <tfoot>
                            <tr class="bg-stone-50/80 border-t-2 border-stone-200 font-mono text-xs font-bold text-stone-900">
                                <td colspan="5" class="py-2.5 px-3 uppercase text-stone-500 text-[10px]">Total Declared Valuation:</td>
                                <td class="py-2.5 px-3 text-right text-stone-500">${{ number_format($totalValuationUsd, 2) }}</td>
                                <td class="py-2.5 px-3 text-right text-terracotta-700 font-extrabold text-sm">
                                    {{ $currencyService->format($totalValuationUsd) }}
                                </td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>

        </div>

        <!-- Right 1 Col: Append-Only Chronological Tracking Timeline -->
        <div class="space-y-6">

            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                            <i data-lucide="history" class="w-4 h-4 text-terracotta-700"></i>
                            Tracking Timeline
                        </h3>
                        <p class="text-xs text-stone-500">Immutable, append-only chronological event audit</p>
                    </div>
                    <span class="text-[10px] font-mono font-bold bg-stone-100 text-stone-600 px-2 py-0.5 rounded">
                        {{ $shipment->trackingEvents->count() }} Events
                    </span>
                </div>

                <!-- Vertical Stepper Timeline -->
                <div class="relative pl-6 space-y-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-stone-200">
                    @forelse ($shipment->trackingEvents->sortByDesc('recorded_at') as $event)
                    <div class="relative group">
                        <!-- Node Circle Indicator -->
                        <div class="absolute -left-6 top-1 w-5 h-5 rounded-full border-2 border-white flex items-center justify-center shadow-sm {{ $loop->first ? 'bg-terracotta-700 text-white ring-2 ring-terracotta-300' : 'bg-stone-400 text-white' }}">
                            <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                        </div>

                        <div class="bg-warm-50/80 hover:bg-warm-50 p-3.5 rounded-xl border border-stone-200 transition-colors">
                            <div class="flex items-start justify-between gap-2">
                                <span class="font-bold text-xs text-stone-900 leading-tight">
                                    {{ $event->event_type }}
                                </span>
                                <span class="text-[10px] font-mono text-stone-400 whitespace-nowrap">
                                    {{ $event->recorded_at->format('d M H:i') }}
                                </span>
                            </div>

                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-[10px] font-bold uppercase tracking-wider px-1.5 py-0.5 rounded bg-stone-200 text-stone-700">
                                    {{ $event->status }}
                                </span>
                                @if ($event->location_name)
                                <span class="text-[11px] text-terracotta-700 font-semibold truncate">
                                    <i data-lucide="map-pin" class="w-3 h-3 inline"></i>
                                    {{ $event->location_name }}
                                </span>
                                @endif
                            </div>

                            <p class="text-xs text-stone-600 mt-2 leading-relaxed">
                                {{ $event->description }}
                            </p>

                            @if ($event->latitude && $event->longitude)
                            <div class="mt-2 text-[10px] font-mono text-stone-400">
                                GPS: {{ round($event->latitude, 4) }}, {{ round($event->longitude, 4) }}
                            </div>
                            @endif

                            @if ($event->creator)
                            <div class="mt-1 text-[9px] text-stone-400">
                                Recorded by: {{ $event->creator->name }}
                            </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-xs text-stone-400 text-center py-6">
                        No tracking events recorded yet.
                    </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</div>

<!-- Modal: Add Tracking Checkpoint (Staff/Admin) -->
@if (Auth::user()->isAdmin() || Auth::user()->isStaff())
<div id="modal-tracking" class="fixed inset-0 z-50 bg-stone-900/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-stone-200 relative">
        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
            <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                <i data-lucide="map-pin" class="w-5 h-5 text-terracotta-700"></i>
                Add Tracking Checkpoint
            </h3>
            <button type="button" onclick="document.getElementById('modal-tracking').classList.add('hidden')" class="text-stone-400 hover:text-stone-700">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('shipments.tracking.store', $shipment->id) }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Event Type</label>
                <input type="text" name="event_type" required placeholder="e.g. CUSTOMS_INSPECTION, ARRIVED_HUB, DEPARTED"
                    class="w-full px-3.5 py-2 text-xs bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Advance Status</label>
                    <select name="status" class="w-full px-3 py-2 text-xs bg-stone-50 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500/20">
                        @foreach (['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'] as $st)
                        <option value="{{ $st }}" {{ $shipment->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Preset Location</label>
                    <select name="location_id" onchange="autoFillCoords(this)" class="w-full px-3 py-2 text-xs bg-stone-50 border border-stone-300 rounded-xl focus:outline-none">
                        <option value="">-- Manual Coordinates --</option>
                        @foreach ($locations as $loc)
                        <option value="{{ $loc->id }}" data-lat="{{ $loc->latitude }}" data-lng="{{ $loc->longitude }}" data-name="{{ $loc->name }}">
                            [{{ $loc->type }}] {{ $loc->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Latitude</label>
                    <input type="number" step="any" name="latitude" id="input-lat" value="{{ $shipment->current_latitude }}" placeholder="-6.1275"
                        class="w-full px-3.5 py-2 text-xs bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Longitude</label>
                    <input type="number" step="any" name="longitude" id="input-lng" value="{{ $shipment->current_longitude }}" placeholder="106.6537"
                        class="w-full px-3.5 py-2 text-xs bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Location Name</label>
                <input type="text" name="location_name" id="input-locname" value="{{ $shipment->current_location_name }}" placeholder="e.g. Sunda Strait Sea Corridor"
                    class="w-full px-3.5 py-2 text-xs bg-stone-50 border border-stone-300 rounded-xl">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Description / Telemetry Remarks</label>
                <textarea name="description" rows="3" required placeholder="Detailed status checkpoint report..."
                    class="w-full px-3.5 py-2 text-xs bg-stone-50 border border-stone-300 rounded-xl"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-stone-100">
                <button type="button" onclick="document.getElementById('modal-tracking').classList.add('hidden')" class="px-4 py-2 text-xs font-bold text-stone-600 hover:text-stone-900">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-terracotta-700 hover:bg-terracotta-800 rounded-xl shadow-md transition-colors">
                    Append Checkpoint
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Report Exception (Staff/Admin) -->
<div id="modal-exception" class="fixed inset-0 z-50 bg-stone-900/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-stone-200 relative">
        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
            <h3 class="text-base font-bold text-red-700 flex items-center gap-2">
                <i data-lucide="alert-octagon" class="w-5 h-5"></i>
                Report Shipment Exception
            </h3>
            <button type="button" onclick="document.getElementById('modal-exception').classList.add('hidden')" class="text-stone-400 hover:text-stone-700">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('shipments.exceptions.store', $shipment->id) }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Exception Type</label>
                <select name="exception_type" required class="w-full px-3.5 py-2 text-xs bg-stone-50 border border-stone-300 rounded-xl">
                    <option value="CUSTOMS_HOLD">CUSTOMS_HOLD (Inspection / Regulatory Hold)</option>
                    <option value="WEATHER_DELAY">WEATHER_DELAY (Typhoon, Fog, High Seas)</option>
                    <option value="PORT_CONGESTION">PORT_CONGESTION (Berth Queuing / Terminal Bottleneck)</option>
                    <option value="DAMAGED">DAMAGED (Cargo Condition Anomaly)</option>
                    <option value="MISROUTED">MISROUTED (Cargo off designated corridor)</option>
                    <option value="DOCUMENTATION_ISSUE">DOCUMENTATION_ISSUE (Paperwork Discrepancy)</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Severity</label>
                    <select name="severity" required class="w-full px-3 py-2 text-xs bg-stone-50 border border-stone-300 rounded-xl">
                        <option value="LOW">LOW (0 - 6h expected delay)</option>
                        <option value="MEDIUM" selected>MEDIUM (6 - 24h expected delay)</option>
                        <option value="HIGH">HIGH (&gt; 24h expected delay)</option>
                        <option value="CRITICAL">CRITICAL (Direct Risk / Severe Disruption)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Impact Hours (Delay)</label>
                    <input type="number" step="0.5" min="0" name="impact_delay_hours" placeholder="e.g. 12" value="12"
                        class="w-full px-3.5 py-2 text-xs bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Detailed Description</label>
                <textarea name="description" rows="3" required placeholder="Describe the incident, operational cause, and contact authority..."
                    class="w-full px-3.5 py-2 text-xs bg-stone-50 border border-stone-300 rounded-xl"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-stone-100">
                <button type="button" onclick="document.getElementById('modal-exception').classList.add('hidden')" class="px-4 py-2 text-xs font-bold text-stone-600 hover:text-stone-900">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-red-700 hover:bg-red-800 rounded-xl shadow-md transition-colors">
                    Report Exception &amp; Notify
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@push('scripts')
<script>
    function autoFillCoords(selectEl) {
        const option = selectEl.options[selectEl.selectedIndex];
        if (option && option.dataset.lat) {
            document.getElementById('input-lat').value = option.dataset.lat;
            document.getElementById('input-lng').value = option.dataset.lng;
            document.getElementById('input-locname').value = option.dataset.name;
        }
    }

    // Leaflet.js Map Initialization (OpenStreetMap without watermark)
    document.addEventListener('DOMContentLoaded', function () {
        const mapContainer = document.getElementById('shipment-map');
        if (!mapContainer) return;

        const routePoints = {!! json_encode($routePoints) !!};
        const carrierMode = "{{ $shipment->carrier->type }}";
        const isDelayed = {{ $shipment->is_delayed ? 'true' : 'false' }};

        // Fallback default coordinates (Jakarta)
        let centerLat = -6.1275;
        let centerLng = 106.6537;

        if (routePoints.length > 0) {
            centerLat = routePoints[0].lat;
            centerLng = routePoints[0].lng;
        }

        // Initialize Map with OpenStreetMap attribution
        const map = L.map('shipment-map', {
            zoomControl: true,
            scrollWheelZoom: false,
            attributionControl: true
        }).setView([centerLat, centerLng], 6);

        window.shipmentLeafletMap = map;

        // OpenStreetMap tile layer with required attribution
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors',
        }).addTo(map);

        // Custom Modal Hub & Checkpoint Marker Icons
        const createModalMarkerIcon = (pt, index) => {
            let symbol = (index + 1).toString();
            let bgGradient = 'linear-gradient(135deg, #EA580C, #C2410C)';

            if (pt.type === 'origin') {
                if (pt.node_type === 'AIR') {
                    symbol = '<i class="bi bi-airplane-engines-fill text-xs"></i>';
                    bgGradient = 'linear-gradient(135deg, #0284C7, #0369A1)';
                } else if (pt.node_type === 'SEA') {
                    symbol = '<i class="bi bi-water text-xs"></i>';
                    bgGradient = 'linear-gradient(135deg, #1E40AF, #1E3A8A)';
                } else {
                    symbol = '<i class="bi bi-truck-front-fill text-xs"></i>';
                    bgGradient = 'linear-gradient(135deg, #C2410C, #9A3412)';
                }
            } else if (pt.type === 'destination') {
                if (pt.node_type === 'AIR') {
                    symbol = '<i class="bi bi-airplane-engines-fill text-xs"></i>';
                    bgGradient = 'linear-gradient(135deg, #059669, #047857)';
                } else if (pt.node_type === 'SEA') {
                    symbol = '<i class="bi bi-water text-xs"></i>';
                    bgGradient = 'linear-gradient(135deg, #059669, #047857)';
                } else {
                    symbol = '<i class="bi bi-truck-front-fill text-xs"></i>';
                    bgGradient = 'linear-gradient(135deg, #059669, #047857)';
                }
            } else {
                // Intermediate checkpoint
                symbol = index.toString();
                bgGradient = 'linear-gradient(135deg, #F59E0B, #D97706)';
            }

            return L.divIcon({
                className: 'custom-hub-marker',
                html: `
                    <div style="background: ${bgGradient}; width: 28px; height: 28px; border-radius: 50%; border: 2.5px solid #ffffff; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.25); display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; font-weight: bold;">
                        ${symbol}
                    </div>
                `,
                iconSize: [28, 28],
                iconAnchor: [14, 14],
                popupAnchor: [0, -16],
            });
        };

        const latLngs = [];

        routePoints.forEach((pt, index) => {
            const pointLatLng = [pt.lat, pt.lng];
            latLngs.push(pointLatLng);

            const marker = L.marker(pointLatLng, {
                icon: createModalMarkerIcon(pt, index)
            }).addTo(map);

            let nodeLabel = pt.type === 'origin' ? 'Origin Hub' : (pt.type === 'destination' ? 'Destination Hub' : 'Waypoint Checkpoint');
            if (pt.node_type === 'AIR') nodeLabel += ' (Bandara)';
            else if (pt.node_type === 'SEA') nodeLabel += ' (Pelabuhan)';
            else if (pt.node_type === 'LAND') nodeLabel += ' (Cargo Darat)';

            const popupContent = `
                <div style="font-family: 'Plus Jakarta Sans', sans-serif; min-width: 170px;">
                    <div style="font-size: 9px; font-weight: 800; color: #C2410C; text-transform: uppercase;">${nodeLabel}</div>
                    <div style="font-weight: 800; font-size: 13px; color: #1C1917; margin: 2px 0;">${pt.title}</div>
                    <div style="font-size: 10px; color: #78716C; margin-bottom: 4px;">Status: <b>${pt.status || 'RECORDED'}</b></div>
                    ${pt.description ? `<div style="font-size: 11px; color: #44403C; line-height: 1.3;">${pt.description}</div>` : ''}
                    <div style="font-size: 9px; font-family: monospace; color: #A8A29E; margin-top: 4px;">${pt.time ? new Date(pt.time).toLocaleString() : ''}</div>
                </div>
            `;
            marker.bindPopup(popupContent);
        });

        // Mode-specific corridor polyline styling
        let polyColor = '#C2410C'; // Default Darat (Burnt Terracotta)
        let dashPattern = null;

        if (carrierMode === 'AIR') {
            polyColor = '#0284C7'; // Cyan / Sky Blue
            dashPattern = '8, 8';
        } else if (carrierMode === 'SEA') {
            polyColor = '#1E40AF'; // Deep Navy Maritime
            dashPattern = '12, 6';
        }

        if (isDelayed) {
            polyColor = '#DC2626'; // Alert Red
        }

        // Draw Polyline Route if we have at least 2 points
        if (latLngs.length > 1) {
            const polyline = L.polyline(latLngs, {
                color: polyColor,
                weight: 4,
                opacity: 0.85,
                dashArray: dashPattern,
                lineJoin: 'round'
            }).addTo(map);

            map.fitBounds(polyline.getBounds(), { padding: [50, 50] });
        } else if (latLngs.length === 1) {
            map.setView(latLngs[0], 8);
        }
    });

    // Expand / Fullscreen Map Feature for Shipment Route
    function toggleExpandShipmentMap(btnElement) {
        const card = document.getElementById('shipment-map-card');
        const mapDiv = document.getElementById('shipment-map');
        if (!card || !mapDiv || !window.shipmentLeafletMap) return;

        const isExpanded = card.classList.contains('map-expanded-mode');

        if (isExpanded) {
            // Restore to normal container view
            card.classList.remove('map-expanded-mode', 'fixed', 'inset-0', 'z-[100]', 'bg-white', 'p-6', 'flex', 'flex-col', 'w-screen', 'h-screen');
            card.classList.add('rounded-2xl', 'p-5');
            mapDiv.classList.remove('h-[calc(100vh-160px)]', 'flex-grow');
            mapDiv.classList.add('h-96');
            document.body.classList.remove('overflow-hidden');

            if (btnElement) {
                btnElement.innerHTML = `<i class="bi bi-arrows-fullscreen text-xs text-terracotta-700"></i><span>Perluas Peta</span>`;
                btnElement.classList.remove('bg-stone-900', 'text-white');
                btnElement.classList.add('bg-stone-100', 'text-stone-800');
            }
        } else {
            // Expand to full-bleed view
            card.classList.add('map-expanded-mode', 'fixed', 'inset-0', 'z-[100]', 'bg-white', 'p-6', 'flex', 'flex-col', 'w-screen', 'h-screen');
            card.classList.remove('rounded-2xl');
            mapDiv.classList.remove('h-96');
            mapDiv.classList.add('h-[calc(100vh-160px)]', 'flex-grow');
            document.body.classList.add('overflow-hidden');

            if (btnElement) {
                btnElement.innerHTML = `<i class="bi bi-fullscreen-exit text-xs text-white"></i><span>Kecilkan Peta (Esc)</span>`;
                btnElement.classList.remove('bg-stone-100', 'text-stone-800');
                btnElement.classList.add('bg-stone-900', 'text-white');
            }
        }

        // Recalculate tiles and bounds in Leaflet immediately
        setTimeout(() => {
            window.shipmentLeafletMap.invalidateSize();
        }, 120);
    }

    // Escape Key Support to collapse expanded map
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const expandedCard = document.querySelector('.map-expanded-mode');
            if (expandedCard) {
                const btn = expandedCard.querySelector('[id^="btn-toggle-expand"]');
                if (btn) btn.click();
            }
        }
    });
</script>
@endpush
@endsection
