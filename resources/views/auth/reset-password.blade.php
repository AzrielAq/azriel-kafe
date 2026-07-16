<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — JakBar Cafe Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #F7EAD9; }
        .card-kosmos { background: white; border-radius: 24px; box-shadow: 0 10px 40px rgba(42,33,25,0.1); border: 1px solid rgba(42,33,25,0.1); }
        .req-list { font-size: 11px; color: #7A6355; margin-top: 8px; display: flex; flex-direction: column; gap: 4px; }
        .req-item { display: flex; align-items: center; gap: 6px; transition: color 0.2s; }
        .req-item .icon { width: 12px; text-align: center; }
        .req-item.met { color: #7C8A5C; font-weight: 600; }
        .req-item.unmet { color: #b84030; }
        .strength-track { height: 4px; background: rgba(42,33,25,0.08); border-radius: 999px; overflow: hidden; margin-top: 8px; }
        .strength-fill { height: 100%; width: 0%; transition: all 0.3s; border-radius: 999px; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen bg-kosmos-bg px-4 py-10 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-kosmos-sage/10 blur-3xl"></div>
        <div class="absolute -bottom-[20%] -right-[10%] w-[50%] h-[50%] rounded-full bg-kosmos-primary/10 blur-3xl"></div>
    </div>

    <div class="card-kosmos p-8 md:p-10 w-full max-w-md relative z-10 my-8">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-kosmos-sage/15 text-kosmos-sage rounded-2xl flex items-center justify-center mx-auto mb-5">
                <i class="fas fa-shield-alt text-2xl"></i>
            </div>
            <h1 class="text-3xl font-serif font-bold text-kosmos-brown">Reset Password</h1>
            <p class="text-kosmos-muted mt-2 text-sm">Buat password baru untuk akun <strong class="text-kosmos-brown">{{ $email }}</strong></p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 mb-6 rounded-xl text-sm font-medium flex items-start gap-3">
                <i class="fas fa-exclamation-circle mt-0.5 text-red-500"></i>
                <ul class="list-disc pl-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label class="block text-xs font-bold tracking-wide text-kosmos-muted uppercase mb-1.5">Password Baru</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-kosmos-muted"><i class="fas fa-lock"></i></span>
                    <input type="password" id="password" name="password" required autofocus minlength="8" maxlength="255"
                           placeholder="Minimal 8 karakter"
                           oninput="checkStrength(this.value)"
                           class="w-full pl-11 pr-11 py-3 bg-kosmos-bg/30 border border-kosmos-border rounded-xl text-sm focus:ring-2 focus:ring-kosmos-primary/20 focus:border-kosmos-primary outline-none transition text-kosmos-brown">
                    <button type="button" onclick="togglePwd('password', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-kosmos-muted hover:text-kosmos-brown transition-colors outline-none">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="strength-track"><div id="strengthFill" class="strength-fill"></div></div>
                <div id="strengthLabel" style="font-size:11px;font-weight:600;margin-top:6px;color:#7A6355;"></div>
                <div class="req-list">
                    <div id="reqLen" class="req-item unmet"><span class="icon">○</span> Minimal 8 karakter</div>
                    <div id="reqLower" class="req-item unmet"><span class="icon">○</span> Huruf kecil (a-z)</div>
                    <div id="reqUpper" class="req-item unmet"><span class="icon">○</span> Huruf besar (A-Z)</div>
                    <div id="reqNum" class="req-item unmet"><span class="icon">○</span> Angka (0-9)</div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold tracking-wide text-kosmos-muted uppercase mb-1.5">Konfirmasi Password Baru</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-kosmos-muted"><i class="fas fa-check"></i></span>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" maxlength="255"
                           placeholder="Ulangi password baru"
                           oninput="checkMatch()"
                           class="w-full pl-11 pr-11 py-3 bg-kosmos-bg/30 border border-kosmos-border rounded-xl text-sm focus:ring-2 focus:ring-kosmos-primary/20 focus:border-kosmos-primary outline-none transition text-kosmos-brown">
                    <button type="button" onclick="togglePwd('password_confirmation', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-kosmos-muted hover:text-kosmos-brown transition-colors outline-none">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div id="matchLabel" style="font-size:11.5px;font-weight:600;margin-top:6px;display:none;"></div>
            </div>

            <button type="submit" class="w-full bg-kosmos-sage hover:bg-[#5a6b3e] text-white font-bold py-3.5 px-4 rounded-full shadow-md transition-all transform hover:-translate-y-1">
                Reset Password <i class="fas fa-check ml-1"></i>
            </button>
        </form>

        <p class="text-center text-kosmos-muted text-sm mt-8 border-t border-kosmos-border pt-6">
            <a href="{{ route('login') }}" class="text-kosmos-primary font-bold hover:text-kosmos-dark transition-colors">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Login
            </a>
        </p>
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
            if (p === c) { l.textContent = '✓ Password cocok'; l.style.color = '#7C8A5C'; }
            else { l.textContent = '✗ Password tidak cocok'; l.style.color = '#b84030'; }
        }
    </script>
</body>
</html>