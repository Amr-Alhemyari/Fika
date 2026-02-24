<?php
require_once __DIR__ . '/../db.php';
$pdo = fika_pdo();

$method = $_SERVER['REQUEST_METHOD'] ?? 'POST';

/**
 * POST  = toevoegen (werknemer / land / ingrediënt)
 * DELETE = verwijderen
 */

if ($method === 'POST') {
    $b = read_json_body();

    $sid   = (int)($b['session_id'] ?? 0);
    $type  = $b['type'] ?? '';
    $value = trim($b['value'] ?? '');

    if ($sid <= 0 || $type === '' || $value === '') {
        json_out(['error' => 'Invalid input'], 400);
    }

    /* =======================
       WERKNEMER TOEVOEGEN
       ======================= */
    if ($type === 'employee') {
        $employeeId = isset($b['employee_id']) ? (int)$b['employee_id'] : 0;
        if ($employeeId <= 0) {
            json_out(['error' => 'employee_id is verplicht voor employee-picks'], 400);
        }

        $pdo->beginTransaction();
        try {
            // Controleer of de werknemer bestaat
            $sel = $pdo->prepare('SELECT id FROM werknemers WHERE id = ?');
            $sel->execute([$employeeId]);
            $werknemerId = (int)$sel->fetchColumn();
            if ($werknemerId <= 0) {
                $pdo->rollBack();
                json_out(['error' => 'Onbekende werknemer_id'], 400);
            }

            // Max 3 werknemers per sessie
            $cnt = $pdo->prepare(
                'SELECT COUNT(*) FROM session_werknemers WHERE session_id = ?'
            );
            $cnt->execute([$sid]);
            if ((int)$cnt->fetchColumn() >= 3) {
                $pdo->rollBack();
                json_out(['error' => 'Maximaal 3 werknemers per sessie'], 400);
            }

            // Geen dubbele werknemer in sessie
            $chk = $pdo->prepare(
                'SELECT 1 FROM session_werknemers WHERE session_id = ? AND werknemer_id = ?'
            );
            $chk->execute([$sid, $werknemerId]);
            if ($chk->fetchColumn()) {
                $pdo->commit();
                json_out(['ok' => true, 'duplicate' => true]);
            }

            // Koppelen werknemer aan sessie
            $add = $pdo->prepare(
                'INSERT INTO session_werknemers (session_id, werknemer_id) VALUES (?, ?)'
            );
            $add->execute([$sid, $werknemerId]);

            $pdo->commit();
            json_out(['ok' => true, 'werknemer_id' => $werknemerId]);

        } catch (Throwable $e) {
            $pdo->rollBack();
            json_out(['error' => 'Failed employee insert'], 500);
        }
    }

    /* =======================
       LAND INSTELLEN
       ======================= */
    if ($type === 'country') {
        $stmt = $pdo->prepare(
            'INSERT INTO session_country (session_id, country_name)
             VALUES (?, ?)
             ON DUPLICATE KEY UPDATE country_name = VALUES(country_name)'
        );
        $stmt->execute([$sid, $value]);

        json_out(['ok' => true]);
    }

    /* =======================
       INGREDIËNT TOEVOEGEN
       ======================= */
    if ($type === 'ingredient') {
        $stmt = $pdo->prepare(
            'INSERT INTO session_ingredients (session_id, ingredient_name)
             VALUES (?, ?)'
        );
        $stmt->execute([$sid, $value]);

        json_out(['ok' => true, 'id' => (int)$pdo->lastInsertId()]);
    }

    json_out(['error' => 'Unknown type'], 400);
}

/* =======================
   DELETE
   ======================= */
if ($method === 'DELETE') {
    $sid   = (int)($_GET['session_id'] ?? 0);
    $type  = $_GET['type'] ?? '';
    $value = trim($_GET['value'] ?? '');

    if ($sid <= 0 || $type === '') {
        json_out(['error' => 'Invalid'], 400);
    }

    if ($type === 'employee') {
        $employeeId = isset($_GET['employee_id']) ? (int)$_GET['employee_id'] : 0;
        if ($employeeId <= 0) {
            json_out(['error' => 'employee_id is verplicht voor employee-delete'], 400);
        }

        $stmt = $pdo->prepare(
            'DELETE FROM session_werknemers
             WHERE session_id = ? AND werknemer_id = ?'
        );
        $stmt->execute([$sid, $employeeId]);
        json_out(['ok' => true]);
    }

    if ($type === 'country') {
        $pdo->prepare('DELETE FROM session_country WHERE session_id = ?')
            ->execute([$sid]);
        json_out(['ok' => true]);
    }

    if ($type === 'ingredient') {
        $pdo->prepare(
            'DELETE FROM session_ingredients
             WHERE session_id = ? AND ingredient_name = ? LIMIT 1'
        )->execute([$sid, $value]);
        json_out(['ok' => true]);
    }

    json_out(['error' => 'Unknown type'], 400);
}

json_out(['error' => 'Unsupported method'], 405);
