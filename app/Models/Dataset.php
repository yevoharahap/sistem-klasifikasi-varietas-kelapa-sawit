<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dataset extends Model
{
    protected $table = 'dataset';

    protected $fillable = [
        'varietas',
        'produksi_tbs',
        'rendeman_cpo',
        'produksi_kernel',
        'limbah_tandan_kosong',
        'limbah_cangkang',
        'limbah_serat',
        'label'
    ];
}
