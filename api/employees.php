<?php
require_once __DIR__ . '/../db.php';
$pdo = fika_pdo();

header('Content-Type: application/json');

// Hulpfunctie: volgende woensdag
function getNextFikaWednesday(): DateTime {
    $today = new DateTime('today');
    $dow = (int)$today->format('N'); // 1=ma, 7=zo
    if ($dow <= 3) {
        return new DateTime('this wednesday');
    }
    return new DateTime('next wednesday');
}

// GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $fikaDate = getNextFikaWednesday();
    $week = (int)$fikaDate->format('W');
    $year = (int)$fikaDate->format('o');

    // Haal werknemers op die woensdag werken en niet afwezig zijn
    $stmt = $pdo->prepare("
        SELECT 
            w.id,
            CONCAT(w.voornaam) AS name
        FROM werknemers w
        LEFT JOIN week_planning wp
          ON wp.werknemer_id = w.id
         AND wp.jaar = :year
         AND wp.weeknummer = :week
         AND wp.dag = 'wo'
         AND wp.status != 'Aanwezig'
        WHERE w.active = 1
          AND w.werkdag_wo = 1
          AND wp.id IS NULL
        ORDER BY w.voornaam
    ");

    $stmt->execute([
        ':week' => $week,
        ':year' => $year
    ]);

    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'fika_date' => $fikaDate->format('Y-m-d'),
        'week' => $week,
        'year' => $year,
        'employees' => $employees
    ]);
    exit;
}

// Anders fout
echo json_encode(['error' => 'Unsupported method'], JSON_PRETTY_PRINT);
exit;
