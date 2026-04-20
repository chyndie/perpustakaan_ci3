<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota | E-Library Navy UI</title>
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
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        input {
            background: #f8fafc; border: 1.5px solid var(--border);
            padding: 12px 15px; border-radius: 12px; font-size: 14px; width: 100%; transition: 0.3s;
        }
        input:focus { border-color: var(--accent); background: #fff; outline: none; }

        button {
            background: var(--primary); color: white; border: none;
            padding: 12px 25px; border-radius: 12px; cursor: pointer;
            font-weight: 600; transition: 0.3s; margin-top: 15px;
        }
        button:hover { background: #152b6d; transform: translateY(-2px); }

        /* TABLE */
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        table th {
            text-align: left; padding: 18px 15px; color: var(--text-muted);
            font-size: 12px; text-transform: uppercase; letter-spacing: 1px;
            border-bottom: 2px solid var(--border); background: #f8fafc;
        }
        table td { padding: 15px; border-bottom: 1px solid var(--border); font-size: 14px; vertical-align: middle; }
        table tr:hover { background: #f8fafc; }

        /* ACTION BUTTONS */
        .aksi { display: flex; gap: 8px; }
        .aksi a {
            text-decoration: none; padding: 8px 14px; border-radius: 10px;
            font-size: 12px; font-weight: 600; transition: 0.3s;
        }
        .edit { background: #eff6ff; color: var(--primary); border: 1px solid #dbeafe; }
        .edit:hover { background: var(--primary); color: white; }
        .cetak { background: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; }
        .cetak:hover { background: #16a34a; color: white; }
        .hapus { background: #fff1f2; color: var(--danger); border: 1px solid #fee2e2; }
        .hapus:hover { background: var(--danger); color: white; }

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
            <li><a href="<?= base_url('index.php/admin/anggota') ?>" class="active"><span><i class="fas fa-users"></i> Anggota</span></a></li>
            <li><a href="<?= base_url('index.php/admin/buku') ?>"><span><i class="fas fa-book"></i> Data Buku</span></a></li>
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
            <h1>Manajemen Data Anggota</h1>
            <p>Kelola data siswa dan cetak kartu perpustakaan.</p>
        </div>

        <div class="card-box">
            <h4><i class="fas fa-user-plus"></i> Tambah Anggota Baru</h4>
            <form method="post" action="<?= base_url('index.php/admin/tambah_anggota') ?>">
                <div class="form-grid">
                    <input name="nis" placeholder="NIS" required>
                    <input name="nama_anggota" placeholder="Nama Lengkap" required>
                    <input name="kelas" placeholder="Kelas" required>
                    <input name="jurusan" placeholder="Jurusan" required>
                    <input name="no_telp" placeholder="Nomor Telepon" required>
                </div>
                <button type="submit">Simpan Anggota</button>
            </form>
        </div>

        <div class="card-box" style="padding: 15px 25px;">
            <form method="get">
                <div style="display: flex; gap: 10px;">
                    <input type="text" name="keyword" placeholder="Cari NIS atau Nama...">
                    <button type="submit" style="margin-top:0; background: var(--accent);">Cari</button>
                </div>
            </form>
        </div>

        <div class="card-box" style="padding: 0; overflow: hidden;">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>No. Telp</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($anggota as $a): ?>
                        <tr>
                            <td style="font-weight: 600; color: var(--primary);"><?= $a->nis ?></td>
                            <td><?= $a->nama_anggota ?></td>
                            <td><?= $a->kelas ?></td>
                            <td><?= $a->jurusan ?></td>
                            <td><?= $a->no_telp ?></td>
                            <td>
                                <div class="aksi" style="justify-content: center;">
                                    <a href="<?= base_url('index.php/admin/edit_anggota/'.$a->id_anggota) ?>" class="edit">Edit</a>
                                    <a href="<?= base_url('index.php/admin/cetak_kartu/'.$a->id_anggota) ?>" class="cetak" target="_blank">Cetak</a>
                                    <a href="<?= base_url('index.php/admin/hapus_anggota/'.$a->id_anggota) ?>" 
                                       class="hapus" onclick="return confirm('Hapus anggota ini?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>