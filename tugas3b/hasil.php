<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Biodata</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .container { max-width: 600px; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; width: 35%; }
        .error-box { background-color: #ffdddd; color: #d8000c; padding: 10px; border-left: 5px solid #f44336; margin-bottom: 15px; }
        .error-list { margin: 5px 0 0 0; padding-left: 20px; }
        .btn-back { padding: 10px 15px; background-color: #6c757d; color: white; border: none; cursor: pointer; border-radius: 3px; margin-top: 15px; }
        .btn-back:hover { background-color: #5a6268; }
    </style>
</head>
<body>

<div class="container">
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = trim($_POST['nama'] ?? '');
        $nim = trim($_POST['nim'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telepon = trim($_POST['telepon'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $jk = $_POST['jk'] ?? '';
        $hobi = $_POST['hobi'] ?? [];
        $jurusan = $_POST['jurusan'] ?? '';

        $errors = [];

        if (empty($nama)) {
            $errors[] = "Nama Lengkap wajib diisi.";
        } elseif (!preg_match('/^[a-zA-Z\s]+$/', $nama)) {
            $errors[] = "Format salah: Nama Lengkap hanya boleh berisi huruf dan spasi.";
        }
        if (empty($nim)) {
            $errors[] = "NIM wajib diisi.";
        } elseif (!preg_match('/^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z\d]+$/', $nim)) {
            $errors[] = "Format salah: NIM harus berupa gabungan huruf dan angka, serta tidak boleh menggunakan spasi.";
        }
        if (empty($email)) $errors[] = "Email wajib diisi.";
        if (empty($telepon)) {
            $errors[] = "Nomor Telepon wajib diisi.";
        } elseif (!preg_match('/^08[0-9]{8,12}$/', $telepon)) {
            $errors[] = "Format salah: Nomor Telepon harus diawali '08', hanya berisi angka, dan berjumlah 10-14 digit.";
        }
        if (empty($alamat)) $errors[] = "Alamat wajib diisi.";
        if (empty($jk)) $errors[] = "Jenis Kelamin wajib dipilih.";
        if (empty($hobi)) $errors[] = "Minimal satu Hobi wajib dipilih.";
        if (empty($jurusan)) $errors[] = "Jurusan wajib dipilih.";

        if (!empty($errors)) {
            echo "<h2>Terjadi Kesalahan!</h2>";
            echo "<div class='error-box'>";
            echo "<strong>Mohon lengkapi data berikut:</strong>";
            echo "<ul class='error-list'>";
            foreach ($errors as $err) {
                echo "<li>$err</li>";
            }
            echo "</ul></div>";
        } else {
            echo "<h2>Data Biodata Mahasiswa</h2>";
            echo "<table>";
            echo "<tr><th>Nama Lengkap</th><td>" . htmlspecialchars($nama) . "</td></tr>";
            echo "<tr><th>NIM</th><td>" . htmlspecialchars($nim) . "</td></tr>";
            echo "<tr><th>Email</th><td>" . htmlspecialchars($email) . "</td></tr>";
            echo "<tr><th>Telepon</th><td>" . htmlspecialchars($telepon) . "</td></tr>";
            echo "<tr><th>Alamat</th><td>" . htmlspecialchars($alamat) . "</td></tr>";
            echo "<tr><th>Jenis Kelamin</th><td>" . htmlspecialchars($jk) . "</td></tr>";
            echo "<tr><th>Hobi</th><td>" . htmlspecialchars(implode(", ", $hobi)) . "</td></tr>";
            echo "<tr><th>Jurusan</th><td>" . htmlspecialchars($jurusan) . "</td></tr>";
            echo "</table>";
        }

        echo '<form action="form.php" method="POST">';
        echo '<input type="hidden" name="nama" value="'.htmlspecialchars($nama).'">';
        echo '<input type="hidden" name="nim" value="'.htmlspecialchars($nim).'">';
        echo '<input type="hidden" name="email" value="'.htmlspecialchars($email).'">';
        echo '<input type="hidden" name="telepon" value="'.htmlspecialchars($telepon).'">';
        echo '<input type="hidden" name="alamat" value="'.htmlspecialchars($alamat).'">';
        echo '<input type="hidden" name="jk" value="'.htmlspecialchars($jk).'">';
        foreach ($hobi as $h) {
            echo '<input type="hidden" name="hobi[]" value="'.htmlspecialchars($h).'">';
        }
        echo '<input type="hidden" name="jurusan" value="'.htmlspecialchars($jurusan).'">';
        
        echo '<button type="submit" class="btn-back">Kembali ke Form</button>';
        echo '</form>';

    } else {
        echo "<h2>Akses Ditolak</h2>";
        echo "<p>Silakan isi form terlebih dahulu.</p>";
        echo '<a href="form.php"><button class="btn-back">Ke Halaman Form</button></a>';
    }
    ?>
</div>

</body>
</html>