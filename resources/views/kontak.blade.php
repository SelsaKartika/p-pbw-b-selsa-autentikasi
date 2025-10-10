<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - LaraPress</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fafafa;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #4CAF50;
            color: white;
            padding: 15px;
            text-align: center;
        }

        main {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h1 {
            color: #333;
            text-align: center;
        }

        p {
            text-align: center;
            color: #555;
        }

        label {
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #45a049;
        }

        .contact-info {
            margin-top: 30px;
            background: #f0f0f0;
            padding: 15px;
            border-radius: 8px;
        }

        .contact-info p {
            margin: 5px 0;
            text-align: left;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #4CAF50;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <h2>LaraPress</h2>
    </header>

    <main>
        <h1>Kontak Kami</h1>
        <p>Jika kamu memiliki pertanyaan, saran, atau masukan tentang LaraPress, silakan hubungi kami melalui formulir di bawah ini.</p>

        <form action="/kirim-pesan" method="post">
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" placeholder="Masukkan nama kamu" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="contoh@email.com" required>

            <label for="pesan">Pesan:</label>
            <textarea id="pesan" name="pesan" rows="5" placeholder="Tulis pesan kamu di sini..." required></textarea>

            <button type="submit">Kirim Pesan</button>
        </form>

        <div class="contact-info">
            <h3>Informasi Kontak</h3>
            <p><strong>Email:</strong> support@larapress.com</p>
            <p><strong>Nomor Telepon:</strong> +62 812-3456-7890</p>
        </div>

        <a href="/">← Kembali ke Halaman Utama</a>
    </main>
</body>
</html>
