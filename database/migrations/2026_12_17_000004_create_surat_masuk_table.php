<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_masuk', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat_asal', 100);
            $table->string('pengirim', 255);
            $table->enum('kategori', ['internal', 'eksternal']);
            $table->foreignId('jenis_surat_id')->nullable()->constrained('jenis_surat')->restrictOnDelete();
            $table->string('perihal', 255)->index();
            $table->date('tanggal_surat');
            $table->date('tanggal_diterima')->index();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['terarsip', 'dibatalkan'])->default('terarsip')->index();
            $table->foreignId('dicatat_oleh')->constrained('users')->restrictOnDelete();
            $table->foreignId('dibatalkan_oleh')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('dibatalkan_pada')->nullable();
            $table->text('alasan_batal')->nullable();
            $table->timestamps();

            $table->index(['nomor_surat_asal', 'pengirim']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_masuk');
    }
};
