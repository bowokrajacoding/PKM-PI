<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; line-height: 1.6; }
        h2 { text-align: center; text-transform: uppercase; margin-bottom: 20px; }
        .section-title { font-weight: bold; margin-top: 20px; }
        .content { margin-top: 15px; }
    </style>
</head>

<body>

<h2>Surat {{ $letter->letter_type }}</h2>

<p><strong>Nomor:</strong> {{ $letter->archive_number }}</p>
<p><strong>Kepada:</strong> {{ $letter->receiver }}</p>
<p><strong>Perihal:</strong> {{ $letter->purpose }}</p>
<p><strong>Tanggal:</strong> {{ $letter->created_at->format('d-m-Y') }}</p>

<div class="content">
    {!! nl2br(e($letter->content)) !!}
</div>

<br><br>

<p>Hormat kami,</p>
<p><strong>{{ $letter->user->name }}</strong></p>

</body>
</html>
