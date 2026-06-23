@extends('layouts.app')

@section('content')
<div class="container-fluid pb-5">

    {{-- HERO SECTION --}}
    <div class="p-4 rounded-4 mb-4 shadow-sm"
        style="background: linear-gradient(135deg, #4e73df, #1cc88a); color: white;">

        <div class="row align-items-center">
            <div class="col-lg-9">
                <h2 class="fw-bold mb-3">
                    Sistem Klasifikasi Varietas Kelapa Sawit
                    Menggunakan Metode KNN
                </h2>

                <p class="mb-0 opacity-75">
                    Dashboard menampilkan informasi dataset,
                    model machine learning, hasil klasifikasi,
                    serta evaluasi performa model KNN.
                </p>
            </div>

            <div class="col-lg-3 text-center mt-4 mt-lg-0">
                <i class="mdi mdi-chart-arc" style="font-size: 90px;"></i>
            </div>
        </div>
    </div>

    {{-- CARD STATISTIK --}}
    <div class="row g-4 mb-4">

        {{-- TOTAL DATASET --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Total Dataset</small>

                    <h2 class="fw-bold text-primary mt-2">
                        {{ $totalDataset }}
                    </h2>
                </div>
            </div>
        </div>

        {{-- TOTAL MODEL --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Total Model</small>

                    <h2 class="fw-bold text-success mt-2">
                        {{ $totalModel }}
                    </h2>
                </div>
            </div>
        </div>

        {{-- TOTAL KLASIFIKASI --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Total Klasifikasi</small>

                    <h2 class="fw-bold text-danger mt-2">
                        {{ $totalKlasifikasi }}
                    </h2>
                </div>
            </div>
        </div>

        {{-- AKURASI TERBAIK --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Akurasi Terbaik</small>

                    <h2 class="fw-bold text-warning mt-2">
                        {{ number_format($akurasiTerbaik, 2) }}%
                    </h2>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK --}}
    <div class="row g-4 mb-4">

        {{-- GRAFIK AKURASI --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">

                    <h5 class="fw-bold mb-4">
                        Grafik Akurasi Model KNN
                    </h5>

                    <canvas id="akurasiChart"></canvas>

                </div>
            </div>
        </div>

        {{-- DISTRIBUSI VARIETAS --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">

                    <h5 class="fw-bold mb-4">
                        Distribusi Varietas Dataset
                    </h5>

                    <canvas id="pieChart"></canvas>

                </div>
            </div>
        </div>
    </div>

    {{-- TABEL MODEL --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="fw-bold mb-4">
                Evaluasi Model KNN
            </h5>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Model</th>
                            <th width="20%">Akurasi</th>
                            <th width="25%">Waktu Training</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($models as $i => $m)
                            <tr>
                                <td class="text-center">
                                    {{ $i + 1 }}
                                </td>

                                <td>
                                    {{ $m->nama_model }}
                                </td>

                                <td class="text-center fw-bold text-success">
                                    {{ number_format($m->akurasi, 2) }}%
                                </td>

                                <td class="text-center">
                                    {{ $m->created_at->format('d M Y H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada model tersimpan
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


@push('scripts')
<script>
    // =========================
    // GRAFIK AKURASI KNN
    // =========================
    const akurasiChart = new Chart(
        document.getElementById('akurasiChart'),
        {
            type: 'bar',

            data: {
                labels: @json($labelK),

                datasets: [{
                    label: 'Akurasi (%)',
                    data: @json($dataAkurasi),
                    borderWidth: 1
                }]
            },

            options: {
                responsive: true,

                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        }
    );

    // =========================
    // PIE CHART VARIETAS
    // =========================
    const pieChart = new Chart(
        document.getElementById('pieChart'),
        {
            type: 'pie',

            data: {
                labels: @json($labelVarietas),

                datasets: [{
                    data: @json($dataVarietas)
                }]
            },

            options: {
                responsive: true
            }
        }
    );
</script>
@endpush
