@extends('karyawan.layouts.app')
@section('title', 'Dashboard Karyawan')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-8 flex-wrap gap-4">
    <div>
        <h1 class="text-3xl font-serif font-bold text-kosmos-brown">Halo, {{ Auth::user()->name }}! 👋</h1>
        <p class="text-kosmos-muted text-sm mt-1">
            Kelola pesanan masuk untuk <strong>{{ $cafe->nama }}</strong>.
        </p>
    </div>
    <div class="flex items-center gap-2 text-sm">
        <span class="text-kosmos-muted">Status Cafe:</span>
        @if($cafe->is_open)
            <span class="badge-status bg-kosmos-sage/15 text-kosmos-sage"><i class="fas fa-door-open"></i> BUKA</span>
        @else
            <span class="badge-status bg-red-50 text-red-600"><i class="fas fa-door-closed"></i> TUTUP</span>
        @endif
    </div>
</div>

{{-- Statistik --}}
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-8">
    <div class="card-kosmos p-4">
        <div class="flex items-center justify-between mb-2">
            <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <i class="fas fa-bell"></i>
            </div>
        </div>
        <p class="text-3xl font-serif font-bold text-kosmos-brown">{{ $stats['pesanan_baru'] }}</p>
        <p class="text-[11px] text-kosmos-muted uppercase tracking-wide font-semibold mt-1">Pesanan Baru</p>
    </div>
    <div class="card-kosmos p-4">
        <div class="flex items-center justify-between mb-2">
            <div class="w-9 h-9 rounded-xl bg-kosmos-sage/15 text-kosmos-sage flex items-center justify-center">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <p class="text-3xl font-serif font-bold text-kosmos-brown">{{ $stats['siap_diproses'] }}</p>
        <p class="text-[11px] text-kosmos-muted uppercase tracking-wide font-semibold mt-1">Siap Diproses</p>
    </div>
    <div class="card-kosmos p-4">
        <div class="flex items-center justify-between mb-2">
            <div class="w-9 h-9 rounded-xl bg-kosmos-primary/15 text-kosmos-primary flex items-center justify-center">
                <i class="fas fa-fire"></i>
            </div>
        </div>
        <p class="text-3xl font-serif font-bold text-kosmos-brown">{{ $stats['sedang_diproses'] }}</p>
        <p class="text-[11px] text-kosmos-muted uppercase tracking-wide font-semibold mt-1">Diproses</p>
    </div>
    <div class="card-kosmos p-4">
        <div class="flex items-center justify-between mb-2">
            <div class="w-9 h-9 rounded-xl bg-kosmos-dark/15 text-kosmos-dark flex items-center justify-center">
                <i class="fas fa-bell-concierge"></i>
            </div>
        </div>
        <p class="text-3xl font-serif font-bold text-kosmos-brown">{{ $stats['siap_diambil'] }}</p>
        <p class="text-[11px] text-kosmos-muted uppercase tracking-wide font-semibold mt-1">Siap Diambil</p>
    </div>
    <div class="card-kosmos p-4">
        <div class="flex items-center justify-between mb-2">
            <div class="w-9 h-9 rounded-xl bg-kosmos-brown/10 text-kosmos-brown flex items-center justify-center">
                <i class="fas fa-check-double"></i>
            </div>
        </div>
        <p class="text-3xl font-serif font-bold text-kosmos-brown">{{ $stats['selesai_hari_ini'] }}</p>
        <p class="text-[11px] text-kosmos-muted uppercase tracking-wide font-semibold mt-1">Selesai Hari Ini</p>
    </div>
    <div class="card-kosmos p-4">
        <div class="flex items-center justify-between mb-2">
            <div class="w-9 h-9 rounded-xl bg-green-50 text-green-700 flex items-center justify-center">
                <i class="fas fa-coins"></i>
            </div>
        </div>
        <p class="text-xl font-serif font-bold text-kosmos-brown">Rp {{ number_format($stats['pendapatan_hari_ini']/1000, 0, ',', '.') }}K</p>
        <p class="text-[11px] text-kosmos-muted uppercase tracking-wide font-semibold mt-1">Pendapatan Hari Ini</p>
    </div>
</div>

