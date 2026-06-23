<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilKlasifikasi extends Model
{
    protected $table = 'hasil_klasifikasi';

    protected $fillable = [

        'nama_klasifikasi',

        'model',

        'kelas',

        'input_data',

        'probabilitas',

        'total_data',

        'total_rekomendasi',

        'total_tidak_disarankan'

    ];
}
