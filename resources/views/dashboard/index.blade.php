@extends('layouts.app')

@section('title', 'Operations Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Top Hero / Welcome Banner -->
    <div class="bg-gradient-to-r from-stone-900 via-stone-800 to-terracotta-900 rounded-2xl p-6 sm:p-8 text-white shadow-md relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 opacity-10 pointer-events-none">
            <i data-lucide="container" class="w-72 h-72"></i>
        </div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur border border-white/20 text-xs font-semibold text-terracotta-300 mb-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Live Multimodal Telemetry Active
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Welcome back, {{ Auth::user()->name }}
                </h1>
                <p class="mt-1 text-sm text-stone-300 max-w-xl">
                    @if (Auth::user()->isCustomer())
                    Monitor your company's consignments, view real-time transit telemetry, Open-Meteo microclimate conditions, and ETA forecasts.
                    @else
                    Global operations overview across multimodal air, maritime, and overland corridors. Deterministic delay detection and exception management active.
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                @if (Auth::user()->isAdmin() || Auth::user()->isStaff())
                <a href="{{ route('shipments.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-bold text-stone-900 bg-white hover:bg-stone-100 shadow-md transition-colors">
                    <i data-lucide="plus-circle" class="w-4 h-4 mr-2 text-terracotta-700"></i>
                    New Shipment
                </a>
                @endif
                <a href="{{ route('shipments.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-terracotta-700/80 hover:bg-terracotta-700 border border-white/20 shadow-sm transition-colors">
                    <i data-lucide="list" class="w-4 h-4 mr-2"></i>
                    All Shipments
                </a>
            </div>
        </div>
    </div>

    <!-- Core Metric Counters (Data-driven from DB) -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <!-- Total -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <div class="flex items-center justify-between text-stone-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Total</span>
                <div class="w-7 h-7 rounded-lg bg-stone-100 flex items-center justify-center text-stone-600">
                    <i data-lucide="boxes" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-stone-900">{{ number_format($totalShipments) }}</div>
            <div class="text-[11px] text-stone-500 mt-1">Registered consignments</div>
        </div>

        <!-- In-Transit -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <div class="flex items-center justify-between text-orange-600 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">In Transit</span>
                <div class="w-7 h-7 rounded-lg bg-orange-50 flex items-center justify-center text-orange-700">
                    <i data-lucide="truck" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-orange-700">{{ number_format($inTransitCount) }}</div>
            <div class="text-[11px] text-stone-500 mt-1">Actively moving</div>
        </div>

        <!-- Delivered -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <div class="flex items-center justify-between text-emerald-600 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Delivered</span>
                <div class="w-7 h-7 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-700">
                    <i data-lucide="check-check" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-emerald-700">{{ number_format($deliveredCount) }}</div>
            <div class="text-[11px] text-stone-500 mt-1">Terminal reached</div>
        </div>

        <!-- Delayed -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <div class="flex items-center justify-between text-amber-600 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Delayed</span>
                <div class="w-7 h-7 rounded-lg bg-amber-50 flex items-center justify-center text-amber-700">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-amber-700">{{ number_format($delayedCount) }}</div>
            <div class="text-[11px] text-stone-500 mt-1">ETA exceeded target</div>
        </div>

        <!-- Open Exceptions -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <div class="flex items-center justify-between text-red-600 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Exceptions</span>
                <div class="w-7 h-7 rounded-lg bg-red-50 flex items-center justify-center text-red-700">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-red-700">{{ number_format($openExceptionsCount) }}</div>
            <div class="text-[11px] text-stone-500 mt-1">Requires investigation</div>
        </div>

        <!-- On-Time Rate KPI -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <div class="flex items-center justify-between text-purple-600 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">On-Time</span>
                <div class="w-7 h-7 rounded-lg bg-purple-50 flex items-center justify-center text-purple-700">
                    <i data-lucide="percent" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-purple-700">{{ $onTimeRate }}%</div>
            <div class="text-[11px] text-stone-500 mt-1">Operational target: &gt;90%</div>
        </div>
    </div>

    <!-- Interactive Multimodal Network Map Card (Bandara, Pelabuhan, Cargo Darat) -->
    <div id="dash-map-card" class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6 space-y-4 transition-all duration-300">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-500 animate-ping"></span>
                    <h2 class="text-base font-extrabold text-stone-900">
                        Peta Operasional Jalur Multimodal: Udara, Laut, dan Darat
                    </h2>
                </div>
                <p class="text-xs text-stone-500 mt-0.5">
                    Positioning langsung pada setiap <b>Bandara (Airports)</b>, <b>Pelabuhan (Seaports)</b>, dan <b>Cargo Darat (Inland Dry Ports)</b> beserta koridor rute aktif
                </p>
            </div>

            <!-- Corridor Filter Controls & Expand Toggle -->
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <button type="button" onclick="filterDashboardCorridor('ALL')" id="dash-btn-all"
                    class="px-3 py-1.5 rounded-lg font-bold bg-stone-900 text-white transition-colors">
                    Semua Jalur
                </button>
                <button type="button" onclick="filterDashboardCorridor('AIR')" id="dash-btn-air"
                    class="px-3 py-1.5 rounded-lg font-bold bg-sky-100 text-sky-800 hover:bg-sky-200 transition-colors flex items-center gap-1.5">
                    <i class="bi bi-airplane-engines-fill text-xs"></i>
                    <span>Jalur Udara (Bandara)</span>
                </button>
                <button type="button" onclick="filterDashboardCorridor('SEA')" id="dash-btn-sea"
                    class="px-3 py-1.5 rounded-lg font-bold bg-blue-100 text-blue-800 hover:bg-blue-200 transition-colors flex items-center gap-1.5">
                    <i class="bi bi-water text-xs"></i>
                    <span>Jalur Laut (Pelabuhan)</span>
                </button>
                <button type="button" onclick="filterDashboardCorridor('LAND')" id="dash-btn-land"
                    class="px-3 py-1.5 rounded-lg font-bold bg-amber-100 text-amber-800 hover:bg-amber-200 transition-colors flex items-center gap-1.5">
                    <i class="bi bi-truck-front-fill text-xs"></i>
                    <span>Jalur Darat (Cargo Darat)</span>
                </button>

                <!-- Expand / Fullscreen Map Button -->
                <button type="button" id="btn-toggle-expand-dash-map" onclick="toggleExpandMap('dash-map-card', 'multimodal-network-map', dashMap, this)"
                    class="px-3 py-1.5 rounded-lg font-bold bg-stone-100 hover:bg-stone-200 text-stone-800 border border-stone-200 transition-all flex items-center gap-1.5 shadow-sm"
                    title="Perluas / Perkecil Tampilan Peta (Fullscreen / Theater View)">
                    <i class="bi bi-arrows-fullscreen text-xs text-terracotta-700"></i>
                    <span>Perluas Peta</span>
                </button>
            </div>
        </div>

        <!-- OpenStreetMap Container (Leaflet without Watermark) -->
        <div id="multimodal-network-map" class="w-full h-96 rounded-xl border border-stone-200 bg-stone-100 transition-all duration-300"></div>

        <!-- Map Legend & Attribution Note -->
        <div class="flex flex-wrap items-center justify-between text-xs text-stone-600 pt-2 border-t border-stone-100 gap-3">
            <div class="flex flex-wrap items-center gap-4">
                <span class="flex items-center gap-1.5 font-medium">
                    <span class="w-3 h-3 rounded-full bg-sky-600"></span> Bandara Udara (Flight Corridor)
                </span>
                <span class="flex items-center gap-1.5 font-medium">
                    <span class="w-3 h-3 rounded-full bg-blue-800"></span> Pelabuhan Laut (Maritime Lane)
                </span>
                <span class="flex items-center gap-1.5 font-medium">
                    <span class="w-3 h-3 rounded-full bg-terracotta-700"></span> Cargo Darat (Overland Highway)
                </span>
                <span class="flex items-center gap-1.5 font-medium">
                    <span class="w-3 h-3 rounded-full bg-red-600 animate-pulse"></span> Delay / Exception Flagged
                </span>
            </div>
            <div class="text-[11px] text-stone-400 font-mono">
                OpenStreetMap (OSM) &bull; Zero Watermark &bull; Real Telemetry Coordinates
            </div>
        </div>
    </div>

    <!-- Charts Row (Chart.js) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Status Distribution Chart -->
        <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-stone-900">Shipments by Lifecycle Status</h3>
                    <p class="text-xs text-stone-500">Pipeline progression state</p>
                </div>
                <i data-lucide="pie-chart" class="w-4 h-4 text-stone-400"></i>
            </div>
            <div class="h-60 flex items-center justify-center relative">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Carrier Volume Chart -->
        <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-stone-900">Freight Volume by Carrier</h3>
                    <p class="text-xs text-stone-500">Multimodal operator breakdown</p>
                </div>
                <i data-lucide="bar-chart-3" class="w-4 h-4 text-stone-400"></i>
            </div>
            <div class="h-60 flex items-center justify-center relative">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>

        <!-- Exceptions Breakdown Chart -->
        <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-stone-900">Exception Incidents</h3>
                    <p class="text-xs text-stone-500">Root-cause classification</p>
                </div>
                <i data-lucide="shield-alert" class="w-4 h-4 text-stone-400"></i>
            </div>
            <div class="h-60 flex items-center justify-center relative">
                @if (empty($exceptionsByType))
                <div class="text-center text-xs text-stone-400 py-12">
                    <i data-lucide="check-circle" class="w-8 h-8 text-emerald-400 mx-auto mb-2"></i>
                    No active exception incidents recorded
                </div>
                @else
                <canvas id="exceptionChart"></canvas>
                @endif
            </div>
        </div>
    </div>

    <!-- Tables & Feed Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Shipments Table (2 Cols) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-stone-200 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-stone-900">Active Shipments Pipeline</h3>
                    <p class="text-xs text-stone-500">Latest updated consignments requiring visibility</p>
                </div>
                <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-terracotta-700 hover:text-terracotta-800 flex items-center gap-1">
                    View All
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-stone-50 border-b border-stone-200 text-stone-600 font-bold uppercase tracking-wider">
                            <th class="py-3 px-4">Tracking #</th>
                            <th class="py-3 px-4">Route &amp; Mode</th>
                            <th class="py-3 px-4">Carrier</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Delay Risk</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 font-medium">
                        @forelse ($recentShipments as $s)
                        <tr class="hover:bg-warm-50/70 transition-colors">
                            <td class="py-3 px-4">
                                <a href="{{ route('shipments.show', $s->id) }}" class="font-mono font-bold text-terracotta-700 hover:underline">
                                    {{ $s->tracking_number }}
                                </a>
                                @if ($s->reference_number)
                                <div class="text-[10px] text-stone-400 font-mono">{{ $s->reference_number }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-stone-900 flex items-center gap-1">
                                    <span>{{ $s->origin->code }}</span>
                                    <i data-lucide="arrow-right" class="w-3 h-3 text-stone-400"></i>
                                    <span>{{ $s->destination->code }}</span>
                                </div>
                                <div class="text-[10px] text-stone-500 truncate max-w-[150px]">{{ $s->cargo_type }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-stone-100 text-stone-700">
                                    <i data-lucide="{{ $s->carrier->type === 'AIR' ? 'plane' : ($s->carrier->type === 'SEA' ? 'ship' : 'truck') }}" class="w-3 h-3"></i>
                                    {{ $s->carrier->name }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $s->status_badge_class }}">
                                    {{ $s->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                @if ($s->is_delayed)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $s->delay_badge_class }}">
                                    <i data-lucide="alert-circle" class="w-3 h-3"></i>
                                    +{{ $s->delay_hours }}h ({{ $s->delay_severity }})
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1 text-[11px] text-emerald-700 font-semibold">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                    On Schedule
                                </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('shipments.show', $s->id) }}" class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-stone-100 text-stone-700 hover:bg-stone-200 transition-colors">
                                    Track
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-stone-400">
                                No shipments found in system.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Real-Time Telemetry Feed (1 Col) -->
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-stone-900">Telemetry Feed</h3>
                    <p class="text-xs text-stone-500">Live checkpoint log stream</p>
                </div>
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></div>
            </div>

            <div class="space-y-4">
                @forelse ($recentEvents as $event)
                <div class="flex items-start gap-3 text-xs">
                    <div class="w-6 h-6 rounded-full bg-terracotta-50 text-terracotta-700 border border-terracotta-200 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i data-lucide="map-pin" class="w-3 h-3"></i>
                    </div>
                    <div class="flex-grow min-w-0">
                        <div class="flex items-center justify-between">
                            <a href="{{ route('shipments.show', $event->shipment_id) }}" class="font-mono font-bold text-stone-900 hover:text-terracotta-700 truncate">
                                {{ $event->shipment->tracking_number }}
                            </a>
                            <span class="text-[10px] text-stone-400 whitespace-nowrap">{{ $event->recorded_at->diffForHumans() }}</span>
                        </div>
                        <div class="font-semibold text-terracotta-800 text-[11px] mt-0.5">
                            {{ $event->event_type }}
                            @if ($event->location)
                            &bull; {{ $event->location->code }}
                            @endif
                        </div>
                        <p class="text-stone-500 text-[11px] mt-0.5 line-clamp-2">{{ $event->description }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center text-xs text-stone-400 py-8">
                    No tracking events recorded yet.
                </div>
                @endforelse
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    // -------------------------------------------------------------
    // Multimodal Network Map Setup (Leaflet + OpenStreetMap without watermark)
    // -------------------------------------------------------------
    let dashMap = null;
    let dashHubMarkers = [];
    let dashRouteLayers = [];

    const multimodalLocationsData = {!! json_encode($multimodalLocations) !!};
    const activeCorridorsData = {!! json_encode($activeCorridors) !!};

    document.addEventListener('DOMContentLoaded', function () {
        const dashMapEl = document.getElementById('multimodal-network-map');
        if (dashMapEl) {
            // Indonesia Archipelago Center, attributionControl: false (no watermark)
            dashMap = L.map('multimodal-network-map', {
                zoomControl: true,
                scrollWheelZoom: false,
                attributionControl: true
            }).setView([-2.2, 110.0], 5);

            // OpenStreetMap Tiles with required ODbL Attribution
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors',
            }).addTo(dashMap);

            // 1. Plot all Hub Markers (Bandara, Pelabuhan, Cargo Darat)
            const getHubIcon = (type) => {
                let bgClass = 'hub-marker-land';
                let iconHtml = '<i class="bi bi-truck-front-fill" style="font-size: 13px;"></i>';
                if (type === 'AIR') {
                    bgClass = 'hub-marker-air';
                    iconHtml = '<i class="bi bi-airplane-engines-fill" style="font-size: 13px;"></i>';
                } else if (type === 'SEA') {
                    bgClass = 'hub-marker-sea';
                    iconHtml = '<i class="bi bi-water" style="font-size: 13px;"></i>';
                }

                return L.divIcon({
                    className: 'custom-hub-icon',
                    html: `
                        <div class="hub-marker ${bgClass}" style="width: 28px; height: 28px; display: flex; align-items: center; justify-content: center;">
                            ${iconHtml}
                        </div>
                    `,
                    iconSize: [28, 28],
                    iconAnchor: [14, 14],
                    popupAnchor: [0, -16],
                });
            };

            multimodalLocationsData.forEach(hub => {
                const marker = L.marker([hub.latitude, hub.longitude], {
                    icon: getHubIcon(hub.type)
                }).addTo(dashMap);

                marker.hubType = hub.type;

                const badgeColor = hub.type === 'AIR' ? '#0284C7' : (hub.type === 'SEA' ? '#1E40AF' : '#C2410C');
                const modeLabel = hub.type === 'AIR' ? 'Bandara Internasional (AIR)' : (hub.type === 'SEA' ? 'Pelabuhan Maritim (SEA)' : 'Inland Cargo Hub (LAND)');

                const popupHtml = `
                    <div style="font-family: 'Plus Jakarta Sans', sans-serif; min-width: 170px;">
                        <span style="font-size: 9px; font-weight: 800; color: ${badgeColor}; text-transform: uppercase;">${modeLabel}</span>
                        <div style="font-weight: 800; font-size: 13px; color: #1C1917; margin: 2px 0;">${hub.name}</div>
                        <div style="font-size: 11px; color: #78716C;">${hub.city}, ${hub.country}</div>
                        <div style="font-size: 10px; font-family: monospace; color: #A8A29E; margin-top: 4px;">Code: <b>${hub.code}</b></div>
                        <div style="margin-top: 6px; padding-top: 4px; border-top: 1px solid #F5F0E8; font-size: 10px; font-weight: bold; color: #44403C;">
                            Hub Activity: ${hub.origin_shipments_count + hub.destination_shipments_count} Total Shipments
                        </div>
                    </div>
                `;
                marker.bindPopup(popupHtml);
                dashHubMarkers.push(marker);
            });

            // 2. Plot Active Shipment Routes & Moving Telemetry
            activeCorridorsData.forEach(c => {
                const routePoints = [
                    [c.origin.lat, c.origin.lng],
                    [c.current.lat, c.current.lng],
                    [c.destination.lat, c.destination.lng]
                ];

                let polyColor = '#C2410C'; // Land default
                let dashStyle = null;

                if (c.mode === 'AIR') {
                    polyColor = '#0284C7'; // Cyan Sky
                    dashStyle = '6, 8';
                } else if (c.mode === 'SEA') {
                    polyColor = '#1E40AF'; // Deep Navy
                    dashStyle = '10, 4';
                }

                if (c.is_delayed) {
                    polyColor = '#DC2626'; // Alert Red
                }

                const line = L.polyline(routePoints, {
                    color: polyColor,
                    weight: 3.5,
                    opacity: 0.85,
                    dashArray: dashStyle,
                }).addTo(dashMap);

                line.corridorMode = c.mode;

                // Live Beacon on current position
                const beaconIcon = L.divIcon({
                    className: 'live-beacon-icon',
                    html: `
                        <div style="background-color: ${polyColor}; width: 14px; height: 14px; border-radius: 50%; border: 2px solid #FFFFFF; box-shadow: 0 0 8px ${polyColor};"></div>
                    `,
                    iconSize: [14, 14],
                    iconAnchor: [7, 7]
                });

                const currentMarker = L.marker([c.current.lat, c.current.lng], { icon: beaconIcon }).addTo(dashMap);
                currentMarker.corridorMode = c.mode;

                const corridorPopup = `
                    <div style="font-family: 'Plus Jakarta Sans', sans-serif; min-width: 180px;">
                        <div style="font-weight: 800; font-size: 12px; color: #1C1917;">
                            Shipment: <a href="${c.url}" style="color: #C2410C; text-decoration: underline;" target="_blank">${c.tracking_number}</a>
                        </div>
                        <div style="font-size: 10px; color: #78716C; margin: 2px 0;">${c.carrier_name} &bull; ${c.cargo_type}</div>
                        <div style="font-size: 11px; font-weight: bold; color: ${polyColor}; margin-top: 4px;">
                            ${c.origin.code} &rarr; ${c.destination.code} (${c.mode})
                        </div>
                        <div style="font-size: 10px; color: #44403C; margin-top: 2px;">
                            Current: <b>${c.current.name || 'En Route'}</b>
                        </div>
                        ${c.is_delayed ? `<div style="font-size: 10px; font-weight: bold; color: #DC2626; margin-top: 4px; display: flex; align-items: center; gap: 4px;"><i class="bi bi-exclamation-triangle-fill"></i> Delayed: +${c.delay_hours}h (${c.delay_severity})</div>` : ''}
                    </div>
                `;

                line.bindPopup(corridorPopup);
                currentMarker.bindPopup(corridorPopup);

                dashRouteLayers.push(line);
                dashRouteLayers.push(currentMarker);
            });
        }

        // -------------------------------------------------------------
        // Chart.js Setup
        // -------------------------------------------------------------
        const ctxStatus = document.getElementById('statusChart').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: ['Created', 'Booked', 'Picked Up', 'In Transit', 'Delivered'],
                datasets: [{
                    data: [
                        {{ $statuses['CREATED'] ?? 0 }},
                        {{ $statuses['BOOKED'] ?? 0 }},
                        {{ $statuses['PICKED_UP'] ?? 0 }},
                        {{ $statuses['IN_TRANSIT'] ?? 0 }},
                        {{ $statuses['DELIVERED'] ?? 0 }}
                    ],
                    backgroundColor: [
                        '#A8A29E', // stone-400
                        '#3B82F6', // blue-500
                        '#F59E0B', // amber-500
                        '#C2410C', // terracotta-700
                        '#10B981'  // emerald-500
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, font: { family: 'Plus Jakarta Sans', size: 10 } }
                    }
                },
                cutout: '68%'
            }
        });

        const ctxCarrier = document.getElementById('carrierChart').getContext('2d');
        const carrierLabels = {!! json_encode(array_keys($carrierCounts)) !!};
        const carrierData = {!! json_encode(array_values($carrierCounts)) !!};

        new Chart(ctxCarrier, {
            type: 'bar',
            data: {
                labels: carrierLabels.length ? carrierLabels : ['No Data'],
                datasets: [{
                    label: 'Active Shipments',
                    data: carrierData.length ? carrierData : [0],
                    backgroundColor: '#C2410C',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, font: { family: 'JetBrains Mono', size: 10 } },
                        grid: { color: '#F5F0E8' }
                    },
                    x: {
                        ticks: { font: { family: 'Plus Jakarta Sans', size: 9 } },
                        grid: { display: false }
                    }
                }
            }
        });

        @if (!empty($exceptionsByType))
        const ctxException = document.getElementById('exceptionChart').getContext('2d');
        const exLabels = {!! json_encode(array_keys($exceptionsByType)) !!};
        const exData = {!! json_encode(array_values($exceptionsByType)) !!};

        new Chart(ctxException, {
            type: 'doughnut',
            data: {
                labels: exLabels,
                datasets: [{
                    data: exData,
                    backgroundColor: ['#EF4444', '#F97316', '#F59E0B', '#8B5CF6', '#EC4899', '#6B7280'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, font: { family: 'Plus Jakarta Sans', size: 9 } }
                    }
                },
                cutout: '60%'
            }
        });
        @endif
    });

    function filterDashboardCorridor(mode) {
        document.querySelectorAll('[id^="dash-btn-"]').forEach(btn => {
            btn.classList.remove('bg-stone-900', 'text-white');
        });

        if (mode === 'ALL') {
            document.getElementById('dash-btn-all').classList.add('bg-stone-900', 'text-white');
            dashHubMarkers.forEach(m => dashMap.addLayer(m));
            dashRouteLayers.forEach(l => dashMap.addLayer(l));
        } else {
            document.getElementById('dash-btn-' + mode.toLowerCase()).classList.add('bg-stone-900', 'text-white');
            dashHubMarkers.forEach(m => {
                if (m.hubType === mode) {
                    dashMap.addLayer(m);
                } else {
                    dashMap.removeLayer(m);
                }
            });
            dashRouteLayers.forEach(l => {
                if (l.corridorMode === mode) {
                    dashMap.addLayer(l);
                } else {
                    dashMap.removeLayer(l);
                }
            });
        }
    }

    // Expand / Fullscreen Map Feature
    function toggleExpandMap(cardId, mapDivId, mapInstance, btnElement) {
        const card = document.getElementById(cardId);
        const mapDiv = document.getElementById(mapDivId);
        if (!card || !mapDiv || !mapInstance) return;

        const isExpanded = card.classList.contains('map-expanded-mode');

        if (isExpanded) {
            // Restore to normal container view
            card.classList.remove('map-expanded-mode', 'fixed', 'inset-0', 'z-[100]', 'bg-white', 'p-6', 'flex', 'flex-col', 'w-screen', 'h-screen');
            card.classList.add('rounded-2xl', 'p-6');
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
            mapInstance.invalidateSize();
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
