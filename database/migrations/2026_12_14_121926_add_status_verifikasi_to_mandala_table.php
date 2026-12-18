<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mandala', function (Blueprint $table) {
            $table->string('Status_Verifikasi', 20)->default('Disetujui');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mandala', function (Blueprint $table) {
            $table->dropColumn('Status_Verifikasi');
        });
    }
};
