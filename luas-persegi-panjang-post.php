<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Luas Persegi Panjang (POST)</title>
    <style>
        body {font-family: Arial, sans-serif; background: #f3f3f3; display: flex; justify-content: center; align-items: center; height: 100vh;}
        .container {background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px gray; width: 400px;}
        h2 {text-align: center;}
        input[type="number"] {width: 95%; padding: 8px; margin: 5px 0; border-radius: 5px; border: 1px solid gray;}
        button {padding: 10px; border: none; background: #007bff; color: white; border-radius: 5px; cursor: pointer;}
        button:hover {background: #0056b3;}
        .hasil {margin-top: 15px; padding: 10px; background: #e8f0fe; border-radius: 5px;}
    </style>
</head>
<body>
<div class="container">
    <h2>Hitung Luas Persegi Panjang (POST)</h2>

    <form method="POST" action="">
        <label>Panjang:</label><br>
        <input type="number" name="panjang" required><br>
        <label>Lebar:</label><br>
        <input type="number" name="lebar" required><br><br>
        <button type="submit" name="hitung">Hitung</button>
    </form>

    <div class="hasil">
        <?php
        if (isset($_POST['hitung'])) {
            $panjang = $_POST['panjang'];
            $lebar   = $_POST['lebar'];
            $luas    = $panjang * $lebar;
            echo "<p><b>Hasil:</b> Luas = $panjang x $lebar = $luas</p>";
        }
        ?>
    </div>
</div>
</body>
</html>
