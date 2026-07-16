@extends('karyawan.layouts.app')
@section('title', 'QRIS Pesanan')

@section('content')

<div class="max-w-md mx-auto">
    <a href="{{ route('karyawan.pesanan.detail', $transaksi->id) }}" class="inline-flex items-center gap-2 text-sm text-kosmos-muted hover:text-kosmos-brown mb-6 transition font-medium">
        <i class="fas fa-arrow-left text-xs"></i> Kembali ke Detail
    </a>

    <div class="card-kosmos p-8 text-center bg-white">
        <p class="text-xs font-bold text-kosmos-muted uppercase tracking-widest mb-2">QRIS Pembayaran</p>
        <h2 class="text-3xl font-serif font-bold text-kosmos-brown mb-2">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</h2>
        <p class="text-sm text-kosmos-muted mb-8">Tunjukkan QR ini kepada pelanggan untuk scan</p>

        {{-- Fake QRIS --}}
        <div class="flex justify-center mb-8">
            <div class="relative p-5 bg-kosmos-bg border border-kosmos-border rounded-[2rem] shadow-inner">
                <svg width="200" height="200" viewBox="0 0 200 200" class="rounded-xl">
                    <rect width="200" height="200" fill="transparent"/>
                    <rect x="10" y="10" width="50" height="50" rx="3" fill="#3A2A1D"/>
                    <rect x="18" y="18" width="34" height="34" rx="1" fill="#F7EAD9"/>
                    <rect x="24" y="24" width="22" height="22" rx="1" fill="#3A2A1D"/>
                    <rect x="140" y="10" width="50" height="50" rx="3" fill="#3A2A1D"/>
                    <rect x="148" y="18" width="34" height="34" rx="1" fill="#F7EAD9"/>
                    <rect x="154" y="24" width="22" height="22" rx="1" fill="#3A2A1D"/>
                    <rect x="10" y="140" width="50" height="50" rx="3" fill="#3A2A1D"/>
                    <rect x="18" y="148" width="34" height="34" rx="1" fill="#F7EAD9"/>
                    <rect x="24" y="154" width="22" height="22" rx="1" fill="#3A2A1D"/>
                    <g fill="#3A2A1D">
                        <rect x="75" y="10" width="7" height="7"/><rect x="90" y="10" width="7" height="7"/><rect x="105" y="10" width="7" height="7"/><rect x="120" y="10" width="7" height="7"/>
                        <rect x="75" y="25" width="7" height="7"/><rect x="100" y="25" width="7" height="7"/><rect x="115" y="25" width="7" height="7"/>
                        <rect x="85" y="40" width="7" height="7"/><rect x="110" y="40" width="7" height="7"/>
                        <rect x="10" y="75" width="7" height="7"/><rect x="25" y="75" width="7" height="7"/><rect x="50" y="75" width="7" height="7"/><rect x="65" y="75" width="7" height="7"/>
                        <rect x="80" y="75" width="7" height="7"/><rect x="105" y="75" width="7" height="7"/><rect x="120" y="75" width="7" height="7"/><rect x="135" y="75" width="7" height="7"/><rect x="160" y="75" width="7" height="7"/><rect x="175" y="75" width="7" height="7"/>
                        <rect x="80" y="90" width="7" height="7"/><rect x="115" y="90" width="7" height="7"/><rect x="140" y="90" width="7" height="7"/><rect x="165" y="90" width="7" height="7"/>
                        <rect x="80" y="105" width="7" height="7"/><rect x="95" y="105" width="7" height="7"/><rect x="125" y="105" width="7" height="7"/><rect x="150" y="105" width="7" height="7"/>
                        <rect x="10" y="120" width="7" height="7"/><rect x="35" y="120" width="7" height="7"/><rect x="60" y="120" width="7" height="7"/><rect x="85" y="120" width="7" height="7"/><rect x="100" y="120" width="7" height="7"/><rect x="115" y="120" width="7" height="7"/><rect x="140" y="120" width="7" height="7"/><rect x="175" y="120" width="7" height="7"/>
                        <rect x="75" y="135" width="7" height="7"/><rect x="100" y="135" width="7" height="7"/><rect x="115" y="135" width="7" height="7"/><rect x="140" y="135" width="7" height="7"/><rect x="165" y="135" width="7" height="7"/>
                        <rect x="75" y="155" width="7" height="7"/><rect x="95" y="155" width="7" height="7"/><rect x="110" y="155" width="7" height="7"/><rect x="135" y="155" width="7" height="7"/><rect x="160" y="155" width="7" height="7"/><rect x="175" y="155" width="7" height="7"/>
                        <rect x="75" y="170" width="7" height="7"/><rect x="100" y="170" width="7" height="7"/><rect x="125" y="170" width="7" height="7"/><rect x="150" y="170" width="7" height="7"/><rect x="175" y="170" width="7" height="7"/>
                        <rect x="85" y="180" width="7" height="7"/><rect x="110" y="180" width="7" height="7"/><rect x="135" y="180" width="7" height="7"/><rect x="160" y="180" width="7" height="7"/>
                        <rect x="75" y="120" width="7" height="7"/><rect x="140" y="80" width="7" height="7"/><rect x="120" y="170" width="7" height="7"/><rect x="160" y="155" width="7" height="7"/>
                        <rect x="75" y="80" width="7" height="7"/><rect x="125" y="80" width="7" height="7"/><rect x="85" y="105" width="7" height="7"/><rect x="120" y="60" width="7" height="7"/>
                    </g>
                    <rect x="88" y="88" width="24" height="24" rx="4" fill="#F7EAD9"/>
                    <rect x="91" y="91" width="18" height="18" rx="2" fill="#E8935A"/>
                    <text x="100" y="103" font-size="9" fill="white" text-anchor="middle" font-weight="bold">Q</text>
                </svg>
            </div>
        </div>

        <div id="statusBox" class="mb-4 p-3.5 bg-kosmos-bg border border-kosmos-border rounded-xl shadow-sm transition-colors duration-300">
            <p class="text-kosmos-brown text-sm font-bold" id="statusText"><i class="fas fa-circle-notch fa-spin mr-1"></i> Menunggu pembayaran pelanggan...</p>
        </div>

        <p class="text-xs text-kosmos-muted font-mono mt-4">ID Transaksi: #{{ substr($transaksi->id, 0, 8) }}...</p>
    </div>

    <div class="mt-4 text-center">
        <p class="text-xs text-kosmos-muted">
            <i class="fas fa-info-circle"></i> Status akan otomatis terupdate saat pelanggan menyelesaikan pembayaran.
        </p>
    </div>
</div>

<script>
const transaksiId = '{{ $transaksi->id }}';
setInterval(async () => {
    try {
        const res = await fetch(`/api/transaksi/${transaksiId}/status`);
        const data = await res.json();
        if (data.status === 'Dibayar') {
            const box = document.getElementById('statusBox');
            const text = document.getElementById('statusText');
            box.className = 'mb-4 p-3.5 bg-kosmos-sage/10 border border-kosmos-sage/30 rounded-xl shadow-sm';
            text.className = 'text-kosmos-sage text-sm font-bold';
            text.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Pembayaran berhasil!';
        }
    } catch(e) {}
}, 3000);
</script>

@endsection