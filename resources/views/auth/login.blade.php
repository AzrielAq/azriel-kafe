<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login — JakBar Cafe Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing:border-box; -webkit-tap-highlight-color:transparent; }
        body {
            font-family:'Inter',sans-serif;
            background:linear-gradient(135deg,#F7EAD9 0%,#F0DCC8 100%);
            min-height:100vh;
            margin:0;
            padding:0;
            overscroll-behavior:none;
        }
        /* Super compact card */
        .login-card {
            background:white;
            border-radius:16px;
            box-shadow:0 8px 24px rgba(42,33,25,0.08);
            width:100%;
            max-width:340px;
            margin:0 auto;
        }
        /* Big tappable button */
        .btn-primary-lg {
            background:#E8935A;
            color:white;
            border:none;
            border-radius:9999px;
            padding:14px 20px;
            font-weight:700;
            font-size:15px;
            width:100%;
            cursor:pointer;
            transition:all 0.2s;
            min-height:48px; /* mobile-friendly touch target */
            font-family:inherit;
            box-shadow:0 4px 12px rgba(232,147,90,0.25);
        }
        .btn-primary-lg:hover { background:#D07A42; transform:translateY(-1px); }
        .btn-primary-lg:active { transform:translateY(0); }
        .btn-primary-lg:disabled { opacity:0.6; cursor:wait; }
        /* Inputs */
        .input {
            width:100%;
            padding:11px 12px 11px 38px;
            background:#F7EAD9;
            border:1.5px solid rgba(42,33,25,0.08);
            border-radius:10px;
            font-size:14px;
            color:#2A2119;
            outline:none;
            font-family:inherit;
            transition:all 0.2s;
            min-height:44px;
        }
        .input:focus { border-color:#E8935A; background:white; box-shadow:0 0 0 3px rgba(232,147,90,0.12); }
        .input-icon {
            position:absolute; left:13px; top:50%; transform:translateY(-50%);
            color:#7A6355; font-size:13px;
        }
        /* Role chip - BIG TAP TARGET */
        .role-chip {
            flex:1;
            padding:10px 4px;
            border:1.5px solid rgba(42,33,25,0.08);
            border-radius:12px;
            background:white;
            cursor:pointer;
            text-align:center;
            transition:all 0.2s;
            user-select:none;
            min-height:62px;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            gap:2px;
        }
        .role-chip:hover { border-color:#E8935A; transform:translateY(-2px); }
        .role-chip.active {
            background:#E8935A;
            border-color:#E8935A;
            color:white;
            box-shadow:0 4px 12px rgba(232,147,90,0.3);
        }
        .role-chip.active .role-icon { color:white; }
        .role-chip.active .role-label { color:white; }
        .role-icon { font-size:14px; color:#7A6355; }
        .role-label { font-size:9.5px; font-weight:700; line-height:1.1; }
        /* Slide-down sections */
        .slide-panel {
            max-height:0;
            overflow:hidden;
            transition:max-height 0.4s cubic-bezier(0.4,0,0.2,1), padding 0.3s ease, opacity 0.3s ease;
            opacity:0;
            padding:0 12px;
        }
        .slide-panel.open {
            max-height:600px;
            opacity:1;
            padding:12px;
        }
        /* Demo account button - tappable */
        .demo-btn {
            width:100%;
            display:flex;
            align-items:center;
            gap:8px;
            padding:8px 10px;
            border-radius:8px;
            background:white;
            border:1px solid rgba(42,33,25,0.08);
            cursor:pointer;
            transition:all 0.15s;
            text-align:left;
            font-family:inherit;
            min-height:38px;
        }
        .demo-btn:hover { transform:translateY(-1px); box-shadow:0 4px 12px rgba(42,33,25,0.06); }
        .demo-btn:active { transform:scale(0.98); }
        .demo-icon {
            width:26px; height:26px;
            border-radius:6px;
            display:flex; align-items:center; justify-content:center;
            flex-shrink:0;
            font-size:11px;
        }
        /* Toggle password */
        .pwd-toggle {
            position:absolute; right:8px; top:50%; transform:translateY(-50%);
            background:none; border:none; cursor:pointer;
            color:#7A6355; padding:8px; min-width:36px; min-height:36px;
            display:flex; align-items:center; justify-content:center;
            border-radius:6px;
        }
        .pwd-toggle:hover { background:rgba(42,33,25,0.05); color:#3A2A1D; }
        /* Toast mini */
        .toast-mini {
            position:fixed; bottom:20px; left:50%; transform:translateX(-50%);
            background:#3A2A1D; color:white; padding:10px 18px;
            border-radius:9999px; font-size:13px; font-weight:600;
            box-shadow:0 8px 24px rgba(0,0,0,0.2); z-index:1000;
            animation:slideUp 0.3s ease;
        }
        @keyframes slideUp { from { opacity:0; transform:translate(-50%,20px); } to { opacity:1; transform:translateX(-50%); } }
    </style>
</head>
<body>
    <div style="min-height:100vh;padding:12px;display:flex;flex-direction:column;align-items:center;justify-content:flex-start;">

        {{-- Logo + Title --}}
        <div style="text-align:center;padding-top:max(env(safe-area-inset-top),24px);padding-bottom:18px;">
            <div style="width:54px;height:54px;background:#E8935A;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;box-shadow:0 8px 20px rgba(232,147,90,0.3);">
                <i class="fas fa-coffee" style="color:white;font-size:22px;"></i>
            </div>
            <h1 style="font-size:19px;font-weight:700;color:#3A2A1D;margin:0;letter-spacing:-0.02em;">JakBar Cafe Hub</h1>
            <p style="font-size:12px;color:#7A6355;margin:2px 0 0;">Masuk ke akun Anda</p>
        </div>

        {{-- Alert --}}
        @if($errors->any())
            <div style="max-width:340px;width:100%;margin-bottom:10px;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:9px 12px;border-radius:10px;font-size:12px;display:flex;align-items:flex-start;gap:8px;">
                <i class="fas fa-exclamation-circle" style="margin-top:1px;color:#dc2626;"></i>
                <div style="flex:1;">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        @if(session('success'))
            <div style="max-width:340px;width:100%;margin-bottom:10px;background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:9px 12px;border-radius:10px;font-size:12px;display:flex;align-items:flex-start;gap:8px;">
                <i class="fas fa-check-circle" style="margin-top:1px;color:#16a34a;"></i>
                <div style="flex:1;">{{ session('success') }}</div>
            </div>
        @endif

        {{-- Login Card --}}
        <div class="login-card">

            {{-- Form --}}
            <form action="{{ route('login.post') }}" method="POST" id="loginForm" style="padding:14px 14px 16px;">
                @csrf

                {{-- Email --}}
                <div style="margin-bottom:10px;">
                    <label style="display:block;font-size:10px;font-weight:700;color:#7A6355;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:5px;">Email</label>
                    <div style="position:relative;">
                        <span class="input-icon"><i class="fas fa-envelope"></i></span>
                        <input type="email" id="emailInput" name="email" value="{{ old('email') }}" required
                               placeholder="email@contoh.com" autocomplete="email"
                               class="input">
                    </div>
                </div>

                {{-- Password --}}
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:10px;font-weight:700;color:#7A6355;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:5px;">Password</label>
                    <div style="position:relative;">
                        <span class="input-icon"><i class="fas fa-lock"></i></span>
                        <input type="password" id="passwordInput" name="password" required
                               placeholder="••••••••" autocomplete="current-password"
                               class="input" style="padding-right:42px;">
                        <button type="button" class="pwd-toggle" onclick="togglePwd()" tabindex="-1">
                            <i class="fas fa-eye" id="eyeIcon" style="font-size:13px;"></i>
                        </button>
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit" id="btnLogin" class="btn-primary-lg">
                    <span id="btnText"><i class="fas fa-sign-in-alt"></i> Masuk</span>
                    <span id="btnLoader" style="display:none;"><i class="fas fa-spinner fa-spin"></i> Memproses...</span>
                </button>
            </form>

            {{-- Quick Role Selector --}}
            <div style="padding:0 14px 12px;">
                <p style="font-size:9.5px;color:#7A6355;text-align:center;margin:0 0 8px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;">Login Cepat — Pilih Role</p>
                <div style="display:flex;gap:6px;">
                    <button type="button" class="role-chip" data-role="user" onclick="fillDemo('user')">
                        <i class="fas fa-user role-icon"></i>
                        <span class="role-label">Pelanggan</span>
                    </button>
                    <button type="button" class="role-chip" data-role="vendor" onclick="fillDemo('vendor')">
                        <i class="fas fa-store role-icon"></i>
                        <span class="role-label">Vendor</span>
                    </button>
                    <button type="button" class="role-chip" data-role="karyawan" onclick="fillDemo('karyawan')">
                        <i class="fas fa-id-badge role-icon"></i>
                        <span class="role-label">Karyawan</span>
                    </button>
                    <button type="button" class="role-chip" data-role="admin" onclick="fillDemo('admin')">
                        <i class="fas fa-user-shield role-icon"></i>
                        <span class="role-label">Admin</span>
                    </button>
                </div>
            </div>

            {{-- Footer links --}}
            <div style="padding:10px 14px;border-top:1px solid rgba(42,33,25,0.06);display:flex;justify-content:space-between;align-items:center;font-size:11.5px;">
                <a href="{{ route('register') }}" style="color:#E8935A;font-weight:600;text-decoration:none;">Daftar Akun</a>
                <a href="{{ route('password.request') }}" style="color:#7A6355;text-decoration:none;">Lupa Password?</a>
            </div>
        </div>

        {{-- SLIDE-DOWN: Akun Demo --}}
        <div style="max-width:340px;width:100%;margin-top:10px;">
            <button type="button" id="toggleDemo" onclick="toggleSlide('demoPanel')"
                    style="width:100%;background:white;border:1px solid rgba(42,33,25,0.08);border-radius:12px;padding:11px 14px;display:flex;align-items:center;justify-content:space-between;cursor:pointer;font-family:inherit;font-size:12.5px;font-weight:600;color:#3A2A1D;min-height:44px;">
                <span><i class="fas fa-key" style="color:#E8935A;margin-right:6px;"></i> Akun Demo — Klik untuk Lihat</span>
                <i class="fas fa-chevron-down" id="demoChevron" style="transition:transform 0.3s;font-size:11px;"></i>
            </button>
            <div id="demoPanel" class="slide-panel" style="background:white;border:1px solid rgba(42,33,25,0.08);border-top:none;border-radius:0 0 12px 12px;margin-top:-1px;">
                <p style="font-size:11px;color:#7A6355;margin:0 0 8px;text-align:center;">Klik tombol untuk isi otomatis</p>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <button type="button" onclick="quickFill('admin@cafe.test','password')" class="demo-btn">
                        <div class="demo-icon" style="background:#3A2A1D;color:white;"><i class="fas fa-user-shield"></i></div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:12px;font-weight:700;color:#3A2A1D;">Admin</div>
                            <div style="font-size:10px;color:#7A6355;font-family:monospace;">admin@cafe.test</div>
                        </div>
                        <i class="fas fa-arrow-right" style="color:#7A6355;font-size:10px;"></i>
                    </button>
                    <button type="button" onclick="quickFill('vendor@cafe.test','password')" class="demo-btn">
                        <div class="demo-icon" style="background:#E8935A;color:white;"><i class="fas fa-store"></i></div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:12px;font-weight:700;color:#3A2A1D;">Vendor (Pemilik Cafe)</div>
                            <div style="font-size:10px;color:#7A6355;font-family:monospace;">vendor@cafe.test</div>
                        </div>
                        <i class="fas fa-arrow-right" style="color:#7A6355;font-size:10px;"></i>
                    </button>
                    <button type="button" onclick="quickFill('karyawan@cafe.test','password')" class="demo-btn">
                        <div class="demo-icon" style="background:#7C8A5C;color:white;"><i class="fas fa-id-badge"></i></div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:12px;font-weight:700;color:#3A2A1D;">Karyawan</div>
                            <div style="font-size:10px;color:#7A6355;font-family:monospace;">karyawan@cafe.test</div>
                        </div>
                        <i class="fas fa-arrow-right" style="color:#7A6355;font-size:10px;"></i>
                    </button>
                    <button type="button" onclick="quickFill('user@cafe.test','password')" class="demo-btn">
                        <div class="demo-icon" style="background:#2563eb;color:white;"><i class="fas fa-user"></i></div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:12px;font-weight:700;color:#3A2A1D;">Pelanggan</div>
                            <div style="font-size:10px;color:#7A6355;font-family:monospace;">user@cafe.test</div>
                        </div>
                        <i class="fas fa-arrow-right" style="color:#7A6355;font-size:10px;"></i>
                    </button>
                </div>
                <p style="font-size:10px;color:#7A6355;text-align:center;margin:8px 0 0;padding-top:8px;border-top:1px solid rgba(42,33,25,0.06);">
                    <i class="fas fa-info-circle"></i> Password untuk semua: <strong style="color:#3A2A1D;">password</strong>
                </p>
            </div>
        </div>

        {{-- SLIDE-DOWN: Cara Login --}}
        <div style="max-width:340px;width:100%;margin-top:10px;">
            <button type="button" id="toggleHelp" onclick="toggleSlide('helpPanel')"
                    style="width:100%;background:white;border:1px solid rgba(42,33,25,0.08);border-radius:12px;padding:11px 14px;display:flex;align-items:center;justify-content:space-between;cursor:pointer;font-family:inherit;font-size:12.5px;font-weight:600;color:#3A2A1D;min-height:44px;">
                <span><i class="fas fa-question-circle" style="color:#7C8A5C;margin-right:6px;"></i> Belum Punya Akun?</span>
                <i class="fas fa-chevron-down" id="helpChevron" style="transition:transform 0.3s;font-size:11px;"></i>
            </button>
            <div id="helpPanel" class="slide-panel" style="background:white;border:1px solid rgba(42,33,25,0.08);border-top:none;border-radius:0 0 12px 12px;margin-top:-1px;">
                <div style="font-size:12px;color:#3A2A1D;line-height:1.6;">
                    <p style="margin:0 0 8px;"><strong style="color:#E8935A;">Pelanggan / Vendor:</strong> Daftar langsung tanpa kode.</p>
                    <p style="margin:0 0 8px;"><strong style="color:#7C8A5C;">Karyawan:</strong> Perlu kode undangan dari vendor.</p>
                    <a href="{{ route('register') }}" style="display:flex;align-items:center;justify-content:center;gap:8px;margin-top:10px;background:#E8935A;color:white;padding:11px;border-radius:9999px;text-decoration:none;font-weight:700;font-size:13px;min-height:44px;">
                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>

        {{-- Back to home --}}
        <div style="text-align:center;margin-top:14px;padding-bottom:max(env(safe-area-inset-bottom),20px);">
            <a href="{{ url('/') }}" style="font-size:11px;color:#7A6355;text-decoration:none;display:inline-flex;align-items:center;gap:5px;">
                <i class="fas fa-home"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <script>
        // ===== TOGGLE PASSWORD =====
        function togglePwd() {
            const input = document.getElementById('passwordInput');
            const icon  = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        // ===== ROLE TABS =====
        const DEMO_CREDS = {
            user:     { email: 'user@cafe.test',     password: 'password' },
            vendor:   { email: 'vendor@cafe.test',   password: 'password' },
            karyawan: { email: 'karyawan@cafe.test', password: 'password' },
            admin:    { email: 'admin@cafe.test',    password: 'password' },
        };

        function setActiveRole(role) {
            document.querySelectorAll('.role-chip').forEach(c => {
                c.classList.toggle('active', c.dataset.role === role);
            });
        }

        function fillDemo(role) {
            const creds = DEMO_CREDS[role];
            if (!creds) return;
            setActiveRole(role);
            document.getElementById('emailInput').value = creds.email;
            document.getElementById('passwordInput').value = creds.password;
            // Open demo panel & close help
            if (!document.getElementById('demoPanel').classList.contains('open')) {
                toggleSlide('demoPanel');
            }
            // Mini toast
            showToast('Kredensial ' + role + ' terisi!');
            // Visual flash
            [document.getElementById('emailInput'), document.getElementById('passwordInput')].forEach(el => {
                el.style.background = 'rgba(124,138,92,0.15)';
                el.style.borderColor = '#7C8A5C';
                setTimeout(() => { el.style.background = ''; el.style.borderColor = ''; }, 700);
            });
        }

        function quickFill(email, pwd) {
            document.getElementById('emailInput').value = email;
            document.getElementById('passwordInput').value = pwd;
            const role = email.includes('admin') ? 'admin'
                       : email.includes('vendor') ? 'vendor'
                       : email.includes('karyawan') ? 'karyawan' : 'user';
            setActiveRole(role);
            showToast('Kredensial ' + role + ' terisi!');
            [document.getElementById('emailInput'), document.getElementById('passwordInput')].forEach(el => {
                el.style.background = 'rgba(124,138,92,0.15)';
                el.style.borderColor = '#7C8A5C';
                setTimeout(() => { el.style.background = ''; el.style.borderColor = ''; }, 700);
            });
        }

        // ===== SLIDE-DOWN =====
        function toggleSlide(panelId) {
            const panel = document.getElementById(panelId);
            const chevron = document.getElementById(panelId.replace('Panel', 'Chevron'));
            const isOpen = panel.classList.contains('open');
            if (isOpen) {
                panel.classList.remove('open');
                if (chevron) chevron.style.transform = 'rotate(0deg)';
            } else {
                // Tutup panel lain dulu
                document.querySelectorAll('.slide-panel').forEach(p => {
                    if (p.id !== panelId) {
                        p.classList.remove('open');
                        const c = document.getElementById(p.id.replace('Panel', 'Chevron'));
                        if (c) c.style.transform = 'rotate(0deg)';
                    }
                });
                panel.classList.add('open');
                if (chevron) chevron.style.transform = 'rotate(180deg)';
            }
        }

        // ===== TOAST MINI =====
        function showToast(msg) {
            const existing = document.getElementById('toastMini');
            if (existing) existing.remove();
            const t = document.createElement('div');
            t.id = 'toastMini';
            t.className = 'toast-mini';
            t.innerHTML = '<i class="fas fa-check-circle"></i> ' + msg;
            document.body.appendChild(t);
            setTimeout(() => {
                t.style.opacity = '0';
                t.style.transform = 'translate(-50%, 20px)';
                t.style.transition = 'all 0.3s';
                setTimeout(() => t.remove(), 300);
            }, 2000);
        }

        // ===== FORM SUBMIT (loading state) =====
        document.getElementById('loginForm').addEventListener('submit', function() {
            document.getElementById('btnText').style.display = 'none';
            document.getElementById('btnLoader').style.display = 'inline';
            document.getElementById('btnLogin').disabled = true;
        });
    </script>
</body>
</html>