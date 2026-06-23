<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModelML;
use App\Models\HasilKlasifikasi;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Storage;

class KlasifikasiDataBaruController extends Controller
{

    /**
     * ======================================================
     * HALAMAN KLASIFIKASI DATA BARU
     * ======================================================
     */
    public function index(Request $request)
    {

        $models = ModelML::orderBy('created_at', 'desc')->get();

        $selected_model_file =
            $request->model_file
            ?? ($models->first()->file_model ?? null);

        return view(
            'klasifikasi.klasifikasidatabaru',
            [
                'models' => $models,
                'selected_model_file' => $selected_model_file
            ]
        );
    }



    /**
     * ======================================================
     * KLASIFIKASI INPUT MANUAL
     * ======================================================
     */
    public function classifyManual(Request $request)
    {

        $request->validate([

            'produksi_tbs' => 'required|array',
            'produksi_tbs.*' => 'required|numeric',

            'rendeman_cpo' => 'required|array',
            'rendeman_cpo.*' => 'required|numeric',

            'produksi_kernel' => 'required|array',
            'produksi_kernel.*' => 'required|numeric',

            'limbah_tandan_kosong' => 'required|array',
            'limbah_tandan_kosong.*' => 'required|numeric',

            'limbah_cangkang' => 'required|array',
            'limbah_cangkang.*' => 'required|numeric',

            'limbah_serat' => 'required|array',
            'limbah_serat.*' => 'required|numeric',

            'varietas' => 'required|array',
            'varietas.*' => 'required|string',

        ]);


        /**
         * ======================================================
         * VALIDASI MODEL
         * ======================================================
         */
        $model = ModelML::where(
            'file_model',
            $request->model_file
        )->first();

        if (!$model) {

            return back()->with(
                'error',
                'Model machine learning tidak ditemukan'
            );
        }


        if (!Storage::disk('public')->exists($request->model_file)) {

            return back()->with(
                'error',
                'File model tidak ditemukan'
            );
        }


        /**
         * ======================================================
         * LOAD MODEL
         * ======================================================
         */
        $model_base64 = base64_encode(
            Storage::disk('public')->get(
                $request->model_file
            )
        );


        /**
         * ======================================================
         * FORMAT DATASET
         * ======================================================
         */
        $dataset = [];

        $jumlah = count($request->produksi_tbs);

        for ($i = 0; $i < $jumlah; $i++) {

        $dataset[] = [

            'produksi_tbs' =>
                (float) $request->produksi_tbs[$i],

            'rendeman_cpo' =>
                (float) $request->rendeman_cpo[$i],

            'produksi_kernel' =>
                (float) $request->produksi_kernel[$i],

            'limbah_tandan_kosong' =>
                (float) $request->limbah_tandan_kosong[$i],

            'limbah_cangkang' =>
                (float) $request->limbah_cangkang[$i],

            'limbah_serat' =>
                (float) $request->limbah_serat[$i],

            'varietas' =>
                $request->varietas[$i],

        ];
        }


        /**
         * ======================================================
         * CALL FLASK API
         * ======================================================
         */
        $client = new Client([
            'timeout' => 120
        ]);

        try {

            $response = $client->post(
                'http://127.0.0.1:5000/classify',
                [
                    'json' => [

                        'model_base64' => $model_base64,

                        'data' => $dataset

                    ]
                ]
            );

            $json = json_decode(
                $response->getBody(),
                true
            );

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Flask API gagal diakses : ' . $e->getMessage()
            );
        }


        if (!isset($json['predictions'])) {

            return back()->with(
                'error',
                'Response Flask API tidak valid'
            );
        }


        /**
         * ======================================================
         * FORMAT HASIL
         * ======================================================
         */
        $results = [];

