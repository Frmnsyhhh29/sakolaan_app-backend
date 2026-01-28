<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->foreignId('mapel_id')->constrained('mapel')->onDelete('cascade');
            $table->string('semester'); // Ganjil/Genap
            $table->integer('tahun_ajaran'); // 2024
            $table->decimal('nilai_tugas', 5, 2)->default(0); // 0-100
            $table->decimal('nilai_uts', 5, 2)->default(0); // 0-100
            $table->decimal('nilai_uas', 5, 2)->default(0); // 0-100
            $table->decimal('nilai_akhir', 5, 2)->default(0); // rata-rata
            $table->string('grade')->nullable(); // A, B, C, D, E
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('nilai');
    }
};