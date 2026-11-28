<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_rab', function (Blueprint $table) {
            if (!Schema::hasColumn('detail_rab', 'ID_Akun')) {
                $table->unsignedInteger('ID_Akun')->nullable()->after('ID_RAB');
                $table->foreign('ID_Akun')->references('ID_Akun')->on('coa')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('detail_rab', function (Blueprint $table) {
            if (Schema::hasColumn('detail_rab', 'ID_Akun')) {
                $table->dropForeign(['ID_Akun']);
                $table->dropColumn('ID_Akun');
            }
        });
    }
};
