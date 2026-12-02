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
        Schema::table('pembayaran', function (Blueprint $table) {
            if (! Schema::hasColumn('pembayaran', 'Order_ID')) {
                $table->string('Order_ID', 100)->nullable()->unique()->after('ID_Pendaftaran');
            }
            if (! Schema::hasColumn('pembayaran', 'Snap_Token')) {
                $table->string('Snap_Token', 255)->nullable()->after('Order_ID');
            }
            if (! Schema::hasColumn('pembayaran', 'Midtrans_Transaction_ID')) {
                $table->string('Midtrans_Transaction_ID', 100)->nullable()->after('Snap_Token');
            }
            if (! Schema::hasColumn('pembayaran', 'Waktu_Bayar')) {
                $table->timestamp('Waktu_Bayar')->nullable()->after('Status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('pembayaran', 'Order_ID') ? 'Order_ID' : null,
                Schema::hasColumn('pembayaran', 'Snap_Token') ? 'Snap_Token' : null,
                Schema::hasColumn('pembayaran', 'Midtrans_Transaction_ID') ? 'Midtrans_Transaction_ID' : null,
                Schema::hasColumn('pembayaran', 'Waktu_Bayar') ? 'Waktu_Bayar' : null,
            ]);

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
