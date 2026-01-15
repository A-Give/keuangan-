<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
    $u = $_POST['user'];
    $p = $_POST['pass'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$u'");
    $d = mysqli_fetch_assoc($q);

    if ($d && password_verify($p, $d['password'])) {
        $_SESSION['user'] = $u;
        header("Location: index.php");
    } else {
        $err = "Login gagal";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body class="center">
<form method="post" class="card">
<h2>Login</h2>
<?php if(isset($err)) echo $err; ?>
<input name="user" placeholder="Username" required>
<input name="pass" type="password" placeholder="Password" required>
<button name="login">Login</button>
<a href="register.php">Daftar</a>
</form>
</body>
</html>
