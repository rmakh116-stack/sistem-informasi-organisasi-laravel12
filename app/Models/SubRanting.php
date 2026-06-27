<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SubRanting extends Model
{
    protected $table = 'sub_ranting';
    public $timestamps = false;
    protected $fillable = ['nama_sub_ranting'];

    public function members()
    {
        return $this->hasMany(Member::class, 'sub_ranting_id');
    }
}
