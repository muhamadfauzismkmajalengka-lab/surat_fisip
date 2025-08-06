<!DOCTYPE html>
<html>
<head>
    <title>Menu Surat</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            height: 100vh;
            background: #f4f9ff;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .header {
            text-align: center;
            margin-top: 30px;
        }

        .header img {
            width: 100px;
            height: auto;
            margin-bottom: 10px;
        }

        .header h1 {
            color: #0a4d8c;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .container {
            text-align: center;
            margin-top: 20px;
        }

        .container h2 {
            color: #0a4d8c;
            margin-bottom: 30px;
        }

        a {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 12px 20px;
            margin: 10px;
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            font-weight: bold;
        }

        a:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

    <!-- Header dengan Logo -->
    <div class="header">
        <img src="unma.png" alt="Logo Universitas Majalengka">
        <h1>Universitas Majalengka</h1>
    </div>

    <!-- Menu Utama -->
    <div class="container">
        <h2>Aplikasi Surat</h2>
        <a href="surat_masuk.php">Surat Masuk</a>
        <a href="surat_keluar.php">Surat Keluar</a>
    </div>

</body>
</html>
