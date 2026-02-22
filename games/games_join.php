<?php
// games/games_join.php

require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../helpers/response_helper.php';
require_once __DIR__ . '/../helpers/session_helper.php';

$player2Id = require_login();

// Παίρνουμε $GAME_ID από το index.php route
if (!isset($GAME_ID) || $GAME_ID <= 0) {
    json_response(['ok' => false, 'error' => 'INVALID_GAME_ID'], 400);
}

function build_deck(): array {
    $ranks = ['A','2','3','4','5','6','7','8','9','10','J','Q','K'];
    $suits = ['S','H','D','C']; // Spades, Hearts, Diamonds, Clubs
    $deck = [];
    foreach ($suits as $s) {
        foreach ($ranks as $r) {
            $deck[] = $r . $s; // π.χ. 10H
        }
    }
    return $deck;
}

function is_jack(string $card): bool {
    return str_starts_with($card, 'J');
}

$pdo = db();

try {
    $pdo->beginTransaction();

    // Lock game row
    $stmt = $pdo->prepare("SELECT * FROM games WHERE id=? FOR UPDATE");
    $stmt->execute([$GAME_ID]);
    $game = $stmt->fetch();

    if (!$game) {
        $pdo->rollBack();
        json_response(['ok' => false, 'error' => 'GAME_NOT_FOUND'], 404);
    }

    if ($game['status'] !== 'waiting') {
        $pdo->rollBack();
        json_response(['ok' => false, 'error' => 'GAME_NOT_WAITING', 'status' => $game['status']], 400);
    }

    $player1Id = (int)$game['player1_id'];
    if ($player2Id === $player1Id) {
        $pdo->rollBack();
        json_response(['ok' => false, 'error' => 'SAME_PLAYER', 'message' => 'Player2 cannot be same as Player1'], 400);
    }

    // Set player2 + activate + turn = player1
    $stmt = $pdo->prepare("UPDATE games SET status='active', player2_id=?, turn_player_id=? WHERE id=?");
    $stmt->execute([$player2Id, $player1Id, $GAME_ID]);

    // Καθαρισμός (αμυντικά, αν ξανατρέξει)
    $pdo->prepare("DELETE FROM deck_cards WHERE game_id=?")->execute([$GAME_ID]);
    $pdo->prepare("DELETE FROM hands WHERE game_id=?")->execute([$GAME_ID]);
    $pdo->prepare("DELETE FROM table_cards WHERE game_id=?")->execute([$GAME_ID]);
    $pdo->prepare("DELETE FROM captured_cards WHERE game_id=?")->execute([$GAME_ID]);
    $pdo->prepare("DELETE FROM scores WHERE game_id=?")->execute([$GAME_ID]);

    // Build & shuffle deck
    $deck = build_deck();
    shuffle($deck);

    // Deal: 6 cards to each player (12 total)
    $p1hand = array_splice($deck, 0, 6);
    $p2hand = array_splice($deck, 0, 6);

    // Table: 4 cards, with rule "no J in initial table"
    $table = [];
    while (count($table) < 4 && count($deck) > 0) {
        $c = array_shift($deck);
        if (is_jack($c)) {
            // βάλε τον Βαλέ πίσω στο τέλος και τράβα άλλον
            $deck[] = $c;
            continue;
        }
        $table[] = $c;
    }

    if (count($table) < 4) {
        // πολύ σπάνιο/απίθανο
        $pdo->rollBack();
        json_response(['ok' => false, 'error' => 'DEAL_ERROR', 'message' => 'Could not place 4 initial table cards.'], 500);
    }

    // Insert hands
    $stmtHand = $pdo->prepare("INSERT INTO hands (game_id, player_id, card) VALUES (?, ?, ?)");
    foreach ($p1hand as $c) $stmtHand->execute([$GAME_ID, $player1Id, $c]);
    foreach ($p2hand as $c) $stmtHand->execute([$GAME_ID, $player2Id, $c]);

    // Insert table pile with positions 1..4
    $stmtTable = $pdo->prepare("INSERT INTO table_cards (game_id, card, position) VALUES (?, ?, ?)");
    $pos = 1;
    foreach ($table as $c) {
        $stmtTable->execute([$GAME_ID, $c, $pos]);
        $pos++;
    }

    // Store remaining deck with positions starting at 1
    $stmtDeck = $pdo->prepare("INSERT INTO deck_cards (game_id, card, position) VALUES (?, ?, ?)");
    $pos = 1;
    foreach ($deck as $c) {
        $stmtDeck->execute([$GAME_ID, $c, $pos]);
        $pos++;
    }

    // Init scores rows
    $stmtScore = $pdo->prepare("INSERT INTO scores (game_id, player_id, xeri_count, xeri_jack_count, total_score) VALUES (?, ?, 0, 0, 0)");
    $stmtScore->execute([$GAME_ID, $player1Id]);
    $stmtScore->execute([$GAME_ID, $player2Id]);

    // Names for response
    $stmt = $pdo->prepare("SELECT id, name FROM players WHERE id IN (?, ?)");
    $stmt->execute([$player1Id, $player2Id]);
    $names = [];
    foreach ($stmt->fetchAll() as $row) {
        $names[(int)$row['id']] = $row['name'];
    }

    $pdo->commit();

    json_response([
        'ok' => true,
        'game_id' => $GAME_ID,
        'status' => 'active',
        'message' => 'Player2 joined. Cards dealt. Game starts.',
        'turn' => [
            'player_id' => $player1Id,
            'name' => $names[$player1Id] ?? 'player1'
        ],
        'initial' => [
            'table_count' => 4,
            'table_top' => $table[count($table)-1], // κορυφή στοίβας = τελευταίο
            'deck_count' => count($deck)
        ]
    ]);

    // POST /games -> create game
if ($method === 'POST' && $path === '/games') {
    require_once __DIR__ . '/games/games_create.php';
    exit;
}

// POST /games/{id}/join -> join game
if ($method === 'POST' && preg_match('#^/games/(\d+)/join$#', $path, $m)) {
    $GAME_ID = (int)$m[1];
    require_once __DIR__ . '/games/games_join.php';
    exit;
}


} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    json_response(['ok' => false, 'error' => 'SERVER_ERROR', 'message' => $e->getMessage()], 500);
}
