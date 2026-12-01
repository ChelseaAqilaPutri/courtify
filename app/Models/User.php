<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Kolom yang boleh diisi melalui model
    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
        'no_hp',
    ];

    // Password tidak ditampilkan saat model diubah menjadi array
    protected $hidden = [
        'password',
    ];

    /**
     * Mengatur tipe data dan hashing password.
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
