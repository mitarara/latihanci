<!DOCTYPE html>
<html>
<head>
    <title>Tentang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f5f7fa;
        }

        a {
            text-decoration: none;
            color: #8C1F29;
            font-weight: bold;
        }

        a:hover {
            color: #8C1F29;
        }

        /* 🔥 menu button */
        .menu {
            border: 1px solid white;
            padding: 8px 15px;
            background-color: #8C1F29;
            border-radius: 6px;
            margin-right: 8px;
            display: inline-block;
            color: white;
            transition: 0.3s;
        }

        .menu:hover {
            background-color: #0101;
            color: #8C1F29;
        }

        .menu:active {
            transform: scale(0.95);
        }

        /* container */
        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        h1 {
            color: #960019;
        }

        p {
            line-height: 1.6;
        }

        .navbar {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #ddd;
        }

        /* button kembali */
        .btn-kembali {
            display: inline-block;
            margin-top: 15px;
            border: 1px solid white;
            padding: 8px 15px;
            background-color: #960019;
            color: white;
            border-radius: 6px;
            transition: 0.3s;
        }

        .btn-kembali:hover {
            background-color: #1111;
        }
    </style>
</head>
<body>

<!-- navbar --><div class="navbar">
    <a class="menu" href="<?= base_url('index.php/artikel'); ?>">Home</a>
    <a class="menu" href="<?= base_url('index.php/artikel/tentang'); ?>">Tentang</a>
    <a class="menu" href="<?= base_url('index.php/artikel/tambah'); ?>">Tambah Artikel</a>
</div>


<!-- content -->
<div class="container">
    <h1>Tentang Website</h1>

    <p>
        Ini adalah website artikel sederhana menggunakan CodeIgniter. Website ini dibuat sebagai bagian dari pembelajaran pengembangan web dan dirancang untuk menampilkan dan mengelola artikel secara sederhana. Proyek ini dibuat oleh Mita, Anjani, dan Sindy sebagai bentuk kolaborasi antar individu.
    </p>

    <a class="btn-kembali" href="<?= base_url('index.php/artikel'); ?>">⬅ Kembali</a>
</div>

</body>
</html>