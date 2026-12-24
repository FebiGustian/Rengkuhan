<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasIndex('rab', 'uq_rab_kegiatan')) {
            return;
        }

        // Indeks biasa dibuat lebih dulu karena foreign key ID_Kegiatan tetap membutuhkannya.
        Schema::table('rab', fn (Blueprint $table) => $table->index('ID_Kegiatan', 'idx_rab_kegiatan'));
        Schema::table('rab', fn (Blueprint $table) => $table->dropUnique('uq_rab_kegiatan'));
    }

    public function down(): void
    {
        // Aturan unik tidak dikembalikan karena satu kegiatan mungkin sudah memiliki beberapa RAB.
    }
};
