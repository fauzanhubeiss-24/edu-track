<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembinaanSiswa extends Model
{
    protected $fillable = [
        'siswa_id',
        'user_id',
        'tanggal_mulai',
        'jenis_pembinaan',
        'masalah_awal',
        'tujuan_pembinaan',
        'status_pembinaan',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function progress()
    {
        return $this->hasMany(ProgressPembinaan::class, 'pembinaan_id');
    }
}