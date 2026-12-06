<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'nim')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('nim', 15)->nullable()->unique()->after('id');
            });
        }

        Schema::create('admins', function (Blueprint $table) {
            $table->foreignId('user_id')->primary()->constrained('users')->cascadeOnDelete();
            $table->string('jabatan', 50)->default('Ketua Kelas');
            $table->timestamps();
        });

        Schema::create('petugas_pikets', function (Blueprint $table) {
            $table->foreignId('user_id')->primary()->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('semester_aktif')->default(3);
            $table->timestamps();
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('kode_item', 20)->unique();
            $table->string('nama_item', 100);
            $table->string('jenis_item', 20);
            $table->string('status_item', 20)->default('tersedia');
            $table->timestamps();
        });

        Schema::create('proyektors', function (Blueprint $table) {
            $table->foreignId('item_id')->primary()->constrained('items')->cascadeOnDelete();
            $table->string('merek', 50)->nullable();
            $table->string('no_seri', 50)->nullable();
            $table->timestamps();
        });

        Schema::create('terminals', function (Blueprint $table) {
            $table->foreignId('item_id')->primary()->constrained('items')->cascadeOnDelete();
            $table->unsignedTinyInteger('jumlah_soket')->nullable();
            $table->timestamps();
        });

        Schema::create('kabels', function (Blueprint $table) {
            $table->foreignId('item_id')->primary()->constrained('items')->cascadeOnDelete();
            $table->string('jenis_kabel', 30)->nullable();
            $table->timestamps();
        });

        Schema::create('kartu_labs', function (Blueprint $table) {
            $table->foreignId('item_id')->primary()->constrained('items')->cascadeOnDelete();
            $table->string('no_kartu', 30)->nullable();
            $table->string('laboratorium', 50)->nullable();
            $table->date('masa_berlaku')->nullable();
            $table->timestamps();
        });

        Schema::table('pikets', function (Blueprint $table) {
            $table->foreignId('item_id')->nullable()->after('user_id')->constrained('items')->nullOnDelete();
        });

        Schema::create('pengambilans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('piket_id')->constrained('pikets')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('waktu_ambil')->nullable();
            $table->dateTime('waktu_kembali')->nullable();
            $table->string('status_pengambilan', 20)->default('belum_diambil')->index();
            $table->timestamps();
        });

        Schema::create('jadwal_hapus_papan_tulis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal')->index();
            $table->string('hari', 10);
            $table->string('status_hapus', 20)->default('belum');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_hapus_papan_tulis');
        Schema::dropIfExists('pengambilans');
        Schema::table('pikets', function (Blueprint $table) {
            $table->dropConstrainedForeignId('item_id');
        });
        Schema::dropIfExists('kartu_labs');
        Schema::dropIfExists('kabels');
        Schema::dropIfExists('terminals');
        Schema::dropIfExists('proyektors');
        Schema::dropIfExists('items');
        Schema::dropIfExists('petugas_pikets');
        Schema::dropIfExists('admins');
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['nim']);
            $table->dropColumn('nim');
        });
    }
};
