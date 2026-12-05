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
        Schema::create('transaksi_lain_items', function (Blueprint $table): void {
            $table->increments('ID_Transaksi_Lain_Item');
            $table->unsignedInteger('ID_Transaksi_Lain');
            $table->string('Nama_Barang', 150);
            $table->decimal('Harga_Barang', 15, 2);
            $table->unsignedInteger('Qty');
            $table->decimal('Total', 15, 2);

            $table->foreign('ID_Transaksi_Lain')
                ->references('ID_Transaksi_Lain')->on('transaksi_lain')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_lain_items');
    }
};
