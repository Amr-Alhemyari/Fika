<link rel="stylesheet" href="../nav/nav.css">
<?php
// Eenvoudige database-verbinding (PDO) zodat elke pagina $pdo kan gebruiken.
// Pas aan als jouw XAMPP gegevens anders zijn.
if (!isset($pdo)) {
  try {
    $dbHost = getenv('DB_HOST') ?: '127.0.0.1';
    $dbName = getenv('DB_NAME') ?: 'fika';
    $dbUser = getenv('DB_USER') ?: 'root';
    $dbPass = getenv('DB_PASS') ?: '';
    $dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
  } catch (Throwable $e) {
    // In productie: laat geen fouten zien. Lokaal: eventueel een korte melding.
    // echo 'DB connection failed';
  }
}
?>
<a href="../index.php">
  <img src="../nav/kordaat-technolab-header-1200x627 (1).jpg" alt="Technolab Logo" style="height: 80px; width: auto;">
</a>

<?php
  // Bepaal welke pagina nu open is (bijv. "fikarad.php").
  // Hiermee zetten we het juiste menu-item op 'actief'.
  $current = basename($_SERVER['PHP_SELF']); // bijv. "fikarad.php"
?>
<nav class="main-nav">
  <!-- Menu-links naar de verschillende pagina's -->
  <a href="../html/fikarad.php" class="nav-link <?= $current === 'fikarad.php' ? 'active' : '' ?>">Rad</a>
  <a href="../html/fikaland.php" class="nav-link <?= $current === 'fikaland.php' ? 'active' : '' ?>">Land</a>
  <a href="../html/fikaingredient.php" class="nav-link <?= $current === 'fikaingredient.php' ? 'active' : '' ?>">Ingredient</a>
  <a href="../html/fikaresultaten.php" class="nav-link <?= $current === 'fikaresultaten.php' ? 'active' : '' ?>">Resultaten</a>
  <a href="../html/fikalogboek.php" class="nav-link <?= $current === 'fikalogboek.php' ? 'active' : '' ?>">Logboek</a>
</nav>
