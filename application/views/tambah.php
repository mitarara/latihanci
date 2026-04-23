<!DOCTYPE html>
<html>
<head>
    <title>Tambah Artikel</title>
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
    color: #FA8072;
}

/* menu button */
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

/* card */
.card {
    background: white;
    padding: 20px;
    margin-top: 15px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.navbar {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #ddd;
}

/* button */
button {
    border: 1px solid white;
    padding: 10px 15px;
    background-color: #8C1F29;
    color: white;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background-color: #0101;
    color: #8C1F29;
}

button:active {
    transform: scale(0.95);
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

<!-- menu --><div class="navbar">
    <a class="menu" href="<?= base_url('index.php/artikel'); ?>">Home</a>
    <a class="menu" href="<?= base_url('index.php/artikel/tentang'); ?>">Tentang</a>
    <a class="menu" href="<?= base_url('index.php/artikel/tambah'); ?>">Tambah Artikel</a>
</div>

<h1>Tambah Artikel</h1>

<div class="card">
<form method="post" action="<?= base_url('index.php/artikel/simpan'); ?>">
    <label>Judul:</label><br>
    <input type="text" name="judul"><br>

    <label>Isi:</label><br>
    <textarea name="isi"></textarea><br>

    <button type="submit">Simpan</button>
</form>
</div>

</body>
</html>