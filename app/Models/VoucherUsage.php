<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherUsage extends Model
{
    use HasFactory;

    protected $table = 'voucher_usage';
    protected $fillable = [
        'voucher_id',
        'user_id',
        'transaksi_id',
        'nilai_diskon',
    ];

    protected $casts = [
        'nilai_diskon' => 'decimal:2',
    ];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucher_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}