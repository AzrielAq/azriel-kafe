<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Karyawan Panel') — JakBar Cafe Hub</title>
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
        body { font-family: 'Inter', sans-serif; background: #F7EAD9; color: #2A2119; }
        .card-kosmos { background: white; border-radius: 20px; box-shadow: 0 4px 16px rgba(42,33,25,0.06); border: 1px solid rgba(42,33,25,0.10); }
        .badge-status { display:inline-flex; align-items:center; gap:5px; padding:4px 12px; border-radius:9999px; font-size:11px; font-weight:700; }
    </style>
</head>
<body class="min-h-screen">
    {{-- Top Bar --}}
    <header class="bg-white border-b border-kosmos-border sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('karyawan.dashboard') }}" class="flex items-center gap-2">
                    <div class="w-9 h-9 bg-kosmos-brown text-kosmos-bg rounded-lg flex items-center justify-center">
                        <i class="fas fa-coffee"></i>
                    </div>
                    <div>
                        <div class="font-serif font-bold text-kosmos-brown text-sm leading-tight">JakBar Cafe Hub</div>
                        <div class="text-[10px] text-kosmos-muted uppercase tracking-wider font-bold">Panel Karyawan</div>
                    </div>
                </a>
            </div>

            <nav class="hidden md:flex items-center gap-1">
                <a href="{{ route('karyawan.dashboard') }}" class="px-4 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('karyawan.dashboard') ? 'bg-kosmos-primary/10 text-kosmos-primary' : 'text-kosmos-muted hover:bg-kosmos-bg hover:text-kosmos-brown' }} transition">
                    <i class="fas fa-th-large mr-1"></i> Dashboard
                </a>
                <a href="{{ route('karyawan.pesanan.index') }}" class="px-4 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('karyawan.pesanan.*') ? 'bg-kosmos-primary/10 text-kosmos-primary' : 'text-kosmos-muted hover:bg-kosmos-bg hover:text-kosmos-brown' }} transition">
                    <i class="fas fa-receipt mr-1"></i> Pesanan
                </a>
            </nav>

            <div class="flex items-center gap-3">
                <div class="hidden md:block text-right">
                    <div class="text-sm font-bold text-kosmos-brown">{{ Auth::user()->name }}</div>
                    <div class="text-[11px] text-kosmos-muted">
                        <i class="fas fa-id-badge"></i> {{ Auth::user()->employee_code ?? '-' }} · {{ $cafe->nama ?? 'Karyawan' }}
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs px-4 py-2 rounded-full transition">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- Page content --}}
    <main class="max-w-7xl mx-auto px-6 py-8">
        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 bg-kosmos-sage/10 border border-kosmos-sage/30 text-kosmos-sage px-5 py-3 rounded-xl text-sm">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-xl text-sm">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>