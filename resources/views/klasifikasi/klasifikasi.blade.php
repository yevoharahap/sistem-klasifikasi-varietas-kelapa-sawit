@extends('layouts.app')

@section('content')

<div class="container-fluid pb-5">

    {{-- ================= CARD UTAMA ================= --}}
    <div class="card shadow-sm border-0">

        {{-- ================= HEADER ================= --}}
        <div class="card-body border-bottom">

            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-diagram-3-fill text-primary fs-3"></i>

                <h3 class="fw-bold text-dark mb-0">
                    Klasifikasi Varietas Kelapa Sawit - KNN
                </h3>
            </div>

            <p class="text-muted mb-0">
                Halaman ini digunakan untuk mengimplementasikan algoritma
                <strong>K-Nearest Neighbors (KNN)</strong>
                dalam mengklasifikasikan varietas kelapa sawit berdasarkan
                karakteristik hasil produksi dan limbah kelapa sawit.
                Pengguna dapat mengatur parameter model,
                menentukan pembagian data latih dan data uji,
                serta menganalisis performa model secara komprehensif.
            </p>

        </div>



        {{-- ================= BODY ================= --}}
        <div class="card-body">

            {{-- ================= FORM ================= --}}
            <form action="{{ route('klasifikasi.train') }}" method="POST" class="mb-4">
                @csrf

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-white fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-sliders text-primary"></i>
                        Konfigurasi Parameter Model
                    </div>

                    <div class="card-body">

                        <p class="text-muted mb-4">
                            Atur parameter KNN untuk menentukan jumlah tetangga terdekat
                            dan proporsi pembagian data training serta data testing.
                        </p>

                        <div class="row">

                            {{-- ===== NILAI K ===== --}}
                            <div class="col-md-4 mb-4">

                                <label class="fw-semibold mb-2">
                                    Nilai K (Tetangga Terdekat)
                                </label>

                                <input
                                    type="number"
                                    name="k"
                                    class="form-control"
                                    min="1"
                                    max="25"
                                    value="{{ session('k',3) }}"
                                    required
                                >

                                <small class="text-muted">
                                    Menentukan jumlah tetangga terdekat pada algoritma KNN.
                                </small>

                            </div>



                            {{-- ===== TRAIN SPLIT ===== --}}
                            <div class="col-md-8 mb-4">

                                <label class="fw-semibold d-block mb-2">
                                    Persentase Data Latih (%)
                                </label>

                                <div class="d-flex align-items-center gap-3">

                                    <input
                                        type="range"
                                        name="train_split"
                                        min="60"
                                        max="90"
                                        step="5"
                                        value="{{ session('train_split',70) }}"
                                        class="form-range w-50"
                                        oninput="updateSplit(this.value)"
                                    >

                                    <span
                                        id="trainVal"
                                        class="badge bg-primary px-3 py-2 fs-6"
                                    >
                                        {{ session('train_split',70) }}%
                                    </span>

                                </div>

                                <small class="text-muted d-block mt-2">
                                    Tentukan persentase data training,
                                    sisanya digunakan sebagai data testing.
                                </small>

                                <div class="mt-3 d-flex gap-2 flex-wrap">

                                    <span class="badge bg-success px-3 py-2">
                                        Data Latih :
                                        <span id="trainBadge">
                                            {{ session('train_split',70) }}
                                        </span>%
                                    </span>

                                    <span class="badge bg-primary px-3 py-2">
                                        Data Uji :
                                        <span id="testBadge">
                                            {{ 100 - session('train_split',70) }}
                                        </span>%
                                    </span>

                                </div>

                            </div>

                        </div>

                        <hr>

                        <div class="text-end">

                            <button
                                type="submit"
                                class="btn btn-primary px-4 btn-train d-inline-flex align-items-center gap-2"
                            >
                                <i class="bi bi-cpu"></i>
                                Latih Model
                            </button>

                        </div>

                    </div>

                </div>

            </form>



            {{-- ================= STYLE ================= --}}
            <style>

                .btn-train{
                    background: linear-gradient(135deg,#0d6efd,#3b82f6);
                    border: none;
                    transition: 0.25s ease;
                }

                .btn-train:hover{
                    transform: translateY(-1px);
                    box-shadow: 0 6px 18px rgba(13,110,253,.35);
                }

                .metric-card{
                    border-radius: 14px;
                    transition: all .25s ease;
                }

                .metric-card:hover{
                    transform: translateY(-3px);
                    box-shadow: 0 12px 24px rgba(0,0,0,.12);
                }

                .metric-success{
                    border-left: 4px solid #198754;
                }

                .metric-primary{
                    border-left: 4px solid #0d6efd;
                }

                .metric-warning{
                    border-left: 4px solid #ffc107;
                }

                .metric-info{
                    border-left: 4px solid #0dcaf0;
                }

                .metric-danger{
                    border-left: 4px solid #dc3545;
                }

                .metric-icon{
                    width: 50px;
                    height: 50px;
                    border-radius: 12px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 1.5rem;
                }

                .table th{
                    vertical-align: middle;
                }

                .table td{
                    vertical-align: middle;
                }

                .nav-pills .nav-link{
                    border-radius: 10px;
                    padding: 10px 18px;
                    color: #0d6efd;
                    font-weight: 600;
                }

                .nav-pills .nav-link.active{
                    background: linear-gradient(135deg,#0d6efd,#3b82f6);
                }

                .progress{
                    border-radius: 50px;
                    background: #e9ecef;
                }

                .progress-bar{
                    border-radius: 50px;
                }

            </style>



            {{-- ================= ERROR ================= --}}
            @if(session('error'))

                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>

            @endif



            {{-- ================= HASIL ================= --}}
            @if(session('results'))

            @php
                $res = session('results');
                $report = $res['report'] ?? [];
            @endphp

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white fw-bold d-flex align-items-center gap-2">
                    <i class="bi bi-bar-chart-line text-primary"></i>
                    Hasil Training & Evaluasi Model
                </div>

                <div class="card-body">

                    {{-- ================= NAV TAB ================= --}}
                    <ul class="nav nav-pills mb-4 gap-2">

                        <li class="nav-item">
                            <button
                                class="nav-link active"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-hasil"
                            >
                                Hasil Prediksi
                            </button>
                        </li>

                        <li class="nav-item">
                            <button
                                class="nav-link"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-metrik"
                            >
                                Metrik Model
                            </button>
                        </li>

                        <li class="nav-item">
                            <button
                                class="nav-link"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-chart"
                            >
                                Visualisasi
                            </button>
                        </li>

                        <li class="nav-item">
                            <button
                                class="nav-link"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-cm"
                            >
                                Confusion Matrix
                            </button>
                        </li>

                        <li class="nav-item">
                            <button
                                class="nav-link"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-report"
                            >
                                Classification Report
                            </button>
                        </li>

                    </ul>



                    <div class="tab-content">

                        {{-- ================= TAB HASIL ================= --}}
                        <div class="tab-pane fade show active" id="tab-hasil">

                            <h4 class="fw-bold text-center mb-2">
                                Hasil Prediksi Model KNN
                            </h4>

                            <p class="text-muted text-center mb-4">
                                Hasil klasifikasi varietas kelapa sawit berdasarkan data testing.
                            </p>

                            <div class="table-responsive">

                                <table class="table table-hover table-bordered align-middle">

                                    <thead>

                                        <tr
                                            class="text-center"
                                            style="background:#e7f1ff;color:#0d6efd;"
                                        >

                                            <th>No</th>
                                            <th>Produksi TBS</th>
                                            <th>Rendemen CPO</th>
                                            <th>Produksi Kernel</th>
                                            <th>Tandan Kosong</th>
                                            <th>Cangkang</th>
                                            <th>Serat</th>
                                            <th>Varietas</th>
                                            <th>Label Aktual</th>
                                            <th>Prediksi</th>
                                            <th width="220">Probabilitas</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach($res['predictions'] as $i => $row)

                                        <tr class="text-center">

                                            <td>{{ $i + 1 }}</td>

                                                <td>{{ $row['produksi_tbs'] ?? '-' }}</td>

                                                <td>{{ $row['rendeman_cpo'] ?? '-' }}</td>

                                                <td>{{ $row['produksi_kernel'] ?? '-' }}</td>

                                                <td>{{ $row['limbah_tandan_kosong'] ?? '-' }}</td>

                                                <td>{{ $row['limbah_cangkang'] ?? '-' }}</td>

                                                <td>{{ $row['limbah_serat'] ?? '-' }}</td>

                                                <td>{{ $row['varietas'] ?? '-' }}</td>

                                            <td>

                                                <span class="badge bg-success bg-opacity-75">
                                                    {{ $row['actual'] ?? '-' }}
                                                </span>

                                            </td>

                                            <td>

                                                <span class="badge bg-primary bg-opacity-75">
                                                    {{ $row['prediction'] ?? '-' }}
                                                </span>

                                            </td>

                                            <td>

                                                @php
                                                    $prob = $row['probability'] ?? 0;

                                                    // Jika probability berupa array ambil nilai pertama
                                                    if (is_array($prob)) {
                                                        $prob = reset($prob);
                                                    }

                                                    // Pastikan numeric
                                                    $prob = is_numeric($prob) ? (float) $prob : 0;
                                                @endphp

                                                <div class="d-flex align-items-center gap-2">

                                                    <div class="progress flex-grow-1" style="height:10px;">

                                                        <div
                                                            class="progress-bar
                                                                @if($prob >= 80) bg-success
                                                                @elseif($prob >= 60) bg-primary
                                                                @elseif($prob >= 40) bg-warning
                                                                @else bg-danger
                                                                @endif"
                                                            role="progressbar"
                                                            style="width: {{ $prob }}%;"
                                                        ></div>

                                                    </div>

                                                    <span class="fw-semibold" style="width:55px;">
                                                        {{ number_format($prob,1) }}%
                                                    </span>

                                                </div>

                                            </td>

                                        </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>



                        {{-- ================= TAB METRIK ================= --}}
                        <div class="tab-pane fade" id="tab-metrik">

                            <h4 class="fw-bold text-center mb-2">
                                Evaluasi Kinerja Model
                            </h4>

                            <p class="text-muted text-center mb-4">
                                Ringkasan performa model KNN berdasarkan hasil training dan pengujian.
                            </p>

                            <div class="row g-4 mb-4">

                                {{-- ===== AKURASI ===== --}}
                                <div class="col-md-3">

                                    <div class="card metric-card metric-success border-0 shadow-sm">

                                        <div class="card-body">

                                            <div class="d-flex justify-content-between align-items-center">

                                                <div>

                                                    <h6 class="text-muted">
                                                        Akurasi
                                                    </h6>

                                                    <h3 class="fw-bold">
                                                        {{ round($res['accuracy'] * 100,2) }}%
                                                    </h3>

                                                </div>

                                                <div class="metric-icon bg-success bg-opacity-10 text-success">
                                                    <i class="bi bi-check-circle-fill"></i>
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                {{-- ===== K ===== --}}
                                <div class="col-md-3">

                                    <div class="card metric-card metric-primary border-0 shadow-sm">

                                        <div class="card-body">

                                            <div class="d-flex justify-content-between align-items-center">

                                                <div>

                                                    <h6 class="text-muted">
                                                        Nilai K
                                                    </h6>

                                                    <h3 class="fw-bold">
                                                        {{ session('k') }}
                                                    </h3>

                                                </div>

                                                <div class="metric-icon bg-primary bg-opacity-10 text-primary">
                                                    <i class="bi bi-diagram-3"></i>
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>



                                {{-- ===== TRAINING TIME ===== --}}
                                <div class="col-md-3">

                                    <div class="card metric-card metric-warning border-0 shadow-sm">

                                        <div class="card-body">

                                            <div class="d-flex justify-content-between align-items-center">

                                                <div>

                                                    <h6 class="text-muted">
                                                        Training Time
                                                    </h6>

                                                    <h3 class="fw-bold">
                                                        {{ $res['training_time'] ?? 0 }} s
                                                    </h3>

                                                </div>

                                                <div class="metric-icon bg-warning bg-opacity-10 text-warning">
                                                    <i class="bi bi-clock-history"></i>
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>



                                {{-- ===== TOTAL DATA ===== --}}
                                <div class="col-md-3">

                                    <div class="card metric-card metric-info border-0 shadow-sm">

                                        <div class="card-body">

                                            <div class="d-flex justify-content-between align-items-center">

                                                <div>

                                                    <h6 class="text-muted">
                                                        Total Data
                                                    </h6>

                                                    <h3 class="fw-bold">
                                                        {{ $res['preprocessing']['total_data'] ?? 0 }}
                                                    </h3>

                                                </div>

                                                <div class="metric-icon bg-info bg-opacity-10 text-info">
                                                    <i class="bi bi-database-fill"></i>
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>



                            <div class="row g-4">

                                {{-- ===== INFORMASI TRAINING ===== --}}
                                <div class="col-md-6">

                                    <div class="card border-0 shadow-sm">

                                        <div class="card-header bg-light fw-bold">
                                            Informasi Training
                                        </div>

                                        <div class="card-body p-0">

                                            <table class="table table-bordered mb-0">

                                                <tbody>

                                                    <tr>
                                                        <th width="40%">Total Data</th>
                                                        <td>
                                                            {{ $res['preprocessing']['total_data'] ?? 0 }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th>Data Latih</th>
                                                        <td>
                                                            {{ $res['preprocessing']['jumlah_train'] ?? 0 }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th>Data Uji</th>
                                                        <td>
                                                            {{ $res['preprocessing']['jumlah_test'] ?? 0 }}
                                                        </td>
                                                    </tr>

                                                </tbody>

                                            </table>

                                        </div>

                                    </div>

                                </div>



                                {{-- ===== PARAMETER MODEL ===== --}}
                                <div class="col-md-6">

                                    <div class="card border-0 shadow-sm">

                                        <div class="card-header bg-light fw-bold">
                                            Parameter Model
                                        </div>

                                        <div class="card-body p-0">

                                            <table class="table table-bordered mb-0">

                                                <tbody>

                                                    <tr>
                                                        <th width="40%">Nilai K</th>
                                                        <td>{{ session('k') }}</td>
                                                    </tr>

                                                    <tr>
                                                        <th>Data Latih</th>
                                                        <td>{{ session('train_split') }}%</td>
                                                    </tr>

                                                    <tr>
                                                        <th>Data Uji</th>
                                                        <td>{{ 100 - session('train_split') }}%</td>
                                                    </tr>

                                                </tbody>

                                            </table>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        {{-- ================= TAB VISUALISASI ================= --}}
                        <div class="tab-pane fade" id="tab-chart">

                            <h4 class="fw-bold text-center mb-2">
                                Visualisasi Data Klasifikasi
                            </h4>

                            <p class="text-muted text-center mb-4">
                                Visualisasi distribusi label aktual dan hasil prediksi model KNN.
                            </p>

                            <div class="row g-4">

                                <div class="col-md-6">

                                    <div class="card border-0 shadow-sm">

                                        <div class="card-header bg-light fw-bold">
                                            Distribusi Label Aktual
                                        </div>

                                        <div class="card-body">
                                            <canvas id="pieActual"></canvas>
                                        </div>

                                    </div>

                                </div>



                                <div class="col-md-6">

                                    <div class="card border-0 shadow-sm">

                                        <div class="card-header bg-light fw-bold">
                                            Distribusi Hasil Prediksi
                                        </div>

                                        <div class="card-body">
                                            <canvas id="piePredict"></canvas>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        {{-- ================= CONFUSION MATRIX ================= --}}
                        <div class="tab-pane fade" id="tab-cm">

                            <h4 class="fw-bold text-center mb-2">
                                Confusion Matrix
                            </h4>

                            <p class="text-muted text-center mb-4">
                                Perbandingan antara label aktual dan hasil prediksi model.
                            </p>

                            <div class="table-responsive">

                                <table class="table table-bordered text-center align-middle">

                                    <thead class="table-light">

                                        <tr>

                                            <th rowspan="2">
                                                Aktual \ Prediksi
                                            </th>

                                            <th colspan="{{ count($res['labels']) }}">
                                                Prediksi
                                            </th>

                                        </tr>

                                        <tr>

                                            @foreach(($res['labels'] ?? []) as $label)

                                                <th>{{ $label }}</th>

                                            @endforeach

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach(($res['confusion_matrix'] ?? []) as $i => $row)

                                        <tr>

                                            <th class="bg-light">
                                                {{ $res['labels'][$i] }}
                                            </th>

                                            @foreach($row as $j => $val)

                                            <td class="{{ $i == $j ? 'bg-success bg-opacity-25' : 'bg-danger bg-opacity-10' }}">
                                                <strong>{{ $val }}</strong>
                                            </td>

                                            @endforeach

                                        </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                            <div class="text-center mt-3">

                                <span class="badge bg-success">
                                    Prediksi Benar
                                </span>

                                <span class="badge bg-danger">
                                    Prediksi Salah
                                </span>

                            </div>

                        </div>



                        {{-- ================= REPORT ================= --}}
                        <div class="tab-pane fade" id="tab-report">

                            <h4 class="fw-bold text-center mb-2">
                                Classification Report
                            </h4>

                            <p class="text-muted text-center mb-4">
                                Ringkasan performa model untuk setiap kelas varietas.
                            </p>

                            <div class="table-responsive">

                                <table class="table table-bordered text-center align-middle">

                                    <thead class="table-light">

                                        <tr>

                                            <th>Kelas</th>
                                            <th>Precision</th>
                                            <th>Recall</th>
                                            <th>F1-Score</th>
                                            <th>Support</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach($report as $row)

                                        @php
                                            $isSummary = in_array(strtolower($row['kelas'] ?? ''), [
                                                'accuracy',
                                                'macro avg',
                                                'weighted avg'
                                            ])
                                        @endphp

                                        <tr class="{{ $isSummary ? 'bg-info bg-opacity-10 fw-bold' : '' }}">

                                            <td>{{ $row['kelas'] ?? '-' }}</td>
                                            <td>{{ number_format($row['precision'] ?? 0, 3) }}</td>
                                            <td>{{ number_format($row['recall'] ?? 0, 3) }}</td>
                                            <td>{{ number_format($row['f1'] ?? 0, 3) }}</td>
                                            <td>{{ $row['support'] ?? 0 }}</td>

                                        </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- ================= SIMPAN MODEL ================= --}}
            <div class="card border-0 shadow-sm mt-4">

                <div class="card-body">

                    <div class="row align-items-end g-3">

                        {{-- ===== INPUT NAMA MODEL ===== --}}
                        <div class="col-lg-5 col-md-12">

                            <form
                                action="{{ route('klasifikasi.save_model') }}"
                                method="POST"
                                id="formSimpanModel"
                            >
                                @csrf

                                <label class="fw-semibold mb-2">
                                    Nama Model
                                </label>

                                <input
                                    type="text"
                                    name="nama_model"
                                    class="form-control"
                                    placeholder="Contoh : Model KNN Akurasi Tinggi"
                                    value="Model_KNN_{{ date('Ymd_His') }}"
                                    required
                                >

                                {{-- ===== DATA HIDDEN ===== --}}
                                <input
                                    type="hidden"
                                    name="algoritma"
                                    value="KNN"
                                >

                                <input
                                    type="hidden"
                                    name="akurasi"
                                    value="{{ $res['accuracy'] * 100 }}"
                                >

                            </form>

                        </div>



                        {{-- ===== TOMBOL SIMPAN ===== --}}
                        <div class="col-lg-3 col-md-6">

                            <button
                                type="submit"
                                form="formSimpanModel"
                                class="btn btn-primary w-100 shadow-sm d-flex align-items-center justify-content-center gap-2"
                            >
                                <i class="bi bi-save"></i>
                                Simpan Model
                            </button>

                        </div>



                        {{-- ===== TOMBOL HAPUS ===== --}}
                        <div class="col-lg-3 col-md-6">

                            <form
                                action="{{ route('klasifikasi.clear_results') }}"
                                method="POST"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="btn btn-danger w-100 shadow-sm d-flex align-items-center justify-content-center gap-2"
                                    onclick="return confirm('Hapus hasil training saat ini?')"
                                >
                                    <i class="bi bi-trash"></i>
                                    Hapus Hasil
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

            @endif

        </div>

    </div>

</div>



{{-- ================= CHART ================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>

<script>

    Chart.register(ChartDataLabels);

    function updateSplit(val)
    {
        document.getElementById('trainVal').innerText = val + "%";
        document.getElementById('trainBadge').innerText = val;
        document.getElementById('testBadge').innerText = 100 - val;
    }

    @if(session('results'))

    document.addEventListener('DOMContentLoaded', function () {

        const results = @json($res['predictions'] ?? []);

        const actualCount = {};
        const predCount = {};

        results.forEach(r => {

            const actual = r.actual ?? '-';
            const pred = r.prediction ?? '-';

            actualCount[actual] =
                (actualCount[actual] || 0) + 1;

            predCount[pred] =
                (predCount[pred] || 0) + 1;

        });



        // ================= PIE ACTUAL =================

        new Chart(document.getElementById('pieActual'), {

            type: 'pie',

            data: {

                labels: Object.keys(actualCount),

                datasets: [{

                    data: Object.values(actualCount),

                    backgroundColor: [
                        '#0d6efd',
                        '#198754',
                        '#ffc107',
                        '#dc3545',
                        '#6f42c1'
                    ]

                }]

            },

            options: {

                responsive: true,

                plugins: {

                    legend: {
                        position: 'bottom'
                    },

                    datalabels: {

                        color: '#fff',

                        font: {
                            weight: 'bold',
                            size: 13
                        },

                        formatter: (value, ctx) => {

                            const data =
                                ctx.chart.data.datasets[0].data;

                            const total =
                                data.reduce((a,b)=>a+b,0);

                            return ((value / total) * 100).toFixed(1) + '%';

                        }

                    }

                }

            }

        });



        // ================= PIE PREDICT =================

        new Chart(document.getElementById('piePredict'), {

            type: 'pie',

            data: {

                labels: Object.keys(predCount),

                datasets: [{

                    data: Object.values(predCount),

                    backgroundColor: [
                        '#0d6efd',
                        '#198754',
                        '#ffc107',
                        '#dc3545',
                        '#6f42c1'
                    ]

                }]

            },

            options: {

                responsive: true,

                plugins: {

                    legend: {
                        position: 'bottom'
                    },

                    datalabels: {

                        color: '#fff',

                        font: {
                            weight: 'bold',
                            size: 13
                        },

                        formatter: (value, ctx) => {

                            const data =
                                ctx.chart.data.datasets[0].data;

                            const total =
                                data.reduce((a,b)=>a+b,0);

                            return ((value / total) * 100).toFixed(1) + '%';

                        }

                    }

                }

            }

        });

    });

    @endif

</script>

@endsection
