@extends('layouts.app')

@section('title', 'System Audit Trail')

@section('content')
<div class="space-y-6">

    <!-- Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-stone-900 tracking-tight flex items-center gap-2">
                <i data-lucide="shield-alert" class="w-6 h-6 text-terracotta-700"></i>
                System Audit Trail &amp; Governance
            </h1>
            <p class="text-xs text-stone-500 mt-1">
                Immutable record of critical operational mutations, state transitions, access changes, and user activities
            </p>
        </div>

        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-purple-50 text-purple-800 border border-purple-200 text-xs font-bold">
            <i data-lucide="lock" class="w-3.5 h-3.5"></i>
            Admin-Only Security Ledger
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-4 rounded-2xl border border-stone-200 shadow-sm">
        <form action="{{ route('audit-logs.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div>
                <select name="action" class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl focus:outline-none font-semibold">
                    <option value="">All Actions (Semua Aksi)</option>
                    @foreach ($actions as $act)
                    <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>{{ $act }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="user_id" class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl focus:outline-none font-semibold">
                    <option value="">All Actors (Semua User)</option>
                    @foreach ($users as $usr)
                    <option value="{{ $usr->id }}" {{ request('user_id') == $usr->id ? 'selected' : '' }}>
                        {{ $usr->name }} ({{ $usr->role }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <input type="text" name="entity_type" value="{{ request('entity_type') }}" placeholder="Filter Entity (Shipment, Location...)"
                    class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl font-mono">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-grow py-2 px-4 bg-terracotta-700 hover:bg-terracotta-800 text-white font-bold rounded-xl transition-colors">
                    Filter Logs
                </button>
                @if (request()->hasAny(['action', 'user_id', 'entity_type']))
                <a href="{{ route('audit-logs.index') }}" class="p-2 text-stone-500 hover:text-stone-900 bg-stone-100 rounded-xl">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Audit Logs Table -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-200 text-stone-600 font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">Timestamp (WIB)</th>
                        <th class="py-3 px-4">Actor</th>
                        <th class="py-3 px-4">Action</th>
                        <th class="py-3 px-4">Target Entity</th>
                        <th class="py-3 px-4">State Mutation Delta</th>
                        <th class="py-3 px-4 text-right">IP &amp; Client</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-medium">
                    @forelse ($logs as $log)
                    <tr class="hover:bg-warm-50/70 transition-colors">
                        <td class="py-3.5 px-4 font-mono text-stone-500 whitespace-nowrap">
                            {{ $log->created_at->format('Y-m-d H:i:s') }}
                        </td>
                        <td class="py-3.5 px-4">
                            @if ($log->user)
                            <div class="font-bold text-stone-900">{{ $log->user->name }}</div>
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase
                                {{ $log->user->role === 'admin' ? 'bg-purple-100 text-purple-800' : ($log->user->role === 'staff' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800') }}">
                                {{ $log->user->role }}
                            </span>
                            @else
                            <span class="text-stone-400 italic">System Auto</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-bold uppercase
                                {{ str_contains($log->action, 'DELETED') ? 'bg-red-50 text-red-700 border border-red-200' : (str_contains($log->action, 'CREATED') ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-stone-100 text-stone-800') }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 font-mono font-bold text-stone-800">
                            {{ $log->entity_type }} #{{ $log->entity_id }}
                        </td>
                        <td class="py-3.5 px-4">
                            <details class="cursor-pointer">
                                <summary class="text-terracotta-700 font-bold hover:underline select-none">
                                    View Payload
                                </summary>
                                <div class="mt-2 p-3 rounded-lg bg-stone-900 text-stone-200 font-mono text-[10px] max-w-md overflow-x-auto space-y-2">
                                    @if ($log->old_values)
                                    <div>
                                        <div class="text-amber-400 font-bold mb-0.5">&bull; Old Values:</div>
                                        <pre>{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                    </div>
                                    @endif
                                    @if ($log->new_values)
                                    <div>
                                        <div class="text-emerald-400 font-bold mb-0.5">&bull; New Values:</div>
                                        <pre>{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                    </div>
                                    @endif
                                </div>
                            </details>
                        </td>
                        <td class="py-3.5 px-4 text-right font-mono text-[10px] text-stone-400">
                            <div>{{ $log->ip_address ?? '127.0.0.1' }}</div>
                            <div class="truncate max-w-[120px] ml-auto text-[9px]">{{ $log->user_agent }}</div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-stone-400">No audit logs recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
        <div class="p-4 border-t border-stone-200">
            {{ $logs->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
