<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menutup gap Domain 2 (Memori Wall) dengan guard `web` (FK -> users.id).
 * Catatan: ALTER TABLE + FK butuh MySQL/MariaDB (sama seperti modul Kas).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pengguna')->nullable()->after('id_album');
            $table->boolean('disembunyikan')->default(false);
            $table->foreign('id_pengguna')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('pesan', function (Blueprint $table) {
            // null = pesan anonim (identitas pengirim memang tidak disimpan)
            $table->unsignedBigInteger('id_pengguna')->nullable()->after('id_pesan');
            $table->boolean('disembunyikan')->default(false);
            $table->foreign('id_pengguna')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('laporan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pelapor')->nullable()->after('id_pesan');
            $table->foreign('id_pelapor')->references('id')->on('users')->nullOnDelete();

            // Cegah laporan ganda (NULL boleh berulang di MySQL, jadi aman untuk id_media/id_pesan kosong)
            $table->unique(['id_pelapor', 'id_media'], 'laporan_pelapor_media_unique');
            $table->unique(['id_pelapor', 'id_pesan'], 'laporan_pelapor_pesan_unique');
        });
    }

    public function down(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            $table->dropUnique('laporan_pelapor_media_unique');
            $table->dropUnique('laporan_pelapor_pesan_unique');
            $table->dropForeign(['id_pelapor']);
            $table->dropColumn('id_pelapor');
        });

        Schema::table('pesan', function (Blueprint $table) {
            $table->dropForeign(['id_pengguna']);
            $table->dropColumn(['id_pengguna', 'disembunyikan']);
        });

        Schema::table('media', function (Blueprint $table) {
            $table->dropForeign(['id_pengguna']);
            $table->dropColumn(['id_pengguna', 'disembunyikan']);
        });
    }
};
