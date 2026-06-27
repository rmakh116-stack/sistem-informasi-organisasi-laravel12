<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Management extends Model
{
    use HasFactory;

    // Table sebenarnya bernama 'managements' (plural)
    protected $table = 'managements';

    protected $fillable = [
        'member_id',
        'jabatan',
        'rayon',
        'sub_ranting',
        'photo_path',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
