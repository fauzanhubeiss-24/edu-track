<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressPembinaan extends Model
{
    protected $fillable = [
        'pembinaan_id',
        'tanggal_progress',
        'indikator_sikap',
        'kondisi_sebelum',
        'kondisi_sesudah',
        'catatan_progress',
        'hasil_evaluasi',
        'status_perubahan',
    ];

    public function pembinaan()
    {
        return $this->belongsTo(PembinaanSiswa::class, 'pembinaan_id');
    }
}