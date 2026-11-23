@extends('layouts.app')

@section('title', 'User & Role Management')

@section('content')
<div class="space-y-6">

    <!-- Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-stone-900 tracking-tight flex items-center gap-2">
                <i data-lucide="users" class="w-6 h-6 text-terracotta-700"></i>
                User &amp; Access Control (RBAC)
            </h1>
            <p class="text-xs text-stone-500 mt-1">
                Manage 3 mandatory system roles: <b>Administrator (admin)</b>, <b>Logistics Operator (staff)</b>, and <b>Shipper / Consignee (customer)</b>
            </p>
        </div>

        <button type="button" onclick="document.getElementById('modal-add-user').classList.remove('hidden')"
            class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-terracotta-700 hover:bg-terracotta-800 shadow-sm transition-colors">
            <i data-lucide="user-plus" class="w-4 h-4 mr-2"></i>
            Create User Account
        </button>
    </div>

    <!-- Role Explanation Banner -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-purple-50/70 border border-purple-200 p-4 rounded-2xl">
            <div class="flex items-center gap-2 text-purple-900 font-bold text-xs uppercase mb-1">
                <i data-lucide="shield-check" class="w-4 h-4 text-purple-700"></i>
                Administrator ('admin')
            </div>
            <p class="text-xs text-purple-950 font-medium">Full global governance: user role assignment, master carriers, hubs, audit trail, and global oversight.</p>
        </div>

        <div class="bg-blue-50/70 border border-blue-200 p-4 rounded-2xl">
            <div class="flex items-center gap-2 text-blue-900 font-bold text-xs uppercase mb-1">
                <i data-lucide="wrench" class="w-4 h-4 text-blue-700"></i>
                Logistics Operator ('staff')
            </div>
            <p class="text-xs text-blue-950 font-medium">Operations hub: create/edit shipments, append telemetry checkpoints, report exceptions, and manage logistics.</p>
        </div>

        <div class="bg-emerald-50/70 border border-emerald-200 p-4 rounded-2xl">
            <div class="flex items-center gap-2 text-emerald-900 font-bold text-xs uppercase mb-1">
                <i data-lucide="user" class="w-4 h-4 text-emerald-700"></i>
                Customer Shipper ('customer')
            </div>
            <p class="text-xs text-emerald-950 font-medium">Strict tenant isolation: access only owned consignments, timeline, ETA forecasts, and in-app notifications (403 blocked for other tenants).</p>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-4 rounded-2xl border border-stone-200 shadow-sm">
        <form action="{{ route('users.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div class="sm:col-span-2 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, or company..."
                    class="w-full pl-9 pr-3 py-2 bg-stone-50 border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500/20">
                <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5 pointer-events-none"></i>
            </div>

            <div>
                <select name="role" class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl focus:outline-none font-semibold">
                    <option value="">All Roles (Semua Hak Akses)</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin (Administrator)</option>
                    <option value="staff" {{ request('role') === 'staff' ? 'selected' : '' }}>Staff (Operator)</option>
                    <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Customer (Shipper)</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-grow py-2 px-4 bg-terracotta-700 hover:bg-terracotta-800 text-white font-bold rounded-xl transition-colors">
                    Filter
                </button>
                @if (request()->hasAny(['search', 'role']))
                <a href="{{ route('users.index') }}" class="p-2 text-stone-500 hover:text-stone-900 bg-stone-100 rounded-xl">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-200 text-stone-600 font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">User Details</th>
                        <th class="py-3 px-4">Email Address</th>
                        <th class="py-3 px-4">Assigned Role</th>
                        <th class="py-3 px-4">Change Role</th>
                        <th class="py-3 px-4 text-center">Owned Consignments</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-medium">
                    @forelse ($users as $u)
                    <tr class="hover:bg-warm-50/70 transition-colors">
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-stone-900">{{ $u->name }}</div>
                            <div class="text-[10px] text-stone-500">{{ $u->company_name ?? 'Individual' }} &bull; {{ $u->phone ?? '--' }}</div>
                        </td>
                        <td class="py-3.5 px-4 font-mono text-stone-700">
                            {{ $u->email }}
                        </td>
                        <td class="py-3.5 px-4">
                            @if ($u->role === 'admin')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-purple-100 text-purple-800 border border-purple-200">
                                <i data-lucide="shield-check" class="w-3 h-3"></i>
                                Administrator
                            </span>
                            @elseif ($u->role === 'staff')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-blue-100 text-blue-800 border border-blue-200">
                                <i data-lucide="wrench" class="w-3 h-3"></i>
                                Logistics Staff
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">
                                <i data-lucide="user" class="w-3 h-3"></i>
                                Customer
                            </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <form action="{{ route('users.updateRole', $u->id) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="role" class="px-2 py-1 text-xs bg-stone-50 border border-stone-300 rounded-lg font-semibold focus:outline-none">
                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="staff" {{ $u->role === 'staff' ? 'selected' : '' }}>Staff</option>
                                    <option value="customer" {{ $u->role === 'customer' ? 'selected' : '' }}>Customer</option>
                                </select>
                                <button type="submit" class="px-2.5 py-1 text-[11px] font-bold bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-lg transition-colors">
                                    Update
                                </button>
                            </form>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-stone-100 text-stone-700">
                                {{ $u->shipments_count }} shipments
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            @if ($u->id !== Auth::id())
                            <form action="{{ route('users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Delete user {{ $u->name }}?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-stone-400 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors" title="Delete User">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                            @else
                            <span class="text-[10px] text-stone-400 italic">Current Session</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-stone-400">No users found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
        <div class="p-4 border-t border-stone-200">
            {{ $users->links() }}
        </div>
        @endif
    </div>

</div>

<!-- Modal Add User -->
<div id="modal-add-user" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm hidden p-4">
    <div class="bg-white rounded-2xl border border-stone-200 shadow-xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
            <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                <i data-lucide="user-plus" class="w-5 h-5 text-terracotta-700"></i>
                Create User &amp; Assign Role
            </h3>
            <button type="button" onclick="document.getElementById('modal-add-user').classList.add('hidden')" class="p-1 text-stone-400 hover:text-stone-700 rounded-lg">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('users.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Full Name</label>
                <input type="text" name="name" required placeholder="e.g. Hendra Pratama"
                    class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Email Address</label>
                    <input type="email" name="email" required placeholder="hendra@domain.com"
                        class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Assigned Role</label>
                    <select name="role" required class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl font-bold">
                        <option value="customer" selected>Customer (Client Shipper)</option>
                        <option value="staff">Staff (Logistics Operator)</option>
                        <option value="admin">Administrator (Full Access)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Company / Organization</label>
                    <input type="text" name="company_name" placeholder="PT Maju Bersama"
                        class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Phone Number</label>
                    <input type="text" name="phone" placeholder="+62 812-3456-7890"
                        class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl font-mono">
                </div>
            </div>

            <div>
                <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Temporary Password</label>
                <input type="password" name="password" required placeholder="Minimum 6 characters"
                    class="w-full px-3 py-2 bg-stone-50 border border-stone-300 rounded-xl font-mono">
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-stone-100">
                <button type="button" onclick="document.getElementById('modal-add-user').classList.add('hidden')" class="px-4 py-2 font-bold text-stone-600 hover:text-stone-900">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-terracotta-700 hover:bg-terracotta-800 text-white font-bold rounded-xl transition-colors">
                    Save User
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
