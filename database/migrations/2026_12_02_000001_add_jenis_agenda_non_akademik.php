<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('migrations')->where('migration', '2026_12_02_000001_add_jenis_to_agenda_non_akademik_table')->exists()) {
            return;
        }

        Schema::table('agenda_non_akademik', function (Blueprint $table) {
            $table->string('jenis', 20)->default('NON_AKADEMIK')->after('kategori');
        });
    }

    public function down(): void
    {
        if (DB::table('migrations')->where('migration', '2026_12_02_000001_add_jenis_to_agenda_non_akademik_table')->exists()) {
            return;
        }

        Schema::table('agenda_non_akademik', function (Blueprint $table) {
            $table->dropColumn('jenis');
        });
    }
};
