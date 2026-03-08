<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Perintah Tugas</title>
    <style>
        @page { margin: 2cm 2.5cm; }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.4;
            color: #000;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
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
        .title {
            text-align: center;
            margin: 15px 0;
        }
        .title h3 {
            text-decoration: underline;
            margin: 0;
            font-size: 14pt;
            font-weight: bold;
        }
        .title p {
            margin: 5px 0 0;
            font-size: 11pt;
        }
        .section {
            margin: 15px 0;
        }
        .section-title {
            font-weight: normal;
            margin-bottom: 5px;
        }
        .data-block {
            margin-left: 30px;
            margin-bottom: 15px;
        }
        .data-block td {
            padding: 2px 0;
            vertical-align: top;
        }
        .content {
            text-align: justify;
        }
        .kegiatan-info {
            margin: 15px 0 15px 0;
        }
        .kegiatan-info td {
            padding: 3px 0;
            vertical-align: top;
        }
        .signature {
            margin-top: 40px;
            text-align: right;
            padding-right: 0px;
        }
        .signature .location {
            margin-bottom: 5px;
        }
        .signature .title-sign {
            margin-bottom: 50px;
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

    {{-- JUDUL --}}
    <div class="title">
        <h3>SURAT PERINTAH TUGAS</h3>
        <p>NOMOR: 445/ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; /PKM.KR/{{ date('Y', strtotime($letter->letter_date)) }}</p>
    </div>

    {{-- YANG MEMBERI PERINTAH --}}
    <div class="section">
        <div class="section-title">Yang bertanda tangan di bawah ini :</div>
        <table class="data-block">
            <tr>
                <td width="100">Nama</td>
                <td width="10">:</td>
                <td>{{ $extraData['pemberi_nama'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>:</td>
                <td>{{ $extraData['pemberi_nip'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>Pangkat / Gol</td>
                <td>:</td>
                <td>{{ $extraData['pemberi_pangkat'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td>{{ $extraData['pemberi_jabatan'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>Unit Kerja</td>
                <td>:</td>
                <td>{{ $extraData['pemberi_unit'] ?? 'Puskesmas Kutaraya' }}</td>
            </tr>
        </table>
    </div>

    {{-- YANG DITUGASKAN --}}
    <div class="section">
        <div class="section-title">Dengan ini menugaskan kepada :</div>
        
        @if(!empty($extraData['pegawai']))
            @foreach($extraData['pegawai'] as $index => $p)
            <table class="data-block" style="margin-bottom: 20px;">
                <tr>
                    <td width="100">Nama</td>
                    <td width="10">:</td>
                    <td>{{ $p['nama'] }}</td>
                </tr>
                <tr>
                    <td>NIP</td>
                    <td>:</td>
                    <td>{{ $p['nip'] ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Pangkat / Gol</td>
                    <td>:</td>
                    <td>{{ $p['pangkat'] ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td>{{ $p['jabatan'] ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Unit Kerja</td>
                    <td>:</td>
                    <td>{{ $p['unit'] ?: 'Puskesmas Kutaraya' }}</td>
                </tr>
            </table>
            @endforeach
        @endif
    </div>

    {{-- DALAM RANGKA --}}
    <div class="section">
        <table class="kegiatan-info">
            <tr>
                <td width="100">Dalam Rangka</td>
                <td width="10">:</td>
                <td>{{ $letter->subject }}</td>
            </tr>
            <tr>
                <td>Hari</td>
                <td>:</td>
                <td>{{ $extraData['hari_kegiatan'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>{{ $extraData['tanggal_kegiatan'] ?? '-' }}</td>
            </tr>
        </table>
    </div>

    {{-- TANDA TANGAN --}}
    <div class="signature">
        <div class="location">
            Ditetapkan di &nbsp;: {{ $extraData['tempat_ditetapkan'] ?? 'Kayuagung' }}<br>
            Pada Tanggal &nbsp;: {{ \Carbon\Carbon::parse($letter->letter_date)->translatedFormat('d F Y') }}
        </div>
        <div class="title-sign">Kepala Puskesmas Kutaraya</div>
        <div class="name">{{ strtoupper($extraData['pemberi_nama'] ?? '-') }}</div>
        <div>{{ $extraData['pemberi_pangkat'] ?? '-' }}</div>
        <div>NIP. {{ $extraData['pemberi_nip'] ?? '-' }}</div>
    </div>

</body>
</html>

