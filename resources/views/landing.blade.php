@extends('layouts.app')

@section('title', 'Platform Visibilitas Pengiriman Global')

@push('styles')
<style>
    /* Full bleed Lottie background, 100% width and height, no side gaps */
    #hero-lottie-bg {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        width: 100% !important;
        height: 100% !important;
        overflow: hidden;
        pointer-events: none;
        z-index: 0;
    }
    #hero-lottie-bg svg {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        display: block !important;
        object-fit: cover !important;
        transform: scale(1.05) !important;
        transform-origin: center center !important;
    }
</style>
@endpush

@section('content')
<div class="w-full">

    <!-- ========================================== -->
    <!-- 1. HERO SECTION WITH FULL LOTTIE BACKGROUND -->
    <!-- ========================================== -->
    <section class="w-full relative min-h-[580px] lg:min-h-[640px] flex items-center justify-center overflow-hidden bg-[#FAF8F5] border-b border-stone-200/90 shadow-sm">
        
        <!-- Lottie Animation Full Background (100% Edge-to-Edge Cover, NOT hidden, fully vibrant) -->
        <div id="hero-lottie-bg" class="absolute inset-0 w-full h-full pointer-events-none overflow-hidden z-0"></div>

        <!-- Subtle ambient bottom fade to smoothly transition into next section -->
        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#FAF8F5] to-transparent pointer-events-none z-[1]"></div>

        <!-- Centered Hero Content (Positioned Dead Center) -->
        <div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 relative z-10 text-center flex flex-col items-center justify-center space-y-7">
            <!-- Badge Pill -->
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/95 backdrop-blur-sm border border-stone-200/90 shadow-sm text-xs font-bold text-stone-800">
                <span class="w-2 h-2 rounded-full bg-terracotta-600 animate-pulse"></span>
                <span>CargoTrace &bull; Global Supply Chain &amp; Logistics Visibility</span>
            </div>

            <!-- Main Heading -->
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-stone-900 tracking-tight leading-tight max-w-3xl drop-shadow-sm">
                Orkestrasi Pengiriman <br>
                <span class="bg-gradient-to-r from-terracotta-700 via-orange-600 to-amber-700 bg-clip-text text-transparent">
                    Udara, Laut, dan Darat
                </span>
            </h1>

            <!-- Subtitle -->
            <p class="text-sm sm:text-base text-stone-800 leading-relaxed font-semibold max-w-2xl mx-auto bg-white/85 backdrop-blur-sm px-6 py-3 rounded-2xl border border-stone-200/80 shadow-sm">
                Sistem orkestrasi rantai pasok logistik modern untuk pengelolaan pergerakan kargo domestik dan lintas benua secara transparan, akurat, dan terintegrasi.
            </p>

            <!-- Call To Action (Jelajahi) -->
            <div class="pt-2 flex items-center justify-center">
                <a href="#koridor" class="inline-flex items-center gap-2.5 px-9 py-4 rounded-xl bg-terracotta-700 hover:bg-terracotta-800 text-white font-extrabold text-xs sm:text-sm shadow-xl shadow-terracotta-700/30 transition-all group hover:scale-105">
                    <span>Jelajahi Platform</span>
                    <i class="bi bi-arrow-down-circle text-base group-hover:translate-y-0.5 transition-transform"></i>
                </a>
            </div>

            <!-- Highlights Corridor Badges -->
            <div class="pt-4 flex flex-wrap items-center justify-center gap-2.5 text-stone-800 text-xs">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white/95 backdrop-blur-sm border border-stone-200 shadow-sm font-bold">
                    <i class="bi bi-airplane-engines-fill text-sky-600"></i> Udara (Bandara)
                </span>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white/95 backdrop-blur-sm border border-stone-200 shadow-sm font-bold">
                    <i class="bi bi-water text-blue-600"></i> Laut (Pelabuhan)
                </span>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white/95 backdrop-blur-sm border border-stone-200 shadow-sm font-bold">
                    <i class="bi bi-truck-front-fill text-amber-600"></i> Darat (Dry Port)
                </span>
            </div>
        </div>
    </section>

    <!-- Content Sections Wrapped Inside Standard Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-20">

        <!-- ========================================== -->
        <!-- 2. THREE MULTIMODAL CORRIDORS              -->
        <!-- ========================================== -->
        <div id="koridor" class="scroll-mt-20">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-extrabold uppercase tracking-wider text-terracotta-700 bg-terracotta-50 px-3.5 py-1.5 rounded-full border border-terracotta-200">
                    Koridor Pengiriman Multimoda
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-3 tracking-tight">
                    Jangkauan Logistik Domestik &amp; Antar-Negara
                </h2>
                <p class="text-xs sm:text-sm text-stone-500 mt-2">
                    CargoTrace menghubungkan 3 koridor transportasi utama dengan protokol operasional standar internasional.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- AIR CORRIDOR -->
                <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                        <i class="bi bi-airplane-engines-fill"></i>
                    </div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded bg-sky-50 text-sky-700 border border-sky-200">Mode AIR</span>
                        <span class="text-xs text-stone-400 font-medium">Jalur Udara</span>
                    </div>
                    <h3 class="text-base font-extrabold text-stone-900 mb-2">Kargo Udara Cepat (Bandara)</h3>
                    <p class="text-xs text-stone-600 leading-relaxed mb-4">
                        Penerbangan terjadwal antara bandara utama (CGK, Changi SIN, Kualanamu KNO) untuk kargo bernilai tinggi dengan dokumen elektronik <b>e-Air Waybill (e-AWB)</b>.
                    </p>
                    <div class="pt-4 border-t border-stone-100 text-[11px] text-stone-500 space-y-1">
                        <div class="flex items-center gap-1.5"><i class="bi bi-check-circle-fill text-sky-600 text-xs"></i> <span>Transit cepat: 6–24 Jam</span></div>
                        <div class="flex items-center gap-1.5"><i class="bi bi-check-circle-fill text-sky-600 text-xs"></i> <span>Operator: Garuda Cargo, Singapore Airlines</span></div>
                    </div>
                </div>

                <!-- SEA CORRIDOR -->
                <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                        <i class="bi bi-water"></i>
                    </div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200">Mode SEA</span>
                        <span class="text-xs text-stone-400 font-medium">Jalur Laut</span>
                    </div>
                    <h3 class="text-base font-extrabold text-stone-900 mb-2">Kontainer Maritim (Pelabuhan)</h3>
                    <p class="text-xs text-stone-600 leading-relaxed mb-4">
                        Pengapalan kontainer FCL &amp; LCL lintas samudra melalui Pelabuhan Tanjung Priok, Port of Singapore, Tanjung Perak, lengkap dengan <b>Ocean Bill of Lading</b>.
                    </p>
                    <div class="pt-4 border-t border-stone-100 text-[11px] text-stone-500 space-y-1">
                        <div class="flex items-center gap-1.5"><i class="bi bi-check-circle-fill text-blue-600 text-xs"></i> <span>Kapasitas besar: 500+ Tonase</span></div>
                        <div class="flex items-center gap-1.5"><i class="bi bi-check-circle-fill text-blue-600 text-xs"></i> <span>Operator: Maersk Line, Samudera Indonesia</span></div>
                    </div>
                </div>

                <!-- LAND CORRIDOR -->
                <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                        <i class="bi bi-truck-front-fill"></i>
                    </div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200">Mode LAND</span>
                        <span class="text-xs text-stone-400 font-medium">Jalur Darat</span>
                    </div>
                    <h3 class="text-base font-extrabold text-stone-900 mb-2">Intermoda Darat &amp; Dry Port</h3>
                    <p class="text-xs text-stone-600 leading-relaxed mb-4">
                        Armada truk logistik dan kereta kargo terintegrasi menghubungkan hub pedalaman seperti Cikarang Dry Port, Hub Cakung, dan Trans-Jawa Koridor.
                    </p>
                    <div class="pt-4 border-t border-stone-100 text-[11px] text-stone-500 space-y-1">
                        <div class="flex items-center gap-1.5"><i class="bi bi-check-circle-fill text-amber-600 text-xs"></i> <span>Jangkauan intermodal point-to-point</span></div>
                        <div class="flex items-center gap-1.5"><i class="bi bi-check-circle-fill text-amber-600 text-xs"></i> <span>Operator: KAI Logistik, JNE Trucking</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- 3. PLATFORM CORE CAPABILITIES              -->
        <!-- ========================================== -->
        <div class="bg-white rounded-3xl border border-stone-200 p-8 sm:p-12 shadow-sm">
            <div class="max-w-2xl mb-8">
                <span class="text-xs font-extrabold uppercase tracking-wider text-terracotta-700">Fitur Unggulan Sistem</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-2 tracking-tight">Teknologi Pelacakan Cerdas</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200/80">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-lg mb-3">
                        <i class="bi bi-map-fill"></i>
                    </div>
                    <h4 class="text-sm font-bold text-stone-900 mb-1">OpenStreetMap Global</h4>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Visualisasi peta geospasial bersih tanpa watermark untuk merender koordinat origin, destination, dan rute perjalanan kargo.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200/80">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-800 flex items-center justify-center text-lg mb-3">
                        <i class="bi bi-cloud-sun-fill"></i>
                    </div>
                    <h4 class="text-sm font-bold text-stone-900 mb-1">Live Open-Meteo API</h4>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Deteksi kondisi cuaca, temperatur per jam, dan kecepatan angin real-time di posisi koordinat kargo untuk mitigasi risiko.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200/80">
                    <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-800 flex items-center justify-center text-lg mb-3">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <h4 class="text-sm font-bold text-stone-900 mb-1">ETA Delay Severity</h4>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Kalkulasi otomatis deviasi kedatangan barang dengan klasifikasi keparahan keterlambatan: Low, Medium, hingga Critical.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200/80">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-lg mb-3">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <h4 class="text-sm font-bold text-stone-900 mb-1">Multi-Currency Valuation</h4>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Dukungan konversi nilai pabean fleksibel dalam mata uang USD, IDR, SGD, EUR, dan MYR secara instan.
                    </p>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- 4. ROLE-BASED ACCESS & CTA BANNER          -->
        <!-- ========================================== -->
        <div class="bg-gradient-to-r from-stone-900 via-stone-800 to-terracotta-900 rounded-3xl p-8 sm:p-12 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="space-y-3 max-w-xl">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/10 text-orange-200 text-[11px] font-bold">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span>Role-Based Access Control (Admin, Staff, Customer)</span>
                </div>
                <h3 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                    Mulai Kelola Pengiriman Logistik Anda
                </h3>
                <p class="text-xs sm:text-sm text-stone-300 leading-relaxed">
                    Akses portal operasional CargoTrace untuk memantau pergerakan multimoda, menerbitkan surat jalan kargo, dan mengelola inventaris rantai pasok.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                @auth
                <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-terracotta-600 hover:bg-terracotta-500 text-white font-extrabold text-xs text-center shadow-lg transition-all flex items-center justify-center gap-2">
                    <i class="bi bi-speedometer2"></i>
                    Buka Dashboard
                </a>
                @else
                <a href="{{ route('login') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-terracotta-600 hover:bg-terracotta-500 text-white font-extrabold text-xs text-center shadow-lg transition-all flex items-center justify-center gap-2">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Masuk Sekarang
                </a>
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs text-center border border-white/20 transition-all flex items-center justify-center gap-2">
                    <i class="bi bi-person-plus"></i>
                    Daftar Akun
                </a>
                @endauth
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script src="/js/lottie.min.js" onerror="this.onerror=null;this.src='https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.12.2/lottie.min.js';"></script>
<script>
    (function() {
        function initHeroLottie() {
            var container = document.getElementById('hero-lottie-bg');
            if (!container) return;
            if (typeof lottie !== 'undefined') {
                container.innerHTML = '';
                lottie.loadAnimation({
                    container: container,
                    renderer: 'svg',
                    loop: true,
                    autoplay: true,
                    path: '/animations/supply-chain.json',
                    rendererSettings: {
                        preserveAspectRatio: 'xMidYMid slice',
                        clearCanvas: false,
                        progressiveLoad: true
                    }
                });
            } else {
                setTimeout(initHeroLottie, 50);
            }
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initHeroLottie);
        } else {
            initHeroLottie();
        }
    })();
</script>
@endpush
