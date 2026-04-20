<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register E-Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            /* Latar belakang disamakan dengan halaman login */
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-box {
            /* Efek Glassmorphism yang konsisten */
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            
            padding: 40px;
            width: 100%;
            max-width: 400px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-align: center;
            color: white;
        }

        .register-box h2 {
            font-weight: 600;
            font-size: 28px;
            margin-bottom: 5px;
            letter-spacing: 1px;
            text-transform: capitalize;
        }

        .register-box p {
            font-size: 13px;
            margin-bottom: 25px;
            opacity: 0.8;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .register-box input {
            width: 100%;
            padding: 14px 20px;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid transparent;
            border-radius: 30px;
            outline: none;
            font-size: 14px;
            color: white;
            transition: 0.3s;
        }

        .register-box input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .register-box input:focus {
            background: rgba(255, 255, 255, 0.3);
            border-color: #3498db;
        }

        .register-box button {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            background: #3498db;
            border: none;
            color: white;
            font-size: 16px;
            font-weight: 600;
            border-radius: 30px;
            cursor: pointer;
            transition: 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        .register-box button:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .login-link {
            margin-top: 25px;
            font-size: 14px;
        }

        .login-link a {
            text-decoration: none;
            color: #3498db;
            font-weight: 600;
            transition: 0.2s;
        }

        .login-link a:hover {
            color: #5dade2;
            text-decoration: underline;
        }

        .icon-header {
            font-size: 45px;
            margin-bottom: 5px;
            display: inline-block;
        }
    </style>
</head>
<body>

<div class="register-box">
    <div class="icon-header">📝</div>
    <h2>Daftar Akun</h2>
    <p>Bergabunglah untuk mulai meminjam buku</p>

    <form method="post" action="<?= base_url('index.php/auth/proses_register') ?>">

    <div class="input-group">
        <input type="text" name="nis" placeholder="NIS" required>
    </div>

    <div class="input-group">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
    </div>

    <div class="input-group">
        <input type="text" name="kelas" placeholder="Kelas" required>
    </div>

    <div class="input-group">
        <input type="text" name="jurusan" placeholder="Jurusan" required>
    </div>

    <div class="input-group">
        <input type="text" name="no_telp" placeholder="No Telepon" required>
    </div>

    <div class="input-group">
        <input type="text" name="username" placeholder="Username" required>
    </div>

    <div class="input-group">
        <input type="password" name="password" placeholder="Password" required>
    </div>

    <button type="submit">Daftar Sekarang</button>
</form>

    <div class="login-link">
        <p>Sudah punya akun? <a href="<?= base_url('index.php/auth') ?>">Kembali ke Login</a></p>
    </div>
</div>

</body>
</html>