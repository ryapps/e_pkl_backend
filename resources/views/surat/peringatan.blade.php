<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Peringatan Kerja</title>
    <style>
        @page {
            margin: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            color: #000;
            line-height: 1.6;
            padding: 40px 50px;
        }

        .container {
            width: 100%;
        }

        /* HEADER */
        .header {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }

        .header-logo {
            display: table-cell;
            width: 120px;
            vertical-align: middle;
            padding-right: 15px;
        }

        .header-logo img {
            width: 100px;
            height: 100px;
            object-fit: contain;
        }

        .header-text {
            display: table-cell;
            text-align: center;
            vertical-align: middle;
        }

        .header-text h1 {
            margin: 0 0 5px 0;
            font-size: 18pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .header-text p {
            margin: 3px 0;
            font-size: 10pt;
            line-height: 1.4;
        }

        /* LINES */
        .line-container {
            margin: 15px 0 20px 0;
        }

        .line-thick {
            border-top: 4px solid #000;
            margin-bottom: 2px;
        }

        .line-thin {
            border-top: 1px solid #000;
        }

        /* META INFO */
        .meta {
            margin-bottom: 25px;
        }

        .meta table {
            border-collapse: collapse;
        }

        .meta table td {
            padding: 1px 0;
            vertical-align: top;
            font-size: 12pt;
        }

        .meta table td:first-child {
            width: 80px;
        }

        .meta table td:nth-child(2) {
            width: 20px;
            text-align: center;
        }

        .meta table td:last-child {
            font-weight: normal;
        }

        .meta .title {
            font-weight: bold;
        }

        /* CONTENT */
        .content {
            text-align: justify;
            margin-top: 20px;
        }

        .content p {
            margin-bottom: 15px;
            text-indent: 0;
        }

        .content p:first-child {
            margin-bottom: 20px;
        }

        /* FOOTER */
        .footer {
            margin-top: 50px;
            position: relative;
        }

        .signature {
            float: right;
            text-align: center;
            width: 250px;
        }

        .signature p {
            margin: 3px 0;
            font-size: 12pt;
        }

        .signature .space {
            margin: 60px 0;
        }

        .signature .name {
            font-weight: bold;
        }

        .clear {
            clear: both;
        }

        @media print {
            body {
                padding: 30px 40px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        {{-- HEADER --}}
        <div class="header">
            <div class="header-logo">
                <img src="{{ $logo ?? 'https://via.placeholder.com/100' }}" alt="Logo Perusahaan">
            </div>
            <div class="header-text">
                <h1>PT HUMMA TECHNOLOGI INDONESIA</h1>
                <p>Porum, Permata Regency 1 Blok 10 No. 28 kec. Karangploso, Kab. Malang, Jatim, Indonesia</p>
                <p>
                    <span style="margin-right: 10px;">&#9993; info_humma@gmail.com</span>
                    <span style="margin-right: 10px;">&#127760; www.hummatech.com</span>
                    <span>&#9742; Telp : +6285176777785</span>
                </p>
            </div>
        </div>

        {{-- LINES --}}
        <div class="line-container">
            <div class="line-thick"></div>
            <div class="line-thin"></div>
        </div>

        {{-- META --}}
        <div class="meta">
            <table>
                <tr>
                    <td>Nomor</td>
                    <td>:</td>
                    <td>{{ $nomor_surat ?? '8709c210-7c46-499e-a736-4e577b225840' }}</td>
                </tr>
                <tr>
                    <td>Lamp</td>
                    <td>:</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>Perihal</td>
                    <td>:</td>
                    <td class="title">Surat Peringatan Kerja</td>
                </tr>
            </table>
        </div>

        {{-- ISI SURAT --}}
        <div class="content">
            <p>Dengan Hormat</p>

            <p>
                Dengan ini kami beritahukan bahwa perusahaan memutuskan untuk memberikan Surat Peringatan <strong>{{ $status ?? '1 (SP1)' }}</strong> kepada peserta magang yang bernama <strong>{{ $nama ?? 'Aksara Javanegara Samudra' }}</strong>, Asal <strong>{{ $sekolah ?? 'SMK Negeri 13 Malang' }}</strong>, pada tanggal {{ $tanggal ?? '20 Desember 2024' }}.
            </p>

            <p>
                Surat peringatan ini dikeluarkan setelah mempertimbangkan berbagai hal, salah satunya karena yang bersangkutan telah melakukan pelanggaran berupa <strong>{{ $keterangan ?? 'keterlambatan absensi selama 3x' }}</strong>, yang tidak sesuai dengan aturan kedisiplinan waktu yang sudah ditetapkan perusahaan.
            </p>

            <p>
                Melalui surat peringatan ini, perusahaan berharap agar yang bersangkutan dapat meningkatkan kedisiplinan, mematuhi jam masuk kerja, serta menjalankan seluruh ketentuan yang berlaku selama masa magang. Kami juga mengingatkan bahwa apabila pelanggaran serupa terjadi kembali, perusahaan berhak memberikan Surat Peringatan berikutnya sesuai prosedur yang berlaku.
            </p>

            <p>
                Melalui surat peringatan ini, perusahaan berharap agar yang bersangkutan dapat meningkatkan kedisiplinan, mematuhi jam masuk kerja, serta menjalankan seluruh ketentuan yang berlaku selama masa magang. Kami juga mengingatkan bahwa apabila pelanggaran serupa terjadi kembali, perusahaan berhak memberikan Surat Peringatan berikutnya sesuai prosedur yang berlaku.
            </p>

            <p>
                Demikian surat peringatan ini kami sampaikan. Atas perhatian dan kerja samanya, kami ucapkan terima kasih.
            </p>
        </div>

        {{-- TTD --}}
        <div class="footer">
            <div class="signature">
                <p>Mengetahui,</p>
                <p>Direktur</p>
                <p>{{ $cabang ?? 'PT. Hummatech Indonesia' }}</p>
                <div class="space"></div>
                <p class="name">{{ $direktur ?? 'Afrizal Himawan, S.Kom.' }}</p>
            </div>
            <div class="clear"></div>
        </div>
    </div>

    <script>
        // Auto print saat halaman dimuat (opsional)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>

</html>