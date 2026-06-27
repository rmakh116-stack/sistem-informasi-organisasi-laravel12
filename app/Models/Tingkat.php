<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Tingkat extends Model
{
    protected $table = 'tingkat';
    public $timestamps = false;
    protected $fillable = ['nama_tingkat'];
}
