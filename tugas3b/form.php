<?php
$nama = $_POST['nama'] ?? '';
$nim = $_POST['nim'] ?? '';
$email = $_POST['email'] ?? '';
$telepon = $_POST['telepon'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$jk = $_POST['jk'] ?? '';
$hobi = $_POST['hobi'] ?? [];
$jurusan = $_POST['jurusan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Biodata</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .container { max-width: 500px; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="number"], textarea, select { width: 100%; padding: 8px; box-sizing: border-box; }
        .radio-group, .checkbox-group { margin-bottom: 5px; }
        button { padding: 10px 15px; background-color: #007BFF; color: white; border: none; cursor: pointer; border-radius: 3px; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Input Biodata</h2>
    
    <form action="hasil.php" method="POST">
        <div class="form-group">
            <label>Nama Lengkap:</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>" placeholder="Tuliskan nama lengkap Anda...">
        </div>

        <div class="form-group">
            <label>NIM:</label>
            <input type="text" name="nim" value="<?= htmlspecialchars($nim) ?>" placeholder="Tuliskan NIM Anda...">
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="nama@email.com">
        </div>

        <div class="form-group">
            <label>Telepon:</label>
            <input type="tel" name="telepon" value="<?= htmlspecialchars($telepon) ?>" placeholder="Contoh: 081234567890">
        </div>

        <div class="form-group">
            <label>Alamat:</label>
            <textarea name="alamat" rows="3" placeholder="Tuliskan alamat lengkap tempat tinggalmu..."><?= htmlspecialchars($alamat) ?></textarea>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin:</label>
            <div class="radio-group">
                <input type="radio" name="jk" value="Laki-laki" <?= $jk == 'Laki-laki' ? 'checked' : '' ?>> Laki-laki
                <input type="radio" name="jk" value="Perempuan" <?= $jk == 'Perempuan' ? 'checked' : '' ?>> Perempuan
            </div>
        </div>

        <div class="form-group">
            <label>Hobi (Bisa pilih lebih dari satu):</label>
            <div class="checkbox-group">
                <input type="checkbox" name="hobi[]" value="Membaca" <?= in_array('Membaca', $hobi) ? 'checked' : '' ?>> Membaca
                <input type="checkbox" name="hobi[]" value="Olahraga" <?= in_array('Olahraga', $hobi) ? 'checked' : '' ?>> Olahraga
                <input type="checkbox" name="hobi[]" value="Musik" <?= in_array('Musik', $hobi) ? 'checked' : '' ?>> Musik
                <input type="checkbox" name="hobi[]" value="Coding" <?= in_array('Coding', $hobi) ? 'checked' : '' ?>> Coding
            </div>
        </div>

        <div class="form-group">
            <label>Jurusan:</label>
            <select name="jurusan">
                <option value="">-- Pilih Jurusan --</option>
                <option value="Teknik Informatika" <?= $jurusan == 'Teknik Informatika' ? 'selected' : '' ?>>Teknik Informatika</option>
                <option value="Teknik Sipil" <?= $jurusan == 'Teknik Sipil' ? 'selected' : '' ?>>Teknik Sipil</option>
                <option value="Teknik Arsitektur" <?= $jurusan == 'Teknik Arsitektur' ? 'selected' : '' ?>>Teknik Arsitektur</option>
                <option value="Teknik Mesin" <?= $jurusan == 'Teknik Mesin' ? 'selected' : '' ?>>Teknik Mesin</option>
                <option value="Teknik Industri" <?= $jurusan == 'Teknik Industri' ? 'selected' : '' ?>>Teknik Industri</option>
                <option value="Teknik Elektro" <?= $jurusan == 'Teknik Elektro' ? 'selected' : '' ?>>Teknik Elektro</option>
            </select>
        </div>

        <button type="submit">Kirim Data</button>
    </form>
</div>

</body>
</html>