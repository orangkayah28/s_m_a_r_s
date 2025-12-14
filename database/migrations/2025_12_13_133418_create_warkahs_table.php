<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('warkahs', function (Blueprint $table) {
            $table->id();

            $table->string('nomor_warkah');
            $table->year('tahun');
            $table->string('status');
            $table->string('kegiatan');

            // Lokasi
            $table->string('gedung');
            $table->string('lantai');
            $table->string('lemari');
            $table->string('rak');
            $table->string('baris');
            $table->string('kolom');

            // Kepemilikan
            $table->string('pemilik')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('desa')->nullable();

            $table->text('keterangan')->nullable();
            $table->string('dokumen')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warkahs');
    }
};
