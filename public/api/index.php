<?php
// API Recap Attività: GET = lettura pubblica, POST = inserimento (richiede l'header X-Admin-Token).
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function out($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$cfg = is_file(__DIR__ . '/config.php') ? require __DIR__ . '/config.php' : null;
if (!is_array($cfg)) out(['error' => 'configurazione mancante'], 500);

try {
    $db = new PDO(
        "mysql:host={$cfg['host']};dbname={$cfg['name']};charset=utf8mb4",
        $cfg['user'], $cfg['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    out(['error' => 'database non raggiungibile'], 500);
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    out([
        'types' => $db->query('SELECT name, color, unit FROM activity_types ORDER BY sort_order')->fetchAll(),
        'targets' => $db->query('SELECT t.target_year AS year, a.name AS type, t.target
                                 FROM targets t JOIN activity_types a ON a.id = t.type_id')->fetchAll(),
        'activities' => $db->query('SELECT a.activity_date AS date, t.name AS type, a.amount
                                    FROM activities a JOIN activity_types t ON t.id = a.type_id
                                    ORDER BY a.activity_date, a.id')->fetchAll(),
    ]);
}

if ($method === 'POST') {
    if (!password_verify($_SERVER['HTTP_X_ADMIN_TOKEN'] ?? '', $cfg['admin_hash'])) {
        out(['error' => 'non autorizzato'], 401);
    }
    $in = json_decode(file_get_contents('php://input'), true);
    $date = is_array($in) ? (string)($in['date'] ?? '') : '';
    $dt = DateTime::createFromFormat('!Y-m-d', $date);
    if (!$dt || $dt->format('Y-m-d') !== $date) out(['error' => 'data non valida (AAAA-MM-GG)'], 422);
    $amount = $in['amount'] ?? null;
    if ($amount !== null && (!is_numeric($amount) || $amount < 0 || $amount > 99999)) {
        out(['error' => 'valore non valido'], 422);
    }
    $st = $db->prepare('SELECT id FROM activity_types WHERE name = ?');
    $st->execute([(string)($in['type'] ?? '')]);
    $typeId = $st->fetchColumn();
    if (!$typeId) out(['error' => 'tipo di attività sconosciuto'], 422);
    $db->prepare('INSERT INTO activities (activity_date, type_id, amount) VALUES (?, ?, ?)')
       ->execute([$date, $typeId, $amount]);
    out(['id' => (int)$db->lastInsertId()], 201);
}

out(['error' => 'metodo non consentito'], 405);
