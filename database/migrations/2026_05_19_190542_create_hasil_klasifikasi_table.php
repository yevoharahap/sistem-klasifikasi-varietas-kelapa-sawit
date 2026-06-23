<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_klasifikasi', function (Blueprint $table) {

            $table->id();

            $table->string('nama_klasifikasi');

            $table->string('model');

            $table->longText('kelas');

            $table->longText('input_data');

            $table->longText('probabilitas');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_klasifikasi');
    }
};