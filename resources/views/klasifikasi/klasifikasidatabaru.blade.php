@extends('layouts.app')

@section('content')

<div class="container-fluid pb-5">

    {{-- ================= HEADER ================= --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <div class="d-flex align-items-center gap-3 mb-3">

                <div>

                    <h2 class="fw-bold mb-1">
                        Klasifikasi Data Baru
                    </h2>

                    <p class="text-muted mb-0">
                        Halaman ini digunakan untuk melakukan proses klasifikasi data baru
                        menggunakan model machine learning yang telah dilatih dan disimpan sebelumnya.
                        Pengguna dapat melakukan klasifikasi data secara manual maupun otomatis
                        menggunakan file Excel / CSV.
                    </p>

                </div>

            </div>

        </div>

    </div>



    {{-- ================= ALERT ================= --}}
    @if(session('success'))

        <div class="alert alert-success border-0 shadow-sm">
            {{ session('success') }}
        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger border-0 shadow-sm">
            {{ session('error') }}
        </div>

    @endif



    {{-- ================= MODEL ================= --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white fw-bold d-flex align-items-center gap-2">
            <i class="bi bi-cpu text-primary"></i>
            Konfigurasi Model Machine Learning
        </div>

        <div class="card-body">

            <div class="row g-4">

                {{-- NAMA --}}
                <div class="col-md-6">

                    <label class="fw-semibold mb-2">
                        Nama Klasifikasi
                    </label>

                    <input
                        type="text"
                        id="nama_klasifikasi"
                        class="form-control"
                        value="{{ session('nama_klasifikasi') }}"
                        placeholder="Contoh : Klasifikasi Sawit 2026"
                    >

                    <small class="text-muted">
                        Masukkan nama proses klasifikasi yang akan dilakukan.
                    </small>

                </div>



                {{-- MODEL --}}
                <div class="col-md-6">

                    <label class="fw-semibold mb-2">
                        Pilih Model
                    </label>

                    @if($models->count() > 0)

                        <select
                            id="model_file"
                            class="form-select"
                        >

                            @foreach($models as $model)

                                <option
                                    value="{{ $model->file_model }}"
                                    {{ session('model_file') == $model->file_model ? 'selected' : '' }}
                                >

                                    {{ $model->nama_model }}
                                    ({{ $model->algoritma }})
                                    - Akurasi
                                    {{ number_format($model->akurasi,2) }}%

                                </option>

                            @endforeach

                        </select>

                        <small class="text-muted">
                            Pilih model machine learning yang akan digunakan.
                        </small>

                    @else

                        <div class="alert alert-danger mb-0">
                            Belum tersedia model machine learning.
                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>



    {{-- ================= TAB MODE ================= --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body pb-0">

            <ul class="nav nav-pills custom-tabs mb-4" id="modeTab">

                {{-- MANUAL --}}
                <li class="nav-item">

                    <button
                        class="nav-link active"
                        id="manual-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#manualMode"
                        type="button"
                    >
                        <i class="bi bi-pencil-square me-2"></i>
                        Input Manual
                    </button>

                </li>



                {{-- UPLOAD --}}
                <li class="nav-item">

                    <button
                        class="nav-link"
                        id="upload-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#uploadMode"
                        type="button"
                    >
                        <i class="bi bi-file-earmark-arrow-up me-2"></i>
                        Upload Excel / CSV
                    </button>

                </li>

            </ul>



            <div class="tab-content">

                {{-- ================= MANUAL ================= --}}
                <div
                    class="tab-pane fade show active"
                    id="manualMode"
                >

                    <form
                        action="{{ route('klasifikasidatabaru.manual') }}"
                        method="POST"
                    >
                        @csrf

                        <input
                            type="hidden"
                            name="nama_klasifikasi"
                            id="manual_nama"
                        >

                        <input
                            type="hidden"
                            name="model_file"
                            id="manual_model"
                        >



                        <div class="card border-0 bg-light mb-4">

                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <div>

                                        <h5 class="fw-bold mb-1">
                                            Input Data Manual
                                        </h5>

                                        <p class="text-muted mb-0">
                                            Masukkan data baru yang akan diklasifikasikan.
                                        </p>

                                    </div>

                                    <button
                                        type="button"
                                        id="addRow"
                                        class="btn btn-success"
                                    >
                                        <i class="bi bi-plus-circle me-1"></i>
                                        Tambah Baris
                                    </button>

                                </div>



                                <div class="table-responsive">

                                    <table class="table table-bordered align-middle">

                                        <thead class="table-light text-center">

                                            <tr>

                                                <th width="60">No</th>
                                                <th>Produksi TBS</th>
                                                <th>Rendemen CPO</th>
                                                <th>Produksi Kernel</th>
                                                <th>Tandan Kosong</th>
                                                <th>Cangkang</th>
                                                <th>Serat</th>
                                                <th>Varietas</th>
                                                <th width="90">Aksi</th>

                                            </tr>

                                        </thead>

                                        <tbody id="input-rows">

                                            <tr>

                                                <td class="text-center row-number">
                                                    1
                                                </td>

                                                    <td>
                                                    <input type="number" step="0.01"
                                                            name="produksi_tbs[]"
                                                            class="form-control" required>
                                                    </td>

                                                    <td>
                                                        <input type="number" step="0.01"
                                                            name="rendeman_cpo[]"
                                                            class="form-control" required>
                                                    </td>

                                                    <td>
                                                        <input type="number" step="0.01"
                                                            name="produksi_kernel[]"
                                                            class="form-control" required>
                                                    </td>

                                                    <td>
                                                        <input type="number" step="0.01"
                                                            name="limbah_tandan_kosong[]"
                                                            class="form-control" required>
                                                    </td>

                                                    <td>
                                                        <input type="number" step="0.01"
                                                            name="limbah_cangkang[]"
                                                            class="form-control" required>
                                                    </td>

                                                    <td>
                                                        <input type="number" step="0.01"
                                                            name="limbah_serat[]"
                                                            class="form-control" required>
                                                    </td>

                                                    <td>
                                                        <input type="text"
                                                            name="varietas[]"
                                                            class="form-control"
                                                            required>
                                                    </td>

                                                <td class="text-center">

                                                    <button
                                                        type="button"
                                                        class="btn btn-danger btn-sm delete-row"
                                                    >
                                                        Hapus
                                                    </button>

                                                </td>

                                            </tr>

                                        </tbody>

                                    </table>

                                </div>



                                <div class="text-end mt-4">

                                    <button
                                        type="submit"
                                        class="btn btn-primary px-4"
                                    >
                                        <i class="bi bi-play-circle me-1"></i>
                                        Proses Klasifikasi
                                    </button>

                                </div>

                            </div>

                        </div>

                    </form>

                </div>



                {{-- ================= UPLOAD ================= --}}
                <div
                    class="tab-pane fade"
                    id="uploadMode"
                >

                    <form
                        action="{{ route('klasifikasidatabaru.upload') }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <input
                            type="hidden"
                            name="nama_klasifikasi"
                            id="upload_nama"
                        >

                        <input
                            type="hidden"
                            name="model_file"
                            id="upload_model"
                        >



                        <div class="card border-0 bg-light mb-4">

                            <div class="card-body text-center py-5">

                                <i class="bi bi-cloud-arrow-up-fill upload-icon"></i>

                                <h4 class="fw-bold mt-3">
                                    Upload File Dataset
                                </h4>

                                <p class="text-muted mb-4">

                                    Upload dataset dalam format
                                    <strong>.xlsx</strong>,
                                    <strong>.xls</strong>,
                                    atau
                                    <strong>.csv</strong>

                                </p>



                                <div class="col-md-6 mx-auto mb-4">

                                    <input
                                        type="file"
                                        name="file_dataset"
                                        class="form-control"
                                        accept=".xlsx,.xls,.csv"
                                        required
                                    >

                                </div>



                                <div class="alert alert-info text-start col-md-7 mx-auto border-0">

                                    <div class="fw-bold mb-2">
                                        Format Kolom Dataset
                                    </div>

                                    <ul class="mb-0">

                                        <li>produksi_tbs</li>
                                        <li>rendeman_cpo</li>
                                        <li>produksi_kernel</li>
                                        <li>limbah_tandan_kosong</li>
                                        <li>limbah_cangkang</li>
                                        <li>limbah_serat</li>
                                        <li>varietas</li>

                                    </ul>

                                </div>



                                <button
                                    type="submit"
                                    class="btn btn-primary px-4"
                                >
                                    <i class="bi bi-upload me-1"></i>
                                    Upload dan Klasifikasi
                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>



    {{-- ================= HASIL ================= --}}
    @if(session('hasil_klasifikasi'))

    @php
        $hasil = session('hasil_klasifikasi');
        $modelInfo = session('model_info');

        $sample = $hasil[0]['probabilitas'] ?? [];
        $labels = array_keys($sample);
    @endphp

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white fw-bold d-flex align-items-center gap-2">
            <i class="bi bi-bar-chart-line text-primary"></i>
            Hasil Klasifikasi
        </div>

        <div class="card-body">

            {{-- ================= INFO CARD ================= --}}
            <div class="row g-4 mb-4">

                <div class="col-md-4">

                    <div class="card shadow-sm p-3 metric-card">

                        <div>
                            <span class="badge bg-success">
                                Akurasi
                            </span>
                        </div>

                        <h2 class="fw-bold mt-2">
                            {{ number_format($modelInfo['akurasi'], 2) }}%
                        </h2>

                        <p class="text-muted mb-0">
                            Akurasi Model
                        </p>

                    </div>

                </div>



                <div class="col-md-4">

                    <div class="card shadow-sm p-3 metric-card">

                        <div>
                            <span class="badge bg-primary">
                                Model
                            </span>
                        </div>

                        <h5 class="fw-bold mt-2">
                            {{ $modelInfo['nama_model'] }}
                        </h5>

                        <p class="text-muted mb-0">
                            {{ $modelInfo['algoritma'] }}
                        </p>

                    </div>

                </div>



                <div class="col-md-4">

                    <div class="card shadow-sm p-3 metric-card">

                        <div>
                            <span class="badge bg-warning text-dark">
                                Performance
                            </span>
                        </div>

                        <h4 class="fw-bold mt-2">
                            {{ $modelInfo['execution_time'] }}s
                        </h4>

                        <p class="text-muted mb-0">
                            Waktu Eksekusi
                        </p>

                    </div>

                </div>

            </div>



            {{-- ================= TAB HASIL ================= --}}
            <ul class="nav nav-tabs" id="hasilTab" role="tablist">

                <li class="nav-item">
                    <button
                        class="nav-link active"
                        data-bs-toggle="tab"
                        data-bs-target="#probabilitas"
                        type="button"
                    >
                        % Probabilitas
                    </button>
                </li>

                <li class="nav-item">
                    <button
                        class="nav-link"
                        data-bs-toggle="tab"
                        data-bs-target="#result"
                        type="button"
                    >
                        ✔ Result
                    </button>
                </li>

            </ul>



            <div class="tab-content border border-top-0 p-4 bg-white rounded-bottom">

                {{-- ================= PROBABILITAS ================= --}}
                <div
                    class="tab-pane fade show active"
                    id="probabilitas"
                >

                    <h5 class="fw-bold mb-3">
                        Probabilitas Prediksi per Data (%)
                    </h5>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped align-middle">

                            <thead class="table-dark text-center">

                                <tr>

                                    <th>Data</th>

                                    @foreach($labels as $lbl)

                                        <th width="250">
                                            {{ ucfirst($lbl) }}
                                        </th>

                                    @endforeach

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($hasil as $i => $item)

                                <tr class="text-center">

                                    <td>
                                        <span class="badge bg-primary">
                                            Data {{ $i + 1 }}
                                        </span>
                                    </td>

                                    @foreach($labels as $lbl)

                                        @php
                                            $p = $item['probabilitas'][$lbl] ?? 0;
                                        @endphp

                                        <td>

                                            <div class="d-flex align-items-center gap-2">

                                                <div class="progress flex-grow-1" style="height: 12px;">

                                                    <div
                                                        class="progress-bar
                                                            @if($p >= 70) bg-success
                                                            @elseif($p >= 40) bg-primary
                                                            @elseif($p >= 20) bg-warning
                                                            @else bg-danger
                                                            @endif"
                                                        style="width: {{ $p }}%;"
                                                    ></div>

                                                </div>

                                                <span class="fw-bold" style="width:55px;">
                                                    {{ number_format($p,1) }}%
                                                </span>

                                            </div>

                                        </td>

                                    @endforeach

                                </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>



                {{-- ================= RESULT ================= --}}
                <div
                    class="tab-pane fade"
                    id="result"
                >

                    <h5 class="fw-bold mb-3">
                        Hasil Klasifikasi
                    </h5>

                    <div class="table-responsive">

                        <table class="table table-hover table-bordered align-middle">

                            <thead class="table-success text-center">

                                <tr>

                                    <th>No</th>
                                    <th>Produksi TBS</th>
                                    <th>Rendemen CPO</th>
                                    <th>Produksi Kernel</th>
                                    <th>Tandan Kosong</th>
                                    <th>Cangkang</th>
                                    <th>Serat</th>
                                    <th>Varietas</th>
                                    <th>Hasil Prediksi</th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($hasil as $row)

                                <tr class="text-center">

                                    <td>{{ $row['no'] }}</td>

                                        <td>{{ $row['input']['produksi_tbs'] }}</td>
                                        <td>{{ $row['input']['rendeman_cpo'] }}</td>
                                        <td>{{ $row['input']['produksi_kernel'] }}</td>
                                        <td>{{ $row['input']['limbah_tandan_kosong'] }}</td>
                                        <td>{{ $row['input']['limbah_cangkang'] }}</td>
                                        <td>{{ $row['input']['limbah_serat'] }}</td>
                                        <td>{{ $row['input']['varietas'] }}</td>

                                    <td>

                                        <span class="badge bg-success px-3 py-2">
                                            {{ $row['hasil'] }}
                                        </span>

                                    </td>

                                </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>



            {{-- ================= BUTTON ================= --}}
            <div class="mt-4 d-flex justify-content-end gap-3">

                {{-- HAPUS --}}
                <form
                    action="{{ route('klasifikasidatabaru.clear') }}"
                    method="POST"
                >
                    @csrf

                    <button
                        type="submit"
                        class="btn btn-danger"
                    >
                        <i class="bi bi-trash me-1"></i>
                        Hapus Hasil
                    </button>

                </form>



                {{-- SIMPAN --}}
                <form
                    action="{{ route('klasifikasidatabaru.save') }}"
                    method="POST"
                >
                    @csrf

                    <input
                        type="hidden"
                        name="nama_klasifikasi"
                        value="{{ session('nama_klasifikasi') }}"
                    >

                    <input
                        type="hidden"
                        name="model"
                        value="{{ session('model_file') }}"
                    >

                    <input
                        type="hidden"
                        name="data"
                        value="{{ json_encode(session('hasil_klasifikasi')) }}"
                    >

                    <button
                        type="submit"
                        class="btn btn-success"
                    >
                        <i class="bi bi-save me-1"></i>
                        Simpan Hasil
                    </button>

                </form>

            </div>

        </div>

    </div>

    @endif

</div>



{{-- ================= STYLE ================= --}}
<style>

.custom-tabs{
    gap:12px;
}

.custom-tabs .nav-link{
    border-radius:12px;
    padding:12px 24px;
    font-weight:600;
    color:#0d6efd;
    border:1px solid #dee2e6;
    transition:.2s ease;
}

.custom-tabs .nav-link.active{
    background:linear-gradient(135deg,#0d6efd,#3b82f6);
    border-color:#0d6efd;
    color:#fff;
    box-shadow:0 8px 18px rgba(13,110,253,.25);
}

.custom-tabs .nav-link:hover{
    transform:translateY(-1px);
}

.upload-icon{
    font-size:80px;
    color:#0d6efd;
}

.metric-card{
    border-radius:14px;
    transition:.25s ease;
}

.metric-card:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 24px rgba(0,0,0,.12);
}

.table th,
.table td{
    vertical-align:middle;
}

.progress{
    border-radius:20px;
}

.progress-bar{
    border-radius:20px;
}

</style>



{{-- ================= SCRIPT ================= --}}
<script>

    // ================= SYNC DATA =================
    function syncFormData(){

        let nama =
            document.getElementById('nama_klasifikasi').value;

        let model =
            document.getElementById('model_file').value;

        document.getElementById('manual_nama').value = nama;
        document.getElementById('upload_nama').value = nama;

        document.getElementById('manual_model').value = model;
        document.getElementById('upload_model').value = model;

    }

    document.getElementById('nama_klasifikasi')
        .addEventListener('input', syncFormData);

    document.getElementById('model_file')
        .addEventListener('change', syncFormData);

    syncFormData();



    // ================= TAMBAH ROW =================
    document.getElementById('addRow')
        .addEventListener('click', function () {

            let tbody =
                document.getElementById('input-rows');

            let newRow =
                tbody.rows[0].cloneNode(true);

            newRow.querySelectorAll('input')
                .forEach(input => {

                    input.value = '';

                });

            tbody.appendChild(newRow);

            resetRowNumbers();

        });



    // ================= DELETE ROW =================
    document.getElementById('input-rows')
        .addEventListener('click', function(e){

            if(e.target.closest('.delete-row')){

                let rows =
                    document.querySelectorAll('#input-rows tr');

                if(rows.length > 1){

                    e.target.closest('tr').remove();

                    resetRowNumbers();

                }

            }

        });



    // ================= RESET NOMOR =================
    function resetRowNumbers(){

        document.querySelectorAll('#input-rows tr')
            .forEach((tr, i) => {

                tr.querySelector('.row-number')
                    .textContent = i + 1;

            });

    }

</script>

@endsection
