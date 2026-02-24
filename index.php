<!DOCTYPE html>
<html lang="nl">
<!--
  Eenvoudige Fika-app voor het beheren van deelnemers.
  Gebruikt traditionele formulierverzending zonder onnodige JavaScript.
-->
<head>
  <meta charset="utf-8">
  <title>Fika - Technolab</title>
  <link rel="stylesheet" href="css/index.css">
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Noto+Sans:wght@400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/clickspark.css" />
  <style>
    .employee-list {
      list-style: none;
      padding: 0;
    }
    .employee-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px;
      border-bottom: 1px solid #eee;
    }
    .employee-actions {
      display: flex;
      gap: 5px;
    }
    .btn {
      padding: 5px 10px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .btn.primary {
      background: #4CAF50;
      color: white;
    }
    .btn.danger {
      background: #f44336;
      color: white;
    }
    .btn.small {
      padding: 3px 8px;
      font-size: 0.9em;
    }
    .empty {
      color: #666;
      font-style: italic;
      padding: 10px;
    }
  </style>
</head>

<body>
  <div class="aurora-background"></div>
  <div class="site-root">
    <header class="site-header dark">
      <link rel="stylesheet" href="nav/nav.css">
      <?php
      // Database verbinding
      try {
        $dbHost = getenv('DB_HOST') ?: '127.0.0.1';
        $dbName = getenv('DB_NAME') ?: 'technolab-dashboard';
        $dbUser = getenv('DB_USER') ?: 'root';
        $dbPass = getenv('DB_PASS') ?: '';
        $dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
        $pdo = new PDO($dsn, $dbUser, $dbPass, [
          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
      } catch (Throwable $e) {
        die('Database verbinding mislukt');
      }

      // Verwerk formulier acties
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['action'])) {
          try {
            switch ($_POST['action']) {
              case 'add':
                $name = trim($_POST['voornaam'] ?? '');
                if ($name) {
                  $stmt = $pdo->prepare('INSERT INTO werknemers(voornaam) VALUES(?)');
                  $stmt->execute([$name]);
                }
                break;

              case 'delete':
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                  $stmt = $pdo->prepare('UPDATE werknemers SET active = 0 WHERE id = ?');
                  $stmt->execute([$id]);
                }
                break;

              case 'restore':
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                  $stmt = $pdo->prepare('UPDATE werknemers SET active = 1 WHERE id = ?');
                  $stmt->execute([$id]);
                }
                break;

              case 'delete_permanent':
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                  $stmt = $pdo->prepare('DELETE FROM werknemers WHERE id = ?');
                  $stmt->execute([$id]);
                }
                break;
            }
            // Doorverwijzen om formulier opnieuw te versturen te voorkomen
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
          } catch (Exception $e) {
            $error = 'Er is iets misgegaan: ' . $e->getMessage();
          }
        }
      }

      // Haal actieve en inactieve medewerkers op
      $activeEmployees = $pdo->query('SELECT * FROM werknemers WHERE active = 1 ORDER BY voornaam')->fetchAll();
      $inactiveEmployees = $pdo->query('SELECT * FROM werknemers WHERE active = 0 ORDER BY voornaam')->fetchAll();
      ?>

      <a href="#">
        <img src="nav/kordaat-technolab-header-1200x627 (1).jpg" alt="Technolab Logo" style="height: 80px; width: auto;">
      </a>

      <?php
      $current = basename($_SERVER['PHP_SELF']);
      ?>
      <nav class="main-nav">
        <a href="html/fikarad.php" class="nav-link <?= $current === 'fikarad.php' ? 'active' : '' ?>">Rad</a>
        <a href="html/fikaland.php" class="nav-link <?= $current === 'fikaland.php' ? 'active' : '' ?>">Land</a>
        <a href="html/fikaingredient.php" class="nav-link <?= $current === 'fikaingredient.php' ? 'active' : '' ?>">Ingredient</a>
        <a href="html/fikaresultaten.php" class="nav-link <?= $current === 'fikaresultaten.php' ? 'active' : '' ?>">Resultaten</a>
        <a href="html/fikalogboek.php" class="nav-link <?= $current === 'fikalogboek.php' ? 'active' : '' ?>">Logboek</a>
      </nav>
    </header>

    <main class="main">
      <?php if (!empty($error)): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <div class="content-grid">
        <!-- Deel 1: Deelnemers toevoegen -->
        <div class="panel add-panel">
          <h3>Deelnemer toevoegen</h3>
          <form method="POST" class="add-form">
            <input type="hidden" name="action" value="add">
            <label for="name">Naam</label>
            <input type="text" id="name" name="name" placeholder="Naam invoeren" required>
            <button type="submit" class="btn primary big">Toevoegen</button>
          </form>
        </div>

        <!-- Deel 2: Lijst van deelnemers -->
        <div class="panel list-panel">
          <h3>Actieve deelnemers</h3>
          <ul class="employee-list">
            <?php if (empty($activeEmployees)): ?>
              <li class="empty">Geen actieve deelnemers</li>
            <?php else: ?>
              <?php foreach ($activeEmployees as $employee): ?>
                <li class="employee-item">
                  <span class="employee-name"><?= htmlspecialchars($employee['voornaam']) ?></span>
                  <div class="employee-actions">
                    <form method="POST" style="display: inline;">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= $employee['id'] ?>">
                      <button type="submit" class="btn small">Verwijderen</button>
                    </form>
                  </div>
                </li>
              <?php endforeach; ?>
            <?php endif; ?>
          </ul>

          <?php if (!empty($inactiveEmployees)): ?>
            <h4 style="margin: 20px 0 10px 0;">Inactieve deelnemers</h4>
            <ul class="employee-list">
              <?php foreach ($inactiveEmployees as $employee): ?>
                <li class="employee-item">
                  <span class="employee-name"><?= htmlspecialchars($employee['name']) ?></span>
                  <div class="employee-actions">
                    <form method="POST" style="display: inline;">
                      <input type="hidden" name="action" value="restore">
                      <input type="hidden" name="id" value="<?= $employee['id'] ?>">
                      <button type="submit" class="btn small">Herstellen</button>
                    </form>
                    <form method="POST" style="display: inline;">
                      <input type="hidden" name="action" value="delete_permanent">
                      <input type="hidden" name="id" value="<?= $employee['id'] ?>">
                      <button type="submit" class="btn small danger">Verwijderen</button>
                    </form>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>

          <div class="center-row">
            <a href="html/fikarad.php" class="btn primary big">Ga naar Rad</a>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script>
    // Eenvoudige bevestiging bij verwijderen
    document.addEventListener('submit', function(e) {
      if (!e.target.matches('form')) return;

      const form = e.target;
      const action = form.querySelector('input[name="action"]')?.value;

      if (action === 'delete_permanent' && !confirm('Weet je zeker dat je deze deelnemer permanent wilt verwijderen?')) {
        e.preventDefault();
      }
    });
  </script>
</body>

</html>

