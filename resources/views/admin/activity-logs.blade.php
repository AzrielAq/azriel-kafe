<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs — Admin JakBar Cafe Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background: #F5F1EA; color: #2A2119; }
        .container { max-width: 1280px; margin: 0 auto; padding: 24px; }
        .navbar { background: white; border-radius: 14px; padding: 14px 24px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
        .navbar h1 { font-family: 'Playfair Display', serif; font-size: 20px; color: #3A2A1D; }
        .btn-back { background: #F5F1EA; color: #3A2A1D; padding: 9px 18px; border-radius: 9999px; font-size: 13px; font-weight: 600; text-decoration: none; }
        .btn-back:hover { background: #E8935A; color: white; }

        h2 { font-family: 'Playfair Display', serif; font-size: 28px; color: #3A2A1D; margin-bottom: 16px; }
        .filter-bar { background: white; padding: 16px; border-radius: 14px; margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
        .filter-bar select, .filter-bar input { padding: 9px 14px; border: 1.5px solid rgba(42,33,25,0.10); border-radius: 9999px; font-family: inherit; font-size: 13px; }
        .filter-bar button { background: #E8935A; color: white; padding: 9px 18px; border-radius: 9999px; border: none; cursor: pointer; font-weight: 600; }
        .filter-bar a { color: #7A6355; font-size: 12px; }

        .table-wrapper { background: white; border-radius: 14px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #F5F1EA; padding: 12px 14px; text-align: left; font-size: 11px; font-weight: 700; color: #7A6355; text-transform: uppercase; letter-spacing: 0.05em; }
        td { padding: 12px 14px; border-top: 1px solid rgba(42,33,25,0.06); font-size: 13px; vertical-align: top; }
        tr:hover { background: #FAF7F2; }

        .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 9999px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; }
        .badge-success { background: rgba(124,138,92,0.15); color: #7C8A5C; }
        .badge-primary { background: rgba(232,147,90,0.12); color: #E8935A; }
        .badge-danger { background: rgba(232,64,64,0.10); color: #b84030; }
        .badge-warning { background: rgba(232,177,77,0.18); color: #C8902E; }
        .badge-secondary { background: rgba(42,33,25,0.08); color: #7A6355; }

        .pagination { margin-top: 20px; display: flex; justify-content: center; gap: 4px; }
        .pagination a, .pagination span { padding: 8px 14px; border-radius: 8px; background: white; color: #2A2119; font-size: 13px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
        .pagination a:hover { background: #E8935A; color: white; }
        .pagination .active { background: #E8935A; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h1><i class="fas fa-shield-halved" style="color:#E8935A;"></i> Admin Dashboard</h1>
            <a href="{{ route('admin.admin-dashboard') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>

        <h2>Activity Logs (Audit Trail)</h2>

        <form class="filter-bar" method="GET">
            <select name="user_id">
                <option value="">— Semua User —</option>
                @foreach(\Illuminate\Support\Facades\DB::table('users')->orderBy('name')->get() as $u)
                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                        {{ $u->name }} ({{ ucfirst($u->role) }})
                    </option>
                @endforeach
            </select>
            <select name="action">
                <option value="">— Semua Aksi —</option>
                @foreach($actions as $a)
                    <option value="{{ $a }}" {{ request('action') == $a ? 'selected' : '' }}>
                        {{ \App\Helpers\ActivityLogger::getActionLabel($a) }}
                    </option>
                @endforeach
            </select>
            <button type="submit"><i class="fas fa-filter"></i> Filter</button>
            @if(request('user_id') || request('action'))
                <a href="{{ route('admin.activity-logs') }}"><i class="fas fa-times"></i> Reset</a>
            @endif
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Aksi</th>
                        <th>Subjek</th>
                        <th>IP Address</th>
                        <th>User Agent</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td><small>{{ $log->created_at->format('d M Y H:i:s') }}</small></td>
                            <td>
                                @if($log->user)
                                    <strong>{{ $log->user->name }}</strong>
                                    <br><small style="color:#7A6355;">{{ ucfirst($log->user->role) }}</small>
                                @else
                                    <em style="color:#7A6355;">— deleted —</em>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ \App\Helpers\ActivityLogger::getActionColor($log->action) }}">
                                    <i class="fas fa-{{ \App\Helpers\ActivityLogger::getActionIcon($log->action) }}"></i>
                                    {{ \App\Helpers\ActivityLogger::getActionLabel($log->action) }}
                                </span>
                                @if($log->description)
                                    <br><small style="color:#7A6355;">{{ $log->description }}</small>
                                @endif
                            </td>
                            <td>
                                @if($log->subject_type && $log->subject_id)
                                    <code style="font-size:11px;">{{ class_basename($log->subject_type) }}#{{ substr($log->subject_id, 0, 8) }}</code>
                                @else
                                    <span style="color:#7A6355;">—</span>
                                @endif
                            </td>
                            <td><code style="font-size:11px;">{{ $log->ip_address ?? '—' }}</code></td>
                            <td>
                                <small style="color:#7A6355;max-width:200px;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $log->user_agent }}">
                                    {{ $log->user_agent ?? '—' }}
                                </small>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;color:#7A6355;padding:48px;">Belum ada activity log.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $logs->links() }}
        </div>
    </div>
</body>
</html>