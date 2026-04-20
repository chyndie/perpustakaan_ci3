<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login E-Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            /* Latar belakang menggunakan gambar bertema perpustakaan modern */
            /* Menggunakan linier-gradient sebagai overlay agar gambar tidak terlalu terang */
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed; /* Membuat gambar tetap saat di-scroll (jika ada) */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-box {
            /* Efek Glassmorphism: Transparan dan Blur */
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px); /* Untuk Safari */
            
            padding: 40px;
            width: 100%;
            max-width: 400px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.2); /* Border tipis transparan */
            text-align: center;
            color: white;
        }

        .login-box h2 {
            font-weight: 600;
            font-size: 32px;
            margin-bottom: 10px;
            letter-spacing: 1px;
            text-transform: capitalize;
        }

        .login-box p {
            font-size: 14px;
            margin-bottom: 30px;
            opacity: 0.8;
        }

        /* Styling Form */
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .login-box input {
            width: 100%;
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.2); /* Input semi-transparan */
            border: 2px solid transparent;
            border-radius: 30px; /* Sudut sangat bulat */
            outline: none;
            font-size: 15px;
            color: white;
            transition: 0.3s;
        }

        /* Warna placeholder */
        .login-box input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .login-box input:focus {
            background: rgba(255, 255, 255, 0.3);
            border-color: #3498db; /* Aksen warna biru saat fokus */
        }

        .login-box button {
            width: 100%;
            padding: 15px;
            background: #3498db; /* Warna tombol primer */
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

        .login-box button:hover {
            background: #2980b9;
            transform: translateY(-2px); /* Efek terangkat sedikit */
        }

        .login-box button:active {
            transform: translateY(0);
        }

        /* Bagian Register */
        .register-link {
            margin-top: 25px;
            font-size: 14px;
        }

        .register-link a {
            text-decoration: none;
            color: #3498db; /* Warna link disamakan tombol */
            font-weight: 600;
            transition: 0.2s;
        }

        .register-link a:hover {
            color: #5dade2;
            text-decoration: underline;
        }

        /* Ikon opsional (di atas judul) */
        .icon-header {
            font-size: 50px;
            margin-bottom: 10px;
            display: inline-block;
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="icon-header">📚</div>
    
    <h2>Masuk Perpustakaan</h2>
    <p>Silakan login untuk mengakses koleksi kami</p>

    <form method="post" action="<?= base_url('index.php/auth/login') ?>">
        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit">Login</button>
    </form>

    <div class="register-link">
        <p>Belum punya akun? <a href="<?= base_url('index.php/auth/register') ?>">Daftar Sekarang</a></p>
    </div>
</div>

</body>
</html>