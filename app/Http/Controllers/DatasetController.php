<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DatasetImport;

class DatasetController extends Controller
{

    /*
    =================================
    HALAMAN DATASET
    =================================
    */
    public function index()
    {
        $datasets = Dataset::latest()->paginate(10);

        return view('dataset.index', compact('datasets'));
    }


    /*
    =================================
    FORM TAMBAH DATA
    =================================
    */
    public function create()
    {
        return view('dataset.create');
    }


    /*
    =================================
    SIMPAN DATA
    =================================
    */
    public function store(Request $request)
    {
        $request->validate([
            'produksi_kernel' => 'required|numeric',
            'limbah_tandan_kosong' => 'required|numeric',
            'limbah_cangkang' => 'required|numeric',
            'limbah_serat' => 'required|numeric',
            'varietas' => 'required|string',
            'produksi_tbs' => 'required|numeric',
            'rendeman_cpo' => 'required|numeric',

            'label' => 'required|string'
        ]);

        Dataset::create($request->all());

        return redirect()->route('dataset.index')
            ->with('success','Data berhasil ditambahkan');
    }


    /*
    =================================
    FORM EDIT
    =================================
    */
    public function edit($id)
    {
        $dataset = Dataset::findOrFail($id);

        return view('dataset.edit', compact('dataset'));
    }


    /*
    =================================
    UPDATE DATA
    =================================
    */
    public function update(Request $request, $id)
    {
        $request->validate([
            'produksi_kernel' => 'required|numeric',
            'limbah_tandan_kosong' => 'required|numeric',
            'limbah_cangkang' => 'required|numeric',
            'limbah_serat' => 'required|numeric',
            'varietas' => 'required|string',
            'produksi_tbs' => 'required|numeric',
            'rendeman_cpo' => 'required|numeric',

            'label' => 'required|string'
        ]);

        $dataset = Dataset::findOrFail($id);

        $dataset->update($request->all());

        return redirect()->route('dataset.index')
            ->with('success','Data berhasil diperbarui');
    }


    /*
    =================================
    HAPUS DATA
    =================================
    */
    public function destroy($id)
    {
        Dataset::destroy($id);

        return redirect()->route('dataset.index')
            ->with('success','Data berhasil dihapus');
    }


    /*
    =================================
    HAPUS SEMUA DATASET
    =================================
    */
    public function destroyAll()
    {
        Dataset::truncate();

        return redirect()->route('dataset.index')
            ->with('success','Seluruh dataset berhasil dihapus');
    }


    /*
    =================================
    IMPORT CSV
    =================================
    */
    public function import(Request $request)
    {
        // VALIDASI FILE
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048'
        ]);

        $import = new DatasetImport;

        Excel::import($import, $request->file('file'));

        // CEK ERROR DATA
        if (!empty($import->failures)) {
            return back()->with([
                'error' => 'Sebagian data gagal diimport!',
                'failures' => $import->failures
            ]);
        }

        return redirect()->route('dataset.index')
            ->with('success','Dataset berhasil diimport');
    }

}