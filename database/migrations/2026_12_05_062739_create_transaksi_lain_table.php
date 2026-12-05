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
        Schema::create('transaksi_lain', function (Blueprint $table) {
            $table->increments('ID_Transaksi_Lain');
            $table->unsignedInteger('ID_Mandala');
            $table->unsignedInteger('ID_Akun');
            $table->date('Tanggal');
            $table->string('Tipe', 20);
            $table->string('Jenis', 50);
            $table->string('Posisi', 20);
            $table->decimal('Nominal', 15, 2);
            $table->text('Deskripsi')->nullable();
            $table->string('Bukti_Nota', 255);

            $table->foreign('ID_Mandala')
                ->references('ID_Mandala')->on('mandala')
                ->cascadeOnDelete();
            $table->foreign('ID_Akun')
                ->references('ID_Akun')->on('coa')
                ->restrictOnDelete();

            $table->index(['ID_Mandala', 'Tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_lain');
    }
};
