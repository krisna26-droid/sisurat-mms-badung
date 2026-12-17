<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_keluar', function (Blueprint $table) {
            $table->id();
            $table->char('token_pengajuan', 36)->unique();
            $table->string('lingkup', 30);
            $table->unsignedSmallInteger('tahun');
            $table->unsignedInteger('no_urut');
            $table->string('nomor_surat', 100)->unique();
            $table->enum('kategori', ['internal', 'eksternal']);
            $table->foreignId('jenis_surat_id')->constrained('jenis_surat')->restrictOnDelete();
            $table->string('perihal', 255)->index();
            $table->string('tujuan', 255)->index();
            $table->date('tanggal_surat')->index();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['menunggu_unggahan', 'terarsip', 'dibatalkan'])
                ->default('menunggu_unggahan')
                ->index();
            $table->foreignId('diajukan_oleh')->constrained('users')->restrictOnDelete();
            $table->timestamp('diarsipkan_pada')->nullable();
            $table->foreignId('dibatalkan_oleh')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('dibatalkan_pada')->nullable();
            $table->text('alasan_batal')->nullable();
            $table->timestamps();

            $table->unique(['lingkup', 'tahun', 'no_urut']);
            $table->index(['diajukan_oleh', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_keluar');
    }
};
