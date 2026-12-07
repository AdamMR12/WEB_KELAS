<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->unsignedBigInteger('id_dosen')->nullable()->after('Angkatan');

            $table->foreign('id_dosen')
                ->references('id_dosen')
                ->on('dosen')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });

        Schema::create('kelas_dosen', function (Blueprint $table) {
            $table->id();
            $table->string('ID_Kelas', 10);
            $table->unsignedBigInteger('id_dosen');
            $table->string('peran', 100)->nullable();
            $table->string('mata_kuliah', 100)->nullable();
            $table->timestamps();

            $table->foreign('ID_Kelas')
                ->references('ID_Kelas')
                ->on('kelas')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('id_dosen')
                ->references('id_dosen')
                ->on('dosen')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->unique(['ID_Kelas', 'id_dosen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas_dosen');

        Schema::table('kelas', function (Blueprint $table) {
            $table->dropForeign(['id_dosen']);
            $table->dropColumn('id_dosen');
        });
    }
};
