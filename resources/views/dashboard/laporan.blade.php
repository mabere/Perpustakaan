<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: "Times New Roman", serif; font-size: 14px; }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            position: relative;
        }
        .header h2,.header h3, .header h4 { margin: 0; }
        .logo-left {
            position: absolute; left: 0; top: 0;
        }
        .logo-right {
            position: absolute; right: 0; top: 0;
        }
        .content { margin-top: 20px; }
        table { width: 100%; margin-top: 10px; border-collapse: collapse; }
        th, td { padding: 6px; border: 1px solid #444; }
        .footer { margin-top: 40px; text-align: left;margin-left:510px }
    </style>
</head>
<body>

<div class="header">
    {{-- <img src="data:image/png;base64,{{ $logoKiri }}" width="80" class="logo-left">

    <img src="data:image/png;base64,{{ $logoKanan }}" width="80"  class="logo-right"> --}}
    <img src="{{ public_path('logo.png') }}" width="70" class="logo-left">
    <img src="{{ public_path('tutwuri.png') }}" width="70" class="logo-right">

    <h2>YAYASAN LAKIDENDE - RAZAK POROSI</h2>
    <h3>UNIVERSITAS LAKIDENDE UNAAHA</h3>
    <h4>UNIT PELAKSANA TEKNIS PERPUSTAKAAN</h4>
    <small>Jl. Sultan Hasanuddin No. 234 — Telp. (0408) 24218777</small>
</div>

<p>
Nomor<span style="margin-left:20px">:</span> <strong>{{ $nomorSurat }}</strong><br>
Perihal<span style="margin-left:20px">: Laporan Statistik Pengunjung Perpustakaan</span> <br>
Lampiran<span style="margin-left:6px">: 1 berkas</span> 
</p>
<div class="content">
    <h3>1. Statistik Berdasarkan Instansi</h3>
    <table>
        <tr><th>Instansi</th><th>Jumlah</th></tr>
        @foreach($instansi as $nama => $jumlah)
        <tr>
            <td>{{ $nama }}</td>
            <td>{{ $jumlah }}</td>
        </tr>
        @endforeach
    </table>

    <h3>2. Statistik Berdasarkan Jenis Kelamin</h3>
    <table>
        <tr><td>Laki-laki</td><td><strong>{{ $gender['L'] }}</strong></td></tr>
        <tr><td>Perempuan</td><td><strong>{{ $gender['P'] }}</strong></td></tr>
    </table>

    <h3>3. Statistik Bulanan</h3>
    <table>
        <tr><th>Bulan</th><th>Jumlah</th></tr>
        @foreach($bulanan as $bulan => $jumlah)
        <tr>
            <td>{{ DateTime::createFromFormat('!m', $bulan)->format('F') }}</td>
            <td>{{ $jumlah }}</td>
        </tr>
        @endforeach
    </table>

    <h3>4. Rata-rata Pengunjung Harian</h3>
    <p><strong>{{ $rataHarian }}</strong> pengunjung per hari</p>

    
</div>

<div class="footer">
    <p>Unaaha, {{ $date->format('d F Y') }}</p>
    <p><strong>Kepala Perpustakaan</strong></p>
    <div style="border:1px solid #000; display:inline-block;">
        <img src="data:image/png;base64,{{ $qrBase64 }}" width="120" />

    </div>
    <p><strong><u>Dr. Ramli, M.Pd.</u></strong><br>NIDN. 0904078203</p>
</div>

</body>
</html>
