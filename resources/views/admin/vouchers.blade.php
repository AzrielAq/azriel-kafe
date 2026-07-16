<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Voucher — Admin JakBar Cafe Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background: #F5F1EA; color: #2A2119; }
        .container { max-width: 1180px; margin: 0 auto; padding: 24px; }
        .navbar { background: white; border-radius: 14px; padding: 14px 24px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
        .navbar h1 { font-family: 'Playfair Display', serif; font-size: 20px; color: #3A2A1D; }
        .btn-back { background: #F5F1EA; color: #3A2A1D; padding: 9px 18px; border-radius: 9999px; font-size: 13px; font-weight: 600; }
        .btn-back:hover { background: #E8935A; color: white; }

        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
        .page-header h2 { font-family: 'Playfair Display', serif; font-size: 28px; color: #3A2A1D; }
        .btn-create { background: #E8935A; color: white; padding: 11px 22px; border-radius: 9999px; font-weight: 700; font-size: 13px; border: none; cursor: pointer; }
        .btn-create:hover { background: #D07A42; }

        .card { background: white; border-radius: 14px; padding: 20px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); margin-bottom: 20px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label { font-size: 12px; font-weight: 600; color: #7A6355; text-transform: uppercase; letter-spacing: 0.05em; }
        .form-group input, .form-group select, .form-group textarea { padding: 10px 14px; border: 1.5px solid rgba(42,33,25,0.10); border-radius: 10px; font-family: inherit; font-size: 13px; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #E8935A; }

        .table-wrapper { background: white; border-radius: 14px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #F5F1EA; padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 700; color: #7A6355; text-transform: uppercase; letter-spacing: 0.05em; }
        td { padding: 14px 16px; border-top: 1px solid rgba(42,33,25,0.06); font-size: 13px; }
        tr:hover { background: #FAF7F2; }

        .badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 9999px; font-size: 11px; font-weight: 700; }
        .badge-success { background: rgba(124,138,92,0.15); color: #7C8A5C; }
        .badge-inactive { background: rgba(184,64,48,0.12); color: #b84030; }
        .badge-warning { background: rgba(232,177,77,0.18); color: #C8902E; }

        .btn-sm { padding: 6px 12px; border-radius: 9999px; font-size: 11px; font-weight: 700; cursor: pointer; border: none; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
        .btn-toggle { background: rgba(124,138,92,0.15); color: #7C8A5C; }
        .btn-toggle.off { background: rgba(184,64,48,0.12); color: #b84030; }
        .btn-delete { background: rgba(232,64,64,0.10); color: #b84030; }

        .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 13px; }
        .alert-success { background: rgba(124,138,92,0.15); color: #7C8A5C; border-left: 4px solid #7C8A5C; }
        .alert-error { background: rgba(232,64,64,0.10); color: #b84030; border-left: 4px solid #b84030; }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h1><i class="fas fa-tag" style="color:#E8935A;"></i> Admin Dashboard</h1>
            <a href="{{ route('admin.admin-dashboard') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
        </div>

        <div class="page-header">
            <h2>Kelola Voucher</h2>
            <button type="button" class="btn-create" onclick="document.getElementById('formCreate').scrollIntoView({behavior:'smooth'})">
                <i class="fas fa-plus"></i> Buat Voucher Baru
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif

        {{-- Form Create / Edit Voucher --}}
        @php($formVoucher = $editVoucher ?? null)
        <div class="card" id="formCreate">
            <h3 style="font-family:'Playfair Display',serif;font-size:18px;color:#3A2A1D;margin-bottom:14px;">
                <i class="fas fa-{{ $formVoucher ? 'pen' : 'plus-circle' }}" style="color:#E8935A;"></i>
                {{ $formVoucher ? 'Edit Voucher' : 'Buat Voucher Baru' }}
            </h3>
            <form action="{{ $formVoucher ? route('admin.vouchers.update', $formVoucher->id) : route('admin.vouchers.store') }}" method="POST">
                @csrf
                @if($formVoucher) @method('PUT') @endif
                <div class="form-grid">
                    <div class="form-group">
                        <label>Kode Voucher *</label>
                        <input type="text" name="kode" required maxlength="30" placeholder="Contoh: WELCOME10" style="text-transform:uppercase;"
                               value="{{ old('kode', $formVoucher->kode ?? '') }}">
                    </div>
                    <div class="form-group">
                        <label>Nama Voucher *</label>
                        <input type="text" name="nama" required maxlength="100" placeholder="Contoh: Diskon 10%"
                               value="{{ old('nama', $formVoucher->nama ?? '') }}">
                    </div>
                    <div class="form-group">
                        <label>Tipe Diskon *</label>
                        <select name="tipe" required>
                            <option value="persen" {{ old('tipe', $formVoucher->tipe ?? 'persen') === 'persen' ? 'selected' : '' }}>Persen (%)</option>
                            <option value="nominal" {{ old('tipe', $formVoucher->tipe ?? '') === 'nominal' ? 'selected' : '' }}>Nominal (Rp)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nilai *</label>
                        <input type="number" name="nilai" required min="1" step="0.01" placeholder="10 untuk 10% / 20000 untuk Rp 20.000"
                               value="{{ old('nilai', $formVoucher->nilai ?? '') }}">
                    </div>
                    <div class="form-group">
                        <label>Min. Transaksi (Rp)</label>
                        <input type="number" name="min_transaksi" min="0" step="100" placeholder="0"
                               value="{{ old('min_transaksi', $formVoucher->min_transaksi ?? '') }}">
                    </div>
                    <div class="form-group">
                        <label>Max. Diskon (Rp)</label>
                        <input type="number" name="max_diskon" min="0" step="100" placeholder="Tanpa batas"
                               value="{{ old('max_diskon', $formVoucher->max_diskon ?? '') }}">
                    </div>
                    <div class="form-group">
                        <label>Kuota (0 = unlimited)</label>
                        <input type="number" name="kuota" min="0" value="{{ old('kuota', $formVoucher->kuota ?? 0) }}">
                    </div>
                    <div class="form-group">
                        <label>Cafe Spesifik (opsional)</label>
                        <select name="cafe_id">
                            <option value="">— Semua Cafe —</option>
                            @foreach(\Illuminate\Support\Facades\DB::table('cafe')->where('status','approved')->orderBy('nama')->get() as $c)
                                <option value="{{ $c->id }}" {{ old('cafe_id', $formVoucher->cafe_id ?? '') === $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Berlaku Dari</label>
                        <input type="datetime-local" name="berlaku_dari"
                               value="{{ old('berlaku_dari', $formVoucher && $formVoucher->berlaku_dari ? $formVoucher->berlaku_dari->format('Y-m-d\\TH:i') : '') }}">
                    </div>
                    <div class="form-group">
                        <label>Berlaku Hingga</label>
                        <input type="datetime-local" name="berlaku_hingga"
                               value="{{ old('berlaku_hingga', $formVoucher && $formVoucher->berlaku_hingga ? $formVoucher->berlaku_hingga->format('Y-m-d\\TH:i') : '') }}">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="is_active">
                            <option value="1" {{ (string) old('is_active', $formVoucher ? (int) $formVoucher->is_active : 1) === '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ (string) old('is_active', $formVoucher ? (int) $formVoucher->is_active : 1) === '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div style="margin-top:16px;text-align:right;display:flex;justify-content:flex-end;gap:8px;">
                    @if($formVoucher)
                        <a href="{{ route('admin.vouchers.index') }}" class="btn-back">Batal</a>
                    @endif
                    <button type="submit" class="btn-create"><i class="fas fa-{{ $formVoucher ? 'save' : 'save' }}"></i> {{ $formVoucher ? 'Simpan Perubahan' : 'Simpan Voucher' }}</button>
                </div>
            </form>
        </div>

        {{-- Daftar Voucher --}}
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Tipe</th>
                        <th>Nilai</th>
                        <th>Min. Transaksi</th>
                        <th>Kuota</th>
                        <th>Berlaku</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vouchers as $v)
                        <tr>
                            <td><strong style="color:#E8935A;font-family:monospace;">{{ $v->kode }}</strong></td>
                            <td>
                                {{ $v->nama }}
                                @if($v->cafe_id)
                                    <br><small style="color:#7A6355;">Spesifik cafe</small>
                                @else
                                    <br><small style="color:#7C8A5C;">Semua cafe</small>
                                @endif
                            </td>
                            <td>{{ $v->tipe === 'persen' ? 'Persen' : 'Nominal' }}</td>
                            <td>{{ $v->tipe === 'persen' ? $v->nilai . '%' : 'Rp ' . number_format($v->nilai, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($v->min_transaksi, 0, ',', '.') }}</td>
                            <td>
                                @if($v->kuota > 0)
                                    {{ $v->terpakai }} / {{ $v->kuota }}
                                @else
                                    <span class="badge badge-success">∞ Unlimited</span>
                                @endif
                            </td>
                            <td>
                                @if($v->berlaku_hingga)
                                    <small>s/d {{ \Carbon\Carbon::parse($v->berlaku_hingga)->format('d M Y') }}</small>
                                @else
                                    <span class="badge badge-success">∞</span>
                                @endif
                            </td>
                            <td>
                                @if($v->is_active)
                                    <span class="badge badge-success"><i class="fas fa-check"></i> Aktif</span>
                                @else
                                    <span class="badge badge-inactive"><i class="fas fa-times"></i> Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route('admin.vouchers.index', ['edit' => $v->id]) }}#formCreate" class="btn-sm" style="background:rgba(42,33,25,0.08);color:#3A2A1D;" title="Edit voucher">
                                        <i class="fas fa-pen"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.vouchers.toggle', $v->id) }}" method="POST" style="display:inline;">
                                        @csrf @method('PUT')
                                        <button type="submit" class="btn-sm btn-toggle {{ $v->is_active ? 'off' : '' }}">
                                            <i class="fas fa-{{ $v->is_active ? 'pause' : 'play' }}"></i>
                                            {{ $v->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.vouchers.destroy', $v->id) }}" method="POST" style="display:inline;"
                                          onsubmit="return confirm('Hapus voucher {{ $v->kode }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" style="text-align:center;color:#7A6355;padding:48px;">Belum ada voucher.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>