<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Penting untuk autentikasi API React

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi (Mass Assignment).
     * Disesuaikan dengan struktur database: nama, username, password.
     */
    protected $fillable = [
        'nama',
        'username',
        'password',
    ];

    /**
     * Kolom yang disembunyikan agar tidak muncul saat dipanggil via API (JSON).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting atribut database ke tipe data tertentu.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Memastikan password selalu aman di database
        ];
    }
}