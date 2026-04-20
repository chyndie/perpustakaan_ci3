<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pinjam | E-Library Navy UI</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1e3a8a; 
            --accent: #3b82f6; 
            --bg-body: #f1f5f9; 
            --bg-card: #ffffff; 
            --text-main: #1e293b; 
            --text-muted: #64748b;
            --sidebar-bg: #0f172a; 
            --sidebar-text: #cbd5e1;
            --danger: #ef4444;
            --success: #10b981;
            --warning: #f59e0b;
            --border: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100%;
            z-index: 100;
        }

        .brand {
            font-size: 22px; font-weight: 600; color: #ffffff;
            margin-bottom: 40px; display: flex; align-items: center; gap: 12px; padding-left: 10px;
        }

        .sidebar-menu { list-style: none; flex-grow: 1; }
        .sidebar-menu li { margin-bottom: 8px; }
        .sidebar-menu a {
            text-decoration: none; color: var(--sidebar-text);
            padding: 12px 15px; border-radius: 12px;
            display: flex; align-items: center; gap: 12px;
            transition: 0.3s; font-size: 14px;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.1); color: #ffffff;
        }
        .sidebar-menu a.active { background: var(--accent); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }

        .logout-container { margin-top: auto; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .logout-btn {
            text-decoration: none; display: flex; align-items: center; gap: 12px;
            padding: 12px 15px; border-radius: 12px; font-size: 14px; color: #ff8080; font-weight: 500;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 40px;
        }

        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-size: 26px; color: var(--primary); font-weight: 600; }
        .page-header p { color: var(--text-muted); font-size: 14px; }

        /* TABLE STYLING */
        .card-table {
            background: var(--bg-card); border-radius: 20px; overflow: hidden;
            border: 1px solid var(--border); box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }
        table { width: 100%; border-collapse: collapse; }
        th {
            background: #f8fafc; padding: 20px; text-align: left;
            color: var(--text-muted); font-size: 11px; text-transform: uppercase;
            letter-spacing: 1px; border-bottom: 2px solid var(--border);
        }
        td { padding: 18px 20px; border-bottom: 1px solid var(--border); font-size: 14px; vertical-align: middle; }
        
        /* STATUS & ALERTS */
        .status-badge {
            padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 700; text-transform: uppercase;
        }
        .bg-warning-light { background: #fffbeb; color: var(--warning); border: 1px solid #fef3c7; }
        .bg-success-light { background: #f0fdf4; color: var(--success); border: 1px solid #dcfce7; }
        
        .overdue-row { background: #fff1f2 !important; }
        .late-tag {
            color: var(--danger); font-size: 11px; font-weight: 700;
            display: flex; align-items: center; gap: 4px; margin-top: 4px;
        }

        .denda-text { font-weight: 600; color: var(--primary); }

        @media (max-width: 992px) {
            .sidebar { width: 80px; }
            .brand span, .sidebar-menu a span, .logout-btn span { display: none; }
            .main-content { margin-left: 80px; width: calc(100% - 80px); }
            .card-table { overflow-x: auto; }
            table { min-width: 800px; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">
            <i class="fas fa-book-reader"></i> <span>E-Library</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="<?= base_url('index.php/user/dashboard') ?>"><i class="fas fa-th-large"></i> <span>Dashboard</span></a></li>
            <li><a href="<?= base_url('index.php/user/jelajahi') ?>"><i class="fas fa-search"></i> <span>Jelajahi</span></a></li>
            <li><a href="<?= base_url('index.php/user/buku') ?>"><i class="fas fa-book"></i> <span>Pinjam Buku</span></a></li>
            <li><a href="<?= base_url('index.php/user/riwayat') ?>" class="active"><i class="fas fa-history"></i> <span>Riwayat</span></a></li>
        </ul>
        <div class="logout-container">
            <a href="<?= base_url('index.php/auth/logout') ?>" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="page-header">
            <h1>Riwayat Aktivitas</h1>
            <p>Pantau status buku yang sedang dipinjam dan riwayat pengembalian Anda.</p>
        </div>

        <div class="card-table">
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">Buku</th>
                        <th>Detail Pinjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($riwayat as $r): ?>
                    <tr class="<?= ($r->telat > 0 && $r->status == 'dipinjam') ? 'overdue-row' : '' ?>">
                        <td>
                            <img src="<?= base_url('uploads/'.$r->gambar) ?>" 
                            style="width:60px; height:85px; object-fit:cover; border-radius:8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        </td>
                        <td>
                            <div style="font-weight: 600; color: var(--primary);"><?= $r->nama_buku ?></div>
                            <div style="font-size: 12px; color: var(--text-muted);"><?= $r->penerbit ?></div>
                        </td>
                        <td><i class="far fa-calendar-alt" style="margin-right: 5px; color: var(--accent);"></i> <?= date('d M Y', strtotime($r->tanggal_transaksi)) ?></td>
                        <td>
                            <?php if($r->tanggal_kembali != '0000-00-00'): ?>
                                <i class="far fa-calendar-check" style="margin-right: 5px; color: var(--success);"></i> <?= date('d M Y', strtotime($r->tanggal_kembali)) ?>
                            <?php else: ?>
                                <span style="color: var(--text-muted); font-style: italic;">Belum Kembali</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($r->status == 'dipinjam'): ?>
                                <span class="status-badge bg-warning-light">Dipinjam</span>
                            <?php else: ?>
                                <span class="status-badge bg-success-light">Selesai</span>
                            <?php endif ?>
                        </td>
                        <td>
                            <div class="denda-text">
                                <?= $r->denda > 0 ? 'Rp ' . number_format($r->denda, 0, ',', '.') : '<span style="color: var(--border);">--</span>' ?>
                            </div>
                            <?php if($r->telat > 0 && $r->status == 'dipinjam'): ?>
                                <div class="late-tag">
                                    <i class="fas fa-exclamation-triangle"></i> Telat <?= $r->telat ?> Hari
                                </div>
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