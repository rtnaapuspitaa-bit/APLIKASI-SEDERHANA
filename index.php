<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <form method="post" action="">
    <h1>LOGIN</h1>
        <label>Username:</label>
        <input type="text" name="username" required><br><br>
        <label>Password:</label>
        <input type="password" name="password" required><br>
        <input type="submit" value="LOGIN"><br><br>
        <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
        <p>Belum punya akun? <a href="signup.php">Daftar di sini</a></p>
    </form>
</body>
</html>
<?php
session_start();

// Fungsi untuk mengecek apakah username dan password valid
function validate_user($username, $password) {
    $file = fopen("pengguna.txt", "r");
    while (($line = fgets($file)) !== false) {
        list($user, $pass) = explode(" ", trim($line));
        if ($user == $username && $pass == $password) {
            return true;
        }
    }
    fclose($file);
    return false;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (validate_user($username, $password)) {
        $_SESSION['username'] = $username;
        header("Location: home.php");
        exit();
    } else {
        $error = "Username atau Password salah!";
    }
}
?>