<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_klasifikasi', function (Blueprint $table) {

            $table->integer('total_data')->default(0);

            $table->integer('total_rekomendasi')->default(0);

            $table->integer('total_tidak_disarankan')->default(0);

        });
    }

    public function down(): void
    {
        Schema::table('hasil_klasifikasi', function (Blueprint $table) {

            $table->dropColumn([
                'total_data',
                'total_rekomendasi',
                'total_tidak_disarankan'
            ]);

        });
    }
};
