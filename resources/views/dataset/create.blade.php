@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-lg-10 mx-auto grid-margin stretch-card">
        <div class="card shadow-sm border-0">
            <div class="card-body">

                {{-- HEADER --}}
                <h3 class="card-title fw-bold mb-1">Tambah Dataset Kelapa Sawit</h3>

                {{-- PARAGRAF PENJELAS --}}
                <p class="text-muted fs-6 mb-4">
                    Halaman ini digunakan untuk menambahkan data dataset produksi kelapa sawit
                    yang akan digunakan dalam proses klasifikasi menggunakan metode
                    <strong>K-Nearest Neighbors (KNN)</strong>.
                    Pastikan data yang dimasukkan sesuai dengan kondisi produksi sebenarnya
                    agar proses analisis dan pelatihan model menghasilkan klasifikasi yang akurat.
                </p>

                {{-- FORM --}}
                <form action="{{ route('dataset.store') }}" method="POST">
                    @csrf

                    {{-- VARIETAS --}}
                    <div class="form-group mb-3">
                        <label class="fw-semibold">Varietas Kelapa Sawit</label>
                        <input type="text"
                               name="varietas"
                               class="form-control form-control-lg"
                               placeholder="Contoh: DxP 540 / Avros / Langkat"
                               required>
                    </div>

                    {{-- PRODUKSI TBS --}}
                    <div class="form-group mb-3">
                        <label class="fw-semibold">Produksi TBS (ton/ha/th)</label>
                        <input type="number" step="0.01"
                            name="produksi_tbs"
                            class="form-control form-control-lg"
                            placeholder="Contoh: 24.5"
                            required>
                    </div>

                    {{-- RENDEMEN CPO --}}
                    <div class="form-group mb-3">
                        <label class="fw-semibold">Rendemen CPO (ton/ha/th)</label>
                        <input type="number" step="0.01"
                            name="rendeman_cpo"
                            class="form-control form-control-lg"
                            placeholder="Contoh: 5.2"
                            required>
                    </div>

                    {{-- PRODUKSI KERNEL --}}
                    <div class="form-group mb-3">
                        <label>Produksi Kernel (ton/ha/th)</label>
                        <input type="number" step="0.01"
                            name="produksi_kernel"
                            class="form-control form-control-lg"
                            placeholder="Contoh: 0.77"
                            required>
                    </div>

                    {{-- LIMBAH TANDAN KOSONG --}}
                    <div class="form-group mb-3">
                        <label class="fw-semibold">Limbah Tandan Kosong</label>
                        <input type="number" step="0.01"
                               name="limbah_tandan_kosong"
                               class="form-control form-control-lg"
                               placeholder="Contoh: 8"
                               required>
                    </div>

                    {{-- LIMBAH CANGKANG --}}
                    <div class="form-group mb-3">
                        <label class="fw-semibold">Limbah Cangkang</label>
                        <input type="number" step="0.01"
                               name="limbah_cangkang"
                               class="form-control form-control-lg"
                               placeholder="Contoh: 2.1"
                               required>
                    </div>


                    {{-- LIMBAH SERAT --}}
                    <div class="form-group mb-3">
                        <label class="fw-semibold">Limbah Serat</label>
                        <input type="number" step="0.01"
                               name="limbah_serat"
                               class="form-control form-control-lg"
                               placeholder="Contoh: 3.5"
                               required>
                    </div>


                    {{-- LABEL --}}
                    <div class="form-group mb-4">
                        <label class="fw-semibold">Kategori Kelayakan</label>
                        <select name="label"
                                class="form-control form-control-lg"
                                required>

                            <option value="">-- Pilih Kategori --</option>
                            <option value="Rekomendasi">Rekomendasi</option>
                            <option value="Oke">Oke</option>
                            <option value="Tidak Disarankan">Tidak Disarankan</option>

                        </select>
                    </div>


                    {{-- ACTION BUTTONS --}}
                    <div class="d-flex justify-content-between mt-4">

                        <a href="{{ route('dataset.index') }}"
                           class="btn btn-light btn-lg px-4">
                            <i class="mdi mdi-arrow-left"></i> Kembali
                        </a>

                        <button type="submit"
                                class="btn btn-primary btn-lg px-4">
                            <i class="mdi mdi-content-save"></i> Simpan Data
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
