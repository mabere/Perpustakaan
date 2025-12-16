<html>
<head>
    <style>
        /* Setting Font Umum */
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt; /* Ukuran font lebih standar untuk surat resmi */
            color: #222;
            margin: 0; /* Pastikan margin body nol */
        }

        /* Kop Surat */
        .header-container {
            text-align: center;
            position: relative;
            padding-bottom: 5px;
            margin-bottom: 0;
        }
        .header-container h2, .header-container h3, .header-container h4 {
            margin: 0;
            line-height: 1.2;
        }
        .logo-left { position: absolute; left: 0; top: 0; }
        .logo-right { position: absolute; right: 0; top: 0; }
        .line-separator {
            border: none;
            border-top: 3px double #000; /* Garis ganda standar surat resmi */
            margin: 5px 0 15px 0; /* Atur margin di sekitar garis */
        }

        /* Isi Surat */
        .content {
            line-height: 1.5;
            padding: 0 40px; /* Tambahkan padding agar konten tidak terlalu pinggir */
        }
        .text-center { text-align: center; }
        .underline { text-decoration: underline; }
        .bold { font-weight: bold; }
        .data-table {
            width: 90%;
            margin: 15px 25px;
            border-collapse: collapse;
        }
        .data-table td {
            padding: 2px; /* Padding kecil */
            border: none; /* Hilangkan border */
        }
        .data-table .label { width: 30%; }

        /* Area Tanda Tangan */
        .footer-section {
            margin-top: 40px;
            width: 100%;
        }
        .footer-section td {
            border: none;
            vertical-align: top;
        }
    </style>
</head>

<body>

    <div class="header-container">
        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('logo.png'))) }}" width="70" class="logo-left">
        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('tutwuri.png'))) }}" width="70" class="logo-right">

        <h2 class="bold">YAYASAN LAKIDENDE - RAZAK POROSI</h2>
        <h3 class="bold">UNIVERSITAS LAKIDENDE UNAAHA</h3>
        <h4>UNIT PELAKSANA TEKNIS PERPUSTAKAAN</h4>
        <small>website: https://perpus.unilaki.ac.id | email: upt.perpustakaan@unilaki.ac.id</small>
        <small>Jl. Sultan Hasanuddin No. 234 | Telp. (0408) 24218777, Kab. Konawe - Sulawesi Tenggara</small>
    </div>
    <hr class="line-separator">

    <div class="content">

        <div class="text-center">
            <h3 class="underline bold" style="margin:0">SURAT KETERANGAN BEBAS PUSTAKA</h3>
            <span style="margin:0">Nomor: {{ $clearanceNumber }}</span>
        </div>

        <p style="margin-top: 30px;">Yang bertanda tangan di bawah ini:</p>

        <table class="data-table">
            <tr>
                <td style="width:140px">Nama</td>
                <td>:</td>
                <td>{{ $headUser->name }}</td>
            </tr>
            <tr>
                <td style="width:140px">Jabatan</td>
                <td>:</td>
                <td>Kepala UPT Perpustakaan</td>
            </tr>
            <tr>
                <td style="width:140px">NIP/NIDN</td>
                <td>:</td>
                <td>{{ $headUser->identitas }}</td>
            </tr>
        </table>

        <p style="margin-top: 20px;">Menerangkan bahwa Mahasiswa berikut:</p>

        <table class="data-table">
            <tr>
                <td style="width:140px">Nama</td>
                <td>:</td>
                <td>{{ $app->student_name }}</td>
            </tr>
            <tr>
                <td style="width:140px">NIM</td>
                <td>:</td>
                <td>{{ $app->student_nim }}</td>
            </tr>
            <tr>
                <td style="width:140px">Program Studi</td>
                <td>:</td>
                <td>{{ $app->program_study }}</td>
            </tr>
            <tr>
                <td style="width:140px">Fakultas</td>
                <td>:</td>
                <td>Fakultas {{ $app->faculty }}</td>
            </tr>
        </table>

        <p style="margin-top: 10px; text-align: justify;">BENAR tidak memiliki tanggungan pinjaman buku, denda, atau kewajiban administrasi lainnya pada UPT Perpustakaan Universitas Lakidende Unaaha. Dan Surat Keterangan Bebas Pustaka ini diberikan kepada yang bersangkutan sebagai salah satu syarat untuk Yudisium.</p>

        <p style="margin-top: 10px; text-align: justify;">Demikian surat keterangan ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.</p>

        <table style="width: 100%;">
            <tr>
                <td style="width: 100%; text-align: left; padding-left: 400px;">
                    <p style="margin-bottom: 5px;">
                        Unaaha, {{ $approvedDate }}<br>
                        Kepala UPT Perpustakaan,
                    </p>
                    <div style="height: 110px;">
                        <img src="data:image/png;base64,{{ $qrBase64 }}" width="100" style="display: block; margin: 0; padding: 0;" alt="QR Verifikasi" />
                    </div>
                    <p style="margin-bottom: 2px;margin-top:-15px">
                        <span style="font-weight: bold; text-decoration: underline;">
                            {{ $headUser->name }}
                        </span><br>
                        NIDN. {{ $headUser->identitas }}
                    </p>
                </td>
            </tr>
        </table>
    </div>
    <table style="margin-top:25px">
        <tr>
            <td style="width: 50%; text-align: left;">
                <small style="font-size: 10pt;">Dokumen ini sah tanpa tanda tangan basah. Periksa keaslian menggunakan QR Code.</small>
            </td>
        </tr>
        <small>Verifikasi Dokumen: {{ $qrCodeValue }}</small>
    </table>
    </body>
</html>
