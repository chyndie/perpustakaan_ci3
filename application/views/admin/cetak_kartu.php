<!DOCTYPE html>
<html>
<head>
    <title>Cetak Kartu Anggota</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #eee;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 40px;
        }

        .card {
            width: 85.6mm;
            height: 54mm;
            border-radius: 8px;
            overflow: hidden;
            background: white;
            border: 1px solid #333;
            position: relative;
        }

        .header {
            background: linear-gradient(135deg, #3498db, #2c3e50);
            color: white;
            padding: 11px 12px;
            font-size: 10px;
            font-weight: bold;
        }

        .sub-header {
            font-size: 8px;
            font-weight: normal;
        }

        .content {
            padding: 10px 12px;
            font-size: 10px;
        }

        .row {
            margin-bottom: 3px;
        }

        .label {
            display: inline-block;
            width: 60px;
            font-weight: bold;
        }

        .line {
            height: 2px;
            background: #3498db;
            margin: 4px 0;
        }

        .barcode {
            margin-top: 4px;
            height: 18px;
            background: repeating-linear-gradient(
                to right,
                #000,
                #000 1px,
                #fff 1px,
                #fff 2px
            );
        }

        .btn-print {
            margin-top: 20px;
            padding: 10px 20px;
            cursor: pointer;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .btn-print {
                display: none;
            }

            .card {
                border: 1px solid black;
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
        <div class="sub-header">Perpustakaan</div>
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

<button onclick="window.print()" class="btn-print">Print</button>

</body>
</html>