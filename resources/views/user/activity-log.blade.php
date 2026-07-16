<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Log — JakBar Cafe Hub</title>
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
        .container { max-width: 980px; margin-inline: auto; padding-inline: 24px; }

        .navbar { position: sticky; top: 0; z-index: 100; background: rgba(247,234,217,0.95); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border); padding: 14px 0; }
        .navbar-inner { max-width: 1180px; margin-inline: auto; padding-inline: 24px; display: flex; align-items: center; justify-content: space-between; }
        .navbar-brand { display: flex; align-items: center; gap: 10px; font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: var(--brown); }
        .brand-icon { width: 36px; height: 36px; border-radius: 50%; background: var(--primary); color: #fff; display: flex; align-items: center; justify-content: center; }
        .navbar-nav { display: flex; gap: 24px; list-style: none; align-items: center; }
        .navbar-nav a { font-size: 14px; font-weight: 500; color: var(--text); }
        .navbar-nav a:hover, .navbar-nav a.active { color: var(--primary); }
        .btn-nav { background: var(--primary); color: #fff !important; padding: 8px 18px; border-radius: var(--radius-pill); font-weight: 600; font-size: 13px; }

        .page-header { padding: 48px 0 24px; }
        .page-label { font-size: 11px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: var(--text-muted); }
        .page-title { font-size: 32px; color: var(--brown); margin-top: 8px; font-weight: 700; }
        .page-title em { color: var(--primary); font-style: italic; }

        .filter-bar { background: white; padding: 18px; border-radius: 14px; margin-bottom: 18px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center; box-shadow: var(--shadow-card); }
        .filter-bar select, .filter-bar input { padding: 9px 14px; border: 1.5px solid var(--border); border-radius: var(--radius-pill); font-family: inherit; font-size: 13px; background: white; }
        .filter-bar input { flex: 1; min-width: 180px; }
        .filter-bar button { background: var(--primary); color: white; padding: 9px 18px; border-radius: var(--radius-pill); border: none; cursor: pointer; font-size: 13px; font-weight: 600; }
        .filter-bar a { font-size: 12px; color: var(--text-muted); }

        .timeline { position: relative; padding-left: 36px; padding-bottom: 48px; }
        .timeline::before { content: ''; position: absolute; left: 16px; top: 12px; bottom: 12px; width: 2px; background: var(--border); }
        .log-item { position: relative; background: white; border-radius: 12px; padding: 14px 18px; margin-bottom: 12px; box-shadow: var(--shadow-card); transition: transform 0.2s; }
        .log-item:hover { transform: translateX(4px); }
        .log-item::before { content: ''; position: absolute; left: -28px; top: 18px; width: 12px; height: 12px; border-radius: 50%; background: var(--primary); border: 3px solid var(--bg); z-index: 1; }
        .log-item.success::before { background: var(--sage); }
        .log-item.warning::before { background: #E8B14D; }
        .log-item.danger::before { background: #b84030; }
        .log-item.secondary::before { background: var(--text-muted); }
        .log-icon { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
        .log-icon i { font-size: 11px; }
        .log-desc { font-size: 14px; color: var(--text); margin-top: 4px; }
        .log-time { font-size: 11px; color: var(--text-muted); margin-top: 6px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .log-ip { font-family: 'Courier New', monospace; font-size: 11px; background: var(--bg); padding: 2px 8px; border-radius: 6px; }

        .pagination { display: flex; justify-content: center; gap: 6px; }
        .pagination a, .pagination span { padding: 8px 14px; border-radius: 10px; background: white; color: var(--text); font-size: 13px; font-weight: 600; box-shadow: var(--shadow-card); }
        .pagination a:hover { background: var(--primary); color: #fff; }
        .pagination .active { background: var(--primary); color: #fff; }

        .empty-state { background: white; border-radius: var(--radius-card); padding: 64px 32px; text-align: center; box-shadow: var(--shadow-card); }
        .empty-state i { font-size: 56px; color: var(--text-muted); opacity: 0.4; display: block; margin-bottom: 16px; }

        @media (max-width: 640px) {
            .page-title { font-size: 24px; }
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
                <li><a href="{{ route('profil.index') }}">Profil</a></li>
                <li><a href="{{ route('activity-log.index') }}" class="active">Aktivitas</a></li>
                <li><a href="{{ route('profil.index') }}" class="btn-nav"><i class="fas fa-user"></i> Akun</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <div class="page-header">
            <span class="page-label">Audit Trail</span>
            <h1 class="page-title">Log <em>Aktivitas</em></h1>
        </div>

        <form class="filter-bar" method="GET">
            <select name="action">
                <option value="">— Semua Aksi —</option>
                @foreach($actions as $a)
                    <option value="{{ $a }}" {{ request('action') == $a ? 'selected' : '' }}>
                        {{ \App\Helpers\ActivityLogger::getActionLabel($a) }}
                    </option>
                @endforeach
            </select>
            <input type="date" name="from" value="{{ request('from') }}" placeholder="Dari tanggal">
            <input type="date" name="to" value="{{ request('to') }}" placeholder="Sampai tanggal">
            <button type="submit"><i class="fas fa-filter"></i> Filter</button>
            @if(request('action') || request('from') || request('to'))
                <a href="{{ route('activity-log.index') }}"><i class="fas fa-times"></i> Reset</a>
            @endif
        </form>

        @if($logs->isEmpty())
            <div class="empty-state">
                <i class="far fa-clock"></i>
                <h3 style="font-family:'Playfair Display',serif;color:var(--brown);margin-bottom:8px;">Belum Ada Aktivitas</h3>
                <p style="color:var(--text-muted);">Aktivitas Anda akan tercatat di sini.</p>
            </div>
        @else
            <div class="timeline">
                @foreach($logs as $log)
                    <div class="log-item {{ \App\Helpers\ActivityLogger::getActionColor($log->action) }}">
                        <div class="log-icon">
                            <i class="fas fa-{{ \App\Helpers\ActivityLogger::getActionIcon($log->action) }}"></i>
                            {{ \App\Helpers\ActivityLogger::getActionLabel($log->action) }}
                        </div>
                        @if($log->description)
                            <div class="log-desc">{{ $log->description }}</div>
                        @endif
                        <div class="log-time">
                            <i class="far fa-clock"></i> {{ $log->created_at->format('d M Y, H:i') }}
                            <span>•</span>
                            <span class="log-ip">{{ $log->ip_address ?? 'unknown' }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination">
                {{ $logs->links() }}
            </div>
        @endif
    </main>
</body>
</html>