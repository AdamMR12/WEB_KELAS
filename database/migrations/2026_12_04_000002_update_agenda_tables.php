<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_agenda', function (Blueprint $table) {
            $table->dropForeign(['id_agenda_akademik']);
            $table->dropForeign(['id_agenda']);
            $table->dropForeign(['id_ruangan']);
        });

        Schema::table('agenda_akademik', function (Blueprint $table) {
            $table->renameColumn('id_agenda_akademik', 'id_akademik');
            $table->foreignId('id_ruangan')->nullable()->constrained('ruangan', 'id_ruangan')->nullOnDelete();
        });

        Schema::table('agenda_non_akademik', function (Blueprint $table) {
            $table->renameColumn('id_agenda', 'id_non_akademik');
            $table->string('tempat', 150)->nullable();
        });

        Schema::table('jadwal_agenda', function (Blueprint $table) {
            $table->renameColumn('id_agenda_akademik', 'id_akademik');
            $table->renameColumn('id_agenda', 'id_non_akademik');
        });

        $rooms = DB::table('ruangan')->pluck('nama_ruangan', 'id_ruangan');

        foreach (DB::table('agenda_akademik')->get() as $agenda) {
            $groups = DB::table('jadwal_agenda')->where('id_akademik', $agenda->id_akademik)
                ->orderBy('id_jadwal')->get()->groupBy(fn ($jadwal) => $jadwal->id_ruangan ?? 'tanpa_ruangan');

            foreach ($groups as $index => $schedules) {
                $roomId = $schedules->first()->id_ruangan;
                $agendaId = $this->placeAgenda('agenda_akademik', 'id_akademik', $agenda, ['id_ruangan' => $roomId], $index === $groups->keys()->first());

                DB::table('jadwal_agenda')->whereIn('id_jadwal', $schedules->pluck('id_jadwal'))
                    ->update(['id_akademik' => $agendaId]);
            }
        }

        foreach (DB::table('agenda_non_akademik')->get() as $agenda) {
            $groups = DB::table('jadwal_agenda')->where('id_non_akademik', $agenda->id_non_akademik)
                ->orderBy('id_jadwal')->get()->groupBy(fn ($jadwal) => $jadwal->id_ruangan ?? 'tanpa_ruangan');

            foreach ($groups as $index => $schedules) {
                $roomId = $schedules->first()->id_ruangan;
                $place = $roomId === null ? 'Daring / Online' : $rooms[$roomId];
                $agendaId = $this->placeAgenda('agenda_non_akademik', 'id_non_akademik', $agenda, ['tempat' => $place], $index === $groups->keys()->first());

                DB::table('jadwal_agenda')->whereIn('id_jadwal', $schedules->pluck('id_jadwal'))
                    ->update(['id_non_akademik' => $agendaId]);
            }
        }

        Schema::table('jadwal_agenda', function (Blueprint $table) {
            $table->dropColumn('id_ruangan');
            $table->foreign('id_akademik')->references('id_akademik')->on('agenda_akademik')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('id_non_akademik')->references('id_non_akademik')->on('agenda_non_akademik')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_agenda', function (Blueprint $table) {
            $table->dropForeign(['id_akademik']);
            $table->dropForeign(['id_non_akademik']);
            $table->foreignId('id_ruangan')->nullable()->constrained('ruangan', 'id_ruangan')->nullOnDelete();
        });

        DB::table('jadwal_agenda')->whereNotNull('id_akademik')->get()->each(function ($jadwal) {
            $roomId = DB::table('agenda_akademik')->where('id_akademik', $jadwal->id_akademik)->value('id_ruangan');
            DB::table('jadwal_agenda')->where('id_jadwal', $jadwal->id_jadwal)->update(['id_ruangan' => $roomId]);
        });

        DB::table('jadwal_agenda')->whereNotNull('id_non_akademik')->get()->each(function ($jadwal) {
            $place = DB::table('agenda_non_akademik')->where('id_non_akademik', $jadwal->id_non_akademik)->value('tempat');
            $roomId = null;

            if ($place && ! in_array(strtolower($place), ['daring', 'online', 'daring / online', '-'], true)) {
                $roomId = DB::table('ruangan')->where('nama_ruangan', $place)->value('id_ruangan')
                    ?? DB::table('ruangan')->insertGetId(['nama_ruangan' => $place]);
            }

            DB::table('jadwal_agenda')->where('id_jadwal', $jadwal->id_jadwal)->update(['id_ruangan' => $roomId]);
        });

        Schema::table('agenda_akademik', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_ruangan');
            $table->renameColumn('id_akademik', 'id_agenda_akademik');
        });

        Schema::table('agenda_non_akademik', function (Blueprint $table) {
            $table->dropColumn('tempat');
            $table->renameColumn('id_non_akademik', 'id_agenda');
        });

        Schema::table('jadwal_agenda', function (Blueprint $table) {
            $table->renameColumn('id_akademik', 'id_agenda_akademik');
            $table->renameColumn('id_non_akademik', 'id_agenda');
            $table->foreign('id_agenda_akademik')->references('id_agenda_akademik')->on('agenda_akademik')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('id_agenda')->references('id_agenda')->on('agenda_non_akademik')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    private function placeAgenda(string $table, string $key, object $agenda, array $location, bool $first): int
    {
        if ($first) {
            DB::table($table)->where($key, $agenda->{$key})->update($location);

            return $agenda->{$key};
        }

        $data = (array) $agenda;
        unset($data[$key]);

        return DB::table($table)->insertGetId(array_merge($data, $location));
    }
};
