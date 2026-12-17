<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berkas_surat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_keluar_id')->nullable()->constrained('surat_keluar')->restrictOnDelete();
            $table->foreignId('surat_masuk_id')->nullable()->constrained('surat_masuk')->restrictOnDelete();
            $table->string('nama_asli', 255);
            $table->string('path', 255)->unique();
            $table->string('mime_type', 100);
            $table->unsignedInteger('ukuran_byte');
            $table->char('hash_sha256', 64);
            $table->foreignId('diunggah_oleh')->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berkas_surat');
    }
};
