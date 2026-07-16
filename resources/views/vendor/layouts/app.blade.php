<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Vendor Panel') — JakBar Cafe Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kosmos: {
                            bg: '#F7EAD9',
                            sec: '#F0DCC8',
                            primary: '#E8935A',
                            dark: '#D07A42',
                            sage: '#7C8A5C',
                            brown: '#3A2A1D',
                            text: '#2A2119',
                            muted: '#7A6355',
                            border: 'rgba(42,33,25,0.10)'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif']
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F7EAD9; color: #2A2119; }
        .sidebar-link { transition: all 0.2s ease; border-left: 3px solid transparent; }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(232, 147, 90, 0.1);
            border-left-color: #E8935A;
            color: #F7EAD9;
        }
        .sidebar-link.active { background: rgba(232, 147, 90, 0.15); }
        .nav-badge { background: #E8935A; color: #fff; }
        .card-kosmos {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 16px rgba(42,33,25,0.06);
            border: 1px solid rgba(42,33,25,0.1);
        }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #D07A42; border-radius: 9999px; }

        /* Sidebar transition */
        #vendor-sidebar {
            transition: transform 0.3s ease;
        }
        #sidebar-overlay {
            transition: opacity 0.3s ease;
        }
    </style>
</head>
<body class="flex min-h-screen antialiased bg-kosmos-bg">

    <!-- Mobile Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden opacity-0 lg:hidden" onclick="closeSidebar()"></div>

    <!-- Sidebar -->
    <aside id="vendor-sidebar" class="bg-kosmos-brown fixed left-0 top-0 h-full w-64 z-50 flex flex-col min-h-screen -translate-x-full lg:translate-x-0 transition-transform duration-300">
        <!-- Logo -->
        <div class="px-6 py-6 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-kosmos-primary">
                    <i class="fas fa-coffee text-white text-sm"></i>
                </div>
                <div>
                    <p class="text-kosmos-bg font-serif font-bold text-lg leading-tight">Vendor Panel</p>
                    <p class="text-white/60 text-xs">JakBar Cafe Hub</p>
                </div>
                <!-- Close button on mobile -->
                <button onclick="closeSidebar()" class="ml-auto text-white/60 hover:text-white lg:hidden">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- User Info -->
        <div class="px-4 py-4 border-b border-white/10">
            <div class="flex items-center gap-3 px-2 py-2 rounded-xl bg-white/5">
                <div class="w-9 h-9 rounded-full bg-kosmos-primary flex items-center justify-center text-white font-semibold text-sm flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-white text-xs font-semibold truncate">{{ Auth::user()->name }}</p>
                    <p class="text-white/60 text-xs truncate">{{ Auth::user()->email }}</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <p class="text-white/50 text-xs font-semibold uppercase tracking-widest px-3 mb-3">Menu Utama</p>

            <a href="{{ route('vendor.dashboard') }}" onclick="closeSidebar()" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 text-sm {{ request()->routeIs('vendor.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-bar w-4 text-center"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('vendor.menu.index') }}" onclick="closeSidebar()" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 text-sm {{ request()->routeIs('vendor.menu.*') ? 'active' : '' }}">
                <i class="fas fa-utensils w-4 text-center"></i>
                <span>Manajemen Menu</span>
            </a>
            <a href="{{ route('vendor.pesanan.index') }}" onclick="closeSidebar()" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 text-sm {{ request()->routeIs('vendor.pesanan.*') ? 'active' : '' }}">
                <i class="fas fa-shopping-bag w-4 text-center"></i>
                <span>Pesanan Masuk</span>
                @php
                    $vendorCafeId = \Illuminate\Support\Facades\DB::table('cafe')->where('vendor_id', \Illuminate\Support\Facades\Auth::id())->value('id');
                    $jumlahPesananBaru = $vendorCafeId
                        ? \Illuminate\Support\Facades\DB::table('transaksi')->where('cafe_id', $vendorCafeId)->where('status','Masuk')->count()
                        : 0;
                @endphp
                @if($jumlahPesananBaru > 0)
                    <span class="nav-badge ml-auto text-xs font-bold px-2 py-0.5 rounded-full">{{ $jumlahPesananBaru }}</span>
                @endif
            </a>
            <a href="{{ route('vendor.booking.index') }}" onclick="closeSidebar()" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 text-sm {{ request()->routeIs('vendor.booking.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt w-4 text-center"></i>
                <span>Kelola Booking</span>
            </a>
            <a href="{{ route('vendor.meja.index') }}" onclick="closeSidebar()" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 text-sm {{ request()->routeIs('vendor.meja.*') ? 'active' : '' }}">
                <i class="fas fa-chair w-4 text-center"></i>
                <span>Manajemen Meja</span>
            </a>

            <p class="text-white/50 text-xs font-semibold uppercase tracking-widest px-3 mt-5 mb-3">Pengaturan</p>

            <a href="{{ route('vendor.profil.index') }}" onclick="closeSidebar()" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 text-sm {{ request()->routeIs('vendor.profil.*') ? 'active' : '' }}">
                <i class="fas fa-store w-4 text-center"></i>
                <span>Profil Cafe</span>
            </a>
            <a href="{{ route('vendor.galeri.index') }}" onclick="closeSidebar()" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 text-sm {{ request()->routeIs('vendor.galeri.*') ? 'active' : '' }}">
                <i class="fas fa-images w-4 text-center"></i>
                <span>Galeri & Info Cafe</span>
            </a>
        </nav>

        <!-- Bottom: Back + Logout -->
        <div class="px-3 py-4 border-t border-white/10 space-y-1">
            <a href="{{ url('/') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/60 text-sm hover:text-white">
                <i class="fas fa-arrow-left w-4 text-center"></i>
                <span>Kembali ke Website</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-400 text-sm hover:bg-red-500/20 hover:text-red-300 hover:border-red-500">
                    <i class="fas fa-sign-out-alt w-4 text-center"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 lg:ml-64 flex flex-col min-h-screen overflow-y-auto">
        <!-- Top Bar -->
        <header class="sticky top-0 z-30 bg-kosmos-bg/80 backdrop-blur-md border-b border-kosmos-border px-4 sm:px-8 py-4 flex items-center justify-between">
            <!-- Hamburger + Title -->
            <div class="flex items-center gap-3">
                <button onclick="openSidebar()" class="lg:hidden w-10 h-10 rounded-xl bg-kosmos-brown text-white flex items-center justify-center shadow-sm flex-shrink-0">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h2 class="text-kosmos-brown font-serif font-bold text-base sm:text-lg">@yield('page_title', 'Dashboard')</h2>
                    <p class="text-kosmos-muted text-xs mt-0.5 hidden sm:block">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-kosmos-brown text-xs font-semibold">{{ Auth::user()->name }}</p>
                    <p class="text-kosmos-muted text-xs capitalize">Role: Vendor</p>
                </div>
                <div class="w-9 h-9 rounded-full bg-kosmos-primary flex items-center justify-center text-white font-semibold text-sm flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-4 sm:p-6 lg:p-8 flex-grow">
            @yield('content')
        </main>
        
        <footer class="text-center py-4 text-xs text-kosmos-muted border-t border-kosmos-border mx-4 sm:mx-8 mt-auto">
            &copy; 2026 Jakarta Barat Cafe Hub. All rights reserved.
        </footer>
    </div>

    <script>
        function openSidebar() {
            const sidebar = document.getElementById('vendor-sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden', 'opacity-0');
            setTimeout(() => overlay.classList.add('opacity-100'), 10);
        }
        function closeSidebar() {
            const sidebar = document.getElementById('vendor-sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.add('-translate-x-full');
            overlay.classList.remove('opacity-100');
            setTimeout(() => overlay.classList.add('hidden', 'opacity-0'), 300);
        }
    </script>

</body>
</html>