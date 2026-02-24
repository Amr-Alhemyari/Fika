<?php
require_once __DIR__ . '/../db.php';
$pdo = fika_pdo();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'POST') {
    // Verwijderen via POST (veiliger bij sommige servers dan DELETE met body).
    $b = read_json_body();
    $action = $b['action'] ?? '';
    if ($action === 'delete') {
        $sid = (int)($b['session_id'] ?? 0);
        if ($sid <= 0) json_out(['error' => 'Missing session_id'], 400);
        $stmt = $pdo->prepare('DELETE FROM sessions WHERE id = ?');
        $stmt->execute([$sid]);
        json_out(['ok' => true]);
    }
    json_out(['error' => 'Unknown action'], 400);
}

// Standaard: haal de nieuwste afgeronde sessies op voor het logboek.
$limit = max(1, (int)($_GET['limit'] ?? 50));
$rows = $pdo->query('SELECT * FROM v_logbook LIMIT ' . (int)$limit)->fetchAll();
json_out(['log' => $rows]);
?>
