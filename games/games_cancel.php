<?php
// games/games_cancel.php

require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../helpers/response_helper.php';
require_once __DIR__ . '/../helpers/session_helper.php';

$playerId = require_login();

if (!isset($GAME_ID) || $GAME_ID <= 0) {
    json_response(['ok' => false, 'error' => 'INVALID_GAME_ID'], 400);
}

$pdo = db();

try {
    $pdo->beginTransaction();

    // Lock game row
    $stmt = $pdo->prepare("SELECT * FROM games WHERE id=? FOR UPDATE");
    $stmt->execute([$GAME_ID]);
    $g = $stmt->fetch();

    if (!$g) {
        $pdo->rollBack();
        json_response(['ok' => false, 'error' => 'GAME_NOT_FOUND'], 404);
    }

    // Must be a player in this game
    $p1 = (int)$g['player1_id'];
    $p2 = (int)($g['player2_id'] ?? 0);

    if ($playerId !== $p1 && $playerId !== $p2) {
        $pdo->rollBack();
        json_response(['ok' => false, 'error' => 'NOT_A_PLAYER'], 403);
    }

    // Allow cancel only if game is waiting or active (your choice)
    if (!in_array($g['status'], ['waiting','active'], true)) {
        $pdo->rollBack();
        json_response([
            'ok' => false,
            'error' => 'CANNOT_CANCEL',
            'status' => $g['status']
        ], 400);
    }

    // Cancel the game (no winner)
    $stmt = $pdo->prepare("
        UPDATE games
        SET status='cancelled',
            winner_player_id = NULL,
            ended_at = NOW(),
            end_reason = 'cancel'
        WHERE id=?
    ");
    $stmt->execute([$GAME_ID]);

    $pdo->commit();

    json_response([
        'ok' => true,
        'game_id' => $GAME_ID,
        'status' => 'cancelled',
        'message' => 'Game cancelled.'
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    json_response(['ok' => false, 'error' => 'SERVER_ERROR', 'message' => $e->getMessage()], 500);
}
