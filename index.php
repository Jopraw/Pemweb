<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Biodata Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
session_start();

// Inisialisasi array untuk menyimpan data mahasiswa jika belum ada
if (!isset($_SESSION['mahasiswa'])) {
    $_SESSION['mahasiswa'] = [];
}

// Proses form biodata (metode POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data_baru = [
        'nama' => htmlspecialchars($_POST['nama']),
        'nim' => htmlspecialchars($_POST['nim']),
        'prodi' => htmlspecialchars($_POST['prodi']),
        'jenis_kelamin' => htmlspecialchars($_POST['jenis_kelamin']),
        'hobi' => isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : '',
        'alamat' => htmlspecialchars($_POST['alamat'])
    ];
    // Tambahkan data baru ke array session
    $_SESSION['mahasiswa'][] = $data_baru;
    // Redirect untuk mencegah form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<div class="container">
    <h2>Form Biodata Mahasiswa</h2>
    <form action="" method="post">
        <div class="form-group">
            <label for="nama">Nama Lengkap:</label>
            <input type="text" id="nama" name="nama" required>
        </div>
        <div class="form-group">
            <label for="nim">NIM:</label>
            <input type="text" id="nim" name="nim" required>
        </div>
        <div class="form-group">
            <label for="prodi">Program Studi:</label>
            <select id="prodi" name="prodi" required>
                <option value="">Pilih Program Studi</option>
                <option value="Informatika">Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
                <option value="Teknik Elektro">Teknik Elektro</option>
            </select>
        </div>
        <div class="form-group">
            <label>Jenis Kelamin:</label>
            <div class="radio-group">
                <input type="radio" id="laki-laki" name="jenis_kelamin" value="Laki-laki" required>
                <label for="laki-laki">Laki-laki</label>
                <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan">
                <label for="perempuan">Perempuan</label>
            </div>
        </div>
            <div class="form-group">
                <label>Hobi:</label>
                <div class="checkbox-group">
        <input type="checkbox" id="membaca" name="hobi[]" value="Membaca">
        <label for="membaca">Membaca</label>

        <input type="checkbox" id="olahraga" name="hobi[]" value="Olahraga">
        <label for="olahraga">Olahraga</label>

        <input type="checkbox" id="menulis" name="hobi[]" value="Menulis">
        <label for="menulis">Menulis</label>

        <input type="checkbox" id="bermain-musik" name="hobi[]" value="Bermain Musik">
        <label for="bermain-musik">Bermain Musik</label>

        <input type="checkbox" id="memasak" name="hobi[]" value="Memasak">
        <label for="memasak">Memasak</label>

        <input type="checkbox" id="fotografi" name="hobi[]" value="Fotografi">
        <label for="fotografi">Fotografi</label>    
    </div>

        </div>
        <div class="form-group">
            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" rows="4" required></textarea>
        </div>
        <button type="submit">Kirim Data</button>
    </form>
</div>

<div class="container">
    <h2>Daftar Semua Mahasiswa</h2>
    <?php if (!empty($_SESSION['mahasiswa'])): ?>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <th>Jenis Kelamin</th>
                    <th>Hobi</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['mahasiswa'] as $mhs): ?>
                    <tr>
                        <td><?php echo $mhs['nama']; ?></td>
                        <td><?php echo $mhs['nim']; ?></td>
                        <td><?php echo $mhs['prodi']; ?></td>
                        <td><?php echo $mhs['jenis_kelamin']; ?></td>
                        <td><?php echo $mhs['hobi']; ?></td>
                        <td><?php echo $mhs['alamat']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Belum ada data mahasiswa.</p>
    <?php endif; ?>
</div>

<div class="container">
    <h2>Form Pencarian</h2>
    <form action="" method="get">
        <div class="form-group">
            <label for="keyword">Kata Kunci Pencarian:</label>
            <input type="text" id="keyword" name="keyword">
        </div>
        <button type="submit">Cari</button>
    </form>

    <?php
    if (isset($_GET['keyword']) && !empty($_GET['keyword'])):
        $keyword = strtolower(htmlspecialchars($_GET['keyword']));
        $hasil_pencarian = [];
        
        foreach ($_SESSION['mahasiswa'] as $mhs) {
            // Mencari kata kunci di setiap field
            if (
                strpos(strtolower($mhs['nama']), $keyword) !== false ||
                strpos(strtolower($mhs['nim']), $keyword) !== false ||
                strpos(strtolower($mhs['prodi']), $keyword) !== false
            ) {
                $hasil_pencarian[] = $mhs;
            }
        }
    ?>
    <h3>Hasil Pencarian: "<?php echo htmlspecialchars($_GET['keyword']); ?>"</h3>
    <?php if (!empty($hasil_pencarian)): ?>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <th>Jenis Kelamin</th>
                    <th>Hobi</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hasil_pencarian as $mhs_cari): ?>
                    <tr>
                        <td><?php echo $mhs_cari['nama']; ?></td>
                        <td><?php echo $mhs_cari['nim']; ?></td>
                        <td><?php echo $mhs_cari['prodi']; ?></td>
                        <td><?php echo $mhs_cari['jenis_kelamin']; ?></td>
                        <td><?php echo $mhs_cari['hobi']; ?></td>
                        <td><?php echo $mhs_cari['alamat']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Tidak ada data yang cocok dengan kata kunci tersebut.</p>
    <?php endif; ?>
    <?php endif; ?>
</div>

</body>
</html> 