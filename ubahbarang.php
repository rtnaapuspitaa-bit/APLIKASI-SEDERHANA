<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Barang</title>
    <link rel="stylesheet" href="ubahbarang.css">
</head>
<body>
    <div class="container">
    <form method="POST">
    <h2>Ubah Data Barang</h2>
        <label>Barang Lama:</label>
        <input type="text" name="barang_lama" required><br><br>
        <label>Barang Baru:</label><br>
        <input type="text" name="barang_baru" required><br><br>
        <input type="submit" value="Ubah Barang">
        <br><a href="home.php">Kembali Ke Home</a><br><br>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $barang_lama = $_POST['barang_lama'];
            $barang_baru = $_POST['barang_baru'];

            $file = file("barang.txt");
            $file_updated = false;

            foreach ($file as &$line) {
                $data = explode(",", trim($line));
                if ($data[0] == $barang_lama) {
                    $data[0] = $barang_baru;
                    $line = implode(",", $data) . "\n";
                    $file_updated = true;
                }
            }

            if ($file_updated) {
                file_put_contents("barang.txt", implode("", $file));
                echo "Data Barang Berhasil Diubah.";
            } else {
                echo "Barang Tidak Ditemukan.";
            }
        }
        ?>
    </form>
    </div>
</body>
</html>


