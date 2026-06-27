<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $table = 'anggota';
    public $timestamps = false; // ERD does not show timestamps for anggota

    protected $fillable = [
        'nama',
        'no_induk',
        'angkatan',
        'tahun_pengesahan',
        'sub_ranting_id',
        'jabatan_id',
        'tingkat_id',
        'umur',
        'jenis_kelamin_id',
    ];

    public function subRanting()
    {
        return $this->belongsTo(SubRanting::class, 'sub_ranting_id');
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    public function tingkat()
    {
        return $this->belongsTo(Tingkat::class, 'tingkat_id');
    }

    public function jenisKelamin()
    {
        return $this->belongsTo(JenisKelamin::class, 'jenis_kelamin_id');
    }


}
