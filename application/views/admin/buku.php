<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku | E-Library Navy UI</title>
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
            --warning: #f59e0b;
            --success: #10b981;
            --border: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR (Konsisten dengan Dashboard) */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100%;
            z-index: 100;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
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

        /* FORM & TABLE BOXES */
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
            grid-template-columns: 1fr 1.5fr 1fr 0.6fr auto;
            gap: 15px; align-items: center;
        }

        input {
            background: #f8fafc; border: 1.5px solid var(--border);
            padding: 12px 15px; border-radius: 12px; font-size: 14px; width: 100%; transition: 0.3s;
        }
        input:focus { border-color: var(--accent); background: #fff; outline: none; }

        button, .btn-submit {
            background: var(--primary); color: white; border: none;
            padding: 12px 20px; border-radius: 12px; cursor: pointer;
            font-weight: 600; transition: 0.3s;
        }
        button:hover { background: #152b6d; transform: translateY(-2px); }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; }
        table th {
            text-align: left; padding: 15px; color: var(--text-muted);
            font-size: 12px; text-transform: uppercase; letter-spacing: 1px;
            border-bottom: 2px solid var(--border); background: #f8fafc;
        }
        table td { padding: 15px; border-bottom: 1px solid var(--border); font-size: 14px; vertical-align: middle; }

        /* BADGES */
        .badge { padding: 5px 12px; border-radius: 8px; font-weight: 600; font-size: 12px; }
        .bg-success { background: #dcfce7; color: #15803d; }
        .bg-warning { background: #fef3c7; color: #b45309; }
        .bg-danger { background: #fee2e2; color: #b91c1c; }

        /* ACTION BUTTONS */
        .aksi { display: flex; gap: 8px; }
        .aksi a {
            text-decoration: none; padding: 8px 14px; border-radius: 10px;
            font-size: 12px; font-weight: 600; transition: 0.3s;
        }
        .edit { background: #eff6ff; color: var(--accent); border: 1px solid #dbeafe; }
        .edit:hover { background: var(--accent); color: white; }
        .hapus { background: #fff1f2; color: var(--danger); border: 1px solid #fee2e2; }
        .hapus:hover { background: var(--danger); color: white; }

        @media (max-width: 992px) {
            .sidebar { width: 80px; }
            .brand span, .sidebar-menu a span, .logout-btn span { display: none; }
            .main-content { margin-left: 80px; width: calc(100% - 80px); }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">
            <i class="fas fa-book-open"></i><span>Library</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="<?= base_url('index.php/admin') ?>"><span><i class="fas fa-home"></i> Dashboard</span></a></li>
            <li><a href="<?= base_url('index.php/admin/anggota') ?>"><span><i class="fas fa-users"></i> Anggota</span></a></li>
            <li><a href="<?= base_url('index.php/admin/buku') ?>" class="active"><span><i class="fas fa-book"></i> Data Buku</span></a></li>
            <li><a href="<?= base_url('index.php/admin/transaksi') ?>"><span><i class="fas fa-exchange-alt"></i> Transaksi</span></a></li>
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
            <h1>Manajemen Data Buku</h1>
            <p>Kelola katalog dan stok buku perpustakaan.</p>
        </div>

        <div class="card-box">
            <h4><i class="fas fa-plus-circle"></i> Tambah Koleksi Buku</h4>
            <form method="post" action="<?= base_url('index.php/admin/tambah_buku') ?>" enctype="multipart/form-data">
                <div class="form-grid">
                    <input type="file" name="gambar" style="padding: 8px; background: white;">
                    <input type="text" name="nama_buku" placeholder="Judul Buku" required>
                    <input type="text" name="penerbit" placeholder="Penerbit" required>
                    <input type="number" name="stok" placeholder="Stok" required>
                    <button type="submit">Simpan</button>
                </div>
            </form>
        </div>

        <div class="card-box" style="padding: 15px 25px;">
            <form method="get">
                <div style="display: flex; gap: 10px;">
                    <input type="text" name="keyword" placeholder="Cari judul buku atau penerbit...">
                    <button type="submit" style="background: var(--accent);">Cari</button>
                </div>
            </form>
        </div>

        <div class="card-box" style="padding: 0; overflow: hidden;">
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Judul Buku</th>
                        <th>Penerbit</th>
                        <th style="text-align: center;">Stok</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($buku as $b): ?>
                    <tr>
                        <td>
                            <img src="<?= base_url('uploads/'.$b->gambar) ?>" width="50" height="70" style="border-radius:8px; object-fit: cover;">
                        </td>
                        <td style="font-weight: 600; color: var(--primary);"><?= $b->nama_buku ?></td>
                        <td style="color: var(--text-muted);"><?= $b->penerbit ?></td>
                        <td style="text-align: center;">
                            <?php if($b->stok > 5): ?>
                                <span class="badge bg-success"><?= $b->stok ?></span>
                            <?php elseif($b->stok > 0): ?>
                                <span class="badge bg-warning"><?= $b->stok ?></span>
                            <?php else: ?>
                                <span class="badge bg-danger">Habis</span>
                            <?php endif ?>
                        </td>
                        <td>
                            <div class="aksi" style="justify-content: center;">
                                <a href="<?= base_url('index.php/admin/edit_buku/'.$b->id_buku) ?>" class="edit">Edit</a>
                                <a href="<?= base_url('index.php/admin/hapus_buku/'.$b->id_buku) ?>" 
                                   class="hapus" onclick="return confirm('Hapus buku ini?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>