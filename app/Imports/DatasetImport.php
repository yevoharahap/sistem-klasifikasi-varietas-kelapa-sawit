<?php

namespace App\Imports;

use App\Models\Dataset;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Validators\Failure;

class DatasetImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use Importable;

    public $failures = [];

    public function model(array $row)
    {
        return new Dataset([
            'varietas' => $row['varietas'],
            'produksi_tbs' => $row['produksi_tbs'],
            'rendeman_cpo' => $row['rendeman_cpo'],
            'produksi_kernel' => $row['produksi_kernel'],
            'limbah_tandan_kosong' => $row['limbah_tandan_kosong'],
            'limbah_cangkang' => $row['limbah_cangkang'],
            'limbah_serat' => $row['limbah_serat'],
            'label' => $row['label'],
        ]);
    }

    // VALIDASI DATA
    public function rules(): array
    {
        return [
            '*.varietas' => 'required|string',
            '*.produksi_tbs' => 'required|numeric',
            '*.rendeman_cpo' => 'required|numeric',
            '*.produksi_kernel' => 'required|numeric',
            '*.limbah_tandan_kosong' => 'required|numeric',
            '*.limbah_cangkang' => 'required|numeric',
            '*.limbah_serat' => 'required|numeric',
            '*.label' => 'required|string',
        ];
    }

    // SIMPAN ERROR
    public function onFailure(Failure ...$failures)
    {
        $this->failures = $failures;
    }
}
