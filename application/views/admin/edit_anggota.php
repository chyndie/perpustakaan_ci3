<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota | E-Library Navy UI</title>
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
            max-width: 550px;
            margin: auto;
        }

        /* BACK BUTTON */
        .btn-back {
            display: inline-block;
            text-decoration: none;
            background: #ffffff;
            color: var(--primary);
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 14px;
            border: 1px solid var(--border);
            transition: 0.3s;
            margin-bottom: 25px;
            font-weight: 500;
        }

        .btn-back:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* FORM CARD */
        .card {
            background: var(--bg-card);
            padding: 35px;
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .card h3 {
            font-size: 20px;
            margin-bottom: 25px;
            color: var(--primary);
            font-weight: 600;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-size: 12px;
            color: var(--text-muted);
            display: block;
            margin-bottom: 8px;
            margin-left: 5px;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .form-group input {
            width: 100%;
            background: #f8fafc;
            border: 1px solid var(--border);
            padding: 12px 16px;
            border-radius: 12px;
            color: var(--text-main);
            font-size: 14px;
            transition: 0.3s;
            outline: none;
        }

        .form-group input:focus {
            border-color: var(--accent);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* BUTTON SAVE */
        .btn-submit {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.2);
        }

        .btn-submit:hover {
            background: #152b6d;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30, 58, 138, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        ::placeholder {
            color: #cbd5e1;
        }
    </style>
</head>
<body>

<div class="header">
    <h3>👤 Manajemen Anggota</h3>
</div>

<div class="container">

    <div class="top-action">
        <a href="<?= base_url('index.php/admin/anggota') ?>" class="btn-back">← Kembali ke Daftar</a>
    </div>

    <div class="card">
        <h3>Update Data Anggota</h3>

        <form method="post" action="<?= base_url('index.php/admin/update_anggota/'.$anggota->id_anggota) ?>">

            <div class="form-group">
                <label>Nomor Induk Siswa (NIS)</label>
                <input type="text" name="nis" value="<?= $anggota->nis ?>" required placeholder="Contoh: 2021001">
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_anggota" value="<?= $anggota->nama_anggota ?>" required placeholder="Masukkan nama lengkap">
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas" value="<?= $anggota->kelas ?>" required placeholder="Contoh: XII">
            </div>

            <div class="form-group">
                <label>Jurusan</label>
                <input type="text" name="jurusan" value="<?= $anggota->jurusan ?>" required placeholder="Contoh: Rekayasa Perangkat Lunak">
            </div>

            <div class="form-group">
                <label>No. Telepon / WhatsApp</label>
                <input type="text" name="no_telp" value="<?= $anggota->no_telp ?>" required placeholder="Contoh: 0812xxxx">
            </div>

            <button type="submit" class="btn-submit">Simpan Perubahan Data</button>

        </form>
    </div>

</div>

</body>
</html>