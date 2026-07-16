<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi — JakBar Cafe Hub</title>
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
        .container { max-width: 880px; margin-inline: auto; padding-inline: 24px; }

        .navbar { position: sticky; top: 0; z-index: 100; background: rgba(247,234,217,0.95); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border); padding: 14px 0; }
        .navbar-inner { max-width: 1180px; margin-inline: auto; padding-inline: 24px; display: flex; align-items: center; justify-content: space-between; }
        .navbar-brand { display: flex; align-items: center; gap: 10px; font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: var(--brown); }
        .brand-icon { width: 36px; height: 36px; border-radius: 50%; background: var(--primary); color: #fff; display: flex; align-items: center; justify-content: center; }
        .navbar-nav { display: flex; gap: 24px; list-style: none; align-items: center; }
        .navbar-nav a { font-size: 14px; font-weight: 500; color: var(--text); transition: color 0.2s; }
        .navbar-nav a:hover, .navbar-nav a.active { color: var(--primary); }
        .btn-nav { background: var(--primary); color: #fff !important; padding: 8px 18px; border-radius: var(--radius-pill); font-weight: 600; font-size: 13px; }

        .page-header { padding: 48px 0 32px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; }
        .page-label { font-size: 11px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: var(--text-muted); }
        .page-title { font-size: 32px; color: var(--brown); margin-top: 8px; font-weight: 700; }
        .page-title em { color: var(--primary); font-style: italic; }
        .btn-mark-all { background: white; color: var(--brown); padding: 10px 18px; border-radius: var(--radius-pill); border: 1.5px solid var(--border); font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .btn-mark-all:hover { border-color: var(--primary); color: var(--primary); }

        .notif-list { display: flex; flex-direction: column; gap: 10px; padding-bottom: 32px; }
        .notif-item { background: white; border-radius: 14px; padding: 16px 18px; display: flex; align-items: flex-start; gap: 14px; box-shadow: var(--shadow-card); border-left: 4px solid var(--primary); transition: all 0.25s; }
        .notif-item:hover { transform: translateX(4px); box-shadow: 0 4px 20px rgba(42,33,25,0.12); }
        .notif-item.success { border-left-color: var(--sage); }
        .notif-item.warning { border-left-color: #E8B14D; }
        .notif-item.danger { border-left-color: #b84030; }
        .notif-item.info { border-left-color: #5B95D9; }
        .notif-icon { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
        .notif-icon.primary { background: rgba(232,147,90,0.12); color: var(--primary); }
        .notif-icon.success { background: rgba(124,138,92,0.15); color: var(--sage); }
        .notif-icon.warning { background: rgba(232,177,77,0.15); color: #C8902E; }
        .notif-icon.danger { background: rgba(232,64,64,0.12); color: #b84030; }
        .notif-icon.info { background: rgba(91,149,217,0.15); color: #4078B8; }
        .notif-body { flex: 1; min-width: 0; }
        .notif-title { font-size: 14px; font-weight: 700; color: var(--brown); margin-bottom: 4px; }
        .notif-msg { font-size: 13px; color: var(--text); line-height: 1.55; }
        .notif-time { font-size: 11px; color: var(--text-muted); margin-top: 6px; }
        .notif-delete { background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 6px; border-radius: 50%; transition: all 0.2s; }
        .notif-delete:hover { background: rgba(232,64,64,0.1); color: #b84030; }

        .pagination { display: flex; justify-content: center; gap: 6px; margin: 24px 0 48px; }
        .pagination a, .pagination span { padding: 8px 14px; border-radius: 10px; background: white; color: var(--text); font-size: 13px; font-weight: 600; box-shadow: var(--shadow-card); }
        .pagination a:hover { background: var(--primary); color: #fff; }
        .pagination .active { background: var(--primary); color: #fff; }

        .empty-state { background: white; border-radius: var(--radius-card); padding: 64px 32px; text-align: center; box-shadow: var(--shadow-card); margin-bottom: 48px; }
        .empty-state i { font-size: 56px; color: var(--text-muted); opacity: 0.4; display: block; margin-bottom: 16px; }
        .empty-state h3 { font-size: 22px; color: var(--brown); margin-bottom: 8px; }

        @media (max-width: 640px) {
            .page-title { font-size: 24px; }
            .notif-item { padding: 14px; }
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
                <li><a href="{{ route('order.index') }}">Pesanan</a></li>
                <li><a href="{{ route('notifications.index') }}" class="active">Notifikasi</a></li>
                <li><a href="{{ route('profil.index') }}" class="btn-nav"><i class="fas fa-user"></i> Profil</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <div class="page-header">
            <div>
                <span class="page-label">Inbox</span>
                <h1 class="page-title">Notifikasi <em>Saya</em></h1>
            </div>
            @if($notifications->total() > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-mark-all"><i class="fas fa-check-double"></i> Tandai Semua Dibaca</button>
                </form>
            @endif
        </div>

        @if($notifications->isEmpty())
            <div class="empty-state">
                <i class="far fa-bell"></i>
                <h3>Tidak Ada Notifikasi</h3>
                <p>Anda akan menerima notifikasi saat ada pesanan, booking, atau promo menarik.</p>
            </div>
        @else
            <div class="notif-list">
                @foreach($notifications as $n)
                    <div class="notif-item {{ $n->warna }}" id="notif-{{ $n->id }}">
                        <div class="notif-icon {{ $n->warna }}">
                            <i class="fas fa-{{ $n->icon }}"></i>
                        </div>
                        <div class="notif-body">
                            <div class="notif-title">{{ $n->judul }}</div>
                            <div class="notif-msg">{{ $n->pesan }}</div>
                            <div class="notif-time"><i class="far fa-clock"></i> {{ $n->created_at->diffForHumans() }}</div>
                        </div>
                        @if($n->link && $n->link !== '/')
                            <a href="{{ $n->link }}" style="color:var(--primary);font-size:12px;font-weight:600;align-self:center;"><i class="fas fa-arrow-right"></i></a>
                        @endif
                        <button type="button" class="notif-delete" onclick="deleteNotif({{ $n->id }})" title="Hapus">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endforeach
            </div>

            <div class="pagination">
                {{ $notifications->links() }}
            </div>
        @endif
    </main>

    <script>
        function deleteNotif(id) {
            if (!confirm('Hapus notifikasi ini?')) return;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            fetch(`/notifications/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const el = document.getElementById(`notif-${id}`);
                    if (el) {
                        el.style.transition = 'all 0.3s';
                        el.style.transform = 'translateX(40px)';
                        el.style.opacity = '0';
                        setTimeout(() => el.remove(), 300);
                    }
                }
            });
        }
    </script>
</body>
</html>