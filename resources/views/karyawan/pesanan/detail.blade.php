@extends('karyawan.layouts.app')
@section('title', 'Detail Pesanan')

@section('content')

@php
    $sc = match($transaksi->status) {
        'Masuk'        => 'bg-blue-50 text-blue-700',
        'Dibayar'      => 'bg-kosmos-sage/15 text-kosmos-sage',
        'Diproses'     => 'bg-kosmos-primary/15 text-kosmos-primary',
        'Siap Diambil' => 'bg-kosmos-dark/15 text-kosmos-dark',
        'Selesai'      => 'bg-kosmos-bg text-kosmos-muted',
        'Komplain'     => 'bg-red-50 text-red-700',
        default        => 'bg-kosmos-bg text-kosmos-muted',
    };
@endphp

<div class="flex items-center justify-between mb-6 flex-wrap gap-3">
    <div>
        <a href="{{ route('karyawan.pesanan.index') }}" class="text-xs font-bold text-kosmos-muted hover:text-kosmos-brown transition">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-serif font-bold text-kosmos-brown mt-1">Pesanan {{ $transaksi->order_code }}</h1>
    </div>
    <span class="badge-status {{ $sc }} text-sm">{{ $transaksi->status }}</span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Kiri: Item Pesanan --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="card-kosmos p-6">
            <h2 class="font-serif font-bold text-kosmos-brown mb-4"><i class="fas fa-receipt text-kosmos-primary"></i> Item Pesanan</h2>
            <div class="space-y-3">
                @foreach($detail as $item)
                    <div class="flex items-center gap-3 p-3 bg-kosmos-bg/40 rounded-xl">
                        <span class="bg-kosmos-primary text-white rounded-full px-3 py-1 text-xs font-bold">{{ $item->jumlah }}x</span>
                        <div class="flex-1">
                            <div class="font-bold text-kosmos-brown">{{ $item->nama_menu }}</div>
                            <div class="text-xs text-kosmos-muted">Rp {{ number_format($item->harga_saat_transaksi, 0, ',', '.') }} / item</div>
                        </div>
                        <div class="font-bold text-kosmos-primary">Rp {{ number_format($item->harga_saat_transaksi * $item->jumlah, 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 pt-4 border-t-2 border-kosmos-border flex items-center justify-between">
                <span class="font-serif font-bold text-kosmos-brown">Total Pembayaran</span>
                <span class="font-bold text-kosmos-primary text-xl">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Kanan: Info Pelanggan & Aksi --}}
    <div class="space-y-6">
        {{-- Info Pelanggan --}}
        <div class="card-kosmos p-5">
            <h3 class="font-serif font-bold text-kosmos-brown mb-3 text-sm uppercase tracking-wider">
                <i class="fas fa-user text-kosmos-primary"></i> Pelanggan
            </h3>
            <div class="space-y-2 text-sm">
                <div>
                    <div class="text-[11px] text-kosmos-muted uppercase tracking-wider font-bold">Nama</div>
                    <div class="font-semibold text-kosmos-brown">{{ $transaksi->nama_pelanggan }}</div>
                </div>
                <div>
                    <div class="text-[11px] text-kosmos-muted uppercase tracking-wider font-bold">Email</div>
                    <div class="text-kosmos-brown">{{ $transaksi->email_pelanggan }}</div>
                </div>
                <div>
                    <div class="text-[11px] text-kosmos-muted uppercase tracking-wider font-bold">Waktu Pesan</div>
                    <div class="text-kosmos-brown">{{ \Carbon\Carbon::parse($transaksi->tgl)->format('d M Y, H:i') }} WIB</div>
                </div>
                <div>
                    <div class="text-[11px] text-kosmos-muted uppercase tracking-wider font-bold">Metode Bayar</div>
                    <div class="text-kosmos-brown uppercase font-bold tracking-wider">{{ $transaksi->channel_pembayaran }}</div>
                </div>
                @if($transaksi->waktu_pembayaran)
                <div>
                    <div class="text-[11px] text-kosmos-muted uppercase tracking-wider font-bold">Waktu Bayar</div>
                    <div class="text-kosmos-sage font-semibold">{{ \Carbon\Carbon::parse($transaksi->waktu_pembayaran)->format('d M Y, H:i') }} WIB</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Aksi --}}
        <div class="card-kosmos p-5">
            <h3 class="font-serif font-bold text-kosmos-brown mb-3 text-sm uppercase tracking-wider">
                <i class="fas fa-cogs text-kosmos-primary"></i> Aksi
            </h3>

            @if($transaksi->channel_pembayaran === 'qris' && $transaksi->status === 'Masuk')
                <a href="{{ route('karyawan.pesanan.qris', $transaksi->id) }}"
                   class="block w-full text-center bg-kosmos-sage hover:bg-[#5a6b3e] text-white font-bold text-sm py-3 rounded-full mb-3 transition">
                    <i class="fas fa-qrcode"></i> Tampilkan QRIS
                </a>
            @endif

            {{-- Aksi sesuai status --}}
            @if($transaksi->status === 'Masuk')
                <form action="{{ route('karyawan.pesanan.update-status', $transaksi->id) }}" method="POST" class="mb-3"
                      onsubmit="return confirm('Konfirmasi pembayaran {{ strtoupper($transaksi->channel_pembayaran) }} sudah diterima?')">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="Dibayar">
                    <button type="submit" class="w-full bg-kosmos-sage hover:bg-[#5a6b3e] text-white font-bold text-sm py-3 rounded-full transition">
                        <i class="fas fa-check-circle"></i> Konfirmasi Dibayar
                    </button>
                </form>
            @elseif($transaksi->status === 'Dibayar')
                <form action="{{ route('karyawan.pesanan.update-status', $transaksi->id) }}" method="POST" class="mb-3">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="Diproses">
                    <button type="submit" class="w-full bg-kosmos-primary hover:bg-kosmos-dark text-white font-bold text-sm py-3 rounded-full transition">
                        <i class="fas fa-fire"></i> Mulai Proses
                    </button>
                </form>
            @elseif($transaksi->status === 'Diproses')
                <form action="{{ route('karyawan.pesanan.update-status', $transaksi->id) }}" method="POST" class="mb-3">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="Siap Diambil">
                    <button type="submit" class="w-full bg-kosmos-dark hover:bg-[#a85f30] text-white font-bold text-sm py-3 rounded-full transition">
                        <i class="fas fa-bell-concierge"></i> Tandai Siap Diambil
                    </button>
                </form>
            @elseif($transaksi->status === 'Siap Diambil')
                <div class="bg-kosmos-dark/10 text-kosmos-dark p-3 rounded-xl text-xs font-semibold text-center">
                    <i class="fas fa-hourglass-half"></i> Menunggu pelanggan konfirmasi.
                </div>
            @elseif($transaksi->status === 'Selesai')
                <div class="bg-kosmos-sage/15 text-kosmos-sage p-3 rounded-xl text-xs font-semibold text-center">
                    <i class="fas fa-check-double"></i> Pesanan selesai.
                </div>
            @endif

            <a href="{{ route('karyawan.pesanan.index') }}" class="block w-full text-center bg-kosmos-bg hover:bg-kosmos-sec text-kosmos-brown font-bold text-sm py-3 rounded-full border border-kosmos-border transition">
                <i class="fas fa-list"></i> Daftar Pesanan
            </a>
        </div>
    </div>
</div>

@endsection