<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $cafe->nama ?? 'Cafe' }} — JakBar Cafe Hub</title>
    <meta name="description" content="{{ Str::limit($cafe->deskripsi ?? 'Cafe pilihan di Jakarta Barat', 160) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg:           #F7EAD9;
            --bg-secondary: #F0DCC8;
            --surface:      #FFFFFF;
            --primary:      #E8935A;
            --primary-dark: #D07A42;
            --sage:         #7C8A5C;
            --brown:        #3A2A1D;
            --text:         #2A2119;
            --text-muted:   #7A6355;
            --border:       rgba(42,33,25,0.10);
            --shadow-card:  0 2px 16px rgba(42,33,25,0.09);
            --radius-card:  20px;
            --radius-pill:  9999px;
            --transition:   all 0.3s cubic-bezier(0.4,0,0.2,1);
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        ::selection { background: var(--primary); color: #fff; }
        ::-moz-selection { background: var(--primary); color: #fff; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); line-height: 1.6; }
        h1,h2,h3,h4 { font-family: 'Playfair Display', serif; line-height: 1.2; }
        a { text-decoration: none; color: inherit; }
        img { display: block; max-width: 100%; }

        /* NAVBAR */
        .navbar { position: fixed; top: 0; left: 0; right: 0; z-index: 100; padding: 0 24px; transition: var(--transition); }
        .navbar.scrolled { background: rgba(247,234,217,0.94); backdrop-filter: blur(16px); box-shadow: 0 1px 24px rgba(42,33,25,0.08); }
        .navbar-inner { max-width: 1180px; margin-inline: auto; display: flex; align-items: center; justify-content: space-between; height: 72px; }
        .navbar-brand { display: flex; align-items: center; gap: 10px; font-family: 'Playfair Display', serif; font-weight: 700; font-size: 20px; color: var(--surface); transition: var(--transition); }
        .navbar.scrolled .navbar-brand { color: var(--brown); }
        .brand-icon { width: 36px; height: 36px; background: var(--primary); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 16px; flex-shrink: 0; }
        .navbar-nav { display: flex; align-items: center; gap: 6px; list-style: none; }
        .navbar-nav a { font-size: 14px; font-weight: 500; color: rgba(255,255,255,0.9); padding: 8px 14px; border-radius: 8px; transition: var(--transition); position: relative; }
        .navbar.scrolled .navbar-nav a { color: var(--text); }
        .navbar-nav a:hover { color: var(--primary) !important; }
        .navbar-nav .btn-nav { background: var(--primary); color: #fff !important; border-radius: var(--radius-pill); font-weight: 600; padding: 9px 20px; }
        .navbar-nav .btn-nav:hover { background: var(--primary-dark) !important; color: #fff !important; }

        /* HAMBURGER & MOBILE MENU */
        .navbar-toggler { display: none; background: none; border: none; cursor: pointer; padding: 4px; color: var(--surface); font-size: 20px; transition: var(--transition); }
        .navbar.scrolled .navbar-toggler { color: var(--text); }
        .mobile-menu { display: none; flex-direction: column; background: var(--surface); padding: 16px 24px 24px; gap: 4px; border-top: 1px solid var(--border); position: absolute; top: 100%; left: 0; right: 0; box-shadow: 0 16px 32px rgba(42,33,25,0.08); }
        .mobile-menu.open { display: flex; }
        .mobile-menu a { padding: 12px 16px; border-radius: 10px; font-size: 15px; font-weight: 500; color: var(--text); transition: var(--transition); }
        .mobile-menu a:hover { background: var(--bg); color: var(--primary); }
        .mobile-menu .btn-nav { background: var(--primary); color: #fff !important; text-align: center; border-radius: var(--radius-pill); margin-top: 8px; }

        /* HERO BANNER */
        .hero-banner {
            height: 520px;
            background: linear-gradient(to bottom, rgba(42,33,25,0.45) 0%, rgba(42,33,25,0.65) 100%),
                        url('{{ $cafe->foto_profil ?? "https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=1400" }}') center/cover no-repeat;
            display: flex; align-items: flex-end; padding-bottom: 60px;
        }
        .hero-banner .container { max-width: 1180px; margin-inline: auto; padding-inline: 24px; }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 8px 18px; border-radius: var(--radius-pill);
            font-size: 13px; font-weight: 700; letter-spacing: 0.05em;
            margin-bottom: 16px;
        }
        .hero-badge.open { background: rgba(124,138,92,0.9); color: #fff; }
        .hero-badge.closed { background: rgba(200,80,60,0.85); color: #fff; }
        .hero-title { font-size: clamp(36px,5vw,60px); color: #fff; margin-bottom: 12px; }
        .hero-address { font-size: 15px; color: rgba(255,255,255,0.8); display: flex; align-items: center; gap: 8px; }
        .hero-address i { color: var(--primary); }

        /* CONTAINER */
        .container { max-width: 1180px; margin-inline: auto; padding-inline: 24px; }

        /* SECTIONS */
        .section { padding: 72px 0; }
        .section-alt { background: var(--bg-secondary); }
        .section-label { font-size: 11px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: var(--text-muted); display: block; margin-bottom: 10px; }
        .section-title { font-size: clamp(26px,3.5vw,38px); color: var(--brown); margin-bottom: 8px; }
        .section-title em { font-style: italic; color: var(--primary); }

        /* INFO CARDS */
        .info-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 32px; align-items: start; }
        .info-card { background: var(--surface); border-radius: var(--radius-card); padding: 28px; box-shadow: var(--shadow-card); border: 1px solid var(--border); }
        .info-row { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 24px; }
        .info-block h4 { font-size: 15px; font-weight: 600; color: var(--brown); margin-bottom: 8px; display: flex; align-items: center; gap: 8px; }
        .info-block h4 i { color: var(--primary); font-size: 14px; }
        .info-block p { font-size: 14px; color: var(--text-muted); line-height: 1.65; }
        .fasilitas-list { list-style: none; display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
        .fasilitas-pill { display: inline-flex; align-items: center; gap: 6px; background: var(--bg); border-radius: var(--radius-pill); padding: 6px 14px; font-size: 12.5px; font-weight: 500; color: var(--text); border: 1px solid var(--border); }
        .fasilitas-pill i { color: var(--sage); font-size: 11px; }

        /* GALLERY */
        .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .gallery-item { position: relative; border-radius: 16px; overflow: hidden; aspect-ratio: 1; }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .gallery-item:hover img { transform: scale(1.06); }
        .gallery-label { position: absolute; bottom: 0; left: 0; right: 0; padding: 12px 14px; background: linear-gradient(to top, rgba(42,33,25,0.75), transparent); color: #fff; font-size: 12px; font-weight: 600; }

        /* MENU SECTION */
        .alert-closed { background: rgba(200,80,60,0.08); border: 1px solid rgba(200,80,60,0.25); border-radius: 14px; padding: 14px 20px; color: #b84030; font-size: 14px; margin-bottom: 28px; }
        .alert-success-styled { background: rgba(124,138,92,0.08); border: 1px solid rgba(124,138,92,0.25); border-radius: 14px; padding: 14px 20px; color: var(--sage); font-size: 14px; margin-bottom: 28px; display: flex; align-items: center; gap: 10px; }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 24px; }
        .menu-card { background: var(--surface); border-radius: var(--radius-card); overflow: hidden; box-shadow: var(--shadow-card); border: 1px solid var(--border); transition: var(--transition); }
        .menu-card:hover { transform: translateY(-6px); box-shadow: 0 16px 48px rgba(42,33,25,0.13); }
        .menu-card-img { width: 100%; height: 200px; object-fit: cover; }
        .menu-card-body { padding: 18px 18px 20px; }
        .menu-card-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px; gap: 8px; }
        .menu-card-name { font-size: 17px; font-weight: 700; color: var(--brown); }
        .badge-pill { display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: var(--radius-pill); font-size: 11px; font-weight: 600; flex-shrink: 0; }
        .badge-available { background: rgba(124,138,92,0.12); color: var(--sage); }
        .badge-habis { background: rgba(200,80,60,0.10); color: #b84030; }
        .menu-desc { font-size: 13px; color: var(--text-muted); margin-bottom: 16px; line-height: 1.55; }
        .menu-card-footer { display: flex; justify-content: space-between; align-items: center; }
        .menu-price { font-size: 18px; font-weight: 700; color: var(--primary); font-family: 'Playfair Display', serif; }
        .btn-add { display: inline-flex; align-items: center; gap: 6px; background: var(--primary); color: #fff; padding: 9px 18px; border-radius: var(--radius-pill); font-size: 13px; font-weight: 600; border: none; cursor: pointer; transition: var(--transition); }
        .btn-add:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 14px rgba(232,147,90,0.35); }
        .btn-add:disabled, .btn-disabled { background: rgba(42,33,25,0.08); color: var(--text-muted); cursor: not-allowed; }
        .btn-view-cart { display: inline-flex; align-items: center; gap: 10px; background: var(--primary); color: #fff; padding: 16px 40px; border-radius: var(--radius-pill); font-size: 16px; font-weight: 600; transition: var(--transition); }
        .btn-view-cart:hover { background: var(--primary-dark); color: #fff; transform: translateY(-2px); box-shadow: 0 8px 28px rgba(232,147,90,0.35); }

        /* BOOKING FORM */
        .booking-wrap { background: var(--bg-secondary); padding: 72px 0; }
        .booking-card { background: var(--surface); border-radius: var(--radius-card); padding: 40px; box-shadow: var(--shadow-card); border: 1px solid var(--border); max-width: 640px; margin-inline: auto; }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 11px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 8px; }
        .form-control-styled {
            width: 100%; padding: 12px 16px; border-radius: 12px;
            border: 1.5px solid var(--border); background: var(--bg);
            font-family: 'Inter', sans-serif; font-size: 14px; color: var(--text);
            transition: var(--transition); outline: none;
        }
        .form-control-styled:focus { border-color: var(--primary); background: var(--surface); box-shadow: 0 0 0 3px rgba(232,147,90,0.12); }
        .form-control-styled[readonly] { opacity: 0.65; cursor: not-allowed; }
        .form-control-styled.select-styled { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%237A6355' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; }
        .form-help { font-size: 12px; color: var(--text-muted); margin-top: 6px; }
        .alert-form { border-radius: 12px; padding: 12px 16px; font-size: 13.5px; margin-bottom: 20px; }
        .alert-form.error { background: rgba(200,80,60,0.08); border: 1px solid rgba(200,80,60,0.2); color: #b84030; }
        .btn-booking { width: 100%; padding: 16px; background: var(--primary); color: #fff; border: none; border-radius: var(--radius-pill); font-size: 16px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; transition: var(--transition); display: flex; align-items: center; justify-content: center; gap: 10px; }
        .btn-booking:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 8px 28px rgba(232,147,90,0.35); }
        .btn-booking-login { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 16px; background: var(--bg-secondary); color: var(--brown); border: 2px solid var(--border); border-radius: var(--radius-pill); font-size: 15px; font-weight: 600; transition: var(--transition); }
        .btn-booking-login:hover { border-color: var(--primary); color: var(--primary); }

        /* FOOTER */
        .footer { background: var(--brown); color: rgba(247,234,217,0.7); padding: 48px 24px 32px; }
        .footer-inner { max-width: 1180px; margin-inline: auto; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; }
        .footer-brand { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: #F7EAD9; display: flex; align-items: center; gap: 8px; }
        .footer-brand i { color: var(--primary); }
        .footer-copy { font-size: 13px; color: rgba(247,234,217,0.5); }

        /* REVEAL */
        .reveal { opacity: 0; transform: translateY(28px); transition: opacity 0.6s ease, transform 0.6s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }

        /* QUICK NAV (horizontal scroll) */
        #quickNav::-webkit-scrollbar { height: 4px; }
        #quickNav::-webkit-scrollbar-track { background: transparent; }
        #quickNav::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }
        .quick-nav-chip:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(42,33,25,0.1); }

        /* MENU CARD HOVER */
        .menu-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .menu-card:hover { transform: translateY(-6px); }

        /* CATEGORY SECTION TRANSITION */
        [id^="kategori-"] { scroll-margin-top: 150px; }

        /* MARK HIGHLIGHT */
        mark { animation: highlightPulse 1s ease-out; }
        @keyframes highlightPulse {
            0% { background: rgba(232,147,90,0.6); }
            100% { background: rgba(232,147,90,0.25); }
        }

        @media (max-width: 860px) {
            .info-grid { grid-template-columns: 1fr; }
            .gallery-grid { grid-template-columns: repeat(2,1fr); }
            .menu-grid { grid-template-columns: 1fr 1fr; }
            .navbar-nav { display: none; }
            .navbar-toggler { display: block; }
        }
        @media (max-width: 580px) {
            .gallery-grid { grid-template-columns: 1fr; }
            .menu-grid { grid-template-columns: 1fr; }
            .hero-banner { height: 420px; padding-bottom: 40px; }
            .info-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar" id="mainNavbar">
        <div class="navbar-inner">
            <a href="{{ url('/') }}" class="navbar-brand">
                <div class="brand-icon"><i class="fas fa-coffee"></i></div>
                JakBar Cafe Hub
            </a>
            <ul class="navbar-nav">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="#booking">Booking</a></li>
                <li><a href="#menu">Menu</a></li>
                @auth
                    <li><a href="{{ route('order.index') }}" class="btn-nav"><i class="fas fa-box" style="font-size:12px;"></i> Pesanan</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="btn-nav"><i class="fas fa-sign-in-alt" style="font-size:12px;"></i> Login</a></li>
                @endauth
            </ul>
            
            <button class="navbar-toggler" id="navToggler" aria-label="Toggle menu">
                <i class="fas fa-bars" id="toggleIcon"></i>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobileMenu">
            <a href="{{ url('/') }}">Home</a>
            <a href="#booking">Booking</a>
            <a href="#menu">Menu</a>
            @auth
                <a href="{{ route('order.index') }}" class="btn-nav">Pesanan</a>
            @else
                <a href="{{ route('login') }}" class="btn-nav">Login</a>
            @endauth
        </div>
    </nav>

    <!-- HERO BANNER -->
    <div class="hero-banner">
        <div class="container">
            @if($cafe->is_open)
                <div class="hero-badge open"><i class="fas fa-door-open"></i> BUKA</div>
            @else
                <div class="hero-badge closed"><i class="fas fa-door-closed"></i> TUTUP</div>
            @endif
            <h1 class="hero-title">{{ $cafe->nama }}</h1>
            <p class="hero-address"><i class="fas fa-map-marker-alt"></i> {{ $cafe->alamat ?? 'Jakarta Barat' }}</p>

            {{-- Rating & Favorite Button --}}
            <div style="display:flex;align-items:center;justify-content:center;gap:16px;margin-top:14px;flex-wrap:wrap;">
                @if(($cafe->total_reviews ?? 0) > 0)
                    <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,0.85);backdrop-filter:blur(8px);padding:8px 16px;border-radius:9999px;">
                        <div style="display:inline-flex;align-items:center;gap:2px;">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($cafe->avg_rating))
                                    <i class="fas fa-star" style="color:#FFB400;font-size:14px;"></i>
                                @elseif($i - 0.5 <= $cafe->avg_rating)
                                    <i class="fas fa-star-half-alt" style="color:#FFB400;font-size:14px;"></i>
                                @else
                                    <i class="far fa-star" style="color:#FFB400;font-size:14px;"></i>
                                @endif
                            @endfor
                        </div>
                        <span style="font-size:13px;font-weight:700;color:var(--brown);">{{ number_format($cafe->avg_rating, 1) }}</span>
                        <span style="font-size:12px;color:var(--text-muted);">({{ $cafe->total_reviews }} review)</span>
                    </div>
                @endif

                @auth
                    @if(Auth::user()->role === 'user')
                        <button type="button" id="favBtn"
                                data-cafe-id="{{ $cafe->id }}"
                                style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,0.85);backdrop-filter:blur(8px);padding:8px 18px;border-radius:9999px;border:1.5px solid var(--border);cursor:pointer;font-family:inherit;font-size:13px;font-weight:700;color:var(--brown);transition:all 0.25s;"
                                onmouseover="this.style.background='white';this.style.borderColor='var(--primary)';"
                                onmouseout="this.style.background='rgba(255,255,255,0.85)';this.style.borderColor='var(--border)';">
                            <i class="far fa-heart" id="favIcon" style="color:var(--primary);font-size:14px;"></i>
                            <span id="favText">Favorit</span>
                        </button>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- TENTANG KAMI -->
    <section class="section">
        <div class="container">
            <div class="info-grid">
                <div>
                    <span class="section-label">Tentang Kami</span>
                    <h2 class="section-title">{{ $cafe->nama }}</h2>
                    @if($cafe->deskripsi)
                        <p style="color:var(--text-muted);line-height:1.75;margin-top:12px;">{!! nl2br(e($cafe->deskripsi)) !!}</p>
                    @else
                        <p style="color:var(--text-muted);line-height:1.75;margin-top:12px;">Selamat datang di {{ $cafe->nama }}! Kunjungi kami untuk pengalaman yang menyenangkan.</p>
                    @endif

                    <div class="info-row">
                        <div class="info-block">
                            <h4><i class="fas fa-clock"></i> Jam Operasional</h4>
                            @if($cafe->jam_operasional)
                                <p>{!! nl2br(e($cafe->jam_operasional)) !!}</p>
                            @else
                                <p>Hubungi kami untuk info jam buka.</p>
                            @endif
                        </div>
                        <div class="info-block">
                            <h4><i class="fas fa-phone"></i> Kontak</h4>
                            <p>
                                @if($cafe->no_telp)Telepon: {{ $cafe->no_telp }}<br>@endif
                                <i class="fas fa-map-marker-alt" style="color:var(--primary);font-size:11px;"></i> {{ $cafe->alamat ?? 'Jakarta Barat' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- FASILITAS CARD -->
                <div class="info-card reveal">
                    <span class="section-label">Fasilitas</span>
                    @php
                        $fasilitasIcons = [
                            'wifi' => 'fa-wifi', 'ac' => 'fa-snowflake', 'toilet' => 'fa-restroom',
                            'parkir' => 'fa-parking', 'smoking area' => 'fa-smoking',
                            'non-smoking' => 'fa-smoking-ban', 'wheelchair' => 'fa-wheelchair',
                            'power' => 'fa-plug', 'outlet' => 'fa-plug',
                            'mushola' => 'fa-mosque', 'live music' => 'fa-music',
                        ];
                        $fasilitasList = $cafe->fasilitas
                            ? array_filter(array_map('trim', explode(',', $cafe->fasilitas)))
                            : [];
                    @endphp
                    @if(count($fasilitasList) > 0)
                        <ul class="fasilitas-list">
                            @foreach($fasilitasList as $fasilitas)
                                @php
                                    $icon = 'fa-check'; $lower = strtolower($fasilitas);
                                    foreach($fasilitasIcons as $key => $ic) {
                                        if (str_contains($lower, $key)) { $icon = $ic; break; }
                                    }
                                @endphp
                                <li class="fasilitas-pill"><i class="fas {{ $icon }}"></i> {{ $fasilitas }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p style="color:var(--text-muted);font-size:14px;margin-top:8px;">Belum ada informasi fasilitas.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- GALLERY -->
    @if(isset($galeri) && count($galeri) > 0)
    <section class="section section-alt">
        <div class="container">
            <div style="text-align:center;margin-bottom:40px;" class="reveal">
                <span class="section-label">Galeri</span>
                <h2 class="section-title">Lihat <em>Suasana</em> Kami</h2>
            </div>
            <div class="gallery-grid">
                @foreach($galeri as $g)
                <div class="gallery-item reveal">
                    <img src="{{ $g->gambar }}" alt="Galeri {{ $cafe->nama }}" onerror="this.parentElement.style.display='none'">
                    @if($g->nama_ruangan)
                        <div class="gallery-label">{{ $g->nama_ruangan }}</div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- MENU SECTION -->
    <section id="menu" class="section">
        <div class="container">
            <div style="text-align:center;margin-bottom:40px;" class="reveal">
                <span class="section-label">Menu Kami</span>
                <h2 class="section-title"><em>Pilihan</em> Spesial</h2>
                <p class="section-subtitle" style="color:var(--text-muted);font-size:14px;margin-top:8px;">
                    Dari hidangan utama hingga kopi specialty — semua ada di sini.
                </p>
            </div>

            @if(!$cafe->is_open)
                <div class="alert-closed">
                    <i class="fas fa-exclamation-triangle" style="margin-right:8px;"></i>
                    Mohon maaf, cafe sedang tutup. Anda tidak dapat memesan menu saat ini.
                </div>
            @endif

            @if(session('success'))
                <div class="alert-success-styled">
                    <i class="fas fa-check-circle"></i>{{ session('success') }}
                </div>
            @endif

            {{-- TOTAL MENU INFO --}}
            @php
                $totalAllMenu = DB::table('menu')->where('cafe_id', $cafe->id)->count();
                $totalTersedia = DB::table('menu')->where('cafe_id', $cafe->id)->where('status', 'tersedia')->count();

                // Definisikan flag filter di awal agar bisa dipakai di seluruh section
                $hasFilter = request('q') || request('kategori') || (request('sort') && request('sort') !== 'default');

                // Group menu by kategori (untuk section per kategori)
                $kategoriOrder = [
                    'makanan_berat' => ['label' => 'Makanan Berat', 'icon' => 'fa-utensils', 'tagline' => 'Hidangan utama yang mengenyangkan'],
                    'dessert'       => ['label' => 'Dessert',       'icon' => 'fa-ice-cream', 'tagline' => 'Makanan manis untuk penutup'],
                    'kopi'          => ['label' => 'Minuman Kopi',  'icon' => 'fa-mug-hot', 'tagline' => 'Kopi specialty untuk penikmat kopi'],
                    'non_kopi'      => ['label' => 'Minuman Non-Kopi', 'icon' => 'fa-glass-water', 'tagline' => 'Teh, jus, soda, dan lainnya'],
                ];

                $menusByKategori = [];
                foreach ($kategoriOrder as $key => $_) {
                    $menusByKategori[$key] = [];
                }
                foreach ($menus as $m) {
                    $k = $m->kategori ?? 'non_kopi';
                    if (!isset($menusByKategori[$k])) {
                        $menusByKategori[$k] = [];
                    }
                    $menusByKategori[$k][] = $m;
                }

                $totalMenu = count($menus);
            @endphp
            <div style="display:flex;justify-content:center;gap:24px;flex-wrap:wrap;margin-bottom:28px;padding:18px 24px;background:var(--surface);border-radius:18px;box-shadow:var(--shadow-card);border:1px solid var(--border);">
                <div style="text-align:center;">
                    <div style="font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:var(--primary);line-height:1;">{{ $totalAllMenu }}</div>
                    <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;font-weight:600;margin-top:4px;">Total Menu</div>
                </div>
                <div style="width:1px;background:var(--border);"></div>
                <div style="text-align:center;">
                    <div style="font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:var(--sage);line-height:1;">{{ $totalTersedia }}</div>
                    <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;font-weight:600;margin-top:4px;">Tersedia</div>
                </div>
                <div style="width:1px;background:var(--border);"></div>
                <div style="text-align:center;">
                    <div style="font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:var(--brown);line-height:1;">4</div>
                    <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;font-weight:600;margin-top:4px;">Kategori</div>
                </div>
            </div>

            {{-- QUICK CATEGORY NAV (sticky/floating) --}}
            @if(!$hasFilter)
                <div id="quickNav" style="position:sticky;top:72px;z-index:40;background:var(--bg);padding:14px 0;margin-bottom:20px;border-bottom:1px solid var(--border);">
                    <div style="display:flex;gap:8px;overflow-x:auto;padding:4px 0;scrollbar-width:thin;">
                        <a href="#menu" class="quick-nav-chip active" data-kat="all"
                           style="display:inline-flex;align-items:center;gap:6px;padding:10px 18px;border-radius:9999px;background:var(--primary);color:#fff;font-size:12.5px;font-weight:700;white-space:nowrap;text-decoration:none;transition:all 0.25s;">
                            <i class="fas fa-th"></i> Semua
                        </a>
                        @foreach($kategoriOrder as $key => $katInfo)
                            @if(count($menusByKategori[$key]) > 0)
                                <a href="#kategori-{{ $key }}" class="quick-nav-chip" data-kat="{{ $key }}"
                                   style="display:inline-flex;align-items:center;gap:6px;padding:10px 18px;border-radius:9999px;background:var(--surface);color:var(--text);border:1.5px solid var(--border);font-size:12.5px;font-weight:600;white-space:nowrap;text-decoration:none;transition:all 0.25s;">
                                    <i class="fas {{ $katInfo['icon'] }}" style="font-size:11px;"></i>
                                    {{ $katInfo['label'] }}
                                    <span style="background:var(--bg);color:var(--muted);padding:2px 8px;border-radius:9999px;font-size:10px;font-weight:700;margin-left:4px;">
                                        {{ count($menusByKategori[$key]) }}
                                    </span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Search & Filter Bar --}}
            <form method="GET" action="{{ route('cafe.detail', $cafe->id) }}#menu"
                  style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;background:var(--surface);padding:12px;border-radius:var(--radius-pill);box-shadow:var(--shadow-card);border:1px solid var(--border);margin-bottom:24px;">
                {{-- Search --}}
                <div style="flex:1;min-width:200px;display:flex;align-items:center;gap:10px;padding:0 14px;">
                    <i class="fas fa-search" style="color:var(--primary);font-size:13px;"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari menu..."
                           style="flex:1;border:none;outline:none;background:transparent;font-family:inherit;font-size:13.5px;color:var(--text);padding:7px 0;">
                </div>

                {{-- Kategori filter --}}
                <select name="kategori" style="border:none;outline:none;background:var(--bg);padding:8px 14px;border-radius:var(--radius-pill);font-family:inherit;font-size:12.5px;color:var(--text);cursor:pointer;font-weight:500;">
                    <option value="">Semua Kategori</option>
                    <option value="makanan_berat" {{ request('kategori') === 'makanan_berat' ? 'selected' : '' }}🍽️ Makanan Berat</option>
                    <option value="dessert" {{ request('kategori') === 'dessert' ? 'selected' : '' }}🍰 Dessert</option>
                    <option value="kopi" {{ request('kategori') === 'kopi' ? 'selected' : '' }}☕ Kopi</option>
                    <option value="non_kopi" {{ request('kategori') === 'non_kopi' ? 'selected' : '' }}🥤 Non-Kopi</option>
                </select>

                {{-- Sort --}}
                <select name="sort" style="border:none;outline:none;background:var(--bg);padding:8px 14px;border-radius:var(--radius-pill);font-family:inherit;font-size:12.5px;color:var(--text);cursor:pointer;font-weight:500;">
                    <option value="default" {{ request('sort', 'default') === 'default' ? 'selected' : '' }}↕ Urutkan</option>
                    <option value="name_asc"   {{ request('sort') === 'name_asc' ? 'selected' : '' }}A → Z</option>
                    <option value="price_asc"  {{ request('sort') === 'price_asc' ? 'selected' : '' }}Harga Termurah</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}Harga Tertinggi</option>
                </select>

                <button type="submit" style="background:var(--primary);color:#fff;border:none;padding:8px 18px;border-radius:var(--radius-pill);font-size:12.5px;font-weight:600;cursor:pointer;font-family:inherit;display:inline-flex;align-items:center;gap:6px;">
                    <i class="fas fa-search"></i> Cari
                </button>

                @if(request('q') || request('kategori') || (request('sort') && request('sort') !== 'default'))
                    <a href="{{ route('cafe.detail', $cafe->id) }}#menu" style="font-size:12.5px;color:var(--muted);text-decoration:underline;padding:0 8px;">
                        Reset
                    </a>
                @endif
            </form>

            @if($hasFilter)
                {{-- Mode filter aktif: tampilkan flat grid --}}
                <div class="menu-grid">
                    @forelse($menus as $menu)
                    <div class="menu-card reveal">
                        <img src="{{ $menu->gambar ?? 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500' }}"
                             class="menu-card-img" alt="{{ $menu->nama_menu }}"
                             onerror="this.src='https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500'">
                        <div class="menu-card-body">
                            <div class="menu-card-header">
                                <div>
                                    <div class="menu-card-name">{{ $menu->nama_menu }}</div>
                                    @if(!empty($menu->kategori))
                                        @php $klabel = $kategoriOrder[$menu->kategori]['label'] ?? $menu->kategori; @endphp
                                        <div style="font-size:11px;color:var(--muted);margin-top:2px;text-transform:uppercase;letter-spacing:0.04em;font-weight:600;">
                                            <i class="fas {{ $kategoriOrder[$menu->kategori]['icon'] ?? 'fa-tag' }}" style="font-size:9px;"></i> {{ $klabel }}
                                        </div>
                                    @endif
                                </div>
                                @if(isset($menu->status) && $menu->status == 'habis')
                                    <span class="badge-pill badge-habis"><i class="fas fa-times-circle" style="font-size:9px;"></i> Habis</span>
                                @else
                                    <span class="badge-pill badge-available"><i class="fas fa-check-circle" style="font-size:9px;"></i> Tersedia</span>
                                @endif
                            </div>
                            <p class="menu-desc">{{ $menu->deskripsi ?? 'Nikmati kesegaran dan kelezatan menu spesial kami.' }}</p>
                            <div class="menu-card-footer">
                                <div class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
                                @if(!isset($menu->status) || $menu->status != 'habis')
                                    @if($cafe->is_open)
                                        <form action="{{ route('cart.add', ['cafe_id' => $cafe->id]) }}" method="POST" style="margin:0;">
                                            @csrf
                                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                            <input type="hidden" name="jumlah" value="1">
                                            <button type="submit" class="btn-add"><i class="fas fa-cart-plus" style="font-size:12px;"></i> Tambah</button>
                                        </form>
                                    @else
                                        <button class="btn-add btn-disabled" disabled><i class="fas fa-ban"></i> Tutup</button>
                                    @endif
                                @else
                                    <button class="btn-add btn-disabled" disabled>Habis</button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div style="grid-column:1/-1;text-align:center;padding:80px 20px;color:var(--text-muted);">
                        <div style="width:80px;height:80px;background:var(--bg);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;margin-bottom:20px;">
                            <i class="fas fa-search" style="font-size:32px;color:var(--muted);"></i>
                        </div>
                        <h3 style="font-family:'Playfair Display',serif;font-size:20px;color:var(--brown);margin-bottom:8px;font-weight:700;">Menu Tidak Ditemukan</h3>
                        <p style="font-size:14px;color:var(--muted);margin-bottom:20px;max-width:400px;margin-inline:auto;">
                            Maaf, tidak ada menu yang cocok dengan filter Anda. Coba kata kunci lain atau reset filter.
                        </p>
                        @if(request('q'))
                            <p style="font-size:13px;color:var(--muted);">Pencarian: <strong style="color:var(--primary);">"{{ request('q') }}"</strong></p>
                        @endif
                        <a href="{{ route('cafe.detail', $cafe->id) }}#menu" style="display:inline-flex;align-items:center;gap:8px;margin-top:20px;background:var(--primary);color:#fff;padding:12px 24px;border-radius:9999px;font-size:14px;font-weight:600;text-decoration:none;transition:all 0.25s;">
                            <i class="fas fa-undo"></i> Reset & Lihat Semua Menu
                        </a>
                    </div>
                    @endforelse
                </div>
            @else
                {{-- Mode normal: section per kategori --}}
                @foreach($kategoriOrder as $key => $katInfo)
                    @if(count($menusByKategori[$key]) > 0)
                        <div id="kategori-{{ $key }}" class="menu-section" style="margin-bottom:48px;">
                            <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:14px;border-bottom:2px solid var(--border);">
                                <div style="width:48px;height:48px;border-radius:14px;display:flex;align-items:center;justify-content:center;background:rgba(232,147,90,0.12);color:var(--primary);">
                                    <i class="fas {{ $katInfo['icon'] }}" style="font-size:20px;"></i>
                                </div>
                                <div style="flex:1;">
                                    <h3 style="font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:var(--brown);margin:0;">
                                        {{ $katInfo['label'] }}
                                    </h3>
                                    <p style="font-size:12px;color:var(--muted);margin-top:2px;">{{ $katInfo['tagline'] }} · {{ count($menusByKategori[$key]) }} menu</p>
                                </div>
                            </div>

                            <div class="menu-grid">
                                @foreach($menusByKategori[$key] as $menu)
                                <div class="menu-card reveal">
                                    <img src="{{ $menu->gambar ?? 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500' }}"
                                         class="menu-card-img" alt="{{ $menu->nama_menu }}"
                                         onerror="this.src='https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500'">
                                    <div class="menu-card-body">
                                        <div class="menu-card-header">
                                            <div class="menu-card-name">{{ $menu->nama_menu }}</div>
                                            @if(isset($menu->status) && $menu->status == 'habis')
                                                <span class="badge-pill badge-habis"><i class="fas fa-times-circle" style="font-size:9px;"></i> Habis</span>
                                            @else
                                                <span class="badge-pill badge-available"><i class="fas fa-check-circle" style="font-size:9px;"></i> Tersedia</span>
                                            @endif
                                        </div>
                                        <p class="menu-desc">{{ $menu->deskripsi ?? 'Nikmati kelezatan menu spesial kami.' }}</p>
                                        <div class="menu-card-footer">
                                            <div class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
                                            @if(!isset($menu->status) || $menu->status != 'habis')
                                                @if($cafe->is_open)
                                                    <form action="{{ route('cart.add', ['cafe_id' => $cafe->id]) }}" method="POST" style="margin:0;">
                                                        @csrf
                                                        <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                                        <input type="hidden" name="jumlah" value="1">
                                                        <button type="submit" class="btn-add">
                                                            <i class="fas fa-cart-plus" style="font-size:12px;"></i> Tambah
                                                        </button>
                                                    </form>
                                                @else
                                                    <button class="btn-add btn-disabled" disabled>
                                                        <i class="fas fa-ban" style="font-size:12px;"></i> Tutup
                                                    </button>
                                                @endif
                                            @else
                                                <button class="btn-add btn-disabled" disabled>Habis</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach

                @if($totalMenu === 0)
                    <div style="text-align:center;padding:80px 20px;color:var(--text-muted);">
                        <i class="fas fa-utensils" style="font-size:48px;opacity:0.3;display:block;margin-bottom:16px;"></i>
                        <h3 style="font-family:'Playfair Display',serif;font-size:20px;color:var(--brown);margin-bottom:8px;font-weight:700;">Belum Ada Menu</h3>
                        <p style="font-size:14px;color:var(--muted);">Cafe ini belum menambahkan menu. Silakan cek lagi nanti.</p>
                    </div>
                @endif
            @endif

            <div style="text-align:center;margin-top:48px;" class="reveal">
                @if($cafe->is_open)
                    <a href="{{ route('cart.index', ['cafe_id' => $cafe->id]) }}" class="btn-view-cart">
                        <i class="fas fa-shopping-cart"></i> Lihat Keranjang
                    </a>
                @else
                    <button class="btn-view-cart" style="background:var(--bg-secondary);color:var(--text-muted);cursor:not-allowed;" disabled>
                        <i class="fas fa-shopping-cart"></i> Lihat Keranjang
                    </button>
                @endif
            </div>
        </div>
    </section>

    <!-- BOOKING SECTION -->
    <div class="booking-wrap" id="booking">
        <div class="container">
            <div style="text-align:center;margin-bottom:40px;" class="reveal">
                <span class="section-label">Reservasi</span>
                <h2 class="section-title">Pesan <em>Meja</em> Sekarang</h2>
            </div>
            <div class="booking-card reveal">
                <form action="{{ route('booking.store', $cafe->id) }}" method="POST">
                    @csrf

                    @if(session('error'))
                        <div class="alert-form error"><i class="fas fa-exclamation-circle" style="margin-right:8px;"></i>{{ session('error') }}</div>
                    @endif

                    @auth
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control-styled" value="{{ Auth::user()->name }}" required readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control-styled" value="{{ Auth::user()->email }}" required readonly>
                        </div>
                    @else
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control-styled" value="{{ old('nama') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control-styled" value="{{ old('email') }}" required>
                        </div>
                    @endauth

                    <div class="form-group">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="tel" name="no_telp" class="form-control-styled" value="{{ old('no_telp') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal & Waktu</label>
                        <input type="datetime-local" name="tgl" class="form-control-styled" value="{{ old('tgl') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jumlah Orang</label>
                        <select name="num_person" class="form-control-styled select-styled" required>
                            <option value="">Pilih...</option>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}" {{ old('num_person') == $i ? 'selected' : '' }}>{{ $i }} Orang</option>
                            @endfor
                            <option value="11" {{ old('num_person') == '11' ? 'selected' : '' }}>Lebih dari 10 Orang</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pilih Meja</label>
                        <select name="table_id" class="form-control-styled select-styled" required>
                            <option value="">Pilih Meja...</option>
                            @foreach($tables as $t)
                                <option value="{{ $t->id }}" {{ old('table_id') == $t->id ? 'selected' : '' }}>
                                    Meja {{ $t->no_table }} (Max {{ $t->max_person }} orang)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Keperluan / Tujuan Booking</label>
                        <textarea name="catatan" class="form-control-styled" rows="3" placeholder="Contoh: Meeting, Nongkrong, Rayain Ulang Tahun, Reuni, dll" required>{{ old('catatan') }}</textarea>
                        <p class="form-help">Jelaskan secara singkat tujuan reservasi meja Anda.</p>
                    </div>

                    @auth
                        <button type="submit" onclick="if(this.form.checkValidity()){ this.classList.add('opacity-80', 'cursor-not-allowed'); this.innerHTML='<i class=\'fas fa-spinner fa-spin mr-2\'></i> Memproses...'; }" class="btn-booking">
                            <i class="fas fa-calendar-check"></i> Reservasi Sekarang
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="btn-booking-login">
                            <i class="fas fa-sign-in-alt"></i> Login untuk Reservasi
                        </a>
                    @endauth
                </form>
            </div>
        </div>
    </div>

    <!-- REVIEWS SECTION -->
    <section class="section section-alt" id="reviews">
        <div class="container">
            <div style="text-align:center;margin-bottom:40px;" class="reveal">
                <span class="section-label">Ulasan Pelanggan</span>
                <h2 class="section-title">Apa Kata <em>Mereka</em>?</h2>
                @if(($cafe->total_reviews ?? 0) > 0)
                    <div style="display:inline-flex;align-items:center;gap:10px;margin-top:14px;background:white;padding:10px 20px;border-radius:9999px;box-shadow:var(--shadow-card);">
                        <span style="font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:var(--brown);">{{ number_format($cafe->avg_rating, 1) }}</span>
                        <div style="display:flex;gap:2px;">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($cafe->avg_rating))
                                    <i class="fas fa-star" style="color:#FFB400;"></i>
                                @elseif($i - 0.5 <= $cafe->avg_rating)
                                    <i class="fas fa-star-half-alt" style="color:#FFB400;"></i>
                                @else
                                    <i class="far fa-star" style="color:#FFB400;"></i>
                                @endif
                            @endfor
                        </div>
                        <span style="font-size:13px;color:var(--text-muted);font-weight:600;">dari {{ $cafe->total_reviews }} review</span>
                    </div>
                @endif
            </div>

            {{-- Review Form --}}
            @auth
                @if(Auth::user()->role === 'user')
                    @php
                        $userReview = DB::table('reviews')
                            ->where('user_id', Auth::id())
                            ->where('cafe_id', $cafe->id)
                            ->first();
                    @endphp
                    <div class="booking-card reveal" style="margin-bottom:32px;">
                        <h3 style="font-family:'Playfair Display',serif;font-size:20px;color:var(--brown);margin-bottom:16px;font-weight:700;">
                            <i class="fas fa-star" style="color:#FFB400;"></i>
                            {{ $userReview ? 'Edit Review Anda' : 'Berikan Review' }}
                        </h3>
                        <form action="{{ route('review.store', $cafe->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Rating</label>
                                <div id="ratingStars" style="display:inline-flex;gap:6px;padding:8px 0;">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="far fa-star review-star" data-value="{{ $i }}"
                                           style="font-size:32px;color:#FFB400;cursor:pointer;transition:transform 0.2s;"></i>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" id="ratingInput" value="{{ $userReview->rating ?? 5 }}" required>
                                <input type="hidden" id="currentRating" value="{{ $userReview->rating ?? 0 }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Komentar</label>
                                <textarea name="komentar" class="form-control-styled" rows="3" required minlength="5" maxlength="500"
                                          placeholder="Bagaimana pengalaman Anda di cafe ini?">{{ $userReview->komentar ?? '' }}</textarea>
                            </div>
                            <div class="form-group" style="display:flex;align-items:center;gap:8px;">
                                <input type="checkbox" name="is_anonymous" id="anonCheck" value="1" {{ ($userReview->is_anonymous ?? false) ? 'checked' : '' }}
                                       style="width:18px;height:18px;cursor:pointer;">
                                <label for="anonCheck" style="cursor:pointer;font-size:13px;color:var(--text-muted);">Posting sebagai anonim</label>
                            </div>
                            @if($userReview)
                                <button type="submit" class="btn-add">
                                    <i class="fas fa-save"></i> Update Review
                                </button>
                            @else
                                <button type="submit" class="btn-add">
                                    <i class="fas fa-paper-plane"></i> Kirim Review
                                </button>
                            @endif
                        </form>
                    </div>
                @endif
            @else
                <div style="text-align:center;background:white;padding:24px;border-radius:var(--radius-card);box-shadow:var(--shadow-card);margin-bottom:32px;">
                    <p style="color:var(--text-muted);">
                        <a href="{{ route('login') }}" style="color:var(--primary);font-weight:700;">Login</a>
                        untuk memberikan review.
                    </p>
                </div>
            @endauth

            {{-- Reviews List --}}
            <div id="reviewsList" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:20px;">
                {{-- Di-load via JS --}}
                <div style="grid-column:1/-1;text-align:center;padding:32px;color:var(--text-muted);">
                    <i class="fas fa-spinner fa-spin" style="font-size:24px;"></i>
                    <p style="margin-top:12px;">Memuat review...</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-brand"><i class="fas fa-coffee"></i> JakBar Cafe Hub</div>
            <div class="footer-copy">&copy; 2026 Jakarta Barat Cafe Hub. All rights reserved.</div>
        </div>
    </footer>

    {{-- ===== STICKY CART BAR ===== --}}
    @php
        $cartCount = is_array(session("cart.{$cafe->id}")) ? array_sum(array_column(session("cart.{$cafe->id}"), 'jumlah')) : 0;
    @endphp
    @if($cartCount > 0 && $cafe->is_open)
        <div id="stickyCart" style="position:fixed;bottom:24px;left:50%;transform:translateX(-50%);z-index:90;background:white;border-radius:9999px;padding:12px 24px;box-shadow:0 10px 40px rgba(42,33,25,0.2);display:flex;align-items:center;gap:14px;border:1px solid var(--border);max-width:90vw;">
            <div style="position:relative;">
                <i class="fas fa-shopping-cart" style="font-size:20px;color:var(--primary);"></i>
                <span style="position:absolute;top:-6px;right:-10px;background:var(--primary);color:#fff;border-radius:9999px;font-size:11px;font-weight:700;padding:2px 7px;min-width:20px;text-align:center;">{{ $cartCount }}</span>
            </div>
            <span style="font-size:14px;color:var(--brown);font-weight:600;">
                {{ $cartCount }} item di keranjang
            </span>
            <a href="{{ route('cart.index', ['cafe_id' => $cafe->id]) }}" style="background:var(--primary);color:#fff;padding:9px 18px;border-radius:9999px;font-size:13px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:all 0.25s;" onmouseover="this.style.background='var(--primary-dark)';this.style.transform='translateY(-1px)'" onmouseout="this.style.background='var(--primary)';this.style.transform='translateY(0)'">
                Lihat <i class="fas fa-arrow-right" style="font-size:11px;"></i>
            </a>
        </div>
    @endif

    {{-- ===== TOAST NOTIFICATION ===== --}}
    <div id="toastContainer" style="position:fixed;top:90px;right:20px;z-index:1000;display:flex;flex-direction:column;gap:10px;pointer-events:none;"></div>

    <style>
        .toast {
            background:white;
            border-radius:14px;
            padding:14px 18px;
            box-shadow:0 10px 30px rgba(42,33,25,0.15);
            display:flex;align-items:center;gap:12px;
            min-width:280px;max-width:380px;
            border-left:4px solid var(--sage);
            animation:toastIn 0.4s cubic-bezier(0.175,0.885,0.32,1.275);
            pointer-events:auto;
            font-size:13.5px;
        }
        .toast.error { border-left-color:#b84030; }
        .toast.leaving { animation:toastOut 0.3s ease forwards; }
        .toast-icon { width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;background:var(--sage);color:#fff; }
        .toast.error .toast-icon { background:#b84030; }
        .toast-content { flex:1; }
        .toast-title { font-weight:700;color:var(--brown);margin-bottom:2px; }
        .toast-msg { color:var(--muted);font-size:12px;line-height:1.4; }
        @keyframes toastIn { from { opacity:0; transform:translateX(40px); } to { opacity:1; transform:translateX(0); } }
        @keyframes toastOut { to { opacity:0; transform:translateX(40px); } }
    </style>

    {{-- ===== QUICK ADD MODAL ===== --}}
    <div id="quickAddModal" class="hidden" style="position:fixed;inset:0;z-index:200;background:rgba(42,33,25,0.6);backdrop-filter:blur(4px);display:none;align-items:center;justify-content:center;padding:20px;">
        <div style="background:white;border-radius:24px;max-width:380px;width:100%;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,0.3);">
            <div id="quickAddHeader" style="padding:20px 24px;display:flex;align-items:center;gap:14px;background:var(--bg-sec);border-bottom:1px solid var(--border);">
                <img id="quickAddImg" src="" style="width:56px;height:56px;border-radius:14px;object-fit:cover;background:var(--border);">
                <div style="flex:1;">
                    <div id="quickAddName" style="font-family:'Playfair Display',serif;font-size:17px;font-weight:700;color:var(--brown);"></div>
                    <div id="quickAddPrice" style="font-size:13px;color:var(--primary);font-weight:700;margin-top:2px;"></div>
                </div>
                <button onclick="closeQuickAdd()" style="background:none;border:none;color:var(--muted);cursor:pointer;font-size:20px;width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;transition:background 0.2s;" onmouseover="this.style.background='rgba(42,33,25,0.08)'" onmouseout="this.style.background='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="quickAddForm" method="POST" style="padding:24px;">
                @csrf
                <input type="hidden" name="menu_id" id="quickAddMenuId">
                <input type="hidden" name="jumlah" id="quickAddQty" value="1">

                <div style="text-align:center;margin-bottom:18px;">
                    <p style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em;font-weight:700;margin-bottom:14px;">Pilih Jumlah</p>
                    <div style="display:inline-flex;align-items:center;gap:16px;background:var(--bg);border-radius:9999px;padding:6px;">
                        <button type="button" onclick="changeQuickAddQty(-1)" style="width:42px;height:42px;border-radius:50%;border:none;background:white;color:var(--brown);font-size:20px;font-weight:700;cursor:pointer;box-shadow:0 2px 8px rgba(42,33,25,0.06);">−</button>
                        <span id="quickAddQtyDisplay" style="font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:var(--brown);min-width:48px;text-align:center;">1</span>
                        <button type="button" onclick="changeQuickAddQty(1)" style="width:42px;height:42px;border-radius:50%;border:none;background:white;color:var(--brown);font-size:20px;font-weight:700;cursor:pointer;box-shadow:0 2px 8px rgba(42,33,25,0.06);">+</button>
                    </div>
                </div>

                <div style="background:var(--bg);border-radius:14px;padding:14px 18px;display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                    <span style="font-size:12px;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Subtotal</span>
                    <span id="quickAddSubtotal" style="font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:var(--primary);">Rp 0</span>
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="button" onclick="closeQuickAdd()" style="flex:1;padding:13px;border-radius:9999px;border:1.5px solid var(--border);background:white;color:var(--brown);font-weight:600;font-size:13.5px;cursor:pointer;font-family:inherit;">Batal</button>
                    <button type="submit" class="btn-add" style="flex:1.4;padding:13px;border-radius:9999px;border:none;background:var(--primary);color:white;font-weight:700;font-size:13.5px;cursor:pointer;font-family:inherit;justify-content:center;">
                        <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Navbar scroll
        const nav = document.getElementById('mainNavbar');
        window.addEventListener('scroll', () => nav.classList.toggle('scrolled', window.scrollY > 40), { passive: true });

        // Reveal on scroll
        const observer = new IntersectionObserver(entries => {
            entries.forEach(e => { if(e.isIntersecting){ e.target.classList.add('visible'); observer.unobserve(e.target); } });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // Mobile menu toggle
        const toggler = document.getElementById('navToggler');
        const mobileMenu = document.getElementById('mobileMenu');
        const toggleIcon = document.getElementById('toggleIcon');
        toggler.addEventListener('click', () => {
            mobileMenu.classList.toggle('open');
            toggleIcon.className = mobileMenu.classList.contains('open') ? 'fas fa-times' : 'fas fa-bars';
        });

        // ===== QUICK CATEGORY NAV =====
        // Aktifkan chip berdasarkan section yang terlihat di viewport
        (function() {
            const chips = document.querySelectorAll('.quick-nav-chip');
            if (!chips.length) return;

            const sections = Array.from(document.querySelectorAll('[id^="kategori-"]'));
            if (!sections.length) return;

            // Smooth scroll saat chip diklik
            chips.forEach(chip => {
                chip.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    if (href && href.startsWith('#') && href.length > 1) {
                        const target = document.querySelector(href);
                        if (target) {
                            e.preventDefault();
                            const offset = 140; // nav + quick nav height
                            const top = target.getBoundingClientRect().top + window.pageYOffset - offset;
                            window.scrollTo({ top, behavior: 'smooth' });
                            history.replaceState(null, '', href);
                        }
                    }
                });
            });

            // Highlight chip aktif saat scroll
            const setActive = () => {
                const scrollPos = window.scrollY + 200; // offset for sticky nav
                let activeKat = 'all';

                for (const sec of sections) {
                    if (sec.offsetTop <= scrollPos) {
                        activeKat = sec.id.replace('kategori-', '');
                    }
                }

                // Kalau di atas section pertama, set ke "all"
                if (sections.length && window.scrollY < sections[0].offsetTop - 200) {
                    activeKat = 'all';
                }

                chips.forEach(chip => {
                    if (chip.dataset.kat === activeKat) {
                        chip.style.background = 'var(--primary)';
                        chip.style.color = '#fff';
                        chip.style.borderColor = 'var(--primary)';
                        chip.classList.add('active');
                    } else {
                        chip.style.background = 'var(--surface)';
                        chip.style.color = 'var(--text)';
                        chip.style.borderColor = 'var(--border)';
                        chip.classList.remove('active');
                    }
                });
            };

            window.addEventListener('scroll', setActive, { passive: true });
            setActive();
        })();

        // ===== SEARCH HIGHLIGHT =====
        // Highlight kata yang dicari di nama menu & deskripsi
        (function() {
            const term = new URLSearchParams(window.location.search).get('q');
            if (!term || term.length < 2) return;

            const re = new RegExp('(' + term.replace(/[.*+?^${}()|[\\]\\]/g, '\\$&') + ')', 'gi');
            document.querySelectorAll('.menu-card-name, .menu-desc').forEach(el => {
                if (el.dataset.highlighted) return;
                el.dataset.highlighted = '1';
                const html = el.innerHTML;
                el.innerHTML = html.replace(re, '<mark style="background:rgba(232,147,90,0.25);color:inherit;padding:1px 3px;border-radius:4px;font-weight:600;">$1</mark>');
            });
        })();


        // ===== AUTO-SCROLL TO HASH =====
        // Jika URL punya #kategori-..., scroll ke section setelah page load
        window.addEventListener('load', () => {
            if (window.location.hash && window.location.hash.startsWith('#kategori-')) {
                const target = document.querySelector(window.location.hash);
                if (target) {
                    setTimeout(() => {
                        const offset = 140;
                        const top = target.getBoundingClientRect().top + window.pageYOffset - offset;
                        window.scrollTo({ top, behavior: 'smooth' });
                    }, 100);
                }
            }
        });

        // ===== TOAST NOTIFICATION =====
        // Triggered saat ?added=1 dari redirect cart.add
        (function() {
            const params = new URLSearchParams(window.location.search);
            if (params.get('added')) {
                const msg = params.get('msg') || 'Item berhasil ditambahkan ke keranjang!';
                showToast('Berhasil!', msg, 'success');
                // Bersihkan query param dari URL tanpa reload
                const url = new URL(window.location);
                url.searchParams.delete('added');
                url.searchParams.delete('msg');
                history.replaceState(null, '', url);
            }
            if (params.get('error')) {
                const msg = params.get('error') || 'Terjadi kesalahan.';
                showToast('Gagal', msg, 'error');
                const url = new URL(window.location);
                url.searchParams.delete('error');
                history.replaceState(null, '', url);
            }
        })();

        function showToast(title, msg, type) {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            const toast = document.createElement('div');
            toast.className = 'toast ' + (type === 'error' ? 'error' : '');
            const icon = type === 'error' ? 'fa-exclamation-circle' : 'fa-check';
            toast.innerHTML = `
                <div class="toast-icon"><i class="fas ${icon}"></i></div>
                <div class="toast-content">
                    <div class="toast-title">${title}</div>
                    <div class="toast-msg">${msg}</div>
                </div>
            `;
            container.appendChild(toast);
            setTimeout(() => {
                toast.classList.add('leaving');
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        // ===== QUICK ADD MODAL =====
        // Ubah tombol "Tambah" jadi trigger modal dengan quantity selector
        document.querySelectorAll('.btn-add').forEach(btn => {
            // Hanya intercept tombol yang punya form add-to-cart
            const form = btn.closest('form');
            if (!form || !form.action.includes('keranjang/tambah')) return;

            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const menuIdInput = form.querySelector('input[name="menu_id"]');
                const qtyInput    = form.querySelector('input[name="jumlah"]');
                if (!menuIdInput) return;

                // Ambil data menu dari card
                const card = form.closest('.menu-card');
                const name = card?.querySelector('.menu-card-name')?.textContent || '';
                const priceText = card?.querySelector('.menu-price')?.textContent || 'Rp 0';
                const img = card?.querySelector('.menu-card-img')?.src || '';

                // Parse harga
                const price = parseInt(priceText.replace(/[^0-9]/g, '')) || 0;

                openQuickAdd(menuIdInput.value, name, price, img);
            });
        });

        let quickAddPrice = 0;
        function openQuickAdd(menuId, name, price, img) {
            quickAddPrice = price;
            document.getElementById('quickAddMenuId').value = menuId;
            document.getElementById('quickAddName').textContent = name;
            document.getElementById('quickAddPrice').textContent = 'Rp ' + price.toLocaleString('id-ID');
            document.getElementById('quickAddImg').src = img;
            document.getElementById('quickAddQty').value = 1;
            document.getElementById('quickAddQtyDisplay').textContent = 1;
            updateQuickAddSubtotal();
            document.getElementById('quickAddForm').action = '{{ route('cart.add', ['cafe_id' => $cafe->id]) }}';
            const modal = document.getElementById('quickAddModal');
            modal.style.display = 'flex';
            setTimeout(() => modal.classList.remove('hidden'), 10);
        }

        function closeQuickAdd() {
            const modal = document.getElementById('quickAddModal');
            modal.style.display = 'none';
            modal.classList.add('hidden');
        }

        function changeQuickAddQty(delta) {
            const input = document.getElementById('quickAddQty');
            const display = document.getElementById('quickAddQtyDisplay');
            let val = parseInt(input.value) || 1;
            val = Math.max(1, Math.min(99, val + delta));
            input.value = val;
            display.textContent = val;
            updateQuickAddSubtotal();
        }

        function updateQuickAddSubtotal() {
            const qty = parseInt(document.getElementById('quickAddQty').value) || 1;
            const subtotal = quickAddPrice * qty;
            document.getElementById('quickAddSubtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        }

        // ESC to close
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeQuickAdd();
        });

        // ===== FAVORITE BUTTON =====
        const favBtn = document.getElementById('favBtn');
        if (favBtn) {
            const cafeId = favBtn.dataset.cafeId;
            // Cek status favorit saat load
            fetch(`/cafe/${cafeId}/favorite/check`)
                .then(r => r.json())
                .then(data => updateFavUI(data.is_favorite))
                .catch(() => {});

            favBtn.addEventListener('click', function() {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
                    || document.querySelector('input[name="_token"]')?.value;
                fetch(`/cafe/${cafeId}/favorite`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        updateFavUI(data.is_favorite);
                        showToast(data.is_favorite ? 'Ditambahkan!' : 'Dihapus', data.message, 'success');
                    } else if (data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        showToast('Error', data.message, 'error');
                    }
                })
                .catch(err => showToast('Error', 'Gagal memproses', 'error'));
            });

            function updateFavUI(isFav) {
                const icon = document.getElementById('favIcon');
                const text = document.getElementById('favText');
                if (isFav) {
                    icon.className = 'fas fa-heart';
                    icon.style.color = '#E84040';
                    text.textContent = 'Favorit';
                    favBtn.style.background = 'rgba(232,64,64,0.12)';
                    favBtn.style.borderColor = '#E84040';
                } else {
                    icon.className = 'far fa-heart';
                    icon.style.color = 'var(--primary)';
                    text.textContent = 'Favorit';
                    favBtn.style.background = 'rgba(255,255,255,0.85)';
                    favBtn.style.borderColor = 'var(--border)';
                }
            }
        }

        // ===== RATING STARS =====
        const ratingStars = document.querySelectorAll('.review-star');
        const ratingInput = document.getElementById('ratingInput');
        const currentRating = parseInt(document.getElementById('currentRating')?.value || 0);

        function setStars(value) {
            ratingStars.forEach((star, idx) => {
                if (idx < value) {
                    star.classList.remove('far');
                    star.classList.add('fas');
                } else {
                    star.classList.remove('fas');
                    star.classList.add('far');
                }
            });
            if (ratingInput) ratingInput.value = value;
        }

        if (ratingStars.length > 0) {
            // Set initial value
            setStars(currentRating > 0 ? currentRating : 5);

            ratingStars.forEach((star, idx) => {
                star.addEventListener('mouseenter', () => setStars(idx + 1));
                star.addEventListener('mouseleave', () => {
                    const cur = parseInt(ratingInput.value);
                    setStars(cur);
                });
                star.addEventListener('click', () => {
                    setStars(idx + 1);
                    // animate
                    star.style.transform = 'scale(1.3)';
                    setTimeout(() => star.style.transform = 'scale(1)', 200);
                });
            });
        }

        // ===== LOAD REVIEWS =====
        const reviewsList = document.getElementById('reviewsList');
        if (reviewsList) {
            const cafeIdForReview = '{{ $cafe->id }}';
            fetch(`/cafe/${cafeIdForReview}/reviews`)
                .then(r => r.json())
                .then(reviews => {
                    if (reviews.length === 0) {
                        reviewsList.innerHTML = `
                            <div style="grid-column:1/-1;text-align:center;padding:48px 20px;background:white;border-radius:var(--radius-card);">
                                <i class="fas fa-comment-slash" style="font-size:42px;color:var(--muted);opacity:0.5;display:block;margin-bottom:12px;"></i>
                                <h4 style="font-family:'Playfair Display',serif;color:var(--brown);margin-bottom:8px;">Belum ada review</h4>
                                <p style="color:var(--text-muted);font-size:14px;">Jadilah yang pertama memberi review!</p>
                            </div>
                        `;
                        return;
                    }

                    reviewsList.innerHTML = reviews.map(r => {
                        const stars = Array.from({length: 5}, (_, i) =>
                            i < r.rating
                                ? '<i class="fas fa-star" style="color:#FFB400;font-size:13px;"></i>'
                                : '<i class="far fa-star" style="color:#FFB400;font-size:13px;"></i>'
                        ).join('');
                        const date = new Date(r.created_at);
                        const dateStr = date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
                        return `
                            <div style="background:white;border-radius:var(--radius-card);padding:20px;box-shadow:var(--shadow-card);">
                                <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                                    <div style="width:42px;height:42px;border-radius:50%;background:var(--bg-secondary);display:flex;align-items:center;justify-content:center;color:var(--brown);font-weight:700;font-family:'Playfair Display',serif;font-size:18px;">
                                        ${r.user_name.charAt(0).toUpperCase()}
                                    </div>
                                    <div style="flex:1;">
                                        <div style="font-weight:700;color:var(--brown);font-size:14px;">${r.user_name}</div>
                                        <div style="display:inline-flex;gap:1px;margin-top:2px;">${stars}</div>
                                    </div>
                                    <div style="font-size:11px;color:var(--text-muted);">${dateStr}</div>
                                </div>
                                <p style="font-size:13.5px;line-height:1.6;color:var(--text);">${r.komentar.replace(/</g, '&lt;').replace(/>/g, '&gt;')}</p>
                            </div>
                        `;
                    }).join('');
                })
                .catch(() => {
                    reviewsList.innerHTML = '<div style="grid-column:1/-1;text-align:center;color:var(--text-muted);">Gagal memuat review.</div>';
                });
        }
    </script>
</body>
</html>