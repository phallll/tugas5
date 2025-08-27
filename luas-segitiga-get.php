<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Luas Segitiga (GET)</title>
    <style>
        body {font-family: Arial, sans-serif; background: #f3f3f3; display: flex; justify-content: center; align-items: center; height: 100vh;}
        .container {background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px gray; width: 400px;}
        h2 {text-align: center;}
        input[type="number"] {width: 95%; padding: 8px; margin: 5px 0; border-radius: 5px; border: 1px solid gray;}
        button {padding: 10px; border: none; background: #28a745; color: white; border-radius: 5px; cursor: pointer;}
        button:hover {background: #1e7e34;}
        .hasil {margin-top: 15px; padding: 10px; background: #e8f0fe; border-radius: 5px;}
    </style>
</head>
<body>
<div class="container">
    <h2>Hitung Luas Segitiga (GET)</h2>

    <form method="GET" action="">
        <label>Alas:</label><br>
        <input type="number" name="alas" required><br>
        <label>Tinggi:</label><br>
        <input type="number" name="tinggi" required><br><br>
        <button type="submit" name="hitung">Hitung</button>
    </form>

    <div class="hasil">
        <?php
        if (isset($_GET['hitung'])) {
            $alas   = $_GET['alas'];
            $tinggi = $_GET['tinggi'];
            $luas   = 0.5 * $alas * $tinggi;
            echo "<p><b>Hasil:</b> Luas = 1/2 × $alas × $tinggi = $luas</p>";
        }
        ?>
    </div>
</div>
</body>
</html>
