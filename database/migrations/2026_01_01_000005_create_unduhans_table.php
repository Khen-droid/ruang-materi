<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('unduhans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('materi_id')->constrained('materis')->cascadeOnDelete();
            $t->string('ip', 45)->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('unduhans'); }
};
