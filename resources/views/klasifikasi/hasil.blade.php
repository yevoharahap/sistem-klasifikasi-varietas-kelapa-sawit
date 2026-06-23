@extends('layouts.app')

@section('content')

<div class="container-fluid pb-5">

    <div class="card shadow-sm border-0">

        {{-- ===================================================== --}}
        {{-- HEADER --}}
        {{-- ===================================================== --}}
        <div class="card-body border-bottom">

            <div class="row align-items-center">

                {{-- ===== JUDUL ===== --}}
                <div class="col-md-8">

                    <h3 class="fw-bold text-dark mb-2">
                        Hasil Klasifikasi Varietas Kelapa Sawit
                    </h3>

                    <p class="text-muted mb-0">

                        Halaman ini menampilkan seluruh riwayat hasil
                        klasifikasi varietas kelapa sawit yang telah
                        disimpan menggunakan model machine learning.

                        Informasi yang ditampilkan meliputi:

                    </p>

                    <ul class="text-muted mt-2 mb-0">

                        <li>
                            Nama klasifikasi
                        </li>

                        <li>
                            Model machine learning yang digunakan
                        </li>

                        <li>
                            Ringkasan hasil klasifikasi
                        </li>

                        <li>
                            Total data rekomendasi dan tidak disarankan
                        </li>

                        <li>
                            Detail seluruh data klasifikasi
                        </li>

                        <li>
                            Cetak laporan hasil klasifikasi ke PDF
                        </li>

                    </ul>

                </div>



                {{-- ===== BUTTON ===== --}}
                <div class="col-md-4 text-end mt-3 mt-md-0">

                    <a
                        href="{{ route('klasifikasidatabaru.index') }}"
                        class="btn btn-primary px-4 shadow-sm"
                    >
                        Klasifikasi Baru
                    </a>

                </div>

            </div>

        </div>



        {{-- ===================================================== --}}
        {{-- ALERT --}}
        {{-- ===================================================== --}}
        @if(session('success'))

            <div class="px-4 pt-4">

                <div class="alert alert-success mb-0">

                    {{ session('success') }}

                </div>

            </div>

        @endif



        {{-- ===================================================== --}}
        {{-- BODY --}}
        {{-- ===================================================== --}}
        <div class="card-body">

            @if($hasil->count() > 0)

            <div class="table-responsive">

                <table
                    class="table table-bordered table-hover align-middle"
                >

                    {{-- ===================================================== --}}
                    {{-- HEADER TABLE --}}
                    {{-- ===================================================== --}}
                    <thead
                        class="table-light text-center align-middle"
                    >

                        <tr>

                            <th width="60">
                                No
                            </th>

                            <th>
                                Nama Klasifikasi
                            </th>

                            <th width="220">
                                Model
                            </th>

                            <th width="180">
                                Total Data
                            </th>

                            <th width="200">
                                Ringkasan Hasil
                            </th>

                            <th width="180">
                                Waktu
                            </th>

                            <th width="250">
                                Aksi
                            </th>

                        </tr>

                    </thead>



                    {{-- ===================================================== --}}
                    {{-- BODY TABLE --}}
                    {{-- ===================================================== --}}
                    <tbody>

                    @foreach($hasil as $i => $res)

                        <tr>

                            {{-- ===== NOMOR ===== --}}
                            <td class="text-center fw-semibold">

                                {{ $i + 1 }}

                            </td>



                            {{-- ===== NAMA ===== --}}
                            <td>

                                <div class="fw-bold text-dark">

                                    {{ $res->nama_klasifikasi }}

                                </div>

                                <small class="text-muted">

                                    ID :
                                    {{ $res->id }}

                                </small>

                            </td>



                            {{-- ===== MODEL ===== --}}
                            <td class="text-center">

                                <span
                                    class="badge bg-info text-dark px-3 py-2"
                                >

                                    {{ $res->model }}

                                </span>

                            </td>



                            {{-- ===== TOTAL DATA ===== --}}
                            <td>

                                <div
                                    class="d-flex flex-column gap-2"
                                >

                                    <div
                                        class="border rounded p-2 bg-light"
                                    >

                                        <small class="text-muted d-block">
                                            Total Data
                                        </small>

                                        <strong>

                                            {{ $res->total_data ?? 0 }}

                                        </strong>

                                    </div>

                                </div>

                            </td>



                            {{-- ===== RINGKASAN ===== --}}
                            <td>

                                <div class="d-grid gap-2">

                                    {{-- Rekomendasi --}}
                                    <div
                                        class="border rounded p-2 bg-success bg-opacity-10"
                                    >

                                        <small
                                            class="text-success fw-semibold d-block"
                                        >
                                            Rekomendasi
                                        </small>

                                        <strong class="text-success">

                                            {{ $res->total_rekomendasi ?? 0 }}

                                        </strong>

                                    </div>



                                    {{-- Tidak Disarankan --}}
                                    <div
                                        class="border rounded p-2 bg-danger bg-opacity-10"
                                    >

                                        <small
                                            class="text-danger fw-semibold d-block"
                                        >
                                            Tidak Disarankan
                                        </small>

                                        <strong class="text-danger">

                                            {{ $res->total_tidak_disarankan ?? 0 }}

                                        </strong>

                                    </div>

                                </div>

                            </td>



                            {{-- ===== WAKTU ===== --}}
                            <td class="text-center">

                                <div class="fw-semibold">

                                    {{ $res->created_at->format('d M Y') }}

                                </div>

                                <small class="text-muted">

                                    {{ $res->created_at->format('H:i') }}

                                </small>

                            </td>



                            {{-- ===== AKSI ===== --}}
                            <td class="text-center">

                                <div
                                    class="d-flex justify-content-center gap-2 flex-wrap"
                                >

                                    {{-- DETAIL --}}
                                    <a
                                        href="{{ route('hasil.show', $res->id) }}"
                                        class="btn btn-outline-primary btn-sm"
                                    >
                                        Detail
                                    </a>



                                    {{-- PDF --}}
                                    <a
                                        href="{{ route('hasil.pdf', $res->id) }}"
                                        target="_blank"
                                        class="btn btn-outline-success btn-sm"
                                    >
                                        PDF
                                    </a>



                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('hasil.destroy', $res->id) }}"
                                        method="POST"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Hapus hasil klasifikasi ini?')"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

            @else

                {{-- ===================================================== --}}
                {{-- EMPTY --}}
                {{-- ===================================================== --}}
                <div class="alert alert-warning text-center mb-0">

                    Tidak ada hasil klasifikasi yang tersimpan.

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
