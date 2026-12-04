<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agenda_akademik', function (Blueprint $table) {
            $table->id('id_agenda_akademik');
            $table->string('nama_agenda', 150);
            $table->text('deskripsi')->nullable();
            $table->string('status', 100)->default('Mendatang');
            $table->string('sumber', 150)->nullable();
            $table->string('meta_label', 100)->nullable();
            $table->string('meta_value', 150)->nullable();
            $table->timestamps();
        });

        Schema::table('jadwal_agenda', function (Blueprint $table) {
            $table->unsignedBigInteger('id_agenda')->nullable()->change();
            $table->foreignId('id_agenda_akademik')->nullable()->after('id_agenda')
                ->constrained('agenda_akademik', 'id_agenda_akademik')
                ->cascadeOnUpdate()->cascadeOnDelete();
        });

        foreach (DB::table('agenda_non_akademik')->where('jenis', 'AKADEMIK')->get() as $agenda) {
            $id = DB::table('agenda_akademik')->insertGetId([
                'nama_agenda' => $agenda->nama_agenda,
                'deskripsi' => $agenda->deskripsi,
                'status' => $agenda->status,
                'sumber' => $agenda->koordinator,
                'meta_label' => $agenda->meta_label,
                'meta_value' => $agenda->meta_value,
                'created_at' => $agenda->created_at,
                'updated_at' => $agenda->updated_at,
            ]);

            DB::table('jadwal_agenda')->where('id_agenda', $agenda->id_agenda)
                ->update(['id_agenda' => null, 'id_agenda_akademik' => $id]);
            DB::table('agenda_non_akademik')->where('id_agenda', $agenda->id_agenda)->delete();
        }

        Schema::table('agenda_non_akademik', function (Blueprint $table) {
            $table->dropColumn('jenis');
        });
    }

    public function down(): void
    {
        Schema::table('agenda_non_akademik', function (Blueprint $table) {
            $table->string('jenis', 20)->default('NON_AKADEMIK')->after('kategori');
        });

        foreach (DB::table('agenda_akademik')->get() as $agenda) {
            $id = DB::table('agenda_non_akademik')->insertGetId([
                'nama_agenda' => $agenda->nama_agenda,
                'deskripsi' => $agenda->deskripsi,
                'kategori' => 'AKADEMIK',
                'jenis' => 'AKADEMIK',
                'status' => $agenda->status,
                'koordinator' => $agenda->sumber,
                'meta_label' => $agenda->meta_label,
                'meta_value' => $agenda->meta_value,
                'created_at' => $agenda->created_at,
                'updated_at' => $agenda->updated_at,
            ]);

            DB::table('jadwal_agenda')->where('id_agenda_akademik', $agenda->id_agenda_akademik)
                ->update(['id_agenda' => $id, 'id_agenda_akademik' => null]);
        }

        Schema::table('jadwal_agenda', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_agenda_akademik');
            $table->unsignedBigInteger('id_agenda')->nullable(false)->change();
        });

        Schema::dropIfExists('agenda_akademik');
    }
};
