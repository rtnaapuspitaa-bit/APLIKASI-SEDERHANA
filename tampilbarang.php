<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tampilkan Barang</title>
    <link rel="stylesheet" href="tampilbarang.css">
</head>
<body>
    <div class="container">
        <h1>Daftar Barang</h1>

        <!-- Tabel untuk menampilkan barang -->
        <?php
        // Membaca data dari file
        $file = file("barang.txt");
        if ($file && count($file) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($file as $line): ?>
                    <?php list($barang, $harga, $stok) = explode(',', trim($line)); ?>
                    <tr>
                        <td><?php echo htmlspecialchars($barang); ?></td>
                        <td><?php echo htmlspecialchars($harga); ?></td>
                        <td><?php echo htmlspecialchars($stok); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p class="no-data">Tidak ada data barang tersedia.</p>
        <?php endif; ?>
        <a href="home.php">Kembali ke Home</a>
    </div>
</body>
</html>
