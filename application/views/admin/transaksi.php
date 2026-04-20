<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi | E-Library Navy UI</title>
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
            font-size: 22px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 40px;
            display: flex; align-items: center; gap: 12px; padding-left: 10px;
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

        /* CARD BOXES */
        .card-box {
            background: var(--bg-card);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            margin-bottom: 25px;
        }

        .card-box h4 { margin-bottom: 20px; color: var(--primary); font-weight: 600; display: flex; align-items: center; gap: 10px; }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
        }

        input, select {
            background: #f8fafc; border: 1.5px solid var(--border);
            padding: 12px 15px; border-radius: 12px; font-size: 14px; width: 100%; transition: 0.3s;
        }
        input:focus, select:focus { border-color: var(--accent); background: #fff; outline: none; }

        button {
            background: var(--primary); color: white; border: none;
            padding: 12px 25px; border-radius: 12px; cursor: pointer;
            font-weight: 600; transition: 0.3s; margin-top: 15px;
        }
        button:hover { background: #152b6d; transform: translateY(-2px); }

        /* TABLE */
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        table th {
            text-align: left; padding: 18px 15px; color: var(--text-muted);
            font-size: 11px; text-transform: uppercase; letter-spacing: 1px;
            border-bottom: 2px solid var(--border); background: #f8fafc;
        }
        table td { padding: 15px; border-bottom: 1px solid var(--border); font-size: 14px; vertical-align: middle; }

        /* STATUS & ACTION */
        .status { padding: 5px 12px; border-radius: 8px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
        .dipinjam { background: #fffbeb; color: var(--warning); border: 1px solid #fef3c7; }
        .kembali { background: #f0fdf4; color: var(--success); border: 1px solid #dcfce7; }
        
        .aksi-btn {
            text-decoration: none; padding: 8px 14px; border-radius: 10px;
            font-size: 12px; font-weight: 600; transition: 0.3s; display: inline-block;
        }
        .detail { background: #eff6ff; color: var(--primary); border: 1px solid #dbeafe; margin-right: 5px; }
        .btn-kembali { background: #f0fdf4; color: var(--success); border: 1px solid #dcfce7; margin-right: 5px; }
        .hapus { background: #fff1f2; color: var(--danger); border: 1px solid #fee2e2; }

        @media (max-width: 992px) {
            .sidebar { width: 80px; }
            .brand span, .sidebar-menu a span, .logout-btn span { display: none; }
            .main-content { margin-left: 80px; width: calc(100% - 80px); }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">
            <i class="fas fa-book-open"></i> <span>Library</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="<?= base_url('index.php/admin') ?>"><span><i class="fas fa-home"></i> Dashboard</span></a></li>
            <li><a href="<?= base_url('index.php/admin/anggota') ?>"><span><i class="fas fa-users"></i> Anggota</span></a></li>
            <li><a href="<?= base_url('index.php/admin/buku') ?>"><span><i class="fas fa-book"></i> Data Buku</span></a></li>
            <li><a href="<?= base_url('index.php/admin/transaksi') ?>" class="active"><span><i class="fas fa-exchange-alt"></i> Transaksi</span></a></li>
            <li><a href="<?= base_url('index.php/admin/laporan') ?>"><span><i class="fas fa-chart-line"></i> Laporan</span></a></li>
        </ul>
        <div class="logout-container">
            <a href="<?= base_url('index.php/auth/logout') ?>" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="page-header">
            <h1>Sirkulasi Transaksi</h1>
            <p>Pantau peminjaman, pengembalian, dan denda buku secara real-time.</p>
        </div>

        <div class="card-box">
            <h4><i class="fas fa-plus-circle"></i> Buat Peminjaman Baru</h4>
            <form method="post" action="<?= base_url('index.php/admin/tambah_transaksi') ?>">
                <div class="form-grid">
                    <select name="id_user" required>
                        <option value="">-- Pilih Anggota --</option>
                        <?php foreach($anggota as $a): ?>
                            <option value="<?= $a->id_anggota ?>"><?= $a->nama_anggota ?></option>
                        <?php endforeach ?>
                    </select>
                    
                    <input type="number" name="id_buku" placeholder="ID Buku" required>
                    <input type="date" name="tanggal_pinjam" required>

                    <select name="status">
                        <option value="dipinjam">Status: Dipinjam</option>
                        <option value="dikembalikan">Status: Dikembalikan</option>
                    </select>
                </div>
                <button type="submit">Simpan Transaksi</button>
            </form>
        </div>

        <div class="card-box" style="padding: 15px 25px;">
            <form method="get">
                <div style="display: flex; gap: 10px;">
                    <input type="text" name="keyword" placeholder="Cari Nama, Judul Buku, atau Tanggal...">
                    <button type="submit" style="margin-top:0; background: var(--accent); width: auto;">Cari</button>
                </div>
            </form>
        </div>

        <div class="card-box" style="padding: 0; overflow: hidden;">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($transaksi as $t): ?>
                        <tr>
                            <td style="color: var(--primary); font-weight: 600;">
                                <?= $t->nama_user ? $t->nama_user : ($t->nama_anggota ? $t->nama_anggota : '-') ?>
                            </td>
                            <td><?= $t->nama_buku ?></td>
                            <td><?= date('d/m/Y', strtotime($t->tanggal_transaksi)) ?></td>
                            <td><?= $t->tanggal_kembali != '0000-00-00' ? date('d/m/Y', strtotime($t->tanggal_kembali)) : '-' ?></td>
                            <td>
                                <span class="status <?= $t->status == 'dipinjam' ? 'dipinjam' : 'kembali' ?>">
                                    <?= ucfirst($t->status) ?>
                                </span>
                            </td>
                            <td style="color: var(--danger); font-weight: 600;">
                                <?= $t->denda > 0 ? 'Rp ' . number_format($t->denda,0,',','.') : '-' ?>
                            </td>
                            <td style="text-align: center;">
                                <a href="<?= base_url('index.php/admin/detail_transaksi/'.$t->id_transaksi) ?>" class="aksi-btn detail">Detail</a>

                                <?php if($t->status == 'dipinjam'): ?>
                                    <a href="<?= base_url('index.php/admin/kembalikan/'.$t->id_transaksi) ?>"
                                       class="aksi-btn btn-kembali"
                                       onclick="return confirm('Konfirmasi pengembalian buku?')">
                                       Kembali
                                    </a>
                                <?php endif; ?>

                                <a href="<?= base_url('index.php/admin/hapus_transaksi/'.$t->id_transaksi) ?>"
                                   class="aksi-btn hapus"
                                   onclick="return confirm('Hapus riwayat transaksi ini?')">
                                   Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>