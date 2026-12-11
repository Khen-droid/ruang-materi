<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('materis', function (Blueprint $t) {
            $t->string('sampul_path')->nullable()->after('file_ukuran'); // gambar sampul opsional
        });
    }
    public function down(): void {
        Schema::table('materis', fn (Blueprint $t) => $t->dropColumn('sampul_path'));
    }
};
