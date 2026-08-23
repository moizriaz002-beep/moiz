<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

require_login_json();
header('Content-Type: application/json');

const STATUSES = ['lead', 'contacted', 'active', 'past'];
const PLATFORMS = ['fiverr', 'whatsapp', 'instagram', 'other'];

function fail(string $message, int $code = 400): void {
    http_response_code($code);
    echo json_encode(['error' => $message]);
    exit;
}

function read_json_body(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function clean_client_input(array $in): array {
    $name = trim((string)($in['name'] ?? ''));
    $chatLink = trim((string)($in['chat_link'] ?? ''));
    $status = (string)($in['status'] ?? 'lead');
    $platform = (string)($in['platform'] ?? 'other');

    if ($name === '') {
        fail('Client name is required.');
    }
    if ($chatLink === '' || !filter_var($chatLink, FILTER_VALIDATE_URL)) {
        fail('A valid chat link (URL) is required.');
    }
    if (!in_array($status, STATUSES, true)) {
        fail('Invalid status.');
    }
    if (!in_array($platform, PLATFORMS, true)) {
        fail('Invalid platform.');
    }

    return [
        'name' => $name,
        'platform' => $platform,
        'chat_link' => $chatLink,
        'status' => $status,
        'project_name' => trim((string)($in['project_name'] ?? '')),
        'project_description' => trim((string)($in['project_description'] ?? '')),
        'budget' => trim((string)($in['budget'] ?? '')),
        'deadline' => trim((string)($in['deadline'] ?? '')),
        'notes' => trim((string)($in['notes'] ?? '')),
        'follow_up_date' => trim((string)($in['follow_up_date'] ?? '')),
    ];
}

$pdo = get_db();
$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

if ($action === 'list' && $method === 'GET') {
    $stmt = $pdo->query('SELECT * FROM clients ORDER BY updated_at DESC');
    echo json_encode(['clients' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    exit;
}

if ($action === 'create' && $method === 'POST') {
    $data = clean_client_input(read_json_body());
    $now = gmdate('c');

    $stmt = $pdo->prepare(
        'INSERT INTO clients
            (name, platform, chat_link, status, project_name, project_description, budget, deadline, notes, follow_up_date, created_at, updated_at)
         VALUES
            (:name, :platform, :chat_link, :status, :project_name, :project_description, :budget, :deadline, :notes, :follow_up_date, :created_at, :updated_at)'
    );
    $stmt->execute($data + ['created_at' => $now, 'updated_at' => $now]);

    $id = (int)$pdo->lastInsertId();
    $row = $pdo->prepare('SELECT * FROM clients WHERE id = ?');
    $row->execute([$id]);
    echo json_encode(['client' => $row->fetch(PDO::FETCH_ASSOC)]);
    exit;
}

if ($action === 'update' && $method === 'POST') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) {
        fail('Missing client id.');
    }

    $exists = $pdo->prepare('SELECT id FROM clients WHERE id = ?');
    $exists->execute([$id]);
    if (!$exists->fetch()) {
        fail('Client not found.', 404);
    }

    $data = clean_client_input(read_json_body());
    $data['id'] = $id;
    $data['updated_at'] = gmdate('c');

    $stmt = $pdo->prepare(
        'UPDATE clients SET
            name = :name,
            platform = :platform,
            chat_link = :chat_link,
            status = :status,
            project_name = :project_name,
            project_description = :project_description,
            budget = :budget,
            deadline = :deadline,
            notes = :notes,
            follow_up_date = :follow_up_date,
            updated_at = :updated_at
         WHERE id = :id'
    );
    $stmt->execute($data);

    $row = $pdo->prepare('SELECT * FROM clients WHERE id = ?');
    $row->execute([$id]);
    echo json_encode(['client' => $row->fetch(PDO::FETCH_ASSOC)]);
    exit;
}

if ($action === 'delete' && $method === 'POST') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) {
        fail('Missing client id.');
    }
    $stmt = $pdo->prepare('DELETE FROM clients WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode(['ok' => true]);
    exit;
}

fail('Unknown action.', 404);
