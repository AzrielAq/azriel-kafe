@extends('karyawan.layouts.app')
@section('title', 'Daftar Pesanan')

@section('content')

<div class="flex items-center justify-between mb-6 flex-wrap gap-4">
    <div>
        <h1 class="text-2xl font-serif font-bold text-kosmos-brown">Daftar Pesanan</h1>
        <p class="text-kosmos-muted text-sm mt-1">{{ $cafe->nama }} · Kelola semua pesanan pelanggan.</p>
    </div>
</div>

{{-- Filter Status --}}
<div class="flex gap-2 mb-6 overflow-x-auto pb-1">
    <a href="{{ route('karyawan.pesanan.index') }}"
       class="px-4 py-2 rounded-full text-xs font-bold transition {{ !request('status') ? 'bg-kosmos-primary text-white' : 'bg-white text-kosmos-muted border border-kosmos-border hover:bg-kosmos-bg' }}">
        <i class="fas fa-th"></i> Semua
    </a>
    @foreach(['Masuk', 'Dibayar', 'Diproses', 'Siap Diambil', 'Selesai', 'Komplain'] as $st)
        <a href="{{ route('karyawan.pesanan.index', ['status' => $st]) }}"
           class="px-4 py-2 rounded-full text-xs font-bold transition whitespace-nowrap {{ request('status') === $st ? 'bg-kosmos-primary text-white' : 'bg-white text-kosmos-muted border border-kosmos-border hover:bg-kosmos-bg' }}">
            {{ $st }}
        </a>
    @endforeach
</div>

<div class="card-kosmos overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-kosmos-bg/30 border-b border-kosmos-border">
                    <th class="px-5 py-4 text-left text-[11px] font-bold text-kosmos-muted uppercase tracking-wider">Kode</th>
                    <th class="px-5 py-4 text-left text-[11px] font-bold text-kosmos-muted uppercase tracking-wider">Pelanggan</th>
                    <th class="px-5 py-4 text-left text-[11px] font-bold text-kosmos-muted uppercase tracking-wider">Waktu</th>
                    <th class="px-5 py-4 text-left text-[11px] font-bold text-kosmos-muted uppercase tracking-wider">Total</th>
                    <th class="px-5 py-4 text-left text-[11px] font-bold text-kosmos-muted uppercase tracking-wider">Bayar</th>
                    <th class="px-5 py-4 text-center text-[11px] font-bold text-kosmos-muted uppercase tracking-wider">Status</th>
                    <th class="px-5 py-4 text-center text-[11px] font-bold text-kosmos-muted uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-kosmos-border/50">
                @forelse ($pesanan as $row)
                    @php
                        $sc = match($row->status) {
                            'Masuk'        => 'bg-blue-50 text-blue-700',
                            'Dibayar'      => 'bg-kosmos-sage/15 text-kosmos-sage',
                            'Diproses'     => 'bg-kosmos-primary/15 text-kosmos-primary',
                            'Siap Diambil' => 'bg-kosmos-dark/15 text-kosmos-dark',
                            'Selesai'      => 'bg-kosmos-bg text-kosmos-muted',
                            'Komplain'     => 'bg-red-50 text-red-700',
                            default        => 'bg-kosmos-bg text-kosmos-muted',
                        };
                    @endphp
                    <tr class="hover:bg-kosmos-bg/30 transition">
                        <td class="px-5 py-4 font-bold text-kosmos-primary text-xs">{{ $row->order_code }}</td>
                        <td class="px-5 py-4">
                            <p class="font-bold text-kosmos-brown text-sm">{{ $row->nama_pelanggan }}</p>
                            <p class="text-[11px] text-kosmos-muted">{{ $row->email_pelanggan }}</p>
                        </td>
                        <td class="px-5 py-4 text-xs">
                            <p class="font-semibold text-kosmos-brown">{{ \Carbon\Carbon::parse($row->tgl)->format('d M Y') }}</p>
                            <p class="text-[11px] text-kosmos-muted">{{ \Carbon\Carbon::parse($row->tgl)->format('H:i') }} WIB</p>
                        </td>
                        <td class="px-5 py-4 font-bold text-kosmos-brown">Rp {{ number_format($row->total_harga, 0, ',', '.') }}</td>
                        <td class="px-5 py-4">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-kosmos-primary">{{ $row->channel_pembayaran }}</span>
                            @if($row->waktu_pembayaran)
                                <p class="text-[11px] text-kosmos-sage font-medium mt-0.5"><i class="fas fa-check"></i> Lunas</p>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="badge-status {{ $sc }}">{{ $row->status }}</span>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <a href="{{ route('karyawan.pesanan.detail', $row->id) }}"
                               class="inline-flex items-center gap-1.5 bg-kosmos-sec/30 hover:bg-kosmos-sec text-kosmos-brown text-xs font-bold px-3 py-2 rounded-lg transition border border-kosmos-border/50">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-16 text-center">
                            <i class="fas fa-receipt text-5xl text-kosmos-border mb-3"></i>
                            <p class="font-serif font-bold text-kosmos-brown text-lg">Belum ada pesanan</p>
                            <p class="text-kosmos-muted text-sm mt-1">Belum ada pesanan dengan filter ini.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($pesanan, 'links'))
        <div class="p-4 border-t border-kosmos-border">
            {{ $pesanan->links() }}
        </div>
    @endif
</div>

@endsection