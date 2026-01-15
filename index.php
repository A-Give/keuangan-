<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

/* ================= RESET SEMUA DATA ================= */
if (isset($_POST['reset'])) {
    mysqli_query($conn, "DELETE FROM transaksi WHERE user='$_SESSION[user]'");
    header("Location: index.php");
    exit;
}

/* ================= TAMBAH TRANSAKSI ================= */
if (isset($_POST['tambah'])) {

    // BERSIHKAN FORMAT 100.000 -> 100000
    $jumlah = str_replace('.', '', $_POST['jumlah']);

    mysqli_query($conn, "
        INSERT INTO transaksi (tgl, jenis, nominal, ket, user)
        VALUES (
            '$_POST[tgl]',
            '$_POST[jenis]',
            '$jumlah',
            '$_POST[ket]',
            '$_SESSION[user]'
        )
    ");
    header("Location: index.php");
    exit;
}

/* ================= HAPUS TRANSAKSI ================= */
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM transaksi WHERE id='$_GET[hapus]'");
    header("Location: index.php");
    exit;
}

/* ================= HITUNG SALDO ================= */
$saldo = 0;
$qs = mysqli_query($conn,"
  SELECT jenis, nominal FROM transaksi
  WHERE user='$_SESSION[user]'
");

while($r = mysqli_fetch_assoc($qs)){
  $j = strtolower(trim($r['jenis']));
  if($j == 'masuk' || $j == 'pemasukan'){
    $saldo += $r['nominal'];
  } else {
    $saldo -= $r['nominal'];
  }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Catatan Keuangan</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body>

<?php include "menu.php"; ?>

<div class="container">

  <!-- ================= KIRI ================= -->
  <div class="left">

    <div class="saldo-box">
      💰 Saldo Saat Ini<br>
      <strong>Rp <?= number_format($saldo) ?></strong>
    </div>

    <form method="post" class="card">
      <h3>Tambah Transaksi</h3>

      <input type="date" name="tgl" required>

      <select name="jenis" required>
        <option value="masuk">Pemasukan</option>
        <option value="keluar">Pengeluaran</option>
      </select>

      <input name="jumlah" placeholder="Jumlah (contoh: 100.000)" required>
      <input name="ket" placeholder="Keterangan">

      <button name="tambah">Simpan</button>
    </form>

    <form method="post" class="card">
      <button name="reset" class="reset-btn"
        onclick="return confirm('Yakin mau hapus semua data?')">
        🔥 Reset Semua Data
      </button>
    </form>

    <div class="color-box">
      <label>🎨 Ganti Warna Background</label>
      <input type="color" onchange="setBg(this.value)">
    </div>

  </div>

  <!-- ================= KANAN ================= -->
  <div class="right card">
    <h3>📄 Riwayat Transaksi</h3>

<?php
$q = mysqli_query($conn, "
    SELECT * FROM transaksi
    WHERE user='$_SESSION[user]'
    ORDER BY tgl DESC
");

$bulan_lama = "";

while ($d = mysqli_fetch_assoc($q)) {

    $bulan = date("F Y", strtotime($d['tgl']));
    $tgl   = date("Y-m-d", strtotime($d['tgl']));

    if ($bulan != $bulan_lama) {
        echo "<h4 class='bulan'>$bulan</h4>";
        $bulan_lama = $bulan;
    }

    $jenis = strtolower(trim($d['jenis']));

    if ($jenis == "masuk" || $jenis == "pemasukan") {
        $warna = "plus";
        $tanda = "+";
    } else {
        $warna = "minus";
        $tanda = "-";
    }

    echo "
    <div class='row'>
      <div>
        <small>$tgl</small><br>
        {$d['ket']}
      </div>
      <div class='nominal $warna'>
        $tanda Rp " . number_format($d['nominal']) . "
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
