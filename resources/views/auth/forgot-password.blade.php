<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — JakBar Cafe Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #F7EAD9; }
        .card-kosmos { background: white; border-radius: 24px; box-shadow: 0 10px 40px rgba(42,33,25,0.1); border: 1px solid rgba(42,33,25,0.1); }
        .dev-link-box { background: rgba(245,158,11,0.08); border: 1.5px dashed rgba(245,158,11,0.4); border-radius: 12px; padding: 14px 16px; word-break: break-all; font-family: monospace; font-size: 12px; color: #92400e; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen bg-kosmos-bg px-4 py-10 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-kosmos-sage/10 blur-3xl"></div>
        <div class="absolute -bottom-[20%] -right-[10%] w-[50%] h-[50%] rounded-full bg-kosmos-primary/10 blur-3xl"></div>
    </div>

    <div class="card-kosmos p-8 md:p-10 w-full max-w-md relative z-10 my-8">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-kosmos-primary/15 text-kosmos-primary rounded-2xl flex items-center justify-center mx-auto mb-5">
                <i class="fas fa-key text-2xl"></i>
            </div>
            <h1 class="text-3xl font-serif font-bold text-kosmos-brown">Lupa Password?</h1>
            <p class="text-kosmos-muted mt-2 text-sm">Masukkan email Anda dan kami akan kirimkan link untuk reset password.</p>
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

        @if(session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 p-4 mb-6 rounded-xl text-sm flex items-start gap-3">
                <i class="fas fa-check-circle mt-0.5 text-green-500"></i>
                <div>{{ session('status') }}</div>
            </div>
        @endif

        {{-- Development helper: tampilkan link reset langsung --}}
        @if(session('dev_token') && session('dev_email'))
            <div class="mb-6">
                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700 mb-2">
                    <i class="fas fa-flask"></i> Mode Demo — Link Reset (development only)
                </p>
                <div class="dev-link-box">
                    <div class="text-amber-700 mb-1">Email: <strong>{{ session('dev_email') }}</strong></div>
                    <a href="{{ route('password.reset', ['token' => session('dev_token'), 'email' => session('dev_email')]) }}"
                       class="text-kosmos-primary font-semibold hover:underline">
                        Klik di sini untuk reset password →
                    </a>
                    <div class="text-amber-600 text-[10.5px] mt-2">Token ini kadaluarsa dalam 30 menit.</div>
                </div>
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold tracking-wide text-kosmos-muted uppercase mb-1.5">Email</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-kosmos-muted"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus maxlength="255"
                           placeholder="nama@email.com"
                           class="w-full pl-11 pr-4 py-3 bg-kosmos-bg/30 border border-kosmos-border rounded-xl text-sm focus:ring-2 focus:ring-kosmos-primary/20 focus:border-kosmos-primary outline-none transition text-kosmos-brown">
                </div>
            </div>

            <button type="submit" class="w-full bg-kosmos-primary hover:bg-kosmos-dark text-white font-bold py-3.5 px-4 rounded-full shadow-md shadow-kosmos-primary/20 transition-all transform hover:-translate-y-1">
                Kirim Link Reset <i class="fas fa-paper-plane ml-1"></i>
            </button>
        </form>

        <p class="text-center text-kosmos-muted text-sm mt-8 border-t border-kosmos-border pt-6">
            Ingat password? <a href="{{ route('login') }}" class="text-kosmos-primary font-bold hover:text-kosmos-dark transition-colors">Masuk di sini</a>
        </p>

        <div class="text-center mt-4">
            <a href="{{ url('/') }}" class="text-xs text-kosmos-muted hover:text-kosmos-brown transition-colors">
                <i class="fas fa-home mr-1"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>