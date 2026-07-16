<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Register — JakBar Cafe Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kosmos: {
                            bg: '#F7EAD9', sec: '#F0DCC8',
                            primary: '#E8935A', dark: '#D07A42',
                            sage: '#7C8A5C', brown: '#3A2A1D',
                            text: '#2A2119', muted: '#7A6355',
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
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing:border-box; -webkit-tap-highlight-color:transparent; }
        body { font-family:'Inter',sans-serif; background:linear-gradient(135deg,#F7EAD9 0%,#F0DCC8 100%); min-height:100vh; }
        .card-kosmos { background:white; border-radius:18px; box-shadow:0 8px 24px rgba(42,33,25,0.08); border:1px solid rgba(42,33,25,0.08); }
        .input {
            width:100%; padding:11px 12px 11px 38px;
            background:#F7EAD9; border:1.5px solid rgba(42,33,25,0.08);
            border-radius:10px; font-size:14px; color:#2A2119;
            outline:none; font-family:inherit; transition:all 0.2s; min-height:44px;
        }
        .input:focus { border-color:#E8935A; background:white; box-shadow:0 0 0 3px rgba(232,147,90,0.12); }
        .input-icon { position:absolute; left:13px; top:50%; transform:translateY(-50%); color:#7A6355; font-size:13px; }
        .pwd-toggle { position:absolute; right:8px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:#7A6355; padding:8px; min-width:36px; min-height:36px; display:flex; align-items:center; justify-content:center; border-radius:6px; }
        .pwd-toggle:hover { background:rgba(42,33,25,0.05); color:#3A2A1D; }
        .role-pick { cursor:pointer; transition:all 0.2s; }
        .role-pick:hover { transform:translateY(-2px); }
        .role-pick.active-pick { border-color:#E8935A !important; background:rgba(232,147,90,0.08) !important; }
        .btn-primary-lg { background:#E8935A; color:white; border:none; border-radius:9999px; padding:14px 20px; font-weight:700; font-size:15px; width:100%; cursor:pointer; transition:all 0.2s; min-height:48px; font-family:inherit; box-shadow:0 4px 12px rgba(232,147,90,0.25); }
        .btn-primary-lg:hover { background:#D07A42; transform:translateY(-1px); }
        .btn-primary-lg:disabled { opacity:0.6; cursor:wait; }
        .strength-track { height:4px; background:rgba(42,33,25,0.08); border-radius:999px; overflow:hidden; margin-top:6px; }
        .strength-fill { height:100%; width:0%; transition:all 0.3s; border-radius:999px; }
        .req-list { font-size:10.5px; color:#7A6355; margin-top:6px; display:flex; flex-direction:column; gap:3px; }
        .req-item { display:flex; align-items:center; gap:5px; transition:color 0.2s; }
        .req-item .icon { width:12px; text-align:center; }
        .req-item.met { color:#7C8A5C; font-weight:600; }
        .req-item.unmet { color:#b84030; }
        .slide-panel { max-height:0; overflow:hidden; transition:max-height 0.4s cubic-bezier(0.4,0,0.2,1), padding 0.3s ease, opacity 0.3s ease; opacity:0; padding:0 12px; }
        .slide-panel.open { max-height:500px; opacity:1; padding:12px; }
    </style>
</head>
<body class="flex items-center justify-center px-4 py-6 relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none -z-10">
        <div class="absolute top-0 left-0 w-72 h-72 rounded-full bg-kosmos-sage/10 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-72 h-72 rounded-full bg-kosmos-primary/10 blur-3xl"></div>
    </div>

    <div class="card-kosmos w-full max-w-sm relative z-10 my-4">
        <div class="text-center" style="padding:18px 18px 8px;">
            <div class="w-11 h-11 bg-kosmos-primary text-white rounded-2xl flex items-center justify-center mx-auto mb-2.5 shadow-lg shadow-kosmos-primary/30">
                <i class="fas fa-user-plus text-base"></i>
            </div>
            <h1 class="text-lg font-bold text-kosmos-brown" style="font-family:'Playfair Display',serif;">Daftar Akun</h1>
            <p class="text-kosmos-muted text-[11px] mt-0.5">Buat akun baru untuk JakBar Cafe Hub</p>
        </div>

        @if($errors->any())
            <div class="mx-5 mb-3 bg-red-50 border border-red-200 text-red-700 px-3 py-2.5 rounded-lg text-[11px] flex items-start gap-2">
                <i class="fas fa-exclamation-circle text-red-500 mt-0.5"></i>
                <div class="flex-1">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" id="registerForm" style="padding:0 18px 18px;">
            @csrf

            <div class="mb-2.5">
                <label class="block text-[10px] font-bold tracking-wider text-kosmos-muted uppercase mb-1">Nama Lengkap</label>
                <div class="relative">
                    <span class="input-icon"><i class="fas fa-user"></i></span>
                    <input type="text" name="name" value="{{ old('name') }}" required minlength="2" maxlength="100"
                           placeholder="Nama lengkap Anda"
                           class="input">
                </div>
            </div>

            <div class="mb-2.5">
                <label class="block text-[10px] font-bold tracking-wider text-kosmos-muted uppercase mb-1">Email</label>
                <div class="relative">
                    <span class="input-icon"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" value="{{ old('email') }}" required maxlength="255"
                           placeholder="email@contoh.com" autocomplete="email"
                           class="input">
                </div>
            </div>

            {{-- Pilih Role --}}
            <div class="mb-2.5">
                <label class="block text-[10px] font-bold tracking-wider text-kosmos-muted uppercase mb-1.5">Daftar Sebagai</label>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                    <label class="role-pick" data-val="user">
                        <input type="radio" name="role" value="user" {{ old('role', 'user') === 'user' ? 'checked' : '' }} class="peer hidden" required>
                        <div class="border-2 border-kosmos-border rounded-xl p-2.5 text-center peer-checked:border-kosmos-primary peer-checked:bg-kosmos-primary/5 transition-all" style="min-height:60px;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                            <i class="fas fa-user text-kosmos-primary text-base"></i>
                            <p class="text-[11px] font-bold text-kosmos-brown mt-1">Pelanggan</p>
                        </div>
                    </label>
                    <label class="role-pick" data-val="vendor">
                        <input type="radio" name="role" value="vendor" {{ old('role') === 'vendor' ? 'checked' : '' }} class="peer hidden">
                        <div class="border-2 border-kosmos-border rounded-xl p-2.5 text-center peer-checked:border-kosmos-primary peer-checked:bg-kosmos-primary/5 transition-all" style="min-height:60px;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                            <i class="fas fa-store text-kosmos-primary text-base"></i>
                            <p class="text-[11px] font-bold text-kosmos-brown mt-1">Pemilik Cafe</p>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Invite Code untuk Karyawan --}}
            <div class="mb-2.5">
                <button type="button" onclick="toggleSlide('karyawanSection')" id="karyawanToggle"
                        style="width:100%;background:rgba(124,138,92,0.08);border:1px dashed rgba(124,138,92,0.4);border-radius:10px;padding:9px 12px;display:flex;align-items:center;justify-content:space-between;cursor:pointer;font-family:inherit;font-size:11.5px;font-weight:600;color:#7C8A5C;min-height:38px;">
                    <span><i class="fas fa-id-badge" style="margin-right:6px;"></i> Daftar sebagai Karyawan? (Butuh kode undangan)</span>
                    <i class="fas fa-chevron-down" id="karyawanChevron" style="transition:transform 0.3s;font-size:10px;"></i>
                </button>
                <div id="karyawanSection" class="slide-panel" style="background:rgba(124,138,92,0.05);border:1px solid rgba(124,138,92,0.2);border-top:none;border-radius:0 0 10px 10px;margin-top:-1px;">
                    <p class="text-[10.5px] text-kosmos-muted mb-2 leading-relaxed">
                        Karyawan perlu kode undangan khusus dari vendor.
                        Setelah daftar, hubungi vendor untuk aktivasi penuh.
                    </p>
                    <label class="block text-[10px] font-bold tracking-wider text-kosmos-muted uppercase mb-1">Kode Undangan</label>
                    <input type="text" name="invite_code" value="{{ old('invite_code') }}"
                           placeholder="Contoh: KARYAWAN2026" maxlength="50"
                           class="input" style="background:white;padding-left:12px;font-family:monospace;text-transform:uppercase;"
                           oninput="this.value = this.value.toUpperCase();">
                    <p class="text-[10px] text-kosmos-muted mt-1.5">
                        <i class="fas fa-info-circle"></i>
                        Demo kode undangan: <code style="background:#F7EAD9;padding:1px 5px;border-radius:4px;font-weight:700;color:#7C8A5C;">KARYAWAN2026</code>
                    </p>
                </div>
            </div>

            <div class="mb-2.5">
                <label class="block text-[10px] font-bold tracking-wider text-kosmos-muted uppercase mb-1">Password</label>
                <div class="relative">
                    <span class="input-icon"><i class="fas fa-lock"></i></span>
                    <input type="password" id="password" name="password" required minlength="8" maxlength="255"
                           placeholder="Minimal 8 karakter" autocomplete="new-password"
                           oninput="checkStrength(this.value)"
                           class="input" style="padding-right:42px;">
                    <button type="button" class="pwd-toggle" onclick="togglePwd('password', this)">
                        <i class="fas fa-eye text-xs"></i>
                    </button>
                </div>
                <div class="strength-track"><div id="strengthFill" class="strength-fill"></div></div>
                <div id="strengthLabel" style="font-size:10px;font-weight:600;margin-top:4px;color:#7A6355;"></div>
                <div class="req-list">
                    <div id="reqLen" class="req-item unmet"><span class="icon">○</span> Minimal 8 karakter</div>
                    <div id="reqLower" class="req-item unmet"><span class="icon">○</span> Huruf kecil (a-z)</div>
                    <div id="reqUpper" class="req-item unmet"><span class="icon">○</span> Huruf besar (A-Z)</div>
                    <div id="reqNum" class="req-item unmet"><span class="icon">○</span> Angka (0-9)</div>
                </div>
            </div>

            <div class="mb-2.5">
                <label class="block text-[10px] font-bold tracking-wider text-kosmos-muted uppercase mb-1">Konfirmasi Password</label>
                <div class="relative">
                    <span class="input-icon"><i class="fas fa-check"></i></span>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" maxlength="255"
                           placeholder="Ulangi password" autocomplete="new-password"
                           oninput="checkMatch()"
                           class="input" style="padding-right:42px;">
                    <button type="button" class="pwd-toggle" onclick="togglePwd('password_confirmation', this)">
                        <i class="fas fa-eye text-xs"></i>
                    </button>
                </div>
                <div id="matchLabel" style="font-size:10.5px;font-weight:600;margin-top:4px;display:none;"></div>
            </div>

            <div class="flex items-start gap-2 mb-3 pt-1">
                <input type="checkbox" id="terms" name="terms" value="1" required
                       class="mt-0.5 w-4 h-4 accent-kosmos-primary cursor-pointer">
                <label for="terms" class="text-[10.5px] text-kosmos-muted leading-snug cursor-pointer">
                    Saya menyetujui <a href="#" class="text-kosmos-primary font-semibold">S&K</a> dan <a href="#" class="text-kosmos-primary font-semibold">Kebijakan Privasi</a>
                </label>
            </div>

            <button type="submit" id="btnSubmit" class="btn-primary-lg">
                <span id="btnText"><i class="fas fa-user-plus"></i> Daftar Sekarang</span>
                <span id="btnLoader" style="display:none;"><i class="fas fa-spinner fa-spin"></i> Memproses...</span>
            </button>
        </form>

        <div style="padding:10px 18px;border-top:1px solid rgba(42,33,25,0.06);text-align:center;font-size:11.5px;">
            <span class="text-kosmos-muted">Sudah punya akun?</span>
            <a href="{{ route('login') }}" class="text-kosmos-primary font-bold ml-1">Masuk di sini</a>
        </div>
    </div>

    <script>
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

        function setReq(id, met) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.toggle('met', met);
            el.classList.toggle('unmet', !met);
            el.querySelector('.icon').textContent = met ? '✓' : '○';
        }

        function checkStrength(pwd) {
            const c = { Len: pwd.length >= 8, Lower: /[a-z]/.test(pwd), Upper: /[A-Z]/.test(pwd), Num: /[0-9]/.test(pwd) };
            setReq('reqLen', c.Len); setReq('reqLower', c.Lower); setReq('reqUpper', c.Upper); setReq('reqNum', c.Num);
            const score = Object.values(c).filter(Boolean).length;
            const map = [{ w:'0%', c:'transparent', t:'' }, { w:'25%', c:'#b84030', t:'Lemah' }, { w:'50%', c:'#f59e0b', t:'Sedang' }, { w:'75%', c:'#7C8A5C', t:'Kuat' }, { w:'100%', c:'#5a6b3e', t:'Sangat Kuat' }];
            const cur = map[score];
            const fill = document.getElementById('strengthFill');
            const lbl = document.getElementById('strengthLabel');
            fill.style.width = cur.w; fill.style.background = cur.c;
            lbl.textContent = cur.t; lbl.style.color = cur.c;
            checkMatch();
        }

        function checkMatch() {
            const p = document.getElementById('password').value;
            const c = document.getElementById('password_confirmation').value;
            const l = document.getElementById('matchLabel');
            if (!c) { l.style.display = 'none'; return; }
            l.style.display = 'block';
            l.textContent = p === c ? '✓ Password cocok' : '✗ Tidak cocok';
            l.style.color = p === c ? '#7C8A5C' : '#b84030';
        }

        // Visual feedback for role pick
        document.querySelectorAll('.role-pick').forEach(pick => {
            const input = pick.querySelector('input[type="radio"]');
            const updateState = () => {
                document.querySelectorAll('.role-pick').forEach(p => p.classList.remove('active-pick'));
                if (input.checked) pick.classList.add('active-pick');
            };
            pick.addEventListener('click', updateState);
            input.addEventListener('change', updateState);
            updateState();
        });

        function toggleSlide(panelId) {
            const panel = document.getElementById(panelId);
            const chevron = document.getElementById(panelId.replace('Section', 'Chevron'));
            if (panel.classList.contains('open')) {
                panel.classList.remove('open');
                if (chevron) chevron.style.transform = 'rotate(0deg)';
            } else {
                panel.classList.add('open');
                if (chevron) chevron.style.transform = 'rotate(180deg)';
            }
        }

        // Auto-open karyawan section jika ada old('invite_code')
        @if(old('invite_code'))
            document.getElementById('karyawanSection').classList.add('open');
            document.getElementById('karyawanChevron').style.transform = 'rotate(180deg)';
        @endif

        // Submit loading state
        document.getElementById('registerForm').addEventListener('submit', function() {
            document.getElementById('btnText').style.display = 'none';
            document.getElementById('btnLoader').style.display = 'inline';
            document.getElementById('btnSubmit').disabled = true;
        });
    </script>
</body>
</html>