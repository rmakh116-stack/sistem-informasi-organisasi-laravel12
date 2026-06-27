<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class KategoriKas extends Model
{
    protected $table = 'kategori_kas';
    public $timestamps = false;
    protected $fillable = ['nama_kategori'];
}
