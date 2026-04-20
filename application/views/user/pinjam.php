<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pinjam | E-Library Navy UI</title>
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
            flex-direction: column;
            min-height: 100vh;
        }

        .header {
            background: var(--primary);
            padding: 30px;
            text-align: center;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .header h3 {
            font-size: 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .container {
            padding: 40px 20px;
            max-width: 550px;
            margin: auto;
            width: 100%;
        }

        /* BACK BUTTON */
        .top-action {
            margin-bottom: 25px;
        }

        .top-action a {
            text-decoration: none;
            background: white;
            color: var(--primary);
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid var(--border);
            transition: 0.3s;
        }

        .top-action a:hover {
            background: var(--primary);
            color: white;
        }

        /* CONFIRMATION BOX */
        .box {
            background: var(--bg-card);
            padding: 40px;
            border-radius: 24px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .box h3 {
            color: var(--primary);
            font-size: 22px;
            margin-bottom: 25px;
            line-height: 1.4;
            font-weight: 600;
        }

        .info-group {
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .info-row span:first-child {
            color: var(--text-muted);
        }

        .info-row span:last-child {
            color: var(--text-main);
            font-weight: 600;
        }

        .deadline-box {
            background: #f8fafc;
            border: 2px dashed var(--accent);
            padding: 20px;
            border-radius: 16px;
            margin: 25px 0;
            text-align: center;
        }

        .deadline-box p {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .deadline-box h4 {
            color: var(--primary);
            font-size: 20px;
            font-weight: 700;
        }

        hr {
            border: 0;
            border-top: 1px solid var(--border);
            margin: 20px 0;
        }

        /* BUTTON PINJAM */
        .btn-confirm {
            width: 100%;
            padding: 16px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.2);
        }

        .btn-confirm:hover {
            background: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
        }

        .btn-confirm:active {
            transform: translateY(0);
        }

        .footer-note {
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 20px;
            line-height: 1.6;
        }

    </style>
</head>
<body>

<div class="header">
    <h3>Konfirmasi Peminjaman</h3>
</div>

<div class="container">

    <div class="top-action">
        <a href="<?= base_url('index.php/user/buku') ?>">← Pilih Buku Lain</a>
    </div>

    <div class="box">
        <h3><?= $buku->nama_buku ?></h3>
        
        <div class="info-group">
            <div class="info-row">
                <span>Penerbit</span>
                <span><?= $buku->penerbit ?></span>
            </div>
            <div class="info-row">
                <span>Status Stok</span>
                <span style="color: var(--success);"><?= $buku->stok ?> Tersedia</span>
            </div>
        </div>

        <hr>

        <div class="info-row">
            <span>Tanggal Peminjaman</span>
            <span><?= date('d M Y') ?></span>
        </div>

        <div class="deadline-box">
            <p>Batas Waktu Pengembalian (7 Hari):</p>
            <h4><?= date('d F Y', strtotime('+7 days')) ?></h4>
        </div>

        <form method="post" action="<?= base_url('index.php/user/proses_pinjam') ?>">
            <input type="hidden" name="id_buku" value="<?= $buku->id_buku ?>">
            <button type="submit" class="btn-confirm">Konfirmasi & Pinjam Sekarang</button>
        </form>
        
        <div class="footer-note">
            *Mohon mengembalikan buku tepat waktu untuk mendukung kenyamanan bersama dan menghindari denda administratif.
        </div>
    </div>

</div>

</body>
</html>