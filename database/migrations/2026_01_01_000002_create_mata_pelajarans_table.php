<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('mata_pelajarans', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 15)->unique();
            $t->string('nama');
            $t->text('deskripsi')->nullable();
            $t->string('warna', 7)->default('#5B72F2');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('mata_pelajarans'); }
};
