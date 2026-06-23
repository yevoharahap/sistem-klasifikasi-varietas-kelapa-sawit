<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>
        Hasil Klasifikasi
    </title>

    <style>

        body {
            font-family: Arial, sans-serif;
            font-size: 9px;
        }

        h2, h4 {

            margin-bottom: 5px;

        }

        table {

            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;

        }

        th,
        td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
        }

        table {
            table-layout: fixed;
            word-wrap: break-word;
        }

        th {

            background: #f2f2f2;

        }

        .text-left {

            text-align: left;

        }

        .badge-rek {

            color: green;
            font-weight: bold;

        }

        .badge-tidak {

            color: red;
            font-weight: bold;

        }

    </style>

</head>

<body>

    <h2>
        Hasil Klasifikasi Varietas Kelapa Sawit
    </h2>

    <p>
        <strong>Nama Klasifikasi :</strong>
        {{ $data->nama_klasifikasi }}
    </p>

    <p>
        <strong>Model :</strong>
        {{ $data->model }}
    </p>

    <p>
        <strong>Tanggal Cetak :</strong>
        {{ now()->format('d-m-Y H:i:s') }}
    </p>

    <p>
    <strong>Total Data :</strong>
    {{ $data->total_data }}
    </p>

    <p>
        <strong>Total Rekomendasi :</strong>
        {{ $data->total_rekomendasi }}
    </p>

    <p>
        <strong>Total Tidak Disarankan :</strong>
        {{ $data->total_tidak_disarankan }}
    </p>


    @php

        $inputs = json_decode($data->input_data, true) ?: [];

        $kelas = json_decode($data->kelas, true) ?: [];

        $probs = json_decode($data->probabilitas, true) ?: [];

    @endphp


    <h4>
        Detail Hasil Klasifikasi
    </h4>

    <table>

        <thead>

            <tr>

                <th>No</th>

                <th>Varietas</th>

                <th>Produksi TBS</th>

                <th>Rendemen CPO</th>

                <th>Produksi Kernel</th>

                <th>Tandan Kosong</th>

                <th>Cangkang</th>

                <th>Serat</th>

                <th>Hasil Prediksi</th>

            </tr>

        </thead>

        <tbody>

            @foreach($inputs as $i => $inp)

        <tr>

            <td>{{ $i + 1 }}</td>

            <td>
                {{ $inp['varietas'] ?? '-' }}
            </td>

            <td>
                {{ $inp['produksi_tbs'] ?? '-' }}
            </td>

            <td>
                {{ $inp['rendeman_cpo'] ?? '-' }}
            </td>

            <td>
                {{ $inp['produksi_kernel'] ?? '-' }}
            </td>

            <td>
                {{ $inp['limbah_tandan_kosong'] ?? '-' }}
            </td>

            <td>
                {{ $inp['limbah_cangkang'] ?? '-' }}
            </td>

            <td>
                {{ $inp['limbah_serat'] ?? '-' }}
            </td>

            <td>

                @if(strtolower($kelas[$i] ?? '') == 'rekomendasi')

                    <span class="badge-rek">

                        Rekomendasi

                    </span>

                @else

                    <span class="badge-tidak">

                        Tidak Disarankan

                    </span>

                @endif

            </td>

        </tr>

            @endforeach

        </tbody>

    </table>



    <h4>
        Probabilitas Klasifikasi
    </h4>

    <table>

        <thead>

            <tr>

                <th>No</th>

                <th>Rekomendasi</th>

                <th>Tidak Rekomendasi</th>

            </tr>

        </thead>

        <tbody>

        @foreach($probs as $i => $p)

        @php

            // ===============================
            // PROBABILITAS REKOMENDASI
            // ===============================
            $probRekomendasi = (float) ($p['Rekomendasi'] ?? 0);

            // ===============================
            // HITUNG TIDAK REKOMENDASI
            // ===============================
            $probRekomendasi =
                (float) ($p['Rekomendasi'] ?? 0);

            $probTidak =
                (float) ($p['Tidak Disarankan'] ?? 0);

        @endphp

        <tr>

            <td>
                {{ $i + 1 }}
            </td>

            <td>
                {{ number_format($probRekomendasi, 2) }}%
            </td>

            <td>
                {{ number_format($probTidak, 2) }}%
            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

</body>

</html>
