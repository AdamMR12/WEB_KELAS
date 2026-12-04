<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('migrations')->where('migration', '2026_11_27_000001_make_dosen_nip_nullable')->exists()) {
            return;
        }

        Schema::table('dosen', function (Blueprint $table) {
            $table->string('nip', 30)->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('migrations')->where('migration', '2026_11_27_000001_make_dosen_nip_nullable')->exists()) {
            return;
        }

        DB::table('dosen')->whereNull('nip')->update(['nip' => '']);

        Schema::table('dosen', function (Blueprint $table) {
            $table->string('nip', 30)->nullable(false)->change();
        });
    }
};
