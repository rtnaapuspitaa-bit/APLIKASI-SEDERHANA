<?php
session_start();
session_destroy();
header("Location: index.php");
exit();
?>
<br><br><a href="home.php">Kembali Ke Home</a>