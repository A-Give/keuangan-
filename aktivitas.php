<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

/* ================= TAMBAH AKTIVITAS ================= */
if (isset($_POST['tambah'])) {
    mysqli_query($conn,"
        INSERT INTO aktivitas (tgl, jam, aktivitas, ket, user)
        VALUES (
            '$_POST[tgl]',
            '$_POST[jam]',
            '$_POST[aktivitas]',
            '$_POST[ket]',
            '$_SESSION[user]'
        )
    ");
    header("Location: aktivitas.php");
    exit;
}

/* ================= HAPUS AKTIVITAS ================= */
if (isset($_GET['hapus'])) {
    mysqli_query($conn,"DELETE FROM aktivitas WHERE id='$_GET[hapus]'");
    header("Location: aktivitas.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Aktivitas</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body>

<?php include "menu.php"; ?>

<div class="container">

  <!-- ================= KIRI ================= -->
  <div class="left">

    <form method="post" class="card">
      <h3>Tambah Aktivitas</h3>

      <input type="date" name="tgl" required>
      <input type="time" name="jam" required>

      <input name="aktivitas" placeholder="Judul Aktivitas" required>
      <textarea name="ket" placeholder="Keterangan aktivitas (ngapain)" required></textarea>

      <button name="tambah">Simpan</button>
    </form>

    <div class="color-box">
      <label>🎨 Ganti Warna Background</label>
      <input type="color" onchange="setBg(this.value)">
    </div>

  </div>

  <!-- ================= KANAN ================= -->
  <div class="right card">
    <h3>📅 Aktivitas</h3>

<?php
$today   = date("Y-m-d");
$tomorrow = date("Y-m-d", strtotime("+1 day"));

/* ================= HARI INI ================= */
echo "<h4 class='bulan'>Hari Ini</h4>";
$q = mysqli_query($conn,"
  SELECT * FROM aktivitas
  WHERE user='$_SESSION[user]' AND tgl='$today'
  ORDER BY jam ASC
");
while($d = mysqli_fetch_assoc($q)){
  echo "
  <div class='row'>
    <div>
      <strong>{$d['aktivitas']}</strong><br>
      <small>📝 {$d['ket']}</small>
    </div>
    <div class='nominal plus'>
      ⏰ {$d['jam']}
      <a href='?hapus={$d['id']}'>❌</a>
    </div>
  </div>";
}

/* ================= BESOK ================= */
echo "<h4 class='bulan'>Besok</h4>";
$q = mysqli_query($conn,"
  SELECT * FROM aktivitas
  WHERE user='$_SESSION[user]' AND tgl='$tomorrow'
  ORDER BY jam ASC
");
while($d = mysqli_fetch_assoc($q)){
  echo "
  <div class='row'>
    <div>
      <strong>{$d['aktivitas']}</strong><br>
      <small>📝 {$d['ket']}</small>
    </div>
    <div class='nominal warning'>
      ⏰ {$d['jam']}
      <a href='?hapus={$d['id']}'>❌</a>
    </div>
  </div>";
}

/* ================= SELANJUTNYA ================= */
echo "<h4 class='bulan'>Selanjutnya</h4>";
$q = mysqli_query($conn,"
  SELECT * FROM aktivitas
  WHERE user='$_SESSION[user]' AND tgl > '$tomorrow'
  ORDER BY tgl ASC, jam ASC
");
while($d = mysqli_fetch_assoc($q)){
  echo "
  <div class='row'>
    <div>
      <strong>{$d['aktivitas']}</strong><br>
      <small>📝 {$d['ket']}</small><br>
      <small>📅 {$d['tgl']}</small>
    </div>
    <div class='nominal minus'>
      ⏰ {$d['jam']}
      <a href='?hapus={$d['id']}'>❌</a>
    </div>
  </div>";
}
?>

  </div>

</div>

</body>
</html>
