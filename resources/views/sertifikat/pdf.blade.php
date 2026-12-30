<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 30px; }
        body { font-family: DejaVu Sans, sans-serif; text-align: center; color: #1f2937; }
        .bingkai { border: 6px double #2563eb; padding: 60px 40px; }
        h1 { color: #2563eb; font-size: 36px; margin: 0 0 30px; }
        .nama { font-size: 30px; font-weight: bold; margin: 20px 0; }
        .kecil { font-size: 12px; margin-top: 50px; }
    </style>
</head>
<body>
    <div class="bingkai">
        <h1>Sertifikat Relawan</h1>
        <p>Diberikan kepada</p>
        <p class="nama">{{ $certificate->registration->user->name }}</p>
        <p>atas partisipasinya sebagai relawan dalam kampanye</p>
        <p><strong>{{ $certificate->registration->campaign->judul ?? $certificate->registration->campaign->title }}</strong></p>
        <p class="kecil">Nomor {{ $certificate->number }}<br>Diterbitkan {{ $certificate->issued_at->format('d-m-Y') }}</p>
    </div>
</body>
</html>
