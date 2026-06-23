@extends('layouts.app')

@section('content')

<div class="container-fluid pb-5">

    {{-- ===================================================== --}}
    {{-- HEADER --}}
    {{-- ===================================================== --}}
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <div
                class="d-flex justify-content-between align-items-center flex-wrap gap-3"
            >

                <div>

                    <h3 class="fw-bold mb-2">

                        Detail Hasil Klasifikasi

                    </h3>

                    <p class="text-muted mb-0">

                        Menampilkan detail lengkap hasil klasifikasi
                        varietas kelapa sawit menggunakan model
                        machine learning.

                    </p>

                </div>



                {{-- BUTTON --}}
                <div class="d-flex gap-2 flex-wrap">

                    {{-- KEMBALI --}}
                    <a
                        href="{{ route('hasil.index') }}"
                        class="btn btn-secondary"
                    >

                        Kembali

                    </a>



                    {{-- CETAK PDF --}}
                    <a
                        href="{{ route('hasil.pdf', $data->id) }}"
                        target="_blank"
                        class="btn btn-danger"
                    >

                        Cetak PDF

                    </a>

                </div>

            </div>

        </div>

    </div>



    {{-- ===================================================== --}}
    {{-- INFORMASI --}}
    {{-- ===================================================== --}}
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-light fw-bold">

            Informasi Klasifikasi

        </div>

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-4">

                    <small class="text-muted d-block">
                        Nama Klasifikasi
                    </small>

                    <div class="fw-semibold">

                        {{ $data->nama_klasifikasi }}

                    </div>

                </div>



                <div class="col-md-4">

                    <small class="text-muted d-block">
                        Model
                    </small>

                    <div class="fw-semibold">

                        {{ $data->model }}

                    </div>

                </div>



                <div class="col-md-4">

                    <small class="text-muted d-block">
                        Waktu Klasifikasi
                    </small>

                    <div class="fw-semibold">

                        {{ $data->created_at->format('d M Y H:i') }}

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- ===================================================== --}}
    {{-- DATA --}}
    {{-- ===================================================== --}}
    @php

        $inputs = json_decode(
            $data->input_data,
            true
        ) ?: [];

        $kelas = json_decode(
            $data->kelas,
            true
        ) ?: [];

        $probs = json_decode(
            $data->probabilitas,
            true
        ) ?: [];

    @endphp



    {{-- ===================================================== --}}
    {{-- TABEL HASIL --}}
    {{-- ===================================================== --}}
    <div class="card shadow-sm border-0">

        <div
            class="card-header bg-light fw-bold"
        >

            Hasil Klasifikasi

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table
                    class="table table-bordered table-hover align-middle"
                >

                    <thead
                        class="table-light text-center"
                    >

                        <tr>

                            <th width="60">
                                No
                            </th>

                            <th>Varietas</th>
                            <th>Produksi TBS</th>
                            <th>Rendemen CPO</th>
                            <th>Produksi Kernel</th>
                            <th>Tandan Kosong</th>
                            <th>Cangkang</th>
                            <th>Serat</th>
                            <th width="220">Hasil Prediksi</th>
                            <th width="250">Probabilitas</th>

                        </tr>

                    </thead>



                    <tbody>

                        @forelse($inputs as $i => $inp)

                        <tr>

                            {{-- NO --}}
                            <td class="text-center">

                                {{ $i + 1 }}

                            </td>

                            <td class="text-center">
                                {{ $inp['varietas'] ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $inp['produksi_tbs'] ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $inp['rendeman_cpo'] ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $inp['produksi_kernel'] ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $inp['limbah_tandan_kosong'] ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $inp['limbah_cangkang'] ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $inp['limbah_serat'] ?? '-' }}
                            </td>

                            {{-- HASIL --}}
                            <td class="text-center">

                                @if(strtolower($kelas[$i] ?? '') == 'rekomendasi')

                                    <span
                                        class="badge bg-success px-3 py-2"
                                    >

                                        Rekomendasi

                                    </span>

                                @else

                                    <span
                                        class="badge bg-danger px-3 py-2"
                                    >

                                        Tidak Rekomendasi

                                    </span>

                                @endif

                            </td>


                            {{-- PROBABILITAS --}}
                            <td>

                                @php

                                    $p = $probs[$i] ?? [];

                                    // ===============================
                                    // AMBIL NILAI REKOMENDASI
                                    // ===============================
                                    $probRekomendasi =
                                        (float) ($p['Rekomendasi'] ?? 0);

                                    // ===============================
                                    // HITUNG TIDAK REKOMENDASI
                                    // ===============================
                                    $probTidak =
                                        (float) ($p['Tidak Disarankan'] ?? 0);

                                @endphp

                                <div
                                    class="d-flex flex-column gap-3"
                                >

                                    {{-- REKOMENDASI --}}
                                    <div>

                                        <div
                                            class="d-flex justify-content-between"
                                        >

                                            <small
                                                class="text-success fw-semibold"
                                            >
                                                Rekomendasi
                                            </small>

                                            <small
                                                class="fw-bold text-success"
                                            >
                                                {{ number_format($probRekomendasi, 1) }}%
                                            </small>

                                        </div>

                                        <div
                                            class="progress"
                                            style="height: 20px;"
                                        >

                                            <div
                                                class="progress-bar bg-success"
                                                role="progressbar"
                                                style="width: {{ $probRekomendasi }}%;"
                                            >

                                                {{ number_format($probRekomendasi, 1) }}%

                                            </div>

                                        </div>

                                    </div>



                                    {{-- TIDAK REKOMENDASI --}}
                                    <div>

                                        <div
                                            class="d-flex justify-content-between"
                                        >

                                            <small
                                                class="text-danger fw-semibold"
                                            >
                                                Tidak Rekomendasi
                                            </small>

                                            <small
                                                class="fw-bold text-danger"
                                            >
                                                {{ number_format($probTidak, 1) }}%
                                            </small>

                                        </div>

                                        <div
                                            class="progress"
                                            style="height: 20px;"
                                        >

                                            <div
                                                class="progress-bar bg-danger"
                                                role="progressbar"
                                                style="width: {{ $probTidak }}%;"
                                            >

                                                {{ number_format($probTidak, 1) }}%

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td
                                colspan="7"
                                class="text-center text-muted"
                            >

                                Tidak ada data klasifikasi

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
