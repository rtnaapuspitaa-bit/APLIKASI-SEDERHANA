<?php
if (!file_exists("barang.txt")) {
    $file = fopen("barang.txt", "w") or die("Tidak dapat membuat file!");
    fclose($file);
    echo "File barang.txt telah dibuat.";
} else {
    echo "File barang.txt sudah ada.";
}
?>
<br><br><a href="home.php">Kembali Ke Home</a>