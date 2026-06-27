<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'name',
        'username',
        'email',
        'password',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function cashTransactions()
    {
        return $this->hasMany(CashTransaction::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Accessor: kolom DB adalah 'nama', tapi banyak kode Laravel (auth, dll)
     * mengakses $user->name. Accessor ini menjembatani keduanya.
     */
    public function getNameAttribute()
    {
        return $this->attributes['nama'] ?? null;
    }

    /**
     * Mutator: ketika kode menulis $user->name = 'X', simpan ke kolom 'nama'.
     */
    public function setNameAttribute($value)
    {
        $this->attributes['nama'] = $value;
    }
}
