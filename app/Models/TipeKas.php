<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TipeKas extends Model
{
    protected $table = 'tipe_kas';
    public $timestamps = false;
    protected $fillable = ['nama_tipe'];
}
