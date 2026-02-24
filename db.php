<?php
// Herbruikbare PDO-verbinding voor lokale XAMPP MySQL.
// Standaard: host=127.0.0.1, db=fika, user=root, wachtwoord="".
// Je kunt dit aanpassen met omgevingsvariabelen: DB_HOST, DB_NAME, DB_USER, DB_PASS.

function fika_pdo() {
    // Deze functie retourneert een PDO-verbinding met de database.
    // Als de verbinding al bestaat, wordt deze hergebruikt.
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dbHost = getenv('DB_HOST') ?: '127.0.0.1';
    $dbName = getenv('DB_NAME') ?: 'technolab-dashboard';
    $dbUser = getenv('DB_USER') ?: 'root';
    $dbPass = getenv('DB_PASS') ?: '';
    // DSN (Data Source Name) voor de MySQL-verbinding.
    $dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
    // Maak een nieuwe PDO-verbinding met de database.
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}

// json_out: hiermee sturen we netjes JSON terug naar de browser met een statuscode.
function json_out($data, int $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

// read_json_body: leest JSON uit het verzoek (bijv. van fetch in JavaScript).
function read_json_body() {
    $raw = file_get_contents('php://input');
    if (!$raw) return [];
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

?>
