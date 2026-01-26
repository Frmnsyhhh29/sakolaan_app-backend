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
        Schema::table('tbl_siswa', function (Blueprint $table) {
            // ubah tipe data
            $table->string('nama')->change();
            $table->string('kelas')->change();

            // no_hp lebih aman string (karena bisa ada 0 di depan)
            $table->string('no_hp')->change();

            // soft delete
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_siswa', function (Blueprint $table) {
            // kembalikan seperti semula
            $table->integer('nama')->change();
            $table->integer('kelas')->change();
            $table->integer('no_hp')->change();

            $table->dropSoftDeletes();
        });
    }
};
