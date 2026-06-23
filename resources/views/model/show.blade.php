@extends('layouts.app')

@section('content')

<div class="container-fluid pb-4">

    {{-- ================= CARD UTAMA ================= --}}
    <div class="card border-0 shadow-sm">

        {{-- ================= HEADER ================= --}}
        <div class="card-body border-bottom">

            <div class="row align-items-center">

                {{-- ===== JUDUL ===== --}}
                <div class="col-md-8">

                    <h3 class="fw-bold text-dark mb-2">
                        Detail Model KNN
                    </h3>

                    <p class="text-muted mb-0">
                        Halaman ini menampilkan informasi lengkap mengenai
                        model machine learning yang telah dilatih menggunakan
                        algoritma
                        <strong>K-Nearest Neighbors (KNN)</strong>.
                    </p>

                </div>



                {{-- ===== BUTTON KEMBALI ===== --}}
                <div class="col-md-4 text-md-end mt-3 mt-md-0">

                    <a
                        href="{{ route('models.index') }}"
                        class="btn btn-secondary shadow-sm px-4"
                    >

                        <i class="mdi mdi-arrow-left me-1"></i>

                        Kembali

                    </a>

                </div>

            </div>

        </div>



        {{-- ================= BODY ================= --}}
        <div class="card-body">

            <div class="row g-4">

                {{-- ================= INFORMASI MODEL ================= --}}
                <div class="col-lg-8">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-header bg-light fw-bold">
                            Informasi Model
                        </div>

                        <div class="card-body p-0">

                            <table class="table table-bordered align-middle mb-0">

                                <tbody>

                                    {{-- ===== NAMA MODEL ===== --}}
                                    <tr>

                                        <th width="35%" style="background:#f8fafc;">
                                            Nama Model
                                        </th>

                                        <td>
                                            <strong>
                                                {{ $model->nama_model }}
                                            </strong>
                                        </td>

                                    </tr>



                                    {{-- ===== ALGORITMA ===== --}}
                                    <tr>

                                        <th style="background:#f8fafc;">
                                            Algoritma
                                        </th>

                                        <td>

                                            <span class="badge bg-primary px-3 py-2">
                                                {{ $model->algoritma }}
                                            </span>

                                        </td>

                                    </tr>



                                    {{-- ===== AKURASI ===== --}}
                                    <tr>

                                        <th style="background:#f8fafc;">
                                            Akurasi Model
                                        </th>

                                        <td>

                                            <span class="badge bg-success fs-6 px-3 py-2">
                                                {{ number_format($model->akurasi, 2) }}%
                                            </span>

                                        </td>

                                    </tr>



                                    {{-- ===== PARAMETER ===== --}}
                                    <tr>

                                        <th style="background:#f8fafc;">
                                            Parameter Model
                                        </th>

                                        <td>

                                            <ul class="mb-0 ps-3">

                                                <li>
                                                    <strong>K :</strong>

                                                    {{ $model->parameter['k'] ?? '-' }}
                                                </li>

                                                <li>
                                                    <strong>Train Split :</strong>

                                                    {{ $model->parameter['train_split'] ?? '-' }}%
                                                </li>

                                                <li>
                                                    <strong>Test Split :</strong>

                                                    {{ $model->parameter['test_split'] ?? '-' }}%
                                                </li>

                                                <li>
                                                    <strong>Total Data :</strong>

                                                    {{ $model->parameter['total_data'] ?? '-' }}
                                                </li>

                                                <li>
                                                    <strong>Data Latih :</strong>

                                                    {{ $model->parameter['jumlah_train'] ?? '-' }}
                                                </li>

                                                <li>
                                                    <strong>Data Uji :</strong>

                                                    {{ $model->parameter['jumlah_test'] ?? '-' }}
                                                </li>

                                            </ul>

                                        </td>

                                    </tr>



                                    {{-- ===== FILE MODEL ===== --}}
                                    <tr>

                                        <th style="background:#f8fafc;">
                                            File Model
                                        </th>

                                        <td>

                                            @if($model->file_model)

                                                <a
                                                    href="{{ Storage::url($model->file_model) }}"
                                                    target="_blank"
                                                    class="text-decoration-none fw-semibold"
                                                >

                                                    <i class="mdi mdi-file-outline me-1"></i>

                                                    {{ basename($model->file_model) }}

                                                </a>

                                            @else

                                                <span class="text-muted">
                                                    Tidak tersedia
                                                </span>

                                            @endif

                                        </td>

                                    </tr>



                                    {{-- ===== CREATED ===== --}}
                                    <tr>

                                        <th style="background:#f8fafc;">
                                            Dibuat Pada
                                        </th>

                                        <td>

                                            {{ $model->created_at->format('d M Y') }}

                                            pukul

                                            {{ $model->created_at->format('H:i') }}

                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>



                {{-- ================= SIDEBAR ================= --}}
                <div class="col-lg-4">

                    <div class="card border-0 shadow-sm">

                        <div class="card-header bg-light fw-bold">
                            Ringkasan
                        </div>

                        <div class="card-body">

                            <div class="mb-4 text-center">

                                <div
                                    class="rounded-circle bg-success bg-opacity-10
                                           d-inline-flex align-items-center justify-content-center"
                                    style="width:90px;height:90px;"
                                >

                                    <h4 class="fw-bold text-success mb-0">
                                        {{ number_format($model->akurasi, 1) }}%
                                    </h4>

                                </div>

                            </div>



                            <div class="mb-3">

                                <label class="text-muted small">
                                    Nama Model
                                </label>

                                <div class="fw-semibold">
                                    {{ $model->nama_model }}
                                </div>

                            </div>



                            <div class="mb-3">

                                <label class="text-muted small">
                                    Algoritma
                                </label>

                                <div>
                                    {{ $model->algoritma }}
                                </div>

                            </div>



                            <div class="mb-3">

                                <label class="text-muted small">
                                    Status
                                </label>

                                <div>
                                    <span class="badge bg-success">
                                        Aktif
                                    </span>
                                </div>

                            </div>



                            <div class="mb-3">

                                <label class="text-muted small">
                                    File Model
                                </label>

                                <div class="small">
                                    {{ basename($model->file_model) }}
                                </div>

                            </div>



                            <hr>



                            {{-- ===== BUTTON HAPUS ===== --}}
                            <form
                                action="{{ route('models.destroy', $model->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus model ini?')"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger w-100"
                                >

                                    <i class="mdi mdi-delete me-1"></i>

                                    Hapus Model

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
