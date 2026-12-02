<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pikets', function (Blueprint $table) {
            $table->time('waktu_pengambilan')->nullable();
            $table->time('waktu_pengembalian')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pikets', function (Blueprint $table) {
            $table->dropColumn(['waktu_pengambilan', 'waktu_pengembalian']);
        });
    }
};