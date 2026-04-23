<?php
session_start();

// Mengecek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body style="text-align:center;" >
<div class="container">
    <h1>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h1>
    <h2>Pilih Fitur Yang Diinginkan <br> 
    Pada Pengelolaan Barang UMKM:</h2>
    
    <div class="dashboard">
        <a href="tambahbarang.php">
            <i class="fas fa-plus-circle"> Tambah Data Barang</i>
        </a>
        <a href="ubahbarang.php">
            <i class="fas fa-edit"> Ubah Data Barang</i>
        </a>
        <a href="hapusbarang.php">
            <i class="fas fa-trash-alt"> Hapus Data Barang</i> 
        </a>
        <a href="caribarang.php">
            <i class="fas fa-search"> Cari Data Barang</i> 
        </a>
        <a href="tampilbarang.php">
            <i class="fas fa-table"> Tampilkan Data Barang</i> 
        </a>
        <a href="logout.php">
            <i class="fas fa-logout"> Log Out</i>
        </a>
    </div>
</div>

</body>
</html>
