<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pikets', function (Blueprint $table) {
            $table->unsignedSmallInteger('nomor_absen')->nullable()->after('nama');
        });
    }

    public function down(): void
    {
        Schema::table('pikets', function (Blueprint $table) {
            $table->dropColumn('nomor_absen');
        });
    }
};
