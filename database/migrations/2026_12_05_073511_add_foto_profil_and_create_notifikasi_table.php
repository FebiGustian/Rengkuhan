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
        foreach (['mandala', 'volunteer'] as $tableName) {
            if (! Schema::hasColumn($tableName, 'Foto_Profil')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->string('Foto_Profil', 255)->nullable();
                });
            }
        }

        Schema::create('notifikasi', function (Blueprint $table): void {
            $table->increments('ID_Notifikasi');
            $table->string('Penerima_Tipe', 20);
            $table->unsignedInteger('Penerima_ID');
            $table->string('Kunci_Unik', 100);
            $table->string('Judul', 150);
            $table->text('Pesan');
            $table->string('URL', 255);
            $table->timestamp('Dibaca_Pada')->nullable();
            $table->timestamps();

            $table->unique(['Penerima_Tipe', 'Penerima_ID', 'Kunci_Unik']);
            $table->index(['Penerima_Tipe', 'Penerima_ID', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasi');

        foreach (['mandala', 'volunteer'] as $tableName) {
            if (Schema::hasColumn($tableName, 'Foto_Profil')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->dropColumn('Foto_Profil');
                });
            }
        }
    }
};
