@extends('layouts.app')

@section('title', 'Pengaturan Akun')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-stone-200">
        <div>
            <h1 class="text-2xl font-extrabold text-stone-900 tracking-tight flex items-center gap-2">
                <i class="bi bi-person-gear text-terracotta-700"></i>
                Pengaturan Akun &amp; Profil
            </h1>
            <p class="text-xs text-stone-500 mt-1">Perbarui informasi data pribadi, identitas perusahaan, dan kata sandi akun Anda.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider
                {{ Auth::user()->isAdmin() ? 'bg-purple-100 text-purple-800 border border-purple-200' : (Auth::user()->isStaff() ? 'bg-blue-100 text-blue-800 border border-blue-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200') }}">
                <i class="bi {{ Auth::user()->isAdmin() ? 'bi-shield-check' : (Auth::user()->isStaff() ? 'bi-tools' : 'bi-person') }} mr-1.5"></i>
                Peran: {{ strtoupper(Auth::user()->role) }}
            </span>
        </div>
    </div>

    <!-- Profile Form -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <form action="{{ route('profile.update') }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <!-- Section 1: Informasi Dasar -->
            <div>
                <h3 class="text-sm font-bold text-stone-900 flex items-center gap-2 mb-4 pb-2 border-b border-stone-100">
                    <i class="bi bi-person-badge text-stone-500"></i>
                    Informasi Data Pengguna
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-xs font-bold text-stone-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                            class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-600 transition-all font-medium">
                        @error('name')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-stone-700 mb-1.5">Alamat Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                            class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-600 transition-all font-medium">
                        @error('email')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold text-stone-700 mb-1.5">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" placeholder="+62 812-3456-7890"
                            class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-600 transition-all font-medium">
                        @error('phone')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="company_name" class="block text-xs font-bold text-stone-700 mb-1.5">Nama Perusahaan / Institusi</label>
                        <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $user->company_name) }}" placeholder="PT Logistik Multimoda Indonesia"
                            class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-600 transition-all font-medium">
                        @error('company_name')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section 2: Keamanan / Ganti Password -->
            <div class="pt-4 border-t border-stone-100">
                <h3 class="text-sm font-bold text-stone-900 flex items-center gap-2 mb-2">
                    <i class="bi bi-shield-lock text-stone-500"></i>
                    Keamanan &amp; Kata Sandi
                </h3>
                <p class="text-[11px] text-stone-500 mb-4">Kosongkan kolom password di bawah ini jika Anda tidak ingin mengganti kata sandi.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label for="current_password" class="block text-xs font-bold text-stone-700 mb-1.5">Kata Sandi Saat Ini</label>
                        <input type="password" name="current_password" id="current_password" autocomplete="current-password"
                            placeholder="Masukkan kata sandi lama Anda"
                            class="w-full sm:w-1/2 px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-600 transition-all">
                        @error('current_password')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password" class="block text-xs font-bold text-stone-700 mb-1.5">Kata Sandi Baru</label>
                        <input type="password" name="new_password" id="new_password" autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-600 transition-all">
                        @error('new_password')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password_confirmation" class="block text-xs font-bold text-stone-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" autocomplete="new-password"
                            placeholder="Ketik ulang kata sandi baru"
                            class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-600 transition-all">
                    </div>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="pt-5 border-t border-stone-100 flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="px-4 py-2.5 text-xs font-bold text-stone-600 hover:text-stone-900 bg-stone-100 hover:bg-stone-200 rounded-xl transition-colors">
                    <i class="bi bi-arrow-left mr-1"></i> Kembali ke Dashboard
                </a>
                <button type="submit" class="px-5 py-2.5 text-xs font-bold text-white bg-terracotta-700 hover:bg-terracotta-800 rounded-xl shadow-sm shadow-terracotta-700/20 transition-all flex items-center gap-2">
                    <i class="bi bi-check2-circle"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

