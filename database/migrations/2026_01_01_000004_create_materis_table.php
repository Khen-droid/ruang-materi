<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('materis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('mata_pelajaran_id')->constrained('mata_pelajarans')->restrictOnDelete();
            $t->foreignId('kategori_id')->constrained('kategoris')->restrictOnDelete();
            $t->string('judul');
            $t->text('deskripsi')->nullable();
            $t->string('kelas', 20)->nullable();
            $t->string('file_path')->nullable();
            $t->string('file_nama')->nullable();
            $t->string('file_tipe', 10)->nullable();
            $t->unsignedBigInteger('file_ukuran')->default(0);
            $t->unsignedInteger('jumlah_unduhan')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('materis'); }
};
