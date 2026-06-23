<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelML extends Model
{

    // ======================================================
    // NAMA TABEL
    // ======================================================

    protected $table = 'model_mls';



    // ======================================================
    // MASS ASSIGNMENT
    // ======================================================

    protected $fillable = [

        'nama_model',
        'algoritma',
        'akurasi',
        'parameter',
        'file_model'

    ];



    // ======================================================
    // CAST ATTRIBUTE
    // ======================================================

    protected $casts = [

        // otomatis convert JSON <-> array
        'parameter' => 'array',

        // otomatis convert ke float
        'akurasi' => 'float',

        // otomatis convert datetime Carbon
        'created_at' => 'datetime',
        'updated_at' => 'datetime'

    ];


    // ======================================================
    // ACCESSOR STATUS MODEL
    // ======================================================

    public function getStatusAttribute()
    {
        return 'Aktif';
    }

}