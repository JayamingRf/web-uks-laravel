
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Obat UKS</title>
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
            text-align: center;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #eee;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA OBAT UKS</h2>
    <p>Data Persediaan Obat</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Tanggal Kedaluwarsa</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($obatList as $index => $obat)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $obat->nama_obat }}</td>
                    <td>{{ $obat->kategori }}</td>
                    <td>{{ $obat->jumlah_stok }}</td>
                    <td>{{ $obat->satuan }}</td>
                    <td>
                        {{ $obat->tanggal_kadaluarsa
                            ? \Carbon\Carbon::parse($obat->tanggal_kadaluarsa)->format('d-m-Y')
                            : '-' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p style="text-align: right; margin-top: 30px;">
        Dicetak oleh: {{ $dicetakOleh }}<br>
        Tanggal: {{ $tanggalCetak->format('d-m-Y') }}
    </p>

</body>
</html>
