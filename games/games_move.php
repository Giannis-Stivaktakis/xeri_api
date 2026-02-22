<?php
// games/games_move.php

require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../helpers/response_helper.php';
require_once __DIR__ . '/../helpers/session_helper.php';
require_once __DIR__ . '/../helpers/card_helper.php';
require_once __DIR__ . '/../logic/score_calculator.php';


$playerId = require_login();

if (!isset($GAME_ID) || $GAME_ID <= 0) {
    json_response(['ok' => false, 'error' => 'INVALID_GAME_ID'], 400);
}

$body = read_json_body();
$card = strtoupper(trim((string)($body['card'] ?? '')));

if (!is_valid_card($card)) {
    json_response(['ok' => false, 'error' => 'INVALID_CARD_FORMAT', 'message' => 'Use format like AS, 10H, QD.'], 400);
}

$pdo = db();

try {
    $pdo->beginTransaction();

    // lock game
    $stmt = $pdo->prepare("SELECT * FROM games WHERE id=? FOR UPDATE");
    $stmt->execute([$GAME_ID]);
    $g = $stmt->fetch();

    if (!$g) {
        $pdo->rollBack();
        json_response(['ok' => false, 'error' => 'GAME_NOT_FOUND'], 404);
    }

    if ($g['status'] !== 'active') {
        $pdo->rollBack();
        json_response(['ok' => false, 'error' => 'GAME_NOT_ACTIVE', 'status' => $g['status']], 400);
    }

    $p1 = (int)$g['player1_id'];
    $p2 = (int)$g['player2_id'];
    if ($playerId !== $p1 && $playerId !== $p2) {
        $pdo->rollBack();
        json_response(['ok' => false, 'error' => 'NOT_A_PLAYER'], 403);
    }

    $turnId = (int)$g['turn_player_id'];
    if ($playerId !== $turnId) {
        $pdo->rollBack();
        json_response(['ok' => false, 'error' => 'NOT_YOUR_TURN'], 400);
    }

    // verify card in hand
    $stmt = $pdo->prepare("SELECT 1 FROM hands WHERE game_id=? AND player_id=? AND card=?");
    $stmt->execute([$GAME_ID, $playerId, $card]);
    if (!$stmt->fetchColumn()) {
        $pdo->rollBack();
        json_response(['ok' => false, 'error' => 'CARD_NOT_IN_HAND'], 400);
    }

    // get table
    $stmt = $pdo->prepare("SELECT position, card FROM table_cards WHERE game_id=? ORDER BY position ASC");
    $stmt->execute([$GAME_ID]);
    $table = $stmt->fetchAll();
    $tableCountBefore = count($table);
    $topCard = $tableCountBefore > 0 ? $table[$tableCountBefore - 1]['card'] : null;

    $rank = card_rank($card);
    $topRank = $topCard ? card_rank($topCard) : null;

    $isJack = is_jack_card($card);

    $canCapture = false;
    if ($tableCountBefore > 0) {
        if ($isJack || ($topRank === $rank)) {
            $canCapture = true;
        }
    }

    // remove from hand
    $pdo->prepare("DELETE FROM hands WHERE game_id=? AND player_id=? AND card=? LIMIT 1")
        ->execute([$GAME_ID, $playerId, $card]);

    $action = 'place';
    $xeri = false;
    $xeriJack = false;
    $capturedCount = 0;

    if ($canCapture) {
        $action = 'capture';

        // xeri condition: exactly 1 card was on table before capture
        if ($tableCountBefore === 1) {
            $xeri = true;
            if ($isJack) $xeriJack = true;
        }

        // capture: move all table cards + played card to captured_cards
        $stmtCap = $pdo->prepare("INSERT INTO captured_cards (game_id, player_id, card) VALUES (?, ?, ?)");
        foreach ($table as $row) {
            $stmtCap->execute([$GAME_ID, $playerId, $row['card']]);
            $capturedCount++;
        }
        $stmtCap->execute([$GAME_ID, $playerId, $card]);
        $capturedCount++;

        // clear table
        $pdo->prepare("DELETE FROM table_cards WHERE game_id=?")->execute([$GAME_ID]);

        // update last capture
        $pdo->prepare("UPDATE games SET last_capture_player_id=? WHERE id=?")->execute([$playerId, $GAME_ID]);

        // update score counters (xeri only for now; total recalculated at end)
        if ($xeri) {
            if ($xeriJack) {
                $pdo->prepare("UPDATE scores SET xeri_jack_count = xeri_jack_count + 1 WHERE game_id=? AND player_id=?")
                    ->execute([$GAME_ID, $playerId]);
            } else {
                $pdo->prepare("UPDATE scores SET xeri_count = xeri_count + 1 WHERE game_id=? AND player_id=?")
                    ->execute([$GAME_ID, $playerId]);
            }
        }

    } else {
        // place on table: append as new top
        $stmtPos = $pdo->prepare("SELECT COALESCE(MAX(position),0) AS m FROM table_cards WHERE game_id=?");
        $stmtPos->execute([$GAME_ID]);
        $maxPos = (int)($stmtPos->fetch()['m'] ?? 0);

        $pdo->prepare("INSERT INTO table_cards (game_id, card, position) VALUES (?, ?, ?)")
            ->execute([$GAME_ID, $card, $maxPos + 1]);
    }

    // switch turn
    $nextTurn = ($playerId === $p1) ? $p2 : $p1;
    $pdo->prepare("UPDATE games SET turn_player_id=? WHERE id=?")->execute([$nextTurn, $GAME_ID]);

    // auto-pass if next has 0 cards but other has >0
    $stmt = $pdo->prepare("SELECT COUNT(*) AS c FROM hands WHERE game_id=? AND player_id=?");
    $stmt->execute([$GAME_ID, $nextTurn]);
    $nextHandCount = (int)($stmt->fetch()['c'] ?? 0);

    $stmt->execute([$GAME_ID, $playerId]);
    $currOtherCount = (int)($stmt->fetch()['c'] ?? 0);

    if ($nextHandCount === 0 && $currOtherCount > 0) {
        // pass back
        $pdo->prepare("UPDATE games SET turn_player_id=? WHERE id=?")->execute([$playerId, $GAME_ID]);
        $nextTurn = $playerId;
    }

    // redeal if both hands empty and deck has cards
    $stmt = $pdo->prepare("SELECT COUNT(*) AS c FROM hands WHERE game_id=? AND player_id=?");
    $stmt->execute([$GAME_ID, $p1]);
    $p1Count = (int)($stmt->fetch()['c'] ?? 0);
    $stmt->execute([$GAME_ID, $p2]);
    $p2Count = (int)($stmt->fetch()['c'] ?? 0);

    $redeal = false;

    if ($p1Count === 0 && $p2Count === 0) {
        // check deck count
        $stmt = $pdo->prepare("SELECT COUNT(*) AS c FROM deck_cards WHERE game_id=?");
        $stmt->execute([$GAME_ID]);
        $deckCount = (int)($stmt->fetch()['c'] ?? 0);

        if ($deckCount > 0) {
            // deal up to 6 each, alternating for fairness
            $redeal = true;

            $stmtDeck = $pdo->prepare("SELECT position, card FROM deck_cards WHERE game_id=? ORDER BY position ASC");
            $stmtDeck->execute([$GAME_ID]);
            $deckRows = $stmtDeck->fetchAll();

            // remove all deck rows; we will reinsert remaining with new positions
            $pdo->prepare("DELETE FROM deck_cards WHERE game_id=?")->execute([$GAME_ID]);

            $newDeck = array_map(fn($r) => $r['card'], $deckRows);

            $dealToP1 = [];
            $dealToP2 = [];
            $turn = 0; // 0->p1, 1->p2
            while (count($newDeck) > 0 && (count($dealToP1) < 6 || count($dealToP2) < 6)) {
                $c = array_shift($newDeck);

                if ($turn === 0 && count($dealToP1) < 6) {
                    $dealToP1[] = $c;
                    $turn = 1;
                } elseif ($turn === 1 && count($dealToP2) < 6) {
                    $dealToP2[] = $c;
                    $turn = 0;
                } else {
                    // if one side already full, give to the other if possible
                    if (count($dealToP1) >= 6 && count($dealToP2) < 6) {
                        $dealToP2[] = $c;
                    } elseif (count($dealToP2) >= 6 && count($dealToP1) < 6) {
                        $dealToP1[] = $c;
                    } else {
                        // both full
                        array_unshift($newDeck, $c);
                        break;
                    }
                }
            }

            $stmtHandIns = $pdo->prepare("INSERT INTO hands (game_id, player_id, card) VALUES (?, ?, ?)");
            foreach ($dealToP1 as $c) $stmtHandIns->execute([$GAME_ID, $p1, $c]);
            foreach ($dealToP2 as $c) $stmtHandIns->execute([$GAME_ID, $p2, $c]);

            // reinsert remaining deck with positions
            $stmtDeckIns = $pdo->prepare("INSERT INTO deck_cards (game_id, card, position) VALUES (?, ?, ?)");
            $pos = 1;
            foreach ($newDeck as $c) {
                $stmtDeckIns->execute([$GAME_ID, $c, $pos]);
                $pos++;
            }
        }
    }

    // END-GAME check: deck empty and both hands empty
    $stmt = $pdo->prepare("SELECT COUNT(*) AS c FROM deck_cards WHERE game_id=?");
    $stmt->execute([$GAME_ID]);
    $deckRemain = (int)($stmt->fetch()['c'] ?? 0);

    $stmt = $pdo->prepare("SELECT COUNT(*) AS c FROM hands WHERE game_id=?");
    $stmt->execute([$GAME_ID]);
    $handsRemain = (int)($stmt->fetch()['c'] ?? 0);

    $finished = false;
    $finalPayload = null;

    if ($deckRemain === 0 && $handsRemain === 0) {
        $finished = true;

        // last capture player takes remaining table
        $lastCap = $g['last_capture_player_id'] ? (int)$g['last_capture_player_id'] : null;

        if ($lastCap) {
            $stmtT = $pdo->prepare("SELECT card FROM table_cards WHERE game_id=? ORDER BY position ASC");
            $stmtT->execute([$GAME_ID]);
            $left = $stmtT->fetchAll();

            if ($left) {
                $stmtCap = $pdo->prepare("INSERT INTO captured_cards (game_id, player_id, card) VALUES (?, ?, ?)");
                foreach ($left as $r) {
                    $stmtCap->execute([$GAME_ID, $lastCap, $r['card']]);
                }
                $pdo->prepare("DELETE FROM table_cards WHERE game_id=?")->execute([$GAME_ID]);
            }
        }

        $pdo->prepare("UPDATE games SET status='finished' WHERE id=?")->execute([$GAME_ID]);
        $finalPayload = calculate_and_store_final_scores($pdo, $GAME_ID);

        $winnerId = null;
        if (!empty($finalPayload['winner']) && isset($finalPayload['winner']['player_id'])) {
            $winnerId = (int)$finalPayload['winner']['player_id'];
        }

        $pdo->prepare("UPDATE games SET winner_player_id=?, ended_at=NOW() WHERE id=?")
        ->execute([$winnerId, $GAME_ID]);

    }

    // response: show next turn name + viewer hand
    $stmt = $pdo->prepare("SELECT p.name FROM players p WHERE p.id=?");
    $stmt->execute([$nextTurn]);
    $nextName = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT card FROM hands WHERE game_id=? AND player_id=? ORDER BY card ASC");
    $stmt->execute([$GAME_ID, $playerId]);
    $yourHand = array_map(fn($r) => $r['card'], $stmt->fetchAll());

    // table summary
    $stmt = $pdo->prepare("SELECT card FROM table_cards WHERE game_id=? ORDER BY position ASC");
    $stmt->execute([$GAME_ID]);
    $tableAfter = $stmt->fetchAll();
    $tableAfterCount = count($tableAfter);
    $tableAfterTop = $tableAfterCount > 0 ? $tableAfter[$tableAfterCount - 1]['card'] : null;

    $pdo->commit();

    json_response([
        'ok' => true,
        'game_id' => $GAME_ID,
        'action' => $action,
        'played_card' => $card,
        'capture' => [
            'performed' => $action === 'capture',
            'captured_count' => $capturedCount,
            'xeri' => $xeri,
            'xeri_with_jack' => $xeriJack
        ],
        'redeal' => $redeal,
        'finished' => $finished,
        'winner' => $finalPayload['winner'] ?? null,
        'final_scores' => $finalPayload['final_scores'] ?? null,
        'next_turn' => [
            'player_id' => $nextTurn,
            'name' => $nextName
        ],
        'table' => [
            'count' => $tableAfterCount,
            'top' => $tableAfterTop
        ],
        'your_hand' => $yourHand
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    json_response(['ok' => false, 'error' => 'SERVER_ERROR', 'message' => $e->getMessage()], 500);
}
