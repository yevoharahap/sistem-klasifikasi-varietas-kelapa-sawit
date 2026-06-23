<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DatasetController;
use App\Http\Controllers\KlasifikasiController;
use App\Http\Controllers\KlasifikasiDataBaruController;
use App\Http\Controllers\ModelController;
use App\Http\Controllers\HasilKlasifikasiController;
use App\Http\Controllers\UserController;



/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
| Saat pertama kali membuka aplikasi,
| langsung diarahkan ke halaman login
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    return redirect()->route('login');

});



/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */

    Route::get(

        '/login',

        [AuthController::class, 'showLogin']

    )->name('login');


    Route::post(

        '/login',

        [AuthController::class, 'login']

    )->name('login.process');



    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */

    Route::get(

        '/register',

        [AuthController::class, 'showRegister']

    )->name('register');


    Route::post(

        '/register',

        [AuthController::class, 'register']

    )->name('register.process');

});



/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post(

    '/logout',

    [AuthController::class, 'logout']

)->name('logout');





/*
|--------------------------------------------------------------------------
| SEMUA HALAMAN SETELAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {



    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get(

        '/dashboard',

        [DashboardController::class, 'index']

    )->name('dashboard');





    /*
    |--------------------------------------------------------------------------
    | DATASET
    |--------------------------------------------------------------------------
    */

    # Hapus seluruh dataset
    Route::delete(

        '/dataset/destroy-all',

        [DatasetController::class, 'destroyAll']

    )->name('dataset.destroyAll');


    # Resource dataset
    Route::resource(

        'dataset',

        DatasetController::class

    );


    # Import dataset Excel / CSV
    Route::post(

        '/dataset/import',

        [DatasetController::class, 'import']

    )->name('dataset.import');





    /*
    |--------------------------------------------------------------------------
    | KLASIFIKASI KNN
    |--------------------------------------------------------------------------
    */

    # Halaman utama klasifikasi
    Route::get(

        '/klasifikasi',

        [KlasifikasiController::class, 'index']

    )->name('klasifikasi.index');


    # Training model machine learning
    Route::post(

        '/klasifikasi/train',

        [KlasifikasiController::class, 'train']

    )->name('klasifikasi.train');


    # Prediksi / klasifikasi data baru
    Route::post(

        '/klasifikasi/predict',

        [KlasifikasiController::class, 'predict']

    )->name('klasifikasi.predict');


    # Simpan model hasil training
    Route::post(

        '/klasifikasi/save-model',

        [KlasifikasiController::class, 'saveModel']

    )->name('klasifikasi.save_model');


    # Hapus hasil training dari session
    Route::post(

        '/klasifikasi/clear-results',

        [KlasifikasiController::class, 'clearResults']

    )->name('klasifikasi.clear_results');





    /*
    |--------------------------------------------------------------------------
    | KLASIFIKASI DATA BARU
    |--------------------------------------------------------------------------
    */

    # Halaman klasifikasi data baru
    Route::get(

        '/klasifikasi-data-baru',

        [KlasifikasiDataBaruController::class, 'index']

    )->name('klasifikasidatabaru.index');


    # Klasifikasi manual
    Route::post(

        '/klasifikasi-data-baru/manual',

        [KlasifikasiDataBaruController::class, 'classifyManual']

    )->name('klasifikasidatabaru.manual');


    # Upload Excel / CSV
    Route::post(

        '/klasifikasi-data-baru/upload',

        [KlasifikasiDataBaruController::class, 'classifyFile']

    )->name('klasifikasidatabaru.upload');


    # Simpan hasil klasifikasi
    Route::post(

        '/klasifikasi-data-baru/save',

        [KlasifikasiDataBaruController::class, 'save']

    )->name('klasifikasidatabaru.save');


    # Hapus hasil session
    Route::post(

        '/klasifikasi-data-baru/clear',

        [KlasifikasiDataBaruController::class, 'clear']

    )->name('klasifikasidatabaru.clear');





    /*
    |--------------------------------------------------------------------------
    | MODEL MACHINE LEARNING
    |--------------------------------------------------------------------------
    */

    # Daftar model
    Route::get(

        '/models',

        [ModelController::class, 'index']

    )->name('models.index');


    # Detail model
    Route::get(

        '/models/{id}',

        [ModelController::class, 'show']

    )->name('models.show');


    # Hapus model
    Route::delete(

        '/models/{id}',

        [ModelController::class, 'destroy']

    )->name('models.destroy');





    /*
    |--------------------------------------------------------------------------
    | HASIL KLASIFIKASI VARIETAS
    |--------------------------------------------------------------------------
    */

    # Halaman hasil klasifikasi
    Route::get(

        '/hasil-klasifikasi',

        [HasilKlasifikasiController::class, 'index']

    )->name('hasil.index');


    # Detail hasil klasifikasi
    Route::get(

        '/hasil-klasifikasi/{id}',

        [HasilKlasifikasiController::class, 'show']

    )->name('hasil.show');


    # Cetak PDF hasil klasifikasi
    Route::get(

        '/hasil-klasifikasi/{id}/pdf',

        [HasilKlasifikasiController::class, 'pdf']

    )->name('hasil.pdf');


    # Hapus hasil klasifikasi
    Route::delete(

        '/hasil-klasifikasi/{id}',

        [HasilKlasifikasiController::class, 'destroy']

    )->name('hasil.destroy');





    /*
    |--------------------------------------------------------------------------
    | MANAGEMENT USER
    |--------------------------------------------------------------------------
    */

    # Halaman data user
    Route::get(

        '/user',

        [UserController::class, 'index']

    )->name('user.index');


    # Form tambah user
    Route::get(

        '/user/create',

        [UserController::class, 'create']

    )->name('user.create');


    # Simpan user baru
    Route::post(

        '/user',

        [UserController::class, 'store']

    )->name('user.store');


    # Form edit user
    Route::get(

        '/user/{id}/edit',

        [UserController::class, 'edit']

    )->name('user.edit');


    # Update user
    Route::put(

        '/user/{id}',

        [UserController::class, 'update']

    )->name('user.update');


    # Hapus user
    Route::delete(

        '/user/{id}',

        [UserController::class, 'destroy']

    )->name('user.destroy');

});
