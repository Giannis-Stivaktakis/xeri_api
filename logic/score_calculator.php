<?php
// logic/score_calculator.php

require_once __DIR__ . '/../helpers/card_helper.php';

function calculate_and_store_final_scores(PDO $pdo, int $gameId): array
{
    // Fetch game + players
    $stmt = $pdo->prepare("
      SELECT g.*, p1.name AS p1_name, p2.name AS p2_name
      FROM games g
      JOIN players p1 ON p1.id = g.player1_id
      LEFT JOIN players p2 ON p2.id = g.player2_id
      WHERE g.id=?
    ");
    $stmt->execute([$gameId]);
    $g = $stmt->fetch();
    if (!$g) {
        return ['ok' => false, 'error' => 'GAME_NOT_FOUND'];
    }

    $p1 = (int)$g['player1_id'];
    $p2 = (int)$g['player2_id'];

    // captured counts
    $stmt = $pdo->prepare("
      SELECT player_id, COUNT(*) AS c
      FROM captured_cards
      WHERE game_id=?
      GROUP BY player_id
    ");
    $stmt->execute([$gameId]);
    $capCounts = [$p1 => 0, $p2 => 0];
    foreach ($stmt->fetchAll() as $r) {
        $capCounts[(int)$r['player_id']] = (int)$r['c'];
    }

    // most cards bonus (+3) if not tie
    $bonus = [$p1 => 0, $p2 => 0];
    if ($capCounts[$p1] > $capCounts[$p2]) $bonus[$p1] = 3;
    if ($capCounts[$p2] > $capCounts[$p1]) $bonus[$p2] = 3;

    // has 2S, has 10D, fig/10 count
    $stmt = $pdo->prepare("SELECT player_id, card FROM captured_cards WHERE game_id=?");
    $stmt->execute([$gameId]);

    $has2S = [$p1 => 0, $p2 => 0];
    $has10D = [$p1 => 0, $p2 => 0];
    $fig10 = [$p1 => 0, $p2 => 0];

    foreach ($stmt->fetchAll() as $r) {
        $pid = (int)$r['player_id'];
        $c = strtoupper($r['card']);

        if ($c === '2S') $has2S[$pid] = 1;
        if ($c === '10D') $has10D[$pid] = 1;

        $rank = card_rank($c);
        if (in_array($rank, ['K','Q','J','10'], true)) {
            if ($c !== '10D') $fig10[$pid] += 1;
        }
    }

    // xeri counters
    $stmt = $pdo->prepare("SELECT player_id, xeri_count, xeri_jack_count FROM scores WHERE game_id=?");
    $stmt->execute([$gameId]);
    $xeri = [$p1 => 0, $p2 => 0];
    $xeriJ = [$p1 => 0, $p2 => 0];
    foreach ($stmt->fetchAll() as $r) {
        $pid = (int)$r['player_id'];
        $xeri[$pid]  = (int)$r['xeri_count'];
        $xeriJ[$pid] = (int)$r['xeri_jack_count'];
    }

    // totals
    $total = [];
    foreach ([$p1, $p2] as $pid) {
        $total[$pid] =
            $bonus[$pid] +
            $has2S[$pid] +
            $has10D[$pid] +
            $fig10[$pid] +
            (10 * $xeri[$pid]) +
            (20 * $xeriJ[$pid]);
    }

    // store breakdown
    $upd = $pdo->prepare("
      UPDATE scores
      SET most_cards_bonus=?,
          has_2S=?,
          has_10D=?,
          figures_10_count=?,
          captured_count=?,
          total_score=?
      WHERE game_id=? AND player_id=?
    ");
    foreach ([$p1, $p2] as $pid) {
        $upd->execute([
            $bonus[$pid],
            $has2S[$pid],
            $has10D[$pid],
            $fig10[$pid],
            $capCounts[$pid],
            $total[$pid],
            $gameId,
            $pid
        ]);
    }

    // winner (null if tie)
    $winner = null;
    if ($total[$p1] > $total[$p2]) $winner = ['player_id'=>$p1,'name'=>$g['p1_name']];
    elseif ($total[$p2] > $total[$p1]) $winner = ['player_id'=>$p2,'name'=>$g['p2_name']];

    return [
        'ok' => true,
        'winner' => $winner,
        'final_scores' => [
            [
                'player_id' => $p1,
                'name' => $g['p1_name'],
                'captured_cards' => $capCounts[$p1],
                'most_cards_bonus' => $bonus[$p1],
                'has_2S' => (bool)$has2S[$p1],
                'has_10D' => (bool)$has10D[$p1],
                'figures_10_count' => $fig10[$p1],
                'xeri_count' => $xeri[$p1],
                'xeri_jack_count' => $xeriJ[$p1],
                'total' => $total[$p1]
            ],
            [
                'player_id' => $p2,
                'name' => $g['p2_name'],
                'captured_cards' => $capCounts[$p2],
                'most_cards_bonus' => $bonus[$p2],
                'has_2S' => (bool)$has2S[$p2],
                'has_10D' => (bool)$has10D[$p2],
                'figures_10_count' => $fig10[$p2],
                'xeri_count' => $xeri[$p2],
                'xeri_jack_count' => $xeriJ[$p2],
                'total' => $total[$p2]
            ]
        ]
    ];
}
