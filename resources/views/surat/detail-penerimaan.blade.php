<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Penerimaan Peserta Magang</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            color: #000;
            line-height: 1.6;
        }

        .container {
            width: 100%;
            /* padding: 20px 30px; */
            box-sizing: border-box;
        }

        .header {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }

        .header-logo {
            display: table-cell;
            width: 90px;
            vertical-align: middle;
        }

        .header-logo img {
            width: 150px;
        }

        .header-text {
            display: table-cell;
            text-align: center;
            vertical-align: middle;
        }

        .header-text h1 {
            margin: 0;
            font-size: 20pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .header-text p {
            margin: 2px 0;
            font-size: 11pt;
        }

        .line {
            width: 97%;
            position: center;
            border-top: 5px solid #000;
            margin: 40px 0 5px;
            margin-left: 10px;
            margin-right: 30px;
        }

        .line-thin {
            width: 97%;
            border-top: 2px solid #000;
            margin-bottom: 10px;
            margin-left: 10px;
            margin-right: 30px;
        }

        .content {
            margin-top: 20px;
        }

        .meta {
            margin-bottom: 20px;
        }

        .meta table td {
            padding: 2px 5px;
            vertical-align: top;
        }

        .title {
            font-weight: bold;
        }

        .data table td {
            padding: 3px 5px;
        }

        .footer {
            margin-top: 40px;
            width: 100%;
        }

        .signature {
            float: right;
            text-align: center;
        }

        .signature p {
            margin: 0;
        }

        .clear {
            clear: both;
        }
    </style>
</head>

<body>
    <div class="container">

        {{-- HEADER --}}
        <div class="header">
            <div class="header-logo">
                <img src="{{ $logo }}" alt="Logo">
            </div>
            <div class="header-text">
                {{-- <h1>PT HUMMA TECHNOLOGI INDONESIA</h1> --}}
                <h1>{{ $perusahaan }}</h1>
                {{-- <p>Perum. Permata Regency 1 Blok 10 No. 28 Kec. Karangploso, Kab. Malang, Jawa Timur</p> --}}
                <p>{{ $alamat_perusahaan }}, {{ $kecamatan }}, {{ $kota }}, {{ $provinsi }}, {{ $telepon }}</p>
                {{-- <p>Email: info_humma@gmail.com | www.hummatech.com | Telp. 062851767785</p> --}}
                <p>Email: {{ $email_perusahaan }} | {{ $website }}</p>
            </div>
        </div>

        <div class="line"></div>
        <div class="line-thin"></div>

        {{-- META --}}
        <div class="meta">
            <table>
                <tr>
                    <td>Nomor</td>
                    <td>:</td>
                    <td>{{ $nomer_surat }}</td>
                </tr>
                <tr>
                    <td>Lamp</td>
                    <td>:</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>Perihal</td>
                    <td>:</td>
                    <td class="title">Surat Penerimaan Peserta Magang</td>
                </tr>
            </table>
        </div>

        {{-- ISI --}}
        <div class="content">
            <p>Dengan Hormat,</p>

            <p>
                Menindaklanjuti surat Praktik Kerja Lapangan yang telah diajukan Bapak/Ibu Sekolah,
                bersama ini kami menyatakan bahwa telah menerima Peserta Magang yaitu:
            </p>

            <div class="data">
                <table>
                    <tr>
                        <td width="120">Nama</td>
                        <td width="10">:</td>
                        <td>{{ $nama }}</td>
                    </tr>
                    <tr>
                        <td>Jurusan</td>
                        <td>:</td>
                        <td>{{ $jurusan }}</td>
                    </tr>
                    <tr>
                        <td>Selesai Magang</td>
                        <td>:</td>
                        <td>{{ \Carbon\Carbon::parse($selesai_magang)->translatedFormat('d F Y') }}</td>
                        {{-- <td>{{ $selesai_magang }}</td> --}}
                    </tr>
                </table>
            </div>

            <p>
                Demikian surat ini kami sampaikan. Atas kerja sama yang baik kami ucapkan terima kasih.
            </p>
        </div>

        {{-- TTD --}}
        <div class="footer">
            <div class="signature">
                <p>Mengetahui,</p>
                <p>Direktur</p>
                {{-- <p>PT. Hummatech Indonesia</p> --}}
                <p>{{ $perusahaan }}</p>
                <br><br><br>
                <p><strong>{{ $nama_penanggung_jawab }}, {{ $jabatan_penanggung_jawab }}.</strong></p>
            </div>
            <div class="clear"></div>
        </div>

    </div>
</body>

</html>
