<?php
// games/games_state.php

require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../helpers/response_helper.php';
require_once __DIR__ . '/../helpers/session_helper.php';

$viewerId = require_login();

if (!isset($GAME_ID) || $GAME_ID <= 0) {
    json_response(['ok' => false, 'error' => 'INVALID_GAME_ID'], 400);
}

$pdo = db();

// Game + names
$stmt = $pdo->prepare("
    SELECT g.*,
           p1.name AS p1_name,
           p2.name AS p2_name,
           pt.name AS turn_name
    FROM games g
    JOIN players p1 ON p1.id = g.player1_id
    LEFT JOIN players p2 ON p2.id = g.player2_id
    LEFT JOIN players pt ON pt.id = g.turn_player_id
    WHERE g.id = ?
");
$stmt->execute([$GAME_ID]);
$g = $stmt->fetch();

if (!$g) {
    json_response(['ok' => false, 'error' => 'GAME_NOT_FOUND'], 404);
}

// Deck count
$stmt = $pdo->prepare("SELECT COUNT(*) AS c FROM deck_cards WHERE game_id=?");
$stmt->execute([$GAME_ID]);
$deckCount = (int)($stmt->fetch()['c'] ?? 0);

// Table cards (ordered)
$stmt = $pdo->prepare("SELECT position, card FROM table_cards WHERE game_id=? ORDER BY position ASC");
$stmt->execute([$GAME_ID]);
$table = $stmt->fetchAll();

$tableCount = count($table);
$tableTop = $tableCount > 0 ? $table[$tableCount - 1]['card'] : null;

// Viewer hand
$stmt = $pdo->prepare("SELECT card FROM hands WHERE game_id=? AND player_id=? ORDER BY card ASC");
$stmt->execute([$GAME_ID, $viewerId]);
$hand = array_map(fn($r) => $r['card'], $stmt->fetchAll());

// Scores (current totals + xeri counters)
$stmt = $pdo->prepare("
    SELECT s.player_id, p.name, s.xeri_count, s.xeri_jack_count, s.total_score
    FROM scores s
    JOIN players p ON p.id = s.player_id
    WHERE s.game_id=?
    ORDER BY s.player_id ASC
");
$stmt->execute([$GAME_ID]);
$scores = $stmt->fetchAll();

json_response([
    'ok' => true,
    'game_id' => (int)$g['id'],
    'status' => $g['status'],
    'players' => [
        'player1' => ['id' => (int)$g['player1_id'], 'name' => $g['p1_name']],
        'player2' => $g['player2_id'] ? ['id' => (int)$g['player2_id'], 'name' => $g['p2_name']] : null
    ],
    'turn' => $g['turn_player_id'] ? ['id' => (int)$g['turn_player_id'], 'name' => $g['turn_name']] : null,
    'table' => [
        'count' => $tableCount,
        'top' => $tableTop
    ],
    'deck_count' => $deckCount,
    'your_hand' => $hand,
    'scores' => $scores
]);
