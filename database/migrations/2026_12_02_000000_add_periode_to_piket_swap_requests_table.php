<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('piket_swap_requests', function (Blueprint $table) {
            $table->date('berlaku_mulai')->nullable()->after('status');
            $table->date('berlaku_sampai')->nullable()->after('berlaku_mulai');
        });
    }

    public function down(): void
    {
        Schema::table('piket_swap_requests', function (Blueprint $table) {
            $table->dropColumn(['berlaku_mulai', 'berlaku_sampai']);
        });
    }
};
