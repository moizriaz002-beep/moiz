<?php
require_once __DIR__ . '/config.php';

session_name(SESSION_NAME);
session_start();

function is_logged_in(): bool {
    return !empty($_SESSION['authed']);
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_login_json(): void {
    if (!is_logged_in()) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Not authenticated']);
        exit;
    }
}
