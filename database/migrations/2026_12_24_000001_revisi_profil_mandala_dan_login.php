<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('volunteer', function (Blueprint $table): void {
            $table->string('Nama_Panggilan', 50)->nullable();
            $table->unsignedTinyInteger('Umur')->nullable();
            $table->string('Jenis_Kelamin', 20)->nullable();
            $table->string('Alamat_Domisili', 255)->nullable();
            $table->string('Instagram', 50)->nullable();
        });

        Schema::table('mandala', function (Blueprint $table): void {
            $table->boolean('Status_Aktif')->default(true);
        });

        Schema::create('login_tokens', function (Blueprint $table): void {
            $table->increments('ID_Login_Token');
            $table->string('Tipe', 20);
            $table->unsignedInteger('Pengguna_ID');
            $table->string('Token_Hash', 64)->unique();
            $table->dateTime('Kedaluwarsa_Pada')->index();
            $table->timestamps();
            $table->index(['Tipe', 'Pengguna_ID']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_tokens');

        Schema::table('mandala', function (Blueprint $table): void {
            $table->dropColumn('Status_Aktif');
        });

        Schema::table('volunteer', function (Blueprint $table): void {
            $table->dropColumn(['Nama_Panggilan', 'Umur', 'Jenis_Kelamin', 'Alamat_Domisili', 'Instagram']);
        });
    }
};
