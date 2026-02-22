<?php
// games/games_create.php

require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../helpers/response_helper.php';
require_once __DIR__ . '/../helpers/session_helper.php';

$player1Id = require_login();

$pdo = db();

// Ένας παίκτης να μην ανοίγει 10 games κατά λάθος
$stmt = $pdo->prepare("SELECT id FROM games WHERE status='waiting' AND player1_id=? LIMIT 1");
$stmt->execute([$player1Id]);
$existing = $stmt->fetchColumn();
if ($existing) {
    json_response([
        'ok' => true,
        'message' => 'Waiting game already exists for this player.',
        'game_id' => (int)$existing,
        'status' => 'waiting'
    ]);
}

$stmt = $pdo->prepare("INSERT INTO games (status, player1_id) VALUES ('waiting', ?)");
$stmt->execute([$player1Id]);
$gameId = (int)$pdo->lastInsertId();

json_response([
    'ok' => true,
    'game_id' => $gameId,
    'status' => 'waiting',
    'message' => 'Game created. Waiting for player2 to join.'
], 201);
