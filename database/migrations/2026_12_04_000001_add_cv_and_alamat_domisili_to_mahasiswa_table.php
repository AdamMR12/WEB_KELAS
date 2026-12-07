<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('mahasiswa')) {
            return;
        }

        Schema::table('mahasiswa', function (Blueprint $table) {
            if (Schema::hasColumn('mahasiswa', 'Tanggal_Lahir')) {
                $table->date('Tanggal_Lahir')->nullable()->change();
            }
            if (! Schema::hasColumn('mahasiswa', 'Alamat_Domisili')) {
                $table->text('Alamat_Domisili')->nullable()->after('Tanggal_Lahir');
            }
            if (! Schema::hasColumn('mahasiswa', 'CV')) {
                $table->string('CV', 255)->nullable()->after('Foto');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('mahasiswa')) {
            return;
        }

        Schema::table('mahasiswa', function (Blueprint $table) {
            $drop = array_values(array_filter(['Alamat_Domisili', 'CV'], fn ($col) => Schema::hasColumn('mahasiswa', $col)));
            if ($drop !== []) {
                $table->dropColumn($drop);
            }
        });

        if (Schema::hasColumn('mahasiswa', 'Tanggal_Lahir')) {
            DB::table('mahasiswa')
                ->whereNull('Tanggal_Lahir')
                ->update(['Tanggal_Lahir' => '2000-01-01']);

            Schema::table('mahasiswa', function (Blueprint $table) {
                $table->date('Tanggal_Lahir')->nullable(false)->change();
            });
        }
    }
};
