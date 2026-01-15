<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

/* ================= TAMBAH TUGAS ================= */
if (isset($_POST['tambah'])) {
    mysqli_query($conn,"
        INSERT INTO tugas (judul, matkul, deadline, jenis, ket, user)
        VALUES (
            '$_POST[judul]',
            '$_POST[matkul]',
            '$_POST[deadline]',
            '$_POST[jenis]',
            '$_POST[ket]',
            '$_SESSION[user]'
        )
    ");
    header("Location: tugas.php");
    exit;
}

/* ================= HAPUS TUGAS ================= */
if (isset($_GET['hapus'])) {
    mysqli_query($conn,"DELETE FROM tugas WHERE id='$_GET[hapus]'");
    header("Location: tugas.php");
    exit;
}

/* ================= HITUNG JUMLAH TUGAS ================= */
$total = mysqli_num_rows(mysqli_query($conn,"
  SELECT id FROM tugas WHERE user='$_SESSION[user]'
"));
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Tugas</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body>

<?php include "menu.php"; ?>

<div class="container">

  <!-- ================= KIRI ================= -->
  <div class="left">

    <div class="saldo-box">
      📌 Total Tugas<br>
      <strong><?= $total ?> Tugas</strong>
    </div>

    <form method="post" class="card">
      <h3>Tambah Tugas</h3>

      <input name="judul" placeholder="Judul Tugas" required>
      <input name="matkul" placeholder="Mata Kuliah" required>

      <input type="date" name="deadline" required>

      <select name="jenis">
        <option>Kuliah</option>
        <option>Pribadi</option>
      </select>

      <textarea name="ket" placeholder="Keterangan (tugas bikin apa)" required></textarea>

      <button name="tambah">Simpan</button>
    </form>

    <div class="color-box">
      <label>🎨 Ganti Warna Background</label>
      <input type="color" onchange="setBg(this.value)">
    </div>

  </div>

  <!-- ================= KANAN ================= -->
  <div class="right card">
    <h3>📄 Daftar Tugas</h3>

<?php
$q = mysqli_query($conn,"
  SELECT * FROM tugas
  WHERE user='$_SESSION[user]'
  ORDER BY deadline ASC
");

$hari_ini = date("Y-m-d");

while($d = mysqli_fetch_assoc($q)){

  $deadline = $d['deadline'];

  // WARNA BERDASARKAN DEADLINE
  if($deadline < $hari_ini){
    $warna = "minus"; // lewat deadline
  } elseif($deadline == $hari_ini){
    $warna = "warning"; // hari ini
  } else {
    $warna = "plus"; // masih aman
  }

  echo "
  <div class='row'>
    <div>
      <strong>{$d['judul']}</strong><br>
      <small>📘 {$d['matkul']} | {$d['jenis']}</small><br>
      <small>📝 {$d['ket']}</small>
    </div>
    <div class='nominal $warna'>
      ⏰ {$d['deadline']}
      <a href='?hapus={$d['id']}'>❌</a>
    </div>
  </div>
  ";
}
?>

  </div>

</div>

</body>
</html>
