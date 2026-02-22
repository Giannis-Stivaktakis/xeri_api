<?php
// auth/auth_login.php

require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../helpers/response_helper.php';
require_once __DIR__ . '/../helpers/session_helper.php';

$body = read_json_body();
$token = trim((string)($body['token'] ?? ''));

if ($token === '' || !preg_match('/^[A-Za-z0-9]{15,}$/', $token)) {
    json_response([
        'ok' => false,
        'error' => 'INVALID_TOKEN',
        'message' => 'Token must be alphanumeric and at least 15 characters.'
    ], 400);
}


$pdo = db();
$stmt = $pdo->prepare("SELECT id, name FROM players WHERE token = ?");
$stmt->execute([$token]);
$p = $stmt->fetch();

if (!$p) {
    json_response([
        'ok' => false,
        'error' => 'UNAUTHORIZED',
        'message' => 'Invalid token.'
    ], 401);
}

set_logged_in_player((int)$p['id']);

json_response([
    'ok' => true,
    'player_id' => (int)$p['id'],
    'name' => $p['name']
]);
