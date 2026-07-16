@extends('vendor.layouts.app')
@section('title', 'Manajemen Menu')
@section('page_title', 'Manajemen Menu')

@section('content')

@if(session('success'))
    <div class="mb-4 flex items-center gap-3 bg-kosmos-sage/10 border border-kosmos-sage/20 text-kosmos-sage px-4 py-3 rounded-xl text-sm">
        <i class="fas fa-check-circle"></i>{{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-4 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
        <i class="fas fa-exclamation-circle text-red-500"></i>{{ session('error') }}
    </div>
@endif
@if($errors->any())
    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
        <ul class="list-disc pl-5 space-y-1 font-semibold text-xs">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="flex items-center justify-between mb-6 flex-wrap gap-4">
    <div>
        <h1 class="text-2xl font-serif font-bold text-kosmos-brown">Daftar Menu</h1>
        <p class="text-kosmos-muted text-sm mt-1">Kelola hidangan dan minuman yang tersedia di kafe Anda.</p>
    </div>
    <button onclick="document.getElementById('addModal').classList.remove('hidden')"
        class="flex items-center gap-2 bg-kosmos-primary hover:bg-kosmos-dark text-white font-semibold text-sm py-2.5 px-5 rounded-full shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md hover:shadow-kosmos-primary/30">
        <i class="fas fa-plus text-xs"></i> Tambah Menu
    </button>
</div>

{{-- Statistik per Kategori --}}
@php
    $kategoriList = ['makanan_berat', 'dessert', 'kopi', 'non_kopi'];
    $kategoriCount = [];
    foreach ($kategoriList as $k) {
        $kategoriCount[$k] = $menus->where('kategori', $k)->count();
    }
@endphp
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
    @foreach($kategoriList as $k)
        @php
            $label = \App\Http\Controllers\VendorController::getKategoriLabel($k);
            $icon  = \App\Http\Controllers\VendorController::getKategoriIcon($k);
            $color = \App\Http\Controllers\VendorController::getKategoriColor($k);
            $count = $kategoriCount[$k];
        @endphp
        <button type="button" onclick="filterKategori('{{ $k }}')"
                data-kat="{{ $k }}"
                class="kat-chip card-kosmos p-4 text-left hover:-translate-y-1 transition-transform border-2 border-transparent"
                style="cursor:pointer;">
            <div class="flex items-center justify-between mb-2">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center"
                     style="background:{{ $color['bg'] }};color:{{ $color['text'] }};">
                    <i class="fas {{ $icon }}"></i>
                </div>
                <span class="text-2xl font-serif font-bold text-kosmos-brown">{{ $count }}</span>
            </div>
            <p class="text-xs font-semibold text-kosmos-brown">{{ $label }}</p>
        </button>
    @endforeach
</div>

{{-- Tab Filter --}}
<div class="flex gap-2 mb-6 overflow-x-auto pb-1" id="filterTabs">
    <button type="button" onclick="filterKategori('all')" data-kat="all"
            class="kat-tab flex-shrink-0 px-4 py-2 rounded-full text-xs font-bold transition-all"
            style="background:var(--primary);color:#fff;">
        <i class="fas fa-th"></i> Semua ({{ count($menus) }})
    </button>
    @foreach($kategoriList as $k)
        @php
            $icon = \App\Http\Controllers\VendorController::getKategoriIcon($k);
        @endphp
        <button type="button" onclick="filterKategori('{{ $k }}')" data-kat="{{ $k }}"
                class="kat-tab flex-shrink-0 px-4 py-2 rounded-full text-xs font-bold transition-all"
                style="background:#fff;color:var(--muted);border:1.5px solid var(--border);">
            <i class="fas {{ $icon }}"></i> {{ \App\Http\Controllers\VendorController::getKategoriLabel($k) }}
        </button>
    @endforeach
</div>

<!-- Menu Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6" id="menuGrid">
    @forelse ($menus as $item)
        @php
            $kat = $item->kategori ?? 'non_kopi';
            $label = \App\Http\Controllers\VendorController::getKategoriLabel($kat);
            $icon  = \App\Http\Controllers\VendorController::getKategoriIcon($kat);
            $color = \App\Http\Controllers\VendorController::getKategoriColor($kat);
            $status = $item->status ?? 'tersedia';
        @endphp
        <div class="menu-item card-kosmos overflow-hidden flex flex-col group hover:-translate-y-1 transition-transform" data-kat="{{ $kat }}">
            <div class="relative">
                @if($item->gambar)
                    <img src="{{ $item->gambar }}" alt="{{ $item->nama_menu }}" class="w-full h-40 object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="w-full h-40 bg-kosmos-sec/30 items-center justify-center" style="display:none;">
                        <i class="fas fa-image text-4xl text-kosmos-border"></i>
                    </div>
                @else
                    <div class="w-full h-40 bg-kosmos-sec/30 flex items-center justify-center">
                        <i class="fas fa-image text-4xl text-kosmos-border"></i>
                    </div>
                @endif
                {{-- Badge Kategori --}}
                <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold backdrop-blur-sm"
                      style="background:{{ $color['bg'] }};color:{{ $color['text'] }};">
                    <i class="fas {{ $icon }}" style="font-size:9px;"></i> {{ $label }}
                </span>
                {{-- Badge Status --}}
                <span class="absolute top-3 right-3 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold {{ $status === 'habis' ? 'bg-red-500 text-white' : 'bg-kosmos-sage text-white' }}">
                    {{ $status === 'habis' ? 'Habis' : 'Tersedia' }}
                </span>
            </div>
            <div class="p-5 flex flex-col gap-3 flex-1">
                <div>
                    <h3 class="font-serif font-bold text-kosmos-brown text-base group-hover:text-kosmos-primary transition-colors">{{ $item->nama_menu }}</h3>
                    @if($item->deskripsi)
                        <p class="text-kosmos-muted text-xs mt-1.5 line-clamp-2 leading-relaxed">{{ $item->deskripsi }}</p>
                    @endif
                </div>
                <p class="text-kosmos-primary font-bold text-lg mt-1">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                <div class="flex gap-2 pt-4 border-t border-kosmos-border mt-auto">
                    <button onclick="openEditModal('{{ $item->id }}', '{{ addslashes($item->nama_menu) }}', {{ (float)$item->harga }}, '{{ addslashes($item->deskripsi ?? '') }}', '{{ $status }}', '{{ addslashes($item->gambar ?? '') }}', '{{ $kat }}')"
                        class="flex-1 flex items-center justify-center gap-1.5 bg-kosmos-sec/30 hover:bg-kosmos-sec text-kosmos-brown text-xs font-semibold py-2.5 rounded-xl transition-colors border border-kosmos-border/50">
                        <i class="fas fa-pen text-xs"></i> Edit
                    </button>
                    <form action="{{ route('vendor.menu.destroy', $item->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus menu &quot;{{ addslashes($item->nama_menu) }}&quot;?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full flex items-center justify-center gap-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold py-2.5 rounded-xl transition-colors">
                            <i class="fas fa-trash text-xs"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-3 card-kosmos p-16 text-center">
            <i class="fas fa-utensils text-5xl text-kosmos-border mb-4"></i>
            <p class="text-kosmos-brown font-serif font-bold text-lg">Belum ada menu</p>
            <p class="text-kosmos-muted text-sm mt-1">Tambahkan menu baru menggunakan tombol di atas.</p>
        </div>
    @endforelse

    {{-- Empty state per kategori (hidden by default) --}}
    <div id="emptyKategori" class="col-span-3 card-kosmos p-16 text-center hidden">
        <i class="fas fa-filter text-5xl text-kosmos-border mb-4"></i>
        <p class="text-kosmos-brown font-serif font-bold text-lg">Tidak ada menu di kategori ini</p>
        <p class="text-kosmos-muted text-sm mt-1">Tambah menu baru atau pilih kategori lain.</p>
    </div>
</div>

<!-- Modal Tambah Menu -->
<div id="addModal" class="fixed inset-0 z-[100] hidden bg-black/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden border border-kosmos-border max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-5 bg-kosmos-bg border-b border-kosmos-border flex items-center justify-between sticky top-0 z-10">
            <h3 class="font-serif font-bold text-kosmos-brown text-lg">Tambah Menu Baru</h3>
            <button onclick="closeAddModal()" class="text-kosmos-muted hover:text-kosmos-brown transition"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('vendor.menu.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            {{-- Kategori --}}
            <div>
                <label class="block text-xs font-semibold tracking-wide text-kosmos-muted uppercase mb-2">Kategori <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 gap-2" id="addKategoriGrid">
                    @php
                        $kategoriOpts = [
                            'makanan_berat' => ['label' => 'Makanan Berat', 'icon' => 'fa-utensils', 'color' => '#E8935A'],
                            'dessert'       => ['label' => 'Dessert',       'icon' => 'fa-ice-cream', 'color' => '#E87999'],
                            'kopi'          => ['label' => 'Kopi',          'icon' => 'fa-mug-hot', 'color' => '#7A5A48'],
                            'non_kopi'      => ['label' => 'Non-Kopi',      'icon' => 'fa-glass-water', 'color' => '#7C8A5C'],
                        ];
                    @endphp
                    @foreach($kategoriOpts as $val => $opt)
                        <label class="kategori-pick cursor-pointer" data-val="{{ $val }}">
                            <input type="radio" name="kategori" value="{{ $val }}" required class="peer hidden" {{ old('kategori') === $val ? 'checked' : '' }}>
                            <div class="px-3 py-3 rounded-xl border-2 border-kosmos-border bg-white hover:border-kosmos-primary peer-checked:border-kosmos-primary peer-checked:bg-kosmos-primary/5 transition-all text-center">
                                <i class="fas {{ $opt['icon'] }}" style="color:{{ $opt['color'] }};font-size:18px;"></i>
                                <p class="text-xs font-semibold text-kosmos-brown mt-1">{{ $opt['label'] }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold tracking-wide text-kosmos-muted uppercase mb-1.5">Nama Menu <span class="text-red-500">*</span></label>
                <input type="text" name="nama_menu" value="{{ old('nama_menu') }}" required minlength="2" maxlength="100"
                       class="w-full px-3.5 py-2.5 bg-kosmos-bg/30 border border-kosmos-border rounded-xl text-sm focus:ring-2 focus:ring-kosmos-primary/20 focus:border-kosmos-primary outline-none transition text-kosmos-text"
                       placeholder="Contoh: Nasi Goreng Spesial">
            </div>
            <div>
                <label class="block text-xs font-semibold tracking-wide text-kosmos-muted uppercase mb-1.5">Harga (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="harga" value="{{ old('harga') }}" required min="1000" max="9999999" step="500"
                       class="w-full px-3.5 py-2.5 bg-kosmos-bg/30 border border-kosmos-border rounded-xl text-sm focus:ring-2 focus:ring-kosmos-primary/20 focus:border-kosmos-primary outline-none transition text-kosmos-text"
                       placeholder="25000">
                <p class="text-[11px] text-kosmos-muted mt-1">Minimal Rp 1.000.</p>
            </div>
            <div>
                <label class="block text-xs font-semibold tracking-wide text-kosmos-muted uppercase mb-1.5">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" rows="2" maxlength="500"
                          class="w-full px-3.5 py-2.5 bg-kosmos-bg/30 border border-kosmos-border rounded-xl text-sm focus:ring-2 focus:ring-kosmos-primary/20 focus:border-kosmos-primary outline-none transition resize-none text-kosmos-text"
                          placeholder="Deskripsi singkat menu...">{{ old('deskripsi') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold tracking-wide text-kosmos-muted uppercase mb-1.5">URL Gambar (Opsional)</label>
                <input type="url" name="gambar" value="{{ old('gambar') }}" maxlength="500"
                       class="w-full px-3.5 py-2.5 bg-kosmos-bg/30 border border-kosmos-border rounded-xl text-sm font-mono focus:ring-2 focus:ring-kosmos-primary/20 focus:border-kosmos-primary outline-none transition text-kosmos-text"
                       placeholder="https://images.unsplash.com/...">
            </div>
            <div>
                <label class="block text-xs font-semibold tracking-wide text-kosmos-muted uppercase mb-1.5">Status <span class="text-red-500">*</span></label>
                <select name="status" required class="w-full px-3.5 py-2.5 bg-kosmos-bg/30 border border-kosmos-border rounded-xl text-sm focus:ring-2 focus:ring-kosmos-primary/20 focus:border-kosmos-primary outline-none transition text-kosmos-text">
                    <option value="tersedia" {{ old('status', 'tersedia') === 'tersedia' ? 'selected' : '' }}>✓ Tersedia</option>
                    <option value="habis" {{ old('status') === 'habis' ? 'selected' : '' }}>✗ Habis</option>
                </select>
            </div>
            <div class="flex gap-3 pt-4">
                <button type="button" onclick="closeAddModal()" class="flex-1 py-2.5 border border-kosmos-border bg-white rounded-full text-sm font-semibold text-kosmos-muted hover:text-kosmos-brown hover:bg-kosmos-bg transition">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-kosmos-primary hover:bg-kosmos-dark text-white rounded-full text-sm font-semibold transition shadow-sm">
                    <i class="fas fa-save"></i> Simpan Menu
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Menu -->
<div id="editModal" class="fixed inset-0 z-[100] hidden bg-black/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden border border-kosmos-border max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-5 bg-kosmos-bg border-b border-kosmos-border flex items-center justify-between sticky top-0 z-10">
            <h3 class="font-serif font-bold text-kosmos-brown text-lg">Edit Menu</h3>
            <button onclick="document.getElementById('editModal').classList.add('hidden')" class="text-kosmos-muted hover:text-kosmos-brown transition"><i class="fas fa-times"></i></button>
        </div>
        <form id="editForm" method="POST" class="p-6 space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-xs font-semibold tracking-wide text-kosmos-muted uppercase mb-2">Kategori <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 gap-2" id="editKategoriGrid">
                    @foreach($kategoriOpts as $val => $opt)
                        <label class="kategori-pick-edit cursor-pointer" data-val="{{ $val }}">
                            <input type="radio" name="kategori" value="{{ $val }}" required class="peer hidden">
                            <div class="px-3 py-3 rounded-xl border-2 border-kosmos-border bg-white hover:border-kosmos-primary peer-checked:border-kosmos-primary peer-checked:bg-kosmos-primary/5 transition-all text-center">
                                <i class="fas {{ $opt['icon'] }}" style="color:{{ $opt['color'] }};font-size:18px;"></i>
                                <p class="text-xs font-semibold text-kosmos-brown mt-1">{{ $opt['label'] }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold tracking-wide text-kosmos-muted uppercase mb-1.5">Nama Menu <span class="text-red-500">*</span></label>
                <input type="text" id="edit_nama_menu" name="nama_menu" required minlength="2" maxlength="100"
                       class="w-full px-3.5 py-2.5 bg-kosmos-bg/30 border border-kosmos-border rounded-xl text-sm focus:ring-2 focus:ring-kosmos-primary/20 focus:border-kosmos-primary outline-none transition text-kosmos-text">
            </div>
            <div>
                <label class="block text-xs font-semibold tracking-wide text-kosmos-muted uppercase mb-1.5">Harga (Rp) <span class="text-red-500">*</span></label>
                <input type="number" id="edit_harga" name="harga" required min="1000" max="9999999" step="500"
                       class="w-full px-3.5 py-2.5 bg-kosmos-bg/30 border border-kosmos-border rounded-xl text-sm focus:ring-2 focus:ring-kosmos-primary/20 focus:border-kosmos-primary outline-none transition text-kosmos-text">
            </div>
            <div>
                <label class="block text-xs font-semibold tracking-wide text-kosmos-muted uppercase mb-1.5">Deskripsi (Opsional)</label>
                <textarea id="edit_deskripsi" name="deskripsi" rows="2" maxlength="500"
                          class="w-full px-3.5 py-2.5 bg-kosmos-bg/30 border border-kosmos-border rounded-xl text-sm focus:ring-2 focus:ring-kosmos-primary/20 focus:border-kosmos-primary outline-none transition resize-none text-kosmos-text"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold tracking-wide text-kosmos-muted uppercase mb-1.5">URL Gambar (Opsional)</label>
                <input type="url" id="edit_gambar" name="gambar" maxlength="500"
                       class="w-full px-3.5 py-2.5 bg-kosmos-bg/30 border border-kosmos-border rounded-xl text-sm font-mono focus:ring-2 focus:ring-kosmos-primary/20 focus:border-kosmos-primary outline-none transition text-kosmos-text"
                       placeholder="https://images.unsplash.com/...">
            </div>
            <div>
                <label class="block text-xs font-semibold tracking-wide text-kosmos-muted uppercase mb-1.5">Status <span class="text-red-500">*</span></label>
                <select id="edit_status" name="status" required class="w-full px-3.5 py-2.5 bg-kosmos-bg/30 border border-kosmos-border rounded-xl text-sm focus:ring-2 focus:ring-kosmos-primary/20 focus:border-kosmos-primary outline-none transition text-kosmos-text">
                    <option value="tersedia">✓ Tersedia</option>
                    <option value="habis">✗ Habis</option>
                </select>
            </div>
            <div class="flex gap-3 pt-4">
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="flex-1 py-2.5 border border-kosmos-border bg-white rounded-full text-sm font-semibold text-kosmos-muted hover:text-kosmos-brown hover:bg-kosmos-bg transition">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-kosmos-primary hover:bg-kosmos-dark text-white rounded-full text-sm font-semibold transition shadow-sm">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(id, nama, harga, deskripsi, status, gambar, kategori) {
    const form = document.getElementById('editForm');
    form.action = `/vendor/menu/${id}`;
    document.getElementById('edit_nama_menu').value = nama;
    document.getElementById('edit_harga').value = harga;
    document.getElementById('edit_deskripsi').value = deskripsi;
    document.getElementById('edit_gambar').value = gambar || '';
    document.getElementById('edit_status').value = status;

    // Set kategori radio
    document.querySelectorAll('#editKategoriGrid input[type=radio]').forEach(r => {
        r.checked = (r.value === kategori);
    });

    document.getElementById('editModal').classList.remove('hidden');
}

function closeAddModal() {
    document.getElementById('addModal').classList.add('hidden');
    // Reset form agar error tidak terbawa
    const form = document.querySelector('#addModal form');
    if (form) form.reset();
}

// Filter kategori (stat cards + tab buttons)
function filterKategori(kat) {
    // Update tabs
    document.querySelectorAll('.kat-tab').forEach(tab => {
        const isActive = tab.dataset.kat === kat;
        tab.style.background = isActive ? 'var(--primary)' : '#fff';
        tab.style.color      = isActive ? '#fff' : 'var(--muted)';
        tab.style.border     = isActive ? 'none' : '1.5px solid var(--border)';
    });
    // Update chips (stat cards)
    document.querySelectorAll('.kat-chip').forEach(chip => {
        chip.style.borderColor = chip.dataset.kat === kat ? 'var(--primary)' : 'transparent';
    });

    // Show/hide menu items
    const items = document.querySelectorAll('.menu-item');
    let visibleCount = 0;
    items.forEach(item => {
        const show = (kat === 'all') || (item.dataset.kat === kat);
        item.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });

    // Toggle empty state
    const emptyEl = document.getElementById('emptyKategori');
    const allEmpty = document.querySelector('#menuGrid > .card-kosmos.p-16');
    if (emptyEl) {
        if (visibleCount === 0 && items.length > 0) {
            emptyEl.classList.remove('hidden');
            if (allEmpty) allEmpty.style.display = 'none';
        } else {
            emptyEl.classList.add('hidden');
            if (allEmpty) allEmpty.style.display = '';
        }
    }
}

// Auto-open modal if there were validation errors
@if($errors->any())
    document.getElementById('addModal').classList.remove('hidden');
@endif
</script>
@endsection