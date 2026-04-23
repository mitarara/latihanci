<!DOCTYPE html>
<html>
<head>
    <title>Daftar Artikel</title>
    <style>
body {
    font-family: Arial, sans-serif;
    margin: 40px;
    background-color: #f5f7fa;
}

h1 {
    color: #960019;
}

a {
    text-decoration: none;
    color: #8C1F29;
    font-weight: bold;
}

a:hover {
    color: black;
}

.navbar {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #ddd;
}

/* menu button */
.menu {
    border: 1px solid white;
    padding: 8px 15px;
    background-color: #960019;
    border-radius: 6px;
    margin-right: 8px;
    display: inline-block;
    color: white;
    transition: 0.3s;
    font-weight: bold;
}

.menu:hover {
    background-color: #0101;
    color: #8C1F29;
}

.menu:active {
    transform: scale(0.95);
}

.card {
    background: white;
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

button {
    background: #3498db;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
}


input, textarea {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    margin-bottom: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
</style>
</head>
<body>

<!-- menu -->
<div class="navbar">
    <a class="menu" href="<?= base_url('index.php/artikel'); ?>">Home</a>
    <a class="menu" href="<?= base_url('index.php/artikel/tentang'); ?>">Tentang</a>
    <a class="menu" href="<?= base_url('index.php/artikel/tambah'); ?>">Tambah Artikel</a>
</div>


<h1>Daftar Artikel</h1>

<?php foreach ($artikel as $a): ?>
    <div class="card">
        <h3><?= $a['judul']; ?></h3>
        <!-- code di bawah ini fungsinya biar teks di home tidak kepanjangan ya weh-->
        <p><?= substr($a['isi'], 0, 150); ?>...</p>

        <a href="<?= base_url('index.php/artikel/detail/' . $a['id']); ?>">
            ⬅ Lihat Detail
        </a>
    </div>
<?php endforeach; ?>

</body>
</html>