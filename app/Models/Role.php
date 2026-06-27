<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Role extends Model
{
    protected $table = 'roles';
    // Spatie uses timestamps
    public $timestamps = true;
    protected $fillable = ['name', 'guard_name'];

    // Alias for legacy support if needed
    public function getNamaRoleAttribute()
    {
        return $this->attributes['name'];
    }
}
