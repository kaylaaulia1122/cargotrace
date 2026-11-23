<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'CargoTrace') | Global Shipment Visibility & Tracking Platform</title>

    <!-- Google Fonts (Inter & Plus Jakarta Sans & JetBrains Mono) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Tailwind CSS (CDN for guaranteed portability across examiner environments) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        warm: {
                            50: '#FAF8F5',
                            100: '#F5F0E8',
                            200: '#EAE1D2',
                            300: '#DDD0BA',
                            400: '#CBB797',
                            500: '#B59C73',
                            900: '#1C1917',
                        },
                        terracotta: {
                            50: '#FFF7ED',
                            100: '#FFEDD5',
                            200: '#FED7AA',
                            300: '#FDBA74',
                            400: '#FB923C',
                            500: '#F97316',
                            600: '#EA580C',
                            700: '#C2410C', // Primary Burnt Orange
                            800: '#9A3412',
                            900: '#7C2D12',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Leaflet.js CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            background-color: #FAF8F5;
            color: #1C1917;
        }
        .leaflet-container {
            font-family: 'Plus Jakarta Sans', sans-serif;
            border-radius: 0.75rem;
            z-index: 10;
        }
        .leaflet-control-attribution {
            display: none !important;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #FAF8F5;
        }
        ::-webkit-scrollbar-thumb {
            background: #D6D3D1;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #A8A29E;
        }
        .hub-marker {
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9999px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.25), 0 2px 4px -2px rgba(0, 0, 0, 0.2);
            border: 2.5px solid #FFFFFF;
            font-weight: 800;
            color: #FFFFFF;
            transition: transform 0.15s ease-in-out;
        }
        .hub-marker:hover {
            transform: scale(1.18);
            z-index: 99999 !important;
        }
        .hub-marker-air {
            background: linear-gradient(135deg, #0284C7, #0369A1);
        }
        .hub-marker-sea {
            background: linear-gradient(135deg, #1E40AF, #1E3A8A);
        }
        .hub-marker-land {
            background: linear-gradient(135deg, #C2410C, #9A3412);
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-full flex flex-col font-sans antialiased text-stone-900 bg-[#FAF8F5]">

    @auth
    <!-- ========================================== -->
    <!-- SIDEBAR FOR DESKTOP (STATIC FIXED)         -->
    <!-- ========================================== -->
    <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 z-50 bg-white border-r border-stone-200">
        <!-- Brand Header -->
        <div class="h-16 flex items-center px-5 border-b border-stone-200 bg-white">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-terracotta-600 to-terracotta-800 flex items-center justify-center text-white shadow-md shadow-terracotta-700/20 group-hover:scale-105 transition-transform">
                    <i class="bi bi-box-seam-fill text-lg"></i>
                </div>
                <div>
                    <div class="text-base font-extrabold tracking-tight text-stone-900 flex items-center gap-1">
                        Cargo<span class="text-terracotta-700">Trace</span>
                        <span class="text-[9px] uppercase font-bold tracking-wider px-1 py-0.5 rounded bg-stone-100 text-stone-600 border border-stone-200">Multi</span>
                    </div>
                    <div class="text-[10px] text-stone-500 font-medium -mt-0.5">Visibility &amp; Tracking</div>
                </div>
            </a>
        </div>

        <!-- Sidebar Navigation -->
        <div class="flex-1 overflow-y-auto px-3.5 py-4 space-y-6">
            <!-- Nav Group: Utama -->
            <div>
                <span class="px-2.5 text-[10px] font-extrabold uppercase tracking-wider text-stone-400 block mb-1.5">Navigasi Utama</span>
                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('dashboard') ? 'bg-terracotta-50 text-terracotta-700 shadow-sm border border-terracotta-200/60' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">
                        <i class="bi bi-speedometer2 text-base {{ request()->routeIs('dashboard') ? 'text-terracotta-700' : 'text-stone-400' }}"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('shipments.index') }}"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('shipments.*') ? 'bg-terracotta-50 text-terracotta-700 shadow-sm border border-terracotta-200/60' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">
                        <i class="bi bi-boxes text-base {{ request()->routeIs('shipments.*') ? 'text-terracotta-700' : 'text-stone-400' }}"></i>
                        <span>Pengiriman (Shipments)</span>
                    </a>

                    <a href="{{ route('notifications.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('notifications.*') ? 'bg-terracotta-50 text-terracotta-700 shadow-sm border border-terracotta-200/60' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">
                        <span class="flex items-center gap-2.5">
                            <i class="bi bi-bell-fill text-base {{ request()->routeIs('notifications.*') ? 'text-terracotta-700' : 'text-stone-400' }}"></i>
                            <span>Notifikasi</span>
                        </span>
                        @if(($unreadNotificationsCount ?? 0) > 0)
                        <span class="px-1.5 py-0.5 text-[10px] font-extrabold rounded-full bg-red-600 text-white animate-pulse">
                            {{ $unreadNotificationsCount }}
                        </span>
                        @endif
                    </a>
                </nav>
            </div>

            @if (Auth::user()->isAdmin() || Auth::user()->isStaff())
            <!-- Nav Group: Master Multimoda -->
            <div>
                <span class="px-2.5 text-[10px] font-extrabold uppercase tracking-wider text-stone-400 block mb-1.5">Master Multimoda</span>
                <nav class="space-y-1">
                    <a href="{{ route('locations.index') }}"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('locations.*') ? 'bg-terracotta-50 text-terracotta-700 shadow-sm border border-terracotta-200/60' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">
                        <i class="bi bi-geo-alt-fill text-base {{ request()->routeIs('locations.*') ? 'text-terracotta-700' : 'text-stone-400' }}"></i>
                        <span>Hubs (Bandara / Pelabuhan)</span>
                    </a>

                    <a href="{{ route('carriers.index') }}"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('carriers.*') ? 'bg-terracotta-50 text-terracotta-700 shadow-sm border border-terracotta-200/60' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">
                        <i class="bi bi-truck text-base {{ request()->routeIs('carriers.*') ? 'text-terracotta-700' : 'text-stone-400' }}"></i>
                        <span>Carriers (Kurir &amp; Armada)</span>
                    </a>
                </nav>
            </div>
            @endif

            @if (Auth::user()->isAdmin())
            <!-- Nav Group: Administrasi Sistem -->
            <div>
                <span class="px-2.5 text-[10px] font-extrabold uppercase tracking-wider text-stone-400 block mb-1.5">Administrasi Sistem</span>
                <nav class="space-y-1">
                    <a href="{{ route('users.index') }}"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('users.*') ? 'bg-terracotta-50 text-terracotta-700 shadow-sm border border-terracotta-200/60' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">
                        <i class="bi bi-people-fill text-base {{ request()->routeIs('users.*') ? 'text-terracotta-700' : 'text-stone-400' }}"></i>
                        <span>Kelola Pengguna (Users)</span>
                    </a>

                    <a href="{{ route('audit-logs.index') }}"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('audit-logs.*') ? 'bg-terracotta-50 text-terracotta-700 shadow-sm border border-terracotta-200/60' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">
                        <i class="bi bi-shield-check text-base {{ request()->routeIs('audit-logs.*') ? 'text-terracotta-700' : 'text-stone-400' }}"></i>
                        <span>Audit Log Aktivitas</span>
                    </a>
                </nav>
            </div>
            @endif

            <!-- Nav Group: Layanan Eksternal -->
            <div>
                <span class="px-2.5 text-[10px] font-extrabold uppercase tracking-wider text-stone-400 block mb-1.5">Layanan Eksternal</span>
                <nav class="space-y-1">
                    <a href="{{ route('tracking.public') }}" target="_blank"
                        class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold text-stone-600 hover:text-stone-900 hover:bg-stone-100 transition-all">
                        <span class="flex items-center gap-2.5">
                            <i class="bi bi-broadcast-pin text-base text-stone-400"></i>
                            <span>Public Tracking</span>
                        </span>
                        <i class="bi bi-box-arrow-up-right text-[11px] text-stone-400"></i>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Sidebar Footer: User Card, Account Settings, & Logout -->
        <div class="p-3 border-t border-stone-200 bg-stone-50/60 space-y-2">
            <!-- User Info Pill -->
            <div class="flex items-center justify-between p-2 rounded-xl bg-white border border-stone-200 shadow-sm">
                <div class="flex items-center gap-2.5 truncate">
                    <div class="w-8 h-8 rounded-lg bg-terracotta-100 text-terracotta-800 font-extrabold flex items-center justify-center text-xs flex-shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="truncate">
                        <div class="text-xs font-bold text-stone-900 leading-tight truncate">{{ Auth::user()->name }}</div>
                        <span class="inline-flex items-center text-[9px] font-bold uppercase tracking-wider px-1.5 py-0.2 rounded mt-0.5
                            {{ Auth::user()->isAdmin() ? 'bg-purple-100 text-purple-800' : (Auth::user()->isStaff() ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800') }}">
                            {{ Auth::user()->role }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Profile & Logout Action Buttons -->
            <div class="grid grid-cols-2 gap-1.5">
                <a href="{{ route('profile.edit') }}"
                    class="flex items-center justify-center gap-1.5 px-2.5 py-2 text-[11px] font-bold rounded-lg text-stone-700 bg-white hover:bg-stone-100 border border-stone-200 transition-colors {{ request()->routeIs('profile.*') ? 'ring-2 ring-terracotta-500/30 font-extrabold text-terracotta-700' : '' }}"
                    title="Pengaturan Akun">
                    <i class="bi bi-gear-fill"></i>
                    <span>Pengaturan</span>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-1.5 px-2.5 py-2 text-[11px] font-bold rounded-lg text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 transition-colors"
                        title="Keluar Akun">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- ========================================== -->
    <!-- MOBILE SIDEBAR DRAWER (SLIDE-OVER OVERLAY) -->
    <!-- ========================================== -->
    <div id="sidebar-backdrop" class="fixed inset-0 z-50 bg-stone-900/60 backdrop-blur-sm hidden transition-opacity duration-300"></div>

    <aside id="mobile-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-stone-200 transform -translate-x-full transition-transform duration-300 ease-in-out flex flex-col lg:hidden">
        <!-- Mobile Drawer Header -->
        <div class="h-16 flex items-center justify-between px-5 border-b border-stone-200">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-terracotta-600 to-terracotta-800 flex items-center justify-center text-white">
                    <i class="bi bi-box-seam-fill text-sm"></i>
                </div>
                <div class="text-base font-extrabold text-stone-900">
                    Cargo<span class="text-terracotta-700">Trace</span>
                </div>
            </a>
            <button id="sidebar-close-btn" class="p-2 text-stone-400 hover:text-stone-700 hover:bg-stone-100 rounded-lg transition-colors">
                <i class="bi bi-x-lg text-lg"></i>
            </button>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div class="flex-1 overflow-y-auto px-4 py-4 space-y-6">
            <!-- Nav Group: Utama -->
            <div>
                <span class="px-2 text-[10px] font-extrabold uppercase tracking-wider text-stone-400 block mb-1.5">Navigasi Utama</span>
                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('dashboard') ? 'bg-terracotta-50 text-terracotta-700 border border-terracotta-200' : 'text-stone-700 hover:bg-stone-100' }}">
                        <i class="bi bi-speedometer2 text-base text-terracotta-700"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('shipments.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('shipments.*') ? 'bg-terracotta-50 text-terracotta-700 border border-terracotta-200' : 'text-stone-700 hover:bg-stone-100' }}">
                        <i class="bi bi-boxes text-base text-terracotta-700"></i>
                        <span>Pengiriman (Shipments)</span>
                    </a>
                    <a href="{{ route('notifications.index') }}"
                        class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('notifications.*') ? 'bg-terracotta-50 text-terracotta-700 border border-terracotta-200' : 'text-stone-700 hover:bg-stone-100' }}">
                        <span class="flex items-center gap-3">
                            <i class="bi bi-bell-fill text-base text-terracotta-700"></i>
                            <span>Notifikasi</span>
                        </span>
                        @if(($unreadNotificationsCount ?? 0) > 0)
                        <span class="px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-red-600 text-white animate-pulse">
                            {{ $unreadNotificationsCount }}
                        </span>
                        @endif
                    </a>
                </nav>
            </div>

            @if (Auth::user()->isAdmin() || Auth::user()->isStaff())
            <!-- Nav Group: Master Multimoda -->
            <div>
                <span class="px-2 text-[10px] font-extrabold uppercase tracking-wider text-stone-400 block mb-1.5">Master Multimoda</span>
                <nav class="space-y-1">
                    <a href="{{ route('locations.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('locations.*') ? 'bg-terracotta-50 text-terracotta-700 border border-terracotta-200' : 'text-stone-700 hover:bg-stone-100' }}">
                        <i class="bi bi-geo-alt-fill text-base text-terracotta-700"></i>
                        <span>Hubs (Bandara / Pelabuhan)</span>
                    </a>
                    <a href="{{ route('carriers.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('carriers.*') ? 'bg-terracotta-50 text-terracotta-700 border border-terracotta-200' : 'text-stone-700 hover:bg-stone-100' }}">
                        <i class="bi bi-truck text-base text-terracotta-700"></i>
                        <span>Carriers (Kurir &amp; Armada)</span>
                    </a>
                </nav>
            </div>
            @endif

            @if (Auth::user()->isAdmin())
            <!-- Nav Group: Administrasi Sistem -->
            <div>
                <span class="px-2 text-[10px] font-extrabold uppercase tracking-wider text-stone-400 block mb-1.5">Administrasi Sistem</span>
                <nav class="space-y-1">
                    <a href="{{ route('users.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('users.*') ? 'bg-terracotta-50 text-terracotta-700 border border-terracotta-200' : 'text-stone-700 hover:bg-stone-100' }}">
                        <i class="bi bi-people-fill text-base text-terracotta-700"></i>
                        <span>Kelola Pengguna (Users)</span>
                    </a>
                    <a href="{{ route('audit-logs.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('audit-logs.*') ? 'bg-terracotta-50 text-terracotta-700 border border-terracotta-200' : 'text-stone-700 hover:bg-stone-100' }}">
                        <i class="bi bi-shield-check text-base text-terracotta-700"></i>
                        <span>Audit Log Aktivitas</span>
                    </a>
                </nav>
            </div>
            @endif

            <!-- Nav Group: Layanan Publik & Pelacakan -->
            <div>
                <span class="px-2 text-[10px] font-extrabold uppercase tracking-wider text-stone-400 block mb-1.5">Layanan Eksternal</span>
                <nav class="space-y-1">
                    <a href="{{ route('tracking.public') }}" target="_blank"
                        class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold text-stone-700 hover:bg-stone-100">
                        <span class="flex items-center gap-3">
                            <i class="bi bi-broadcast-pin text-base text-stone-500"></i>
                            <span>Public Tracking</span>
                        </span>
                        <i class="bi bi-box-arrow-up-right text-xs text-stone-400"></i>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Mobile Drawer Bottom Actions -->
        <div class="p-4 border-t border-stone-200 bg-stone-50 space-y-2.5">
            <div class="p-2.5 bg-white rounded-xl border border-stone-200">
                <div class="text-xs font-bold text-stone-900">{{ Auth::user()->name }}</div>
                <div class="text-[10px] text-stone-500">{{ Auth::user()->email }}</div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('profile.edit') }}"
                    class="flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold rounded-lg text-stone-700 bg-white border border-stone-200">
                    <i class="bi bi-gear-fill"></i>
                    <span>Pengaturan</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold rounded-lg text-red-700 bg-red-50 border border-red-200">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>
    @endauth

    <!-- ========================================== -->
    <!-- MAIN CONTENT AREA (OFFSET BY SIDEBAR)      -->
    <!-- ========================================== -->
    <div class="{{ Auth::check() ? 'lg:pl-64' : '' }} flex flex-col flex-1 min-h-screen">

        <!-- Top Header Bar -->
        <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-stone-200 shadow-sm">
            <div class="px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Left: Hamburger button for Mobile (auth) or Brand (guest) -->
                    <div class="flex items-center space-x-3">
                        @auth
                        <!-- Mobile Hamburger Button -->
                        <button id="sidebar-open-btn" class="lg:hidden p-2 text-stone-600 hover:text-stone-900 hover:bg-stone-100 rounded-xl transition-colors">
                            <i class="bi bi-list text-2xl"></i>
                        </button>
                        <div class="lg:hidden flex items-center space-x-2">
                            <div class="w-7 h-7 rounded-lg bg-terracotta-700 flex items-center justify-center text-white">
                                <i class="bi bi-box-seam-fill text-xs"></i>
                            </div>
                            <span class="text-sm font-extrabold tracking-tight">Cargo<span class="text-terracotta-700">Trace</span></span>
                        </div>
                        <div class="hidden lg:flex items-center text-xs text-stone-500 font-medium space-x-2">
                            <span class="font-bold text-stone-800">@yield('title', 'Dashboard')</span>
                            <span>&bull;</span>
                            <span>Cargo Visibility Network</span>
                        </div>
                        @else
                        <!-- Guest Brand Logo -->
                        <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-terracotta-600 to-terracotta-800 flex items-center justify-center text-white shadow-md shadow-terracotta-700/20 group-hover:scale-105 transition-transform">
                                <i class="bi bi-box-seam-fill text-base"></i>
                            </div>
                            <div>
                                <div class="text-base font-extrabold tracking-tight text-stone-900 flex items-center gap-1.5">
                                    Cargo<span class="text-terracotta-700">Trace</span>
                                    <span class="text-[9px] uppercase font-bold tracking-wider px-1.5 py-0.5 rounded bg-stone-100 text-stone-600 border border-stone-200">Global</span>
                                </div>
                                <div class="text-[10px] text-stone-500 font-medium -mt-1 hidden sm:block">Udara &bull; Laut &bull; Darat Visibility</div>
                            </div>
                        </a>
                        @endauth
                    </div>

                    <!-- Right Controls (Search, Currency, User Profile/Auth) -->
                    <div class="flex items-center space-x-3">
                        @if(!request()->routeIs(['home', 'login', 'register']))
                        <!-- Quick Track Search -->
                        <form action="{{ route('tracking.public') }}" method="GET" class="hidden sm:flex items-center relative">
                            <input type="text" name="tracking_number" placeholder="Quick Track #..." value="{{ request('tracking_number') }}"
                                class="w-36 focus:w-56 pl-8 pr-3 py-1.5 text-xs font-mono bg-stone-50 border border-stone-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-terracotta-500/20 focus:border-terracotta-600 transition-all">
                            <i class="bi bi-search text-xs text-stone-400 absolute left-2.5 top-2.5 pointer-events-none"></i>
                        </form>

                        <!-- Multi-Currency Selector Form (All Currencies from API) -->
                        <form action="{{ route('currency.switch') }}" method="POST" class="inline-flex items-center">
                            @csrf
                            <div class="relative flex items-center">
                                <span class="text-[10px] font-bold text-stone-400 mr-1.5 hidden md:inline font-mono">VAL:</span>
                                @php
                                    $allCurrencies = app(\App\Services\CurrencyService::class)->getSupportedCurrencies();
                                    $activeCur = session('active_currency', 'USD');
                                @endphp
                                <select name="currency" onchange="this.form.submit()"
                                    class="text-xs font-mono font-bold bg-stone-100 hover:bg-stone-200 border border-stone-200 text-stone-800 rounded-lg px-2 py-1 cursor-pointer focus:outline-none focus:ring-1 focus:ring-terracotta-500 transition-colors max-w-[130px] sm:max-w-none">
                                    @foreach($allCurrencies as $cCode => $cInfo)
                                    <option value="{{ $cCode }}" {{ $activeCur === $cCode ? 'selected' : '' }}>
                                        {{ $cCode }} ({{ $cInfo['symbol'] }}) &bull; {{ $cInfo['name'] }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                        @endif

                        @auth
                        <!-- Interactive Notification Center Bell & Dropdown -->
                        <div class="relative" id="notification-dropdown-wrapper">
                            <button id="notification-bell-btn" type="button"
                                class="relative p-2 text-stone-600 hover:text-stone-900 hover:bg-stone-100 rounded-xl transition-colors focus:outline-none"
                                title="Pusat Notifikasi">
                                <i class="bi bi-bell-fill text-lg"></i>
                                @if(($unreadNotificationsCount ?? 0) > 0)
                                <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-600 text-[9px] font-black text-white shadow-sm ring-2 ring-white animate-pulse">
                                    {{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}
                                </span>
                                @endif
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="notification-dropdown-menu"
                                class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-xl border border-stone-200 py-2 z-50 transition-all">
                                
                                <!-- Dropdown Header -->
                                <div class="px-4 py-2.5 border-b border-stone-100 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-extrabold text-stone-900">Notifikasi</span>
                                        <span class="text-[9px] font-bold px-2 py-0.5 rounded-full uppercase
                                            {{ Auth::user()->isAdmin() ? 'bg-purple-100 text-purple-800' : (Auth::user()->isStaff() ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800') }}">
                                            {{ Auth::user()->role }}
                                        </span>
                                    </div>
                                    @if(($unreadNotificationsCount ?? 0) > 0)
                                    <form action="{{ route('notifications.readAll') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-[11px] font-bold text-terracotta-700 hover:text-terracotta-800 hover:underline">
                                            Tandai Semua Dibaca
                                        </button>
                                    </form>
                                    @endif
                                </div>

                                <!-- Notification Items List -->
                                <div class="max-h-72 overflow-y-auto divide-y divide-stone-100">
                                    @forelse(($headerNotifications ?? []) as $notif)
                                    <div class="p-3 hover:bg-stone-50 transition-colors {{ !$notif->is_read ? 'bg-amber-50/40' : '' }}">
                                        <div class="flex items-start gap-2.5">
                                            <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5
                                                {{ $notif->type === 'danger' ? 'bg-red-100 text-red-700' : ($notif->type === 'warning' ? 'bg-amber-100 text-amber-700' : ($notif->type === 'success' ? 'bg-emerald-100 text-emerald-700' : 'bg-sky-100 text-sky-700')) }}">
                                                <i class="bi {{ $notif->type === 'danger' ? 'bi-exclamation-triangle-fill' : ($notif->type === 'warning' ? 'bi-exclamation-circle-fill' : ($notif->type === 'success' ? 'bi-check-circle-fill' : 'bi-info-circle-fill')) }} text-xs"></i>
                                            </div>
                                            <div class="flex-grow min-w-0">
                                                <div class="flex items-center justify-between gap-1">
                                                    <a href="{{ $notif->link_url ?? route('notifications.index') }}" class="text-xs font-bold text-stone-900 hover:text-terracotta-700 truncate">
                                                        {{ $notif->title }}
                                                    </a>
                                                    @if(!$notif->is_read)
                                                    <span class="w-2 h-2 rounded-full bg-terracotta-600 flex-shrink-0"></span>
                                                    @endif
                                                </div>
                                                <p class="text-[11px] text-stone-600 line-clamp-2 mt-0.5 leading-tight">
                                                    {{ $notif->message }}
                                                </p>
                                                <div class="text-[9px] text-stone-400 mt-1">
                                                    {{ $notif->created_at->diffForHumans() }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="py-6 text-center text-xs text-stone-400">
                                        <i class="bi bi-bell-slash text-2xl text-stone-300 block mb-1"></i>
                                        Belum ada notifikasi
                                    </div>
                                    @endforelse
                                </div>

                                <!-- Dropdown Footer -->
                                <div class="px-4 py-2 border-t border-stone-100 text-center bg-stone-50/70 rounded-b-2xl">
                                    <a href="{{ route('notifications.index') }}" class="text-xs font-bold text-terracotta-700 hover:text-terracotta-800">
                                        Buka Semua Notifikasi &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Desktop User Shortcut -->
                        <div class="hidden lg:flex items-center pl-3 border-l border-stone-200 gap-2">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 hover:opacity-80 transition-opacity" title="Buka Pengaturan Akun">
                                <div class="w-8 h-8 rounded-full bg-terracotta-700 text-white font-bold flex items-center justify-center text-xs shadow-sm">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div class="text-left">
                                    <div class="text-xs font-bold text-stone-800 leading-tight">{{ Auth::user()->name }}</div>
                                    <div class="text-[10px] text-terracotta-700 font-semibold uppercase">{{ Auth::user()->role }}</div>
                                </div>
                            </a>
                        </div>
                        @else
                        <!-- Guest Auth Links -->
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('login') }}" class="px-3.5 py-2 text-xs font-bold text-stone-700 hover:text-stone-900 hover:bg-stone-100 rounded-lg transition-colors">
                                Sign In
                            </a>
                            <a href="{{ route('register') }}" class="px-3.5 py-2 text-xs font-bold text-white bg-terracotta-700 hover:bg-terracotta-800 rounded-lg shadow-sm transition-colors">
                                Create Account
                            </a>
                        </div>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        @if (session('success') || session('warning') || session('error') || $errors->any())
        <!-- Flash Messages -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
            @if (session('success'))
            <div class="mb-4 flex items-center p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-900 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill text-lg text-emerald-600 mr-3 flex-shrink-0"></i>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
            @endif

            @if (session('warning'))
            <div class="mb-4 flex items-center p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-900 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill text-lg text-amber-600 mr-3 flex-shrink-0"></i>
                <span class="text-sm font-medium">{{ session('warning') }}</span>
            </div>
            @endif

            @if (session('error'))
            <div class="mb-4 flex items-center p-4 bg-red-50 border border-red-200 rounded-xl text-red-900 shadow-sm" role="alert">
                <i class="bi bi-x-circle-fill text-lg text-red-600 mr-3 flex-shrink-0"></i>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
            @endif

            @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl text-red-900 shadow-sm">
                <div class="flex items-center mb-2">
                    <i class="bi bi-exclamation-octagon-fill text-lg text-red-600 mr-2"></i>
                    <span class="text-sm font-bold">Harap periksa kesalahan pengisian berikut:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 text-red-800">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
        @endif

        <!-- Main Content Body -->
        <main class="flex-grow w-full {{ request()->routeIs('home') ? '' : 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6' }}">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="mt-auto bg-white border-t border-stone-200 py-6 text-stone-500 text-xs">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center space-x-2">
                    <span class="font-bold text-stone-800">CargoTrace</span>
                    <span>&bull;</span>
                    <span>Multimodal Visibility Platform (Udara, Laut, dan Darat)</span>
                </div>
                <div class="text-stone-400 text-[11px] text-center sm:text-right">
                    UAS Web Programming 2 &bull; OpenStreetMap &bull; Open-Meteo API &bull; 3 Roles (Admin, Staff, Customer)
                </div>
            </div>
        </footer>
    </div>

    <!-- Scripts -->
    <script>
        // Mobile Sidebar Toggle Handler
        const sidebarOpenBtn = document.getElementById('sidebar-open-btn');
        const sidebarCloseBtn = document.getElementById('sidebar-close-btn');
        const mobileSidebar = document.getElementById('mobile-sidebar');
        const sidebarBackdrop = document.getElementById('sidebar-backdrop');

        function openSidebar() {
            if (mobileSidebar && sidebarBackdrop) {
                sidebarBackdrop.classList.remove('hidden');
                setTimeout(() => {
                    sidebarBackdrop.classList.add('opacity-100');
                    mobileSidebar.classList.remove('-translate-x-full');
                }, 10);
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeSidebar() {
            if (mobileSidebar && sidebarBackdrop) {
                mobileSidebar.classList.add('-translate-x-full');
                sidebarBackdrop.classList.remove('opacity-100');
                setTimeout(() => {
                    sidebarBackdrop.classList.add('hidden');
                }, 300);
                document.body.classList.remove('overflow-hidden');
            }
        }

        if (sidebarOpenBtn) sidebarOpenBtn.addEventListener('click', openSidebar);
        if (sidebarCloseBtn) sidebarCloseBtn.addEventListener('click', closeSidebar);
        if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeSidebar();
        });

        // Notification Dropdown Toggle Handler
        const notifBellBtn = document.getElementById('notification-bell-btn');
        const notifDropdownMenu = document.getElementById('notification-dropdown-menu');

        if (notifBellBtn && notifDropdownMenu) {
            notifBellBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                notifDropdownMenu.classList.toggle('hidden');
            });

            document.addEventListener('click', function(e) {
                if (!notifDropdownMenu.contains(e.target) && e.target !== notifBellBtn) {
                    notifDropdownMenu.classList.add('hidden');
                }
            });
        }

        // Initialize Lucide Icons for legacy views
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
    @stack('scripts')
</body>
</html>
