<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Konversi Suhu</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .container { max-width: 400px; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], select { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 15px; background-color: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #218838; }
        .error { color: red; margin-top: 15px; }
        .success { color: green; font-size: 1.2em; margin-top: 15px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>Konversi Suhu</h2>

    <?php
    function celsiusToFahrenheit($c) {
        return ($c * 9/5) + 32;
    }

    function fahrenheitToCelsius($f) {
        return ($f - 32) * 5/9;
    }

    function celsiusToKelvin($c) {
        return $c + 273.15;
    }

    $hasil_pesan = "";
    $error_pesan = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $suhu = $_POST['suhu'];
        $konversi = $_POST['konversi'];

        if (empty($suhu) || !is_numeric($suhu)) {
            $error_pesan = "Peringatan: Input suhu harus berupa angka!";
        } else {
            switch ($konversi) {
                case 'c_to_f':
                    $hasil_hitung = celsiusToFahrenheit($suhu);
                    $hasil_pesan = "$suhu &deg;C = " . round($hasil_hitung, 2) . " &deg;F";
                    break;
                case 'f_to_c':
                    $hasil_hitung = fahrenheitToCelsius($suhu);
                    $hasil_pesan = "$suhu &deg;F = " . round($hasil_hitung, 2) . " &deg;C";
                    break;
                case 'c_to_k':
                    $hasil_hitung = celsiusToKelvin($suhu);
                    $hasil_pesan = "$suhu &deg;C = " . round($hasil_hitung, 2) . " K";
                    break;
                default:
                    $error_pesan = "Pilihan konversi tidak valid.";
            }
        }
    }
    ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="suhu">Masukkan Angka Suhu:</label>
            <input type="text" name="suhu" id="suhu" value="<?php echo isset($_POST['suhu']) ? htmlspecialchars($_POST['suhu']) : ''; ?>">
        </div>

        <div class="form-group">
            <label for="konversi">Pilihan Konversi:</label>
            <select name="konversi" id="konversi">
                <option value="c_to_f" <?php if(isset($_POST['konversi']) && $_POST['konversi'] == 'c_to_f') echo 'selected'; ?>>Celsius &rarr; Fahrenheit</option>
                <option value="f_to_c" <?php if(isset($_POST['konversi']) && $_POST['konversi'] == 'f_to_c') echo 'selected'; ?>>Fahrenheit &rarr; Celsius</option>
                <option value="c_to_k" <?php if(isset($_POST['konversi']) && $_POST['konversi'] == 'c_to_k') echo 'selected'; ?>>Celsius &rarr; Kelvin</option>
            </select>
        </div>

        <button type="submit">Konversi</button>
    </form>

    <?php
    if (!empty($error_pesan)) {
        echo "<div class='error'>$error_pesan</div>";
    }

    if (!empty($hasil_pesan)) {
        echo "<div class='success'>Hasil: <br> $hasil_pesan</div>";
    }
    ?>

</div>

</body>
</html>