{{-- Pesanan Aktif --}}
<div class="card-kosmos p-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-serif font-bold text-kosmos-brown">
            <i class="fas fa-fire text-kosmos-primary"></i> Pesanan Aktif (perlu ditangani)
        </h2>
        <a href="{{ route('karyawan.pesanan.index') }}" class="text-xs font-bold text-kosmos-primary hover:underline">
            Lihat Semua →
        </a>
    </div>

    @if($pesananAktif->isEmpty())
        <div class="text-center py-12">
            <i class="fas fa-coffee text-5xl text-kosmos-border mb-3"></i>
            <p class="font-serif font-bold text-kosmos-brown text-lg">Tidak ada pesanan aktif</p>
            <p class="text-kosmos-muted text-sm mt-1">Pesanan baru akan muncul di sini secara real-time.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left border-b border-kosmos-border">
                        <th class="py-3 px-2 text-[11px] font-bold text-kosmos-muted uppercase tracking-wider">Kode</th>
                        <th class="py-3 px-2 text-[11px] font-bold text-kosmos-muted uppercase tracking-wider">Pelanggan</th>
                        <th class="py-3 px-2 text-[11px] font-bold text-kosmos-muted uppercase tracking-wider">Waktu</th>
                        <th class="py-3 px-2 text-[11px] font-bold text-kosmos-muted uppercase tracking-wider">Total</th>
                        <th class="py-3 px-2 text-[11px] font-bold text-kosmos-muted uppercase tracking-wider">Status</th>
                        <th class="py-3 px-2 text-[11px] font-bold text-kosmos-muted uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesananAktif as $p)
                        @php
                            $sc = match($p->status) {
                                'Masuk'        => 'bg-blue-50 text-blue-700',
                                'Dibayar'      => 'bg-kosmos-sage/15 text-kosmos-sage',
                                'Diproses'     => 'bg-kosmos-primary/15 text-kosmos-primary',
                                default        => 'bg-kosmos-bg text-kosmos-muted',
                            };
                        @endphp
                        <tr class="border-b border-kosmos-border/50 hover:bg-kosmos-bg/30 transition">
                            <td class="py-3 px-2 font-bold text-kosmos-primary text-xs">{{ $p->order_code }}</td>
                            <td class="py-3 px-2">
                                <div class="font-bold text-kosmos-brown text-sm">{{ $p->nama_pelanggan }}</div>
                                <div class="text-[11px] text-kosmos-muted">{{ $p->email_pelanggan }}</div>
                            </td>
                            <td class="py-3 px-2 text-kosmos-muted text-xs">
                                {{ \Carbon\Carbon::parse($p->tgl)->format('H:i') }} WIB
                            </td>
                            <td class="py-3 px-2 font-bold text-kosmos-brown">
                                Rp {{ number_format($p->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-2">
                                <span class="badge-status {{ $sc }}">{{ $p->status }}</span>
                            </td>
                            <td class="py-3 px-2 text-right">
                                <a href="{{ route('karyawan.pesanan.detail', $p->id) }}"
                                   class="inline-flex items-center gap-1 bg-kosmos-primary hover:bg-kosmos-dark text-white text-xs font-semibold px-3 py-1.5 rounded-full transition">
                                    <i class="fas fa-arrow-right"></i> Proses
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Tips --}}
<div class="mt-6 card-kosmos p-5 bg-kosmos-primary/5 border-kosmos-primary/20">
    <h3 class="font-serif font-bold text-kosmos-brown mb-2 flex items-center gap-2">
        <i class="fas fa-info-circle text-kosmos-primary"></i> Alur Pesanan
    </h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs">
        <div class="bg-white/60 rounded-xl p-3">
            <div class="font-bold text-blue-700 mb-1">1. MASUK</div>
            <p class="text-kosmos-muted">Pesanan baru dari pelanggan.</p>
        </div>
        <div class="bg-white/60 rounded-xl p-3">
            <div class="font-bold text-kosmos-sage mb-1">2. DIBAYAR</div>
            <p class="text-kosmos-muted">Setelah pembayaran cash/QRIS diterima.</p>
        </div>
        <div class="bg-white/60 rounded-xl p-3">
            <div class="font-bold text-kosmos-primary mb-1">3. DIPROSES</div>
            <p class="text-kosmos-muted">Pesanan sedang dibuat.</p>
        </div>
        <div class="bg-white/60 rounded-xl p-3">
            <div class="font-bold text-kosmos-dark mb-1">4. SIAP DIAMBIL</div>
            <p class="text-kosmos-muted">Pesanan siap, pelanggan konfirmasi.</p>
        </div>
    </div>
</div>

@endsection