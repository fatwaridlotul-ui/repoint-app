<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun Baru</title>
    <style>
        body { background-color: #cfe8b4; font-family: Arial; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .card { background: #f8debd; padding: 20px; border-radius: 20px; width: 300px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 10px; border: none; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #1A5D1A; color: white; border: none; border-radius: 10px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="text-align: center;">DAFTAR</h2>
        <form action="proses_register.php" method="POST">
            <input type="text" name="username" placeholder="Nama Lengkap" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Buat Akun</button>
        </form>
    </div>
</body>
</html>