        foreach ($json['predictions'] as $i => $row) {

            $results[] = [

                'no' => $i + 1,

            'input' => [

                'produksi_tbs' =>
                    $dataset[$i]['produksi_tbs'],

                'rendeman_cpo' =>
                    $dataset[$i]['rendeman_cpo'],

                'produksi_kernel' =>
                    $dataset[$i]['produksi_kernel'],

                'limbah_tandan_kosong' =>
                    $dataset[$i]['limbah_tandan_kosong'],

                'limbah_cangkang' =>
                    $dataset[$i]['limbah_cangkang'],

                'limbah_serat' =>
                    $dataset[$i]['limbah_serat'],

                'varietas' =>
                    $dataset[$i]['varietas'],

            ],

                'hasil' =>
                    $row['prediction'] ?? 'Tidak diketahui',

                'probabilitas' =>
                    $row['probability'] ?? []

            ];
        }


        /**
         * ======================================================
         * SESSION
         * ======================================================
         */
        session([

            'hasil_klasifikasi' => $results,

            'model_info' => [

                'nama_model' =>
                    $model->nama_model,

                'algoritma' =>
                    $model->algoritma,

                'akurasi' =>
                    $model->akurasi,

                'execution_time' =>
                    $json['execution_time'] ?? 0

            ],

            'nama_klasifikasi' =>
                $request->nama_klasifikasi,

            'model_file' =>
                $request->model_file

        ]);


