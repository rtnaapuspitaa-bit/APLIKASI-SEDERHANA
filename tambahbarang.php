<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="tambahbarang.css">
</head>
<body>
<form method="POST">
    <div class="container">
    <h2>Tambah Data Barang</h2><br>
        <label>Nama Barang:</label><br><br>
            <input type="text" name="barang" required><br><br>
        <label>Harga Barang:</label><br><br>
            <input type="number" name="harga" required><br><br>
        <label>Stok Barang:</label><br><br>
            <input type="number" name="stok" required><br><br>
        <input type="submit" value="Tambah Barang">
        <a href="home.php">Kembali Ke Home</a><br><br>
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $barang = trim($_POST['barang']); 
            $harga = (int)$_POST['harga'];
            $stok = (int)$_POST['stok'];
        
            if (!empty($barang) && $harga > 0 && $stok > 0) {
            
                $file = fopen("barang.txt", "a") or die("Tidak dapat membuka file!");
                $line = $barang . ",Rp " .  $harga . "," . $stok . PHP_EOL;
                fwrite($file, $line);
                fclose($file);
                echo "Data Barang Telah Ditambahkan.";
            } else {
                echo "Semua data harus diisi dengan benar.";
            }
        }
        ?>
    </form>
    </div>
</body>
</html>


