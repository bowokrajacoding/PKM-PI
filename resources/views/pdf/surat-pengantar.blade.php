<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Pengantar</title>
    <style>
        @page { margin: 2cm 2.5cm; }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header-logo {
            display: inline-block;
            vertical-align: middle;
            width: 70px;
        }
        .header-text {
            display: inline-block;
            vertical-align: middle;
            text-align: center;
        }
        .header-text .line1 {
            font-family: Arial, sans-serif;
            font-size: 14pt;
            font-weight: bold;
        }
        .header-text .line2 {
            font-family: Arial, sans-serif;
            font-size: 18pt;
            font-weight: bold;
        }
        .header-text .line3 {
            font-family: Arial, sans-serif;
            font-size: 22pt;
            font-weight: bold;
        }
        .header-text .line4 {
            font-family: Arial, sans-serif;
            font-size: 10pt;
        }
        .header-text .email {
            font-family: Arial, sans-serif;
            font-size: 10pt;
            font-style: italic;
            text-decoration: underline;
            color: blue;
        }
        .kepada {
            margin-bottom: 20px;
        }
        .title {
            text-align: center;
            margin: 30px 0;
        }
        .title h3 {
            text-decoration: underline;
            margin: 0;
            font-size: 14pt;
        }
        .title p {
            margin: 5px 0 0;
        }
        .content {
            text-align: justify;
            margin-bottom: 20px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        .data-table th {
            background: #f0f0f0;
        }
        .signature {
            margin-top: 40px;
            text-align: right;
            padding-right: 0px;
        }
        .signature .title-sign {
            margin-bottom: 60px;
        }
        .signature .name {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    {{-- HEADER KOP SURAT --}}
    <div class="header">
        <table width="100%">
            <tr>
                <td width="2.5cm" style="vertical-align: middle; text-align: center; height: 2.8cm;">
                        @if($logoBase64)
                            <img src="{{ $logoBase64 }}" style="width: 2.5cm; height: 2.8cm;">
                        @endif
                    </td>
                    <td width="11cm" style="text-align: center; vertical-align: middle;">
                        <div class="header-text">
                            <div class="line1" style="font-size: 10pt;">PEMERINTAH KABUPATEN OGAN KOMERING ILIR</div>
                            <div class="line2" style="font-size: 11pt;">DINAS KESEHATAN</div>
                            <div class="line3" style="font-size: 16pt;">BLUD PUSKESMAS KUTARAYA</div>
                            <div class="line4" style="font-size: 9pt;">Jl. Assari Ahmad Depati Kelurahan Kutaraya Kayuagung OKI 30617</div>
                            <div class="email" style="font-size: 9pt;">Email: puskesmaskutaraya01@gmail.com</div>
                        </div>
                    </td>
                    <td width="2.5cm" style="vertical-align: middle; text-align: center; height: 2.8cm;">
                        @if($logoSiPermataBase64)
                            <img src="{{ $logoSiPermataBase64 }}" style="width: 2.5cm; height: 2.8cm;">
                        @endif
                    </td>
            </tr>
        </table>
    </div>

    {{-- TEMPAT & TANGGAL --}}
    <div style="text-align: right; margin-bottom: 20px;">
        Kayuagung, {{ \Carbon\Carbon::parse($letter->letter_date)->translatedFormat('d F Y') }}
    </div>

    {{-- KEPADA --}}
    <div class="kepada">
        <table>
            <tr>
                <td>Kepada Yth,</td>
            </tr>
            <tr>
                <td>{{ $letter->destination }}</td>
            </tr>
            @if(!empty($extraData['destination_position']))
            <tr>
                <td>{{ $extraData['destination_position'] }}</td>
            </tr>
            @endif
            <tr>
                <td>Di</td>
            </tr>
            <tr>
                <td style="padding-left: 20px;">Tempat</td>
            </tr>
        </table>
    </div>

    {{-- JUDUL --}}
    <div class="title">
        <h3>SURAT PENGANTAR</h3>
        <p>No. 445/ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; /PKM.KR/{{ date('Y', strtotime($letter->letter_date)) }}</p>
    </div>

    {{-- ISI --}}
    <div class="content">
        <p>Dengan hormat,</p>
        <p style="text-indent: 40px;">
            Saya yang bertanda tangan dibawah ini
        </p>
        <table style="margin-left: 40px;">
            <tr>
                <td width="140">Nama</td>
                <td>: {{ $extraData['sender_name'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>: {{ $extraData['sender_nip'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>Pangkat/Golongan</td>
                <td>: {{ $extraData['sender_rank'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>: {{ $extraData['sender_position'] ?? '-' }}</td>
            </tr>
        </table>

        <p style="text-indent: 40px; margin-top: 15px;">
            Dengan ini kami mengusulkan perubahan data pegawai pada Data SI-ASN Unit Kerja Puskesmas Kutaraya pada atas nama pegawai :
        </p>
    </div>

    {{-- TABEL PEGAWAI --}}
    @if(!empty($extraData['pegawai']))
    <table class="data-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIP</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($extraData['pegawai'] as $p)
            <tr>
                <td>{{ $p['nama'] }}</td>
                <td>{{ $p['nip'] ?: '-' }}</td>
                <td>{{ $p['keterangan'] ?: '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    {{-- TANDA TANGAN --}}
    <div class="signature">
        <div>Mengetahui,</div>
        <div class="title-sign">Kepala BLUD Puskesmas Kutaraya</div>
        <div class="name">{{ strtoupper($extraData['sender_name'] ?? '-') }}</div>
        <div>NIP. {{ $extraData['sender_nip'] ?? '-' }}</div>
    </div>

</body>
</html>

