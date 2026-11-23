@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
<div class="min-h-[75vh] flex flex-col justify-center py-8 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <div class="inline-flex w-14 h-14 rounded-2xl bg-gradient-to-br from-terracotta-600 to-terracotta-800 items-center justify-center text-white shadow-lg shadow-terracotta-700/25 mb-4">
            <i data-lucide="container" class="w-8 h-8"></i>
        </div>
        <h2 class="text-2xl font-extrabold tracking-tight text-stone-900">Sign in to CargoTrace</h2>
        <p class="mt-1.5 text-xs text-stone-500">Access your shipment dashboard, telemetry and audit logs</p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-6 shadow-sm border border-stone-200 rounded-2xl sm:px-10">
            <form class="space-y-4" action="{{ route('login') }}" method="POST">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Email address</label>
                    <div class="relative">
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email', 'admin@cargotrace.com') }}"
                            class="block w-full px-3.5 py-2.5 pl-10 text-sm bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700 transition-all text-stone-900 font-medium">
                        <i data-lucide="mail" class="w-4 h-4 text-stone-400 absolute left-3.5 top-3 pointer-events-none"></i>
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" autocomplete="current-password" required value="password"
                            class="block w-full px-3.5 py-2.5 pl-10 text-sm bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700 transition-all text-stone-900 font-mono">
                        <i data-lucide="lock" class="w-4 h-4 text-stone-400 absolute left-3.5 top-3 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center text-stone-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-terracotta-700 border-stone-300 focus:ring-terracotta-500">
                        <span class="ml-2 font-medium">Remember me</span>
                    </label>
                    <span class="text-stone-400 font-mono text-[11px]">Default: password</span>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center items-center py-2.5 px-4 rounded-xl text-sm font-bold text-white bg-terracotta-700 hover:bg-terracotta-800 shadow-md shadow-terracotta-700/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-terracotta-600 transition-colors">
                        Sign In
                        <i data-lucide="arrow-right" class="w-4 h-4 ml-2"></i>
                    </button>
                </div>
            </form>

            <!-- Quick Demo Accounts (UAS Examiner Shortcut) -->
            <div class="mt-6 pt-6 border-t border-stone-100">
                <div class="text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-2.5 text-center flex items-center justify-center gap-1.5">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-terracotta-600"></i>
                    Demo Accounts (1-Click Fill)
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="fillCredentials('admin@cargotrace.com')"
                        class="p-2 text-center border border-purple-200 bg-purple-50/70 hover:bg-purple-100 rounded-lg transition-colors">
                        <div class="text-xs font-bold text-purple-900">Admin</div>
                        <div class="text-[10px] text-purple-700">Full Access</div>
                    </button>
                    <button type="button" onclick="fillCredentials('staff@cargotrace.com')"
                        class="p-2 text-center border border-blue-200 bg-blue-50/70 hover:bg-blue-100 rounded-lg transition-colors">
                        <div class="text-xs font-bold text-blue-900">Staff</div>
                        <div class="text-[10px] text-blue-700">Operator</div>
                    </button>
                    <button type="button" onclick="fillCredentials('customer@cargotrace.com')"
                        class="p-2 text-center border border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100 rounded-lg transition-colors">
                        <div class="text-xs font-bold text-emerald-900">Customer</div>
                        <div class="text-[10px] text-emerald-700">Client Portal</div>
                    </button>
                </div>
            </div>

            <div class="mt-4 text-center text-xs text-stone-500">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-bold text-terracotta-700 hover:text-terracotta-800 underline">Register here</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function fillCredentials(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endpush
@endsection
