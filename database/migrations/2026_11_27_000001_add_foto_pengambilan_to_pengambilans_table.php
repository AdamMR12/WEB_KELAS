<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengambilans', function (Blueprint $table) {
            $table->string('foto_pengambilan')->nullable()->after('status_pengambilan');
        });
    }

    public function down(): void
    {
        Schema::table('pengambilans', function (Blueprint $table) {
            $table->dropColumn('foto_pengambilan');
        });
    }
};
