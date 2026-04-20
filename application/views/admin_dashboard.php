<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | E-Library Navy UI</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            /* Palette Warna: Navy Blue & White */
            --primary: #1e3a8a; /* Deep Navy */
            --accent: #3b82f6; /* Bright Blue */
            --bg-body: #f1f5f9; /* Light Grayish White */
            --bg-card: #ffffff; /* Pure White */
            --text-main: #1e293b; 
            --text-muted: #64748b;
            --sidebar-bg: #0f172a; /* Darker Navy for Sidebar */
            --sidebar-text: #cbd5e1;
            --danger: #ef4444;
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
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }

        .brand {
            font-size: 22px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-left: 10px;
        }

        .sidebar-menu {
            list-style: none;
            flex-grow: 1;
        }

        .sidebar-menu li {
            margin-bottom: 8px;
        }

        .sidebar-menu a {
            text-decoration: none;
            color: var(--sidebar-text);
            padding: 12px 15px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .sidebar-menu a.active {
            background: var(--accent);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .logout-container {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .logout-btn {
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            border-radius: 12px;
            font-size: 14px;
            color: #ff8080;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .logout-btn:hover {
            background: var(--danger);
            color: white;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 40px;
        }

        .header h1 {
            font-size: 26px;
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--primary);
        }

        .header p {
            color: var(--text-muted);
            margin-bottom: 40px;
        }

        /* STATS CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--bg-card);
            padding: 25px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .icon-navy { background: #dbeafe; color: var(--primary); }
        .icon-blue { background: #eff6ff; color: var(--accent); }
        .icon-sky { background: #e0f2fe; color: #0ea5e9; }

        .stat-info h3 { font-size: 24px; color: var(--primary); }
        .stat-info p { color: var(--text-muted); font-size: 13px; }

        /* CHART SECTION */
        .charts-wrapper {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 40px;
        }

        .chart-container {
            background: var(--bg-card);
            padding: 20px;
            border-radius: 16px;
            border: 1px solid var(--border);
            min-height: 320px;
        }

        /* QUICK MENU TILES */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .menu-card {
            background: var(--bg-card);
            padding: 30px;
            border-radius: 20px;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid var(--border);
        }

        .menu-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }

        .menu-card .icon-circle {
            width: 50px;
            height: 50px;
            background: #f8fafc;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 20px;
        }

        .menu-card h4 {
            color: var(--primary);
            margin-bottom: 10px;
        }

        .menu-card p {
            color: var(--text-muted);
            font-size: 13px;
            line-height: 1.6;
        }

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
            📚 <span>Library</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active"><span>🏠 Dashboard</span></a></li>
            <li><a href="<?= base_url('index.php/admin/anggota') ?>"><span>👥 Anggota</span></a></li>
            <li><a href="<?= base_url('index.php/admin/buku') ?>"><span>📖 Data Buku</span></a></li>
            <li><a href="<?= base_url('index.php/admin/transaksi') ?>"><span>📄 Transaksi</span></a></li>
            <li><a href="<?= base_url('index.php/admin/laporan') ?>"><span>📊 Laporan</span></a></li>
        </ul>
        
        <div class="logout-container">
            <a href="<?= base_url('index.php/auth/logout') ?>" class="logout-btn">
                <span> Logout </span>
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Dashboard Admin</h1>
            <p>Sistem Manajemen Perpustakaan Digital</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-navy">👥</div>
                <div class="stat-info">
                    <h3>13</h3>
                    <p>Jumlah Anggota</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-blue">📚</div>
                <div class="stat-info">
                    <h3>9</h3>
                    <p>Jumlah Buku</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-sky">📄</div>
                <div class="stat-info">
                    <h3>4</h3>
                    <p>Jumlah Transaksi</p>
                </div>
            </div>
        </div>

        <div class="charts-wrapper">
            <div class="chart-container">
                <div style="margin-bottom: 20px;"><h2 style="font-size: 18px; color: var(--primary);">Tren Aktivitas Bulanan</h2></div>
                <div style="height: 250px;">
                    <canvas id="libraryChart"></canvas>
                </div>
            </div>

            <div class="chart-container">
                <div style="margin-bottom: 20px;"><h2 style="font-size: 18px; color: var(--primary);">Kondisi Buku</h2></div>
                <div style="height: 250px;">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>

        <h2 style="margin-bottom: 20px; font-size: 18px; color: var(--primary);">Akses Cepat</h2>
        <div class="menu-grid">
            <a href="<?= base_url('index.php/admin/anggota') ?>" class="menu-card">
                <div class="icon-circle">👥</div>
                <h4>Anggota</h4>
                <p>Manajemen data member dan aktivasi kartu perpustakaan.</p>
            </a>
            <a href="<?= base_url('index.php/admin/buku') ?>" class="menu-card">
                <div class="icon-circle">📖</div>
                <h4>Data Buku</h4>
                <p>Kelola katalog, stok fisik, dan kategori buku digital.</p>
            </a>
            <a href="<?= base_url('index.php/admin/transaksi') ?>" class="menu-card">
                <div class="icon-circle">📝</div>
                <h4>Transaksi</h4>
                <p>Input peminjaman baru dan verifikasi pengembalian buku.</p>
            </a>
            <a href="<?= base_url('index.php/admin/laporan') ?>" class="menu-card">
                <div class="icon-circle">📈</div>
                <h4>Laporan</h4>
                <p>Generate laporan statistik bulanan dan cetak dokumen.</p>
            </a>
        </div>
    </div>

    <script>
        Chart.defaults.color = '#64748b';
        Chart.defaults.font.family = 'Poppins';

        const ctxLine = document.getElementById('libraryChart').getContext('2d');
        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [
                    {
                        label: 'Anggota',
                        data: [3, 8, 10, 10, 12, 15],
                        borderColor: '#1e3a8a',
                        backgroundColor: 'rgba(30, 58, 138, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Buku',
                        data: [10, 10, 8, 9, 14, 16],
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top', align: 'end' } },
                scales: {
                    y: { grid: { color: '#e2e8f0' }, beginAtZero: true },
                    x: { grid: { display: false } }
                }
            }
        });

        const ctxPolar = document.getElementById('categoryChart').getContext('2d');
        new Chart(ctxPolar, {
            type: 'polarArea',
            data: {
                labels: ['Bagus', 'Dipinjam', 'Rusak', 'Hilang'],
                datasets: [{
                    data: [12, 4, 2, 1],
                    backgroundColor: [
                        'rgba(30, 58, 138, 0.7)', 
                        'rgba(59, 130, 246, 0.7)', 
                        'rgba(239, 68, 68, 0.7)',
                        'rgba(148, 163, 184, 0.7)'
                    ],
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        grid: { color: '#e2e8f0' },
                        ticks: { display: false }
                    }
                },
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>
</body>
</html>