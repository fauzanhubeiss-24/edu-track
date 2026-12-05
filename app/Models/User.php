<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', // otomatis mengubah password jadi hash saat disimpan
        ];
    }

    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class);
    }

    public function pembinaan()
    {
        return $this->hasMany(PembinaanSiswa::class);
    }
}