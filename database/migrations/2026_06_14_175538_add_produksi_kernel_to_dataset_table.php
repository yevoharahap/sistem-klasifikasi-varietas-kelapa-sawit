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
        Schema::table('dataset', function (Blueprint $table) {
            $table->float('produksi_kernel_ton_ha_th')->after('rendeman_cpo');
        });
    }

    public function down(): void
    {
        Schema::table('dataset', function (Blueprint $table) {
            $table->dropColumn('produksi_kernel');
        });
    }
};
