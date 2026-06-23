<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\ModelML;
use App\Models\HasilKlasifikasi;

class DashboardController extends Controller
{

    /**
     * =========================================
     * HALAMAN DASHBOARD
     * =========================================
     */
    public function index()
    {

        // =========================================
        // TOTAL DATASET
        // =========================================
        $totalDataset = Dataset::count();


        // =========================================
        // TOTAL HASIL KLASIFIKASI
        // =========================================
        $totalKlasifikasi = HasilKlasifikasi::count();


        // =========================================
        // TOTAL MODEL
        // =========================================
        $totalModel = ModelML::count();


        // =========================================
        // AKURASI TERBAIK
        // =========================================
        $akurasiTerbaik = ModelML::max('akurasi') ?? 0;


        // =========================================
        // AMBIL SEMUA MODEL
        // =========================================
        $models = ModelML::latest()->get();


        // =========================================
        // DATA GRAFIK AKURASI
        // =========================================
        $labelK = [];

        $dataAkurasi = [];

        foreach ($models as $model) {

            $labelK[] = $model->nama_model;

            $dataAkurasi[] = round(
                $model->akurasi,
                2
            );
        }


        // =========================================
        // DISTRIBUSI VARIETAS
        // =========================================
        $varietas = Dataset::selectRaw(
            'varietas, COUNT(*) as total'
        )
        ->groupBy('varietas')
        ->get();


        $labelVarietas = [];

        $dataVarietas = [];

        foreach ($varietas as $v) {

            $labelVarietas[] = $v->varietas;

            $dataVarietas[] = $v->total;
        }


        // =========================================
        // TAMPILKAN DASHBOARD
        // =========================================
        return view(

            'dashboard',

            compact(

                'totalDataset',
                'totalKlasifikasi',
                'totalModel',
                'akurasiTerbaik',
                'models',
                'labelK',
                'dataAkurasi',
                'labelVarietas',
                'dataVarietas'

            )

        );
    }
}
