<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #f5f7fa, #e4ecf3);
    margin: 0;
}

/* navbar */
.navbar {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 15px 30px;
    background: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

/* menu button */
.menu {
    border: 1px solid white;
    padding: 8px 15px;
    background-color: #960019;
    border-radius: 6px;
    display: inline-block;
    color: white;
    transition: 0.3s;
    font-weight: bold;
    text-decoration: none;
}

.menu:hover {
    background-color: #0101;
    color: black;
}

.menu:active {
    transform: scale(0.95);
}

/* Container */
.container {
    display: flex;
    justify-content: center;
}

/* card artikel */
.article-detail {
    background: white;
    padding: 30px;
    border-radius: 15px;
    max-width: 800px;
    margin-top: 30px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

/* judul */
.article-detail h1 {
    font-size: 30px;
    margin-bottom: 15px;
    color: #8C1F29;
}

/* isi */
.article-detail p {
    line-height: 1.8;
    color: #444;
}

/* action button */
.actions {
    margin-top: 25px;
}

.actions a {
    margin-right: 10px;
    padding: 8px 14px;
    border-radius: 6px;
    background: #8C1F29;
    text-decoration: none;
    color: white;
    transition: 0.3s;
}

.actions a:hover {
    background: #0101;
    color: #8C1F29;
}
</style>

<div class="navbar">
    <a class="menu" href="<?= base_url('index.php/artikel'); ?>">Home</a>
    <a class="menu" href="<?= base_url('index.php/artikel/tentang'); ?>">Tentang</a>
    <a class="menu" href="<?= base_url('index.php/artikel/tambah'); ?>">Tambah Artikel</a>
</div>

<div class="container">
    <div class="article-detail">
        <h1><?= $data['judul']; ?></h1>
        <p><?= $data['isi']; ?></p>

        <div class="actions">
            <a href="<?= base_url('index.php/artikel'); ?>">⬅ Kembali</a>
            <a href="<?= base_url('index.php/artikel/edit/'.$data['id']); ?>">✏ Edit</a>
            <a href="<?= base_url('index.php/artikel/hapus/'.$data['id']); ?>">🗑 Hapus</a>
        </div>
    </div>
</div>