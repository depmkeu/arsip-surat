<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

// Trait untuk notifikasi (email reset password, dll)
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    // Notifiable = bisa kirim notifikasi (email reset password)
    use Notifiable;

    /**
     * Field yang BOLEH diisi mass-assignment
     * Contoh: User::create([...])
     */
    protected $fillable = [
        'name',        // nama user
        'nim',         // NIM (khusus mahasiswa)
        'email',       // email login
        'password',    // password (akan di-hash otomatis)
        'role',        // role: admin / staff / mahasiswa
    ];

    /**
     * Field yang DISENSOR saat data diubah ke array / JSON
     * Supaya tidak bocor ke frontend / API
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting tipe data otomatis
     */
    protected $casts = [
        'email_verified_at' => 'datetime', 
        'password' => 'hashed',            // auto Hash::make saat disimpan
    ];

    /**
     * Helper: cek apakah user ADMIN
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Helper: cek apakah user STAFF
     */
    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    /**
     * Helper: cek apakah user MAHASISWA
     */
    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }
}
