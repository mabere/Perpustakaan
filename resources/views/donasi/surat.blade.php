<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
         @page { margin: 30px 113px 85px; }

        body { 
            font-family: "Times New Roman"; 
            font-size: 12px; 
            line-height: 1.4; 
            margin: 0; 
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
            position: relative;
        }

        .logo-left {
            position: absolute;
            left: 10px;
            top: 20px;
            width: 65px;
        }

        .logo-right {
            position: absolute;
            right: 10px;
            top: 20px;
            width: 65px;
        }

        /* Kop hierarchy */
        .kop-title {
            font-size: 20px;
            font-weight: bold;
            margin: 0;
            padding: 0;
        }

        .kop-subtitle {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
            padding: 0;
        }

        .kop-upt {
            font-size: 16px;
            font-weight: bold;
            margin-top: 2px;
            margin-bottom: 2px;
        }

        .alamat {
            font-size: 11px;
            margin-top: 2px;
        }

        hr {
            border: 0;
            border-top: 1px solid #000;
        }
        table { width: 100%; border-collapse: collapse; } 
        .rincian th, .rincian td { border: 1px solid #000; padding: 6px; font-size: 11px; }
        .right{text-align: center;}
    </style>
</head>
<body>

{{-- ====================== KOP SURAT ====================== --}}
<div class="header">
    <img src="{{ public_path('logo.png') }}" class="logo-left">
    <img src="{{ public_path('tutwuri.png') }}" class="logo-right">

    <div class="kop-title">YAYASAN LAKIDENDE - RAZAK POROSI</div>
    <div class="kop-subtitle">UNIVERSITAS LAKIDENDE UNAAHA</div>
    <div class="kop-upt">UNIT PELAKSANA TEKNIS PERPUSTAKAAN</div>

    <div class="alamat">
        Jl. Sultan Hasanuddin No. 234, Telp. 0408-2421777, Kab. Konawe, Sulawesi Tenggara
    </div>
    <hr style="margin-top: 5px;">
</div>

{{-- ====================== JUDUL SURAT ====================== --}}
<h3 style="text-align:center; margin-bottom:5px;">
    <u>SURAT TANDA PENERIMAAN SUMBANGAN BUKU</u>
</h3>

<p style="text-align:center; margin-top:-8px">
    Nomor: <strong>{{ $nomorSurat }}</strong>
</p>

{{-- ====================== IDENTITAS PENERIMA ====================== --}}
<p>Yang bertanda tangan di bawah ini:</p>

<table style="margin-left:20px; margin-bottom:10px;">
    <tr><td width="130">Nama</td><td>: Dr. Ramli</td></tr>
    <tr><td>Jabatan</td><td>: Kepala UPT Perpustakaan</td></tr>
    <tr><td>Unit</td><td>: UPT Perpustakaan</td></tr>
</table>

<p>
    menyatakan bahwa pada tanggal 
    <strong>{{ \Carbon\Carbon::parse($data->created_at)->translatedFormat('d F Y') }}</strong>,
    Perpustakaan Universitas Lakidende Unaaha telah menerima sumbangan buku dari:
</p>

{{-- ====================== IDENTITAS PENYUMBANG ====================== --}}
<table style="margin-left:20px; margin-bottom:15px;">
    <tr><td width="130">Nama Penyumbang</td><td>: {{ $data->penyumbang }}</td></tr>
    <tr><td>Institusi</td><td>: {{ $data->institusi ?? '-' }}</td></tr>
    <tr><td>Alamat</td><td>: {{ $data->alamat ?? '-' }}</td></tr>
</table>

{{-- ====================== RINCIAN BUKU ====================== --}}
<p><strong>Rincian Buku:</strong></p>

{{-- <table class="rincian">
    <thead>
    <tr>
        <th style="width:30px;">No.</th>
        <th>Judul Buku</th>
        <th style="width:150px;">Penulis</th>
        <th style="width:70px;">Tahun Terbit</th>
        <th style="width:80px;">Jumlah Eksamplar</th>
    </tr>
    </thead>

    <tbody>
    <tr>
        <td>1</td>
        <td>{{ $data->judul }}</td>
        <td>{{ $data->pengarang }}</td>
        <td>{{ $data->tahun }}</td>
        <td>{{ $data->jumlah }}</td>
    </tr>
    </tbody>
</table> --}}
<table class="rincian">
    <thead>
    <tr>
        <th style="width:30px;">No.</th>
        <th>Judul Buku</th>
        <th style="width:150px;">Penulis</th>
        <th style="width:70px;">Tahun Terbit</th>
        <th style="width:80px;">Jumlah Eksamplar</th>
    </tr>
    </thead>
    <tbody>
    @php $total = 0; @endphp

    @foreach($data->items as $idx => $item)
        <tr>
            <td>{{ $idx + 1 }}</td>
            <td>{{ $item->book_title }}</td>
            <td>{{ $item->author ?? '-' }}</td>
            <td class="right">{{ $item->year ?? '-' }}</td>
            <td class="right">{{ $item->quantity }}</td>
        </tr>
        @php $total += (int)$item->quantity; @endphp
    @endforeach

    {{-- jika tidak ada item, tunjukkan placeholder --}}
    @if($data->items->isEmpty())
        <tr>
            <td colspan="5" class="text-center">-- Tidak ada data item --</td>
        </tr>
    @endif
    </tbody>

    <tfoot>
        <tr>
            <td colspan="4" class="right"><strong>Total Eksamplar</strong></td>
            <td class="right"><strong>{{ $total }}</strong></td>
        </tr>
    </tfoot>
</table>

{{-- ====================== UCAPAN TERIMA KASIH ====================== --}}
<p style="margin-top:20px; text-align:justify;">
    Dengan ini Perpustakaan Universitas Lakidende Unaaha menyampaikan terima kasih atas kontribusi yang diberikan.
    Sumbangan ini akan dipergunakan untuk mendukung pelaksanaan Tri Darma perguruan tinggi dan layanan literasi 
    bagi sivitas akademika.
</p>

<p>Demikian surat penerimaan ini dibuat sesuai peruntukannya.</p>

{{-- ====================== TEMPAT, TANGGAL, TTD ====================== --}}
<div>
    <p style="text-align:left;margin-left:400px">Unaaha, {{ now()->translatedFormat('d F Y') }}<br>
        <strong>Kepala UPT Perpustakaan,</strong><br>
        @if($qrBase64)
            <img src="data:image/svg+xml;base64,{{ $qrBase64 }}" width="100"><br>
        @endif
        <strong><u>Dr. Ramli, M.Pd.</u></strong><br>
        NIDN: 0904078203
    </p>
</div>

</body>
</html>
