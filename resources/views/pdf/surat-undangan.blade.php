<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Undangan</title>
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
        .header-text .line1 {
            font-size: 11pt;
            font-weight: bold;
        }
        .header-text .line2 {
            font-size: 13pt;
            font-weight: bold;
        }
        .header-text .line3 {
            font-size: 16pt;
            font-weight: bold;
        }
        .header-text .line4 {
            font-size: 10pt;
        }
        .info-surat {
            margin-bottom: 20px;
        }
        .info-surat td {
            vertical-align: top;
            padding: 2px 0;
        }
        .kepada {
            margin-bottom: 30px;
        }
        .content {
            text-align: justify;
            margin-bottom: 20px;
        }
        .kegiatan-info {
            margin: 20px 0 20px 40px;
        }
        .kegiatan-info td {
            padding: 3px 0;
            vertical-align: top;
        }
        .catatan {
            margin-top: 20px;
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

    {{-- INFO SURAT --}}
    <table class="info-surat" width="100%">
        <tr>
            <td width="60">Nomor</td>
            <td width="10">:</td>
            <td>445/ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; /PKM.KR/{{ date('Y', strtotime($letter->letter_date)) }}</td>
            <td style="text-align: right;">Kayuagung, {{ \Carbon\Carbon::parse($letter->letter_date)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td colspan="2">{{ $extraData['lampiran'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Perihal</td>
            <td>:</td>
            <td colspan="2"><strong>{{ $letter->subject }}</strong></td>
        </tr>
    </table>

    {{-- KEPADA --}}
    <div class="kepada">
        <table>
            <tr>
                <td>Kepada Yth,</td>
            </tr>
            <tr>
                <td>{{ $letter->destination }}</td>
            </tr>
            <tr>
                <td>Di</td>
            </tr>
            <tr>
                <td style="padding-left: 20px;">Tempat</td>
            </tr>
        </table>
    </div>

    {{-- ISI SURAT --}}
    <div class="content">
        <p>Dengan Hormat,</p>
        <p style="text-indent: 40px;">
            Bersama ini disampaikan bahwa kami Puskesmas Kutaraya akan mengadakan kegiatan Pemberian Obat Pencegahan Massal (POPM) Kecacingan yang akan diberikan pada anak usia 1 – 12 Tahun. Adapun tujuan dari kegiatan tersebut untuk mengobati dan mencegah kecacingan yang dapat menghambat pertumbuhan pada anak.
        </p>
        <p style="text-indent: 40px;">
            Sehubungan dengan kegiatan tersebut, maka kami memohon bantuan Bapak/Ibu untuk menyiapkan waktu dan tempat pelaksanaan kegiatan :
        </p>
    </div>

    {{-- INFO KEGIATAN --}}
    <table class="kegiatan-info">
        <tr>
            <td width="120">Hari / Tanggal</td>
            <td width="10">:</td>
            <td>{{ $extraData['hari_kegiatan'] ?? '-' }}, {{ $extraData['tanggal_kegiatan'] ? \Carbon\Carbon::parse($extraData['tanggal_kegiatan'])->translatedFormat('d F Y') : '-' }}</td>
        </tr>
        <tr>
            <td>Waktu</td>
            <td>:</td>
            <td>{{ $extraData['waktu_kegiatan'] ?? '-' }} WIB</td>
        </tr>
    </table>

    <div class="content">
        <p style="text-indent: 40px;">
            Demikianlah pemberitahuan ini kami sampaikan dan segera untuk ditindaklanjuti, atas perhatian dan kerjasamanya kami ucapkan terimakasih.
        </p>
    </div>

    {{-- CATATAN --}}
    @if(!empty($extraData['catatan']))
    <div class="catatan">
        <p><strong>Nb :</strong> {{ $extraData['catatan'] }}</p>
    </div>
    @endif

    {{-- TANDA TANGAN --}}
    <div class="signature">
        <div class="title-sign">Kepala Puskesmas Kutaraya</div>
        <div class="name">{{ $extraData['sender_name'] ?? '-' }}</div>
        <div>{{ $extraData['sender_position'] ?? 'Pembina / IV.a' }}</div>
        <div>NIP. {{ $extraData['sender_nip'] ?? '-' }}</div>
    </div>

</body>
</html>

