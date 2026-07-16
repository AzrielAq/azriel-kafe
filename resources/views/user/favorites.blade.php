<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Favorit — JakBar Cafe Hub</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg: #F7EAD9; --bg-secondary: #F0DCC8; --surface: #FFFFFF;
            --primary: #E8935A; --primary-dark: #D07A42;
            --sage: #7C8A5C; --brown: #3A2A1D;
            --text: #2A2119; --text-muted: #7A6355;
            --border: rgba(42,33,25,0.10);
            --shadow-card: 0 2px 16px rgba(42,33,25,0.09);
            --radius-card: 20px; --radius-pill: 9999px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); line-height: 1.6; min-height: 100vh; }
        h1, h2, h3 { font-family: 'Playfair Display', serif; line-height: 1.2; }
        a { text-decoration: none; color: inherit; }
        img { display: block; max-width: 100%; }
        .container { max-width: 1180px; margin-inline: auto; padding-inline: 24px; }

        /* Navbar */
        .navbar { position: sticky; top: 0; z-index: 100; background: rgba(247,234,217,0.95); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border); padding: 14px 0; }
        .navbar-inner { max-width: 1180px; margin-inline: auto; padding-inline: 24px; display: flex; align-items: center; justify-content: space-between; }
        .navbar-brand { display: flex; align-items: center; gap: 10px; font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: var(--brown); }
        .brand-icon { width: 36px; height: 36px; border-radius: 50%; background: var(--primary); color: #fff; display: flex; align-items: center; justify-content: center; }
        .navbar-nav { display: flex; gap: 24px; list-style: none; align-items: center; }
        .navbar-nav a { font-size: 14px; font-weight: 500; color: var(--text); transition: color 0.2s; }
        .navbar-nav a:hover, .navbar-nav a.active { color: var(--primary); }
        .btn-nav { background: var(--primary); color: #fff !important; padding: 8px 18px; border-radius: var(--radius-pill); font-weight: 600; font-size: 13px; }

        /* Page Header */
        .page-header { padding: 48px 0 32px; text-align: center; }
        .page-label { font-size: 11px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: var(--text-muted); }
        .page-title { font-size: 38px; color: var(--brown); margin-top: 12px; font-weight: 700; }
        .page-title em { color: var(--primary); font-style: italic; }
        .page-subtitle { color: var(--text-muted); margin-top: 8px; font-size: 14px; }

        /* Cafe Grid */
        .cafe-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; padding: 32px 0 64px; }

        .cafe-card { background: white; border-radius: var(--radius-card); overflow: hidden; box-shadow: var(--shadow-card); transition: all 0.3s ease; position: relative; }
        .cafe-card:hover { transform: translateY(-4px); box-shadow: 0 8px 32px rgba(42,33,25,0.15); }
        .cafe-card-img { width: 100%; height: 200px; object-fit: cover; background: var(--bg-secondary); }
        .cafe-card-badge { position: absolute; top: 14px; right: 14px; background: rgba(255,255,255,0.95); backdrop-filter: blur(8px); padding: 6px 14px; border-radius: var(--radius-pill); font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px; }
        .badge-open { color: var(--sage); }
        .badge-closed { color: #b84030; }
        .cafe-card-body { padding: 20px; }
        .cafe-card-name { font-family: 'Playfair Display', serif; font-size: 19px; font-weight: 700; color: var(--brown); margin-bottom: 6px; }
        .cafe-card-address { font-size: 13px; color: var(--text-muted); display: flex; align-items: flex-start; gap: 6px; margin-bottom: 10px; }
        .cafe-card-rating { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; color: var(--text-muted); margin-bottom: 14px; }
        .cafe-card-rating .stars { color: #FFB400; }
        .cafe-card-actions { display: flex; gap: 8px; }
        .btn-view { flex: 1; padding: 10px; border-radius: var(--radius-pill); background: var(--primary); color: #fff; font-size: 12.5px; font-weight: 700; text-align: center; transition: all 0.25s; }
        .btn-view:hover { background: var(--primary-dark); }
        .btn-remove { padding: 10px 14px; border-radius: var(--radius-pill); background: white; color: #E84040; border: 1.5px solid rgba(232,64,64,0.3); font-size: 12.5px; font-weight: 700; cursor: pointer; transition: all 0.25s; }
        .btn-remove:hover { background: rgba(232,64,64,0.1); border-color: #E84040; }

        /* Empty state */
        .empty-state { background: white; border-radius: var(--radius-card); padding: 64px 32px; text-align: center; box-shadow: var(--shadow-card); margin: 32px 0 64px; }
        .empty-state i { font-size: 56px; color: var(--text-muted); opacity: 0.4; display: block; margin-bottom: 16px; }
        .empty-state h3 { font-size: 22px; color: var(--brown); margin-bottom: 8px; }
        .empty-state p { color: var(--text-muted); margin-bottom: 24px; }
        .empty-state a { display: inline-flex; align-items: center; gap: 8px; background: var(--primary); color: #fff; padding: 12px 28px; border-radius: var(--radius-pill); font-weight: 700; transition: all 0.25s; }
        .empty-state a:hover { background: var(--primary-dark); }

        /* Alert */
        .alert { padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 14px; }
        .alert-success { background: rgba(124,138,92,0.15); color: var(--sage); border-left: 4px solid var(--sage); }
        .alert-error { background: rgba(232,64,64,0.10); color: #b84030; border-left: 4px solid #b84030; }

        @media (max-width: 640px) {
            .page-title { font-size: 28px; }
            .navbar-nav { gap: 12px; font-size: 13px; }
            .navbar-nav a:not(.btn-nav) { display: none; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ url('/') }}" class="navbar-brand">
                <div class="brand-icon"><i class="fas fa-coffee"></i></div>
                JakBar Cafe Hub
            </a>
            <ul class="navbar-nav">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ route('favorit.index') }}" class="active">Favorit</a></li>
                <li><a href="{{ route('order.index') }}">Pesanan</a></li>
                <li><a href="{{ route('notifications.index') }}">Notifikasi</a></li>
                <li><a href="{{ route('profil.index') }}" class="btn-nav"><i class="fas fa-user"></i> Profil</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <div class="page-header">
            <span class="page-label">Wishlist Saya</span>
            <h1 class="page-title">Cafe <em>Favorit</em></h1>
            <p class="page-subtitle">{{ $favorites->count() }} cafe tersimpan di daftar favorit Anda</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        @if($favorites->isEmpty())
            <div class="empty-state">
                <i class="far fa-heart"></i>
                <h3>Belum Ada Favorit</h3>
                <p>Anda belum menambahkan cafe ke favorit. Yuk, cari cafe yang Anda suka!</p>
                <a href="{{ url('/') }}"><i class="fas fa-search"></i> Cari Cafe Sekarang</a>
            </div>
        @else
            <div class="cafe-grid">
                @foreach($favorites as $cafe)
                    <div class="cafe-card" id="fav-{{ $cafe->id }}">
                        <img src="{{ $cafe->foto_profil ?? 'https://images.unsplash.com/photo-1453614512568-c4024d13c247?w=600' }}"
                             class="cafe-card-img" alt="{{ $cafe->nama }}"
                             onerror="this.src='https://images.unsplash.com/photo-1453614512568-c4024d13c247?w=600'">

                        <div class="cafe-card-badge {{ $cafe->is_open ? 'badge-open' : 'badge-closed' }}">
                            <i class="fas fa-{{ $cafe->is_open ? 'door-open' : 'door-closed' }}"></i>
                            {{ $cafe->is_open ? 'BUKA' : 'TUTUP' }}
                        </div>

                        <div class="cafe-card-body">
                            <h3 class="cafe-card-name">{{ $cafe->nama }}</h3>
                            <p class="cafe-card-address">
                                <i class="fas fa-map-marker-alt" style="color:var(--primary);margin-top:3px;"></i>
                                {{ $cafe->alamat }}
                            </p>
                            <div class="cafe-card-rating">
                                <span class="stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($cafe->avg_rating ?? 0))
                                            <i class="fas fa-star"></i>
                                        @elseif($i - 0.5 <= ($cafe->avg_rating ?? 0))
                                            <i class="fas fa-star-half-alt"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </span>
                                <span>{{ number_format($cafe->avg_rating ?? 0, 1) }} ({{ $cafe->total_reviews ?? 0 }} review)</span>
                            </div>
                            <div class="cafe-card-actions">
                                <a href="{{ route('cafe.detail', $cafe->id) }}" class="btn-view">Lihat Cafe</a>
                                <button type="button" class="btn-remove" onclick="removeFav('{{ $cafe->id }}', '{{ addslashes($cafe->nama) }}')">
                                    <i class="fas fa-heart-crack"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <script>
        function removeFav(cafeId, nama) {
            if (!confirm(`Hapus "${nama}" dari favorit?`)) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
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
                    const card = document.getElementById(`fav-${cafeId}`);
                    if (card) {
                        card.style.transition = 'all 0.3s';
                        card.style.transform = 'scale(0.9)';
                        card.style.opacity = '0';
                        setTimeout(() => card.remove(), 300);
                    }
                }
            })
            .catch(err => alert('Gagal menghapus favorit.'));
        }
    </script>
</body>
</html>