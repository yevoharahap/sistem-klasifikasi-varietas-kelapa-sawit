@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-lg-10 mx-auto grid-margin stretch-card">
        <div class="card shadow-sm border-0">
            <div class="card-body">

                {{-- HEADER --}}
                <h3 class="card-title fw-bold mb-1">Edit Dataset Kelapa Sawit</h3>

                {{-- PARAGRAF --}}
                <p class="text-muted fs-6 mb-4">
                    Halaman ini digunakan untuk memperbarui data dataset produksi
                    kelapa sawit yang telah tersimpan dalam sistem.
                    Perubahan data ini akan memengaruhi proses analisis dan
                    klasifikasi menggunakan metode
                    <strong>K-Nearest Neighbors (KNN)</strong>,
                    sehingga pastikan data yang dimasukkan sudah benar.
                </p>

                {{-- FORM --}}
                <form action="{{ route('dataset.update', $dataset->id) }}" method="POST">
                    @csrf
                    @method('PUT')


                    {{-- PRODUKSI TBS --}}
                    <div class="form-group mb-3">
                        <label class="fw-semibold">Produksi TBS (ton/ha/th)</label>
                        <input type="number"
                            step="0.01"
                            name="produksi_tbs"
                            value="{{ $dataset->produksi_tbs }}"
                            class="form-control form-control-lg"
                            required>
                    </div>

                    {{-- RENDEMEN CPO --}}
                    <div class="form-group mb-3">
                        <label class="fw-semibold">Rendemen CPO (ton/ha/th)</label>
                        <input type="number"
                            step="0.01"
                            name="rendeman_cpo"
                            value="{{ $dataset->rendeman_cpo }}"
                            class="form-control form-control-lg"
                            required>
                    </div>

                    {{-- PRODUKSI KERNEL --}}
                    <div class="form-group mb-3">
                        <label class="fw-semibold">Produksi Kernel</label>
                        <input type="number"
                            step="0.01"
                            name="produksi_kernel"
                            value="{{ $dataset->produksi_kernel }}"
                            class="form-control form-control-lg"
                            required>
                    </div>


                    {{-- LIMBAH TANDAN KOSONG --}}
                    <div class="form-group mb-3">
                        <label class="fw-semibold">Limbah Tandan Kosong</label>
                        <input type="number"
                               step="0.01"
                               name="limbah_tandan_kosong"
                               value="{{ $dataset->limbah_tandan_kosong }}"
                               class="form-control form-control-lg"
                               required>
                    </div>


                    {{-- LIMBAH CANGKANG --}}
                    <div class="form-group mb-3">
                        <label class="fw-semibold">Limbah Cangkang</label>
                        <input type="number"
                               step="0.01"
                               name="limbah_cangkang"
                               value="{{ $dataset->limbah_cangkang }}"
                               class="form-control form-control-lg"
                               required>
                    </div>


                    {{-- LIMBAH SERAT --}}
                    <div class="form-group mb-3">
                        <label class="fw-semibold">Limbah Serat</label>
                        <input type="number"
                               step="0.01"
                               name="limbah_serat"
                               value="{{ $dataset->limbah_serat }}"
                               class="form-control form-control-lg"
                               required>
                    </div>


                    {{-- VARIETAS --}}
                    <div class="form-group mb-3">
                        <label class="fw-semibold">Varietas Kelapa Sawit</label>
                        <input type="text"
                               name="varietas"
                               value="{{ $dataset->varietas }}"
                               class="form-control form-control-lg"
                               required>
                    </div>


                    {{-- LABEL --}}
                    <div class="form-group mb-4">
                        <label class="fw-semibold">Kategori Kelayakan</label>
                        <select name="label"
                                class="form-control form-control-lg"
                                required>

                            <option value="Rekomendasi"
                                {{ $dataset->label == 'Rekomendasi' ? 'selected' : '' }}>
                                Rekomendasi
                            </option>

                            <option value="Oke"
                                {{ $dataset->label == 'Oke' ? 'selected' : '' }}>
                                Oke
                            </option>

                            <option value="Tidak Disarankan"
                                {{ $dataset->label == 'Tidak Disarankan' ? 'selected' : '' }}>
                                Tidak Disarankan
                            </option>

                        </select>
                    </div>


                    {{-- ACTION BUTTON --}}
                    <div class="d-flex justify-content-between mt-4">

                        <a href="{{ route('dataset.index') }}"
                           class="btn btn-light btn-lg px-4">
                            <i class="mdi mdi-arrow-left"></i> Kembali
                        </a>

                        <button type="submit"
                                class="btn btn-warning btn-lg px-4 text-white">
                            <i class="mdi mdi-content-save-edit"></i> Update Data
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