        return redirect()
            ->route('klasifikasidatabaru.index')
            ->with(
                'success',
                'Klasifikasi data berhasil dilakukan'
            );
    }




    /**
     * ======================================================
     * KLASIFIKASI FILE CSV / EXCEL
     * ======================================================
     */
    public function classifyFile(Request $request)
    {

        $request->validate([

            'nama_klasifikasi' => 'required|string',

            'model_file' => 'required|string',

            'file_dataset' =>
                'required|file|mimes:csv,xlsx,xls'

        ]);


        /**
         * ======================================================
         * VALIDASI MODEL
         * ======================================================
         */
        $model = ModelML::where(
            'file_model',
            $request->model_file
        )->first();

        if (!$model) {

            return back()->with(
                'error',
                'Model machine learning tidak ditemukan'
            );
        }


        if (!Storage::disk('public')->exists($request->model_file)) {

            return back()->with(
                'error',
                'File model tidak ditemukan'
            );
        }


        /**
         * ======================================================
         * LOAD MODEL
         * ======================================================
         */
        $model_base64 = base64_encode(
            Storage::disk('public')->get(
                $request->model_file
            )
        );


        /**
         * ======================================================
         * FILE
         * ======================================================
         */
        $file = $request->file('file_dataset');

        if (!$file->isValid()) {

            return back()->with(
                'error',
                'File upload tidak valid'
            );
        }

        $file_path = $file->getRealPath();


        /**
         * ======================================================
         * CALL FLASK API
         * ======================================================
         */
        $client = new Client([
            'timeout' => 300
        ]);


        try {

            $response = $client->post(
                'http://127.0.0.1:5000/classify-file',
                [

                    'multipart' => [

                        [
                            'name' => 'model_base64',
                            'contents' => $model_base64
                        ],

                        [
                            'name' => 'file',
                            'contents' => fopen($file_path, 'r'),
                            'filename' => $file->getClientOriginalName(),
                            'headers' => [
                                'Content-Type' =>
                                    $file->getMimeType()
                            ]
                        ]

                    ]

                ]
            );

            $json = json_decode(
                $response->getBody()->getContents(),
                true
            );

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Flask API gagal : ' . $e->getMessage()
            );
        }


        if (
            !isset($json['success']) ||
            $json['success'] != true
        ) {

            return back()->with(
                'error',
                $json['error'] ??
                'Response Flask tidak valid'
            );
        }


        if (!isset($json['predictions'])) {

            return back()->with(
                'error',
                'Predictions tidak ditemukan'
            );
        }


        /**
         * ======================================================
         * FORMAT HASIL
         * ======================================================
         */
        $results = [];

        foreach ($json['predictions'] as $i => $row) {

            $results[] = [

                'no' => $i + 1,

                'input' => [

                    'produksi_tbs' =>
                        $row['input']['produksi_tbs'] ?? 0,

                    'rendeman_cpo' =>
                        $row['input']['rendeman_cpo'] ?? 0,

                    'produksi_kernel' =>
                        $row['input']['produksi_kernel'] ?? 0,

                    'limbah_tandan_kosong' =>
                        $row['input']['limbah_tandan_kosong'] ?? 0,

                    'limbah_cangkang' =>
                        $row['input']['limbah_cangkang'] ?? 0,

                    'limbah_serat' =>
                        $row['input']['limbah_serat'] ?? 0,

                    'varietas' =>
                        $row['input']['varietas'] ?? '-',

                ],

                'hasil' =>
                    $row['prediction'] ?? 'Tidak diketahui',

                'probabilitas' =>
                    $row['probability'] ?? []

            ];
        }


        /**
         * ======================================================
         * SESSION
         * ======================================================
         */
        session()->put(
            'hasil_klasifikasi',
            $results
        );

        session()->put(
            'model_info',
            [

                'nama_model' =>
                    $model->nama_model,

                'algoritma' =>
                    $model->algoritma,

                'akurasi' =>
                    $model->akurasi,

                'execution_time' =>
                    $json['execution_time'] ?? 0

            ]
        );

        session()->put(
            'nama_klasifikasi',
            $request->nama_klasifikasi
        );

        session()->put(
            'model_file',
            $request->model_file
        );


        return redirect()
            ->route('klasifikasidatabaru.index')
            ->with(
                'success',
                'File berhasil diklasifikasikan'
            );
    }




    /**
     * ======================================================
     * SIMPAN HASIL KLASIFIKASI
     * ======================================================
     */
    public function save(Request $request)
    {

        $request->validate([

            'nama_klasifikasi' => 'required|string',

            'model' => 'required|string',

            'data' => 'required'

        ]);


        $rows = json_decode(
            $request->data,
            true
        );


        if (!$rows) {

            return back()->with(
                'error',
                'Data klasifikasi tidak valid'
            );
        }


        /**
         * ======================================================
         * HITUNG RINGKASAN
         * ======================================================
         */
        $total_data = count($rows);

        $total_rekomendasi = 0;

        $total_tidak_disarankan = 0;


        foreach ($rows as $row) {

            $hasil = strtolower($row['hasil']);

            if ($hasil == 'rekomendasi') {

                $total_rekomendasi++;
            }

            if (
                $hasil == 'tidak disarankan'
            ) {

                $total_tidak_disarankan++;
            }
        }


        /**
         * ======================================================
         * SIMPAN DATABASE
         * ======================================================
         */
        HasilKlasifikasi::create([

            'nama_klasifikasi' =>
                $request->nama_klasifikasi,

            'model' =>
                $request->model,

            'kelas' => json_encode(
                array_column($rows, 'hasil'),
                JSON_UNESCAPED_UNICODE
            ),

            'input_data' => json_encode(
                array_column($rows, 'input'),
                JSON_UNESCAPED_UNICODE
            ),

            'probabilitas' => json_encode(
                array_column($rows, 'probabilitas'),
                JSON_UNESCAPED_UNICODE
            ),

            'total_data' =>
                $total_data,

            'total_rekomendasi' =>
                $total_rekomendasi,

            'total_tidak_disarankan' =>
                $total_tidak_disarankan,

        ]);


        return redirect()
            ->route('hasil.index')
            ->with(
                'success',
                'Hasil klasifikasi berhasil disimpan'
            );
    }

    /**
     * ======================================================
     * HAPUS SESSION
     * ======================================================
     */
    public function clear()
    {

        session()->forget([

            'hasil_klasifikasi',

            'model_info',

            'nama_klasifikasi',

            'model_file'

        ]);


        return redirect()
            ->route('klasifikasidatabaru.index')
            ->with(
                'success',
                'Hasil klasifikasi berhasil dihapus'
            );
    }
}
