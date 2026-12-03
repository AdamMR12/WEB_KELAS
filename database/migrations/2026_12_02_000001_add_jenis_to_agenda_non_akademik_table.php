<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agenda_non_akademik', function (Blueprint $table) {
            $table->string('jenis', 20)->default('NON_AKADEMIK')->after('kategori');
        });
    }

    public function down(): void
    {
        Schema::table('agenda_non_akademik', function (Blueprint $table) {
            $table->dropColumn('jenis');
        });
    }
};
