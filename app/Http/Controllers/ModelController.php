<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Models\ModelML;

class ModelController extends Controller
{

    // ======================================================
    // HALAMAN INDEX MODEL
    // ======================================================

    public function index()
    {

        // ==================================================
        // AMBIL SEMUA MODEL
        // ==================================================

        $models = ModelML::latest()->get();



        // ==================================================
        // RETURN VIEW
        // ==================================================

        return view('model.index', compact('models'));

    }



    // ======================================================
    // DETAIL MODEL
    // ======================================================

    public function show($id)
    {

        // ==================================================
        // AMBIL MODEL BERDASARKAN ID
        // ==================================================

        $model = ModelML::findOrFail($id);



        // ==================================================
        // RETURN VIEW
        // ==================================================

        return view('model.show', compact('model'));

    }



    // ======================================================
    // HAPUS MODEL
    // ======================================================

    public function destroy($id)
    {

        // ==================================================
        // AMBIL MODEL
        // ==================================================

        $model = ModelML::findOrFail($id);



        // ==================================================
        // HAPUS FILE MODEL
        // ==================================================

        if (

            $model->file_model &&

            Storage::disk('public')->exists($model->file_model)

        ) {

            Storage::disk('public')->delete(
                $model->file_model
            );

        }



        // ==================================================
        // HAPUS DATA DATABASE
        // ==================================================

        $model->delete();



        // ==================================================
        // REDIRECT
        // ==================================================

        return redirect()

            ->route('models.index')

            ->with(
                'success',
                'Model berhasil dihapus.'
            );

    }

}