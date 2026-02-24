<?php
require_once __DIR__ . '/../db.php';
$pdo = fika_pdo();

// Alleen POST requests toestaan
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    json_out(['error' => 'Method not allowed'], 405);
}

// Lees JSON body
$b = read_json_body();
$sid = (int)($b['session_id'] ?? 0);
$date = trim($b['scheduled_date'] ?? '');

if ($sid <= 0) {
    json_out(['error' => 'Missing session_id'], 400);
}

// Optioneel: datum validatie (YYYY-MM-DD)
if ($date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    json_out(['error' => 'Invalid date format, expected YYYY-MM-DD'], 400);
}

// Voorkom dubbele FIKA op dezelfde datum
if ($date !== '') {
    $chk = $pdo->prepare('SELECT COUNT(*) FROM sessions WHERE scheduled_date = ? AND id <> ?');
    $chk->execute([$date, $sid]);
    if ((int)$chk->fetchColumn() > 0) {
        json_out(['error' => 'Datum is al ingepland voor een andere FIKA'], 409);
    }
}

// Rond sessie af: sla de datum op en zet finalized_at
$stmt = $pdo->prepare('UPDATE sessions SET scheduled_date = NULLIF(?,\'\'), finalized_at = NOW() WHERE id=?');
$stmt->execute([$date, $sid]);

json_out(['ok' => true]);
