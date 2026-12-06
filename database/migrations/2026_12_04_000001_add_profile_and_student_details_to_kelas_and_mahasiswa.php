<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            if (! Schema::hasColumn('kelas', 'Jurusan')) {
                $table->string('Jurusan', 100)->nullable()->after('Program_Studi');
            }
            if (! Schema::hasColumn('kelas', 'Institusi')) {
                $table->string('Institusi', 150)->nullable()->after('Jurusan');
            }
            if (! Schema::hasColumn('kelas', 'Dosen_Wali')) {
                $table->string('Dosen_Wali', 150)->nullable()->after('Institusi');
            }
            if (! Schema::hasColumn('kelas', 'Mata_Kuliah')) {
                $table->string('Mata_Kuliah', 150)->nullable()->after('Dosen_Wali');
            }
            if (! Schema::hasColumn('kelas', 'Deskripsi')) {
                $table->text('Deskripsi')->nullable()->after('Mata_Kuliah');
            }
        });

        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->date('Tanggal_Lahir')->nullable()->change();

            if (! Schema::hasColumn('mahasiswa', 'Gender')) {
                $table->string('Gender', 20)->nullable()->default('Laki-laki')->after('Nama_Mahasiswa');
            }
            if (! Schema::hasColumn('mahasiswa', 'Email')) {
                $table->string('Email', 100)->nullable()->after('Gender');
            }
            if (! Schema::hasColumn('mahasiswa', 'No_HP')) {
                $table->string('No_HP', 20)->nullable()->after('Email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            foreach (['Jurusan', 'Institusi', 'Dosen_Wali', 'Mata_Kuliah', 'Deskripsi'] as $col) {
                if (Schema::hasColumn('kelas', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('mahasiswa', function (Blueprint $table) {
            foreach (['Gender', 'Email', 'No_HP'] as $col) {
                if (Schema::hasColumn('mahasiswa', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
