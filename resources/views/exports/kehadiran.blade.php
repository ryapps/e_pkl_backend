<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th, table td {
            padding: 6px;
            border: 1px solid #000;
            text-align: left;
        }

        table th {
            background: #f0f0f0;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>{{ $title }}</h2>

    <table>
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Masuk</th>
                <th>Istirahat</th>
                <th>Pulang</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $row)
            <tr>
                <td>{{ $row['Nomor'] }}</td>
                <td>{{ $row['Nama'] }}</td>
                <td>{{ $row['Tanggal'] }}</td>
                <td>{{ $row['Masuk'] }}</td>
                <td>{{ $row['Pulang'] }}</td>
                <td>{{ $row['Istirahat'] }}</td>
                <td>{{ $row['Status'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>



