<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            if (! Schema::hasColumn('mahasiswa', 'Alamat_Domisili')) {
                $table->text('Alamat_Domisili')->nullable()->after('No_HP');
            }
            if (! Schema::hasColumn('mahasiswa', 'CV')) {
                $table->string('CV', 255)->nullable()->after('Foto');
            }
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            foreach (['Alamat_Domisili', 'CV'] as $col) {
                if (Schema::hasColumn('mahasiswa', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
