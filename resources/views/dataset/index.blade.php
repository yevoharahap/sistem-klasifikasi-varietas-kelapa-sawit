@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">

        {{-- ================= JUDUL ================= --}}
        <h3 class="fw-bold mb-1 text-dark">
        Dataset Kelapa Sawit
        </h3>

        <p class="text-muted" style="font-size: 14px; line-height: 1.6;">
          Halaman ini menampilkan seluruh dataset produksi kelapa sawit yang digunakan
          sebagai data pelatihan dalam proses klasifikasi menggunakan metode
          <strong>K-Nearest Neighbors (KNN)</strong>.
          Dataset ini berisi beberapa parameter produksi dan limbah yang dihasilkan
          oleh masing-masing varietas kelapa sawit.
          Anda dapat menambah data baru, mengimpor dataset dari file CSV atau Excel,
          serta mengelola setiap entri data secara langsung.
        </p>


        {{-- ============ NOTIFIKASI SUKSES ============ --}}
        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
            @endif

            @if(session('failures'))
            <div class="alert alert-warning">
                <strong>Detail Error:</strong>
                <ul>
                    @foreach(session('failures') as $failure)
                        <li>
                            Baris {{ $failure->row() }} :
                            {{ implode(', ', $failure->errors()) }}
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif


        {{-- ================= TOMBOL AKSI ================= --}}
        <div class="mb-3 d-flex flex-wrap gap-2">

          <a href="{{ route('dataset.create') }}" class="btn btn-primary btn-sm">
            Tambah Data
          </a>

          <button type="button"
                  class="btn btn-success btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#importModal">
            Import Excel / CSV
          </button>

          <form action="{{ route('dataset.destroyAll') }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin menghapus seluruh dataset?')">
            @csrf
            @method('DELETE')

            <button class="btn btn-danger btn-sm">
              Hapus Semua
            </button>

          </form>

        </div>


        {{-- ================= TABEL DATASET ================= --}}
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle" style="font-size: 14px;">
            <thead class="table-light">

              <tr class="text-center">
                <th>No</th>
                <th>Varietas</th>
                <th>Produksi TBS</th>
                <th>Rendemen CPO</th>
                <th>Produksi Kernel</th>
                <th>Limbah Tandan Kosong</th>
                <th>Limbah Cangkang</th>
                <th>Limbah Serat</th>
                <th>Label</th>
                <th>Aksi</th>
              </tr>

            </thead>

            <tbody>

              @forelse ($datasets as $item)

              <tr class="text-center">

                <td>{{ $loop->iteration + (($datasets->currentPage() - 1) * $datasets->perPage()) }}</td>

                <td><strong>{{ $item->varietas }}</strong></td>

                <td>{{ number_format($item->produksi_tbs,2) }}</td>

                <td>{{ number_format($item->rendeman_cpo,2) }}</td>

                <td>{{ number_format($item->produksi_kernel,2) }}</td>

                <td>{{ number_format($item->limbah_tandan_kosong,2) }}</td>

                <td>{{ number_format($item->limbah_cangkang,2) }}</td>

                <td>{{ number_format($item->limbah_serat,2) }}</td>

                <td>
                  <span class="badge bg-success">
                    {{ $item->label }}
                  </span>
                </td>

                <td>

                  <a href="{{ route('dataset.edit', $item->id) }}"
                     class="btn btn-warning btn-sm">
                    Edit
                  </a>


                  <form action="{{ route('dataset.destroy', $item->id) }}"
                        method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Yakin hapus data ini?')">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">
                      Hapus
                    </button>

                  </form>

                </td>

              </tr>

              @empty

              <tr>
                <td colspan="10" class="text-center text-muted py-3">
                  Dataset kelapa sawit belum tersedia
                </td>
              </tr>

              @endforelse

            </tbody>

          </table>
        </div>


        {{-- PAGINATION --}}
        @if($datasets->hasPages())

        <div class="d-flex justify-content-between align-items-center mt-4">

          <div class="text-muted small">
            Menampilkan {{ $datasets->firstItem() }} - {{ $datasets->lastItem() }}
            dari {{ $datasets->total() }} data
            (Halaman {{ $datasets->currentPage() }} dari {{ $datasets->lastPage() }})
          </div>

          <nav>
            <ul class="pagination mb-0">

              @if ($datasets->onFirstPage())
                <li class="page-item disabled"><span class="page-link">Previous</span></li>
              @else
                <li class="page-item"><a class="page-link" href="{{ $datasets->previousPageUrl() }}">Previous</a></li>
              @endif

              @php
                $start = max(1, $datasets->currentPage() - 2);
                $end = min($datasets->lastPage(), $datasets->currentPage() + 2);
              @endphp

              @for($i = $start; $i <= $end; $i++)
                @if($i == $datasets->currentPage())
                  <li class="page-item active"><span class="page-link">{{ $i }}</span></li>
                @else
                  <li class="page-item"><a class="page-link" href="{{ $datasets->url($i) }}">{{ $i }}</a></li>
                @endif
              @endfor

              @if ($datasets->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $datasets->nextPageUrl() }}">Next</a></li>
              @else
                <li class="page-item disabled"><span class="page-link">Next</span></li>
              @endif

            </ul>
          </nav>

        </div>

        @endif


      </div>
    </div>
  </div>
</div>


{{-- ================= MODAL IMPORT DATASET ================= --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered modal-md">

    <div class="modal-content border-0 shadow-lg rounded-4">

      <form action="{{ route('dataset.import') }}"
            method="POST"
            enctype="multipart/form-data">

        @csrf

        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title fw-bold fs-4">
            <i class="mdi mdi-file-import text-primary me-1"></i>
            Import Dataset Sawit
          </h5>

          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>


        <div class="modal-body px-4">

          <p class="text-muted small mb-3">
            Unggah file CSV atau Excel yang berisi dataset produksi kelapa sawit.
            Pastikan format kolom sesuai dengan standar agar proses import berjalan lancar.
          </p>

          <div class="mb-3">
            <label class="form-label fw-semibold">Pilih File (.xlsx / .csv)</label>

            <input type="file"
                   name="file"
                   class="form-control form-control-lg"
                   accept=".xlsx,.csv"
                   required>

          </div>

          <div class="alert alert-light border shadow-sm small rounded-3 mb-0">

            <strong>Format Kolom Dataset:</strong>

            <div class="mt-1">
                <code>varietas</code> |
                <code>produksi_tbs</code> |
                <code>rendeman_cpo_ton</code> |
                <code>produksi_kernel</code> |
                <code>limbah_tandan_kosong</code> |
                <code>limbah_cangkang</code> |
                <code>limbah_serat</code> |
                <code>label</code>
            </div>

          </div>

        </div>


        <div class="modal-footer border-0 px-4 pb-4">

          <button type="button"
                  class="btn btn-light btn-lg px-4"
                  data-bs-dismiss="modal">
            <i class="mdi mdi-close"></i> Batal
          </button>

          <button type="submit"
                  class="btn btn-success btn-lg px-4">
            <i class="mdi mdi-file-check"></i> Import Data
          </button>

        </div>

      </form>

    </div>

  </div>

</div>

@endsection
