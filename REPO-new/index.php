<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RepoNew - Splash Screen</title>
    <style>
        /* Mengatur dasar halaman agar elemen berada di tengah */
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
            font-family: 'Arial', sans-serif;
            background-color: #cfe8b4; /* Warna hijau sesuai gambar kamu */
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* Container utama splash screen */
        .splash-container {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            max-width: 400px;
        }

        /* Gaya tulisan R.E.P.O */
        .brand-logo {
            font-size: 48px;
            font-weight: bold;
            color: #1A5D1A;
            letter-spacing: 5px;
            margin-bottom: 30px;
            /* Animasi Gerak Membal */
            animation: bounce 2s infinite ease-in-out;
        }

        /* Gaya teks deskripsi */
        .tagline {
            margin-bottom: 50px;
        }

        .tagline h2 {
            font-size: 18px;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .tagline p {
            font-size: 16px;
            color: #333;
            line-height: 1.4;
        }

        /* Gaya tombol "Daftar sekarang" */
        .btn-daftar {
            background-color: #f8debd; /* Warna krem sesuai gambar */
            color: #5D4037;
            padding: 15px 50px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: 0.3s;
            border: none;
            cursor: pointer;
            /* Meletakkan tombol agak ke bawah seperti di gambar */
            margin-top: 50px;
        }

        .btn-daftar:hover {
            background-color: #e6c58f;
            transform: scale(1.05);
        }

        /* Definisi Animasi Bergerak */
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body>

    <div class="splash-container">
        <div class="brand-logo">R.E.P.O</div>

        <div class="tagline">
            <h2>Daur Ulang Sampah</h2>
            <p>Jadikan Sampahmu<br>Menjadi Manfaat</p>
        </div>

        <a href="login_utama.php" class="btn-daftar">Daftar sekarang</a>
    </div>

</body>
</html>