<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $intTypes = ['int', 'integer', 'bigint'];

        if (Schema::hasTable('mahasiswa') && Schema::hasColumn('mahasiswa', 'NIM')) {
            $mahasiswaType = strtolower((string) Schema::getColumnType('mahasiswa', 'NIM'));

            if (! in_array($mahasiswaType, $intTypes, true)) {
                if (Schema::hasTable('pengurus') && Schema::hasColumn('pengurus', 'NIM')) {
                    Schema::table('pengurus', function (Blueprint $table) {
                        $table->dropForeign(['NIM']);
                    });
                }

                Schema::table('mahasiswa', function (Blueprint $table) {
                    $table->unsignedInteger('NIM')->change();
                });

                if (Schema::hasTable('pengurus') && Schema::hasColumn('pengurus', 'NIM')) {
                    Schema::table('pengurus', function (Blueprint $table) {
                        $table->unsignedInteger('NIM')->change();
                        $table->foreign('NIM')
                            ->references('NIM')
                            ->on('mahasiswa')
                            ->onUpdate('cascade')
                            ->onDelete('cascade');
                    });
                }
            }
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'nim')) {
            $userNimType = strtolower((string) Schema::getColumnType('users', 'nim'));

            if (! in_array($userNimType, $intTypes, true)) {
                Schema::table('users', function (Blueprint $table) {
                    $table->unsignedInteger('nim')->nullable()->change();
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('mahasiswa') && Schema::hasColumn('mahasiswa', 'NIM')) {
            if (Schema::hasTable('pengurus') && Schema::hasColumn('pengurus', 'NIM')) {
                Schema::table('pengurus', function (Blueprint $table) {
                    $table->dropForeign(['NIM']);
                });
            }

            Schema::table('mahasiswa', function (Blueprint $table) {
                $table->string('NIM', 15)->change();
            });

            if (Schema::hasTable('pengurus') && Schema::hasColumn('pengurus', 'NIM')) {
                Schema::table('pengurus', function (Blueprint $table) {
                    $table->string('NIM', 15)->change();
                    $table->foreign('NIM')
                        ->references('NIM')
                        ->on('mahasiswa')
                        ->onUpdate('cascade')
                        ->onDelete('cascade');
                });
            }
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'nim')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('nim', 15)->nullable()->change();
            });
        }
    }
};
