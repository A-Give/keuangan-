<nav class="navbar">
  <div class="nav-left">
    <a href="index.php">Keuangan</a>
    <a href="tabungan.php">Tabungan</a>
    <a href="tugas.php">Tugas</a>
    <a href="aktivitas.php">Aktivitas</a>
  </div>

  <div class="nav-right">
    <span class="user-info">👤 <?= $_SESSION['user'] ?></span>
    <a href="logout.php" class="logout">Logout</a>
  </div>
</nav>
