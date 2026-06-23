<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

use App\Models\Dataset;
use App\Models\ModelML;

class KlasifikasiController extends Controller
{

    // ======================================================
    // HALAMAN KLASIFIKASI
    // ======================================================

    public function index()
    {
        return view('klasifikasi.klasifikasi');
    }



    // ======================================================
    // TRAIN MODEL KNN
    // ======================================================

    public function train(Request $request)
    {

        $request->validate([

            'k' => 'required|integer|min:1|max:25',

            'train_split' => 'required|integer|min:60|max:90'

        ]);


        $k = (int) $request->k;

        $train_split = (int) $request->train_split;

        $test_split = 100 - $train_split;



        // ======================================================
        // AMBIL DATASET
        // ======================================================

        $dataset = Dataset::select(
            'id',
            'produksi_tbs',
            'rendeman_cpo',
            'produksi_kernel',
            'limbah_tandan_kosong',
            'limbah_cangkang',
            'limbah_serat',
            'varietas',
            'label'
        )->get();



        // ======================================================
        // VALIDASI DATASET
        // ======================================================

        if ($dataset->count() == 0) {

            return back()->with(
                'error',
                'Dataset masih kosong.'
            );

        }

        if ($dataset->count() < 5) {

            return back()->with(
                'error',
                'Dataset minimal 5 data.'
            );

        }

        $jumlahLabel = $dataset
            ->pluck('label')
            ->unique()
            ->count();

        if ($jumlahLabel < 2) {

            return back()->with(
                'error',
                'Dataset minimal memiliki 2 kelas label.'
            );

        }



        try {

            // ======================================================
            // FORMAT DATASET
            // ======================================================

            $datasetArray = $dataset->map(function ($item) {

                return [

                    'id' => $item->id,

                    'produksi_tbs' =>
                        (float) $item->produksi_tbs,

                    'rendeman_cpo' =>
                        (float) $item->rendeman_cpo,

                    'produksi_kernel' =>
                        (float) $item->produksi_kernel,

                    'limbah_tandan_kosong' =>
                        (float) $item->limbah_tandan_kosong,

                    'limbah_cangkang' =>
                        (float) $item->limbah_cangkang,

                    'limbah_serat' =>
                        (float) $item->limbah_serat,

                    'varietas' =>
                        (string) $item->varietas,

                    'label' =>
                        (string) $item->label

                ];

            })->values()->toArray();



            // ======================================================
            // FLASK API
            // ======================================================

            $flaskUrl = env(
                'FLASK_API_URL',
                'http://127.0.0.1:5000/train_knn'
            );



            // ======================================================
            // REQUEST KE FLASK
            // ======================================================

            $response = Http::timeout(300)

                ->acceptJson()

                ->contentType('application/json')

                ->post($flaskUrl, [

                    'dataset' => $datasetArray,

                    'k' => $k,

                    'train_split' => $train_split

                ]);



            // ======================================================
            // VALIDASI RESPONSE
            // ======================================================

            if (!$response->successful()) {

                $body = $response->json();

                Log::error('Flask API Error', [

                    'status' => $response->status(),

                    'response' => $response->body()

                ]);

                return back()->with(
                    'error',
                    $body['error'] ?? 'Flask API gagal diakses.'
                );

            }



            $results = $response->json();



            if (!$results) {

                return back()->with(
                    'error',
                    'Response Flask kosong.'
                );

            }



            if (
                isset($results['success']) &&
                $results['success'] == false
            ) {

                return back()->with(
                    'error',
                    $results['error'] ?? 'Terjadi kesalahan.'
                );

            }



            // ======================================================
            // SESSION HASIL TRAINING
            // ======================================================

            session([

                'results' => $results,

                'k' => $k,

                'train_split' => $train_split,

                'test_split' => $test_split

            ]);



            return redirect()

                ->route('klasifikasi.index')

                ->with(
                    'success',
                    'Training model KNN berhasil dilakukan.'
                );


        } catch (\Illuminate\Http\Client\ConnectionException $e) {

            Log::error('Flask Connection Error', [

                'message' => $e->getMessage()

            ]);

            return back()->with(
                'error',
                'Tidak dapat terhubung ke Flask API.'
            );

        } catch (\Exception $e) {

            Log::error('Klasifikasi Error', [

                'message' => $e->getMessage(),

                'line' => $e->getLine(),

                'file' => $e->getFile()

            ]);

            return back()->with(
                'error',
                'Terjadi kesalahan : ' . $e->getMessage()
            );

        }

    }



    // ======================================================
    // SIMPAN MODEL MANUAL
    // ======================================================

    public function saveModel(Request $request)
    {

        $request->validate([

            'nama_model' => 'required|string|max:255'

        ]);


        try {

            // ======================================================
            // AMBIL HASIL TRAINING DARI SESSION
            // ======================================================

            $results = session('results');


            if (!$results) {

                return back()->with(
                    'error',
                    'Tidak ada hasil training.'
                );

            }



            // ======================================================
            // VALIDASI MODEL BASE64
            // ======================================================

            if (!isset($results['model_base64'])) {

                return back()->with(
                    'error',
                    'Model belum tersedia.'
                );

            }



            // ======================================================
            // DECODE MODEL
            // ======================================================

            $modelBinary = base64_decode(
                $results['model_base64']
            );


            if (!$modelBinary) {

                return back()->with(
                    'error',
                    'Gagal decode model.'
                );

            }



            // ======================================================
            // NAMA FILE
            // ======================================================

            $filename =
                'model_knn_' .
                date('Ymd_His') .
                '.pkl';



            $storagePath = 'models/' . $filename;



            // ======================================================
            // SIMPAN FILE MODEL
            // ======================================================

            Storage::disk('public')->put(
                $storagePath,
                $modelBinary
            );



            // ======================================================
            // SIMPAN DATABASE
            // ======================================================

            ModelML::create([

                'nama_model' => $request->nama_model,

                'algoritma' => 'K-Nearest Neighbors',

                'akurasi' =>
                    round($results['accuracy'] * 100, 2),

                'parameter' => [

                    'k' => session('k', 0),

                    'train_split' => session('train_split', 0),

                    'test_split' => session('test_split', 0),

                    'total_data' => Dataset::count(),

                    'jumlah_train' => floor(
                        Dataset::count() * session('train_split', 70) / 100
                    ),

                    'jumlah_test' => ceil(
                        Dataset::count() * session('test_split', 30) / 100
                    )

                ],

                'file_model' => $storagePath

            ]);

            return redirect()

                ->route('models.index')

                ->with(
                    'success',
                    'Model berhasil disimpan.'
                );

        } catch (\Exception $e) {

            Log::error('Save Model Error', [

                'message' => $e->getMessage()

            ]);

            return back()->with(
                'error',
                'Gagal menyimpan model.'
            );

        }

    }



    // ======================================================
    // HAPUS HASIL TRAINING
    // ======================================================

    public function clearResults()
    {

        session()->forget([

            'results',
            'k',
            'train_split',
            'test_split'

        ]);


        return redirect()

            ->route('klasifikasi.index')

            ->with(
                'success',
                'Hasil training berhasil dihapus.'
            );

    }



    // ======================================================
    // PREDIKSI
    // ======================================================

    public function predict(Request $request)
    {

        return back()->with(
            'info',
            'Fitur prediksi belum diimplementasikan.'
        );

    }

}
