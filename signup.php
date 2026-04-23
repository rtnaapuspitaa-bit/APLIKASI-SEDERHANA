<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <form method="post" action="signup.php">
        <h1>SIGN UP</h1>
        <label>Username:</label>
            <input type="text" name="username" required><br><br>
        <label>Password:</label>
            <input type="password" name="password" required>
        <input type="submit" value="SIGNUP"><br><br>
        <?php if (isset($success)) { echo "<p style='color:green;'>$success</p>"; } ?>
        <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
        <p>Sudah punya akun? <a href="index.php">Login di sini</a></p>
    </form>
</body>
</html>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Input
    if (empty($username) || empty($password)) {
        $error = "Semua kolom harus diisi!";
    } else {
        $file = "pengguna.txt";
        $exists = false;

        // Cek username
        if (file_exists($file)) {
            $lines = file($file);
            foreach ($lines as $line) {
                list($user, ) = explode(" ", trim($line));
                if ($user == $username) {
                    $exists = true;
                    break;
                }
            }
        }

        if ($exists) {
            $error = "Username sudah terdaftar!";
        } else {
            // Tambahkan akun baru
            $handle = fopen($file, "a");
            fwrite($handle, $username . " " . $password . PHP_EOL);
            fclose($handle);
            $success = "Pendaftaran berhasil! <a href='login.php'>Login di sini</a>";
        }
    }
}
?>
