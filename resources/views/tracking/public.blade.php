@extends('layouts.app')

@section('title', 'Global Public Shipment Tracking')

@section('content')
<div class="space-y-8">

    <div class="flex items-center justify-between">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-stone-600 hover:text-stone-900 bg-white px-3 py-1.5 rounded-lg border border-stone-200 transition-colors shadow-sm">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Landing Page</span>
        </a>
        <div class="text-[11px] text-stone-500 font-medium hidden sm:block">
            Portal Pelacakan Publik CargoTrace
        </div>
    </div>

    <!-- Search Hero Header -->
    <div class="bg-gradient-to-br from-stone-900 via-stone-800 to-terracotta-900 rounded-3xl p-8 sm:p-12 text-white shadow-lg text-center relative overflow-hidden">
        <div class="absolute -right-16 -top-16 opacity-10 pointer-events-none">
            <i data-lucide="globe" class="w-96 h-96"></i>
        </div>

        <div class="max-w-2xl mx-auto relative z-10 space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur border border-white/20 text-xs font-semibold text-terracotta-300">
                <i data-lucide="satellite" class="w-3.5 h-3.5 text-terracotta-400"></i>
                Real-Time Global Logistics Visibility
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Track Your Cargo Consignment</h1>
            <p class="text-sm text-stone-300">
                Instant deterministic tracking, geospatial corridor mapping &amp; telemetry
            </p>

            <!-- Search Form -->
            <form action="{{ route('tracking.public') }}" method="GET" class="mt-6 flex flex-col sm:flex-row gap-2 max-w-lg mx-auto">
                <div class="relative flex-grow">
                    <input type="text" name="tracking_number" value="{{ $trackingNumber }}" required placeholder="Enter Tracking Number (e.g. CT-202611-AIR01)"
                        class="w-full pl-10 pr-4 py-3 text-sm bg-white text-stone-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500 font-mono shadow-md">
                    <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3.5 top-3.5 pointer-events-none"></i>
                </div>
                <button type="submit" class="px-6 py-3 bg-terracotta-700 hover:bg-terracotta-800 text-white font-bold text-sm rounded-xl shadow-md transition-colors flex items-center justify-center gap-2 whitespace-nowrap">
                    Track Cargo
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>

            <!-- Quick Demo Chips -->
            <div class="pt-3 text-xs text-stone-300 flex flex-wrap items-center justify-center gap-2">
                <span class="text-stone-400 font-semibold">Demo Samples:</span>
                <a href="{{ route('tracking.public', ['tracking_number' => 'CT-202611-AIR01']) }}" class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 font-mono text-[11px] border border-white/10 transition-colors">
                    AIR: CGK &rarr; SIN
                </a>
                <a href="{{ route('tracking.public', ['tracking_number' => 'CT-202611-SEA02']) }}" class="px-2.5 py-1 rounded-lg bg-red-500/20 hover:bg-red-500/30 font-mono text-[11px] border border-red-500/30 text-red-200 transition-colors">
                    SEA: Priok &rarr; Singapore (Delayed)
                </a>
                <a href="{{ route('tracking.public', ['tracking_number' => 'CT-202611-AIR04']) }}" class="px-2.5 py-1 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/30 font-mono text-[11px] border border-emerald-500/30 text-emerald-200 transition-colors">
                    Delivered: SIN &rarr; KNO
                </a>
            </div>
        </div>
    </div>

    <!-- Search Results Section -->
    @if ($trackingNumber !== '')
        @if ($shipment)
        <!-- Result Found -->
        <div class="space-y-6">

            <!-- Status Card -->
            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6 border-b border-stone-100">
                    <div>
                        <div class="flex items-center gap-3">
                            <h2 class="text-2xl font-black font-mono text-stone-900">{{ $shipment->tracking_number }}</h2>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase border {{ $shipment->status_badge_class }}">
                                {{ $shipment->status }}
                            </span>
                            @if ($shipment->is_delayed)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase border {{ $shipment->delay_badge_class }}">
                                Delay: +{{ $shipment->delay_hours }}h ({{ $shipment->delay_severity }})
                            </span>
                            @endif
                        </div>
                        <p class="text-xs text-stone-500 mt-1">
                            {{ $shipment->carrier->name }} &bull; {{ $shipment->cargo_type }} &bull; {{ number_format($shipment->total_weight_kg) }} kg
                        </p>
                    </div>

                    <div class="text-left lg:text-right text-xs">
                        <span class="text-stone-400 block text-[11px] uppercase font-bold">Estimated Delivery</span>
                        <span class="text-base font-bold text-stone-900 font-mono">
                            {{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('l, d M Y H:i') : $shipment->expected_arrival->format('l, d M Y H:i') }}
                        </span>
                    </div>
                </div>

                <!-- Stepper -->
                @php
                    $stepList = [
                        'CREATED' => 'Created',
                        'BOOKED' => 'Booked',
                        'PICKED_UP' => 'Picked Up',
                        'IN_TRANSIT' => 'In Transit',
                        'DELIVERED' => 'Delivered',
                    ];
                    $statusesArr = array_keys($stepList);
                    $currentIdx = array_search($shipment->status, $statusesArr);
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mt-6">
                    @foreach ($stepList as $code => $lbl)
                    @php
                        $thisIdx = array_search($code, $statusesArr);
                        $isPassed = $thisIdx < $currentIdx;
                        $isCurrent = $thisIdx === $currentIdx;
                    @endphp
                    <div class="p-3 rounded-xl border {{ $isCurrent ? 'bg-terracotta-50 border-terracotta-300' : ($isPassed ? 'bg-emerald-50 border-emerald-200' : 'bg-stone-50 opacity-60 border-stone-200') }}">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold {{ $isCurrent ? 'bg-terracotta-700 text-white' : ($isPassed ? 'bg-emerald-600 text-white' : 'bg-stone-200 text-stone-500') }}">
                                {{ $loop->iteration }}
                            </div>
                            <span class="text-xs font-bold {{ $isCurrent ? 'text-terracotta-900' : ($isPassed ? 'text-emerald-900' : 'text-stone-600') }}">{{ $lbl }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Map & Weather Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Map (2 Cols) -->
                <div id="pub-tracking-map-card" class="lg:col-span-2 bg-white rounded-2xl border border-stone-200 shadow-sm p-5 space-y-4 transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-stone-900 flex items-center gap-2">
                            <i data-lucide="map" class="w-4 h-4 text-terracotta-700"></i>
                            Transit Trajectory &amp; Corridors
                        </h3>
                        <button type="button" id="btn-toggle-expand-pub-map" onclick="toggleExpandPublicMap(this)"
                            class="px-3 py-1.5 rounded-lg font-bold bg-stone-100 hover:bg-stone-200 text-stone-800 border border-stone-200 text-xs transition-all flex items-center gap-1.5 shadow-sm"
                            title="Perluas / Perkecil Tampilan Peta Pelacakan (Fullscreen View)">
                            <i class="bi bi-arrows-fullscreen text-xs text-terracotta-700"></i>
                            <span>Perluas Peta</span>
                        </button>
                    </div>
                    <div id="shipment-map" class="w-full h-80 rounded-xl border border-stone-200 bg-stone-100 transition-all duration-300"></div>

                    @if ($weather)
                    <div class="p-3.5 bg-warm-50 rounded-xl border border-stone-200 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-3">
                            <i data-lucide="{{ $weather['icon'] ?? 'sun' }}" class="w-6 h-6 text-terracotta-700"></i>
                            <div>
                                <div class="font-bold text-stone-900">Current Transit Weather: {{ $weather['condition'] }}</div>
                                <div class="text-[11px] text-stone-500 font-mono">Temp: {{ $weather['temperature'] }}°C &bull; Wind: {{ $weather['windspeed'] }} km/h</div>
                            </div>
                        </div>
                        <span class="text-[10px] text-stone-400 font-mono">Open-Meteo API</span>
                    </div>
                    @endif
                </div>

                <!-- Timeline (1 Col) -->
                <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-5">
                    <h3 class="text-sm font-bold text-stone-900 mb-4 flex items-center gap-2">
                        <i data-lucide="clock" class="w-4 h-4 text-terracotta-700"></i>
                        Event History
                    </h3>

                    <div class="space-y-4">
                        @foreach ($shipment->trackingEvents->sortByDesc('recorded_at') as $ev)
                        <div class="p-3 rounded-xl bg-stone-50 border border-stone-200 text-xs space-y-1">
                            <div class="flex items-center justify-between font-bold text-stone-900">
                                <span>{{ $ev->event_type }}</span>
                                <span class="text-[10px] text-stone-400 font-mono">{{ $ev->recorded_at->format('d M H:i') }}</span>
                            </div>
                            <div class="text-[11px] text-terracotta-700 font-semibold">{{ $ev->location_name ?? 'Transit Point' }}</div>
                            <p class="text-stone-600 text-[11px]">{{ $ev->description }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
        @else
        <!-- No Shipment Found -->
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-12 text-center max-w-lg mx-auto">
            <div class="w-14 h-14 rounded-2xl bg-stone-100 flex items-center justify-center text-stone-400 mx-auto mb-4">
                <i data-lucide="package-search" class="w-7 h-7"></i>
            </div>
            <h3 class="text-lg font-bold text-stone-900">Consignment Not Found</h3>
            <p class="text-xs text-stone-500 mt-1">
                No active records found for tracking number "<span class="font-mono font-bold text-stone-700">{{ $trackingNumber }}</span>". Please verify the code format.
            </p>
            <div class="mt-6">
                <a href="{{ route('tracking.public') }}" class="px-4 py-2 bg-stone-900 text-white rounded-xl text-xs font-bold hover:bg-stone-800 transition-colors">
                    Try Another Search
                </a>
            </div>
        </div>
        @endif
    @endif

</div>

@if ($shipment && count($routePoints) > 0)
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const routePoints = {!! json_encode($routePoints) !!};
        if (!routePoints || !routePoints.length) return;

        const carrierMode = "{{ $shipment->carrier->type }}";
        const isDelayed = {{ $shipment->is_delayed ? 'true' : 'false' }};

        // Initialize Map with attributionControl: false (clean, no watermark)
        const map = L.map('shipment-map', {
            zoomControl: true,
            scrollWheelZoom: false,
            attributionControl: true
        }).setView([routePoints[0].lat, routePoints[0].lng], 6);

        window.publicLeafletMap = map;

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors',
        }).addTo(map);

        const latLngs = [];
        routePoints.forEach((pt, index) => {
            const pointLatLng = [pt.lat, pt.lng];
            latLngs.push(pointLatLng);

            let symbol = (index + 1).toString();
            let bgGradient = 'linear-gradient(135deg, #F59E0B, #D97706)';

            if (pt.type === 'origin') {
                symbol = pt.node_type === 'AIR' ? '<i class="bi bi-airplane-engines-fill text-xs"></i>' : (pt.node_type === 'SEA' ? '<i class="bi bi-water text-xs"></i>' : '<i class="bi bi-truck-front-fill text-xs"></i>');
                bgGradient = 'linear-gradient(135deg, #0284C7, #0369A1)';
            } else if (pt.type === 'destination') {
                symbol = pt.node_type === 'AIR' ? '<i class="bi bi-airplane-engines-fill text-xs"></i>' : (pt.node_type === 'SEA' ? '<i class="bi bi-water text-xs"></i>' : '<i class="bi bi-truck-front-fill text-xs"></i>');
                bgGradient = 'linear-gradient(135deg, #059669, #047857)';
            }

            const icon = L.divIcon({
                className: 'pub-marker',
                html: `<div style="background: ${bgGradient}; width: 26px; height: 26px; border-radius: 50%; border: 2.5px solid #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; color: white; font-size: 11px; font-weight: bold;">${symbol}</div>`,
                iconSize: [26, 26],
                iconAnchor: [13, 13],
                popupAnchor: [0, -14]
            });

            L.marker(pointLatLng, { icon }).addTo(map).bindPopup(`
                <div style="font-family: 'Plus Jakarta Sans', sans-serif;">
                    <b style="font-size: 12px; color: #1C1917;">${pt.title}</b>
                    ${pt.description ? `<br><small style="color: #57534E;">${pt.description}</small>` : ''}
                    <div style="font-size: 9px; font-family: monospace; color: #A8A29E; margin-top: 4px;">${pt.time ? new Date(pt.time).toLocaleString() : ''}</div>
                </div>
            `);
        });

        let polyColor = '#C2410C';
        let dashStyle = null;

        if (carrierMode === 'AIR') {
            polyColor = '#0284C7';
            dashStyle = '6, 8';
        } else if (carrierMode === 'SEA') {
            polyColor = '#1E40AF';
            dashStyle = '10, 5';
        }

        if (isDelayed) {
            polyColor = '#DC2626';
        }

        if (latLngs.length > 1) {
            const polyline = L.polyline(latLngs, {
                color: polyColor,
                weight: 3.5,
                opacity: 0.85,
                dashArray: dashStyle
            }).addTo(map);

            map.fitBounds(polyline.getBounds(), { padding: [40, 40] });
        }
    });

    // Expand / Fullscreen Map Feature for Public Tracking
    function toggleExpandPublicMap(btnElement) {
        const card = document.getElementById('pub-tracking-map-card');
        const mapDiv = document.getElementById('shipment-map');
        if (!card || !mapDiv || !window.publicLeafletMap) return;

        const isExpanded = card.classList.contains('map-expanded-mode');

        if (isExpanded) {
            // Restore to normal container view
            card.classList.remove('map-expanded-mode', 'fixed', 'inset-0', 'z-[100]', 'bg-white', 'p-6', 'flex', 'flex-col', 'w-screen', 'h-screen');
            card.classList.add('rounded-2xl', 'p-5');
            mapDiv.classList.remove('h-[calc(100vh-160px)]', 'flex-grow');
            mapDiv.classList.add('h-80');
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
            mapDiv.classList.remove('h-80');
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
            window.publicLeafletMap.invalidateSize();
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
@endif
@endsection
