<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kenangan Bucin 💖</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Kelola Kenangan Kita 😍</h1>
        <nav>
            <a href="index.php">Beranda</a> |
            <a href="kenangan_berdua.php">Kenangan Berdua</a> |
            <a href="kelola_kenangan.php">Kelola Kenangan</a>
        </nav>
    </header>
    <main>
        <div class="bucin-msg">Mari buat kenangan baru yang penuh cinta! 🌹</div>
        <h2>Tambah Kenangan Baru 💑</h2>
        <form action="" method="post" enctype="multipart/form-data">
            Judul: <input type="text" name="judul" required><br>
            Deskripsi: <textarea name="deskripsi" required></textarea><br>
            Tanggal: <input type="date" name="tanggal" required><br>
            Foto (opsional): <input type="file" name="foto"><br>
            <input type="submit" name="submit_kenangan" value="Tambah Kenangan Cinta 💕">
        </form>
        <?php
        if (isset($_POST['submit_kenangan'])) {
            $judul = $_POST['judul'];
            $deskripsi = $_POST['deskripsi'];
            $tanggal = $_POST['tanggal'];
            $foto = '';
            if (!empty($_FILES['foto']['name'])) {
                $target = 'uploads/' . basename($_FILES['foto']['name']);
                move_uploaded_file($_FILES['foto']['tmp_name'], $target);
                $foto = $_FILES['foto']['name'];
            }
            $conn->query("INSERT INTO kenangan (judul, deskripsi, tanggal, foto) VALUES ('$judul', '$deskripsi', '$tanggal', '$foto')");
            echo "<p>Kenangan bucin berhasil ditambahkan! 😘</p>";
        }
        ?>
        <h2>Daftar Kenangan Kita ❤️</h2>
        <?php
        $result = $conn->query("SELECT * FROM kenangan");
        while ($row = $result->fetch_assoc()) {
            echo "<div class='kenangan'>
                <h3>{$row['judul']} 💖</h3>
                <a href='edit_kenangan.php?id={$row['id']}'>Edit</a> | 
                <a href='hapus_kenangan.php?id={$row['id']}' onclick='return confirm(\"Yakin hapus kenangan ini? 😢\")'>Hapus</a>
            </div>";
        }
        ?>
    </main>
</body>
</html>