
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kunjungan UKS</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #eee;
            text-align: center;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <h2>LAPORAN DATA KUNJUNGAN UKS</h2>

    <p>
        Tanggal Cetak: {{ $tanggalCetak->format('d-m-Y H:i') }}<br>
        Dicetak oleh: {{ $dicetakOleh }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Keluhan</th>
                <th>Obat</th>
                <th>Jumlah Obat</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($kunjunganList as $index => $kunjungan)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td>
                        {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d-m-Y') }}
                    </td>

                    <td>{{ $kunjungan->siswa->nama ?? '-' }}</td>

                    <td>{{ $kunjungan->keluhan }}</td>

                    <td>{{ $kunjungan->obat->nama_obat ?? '-' }}</td>

                    <td class="center">{{ $kunjungan->jumlah_obat }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Belum ada data kunjungan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <strong>Total Obat Keluar: {{ $totalObatKeluar }}</strong>
    </div>

</body>
</html>
