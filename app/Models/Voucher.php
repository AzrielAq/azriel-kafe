<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $table = 'vouchers';
    protected $fillable = [
        'cafe_id',
        'kode',
        'nama',
        'tipe',
        'nilai',
        'min_transaksi',
        'max_diskon',
        'kuota',
        'terpakai',
        'berlaku_dari',
        'berlaku_hingga',
        'is_active',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
        'min_transaksi' => 'decimal:2',
        'max_diskon' => 'decimal:2',
        'kuota' => 'integer',
        'terpakai' => 'integer',
        'berlaku_dari' => 'datetime',
        'berlaku_hingga' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function cafe()
    {
        return $this->belongsTo(Cafe::class, 'cafe_id');
    }

    public function usages()
    {
        return $this->hasMany(VoucherUsage::class, 'voucher_id');
    }

    /**
     * Cek apakah voucher masih bisa dipakai.
     */
    public function isUsable(): bool
    {
        if (!$this->is_active) {
            return false;
        }
        if ($this->kuota > 0 && $this->terpakai >= $this->kuota) {
            return false;
        }
        $now = now();
        if ($this->berlaku_dari && $now->lt($this->berlaku_dari)) {
            return false;
        }
        if ($this->berlaku_hingga && $now->gt($this->berlaku_hingga)) {
            return false;
        }
        return true;
    }

    /**
     * Hitung nilai diskon untuk nominal transaksi tertentu.
     */
    public function calculateDiscount(float $subtotal): float
    {
        if (!$this->isUsable()) {
            return 0;
        }
        if ($subtotal < $this->min_transaksi) {
            return 0;
        }

        if ($this->tipe === 'persen') {
            $diskon = $subtotal * ((float) $this->nilai / 100);
            if ($this->max_diskon) {
                $diskon = min($diskon, (float) $this->max_diskon);
            }
            return round($diskon, 2);
        }

        // Tipe nominal
        return min((float) $this->nilai, $subtotal);
    }
}