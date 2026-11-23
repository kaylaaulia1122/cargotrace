@extends('layouts.app')

@section('title', 'Register Customer Account')

@section('content')
<div class="min-h-[75vh] flex flex-col justify-center py-8 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <div class="inline-flex w-14 h-14 rounded-2xl bg-gradient-to-br from-terracotta-600 to-terracotta-800 items-center justify-center text-white shadow-lg shadow-terracotta-700/25 mb-4">
            <i data-lucide="user-plus" class="w-8 h-8"></i>
        </div>
        <h2 class="text-2xl font-extrabold tracking-tight text-stone-900">Create Customer Account</h2>
        <p class="mt-1.5 text-xs text-stone-500">Track and manage your company shipments globally</p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-6 shadow-sm border border-stone-200 rounded-2xl sm:px-10">
            <form class="space-y-4" action="{{ route('register') }}" method="POST">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Full Name</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                        class="block w-full px-3.5 py-2.5 text-sm bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700 transition-all text-stone-900">
                </div>

                <div>
                    <label for="company_name" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Company Name (Optional)</label>
                    <input id="company_name" name="company_name" type="text" value="{{ old('company_name') }}"
                        class="block w-full px-3.5 py-2.5 text-sm bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700 transition-all text-stone-900">
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                        class="block w-full px-3.5 py-2.5 text-sm bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700 transition-all text-stone-900">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Phone Number (Optional)</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}"
                        class="block w-full px-3.5 py-2.5 text-sm bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700 transition-all text-stone-900">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Password</label>
                    <input id="password" name="password" type="password" required
                        class="block w-full px-3.5 py-2.5 text-sm bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700 transition-all text-stone-900 font-mono">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        class="block w-full px-3.5 py-2.5 text-sm bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-700 transition-all text-stone-900 font-mono">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center items-center py-2.5 px-4 rounded-xl text-sm font-bold text-white bg-terracotta-700 hover:bg-terracotta-800 shadow-md shadow-terracotta-700/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-terracotta-600 transition-colors">
                        Create Account
                        <i data-lucide="check" class="w-4 h-4 ml-2"></i>
                    </button>
                </div>
            </form>

            <div class="mt-4 text-center text-xs text-stone-500">
                Already registered?
                <a href="{{ route('login') }}" class="font-bold text-terracotta-700 hover:text-terracotta-800 underline">Sign In</a>
            </div>
        </div>
    </div>
</div>
@endsection
