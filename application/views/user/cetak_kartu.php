<!DOCTYPE html>
<html>
<head>
    <title>Cetak Kartu Saya</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 40px;
        }

        .card {
            width: 85.6mm;
            height: 54mm;
            border-radius: 10px;
            overflow: hidden;
            background: #white;
            border: 1px solid #334155;
            position: relative;
            color: black;
        }

        .header {
            background: linear-gradient(135deg, #4cc9f0, #4361ee);
            padding: 12px;
            font-size: 11px;
            font-weight: bold;
        }

        .sub-header {
            font-size: 8px;
            opacity: 0.8;
        }

        .content {
            padding: 10px 12px;
            font-size: 10px;
        }

        .row {
            margin-bottom: 4px;
        }

        .label {
            display: inline-block;
            width: 60px;
            font-weight: 600;
            color: #94a3b8;
        }

        .line {
            height: 2px;
            background: #4cc9f0;
            margin: 6px 0;
        }

        .barcode {
            margin-top: 5px;
            height: 18px;
            background: repeating-linear-gradient(
                to right,
                #fff,
                #fff 1px,
                #1e293b 1px,
                #1e293b 2px
            );
        }

        .btn-print {
            margin-top: 20px;
            padding: 10px 20px;
            background: #4cc9f0;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            color: black;
            font-weight: bold;
        }

        @media print {
            body {
                background: white;
            }

            .btn-print {
                display: none;
            }
        }

        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="header">
        KARTU ANGGOTA PERPUSTAKAAN
        <div class="sub-header">E-Library</div>
    </div>

    <div class="content">
        <div class="row"><span class="label">NIS</span>: <?= $anggota->nis ?></div>
        <div class="row"><span class="label">Nama</span>: <?= $anggota->nama_anggota ?></div>
        <div class="row"><span class="label">Kelas</span>: <?= $anggota->kelas ?></div>
        <div class="row"><span class="label">Jurusan</span>: <?= $anggota->jurusan ?></div>
        <div class="row"><span class="label">Telp</span>: <?= $anggota->no_telp ?></div>

        <div class="line"></div>
        <div class="barcode"></div>
    </div>
</div>

<button onclick="window.print()" class="btn-print">Print Kartu</button>

</body>
</html>