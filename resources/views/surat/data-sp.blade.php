<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Export Data Surat Peringatan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
        }

        h3 {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f1f1f1;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h3>Daftar Surat Peringatan Cabang</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Sekolah</th>
                <th>Keterangan SP</th>
                <th>Status SP</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ $row['number'] }}</td>
                    <td>{{ $row['nama'] }}</td>
                    <td>{{ $row['sekolah'] }}</td>
                    <td>{{ $row['keterangan_sp'] }}</td>
                    <td>{{ $row['status_sp'] }}</td>
                    <td>{{ $row['tanggal'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
