<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Barang</title>
    <link rel="stylesheet" href="hapusbarang.css">
</head>
<body>
    <div class="container">
    <form method="POST">
    <h2>Hapus Data Barang</h2><br>
        <label>Nama Barang Yang Ingin Dihapus:</label>
        <input type="text" name="barang" required><br>
        <input type="submit" value="Hapus Barang"><br>
        <br><a href="home.php">Kembali Ke Home</a><br>
    
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $barang = trim($_POST['barang']);

        // Read the file into an array
        $file = file("barang.txt");
        $file_updated = false;

        // Loop through each line in the file
        foreach ($file as $key => $line) {
            // Split the line into components (name, price, quantity)
            list($item_name, $price, $quantity) = explode(",", trim($line));

            // Check if the item name matches
            if (strcasecmp($item_name, $barang) == 0) { // case-insensitive comparison
                unset($file[$key]); // Remove the item from the array
                $file_updated = true; // Mark that we updated the file
            }
        }

        // If we updated the file, write it back to disk
        if ($file_updated) {
            file_put_contents("barang.txt", implode("", $file));
            echo "Barang Berhasil Dihapus.";
        } else {
            echo "Barang Tidak Ditemukan.";
        }
    }
    ?>
    </form>
    </div>
</body>
</html>
