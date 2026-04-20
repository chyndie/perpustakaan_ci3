<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman | E-Library Navy UI</title>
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
            max-width: 1200px;
            margin: auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        /* BUTTONS */
        .btn-ui {
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back {
            background: #ffffff;
            color: var(--primary);
            border: 1px solid var(--border);
        }

        .btn-back:hover { 
            background: var(--primary);
            color: white; 
        }

        .btn-print {
            background: #10b981;
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }

        .btn-print:hover { 
            background: #059669;
            transform: translateY(-2px); 
        }

        .btn-filter-link {
            background: rgba(30, 58, 138, 0.05);
            color: var(--primary);
            border: 1px solid var(--border);
            padding: 8px 15px;
            font-size: 13px;
        }

        .btn-filter-link:hover {
            background: var(--primary);
            color: white;
        }

        /* FILTER BOX */
        .filter-box {
            background: var(--bg-card);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        .filter-box form {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            font-size: 14px;
        }

        .filter-box input[type="date"] {
            background: #f8fafc;
            border: 1px solid var(--border);
            padding: 8px 12px;
            border-radius: 8px;
            color: var(--text-main);
            outline: none;
        }

        .btn-submit-filter {
            background: var(--primary);
            color: white;
            padding: 9px 20px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 500;
        }

        /* TABLE */
        .table-box {
            background: var(--bg-card);
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            padding: 18px 15px;
            text-align: left;
            color: var(--primary);
            font-size: 13px;
            text-transform: uppercase;
            border-bottom: 2px solid var(--border);
            font-weight: 600;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            color: var(--text-main);
        }

        tr:hover { background: #f1f5f9; }

        /* STATUS */
        .status-pinjam { color: var(--warning); font-weight: 700; }
        .status-kembali { color: var(--success); font-weight: 700; }

        .btn-approve-action {
            background: rgba(59, 130, 246, 0.1);
            color: var(--accent);
            border: 1px solid var(--accent);
            padding: 6px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-approve-action:hover { 
            background: var(--accent); 
            color: white; 
        }

        /* PRINT SETTINGS */
        @media print {
            body { background: white; color: black; padding: 0; }
            .header, .top, .filter-box, .action-col, .btn-back, .btn-print { display: none !important; }
            .container { width: 100%; max-width: 100%; padding: 0; }
            .table-box { border: 1px solid #333; box-shadow: none; border-radius: 0; }
            th { background: #f0f0f0 !important; color: black !important; border-bottom: 2px solid #333; }
            td { color: black !important; border-bottom: 1px solid #ccc; }
            .status-pinjam, .status-kembali { color: black !important; text-decoration: underline; }
        }
    </style>
</head>
<body>

<div class="header">
    <h3>📊 Laporan Peminjaman Buku</h3>
</div>

<div class="container">

    <div class="top">
        <a href="<?= base_url('index.php/admin') ?>" class="btn-ui btn-back">← Dashboard</a>
        
        <div style="display: flex; gap: 8px;">
            <a href="<?= base_url('index.php/admin/laporan?filter=harian') ?>" class="btn-ui btn-filter-link">Harian</a>
            <a href="<?= base_url('index.php/admin/laporan?filter=bulanan') ?>" class="btn-ui btn-filter-link">Bulanan</a>
            <a href="<?= base_url('index.php/admin/laporan?filter=tahunan') ?>" class="btn-ui btn-filter-link">Tahunan</a>
        </div>

        <button onclick="window.print()" class="btn-ui btn-print">🖨️ Cetak Laporan</button>
    </div>

    <div class="filter-box">
        <form method="get">
            <span style="font-weight: 600; color: var(--primary);">Periode Kustom:</span>
            <input type="date" name="tgl_awal">
            <span>s/d</span>
            <input type="date" name="tgl_akhir">
            <button type="submit" class="btn-submit-filter">Filter Data</button>
        </form>
    </div>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th class="action-col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($laporan as $l): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td style="color: var(--primary); font-weight: 600;">
                        <?= $l->nama_user ? $l->nama_user : ($l->nama_anggota ? $l->nama_anggota : '-') ?>
                    </td>
                    <td><?= $l->nama_buku ?></td>
                    <td><?= date('d/m/Y', strtotime($l->tanggal_transaksi)) ?></td>
                    <td><?= $l->tanggal_kembali != '0000-00-00' ? date('d/m/Y', strtotime($l->tanggal_kembali)) : '-' ?></td>

                    <td>
                        <?php if($l->status == 'dipinjam'): ?>
                            <span class="status-pinjam">DIPINJAM</span>
                        <?php else: ?>
                            <span class="status-kembali">KEMBALI</span>
                        <?php endif ?>
                    </td>

                    <td class="action-col">
                        <?php if($l->status == 'dipinjam'): ?>
                            <a href="<?= base_url('index.php/admin/approve/'.$l->id_transaksi) ?>" class="btn-approve-action">
                                Setujui
                            </a>
                        <?php else: ?>
                            <span style="opacity: 0.3;">-</span>
                        <?php endif ?>
                    </td>
                </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>