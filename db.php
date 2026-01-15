<?php
$conn = mysqli_connect(
  "sql211.infinityfree.com",
  "if0_40902266",
  "Agif30042005V",
  "if0_40902266_keuangan"
);

if (!$conn) {
  die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
