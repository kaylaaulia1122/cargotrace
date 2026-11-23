@extends('layouts.app')

@section('title', 'Pusat Notifikasi')

@section('content')
<div class="space-y-6">

    <!-- Header Section with Role Access Badge -->
    <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-8 h-8 rounded-xl bg-terracotta-100 text-terracotta-800 flex items-center justify-center font-bold">
                        <i class="bi bi-bell-fill text-sm"></i>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black text-stone-900 tracking-tight">
                        Pusat Notifikasi Sistem
                    </h1>
                </div>
                
                <!-- Role Access Scope Indicator -->
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="text-stone-500 font-medium">Cakupan Akses:</span>
                    @if ($user->isAdmin())
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-900 border border-purple-200">
                        <i class="bi bi-shield-lock-fill text-purple-700"></i>
                        <span>Administrator &bull; Peringatan Kritis, Eskalasi Insiden &amp; Audit Global</span>
                    </span>
                    @elseif ($user->isStaff())
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-900 border border-blue-200">
                        <i class="bi bi-person-workspace text-blue-700"></i>
                        <span>Staff Operasional &bull; Dispatch Checkpoint, Penjemputan Armada &amp; Mitigasi</span>
                    </span>
                    @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-200">
                        <i class="bi bi-building text-emerald-700"></i>
                        <span>Portal Pelanggan &bull; Visibilitas Status Kargo, Telemetri &amp; e-Waybill</span>
                    </span>
                    @endif
                </div>
            </div>

            @if ($unreadCount > 0)
            <form action="{{ route('notifications.readAll') }}" method="POST">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 font-bold text-xs transition-colors border border-stone-200 shadow-sm">
                    <i class="bi bi-check2-all text-base text-terracotta-700"></i>
                    <span>Tandai Semua Telah Dibaca</span>
                </button>
            </form>
            @endif
        </div>

        <!-- Filter Tabs -->
        <div class="flex items-center gap-2 pt-6 mt-6 border-t border-stone-100 text-xs">
            <a href="{{ route('notifications.index', ['filter' => 'all']) }}"
                class="px-4 py-2 rounded-xl font-bold transition-colors {{ $filter === 'all' ? 'bg-terracotta-700 text-white shadow-sm' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">
                Semua Notifikasi ({{ $totalCount }})
            </a>
            <a href="{{ route('notifications.index', ['filter' => 'unread']) }}"
                class="px-4 py-2 rounded-xl font-bold transition-colors inline-flex items-center gap-2 {{ $filter === 'unread' ? 'bg-terracotta-700 text-white shadow-sm' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">
                <span>Belum Dibaca</span>
                @if ($unreadCount > 0)
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $filter === 'unread' ? 'bg-white text-terracotta-800' : 'bg-red-600 text-white' }} font-extrabold">
                    {{ $unreadCount }}
                </span>
                @endif
            </a>
            <a href="{{ route('notifications.index', ['filter' => 'read']) }}"
                class="px-4 py-2 rounded-xl font-bold transition-colors {{ $filter === 'read' ? 'bg-terracotta-700 text-white shadow-sm' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">
                Sudah Dibaca
            </a>
        </div>
    </div>

    <!-- Notifications List Grid -->
    <div class="space-y-3">
        @forelse ($notifications as $notification)
        <div class="bg-white rounded-2xl border transition-all p-5 shadow-sm hover:shadow-md {{ !$notification->is_read ? 'border-terracotta-300/80 bg-amber-50/20 ring-1 ring-terracotta-500/10' : 'border-stone-200' }}">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                
                <div class="flex items-start gap-3.5 flex-grow min-w-0">
                    <!-- Notification Type Badge Icon -->
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5 shadow-sm
                        {{ $notification->type === 'danger' ? 'bg-red-100 text-red-700 border border-red-200' : ($notification->type === 'warning' ? 'bg-amber-100 text-amber-800 border border-amber-200' : ($notification->type === 'success' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-sky-100 text-sky-800 border border-sky-200')) }}">
                        <i class="bi {{ $notification->type === 'danger' ? 'bi-exclamation-triangle-fill' : ($notification->type === 'warning' ? 'bi-exclamation-diamond-fill' : ($notification->type === 'success' ? 'bi-check-circle-fill' : 'bi-info-circle-fill')) }} text-base"></i>
                    </div>

                    <div class="space-y-1.5 flex-grow min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-sm font-black text-stone-900">
                                {{ $notification->title }}
                            </h3>
                            @if (!$notification->is_read)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-terracotta-600 text-white animate-pulse">
                                Baru
                            </span>
                            @else
                            <span class="text-[10px] font-bold text-stone-400">
                                Dibaca {{ $notification->read_at?->diffForHumans() }}
                            </span>
                            @endif
                        </div>

                        <p class="text-xs text-stone-700 leading-relaxed">
                            {{ $notification->message }}
                        </p>

                        <!-- Attached Shipment Context -->
                        @if ($notification->shipment)
                        <div class="pt-2 flex flex-wrap items-center gap-2 text-xs">
                            <span class="inline-flex items-center gap-1.5 font-mono text-[11px] font-bold text-stone-800 bg-stone-100 px-2.5 py-1 rounded-lg border border-stone-200">
                                <i class="bi bi-box-seam text-stone-500"></i>
                                <span>#{{ $notification->shipment->tracking_number }}</span>
                            </span>
                            <span class="text-stone-400">&bull;</span>
                            <span class="text-stone-600 font-semibold text-[11px]">
                                {{ $notification->shipment->origin->code }} &rarr; {{ $notification->shipment->destination->code }}
                            </span>
                            <span class="text-stone-400">&bull;</span>
                            <span class="text-[11px] font-bold text-stone-700">
                                {{ $notification->shipment->carrier->name }}
                            </span>
                        </div>
                        @endif

                        <div class="text-[10px] text-stone-400 font-medium pt-1 flex items-center gap-1">
                            <i class="bi bi-clock"></i>
                            <span>{{ $notification->created_at->translatedFormat('d M Y, H:i') }} ({{ $notification->created_at->diffForHumans() }})</span>
                        </div>
                    </div>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center sm:flex-col sm:items-end gap-2 flex-shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-stone-100">
                    @if ($notification->link_url)
                    <a href="{{ $notification->link_url }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-terracotta-700 hover:bg-terracotta-800 text-white font-bold text-xs shadow-sm transition-colors">
                        <span>Lihat Detail</span>
                        <i class="bi bi-arrow-right text-xs"></i>
                    </a>
                    @endif

                    <div class="flex items-center gap-1">
                        @if (!$notification->is_read)
                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="p-1.5 text-stone-500 hover:text-stone-800 hover:bg-stone-100 rounded-lg text-xs font-bold transition-colors"
                                title="Tandai telah dibaca">
                                <i class="bi bi-check-lg text-base"></i>
                            </button>
                        </form>
                        @endif

                        <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST"
                            onsubmit="return confirm('Hapus notifikasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="p-1.5 text-stone-400 hover:text-red-700 hover:bg-red-50 rounded-lg text-xs transition-colors"
                                title="Hapus notifikasi">
                                <i class="bi bi-trash3 text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl border border-stone-200 p-12 text-center shadow-sm space-y-3">
            <div class="w-16 h-16 rounded-full bg-stone-100 text-stone-400 flex items-center justify-center mx-auto text-2xl">
                <i class="bi bi-bell-slash"></i>
            </div>
            <h3 class="text-base font-bold text-stone-900">Tidak Ada Notifikasi</h3>
            <p class="text-xs text-stone-500 max-w-sm mx-auto">
                @if ($filter === 'unread')
                Bagus! Anda telah membaca semua notifikasi terbaru sesuai hak akses role Anda.
                @else
                Belum ada rekaman notifikasi sistem untuk akun Anda saat ini.
                @endif
            </p>
            @if ($filter !== 'all')
            <div class="pt-2">
                <a href="{{ route('notifications.index', ['filter' => 'all']) }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 font-bold text-xs transition-colors">
                    Lihat Semua Notifikasi
                </a>
            </div>
            @endif
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($notifications->hasPages())
    <div class="pt-4">
        {{ $notifications->links() }}
    </div>
    @endif

</div>
@endsection

