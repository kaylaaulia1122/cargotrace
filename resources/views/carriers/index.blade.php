@extends('layouts.app')

@section('title', 'Master Logistics Carriers')

@section('content')
<div class="space-y-6">

    <!-- Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-stone-900 tracking-tight flex items-center gap-2">
                <i data-lucide="truck" class="w-6 h-6 text-terracotta-700"></i>
                Multimodal Fleet &amp; Carriers
            </h1>
            <p class="text-xs text-stone-500 mt-1">
                Maskapai Kargo Udara (AIR), Armada Pelayaran Laut (SEA), dan Ekspedisi Darat (LAND)
            </p>
        </div>

        @if (Auth::user()->isAdmin())
        <button type="button" onclick="document.getElementById('modal-add-carrier').classList.remove('hidden')"
            class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-terracotta-700 hover:bg-terracotta-800 shadow-sm transition-colors">
            <i data-lucide="plus-circle" class="w-4 h-4 mr-2"></i>
            Register Carrier
        </button>
        @endif
    </div>

    <!-- Quick Stats Cards by Mode -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center">
                <i data-lucide="plane" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="text-xs font-bold uppercase text-stone-400">Jalur Udara (Air Freight)</span>
                <div class="text-xl font-extrabold text-stone-900">
                    {{ $carriers->where('type', 'AIR')->count() }} Airlines
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
                <i data-lucide="ship" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="text-xs font-bold uppercase text-stone-400">Jalur Laut (Maritime Sea)</span>
                <div class="text-xl font-extrabold text-stone-900">
                    {{ $carriers->where('type', 'SEA')->count() }} Lines
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                <i data-lucide="truck" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="text-xs font-bold uppercase text-stone-400">Jalur Darat (Overland Freight)</span>
                <div class="text-xl font-extrabold text-stone-900">
                    {{ $carriers->where('type', 'LAND')->count() }} Fleets
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-4 rounded-2xl border border-stone-200 shadow-sm">
        <form action="{{ route('carriers.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div class="sm:col-span-2 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search carrier name, code (GA-CARGO, MSK-SEA, JNE)..."
                    class="w-full pl-9 pr-3 py-2 bg-stone-50 border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500/20">
                <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5 pointer-events-none"></i>
            </div>

            <div>
                <select name="type" class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl focus:outline-none">
                    <option value="">All Corridors (Semua Moda)</option>
                    <option value="AIR" {{ request('type') === 'AIR' ? 'selected' : '' }}>Udara (AIR)</option>
                    <option value="SEA" {{ request('type') === 'SEA' ? 'selected' : '' }}>Laut (SEA)</option>
                    <option value="LAND" {{ request('type') === 'LAND' ? 'selected' : '' }}>Darat (LAND)</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-grow py-2 px-4 bg-terracotta-700 hover:bg-terracotta-800 text-white font-bold rounded-xl transition-colors">
                    Filter
                </button>
                @if (request()->hasAny(['search', 'type']))
                <a href="{{ route('carriers.index') }}" class="p-2 text-stone-500 hover:text-stone-900 bg-stone-100 rounded-xl">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Carriers Table -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-200 text-stone-600 font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">Carrier Code</th>
                        <th class="py-3 px-4">Operator Name</th>
                        <th class="py-3 px-4">Transport Mode</th>
                        <th class="py-3 px-4">Contact Channels</th>
                        <th class="py-3 px-4 text-center">Active Fleet Status</th>
                        <th class="py-3 px-4 text-center">Assigned Consignments</th>
                        @if (Auth::user()->isAdmin())
                        <th class="py-3 px-4 text-right">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-medium">
                    @forelse ($carriers as $c)
                    <tr class="hover:bg-warm-50/70 transition-colors">
                        <td class="py-3.5 px-4 font-mono font-bold text-stone-900">
                            {{ $c->code }}
                        </td>
                        <td class="py-3.5 px-4 font-bold text-stone-900">
                            {{ $c->name }}
                        </td>
                        <td class="py-3.5 px-4">
                            @if ($c->type === 'AIR')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-sky-50 text-sky-800 border border-sky-200">
                                <i data-lucide="plane" class="w-3 h-3"></i>
                                Udara (AIR)
                            </span>
                            @elseif ($c->type === 'SEA')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-blue-50 text-blue-800 border border-blue-200">
                                <i data-lucide="ship" class="w-3 h-3"></i>
                                Laut (SEA)
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-amber-50 text-amber-800 border border-amber-200">
                                <i data-lucide="truck" class="w-3 h-3"></i>
                                Darat (LAND)
                            </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-stone-600">
                            <div>{{ $c->contact_email ?? '--' }}</div>
                            <div class="text-[10px] text-stone-400 font-mono">{{ $c->contact_phone ?? '--' }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if ($c->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                Active Fleet
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-stone-100 text-stone-500">
                                Inactive
                            </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-stone-100 text-stone-700">
                                {{ $c->shipments_count }} shipments
                            </span>
                        </td>
                        @if (Auth::user()->isAdmin())
                        <td class="py-3.5 px-4 text-right">
                            <form action="{{ route('carriers.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Delete carrier {{ $c->name }}?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-stone-400 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors" title="Delete Carrier">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-stone-400">No carriers found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($carriers->hasPages())
        <div class="p-4 border-t border-stone-200">
            {{ $carriers->links() }}
        </div>
        @endif
    </div>

</div>

<!-- Modal Add Carrier (Admin Only) -->
@if (Auth::user()->isAdmin())
<div id="modal-add-carrier" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm hidden p-4">
    <div class="bg-white rounded-2xl border border-stone-200 shadow-xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
            <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-5 h-5 text-terracotta-700"></i>
                Register Freight Carrier
            </h3>
            <button type="button" onclick="document.getElementById('modal-add-carrier').classList.add('hidden')" class="p-1 text-stone-400 hover:text-stone-700 rounded-lg">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('carriers.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Carrier Code</label>
                    <input type="text" name="code" required placeholder="e.g. LION-CARGO, SMDR-SEA"
                        class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl font-mono uppercase">
                </div>
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Moda Type</label>
                    <select name="type" required class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl font-semibold">
                        <option value="AIR">Udara (AIR - Maskapai)</option>
                        <option value="SEA">Laut (SEA - Pelayaran)</option>
                        <option value="LAND">Darat (LAND - Ekspedisi)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Carrier / Line Name</label>
                <input type="text" name="name" required placeholder="e.g. Lion Air Cargo Logistics"
                    class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Contact Email</label>
                    <input type="email" name="contact_email" placeholder="ops@carrier.com"
                        class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Contact Phone</label>
                    <input type="text" name="contact_phone" placeholder="+62 21 8899 0011"
                        class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" id="chk-active" value="1" checked class="w-4 h-4 text-terracotta-700 rounded">
                <label for="chk-active" class="font-bold text-stone-700">Set active for shipment bookings</label>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-stone-100">
                <button type="button" onclick="document.getElementById('modal-add-carrier').classList.add('hidden')" class="px-4 py-2 font-bold text-stone-600 hover:text-stone-900">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-terracotta-700 hover:bg-terracotta-800 text-white font-bold rounded-xl transition-colors">
                    Save Carrier
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@endsection
