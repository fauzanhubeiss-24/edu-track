<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Siswa</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #333;
            margin: 24px;
        }

        h1 {
            font-size: 20px;
            margin-bottom: 4px;
            color: #0f2341;
        }

        .tanggal-cetak {
            font-size: 12px;
            color: #666;
            margin-bottom: 20px;
        }

        .info {
            margin-bottom: 20px;
        }

        .info p {
            margin: 4px 0;
        }

        .label {
            font-weight: bold;
            display: inline-block;
            width: 130px;
        }

        .isi-laporan {
            margin-top: 16px;
        }

        .isi-laporan h2 {
            font-size: 14px;
            margin-bottom: 8px;
            color: #0f2341;
        }

        .isi-laporan p {
            line-height: 1.6;
            white-space: pre-line;
        }
    </style>
</head>
<body>
    <h1>{{ $laporan->judul }}</h1>
    <p class="tanggal-cetak">Tanggal cetak: {{ date('d-m-Y') }}</p>

    <div class="info">
        <p><span class="label">Nama Siswa</span>: {{ $laporan->siswa->nama ?? '-' }}</p>
        <p><span class="label">Kelas</span>: {{ $laporan->siswa->kelas->nama_kelas ?? '-' }}</p>
        <p><span class="label">Tanggal Laporan</span>: {{ $laporan->tanggal_laporan }}</p>
        <p><span class="label">Pembuat</span>: {{ $laporan->user->nama ?? '-' }}</p>
    </div>

    <div class="isi-laporan">
        <h2>Isi Laporan</h2>
        <p>{{ $laporan->isi_laporan }}</p>
    </div>
</body>
</html>
