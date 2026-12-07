<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->date('Tanggal_Lahir')->nullable()->change();
            $table->text('Alamat_Domisili')->nullable()->after('Tanggal_Lahir');
            $table->string('CV', 255)->nullable()->after('Foto');
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropColumn(['Alamat_Domisili', 'CV']);
        });

        DB::table('mahasiswa')
            ->whereNull('Tanggal_Lahir')
            ->update(['Tanggal_Lahir' => '2000-01-01']);

        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->date('Tanggal_Lahir')->nullable(false)->change();
        });
    }
};
