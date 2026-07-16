<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna — JakBar Cafe Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root{--bg:#F7EAD9;--bg-sec:#F0DCC8;--surface:#fff;--primary:#E8935A;--primary-dark:#D07A42;--sage:#7C8A5C;--brown:#3A2A1D;--text:#2A2119;--muted:#7A6355;--border:rgba(42,33,25,0.10);--shadow:0 10px 40px rgba(42,33,25,0.1);--pill:9999px;--card:24px;--trans:all 0.3s cubic-bezier(0.4,0,0.2,1);}
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);}
        a{text-decoration:none;color:inherit;}
        .top-nav{background:var(--brown);padding:0 24px;position:sticky;top:0;z-index:50;}
        .top-nav-inner{max-width:900px;margin-inline:auto;height:62px;display:flex;align-items:center;justify-content:space-between;}
        .nav-brand{font-family:'Playfair Display',serif;font-weight:700;font-size:18px;color:#F7EAD9;display:flex;align-items:center;gap:10px;}
        .nav-brand .bi{width:30px;height:30px;background:var(--primary);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;}
        .nav-links{display:flex;gap:6px;}
        .nav-links a{font-size:13px;font-weight:500;color:rgba(247,234,217,0.7);padding:7px 14px;border-radius:8px;transition:var(--trans);}
        .nav-links a:hover{color:#F7EAD9;background:rgba(255,255,255,0.08);}

        .profil-hero{background:linear-gradient(to bottom,var(--brown) 0%,rgba(58,42,29,0.95) 100%);color:#F7EAD9;padding:60px 24px 90px;text-align:center;}
        .profil-title{font-family:'Playfair Display',serif;font-size:32px;font-weight:700;margin-bottom:8px;}
        .profil-sub{font-size:14px;color:rgba(247,234,217,0.6);}

        .profil-wrap{max-width:760px;margin-inline:auto;padding:0 24px;margin-top:-50px;}

        /* Stats */
        .stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:24px;}
        .stat-chip{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:14px 12px;text-align:center;box-shadow:var(--shadow);}
        .stat-num{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:var(--brown);line-height:1;}
        .stat-lbl{font-size:10.5px;color:var(--muted);margin-top:6px;text-transform:uppercase;letter-spacing:0.05em;font-weight:600;}

        .profil-card{background:var(--surface);border-radius:var(--card);padding:36px;border:1px solid var(--border);box-shadow:var(--shadow);}
        .avatar{width:84px;height:84px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;font-size:32px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;margin-bottom:16px;box-shadow:0 8px 24px rgba(232,147,90,0.3);position:relative;}
        .avatar-edit{cursor:pointer;}
        .user-name{font-family:'Playfair Display',serif;font-size:24px;font-weight:700;color:var(--brown);margin-bottom:4px;}
        .user-email{font-size:14px;color:var(--muted);margin-bottom:8px;}
        .role-badge{display:inline-flex;background:rgba(124,138,92,0.12);color:var(--sage);padding:5px 14px;border-radius:var(--pill);font-size:11px;text-transform:uppercase;letter-spacing:0.06em;font-weight:700;margin-bottom:24px;}

        /* Tabs */
        .tabs{display:flex;gap:4px;background:var(--bg);border-radius:var(--pill);padding:5px;margin-bottom:28px;}
        .tab{flex:1;padding:11px 18px;border:none;background:transparent;border-radius:var(--pill);font-family:'Inter',sans-serif;font-size:13px;font-weight:600;color:var(--muted);cursor:pointer;transition:var(--trans);}
        .tab.active{background:var(--surface);color:var(--brown);box-shadow:0 2px 8px rgba(42,33,25,0.08);}
        .tab-panel{display:none;}
        .tab-panel.active{display:block;animation:fadeIn 0.3s ease;}
        @keyframes fadeIn{from{opacity:0;transform:translateY(6px);}to{opacity:1;transform:translateY(0);}}

        /* Form */
        .field{margin-bottom:18px;}
        .field-label{display:block;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:8px;}
        .field-input{width:100%;padding:13px 16px;background:var(--bg);border:1.5px solid var(--border);border-radius:12px;font-family:'Inter',sans-serif;font-size:14px;color:var(--text);outline:none;transition:var(--trans);}
        .field-input:focus{border-color:var(--primary);background:var(--surface);box-shadow:0 0 0 3px rgba(232,147,90,0.12);}
        .field-input[readonly]{opacity:0.6;cursor:not-allowed;background:var(--bg);}
        .field-help{font-size:11.5px;color:var(--muted);margin-top:6px;}

        .req-list{font-size:11.5px;color:var(--muted);margin-top:8px;display:flex;flex-direction:column;gap:4px;}
        .req-item{display:flex;align-items:center;gap:6px;transition:color 0.2s;}
        .req-item .icon{width:14px;text-align:center;}
        .req-item.met{color:var(--sage);font-weight:600;}
        .req-item.unmet{color:#b84030;}

        .strength-track{height:4px;background:rgba(42,33,25,0.08);border-radius:999px;overflow:hidden;margin-top:8px;}
        .strength-fill{height:100%;width:0%;transition:all 0.3s;border-radius:999px;}

        .btn-save{width:100%;padding:14px;background:var(--primary);color:#fff;border:none;border-radius:var(--pill);font-size:14px;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:var(--trans);display:flex;align-items:center;justify-content:center;gap:8px;margin-top:8px;}
        .btn-save:hover{background:var(--primary-dark);transform:translateY(-1px);box-shadow:0 6px 18px rgba(232,147,90,0.3);}

        /* Alert */
        .alert{padding:13px 16px;border-radius:12px;font-size:13.5px;margin-bottom:20px;display:flex;align-items:center;gap:10px;}
        .alert-success{background:rgba(124,138,92,0.12);border:1px solid rgba(124,138,92,0.25);color:var(--sage);}
        .alert-error{background:rgba(200,80,60,0.08);border:1px solid rgba(200,80,60,0.2);color:#b84030;}
        .alert-error ul{list-style:disc;padding-left:18px;margin:0;}

        /* Danger zone */
        .danger-zone{margin-top:24px;padding:24px;background:rgba(200,80,60,0.04);border:1px solid rgba(200,80,60,0.15);border-radius:16px;}
        .danger-title{font-size:13px;font-weight:700;color:#b84030;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:8px;display:flex;align-items:center;gap:6px;}
        .btn-logout{width:100%;padding:14px;background:rgba(200,80,60,0.08);color:#b84030;border:1px solid rgba(200,80,60,0.2);border-radius:var(--pill);font-size:14px;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif;transition:var(--trans);display:flex;align-items:center;justify-content:center;gap:8px;margin-top:8px;}
        .btn-logout:hover{background:#b84030;color:#fff;}

        .footer{background:var(--brown);color:rgba(247,234,217,0.5);text-align:center;padding:32px 24px;font-size:13px;margin-top:80px;}

        @media(max-width:580px){.stats-row{grid-template-columns:repeat(2,1fr);}.profil-card{padding:24px;}}
    </style>
</head>
<body>
    <nav class="top-nav">
        <div class="top-nav-inner">
            <a href="{{ url('/') }}" class="nav-brand">
                <div class="bi"><i class="fas fa-coffee"></i></div>
                JakBar Cafe Hub
            </a>
            <div class="nav-links">
                <a href="{{ url('/') }}"><i class="fas fa-home" style="margin-right:4px;"></i>Home</a>
                <a href="{{ route('order.index') }}"><i class="fas fa-box" style="margin-right:4px;"></i>Pesanan</a>
                @if(Auth::user()->role === 'user')
                    <a href="{{ route('favorit.index') }}"><i class="fas fa-heart" style="margin-right:4px;"></i>Favorit</a>
                    <a href="{{ route('notifications.index') }}"><i class="fas fa-bell" style="margin-right:4px;"></i>Notifikasi</a>
                    <a href="{{ route('activity-log.index') }}"><i class="fas fa-clock-rotate-left" style="margin-right:4px;"></i>Aktivitas</a>
                @endif
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.admin-dashboard') }}"><i class="fas fa-user-shield" style="margin-right:4px;"></i>Admin</a>
                    <a href="{{ route('admin.vouchers.index') }}"><i class="fas fa-tag" style="margin-right:4px;"></i>Voucher</a>
                @elseif(Auth::user()->role === 'vendor')
                    <a href="{{ route('vendor.dashboard') }}"><i class="fas fa-store-alt" style="margin-right:4px;"></i>Vendor</a>
                @endif
            </div>
        </div>
    </nav>

    <div class="profil-hero">
        <h1 class="profil-title">Profil Pengguna</h1>
        <p class="profil-sub">Kelola informasi akun dan keamanan Anda</p>
    </div>

    <div class="profil-wrap">
        {{-- Alert Messages --}}
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        {{-- Statistik Pesanan --}}
        <div class="stats-row">
            <div class="stat-chip">
                <div class="stat-num">{{ $stats['total'] ?? 0 }}</div>
                <div class="stat-lbl">Total Pesanan</div>
            </div>
            <div class="stat-chip">
                <div class="stat-num" style="color:var(--sage);">{{ $stats['selesai'] ?? 0 }}</div>
                <div class="stat-lbl">Selesai</div>
            </div>
            <div class="stat-chip">
                <div class="stat-num" style="color:var(--primary);">{{ $stats['aktif'] ?? 0 }}</div>
                <div class="stat-lbl">Aktif</div>
            </div>
            <div class="stat-chip">
                <div class="stat-num">Rp {{ number_format(($stats['total_belanja'] ?? 0)/1000, 0, ',', '.') }}K</div>
                <div class="stat-lbl">Total Belanja</div>
            </div>
        </div>

        <div class="profil-card">
            <div style="text-align:center;">
                <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <div class="user-name">{{ Auth::user()->name }}</div>
                <div class="user-email">{{ Auth::user()->email }}</div>
                <div class="role-badge">{{ Auth::user()->role }}</div>
            </div>

            {{-- Tabs --}}
            <div class="tabs" role="tablist">
                <button class="tab active" onclick="switchTab(event, 'tab-info')">
                    <i class="fas fa-user-edit"></i> Edit Profil
                </button>
                <button class="tab" onclick="switchTab(event, 'tab-password')">
                    <i class="fas fa-lock"></i> Ganti Password
                </button>
            </div>

            {{-- Tab: Edit Info --}}
            <div id="tab-info" class="tab-panel active">
                <form action="{{ route('profil.update') }}" method="POST" id="formUpdate">
                    @csrf
                    @method('PUT')

                    <div class="field">
                        <label class="field-label" for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required minlength="2" maxlength="100"
                               class="field-input" placeholder="Nama lengkap Anda">
                        <p class="field-help">Hanya huruf, spasi, titik, strip, dan apostrof yang diperbolehkan.</p>
                    </div>

                    <div class="field">
                        <label class="field-label" for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" required maxlength="255"
                               class="field-input" placeholder="nama@email.com">
                        <p class="field-help">Email digunakan untuk login dan notifikasi pesanan.</p>
                    </div>

                    <div class="field">
                        <label class="field-label">Tanggal Bergabung</label>
                        <input type="text" value="{{ Auth::user()->created_at ? Auth::user()->created_at->format('d F Y') : '-' }}" readonly class="field-input">
                    </div>

                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>

            {{-- Tab: Ganti Password --}}
            <div id="tab-password" class="tab-panel">
                <form action="{{ route('profil.password') }}" method="POST" id="formPassword">
                    @csrf
                    @method('PUT')

                    <div class="field">
                        <label class="field-label" for="current_password">Password Lama</label>
                        <div style="position:relative;">
                            <input type="password" id="current_password" name="current_password" required
                                   class="field-input" style="padding-right:44px;" placeholder="Masukkan password saat ini">
                            <button type="button" onclick="togglePwd('current_password', this)" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--muted);cursor:pointer;">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="field">
                        <label class="field-label" for="password">Password Baru</label>
                        <div style="position:relative;">
                            <input type="password" id="password" name="password" required minlength="8" maxlength="255"
                                   class="field-input" style="padding-right:44px;" placeholder="Minimal 8 karakter"
                                   oninput="checkPwdStrength(this.value)">
                            <button type="button" onclick="togglePwd('password', this)" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--muted);cursor:pointer;">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="strength-track"><div id="strengthFill" class="strength-fill"></div></div>
                        <div id="strengthLabel" style="font-size:11px;font-weight:600;margin-top:6px;color:var(--muted);"></div>

                        <div class="req-list">
                            <div id="reqLen" class="req-item unmet"><span class="icon">○</span> Minimal 8 karakter</div>
                            <div id="reqLower" class="req-item unmet"><span class="icon">○</span> Huruf kecil (a-z)</div>
                            <div id="reqUpper" class="req-item unmet"><span class="icon">○</span> Huruf besar (A-Z)</div>
                            <div id="reqNum" class="req-item unmet"><span class="icon">○</span> Angka (0-9)</div>
                        </div>
                    </div>

                    <div class="field">
                        <label class="field-label" for="password_confirmation">Konfirmasi Password Baru</label>
                        <div style="position:relative;">
                            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" maxlength="255"
                                   class="field-input" style="padding-right:44px;" placeholder="Ulangi password baru"
                                   oninput="checkPwdMatch()">
                            <button type="button" onclick="togglePwd('password_confirmation', this)" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--muted);cursor:pointer;">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div id="matchLabel" style="font-size:11.5px;font-weight:600;margin-top:6px;display:none;"></div>
                    </div>

                    <button type="submit" class="btn-save" style="background:var(--sage);">
                        <i class="fas fa-shield-alt"></i> Ubah Password
                    </button>
                </form>
            </div>
        </div>

        {{-- Danger zone --}}
        <div class="danger-zone">
            <div class="danger-title"><i class="fas fa-exclamation-triangle"></i> Zona Berbahaya</div>
            <p style="font-size:13px;color:var(--muted);">Keluarkan sesi Anda dari perangkat ini. Anda perlu login kembali untuk mengakses akun.</p>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <footer class="footer">
        &copy; {{ date('Y') }} Jakarta Barat Cafe Hub. All rights reserved.
    </footer>

    <script>
        // Tab switcher
        function switchTab(e, target) {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            e.currentTarget.classList.add('active');
            document.getElementById(target).classList.add('active');
        }

        // Toggle password visibility
        function togglePwd(id, btn) {
            const input = document.getElementById(id);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        // Password strength meter
        function setReq(id, met) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.toggle('met', met);
            el.classList.toggle('unmet', !met);
            el.querySelector('.icon').textContent = met ? '✓' : '○';
        }

        function checkPwdStrength(pwd) {
            const checks = {
                Len:   pwd.length >= 8,
                Lower: /[a-z]/.test(pwd),
                Upper: /[A-Z]/.test(pwd),
                Num:   /[0-9]/.test(pwd),
            };
            setReq('reqLen', checks.Len);
            setReq('reqLower', checks.Lower);
            setReq('reqUpper', checks.Upper);
            setReq('reqNum', checks.Num);

            const score = Object.values(checks).filter(Boolean).length;
            const map = [
                { w: '0%',   c: 'transparent', t: '' },
                { w: '25%',  c: '#b84030',     t: 'Lemah' },
                { w: '50%',  c: '#f59e0b',     t: 'Sedang' },
                { w: '75%',  c: '#7C8A5C',     t: 'Kuat' },
                { w: '100%', c: '#5a6b3e',     t: 'Sangat Kuat' },
            ];
            const cur = map[score];
            const fill  = document.getElementById('strengthFill');
            const label = document.getElementById('strengthLabel');
            fill.style.width = cur.w;
            fill.style.background = cur.c;
            label.textContent = cur.t;
            label.style.color = cur.c;

            checkPwdMatch();
        }

        function checkPwdMatch() {
            const pwd  = document.getElementById('password').value;
            const cpwd = document.getElementById('password_confirmation').value;
            const lbl  = document.getElementById('matchLabel');
            if (!cpwd) { lbl.style.display = 'none'; return; }
            lbl.style.display = 'block';
            if (pwd === cpwd) {
                lbl.textContent = '✓ Password cocok';
                lbl.style.color = '#7C8A5C';
            } else {
                lbl.textContent = '✗ Password tidak cocok';
                lbl.style.color = '#b84030';
            }
        }

        // Auto-open tab from URL hash
        if (window.location.hash === '#password') {
            document.querySelectorAll('.tab')[1].click();
        }
    </script>
</body>
</html>