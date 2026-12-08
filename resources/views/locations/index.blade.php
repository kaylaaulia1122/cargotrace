@extends('layouts.app')

@section('title', 'Multimodal Master Locations')

@section('content')
<div class="space-y-6">

    <!-- Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-stone-900 tracking-tight flex items-center gap-2">
                <i data-lucide="map-pin" class="w-6 h-6 text-terracotta-700"></i>
                Multimodal Logistics Hubs
            </h1>
            <p class="text-xs text-stone-500 mt-1">
                Jalur Udara (Bandara), Jalur Laut (Pelabuhan), dan Jalur Darat (Cargo Darat)
            </p>
        </div>

        @if (Auth::user()->isAdmin())
        <button type="button" onclick="document.getElementById('modal-add-location').classList.remove('hidden')"
            class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-terracotta-700 hover:bg-terracotta-800 shadow-sm transition-colors">
            <i data-lucide="plus-circle" class="w-4 h-4 mr-2"></i>
            Add Master Hub
        </button>
        @endif
    </div>

    <!-- Interactive OSM Map Card for all Locations with Expand Feature -->
    <div id="locations-map-card" class="bg-white rounded-2xl border border-stone-200 shadow-sm p-5 space-y-4 transition-all duration-300">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-stone-900 flex items-center gap-2">
                    <i data-lucide="globe-2" class="w-4 h-4 text-terracotta-700"></i>
                    Geospatial Hub Positioning Map (OpenStreetMap - No Watermark)
                </h3>
                <p class="text-xs text-stone-500">Live coordinates of all registered airports, maritime ports, and inland dry ports</p>
            </div>

            <!-- Map Mode Filter Buttons & Expand Toggle -->
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <button type="button" onclick="filterMapNodes('ALL')" id="btn-filter-all"
                    class="px-3 py-1.5 rounded-lg font-bold bg-stone-900 text-white transition-colors">
                    All Hubs
                </button>
                <button type="button" onclick="filterMapNodes('AIR')" id="btn-filter-air"
                    class="px-3 py-1.5 rounded-lg font-bold bg-sky-100 text-sky-800 hover:bg-sky-200 transition-colors inline-flex items-center gap-1.5">
                    <i class="bi bi-airplane-engines-fill text-xs"></i>
                    <span>Bandara (AIR)</span>
                </button>
                <button type="button" onclick="filterMapNodes('SEA')" id="btn-filter-sea"
                    class="px-3 py-1.5 rounded-lg font-bold bg-blue-100 text-blue-800 hover:bg-blue-200 transition-colors inline-flex items-center gap-1.5">
                    <i class="bi bi-water text-xs"></i>
                    <span>Pelabuhan (SEA)</span>
                </button>
                <button type="button" onclick="filterMapNodes('LAND')" id="btn-filter-land"
                    class="px-3 py-1.5 rounded-lg font-bold bg-amber-100 text-amber-800 hover:bg-amber-200 transition-colors inline-flex items-center gap-1.5">
                    <i class="bi bi-truck-front-fill text-xs"></i>
                    <span>Cargo Darat (LAND)</span>
                </button>

                <!-- Fullscreen / Expand Button -->
                <button type="button" id="btn-toggle-expand-locations-map" onclick="toggleExpandLocationsMap(this)"
                    class="px-3 py-1.5 rounded-lg font-bold bg-stone-100 hover:bg-stone-200 text-stone-800 border border-stone-200 transition-all flex items-center gap-1.5 shadow-sm"
                    title="Perluas / Perkecil Tampilan Peta Hubs (Fullscreen View)">
                    <i class="bi bi-arrows-fullscreen text-xs text-terracotta-700"></i>
                    <span>Perluas Peta</span>
                </button>
            </div>
        </div>

        <div id="all-hubs-map" class="w-full h-80 rounded-xl border border-stone-200 bg-stone-100 transition-all duration-300"></div>

        <div class="flex flex-wrap items-center justify-between text-xs text-stone-500 pt-2 border-t border-stone-100 gap-3">
            <div class="flex items-center gap-4">
                <span class="flex items-center gap-1.5 font-medium">
                    <span class="w-3 h-3 rounded-full bg-sky-600"></span> Bandara Udara
                </span>
                <span class="flex items-center gap-1.5 font-medium">
                    <span class="w-3 h-3 rounded-full bg-blue-800"></span> Pelabuhan Laut
                </span>
                <span class="flex items-center gap-1.5 font-medium">
                    <span class="w-3 h-3 rounded-full bg-terracotta-700"></span> Cargo Darat / Dry Port
                </span>
            </div>
            <div class="text-[11px] text-stone-400 font-mono">
                Leaflet 1.9 &bull; Clean OSM Tiles (Zero Watermark)
            </div>
        </div>
    </div>

    <!-- Filters & Search Toolbar -->
    <div class="bg-white p-4 rounded-2xl border border-stone-200 shadow-sm">
        <form action="{{ route('locations.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div class="sm:col-span-2 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, code (CGK, Priok, Cikarang), or city..."
                    class="w-full pl-9 pr-3 py-2 bg-stone-50 border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500/20">
                <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5 pointer-events-none"></i>
            </div>

            <div>
                <select name="type" class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl focus:outline-none">
                    <option value="">All Corridors (Semua Moda)</option>
                    <option value="AIR" {{ request('type') === 'AIR' ? 'selected' : '' }}>Bandara (AIR)</option>
                    <option value="SEA" {{ request('type') === 'SEA' ? 'selected' : '' }}>Pelabuhan (SEA)</option>
                    <option value="LAND" {{ request('type') === 'LAND' ? 'selected' : '' }}>Cargo Darat (LAND)</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-grow py-2 px-4 bg-terracotta-700 hover:bg-terracotta-800 text-white font-bold rounded-xl transition-colors">
                    Apply Filter
                </button>
                @if (request()->hasAny(['search', 'type']))
                <a href="{{ route('locations.index') }}" class="p-2 text-stone-500 hover:text-stone-900 bg-stone-100 rounded-xl">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Locations Table -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-200 text-stone-600 font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">Code</th>
                        <th class="py-3 px-4">Facility Name</th>
                        <th class="py-3 px-4">Moda Transport</th>
                        <th class="py-3 px-4">City / Country</th>
                        <th class="py-3 px-4">Coordinates (GPS)</th>
                        <th class="py-3 px-4 text-center">Active Shipments</th>
                        @if (Auth::user()->isAdmin())
                        <th class="py-3 px-4 text-right">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-medium">
                    @forelse ($locations as $loc)
                    <tr class="hover:bg-warm-50/70 transition-colors">
                        <td class="py-3.5 px-4 font-mono font-bold text-stone-900">
                            {{ $loc->code }}
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-stone-900">{{ $loc->name }}</div>
                            <div class="text-[10px] text-stone-400 font-mono">{{ $loc->timezone }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            @if ($loc->type === 'AIR')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-sky-50 text-sky-800 border border-sky-200">
                                <i data-lucide="plane" class="w-3 h-3"></i>
                                Bandara (AIR)
                            </span>
                            @elseif ($loc->type === 'SEA')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-blue-50 text-blue-800 border border-blue-200">
                                <i data-lucide="ship" class="w-3 h-3"></i>
                                Pelabuhan (SEA)
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-amber-50 text-amber-800 border border-amber-200">
                                <i data-lucide="truck" class="w-3 h-3"></i>
                                Cargo Darat (LAND)
                            </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-stone-700">
                            {{ $loc->city }}, <span class="text-stone-500">{{ $loc->country }}</span>
                        </td>
                        <td class="py-3.5 px-4 font-mono text-[11px] text-stone-600">
                            {{ number_format($loc->latitude, 4) }}, {{ number_format($loc->longitude, 4) }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-stone-100 text-stone-700">
                                {{ $loc->origin_shipments_count + $loc->destination_shipments_count }} Consignments
                            </span>
                        </td>
                        @if (Auth::user()->isAdmin())
                        <td class="py-3.5 px-4 text-right">
                            <form action="{{ route('locations.destroy', $loc->id) }}" method="POST" onsubmit="return confirm('Delete location {{ $loc->name }}?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-stone-400 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors" title="Delete Location">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-stone-400">No locations found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($locations->hasPages())
        <div class="p-4 border-t border-stone-200">
            {{ $locations->links() }}
        </div>
        @endif
    </div>

</div>

<!-- Modal Add Location (Admin Only) -->
@if (Auth::user()->isAdmin())
<div id="modal-add-location" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm hidden p-4">
    <div class="bg-white rounded-2xl border border-stone-200 shadow-xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
            <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-5 h-5 text-terracotta-700"></i>
                Register Multimodal Hub
            </h3>
            <button type="button" onclick="document.getElementById('modal-add-location').classList.add('hidden')" class="p-1 text-stone-400 hover:text-stone-700 rounded-lg">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('locations.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Hub Code</label>
                    <input type="text" name="code" required placeholder="e.g. SUB, IDTPR, JKT-HUB"
                        class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl font-mono uppercase">
                </div>
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Transport Mode</label>
                    <select name="type" required class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl font-semibold">
                        <option value="AIR">Bandara (AIR)</option>
                        <option value="SEA">Pelabuhan (SEA)</option>
                        <option value="LAND">Cargo Darat (LAND)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Facility Name</label>
                <input type="text" name="name" required placeholder="e.g. Bandara Internasional Juanda"
                    class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">City</label>
                    <input type="text" name="city" required placeholder="e.g. Surabaya"
                        class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Country</label>
                    <input type="text" name="country" required value="Indonesia"
                        class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Latitude</label>
                    <input type="number" step="0.0000001" name="latitude" required placeholder="-7.3798"
                        class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Longitude</label>
                    <input type="number" step="0.0000001" name="longitude" required placeholder="112.7876"
                        class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-stone-100">
                <button type="button" onclick="document.getElementById('modal-add-location').classList.add('hidden')" class="px-4 py-2 font-bold text-stone-600 hover:text-stone-900">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-terracotta-700 hover:bg-terracotta-800 text-white font-bold rounded-xl transition-colors">
                    Save Location
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@push('scripts')
<script>
    let hubsMap = null;
    let allMarkers = [];
    const allLocationsData = {!! json_encode($allLocations) !!};

    document.addEventListener('DOMContentLoaded', function () {
        const mapEl = document.getElementById('all-hubs-map');
        if (!mapEl) return;

        // Initialize Map centered on Indonesia Archipelago without watermark
        hubsMap = L.map('all-hubs-map', {
            zoomControl: true,
            scrollWheelZoom: false,
            attributionControl: true
        }).setView([-2.5489, 108.0149], 5);

        // OpenStreetMap tile layer with required attribution
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors',
        }).addTo(hubsMap);

        const createCustomHubIcon = (type, code) => {
            let bgClass = 'hub-marker-land';
            let iconHtml = '<i class="bi bi-truck-front-fill" style="font-size: 14px;"></i>';
            if (type === 'AIR') {
                bgClass = 'hub-marker-air';
                iconHtml = '<i class="bi bi-airplane-engines-fill" style="font-size: 14px;"></i>';
            } else if (type === 'SEA') {
                bgClass = 'hub-marker-sea';
                iconHtml = '<i class="bi bi-water" style="font-size: 14px;"></i>';
            }

            return L.divIcon({
                className: 'custom-hub-div',
                html: `
                    <div class="hub-marker ${bgClass}" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                        ${iconHtml}
                    </div>
                `,
                iconSize: [32, 32],
                iconAnchor: [16, 16],
                popupAnchor: [0, -18],
            });
        };

        allLocationsData.forEach(loc => {
            const marker = L.marker([loc.latitude, loc.longitude], {
                icon: createCustomHubIcon(loc.type, loc.code)
            }).addTo(hubsMap);

            marker.hubType = loc.type;

            const badgeColor = loc.type === 'AIR' ? '#0284C7' : (loc.type === 'SEA' ? '#1E40AF' : '#C2410C');
            const modeName = loc.type === 'AIR' ? 'Bandara Internasional (Udara)' : (loc.type === 'SEA' ? 'Pelabuhan Laut' : 'Cargo Darat / Inland Dry Port');

            const popupContent = `
                <div style="font-family: 'Plus Jakarta Sans', sans-serif; min-width: 170px;">
                    <div style="font-size: 10px; font-weight: 800; color: ${badgeColor}; text-transform: uppercase;">${modeName}</div>
                    <div style="font-weight: 800; font-size: 13px; color: #1C1917; margin: 2px 0;">${loc.name}</div>
                    <div style="font-size: 11px; color: #78716C;">${loc.city}, ${loc.country}</div>
                    <div style="font-size: 10px; font-family: 'JetBrains Mono', monospace; color: #A8A29E; margin-top: 4px;">Code: <b>${loc.code}</b> &bull; GPS: ${loc.latitude.toFixed(4)}, ${loc.longitude.toFixed(4)}</div>
                </div>
            `;
            marker.bindPopup(popupContent);
            allMarkers.push(marker);
        });
    });

    function filterMapNodes(type) {
        document.querySelectorAll('[id^="btn-filter-"]').forEach(btn => {
            btn.classList.remove('bg-stone-900', 'text-white');
        });

        if (type === 'ALL') {
            document.getElementById('btn-filter-all').classList.add('bg-stone-900', 'text-white');
            allMarkers.forEach(m => hubsMap.addLayer(m));
        } else {
            document.getElementById('btn-filter-' + type.toLowerCase()).classList.add('bg-stone-900', 'text-white');
            allMarkers.forEach(m => {
                if (m.hubType === type) {
                    hubsMap.addLayer(m);
                } else {
                    hubsMap.removeLayer(m);
                }
            });
        }
    }

    // Expand / Fullscreen Map Feature for Hubs Positioning
    function toggleExpandLocationsMap(btnElement) {
        const card = document.getElementById('locations-map-card');
        const mapDiv = document.getElementById('all-hubs-map');
        if (!card || !mapDiv || !hubsMap) return;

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
            hubsMap.invalidateSize();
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
