<?php
require_once __DIR__ . '/../db.php';
$pdo = fika_pdo();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

/*
|--------------------------------------------------------------------------
| POST – nieuwe Fika sessie starten
|--------------------------------------------------------------------------
*/
if ($method === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO sessions (created_at) VALUES (NOW())");
    $stmt->execute();

    json_out([
        'session_id' => (int)$pdo->lastInsertId()
    ], 201);
}

/*
|--------------------------------------------------------------------------
| GET – sessie ophalen (voor picks / resultaten)
|--------------------------------------------------------------------------
*/
if ($method === 'GET') {
    $sid = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$sid) {
        json_out(['error' => 'Missing or invalid id'], 400);
    }

    /* ------------------------
       Sessie info
    ------------------------- */
    $stmt = $pdo->prepare("
        SELECT id, created_at, scheduled_date, finalized_at
        FROM sessions
        WHERE id = ?
    ");
    $stmt->execute([$sid]);
    $session = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$session) {
        json_out(['error' => 'Session not found'], 404);
    }

    /* ------------------------
       ✅ GEKOZEN WERKNEMERS
    ------------------------- */
    $stmt = $pdo->prepare("
        SELECT
            w.id,
            CONCAT(
                w.voornaam,
                ' ',
                IFNULL(CONCAT(w.tussenvoegsel, ' '), ''),
                w.achternaam
            ) AS name
        FROM session_werknemers sw
        JOIN werknemers w ON w.id = sw.werknemer_id
        WHERE sw.session_id = ?
        ORDER BY name
    ");
    $stmt->execute([$sid]);
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /* ------------------------
       ✅ GEKOZEN LAND
    ------------------------- */
    $stmt = $pdo->prepare("
        SELECT country_name
        FROM session_country
        WHERE session_id = ?
        LIMIT 1
    ");
    $stmt->execute([$sid]);
    $country = $stmt->fetchColumn() ?: null;

    /* ------------------------
       ✅ GEKOZEN INGREDIËNTEN
    ------------------------- */
    $stmt = $pdo->prepare("
        SELECT ingredient_name
        FROM session_ingredients
        WHERE session_id = ?
        ORDER BY id
    ");
    $stmt->execute([$sid]);
    $ingredients = array_column(
        $stmt->fetchAll(PDO::FETCH_ASSOC),
        'ingredient_name'
    );

    json_out([
        'session'     => $session,
        'employees'   => $employees,
        'country'     => $country,
        'ingredients' => $ingredients
    ]);
}

json_out(['error' => 'Unsupported method'], 405);
