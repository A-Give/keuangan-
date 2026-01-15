<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

/* ================= TAMBAH TABUNGAN ================= */
if (isset($_POST['simpan'])) {

    // BERSIHKAN FORMAT 100.000
    $jumlah = str_replace('.', '', $_POST['jumlah']);

    mysqli_query($conn,"
        INSERT INTO tabungan (tgl, jumlah, ket, user)
        VALUES (
            '$_POST[tgl]',
            '$jumlah',
            '$_POST[ket]',
            '$_SESSION[user]'
        )
    ");
    header("Location: tabungan.php");
    exit;
}

/* ================= HAPUS TABUNGAN ================= */
if (isset($_GET['hapus'])) {
    mysqli_query($conn,"DELETE FROM tabungan WHERE id='$_GET[hapus]'");
    header("Location: tabungan.php");
    exit;
}

/* ================= HITUNG SALDO TABUNGAN ================= */
$saldo = 0;
$qSaldo = mysqli_query($conn,"
  SELECT jumlah FROM tabungan
  WHERE user='$_SESSION[user]'
");
while($s = mysqli_fetch_assoc($qSaldo)){
  $saldo += $s['jumlah'];
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Tabungan</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body>

<?php include "menu.php"; ?>

<div class="container">

  <!-- ================= KIRI ================= -->
  <div class="left">

    <div class="saldo-box">
      💾 Saldo Tabungan<br>
      <strong>Rp <?= number_format($saldo) ?></strong>
    </div>

    <form method="post" class="card">
      <h3>Tambah Tabungan</h3>

      <input type="date" name="tgl" required>
      <input name="jumlah" placeholder="Jumlah (contoh: 100.000)" required>
      <input name="ket" placeholder="Keterangan">

      <button name="simpan">Simpan</button>
    </form>

    <div class="color-box">
      <label>🎨 Ganti Warna Background</label>
      <input type="color" onchange="setBg(this.value)">
    </div>

  </div>

  <!-- ================= KANAN ================= -->
  <div class="right card">
    <h3>📄 Riwayat Tabungan</h3>

<?php
$q = mysqli_query($conn,"
  SELECT * FROM tabungan
  WHERE user='$_SESSION[user]'
  ORDER BY tgl DESC
");

$bulan_lama = "";

while($d = mysqli_fetch_assoc($q)){

  $bulan = date("F Y", strtotime($d['tgl']));
  $tgl   = date("Y-m-d", strtotime($d['tgl']));

  if($bulan != $bulan_lama){
    echo "<h4 class='bulan'>$bulan</h4>";
    $bulan_lama = $bulan;
  }

  echo "
  <div class='row'>
    <div>
      <small>$tgl</small><br>
      {$d['ket']}
    </div>
    <div class='nominal plus'>
      + Rp ".number_format($d['jumlah'])."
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
