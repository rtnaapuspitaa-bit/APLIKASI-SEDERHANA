<!DOCTYPE html>
<html lang="en">
<head>
    <title>Cari Barang</title>
    <link rel="stylesheet" href="caribarang.css">
</head>
<body>
    <div class="container">
    <form method="POST">
        <h1>Cari Barang</h1>
        <label>Nama Barang:</label>
            <input type="text" name="barang" required><br><br>
        <input type="submit" value="Cari"><br>
        <p><a href="home.php">Kembali Ke Home</a></p>
    </form><br>

    <?php 
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $namabarang = $_POST['barang']; 

        // Membaca file barang.txt
        $file = file("barang.txt");
        $hasil = [];

        foreach ($file as $line) {
            list($barang, $harga, $stok) = explode(',', trim($line));

            // Pencarian berdasarkan nama, harga, dan stok
            if (stripos($barang, $namabarang) !== false) {
                $hasil[] = $line;  // Menambahkan hasil yang ditemukan
            }
        }
    }
    ?>

    <?php if (isset($hasil) && count($hasil) > 0): ?>
        <h2>Hasil Pencarian</h2>
        <table>
            <tr>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
            <?php
            foreach ($hasil as $barang) {
                list($nama, $harga, $stok) = explode(',', $barang);
                echo "<tr>
                        <td>$nama</td>
                        <td>$harga</td>
                        <td>$stok</td>
                      </tr>";
            }
            ?>
        </table>
    <?php elseif (isset($hasil)): ?>
        <p>Barang Tidak Ditemukan.</p>
    <?php endif; ?>
    </div>
</body>
</html>
