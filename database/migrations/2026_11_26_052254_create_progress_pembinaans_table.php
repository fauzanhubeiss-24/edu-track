<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('progress_pembinaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembinaan_id')->constrained('pembinaan_siswas');
            $table->date('tanggal_progress');
            $table->string('indikator_sikap');
            $table->text('kondisi_sebelum');
            $table->text('kondisi_sesudah');
            $table->text('catatan_progress');
            $table->text('hasil_evaluasi');
            $table->string('status_perubahan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progress_pembinaans');
    }
};
