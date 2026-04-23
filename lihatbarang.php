<?php
$file = file("barang.txt");
echo "<h2>Daftar Barang:</h2>";
foreach ($file as $line) {
    echo "- " . trim($line) . "<br>";
}
?>
<br><a href="home.php">Kembali Ke Home</a>