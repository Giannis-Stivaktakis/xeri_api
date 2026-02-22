<?php
// players/players_create.php

require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../helpers/response_helper.php';

$body = read_json_body();
$name = trim((string)($body['name'] ?? ''));

if ($name === '' || mb_strlen($name) > 50) {
    json_response([
        'ok' => false,
        'error' => 'INVALID_NAME',
        'message' => 'Name is required (max 50 chars).'
    ], 400);
}

$chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
$token = '';
for ($i = 0; $i < 15; $i++) {
    $token .= $chars[random_int(0, strlen($chars) - 1)];
}


$pdo = db();
$stmt = $pdo->prepare("INSERT INTO players (name, token) VALUES (?, ?)");
$stmt->execute([$name, $token]);

$playerId = (int)$pdo->lastInsertId();

json_response([
    'ok' => true,
    'player_id' => $playerId,
    'name' => $name,
    'token' => $token
], 201);
