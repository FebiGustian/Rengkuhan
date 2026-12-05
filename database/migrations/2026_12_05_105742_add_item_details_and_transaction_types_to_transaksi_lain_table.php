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
        Schema::table('transaksi_lain', function (Blueprint $table): void {
            $table->string('Nama_Barang', 150)->nullable()->after('Jenis');
            $table->decimal('Harga_Barang', 15, 2)->nullable()->after('Nama_Barang');
            $table->unsignedInteger('Qty')->nullable()->after('Harga_Barang');
        });

        Schema::create('jenis_transaksi_lain', function (Blueprint $table): void {
            $table->increments('ID_Jenis_Transaksi_Lain');
            $table->unsignedInteger('ID_Mandala');
            $table->string('Tipe', 20);
            $table->string('Nama', 50);
            $table->timestamps();

            $table->foreign('ID_Mandala')
                ->references('ID_Mandala')->on('mandala')
                ->cascadeOnDelete();
            $table->unique(['ID_Mandala', 'Tipe', 'Nama']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_transaksi_lain');

        Schema::table('transaksi_lain', function (Blueprint $table): void {
            $table->dropColumn(['Nama_Barang', 'Harga_Barang', 'Qty']);
        });
    }
};
