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
                        Manajemen Model KNN
                    </h3>

                    <p class="text-muted mb-0">
                        Halaman ini menampilkan seluruh model machine learning
                        yang telah dilatih menggunakan algoritma
                        <strong>K-Nearest Neighbors (KNN)</strong>.
                        Setiap model menyimpan informasi parameter training,
                        tingkat akurasi, file model, serta waktu pembuatan model.
                    </p>

                </div>



                {{-- ===== BUTTON TRAIN ===== --}}
                <div class="col-md-4 text-md-end mt-3 mt-md-0">

                    <a
                        href="{{ route('klasifikasi.index') }}"
                        class="btn btn-primary px-4 shadow-sm"
                    >

                        <i class="mdi mdi-plus-circle-outline me-1"></i>

                        Train Model Baru

                    </a>

                </div>

            </div>

        </div>



        {{-- ================= ALERT SUCCESS ================= --}}
        @if(session('success'))

            <div class="alert alert-success mx-4 mt-4 mb-0">

                <i class="mdi mdi-check-circle-outline me-1"></i>

                {{ session('success') }}

            </div>

        @endif



        {{-- ================= ALERT ERROR ================= --}}
        @if(session('error'))

            <div class="alert alert-danger mx-4 mt-4 mb-0">

                <i class="mdi mdi-alert-circle-outline me-1"></i>

                {{ session('error') }}

            </div>

        @endif



        {{-- ================= BODY ================= --}}
        <div class="card-body">

            {{-- ================= TABLE ================= --}}
            <div class="table-responsive">

                <table
                    class="table table-bordered table-hover align-middle mb-0"
                >

                    {{-- ================= HEADER TABLE ================= --}}
                    <thead
                        class="text-center"
                        style="background:#f8fafc;"
                    >

                        <tr class="fw-semibold text-dark">

                            <th width="60">
                                No
                            </th>

                            <th>
                                Nama Model
                            </th>

                            <th width="180">
                                Algoritma
                            </th>

                            <th width="300">
                                Parameter Model
                            </th>

                            <th width="120">
                                Akurasi
                            </th>

                            <th>
                                File Model
                            </th>

                            <th width="180">
                                Dibuat
                            </th>

                            <th width="140">
                                Aksi
                            </th>

                        </tr>

                    </thead>



                    {{-- ================= BODY TABLE ================= --}}
                    <tbody>

                        @forelse($models as $i => $m)

                            <tr>

                                {{-- ===== NO ===== --}}
                                <td class="text-center">

                                    {{ $i + 1 }}

                                </td>



                                {{-- ===== NAMA MODEL ===== --}}
                                <td>

                                    <div class="fw-bold text-dark">

                                        {{ $m->nama_model }}

                                    </div>

                                    <small class="text-muted">

                                        Status :
                                        <span class="text-success">
                                            Aktif
                                        </span>

                                    </small>

                                </td>



                                {{-- ===== ALGORITMA ===== --}}
                                <td class="text-center">

                                    <span
                                        class="badge bg-primary px-3 py-2"
                                    >

                                        {{ $m->algoritma }}

                                    </span>

                                </td>



                                {{-- ===== PARAMETER ===== --}}
                                <td>

                                    <ul class="mb-0 ps-3">

                                        <li>
                                            <strong>K :</strong>

                                            {{ $m->parameter['k'] ?? '-' }}
                                        </li>

                                        <li>
                                            <strong>Train Split :</strong>

                                            {{ $m->parameter['train_split'] ?? '-' }}%
                                        </li>

                                        <li>
                                            <strong>Test Split :</strong>

                                            {{ $m->parameter['test_split'] ?? '-' }}%
                                        </li>

                                        <li>
                                            <strong>Total Data :</strong>

                                            {{ $m->parameter['total_data'] ?? '-' }}
                                        </li>

                                        <li>
                                            <strong>Data Latih :</strong>

                                            {{ $m->parameter['jumlah_train'] ?? '-' }}
                                        </li>

                                        <li>
                                            <strong>Data Uji :</strong>

                                            {{ $m->parameter['jumlah_test'] ?? '-' }}
                                        </li>

                                    </ul>

                                </td>



                                {{-- ===== AKURASI ===== --}}
                                <td class="text-center">

                                    <span
                                        class="badge bg-success fs-6 px-3 py-2"
                                    >

                                        {{ number_format($m->akurasi, 2) }}%

                                    </span>

                                </td>



                                {{-- ===== FILE MODEL ===== --}}
                                <td>

                                    @if($m->file_model)

                                        <a
                                            href="{{ Storage::url($m->file_model) }}"
                                            target="_blank"
                                            class="text-decoration-none fw-semibold"
                                        >

                                            <i class="mdi mdi-file-outline me-1"></i>

                                            {{ basename($m->file_model) }}

                                        </a>

                                    @else

                                        <span class="text-muted">
                                            Tidak tersedia
                                        </span>

                                    @endif

                                </td>



                                {{-- ===== CREATED ===== --}}
                                <td class="text-center">

                                    {{ $m->created_at->format('d M Y') }}

                                    <br>

                                    <small class="text-muted">

                                        {{ $m->created_at->format('H:i') }}

                                    </small>

                                </td>



                                {{-- ===== AKSI ===== --}}
                                <td class="text-center">

                                    <div
                                        class="d-flex justify-content-center gap-2"
                                    >

                                        {{-- ===== DETAIL ===== --}}
                                        <a
                                            href="{{ route('models.show', $m->id) }}"
                                            class="btn btn-outline-primary btn-sm"
                                            title="Detail Model"
                                        >

                                            <i class="mdi mdi-eye"></i>

                                        </a>



                                        {{-- ===== DELETE ===== --}}
                                        <form
                                            action="{{ route('models.destroy', $m->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus model ini?')"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-outline-danger btn-sm"
                                                title="Hapus Model"
                                            >

                                                <i class="mdi mdi-delete"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>



                        {{-- ================= EMPTY DATA ================= --}}
                        @empty

                            <tr>

                                <td
                                    colspan="8"
                                    class="text-center py-5"
                                >

                                    <div class="mb-2">

                                        <i
                                            class="mdi mdi-database-remove-outline"
                                            style="font-size:48px;color:#94a3b8;"
                                        ></i>

                                    </div>

                                    <h5 class="fw-bold text-muted">

                                        Belum Ada Model

                                    </h5>

                                    <p class="text-muted mb-3">

                                        Silakan lakukan training model terlebih dahulu.

                                    </p>

                                    <a
                                        href="{{ route('klasifikasi.index') }}"
                                        class="btn btn-primary"
                                    >

                                        Train Model

                                    </a>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
