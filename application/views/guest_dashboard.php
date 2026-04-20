<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Digital | E-Library Navy</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1e3a8a;
            --primary-dark: #172554;
            --accent: #3b82f6;
            --bg: #f8fafc;
            --card: #ffffff;
            --border: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text-main);
            line-height: 1.6;
        }

        /* HEADER & HERO */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: white;
            padding: 80px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi Lingkaran di Background */
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .login-btn {
            position: absolute;
            right: 40px;
            top: 30px;
            background: rgba(255, 255, 255, 0.15);
            color: white;
            padding: 10px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: 0.3s;
            font-size: 14px;
        }

        .login-btn:hover {
            background: white;
            color: var(--primary);
            transform: translateY(-2px);
        }

        .hero-section h2 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }

        .hero-section p {
            font-weight: 300;
            opacity: 0.9;
            font-size: 16px;
        }

        /* CONTAINER */
        .container {
            max-width: 1100px;
            margin: -40px auto 50px;
            padding: 0 30px;
            position: relative;
            z-index: 10;
        }

        /* SEARCH BAR */
        .search-container {
            background: var(--card);
            padding: 10px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            border: 1px solid var(--border);
        }

        .search-container i {
            padding: 0 20px;
            color: var(--text-muted);
        }

        .search-container input {
            flex: 1;
            padding: 15px 0;
            border: none;
            outline: none;
            font-size: 15px;
            background: transparent;
        }

        /* GRID BUKU */
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 25px;
        }

        .book-card {
            background: var(--card);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--border);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }

        .book-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 30px rgba(0,0,0,0.08);
            border-color: var(--accent);
        }

        .book-img-wrapper {
            position: relative;
            height: 280px;
            overflow: hidden;
        }

        .book-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }

        .book-card:hover .book-img {
            transform: scale(1.1);
        }

        /* Overlay Stok */
        .stock-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.9);
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            color: var(--primary);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .book-info {
            padding: 18px;
        }

        .book-title {
            font-weight: 600;
            color: var(--text-main);
            font-size: 15px;
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 44px;
        }

        .book-penerbit {
            font-size: 12px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* EMPTY STATE */
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 50px;
            color: var(--text-muted);
        }

        @media (max-width: 600px) {
            .hero-section { padding: 60px 20px; }
            .login-btn { position: relative; right: 0; top: 0; display: inline-block; margin-top: 20px; }
            .book-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); }
        }
    </style>
</head>

<body>

<div class="hero-section">
    <a href="<?= base_url('index.php/auth') ?>" class="login-btn">
        <i class="fas fa-sign-in-alt"></i> Masuk ke Akun
    </a>
    <h2>📚 E-Library</h2>
    <p>Akses pengetahuan tak terbatas dengan koleksi buku digital kami</p>
</div>

<div class="container">

    <form method="get" class="search-container">
        <i class="fas fa-search"></i>
        <input type="text" name="cari" placeholder="Cari judul buku atau penerbit..." value="<?= $this->input->get('cari') ?>" autocomplete="off">
    </form>

    <div class="book-grid">
        <?php if(!empty($buku)): ?>
            <?php foreach($buku as $b): ?>
            <div class="book-card">
                <div class="book-img-wrapper">
                    <img src="<?= base_url('uploads/'.$b->gambar) ?>" class="book-img" onerror="this.src='https://via.placeholder.com/200x280?text=No+Cover'">
                    <div class="stock-badge">
                        <?= $b->stok ?> Tersedia
                    </div>
                </div>

                <div class="book-info">
                    <div class="book-title"><?= $b->nama_buku ?></div>
                    <div class="book-penerbit">
                        <i class="fas fa-building"></i> <?= $b->penerbit ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-book-open fa-3x" style="margin-bottom: 15px; opacity: 0.3;"></i>
                <p>Buku tidak ditemukan. Coba gunakan kata kunci lain.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>