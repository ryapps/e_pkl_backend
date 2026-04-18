<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Laporan Surat' }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        table th {
            background: #f1f1f1;
            font-weight: bold;
        }

        table th,
        table td {
            border: 1px solid #333;
            padding: 6px 8px;
            text-align: left;
        }

        .small {
            font-size: 10px;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="title">
        {{ $title ?? 'Laporan Surat' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Peserta</th>
                <th>Jurusan</th>
                <th>No Surat</th>
                <th>Selesai Magang</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($data as $row)
                <tr>
                    <td>{{ $row['number'] }}</td>
                    <td>{{ $row['nama'] }}</td>
                    <td>{{ $row['jurusan'] }}</td>
                    <td>{{ $row['nomor_surat'] }}</td>
                    <td>{{ $row['selesai_magang'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
