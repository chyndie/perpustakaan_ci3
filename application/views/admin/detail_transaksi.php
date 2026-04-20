<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi | E-Library Navy UI</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Palette: Navy & White */
            --primary: #1e3a8a; /* Deep Navy */
            --accent: #3b82f6; /* Blue */
            --bg-body: #f1f5f9; /* Light Grayish White */
            --bg-card: #ffffff; /* Pure White */
            --text-main: #1e293b; 
            --text-muted: #64748b;
            --danger: #ef4444;
            --success: #10b981;
            --warning: #f59e0b;
            --border: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            padding-bottom: 50px;
        }

        /* HEADER */
        .header {
            background: var(--primary);
            padding: 40px 30px;
            text-align: center;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .header h3 {
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .container {
            padding: 0 30px;
            max-width: 1000px;
            margin: auto;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
        }

        .card {
            background: var(--bg-card);
            padding: 30px;
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        h3.card-title {
            font-size: 16px;
            color: var(--primary);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .item {
            margin-bottom: 15px;
            padding: 12px 15px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid var(--border);
            transition: 0.3s;
        }

        .item:hover {
            border-color: var(--accent);
            background: #fff;
        }

        .label {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-bottom: 4px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .value {
            font-size: 14px;
            color: var(--text-main);
            font-weight: 600;
        }

        .status {
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            display: inline-block;
            text-transform: uppercase;
        }

        .dipinjam {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
            border: 1px solid var(--warning);
        }

        .kembali {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border: 1px solid var(--success);
        }

        .denda {
            color: var(--danger);
            font-size: 18px;
            font-weight: 700;
        }

        .back-action {
            margin-top: 30px;
        }

        .btn-back {
            text-decoration: none;
            background: #ffffff;
            color: var(--primary);
            padding: 12px 20px;
            border-radius: 12px;
            font-size: 14px;
            border: 1px solid var(--border);
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }

        .btn-back:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        @media (max-width: 600px) {
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="header">
    <h3>📄 Detail Transaksi Digital</h3>
</div>

<div class="container">

    <div class="grid">

        <div class="card">
            <h3 class="card-title">👤 Informasi Peminjam</h3>

            <div class="item">
                <div class="label">Nomor Induk Siswa (NIS)</div>
                <div class="value"><?= $t->nis ? $t->nis : '-' ?></div>
            </div>

            <div class="item">
                <div class="label">Nama Pengguna</div>
                <div class="value" style="color: var(--primary);">
                    <?= $t->nama_user ? $t->nama_user : ($t->nama_anggota ? $t->nama_anggota : '-') ?>
                </div>
            </div>

            <div style="display: flex; gap: 15px;">
                <div class="item" style="flex: 1;">
                    <div class="label">Kelas</div>
                    <div class="value"><?= $t->kelas ? $t->kelas : '-' ?></div>
                </div>
                <div class="item" style="flex: 2;">
                    <div class="label">Jurusan</div>
                    <div class="value"><?= $t->jurusan ? $t->jurusan : '-' ?></div>
                </div>
            </div>
            
            <div class="item">
                <div class="label">Status Keanggotaan</div>
                <div class="value" style="color: var(--success);">Aktif</div>
            </div>
        </div>

        <div class="right-col">

            <div class="card" style="margin-bottom:25px;">
                <h3 class="card-title">📚 Data Koleksi</h3>

                <div class="item">
                    <div class="label">Kode Identifikasi</div>
                    <div class="value">BK-<?= str_pad($t->id_buku, 4, '0', STR_PAD_LEFT) ?></div>
                </div>

                <div class="item">
                    <div class="label">Judul Buku</div>
                    <div class="value" style="color: var(--primary);"><?= $t->nama_buku ?></div>
                </div>

                <div class="item">
                    <div class="label">Penerbit</div>
                    <div class="value"><?= $t->penerbit ?></div>
                </div>
            </div>

            <div class="card">
                <h3 class="card-title">📅 Aktivitas</h3>

                <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                    <div class="item" style="flex: 1; margin-bottom: 0;">
                        <div class="label">Tgl Pinjam</div>
                        <div class="value"><?= date('d/m/Y', strtotime($t->tanggal_transaksi)) ?></div>
                    </div>
                    <div class="item" style="flex: 1; margin-bottom: 0;">
                        <div class="label">Tgl Kembali</div>
                        <div class="value"><?= ($t->tanggal_kembali != '0000-00-00') ? date('d/m/Y', strtotime($t->tanggal_kembali)) : 'Belum Kembali' ?></div>
                    </div>
                </div>

                <div class="item">
                    <div class="label">Status Transaksi</div>
                    <?php if($t->status == 'dipinjam'): ?>
                        <span class="status dipinjam">Dipinjam</span>
                    <?php else: ?>
                        <span class="status kembali">Dikembalikan</span>
                    <?php endif ?>
                </div>

                <div class="item">
                    <div class="label">Denda Keterlambatan</div>
                    <div class="value denda">Rp <?= number_format($t->denda, 0, ',', '.') ?></div>
                </div>

            </div>

        </div>

    </div>

    <div class="back-action">
        <a href="<?= base_url('index.php/admin/transaksi') ?>" class="btn-back">
            ← Kembali ke Data Transaksi
        </a>
    </div>

</div>

</body>
</html>