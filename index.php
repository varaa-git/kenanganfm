<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Web Kenangan Pacar Bucin 😍</title>
    <link rel="stylesheet" href="style.css">
    <script>
        // Animasi hati jatuh sederhana
        function createHeart() {
            const heart = document.createElement('div');
            heart.className = 'heart';
            heart.style.left = Math.random() * 100 + 'vw';
            heart.style.animationDuration = Math.random() * 3 + 2 + 's';
            document.body.appendChild(heart);
            setTimeout(() => heart.remove(), 5000);
        }
        setInterval(createHeart, 1000); // Hati jatuh setiap detik

        // Countdown hari jadian
        function updateCountdown() {
            const today = new Date();
            const anniversary = new Date('<?php $result = $conn->query("SELECT tanggal_jadian FROM pasangan LIMIT 1"); if ($result->num_rows > 0) { $row = $result->fetch_assoc(); echo $row["tanggal_jadian"]; } else { echo date("Y-m-d"); } ?>');
            const diffTime = today - anniversary;
            const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
            document.getElementById('countdown').innerText = `Hari ke-${diffDays} sejak jadian kita! 💕`;
        }
        setInterval(updateCountdown, 1000);
    </script>
</head>
<body>
    <header>
        <h1>Web Kenangan Kita Berduaa 😘💖</h1>
        <nav>
            <a href="index.php">Beranda</a> |
            <a href="kenangan_berdua.php">Kenangan Berdua</a> |
            <a href="kelola_kenangan.php">Kelola Kenangan</a>
        </nav>
    </header>
    <main>
        <div class="bucin-msg">Aku cinta kamu lebih dari apapun di dunia ini! 🌹💑</div>
        <?php
        $quotes = [
            "Cinta itu seperti angin, kamu tidak bisa melihatnya tapi bisa merasakannya. 💕",
            "Setiap detik bersamamu adalah kebahagiaan. 😍",
            "Kamu adalah alasan aku tersenyum setiap hari. ❤️"
        ];
        echo "<div class='quote'>" . $quotes[array_rand($quotes)] . "</div>";
        
        $result = $conn->query("SELECT * FROM pasangan LIMIT 1");
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "<h2>Selamat Datang, {$row['nama1']} & {$row['nama2']}! 💑</h2>";
            echo "<p>Tanggal Jadian: " . date('d M Y', strtotime($row['tanggal_jadian'])) . "</p>";
            echo "<div id='countdown' class='countdown'></div>";
        } else {
            echo "<h2>Input Data Pasangan Kita 😘</h2>";
            echo "<form action='' method='post'>
                Nama Kamu: <input type='text' name='nama1' required><br>
                Nama Pacar: <input type='text' name='nama2' required><br>
                Tanggal Jadian: <input type='date' name='tanggal_jadian' required><br>
                <input type='submit' name='submit_pasangan' value='Simpan Cinta Kita 💖'>
            </form>";
            if (isset($_POST['submit_pasangan'])) {
                $nama1 = $_POST['nama1'];
                $nama2 = $_POST['nama2'];
                $tanggal = $_POST['tanggal_jadian'];
                $conn->query("INSERT INTO pasangan (nama1, nama2, tanggal_jadian) VALUES ('$nama1', '$nama2', '$tanggal')");
                header("Refresh:0");
            }
        }
        ?>
        <div class="music">
            <audio controls loop>
                <source src="assets/romantic_music.mp3" type="audio/mpeg">
                Musik romantis untuk kita! 🎶
            </audio>
        </div>
    </main>
</body>
</html>