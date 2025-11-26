<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'username',
        'name',
        'kontak',
        'password',
        'role',
        'is_approved', // wajib untuk register
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // Login pakai username
    public function username()
    {
        return 'username';
    }

    // RELASI KE TOKO (1 user = 1 toko)
    public function toko()
    {
        return $this->hasOne(Toko::class, 'id_user');
    }

    // Mutator password (opsional jika ingin eksplisit)
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }

    // Scope untuk user yang sudah approved
    public function scopeApproved($query)
    {
        return $query->where('is_approved', 1);
    }
}
