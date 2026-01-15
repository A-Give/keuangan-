<?php
include "db.php";

if (isset($_POST['daftar'])) {
    $u = $_POST['user'];
    $p = password_hash($_POST['pass'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$u'");
    if (mysqli_num_rows($cek) > 0) {
        $err = "Username sudah ada";
    } else {
        mysqli_query($conn,
          "INSERT INTO users VALUES(NULL,'$u','$p')");
        header("Location: login.php");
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
<h2>Register</h2>
<?php if(isset($err)) echo $err; ?>
<input name="user" placeholder="Username" required>
<input name="pass" type="password" placeholder="Password" required>
<button name="daftar">Daftar</button>
</form>
</body>
</html>
