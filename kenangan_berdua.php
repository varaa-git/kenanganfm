<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kenangan Berdua Bucin 💕</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Kenangan Berdua Kita 😍</h1>
        <nav>
            <a href="index.php">Beranda</a> |
            <a href="kenangan_berdua.php">Kenangan Berdua</a> |
            <a href="kelola_kenangan.php">Kelola Kenangan</a>
        </nav>
    </header>
    <main>
        <div class="bucin-msg">Setiap kenangan bersamamu adalah harta karun! 💎❤️</div>
        <?php
        $result = $conn->query("SELECT * FROM kenangan ORDER BY tanggal DESC");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='kenangan'>
                    <h3>{$row['judul']} 💑</h3>
                    <p>{$row['deskripsi']}</p>
                    <p>Tanggal: " . date('d M Y', strtotime($row['tanggal'])) . " 🌟</p>";
                if ($row['foto']) {
                    echo "<img src='uploads/{$row['foto']}' alt='Foto Kenangan' width='200'>";
                }
                echo "</div>";
            }
        } else {
            echo "<p>Belum ada kenangan bucin kita. Yuk tambahkan! 😘</p>";
        }
        ?>
    </main>
</body>
</html>