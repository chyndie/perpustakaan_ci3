<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Buku | E-Library Navy UI</title>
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
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(255, 255, 255, 0.1); color: #ffffff; }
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

        /* BOOK GRID */
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }

        .book-card {
            background: var(--bg-card);
            border-radius: 20px;
            border: 1px solid var(--border);
            overflow: hidden;
            transition: 0.4s;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .book-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(30, 58, 138, 0.1);
            border-color: var(--accent);
        }

        .book-cover-box {
            position: relative;
            height: 280px;
            width: 100%;
            overflow: hidden;
        }

        .book-cover-box img {
            width: 100%; height: 100%; object-fit: cover; transition: 0.5s;
        }

        .book-card:hover .book-cover-box img { transform: scale(1.1); }

        /* Stock Tag */
        .stock-tag {
            position: absolute; top: 15px; right: 15px;
            padding: 5px 12px; border-radius: 8px; font-size: 11px; font-weight: 700;
            backdrop-filter: blur(8px);
            z-index: 10;
        }
        .tag-ready { background: rgba(16, 185, 129, 0.9); color: white; }
        .tag-empty { background: rgba(239, 68, 68, 0.9); color: white; }

        .book-details { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; }

        .book-title {
            color: var(--primary); font-weight: 600; font-size: 15px;
            margin-bottom: 8px; line-height: 1.4; height: 42px; overflow: hidden;
        }

        .book-meta { font-size: 12px; color: var(--text-muted); margin-bottom: 15px; }
        .book-meta div { display: flex; align-items: center; gap: 6px; margin-bottom: 4px; }

        /* BUTTON PINJAM */
        .btn-pinjam-action {
            margin-top: auto;
            background: var(--primary); color: white;
            text-decoration: none; text-align: center;
            padding: 12px; border-radius: 12px; font-size: 13px; font-weight: 600;
            transition: 0.3s; border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }

        .btn-pinjam-action:hover {
            background: var(--accent);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-disabled {
            background: #f1f5f9; color: #94a3b8; cursor: not-allowed;
        }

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
            <i class="fas fa-book-reader"></i> <span>E-Library</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="<?= base_url('index.php/user/dashboard') ?>"><i class="fas fa-th-large"></i> <span>Dashboard</span></a></li>
            <li><a href="<?= base_url('index.php/user/jelajahi') ?>"><i class="fas fa-search"></i> <span>Jelajahi</span></a></li>
            <li><a href="<?= base_url('index.php/user/buku') ?>" class="active"><i class="fas fa-book"></i> <span>Pinjam Buku</span></a></li>
            <li><a href="<?= base_url('index.php/user/riwayat') ?>"><i class="fas fa-history"></i> <span>Riwayat</span></a></li>
        </ul>
        <div class="logout-container">
            <a href="<?= base_url('index.php/auth/logout') ?>" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="page-header">
            <h1>Peminjaman Buku</h1>
            <p>Pilih buku yang kamu butuhkan dan ajukan peminjaman sekarang.</p>
        </div>

        <div class="book-grid">
            <?php foreach($buku as $b): ?>
            <div class="book-card">
                <div class="book-cover-box">
                    <img src="<?= base_url('uploads/'.$b->gambar) ?>" onerror="this.src='https://via.placeholder.com/220x280?text=No+Cover'">
                    
                    <?php if($b->stok > 0): ?>
                        <div class="stock-tag tag-ready">Tersedia: <?= $b->stok ?></div>
                    <?php else: ?>
                        <div class="stock-tag tag-empty">Stok Habis</div>
                    <?php endif; ?>
                </div>

                <div class="book-details">
                    <div class="book-title"><?= $b->nama_buku ?></div>
                    <div class="book-meta">
                        <div><i class="fas fa-building"></i> <?= $b->penerbit ?></div>
                        <div><i class="fas fa-fingerprint"></i> ID: #LIB-<?= $b->id_buku ?></div>
                    </div>
                    
                    <?php if($b->stok > 0): ?>
                        <a href="<?= base_url('index.php/user/pinjam/'.$b->id_buku) ?>" 
                           class="btn-pinjam-action" 
                           onclick="return confirm('Ajukan peminjaman untuk buku ini?')">
                            <i class="fas fa-paper-plane"></i> Ajukan Pinjam
                        </a>
                    <?php else: ?>
                        <button class="btn-pinjam-action btn-disabled" disabled>
                            <i class="fas fa-ban"></i> Tidak Tersedia
                        </button>
                    <?php endif ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>
</html>