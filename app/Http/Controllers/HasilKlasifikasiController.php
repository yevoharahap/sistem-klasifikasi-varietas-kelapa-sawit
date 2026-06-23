<?php

namespace App\Http\Controllers;

use App\Models\HasilKlasifikasi;
use Barryvdh\DomPDF\Facade\Pdf;

class HasilKlasifikasiController extends Controller
{

    /**
     * ===============================
     * HALAMAN HASIL KLASIFIKASI
     * ===============================
     */
    public function index()
    {

        // ===============================
        // AMBIL SEMUA DATA HASIL
        // ===============================
        $hasil = HasilKlasifikasi::latest()->get();


        // ===============================
        // TAMPILKAN HALAMAN HASIL
        // ===============================
        return view(
            'klasifikasi.hasil',
            compact('hasil')
        );
    }



    /**
     * ===============================
     * DETAIL HASIL KLASIFIKASI
     * ===============================
     */
    public function show($id)
    {

        // ===============================
        // AMBIL DATA BERDASARKAN ID
        // ===============================
        $data = HasilKlasifikasi::findOrFail($id);


        // ===============================
        // TAMPILKAN DETAIL
        // ===============================
        return view(
            'klasifikasi.detailhasil',
            compact('data')
        );
    }

    /**
     * ===============================
     * CETAK PDF HASIL KLASIFIKASI
     * ===============================
     */
    public function pdf($id)
    {

        // ===============================
        // AMBIL DATA
        // ===============================
        $data = HasilKlasifikasi::findOrFail($id);


        // ===============================
        // LOAD VIEW PDF
        // ===============================
        $pdf = Pdf::loadView(

            'klasifikasi.pdf',

            compact('data')

        )->setPaper('A4', 'landscape');


        // ===============================
        // DOWNLOAD PDF
        // ===============================
        return $pdf->stream(

            'hasil-klasifikasi-' . $data->id . '.pdf'

        );
    }



    /**
     * ===============================
     * HAPUS HASIL KLASIFIKASI
     * ===============================
     */
    public function destroy($id)
    {

        // ===============================
        // CARI DATA
        // ===============================
        $data = HasilKlasifikasi::findOrFail($id);


        // ===============================
        // HAPUS DATA
        // ===============================
        $data->delete();


        // ===============================
        // REDIRECT
        // ===============================
        return back()->with(
            'success',
            'Hasil klasifikasi berhasil dihapus'
        );
    }
}