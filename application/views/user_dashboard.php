<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User | E-Library Navy UI</title>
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
            transition: 0.3s;
        }
        .logout-btn:hover { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 40px;
        }

        .header-wrapper {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 40px;
        }
        .header h1 { font-size: 26px; color: var(--primary); font-weight: 600; }
        .header p { color: var(--text-muted); font-size: 14px; }

        .btn-card-print {
            background: var(--primary); color: white; padding: 12px 20px;
            border-radius: 12px; text-decoration: none; font-size: 14px;
            font-weight: 500; display: flex; align-items: center; gap: 8px; transition: 0.3s;
        }
        .btn-card-print:hover { background: var(--accent); transform: translateY(-2px); }

        /* STATS */
        .stats-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; margin-bottom: 40px;
        }
        .stat-card {
            background: var(--bg-card); padding: 25px; border-radius: 20px;
            display: flex; align-items: center; gap: 20px; border: 1px solid var(--border);
        }
        .stat-icon {
            width: 50px; height: 50px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 20px;
        }
        .icon-1 { background: #eff6ff; color: var(--accent); }
        .icon-2 { background: #f0fdf4; color: #10b981; }
        .icon-3 { background: #fff7ed; color: #f59e0b; }

        .stat-info h3 { font-size: 22px; color: var(--primary); }
        .stat-info p { color: var(--text-muted); font-size: 13px; }

        /* MENU TILES */
        .menu-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px;
        }
        .menu-card {
            background: var(--bg-card); padding: 30px; border-radius: 20px;
            text-decoration: none; transition: 0.3s; border: 1px solid var(--border);
        }
        .menu-card:hover {
            transform: translateY(-5px); border-color: var(--accent);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        .menu-card i {
            font-size: 30px; color: var(--accent); margin-bottom: 20px; display: block;
        }
        .menu-card h4 { color: var(--primary); margin-bottom: 10px; font-size: 18px; }
        .menu-card p { color: var(--text-muted); font-size: 14px; line-height: 1.6; }

        @media (max-width: 992px) {
            .sidebar { width: 80px; }
            .brand span, .sidebar-menu a span, .logout-btn span { display: none; }
            .main-content { margin-left: 80px; width: calc(100% - 80px); }
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">
            <i class="fas fa-book-reader"></i> <span>E-Library</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active"><i class="fas fa-th-large"></i> <span>Dashboard</span></a></li>
            <li><a href="<?= base_url('index.php/user/jelajahi') ?>"><i class="fas fa-search"></i> <span>Jelajahi</span></a></li>
            <li><a href="<?= base_url('index.php/user/buku') ?>"><i class="fas fa-book"></i> <span>Pinjam Buku</span></a></li>
            <li><a href="<?= base_url('index.php/user/riwayat') ?>"><i class="fas fa-history"></i> <span>Riwayat</span></a></li>
        </ul>
        
        <div class="logout-container">
            <a href="<?= base_url('index.php/auth/logout') ?>" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-wrapper">
            <div class="header">
                <h1>Halo! 👋</h1>
                <p>Temukan pengetahuan baru hari ini di koleksi kami.</p>
            </div>
            <a href="<?= base_url('index.php/user/cetak_kartu') ?>" class="btn-card-print">
                <i class="fas fa-id-card"></i> Cetak Kartu Anggota
            </a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-1"><i class="fas fa-book-open"></i></div>
                <div class="stat-info">
                    <h3>1</h3>
                    <p>Buku Dipinjam</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-2"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <h3>1</h3>
                    <p>Total Selesai</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-3"><i class="fas fa-star"></i></div>
                <div class="stat-info">
                    <h3>Aktif</h3>
                    <p>Status Anggota</p>
                </div>
            </div>
        </div>

        <h2 style="margin-bottom: 25px; font-size: 20px; color: var(--primary);">Layanan Utama</h2>
        
        <div class="menu-grid">
            <a href="<?= base_url('index.php/user/jelajahi') ?>" class="menu-card">
                <i class="fas fa-search-plus"></i>
                <h4>Jelajahi Koleksi</h4>
                <p>Cari buku berdasarkan judul, pengarang, atau kategori favorit Anda.</p>
            </a>

            <a href="<?= base_url('index.php/user/buku') ?>" class="menu-card">
                <i class="fas fa-bookmark"></i>
                <h4>Pinjam Buku Baru</h4>
                <p>Ajukan peminjaman buku pilihan Anda secara digital dengan mudah.</p>
            </a>

            <a href="<?= base_url('index.php/user/riwayat') ?>" class="menu-card">
                <i class="fas fa-clock"></i>
                <h4>Riwayat Pinjaman</h4>
                <p>Pantau buku yang sedang dipinjam dan cek jadwal pengembalian.</p>
            </a>
        </div>
    </div>

</body>
</html>