ChatGPT

Masuk
Anda bilang:
Buatlah 2 file php rumus method post dan get  luas lingkaran 
ChatGPT bilang:
Berikut ini adalah dua file PHP untuk menghitung luas lingkaran menggunakan metode POST dan GET. Setiap file akan menerima input jari-jari (r) dan menghitung luas = π × r².

✅ 1. File: luas_lingkaran_post.php (Metode POST)
<!-- File: luas_lingkaran_post.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Hitung Luas Lingkaran (POST)</title>
</head>
<body>
    <h2>Hitung Luas Lingkaran - Metode POST</h2>
    <form method="post" action="">
        Masukkan Jari-jari (r): <input type="number" step="any" name="jari" required>
        <input type="submit" value="Hitung">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $jari = $_POST["jari"];
        $luas = 3.14 * $jari * $jari;
        echo "<p>Luas lingkaran dengan jari-jari $jari adalah <strong>$luas</strong></p>";
    }
    ?>
</body>
</html>
