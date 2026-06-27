<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashTransaction extends Model
{
    use HasFactory;

    protected $table = 'uang_kas';
    public $timestamps = false; // ERD: no timestamps on uang_kas

    protected $fillable = [
        'anggota_id',
        'kategori_id',
        'tipe_id',
        'jumlah',
        'tanggal',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'integer',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'anggota_id');
    }

    public function kategoriKas()
    {
        return $this->belongsTo(KategoriKas::class, 'kategori_id');
    }

    public function tipeKas()
    {
        return $this->belongsTo(TipeKas::class, 'tipe_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Accessors for compatibility
    public function getKategoriAttribute()
    {
        return $this->kategoriKas->nama_kategori ?? null;
    }

    public function getTipeAttribute()
    {
        return $this->tipeKas->nama_tipe ?? null;
    }
}
