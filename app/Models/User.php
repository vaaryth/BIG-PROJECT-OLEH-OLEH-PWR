<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model autentikasi pengguna untuk PurwoRasa (mendukung peran seperti admin dan customer).
 */
#[Fillable(['name', 'email', 'password', 'role'])] // Atribut yang diizinkan untuk mass assignment
#[Hidden(['password', 'remember_token'])] // Atribut sensitif yang disembunyikan saat serialisasi
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Menentukan tipe casting atribut model (waktu verifikasi email dan hashing otomatis password).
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
}