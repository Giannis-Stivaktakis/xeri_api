<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers/response_helper.php';
require_once __DIR__ . '/helpers/session_helper.php';

start_app_session();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Path routing: /index.php/players, /index.php/auth/login, etc.
$path = $_SERVER['PATH_INFO'] ?? '/';
$path = rtrim($path, '/');
if ($path === '') $path = '/';

try {
    //routes

    //create player
    if ($method === 'POST' && $path === '/players') {
        require_once __DIR__ . '/players/players_create.php';
        exit;
    }

    //login with token and set cookie
    if ($method === 'POST' && $path === '/auth/login') {
        require_once __DIR__ . '/auth/auth_login.php';
        exit;
    }

    if ($method === 'GET' && $path === '/ping') {
        json_response(['ok' => true, 'msg' => 'pong']);
    }

     //create game
    if ($method === 'POST' && $path === '/games') {
        require_once __DIR__ . '/games/games_create.php';
        exit;
    }

    // join game
    if ($method === 'POST' && preg_match('#^/games/(\d+)/join$#', $path, $m)) {
        $GAME_ID = (int)$m[1];
        require_once __DIR__ . '/games/games_join.php';
        exit;
    }

    //  game state
    if ($method === 'GET' && preg_match('#^/games/(\d+)$#', $path, $m)) {
        $GAME_ID = (int)$m[1];
        require_once __DIR__ . '/games/games_state.php';
        exit;
    }

    // play a card
    if ($method === 'POST' && preg_match('#^/games/(\d+)/move$#', $path, $m)) {
        $GAME_ID = (int)$m[1];
        require_once __DIR__ . '/games/games_move.php';
        exit;
    }

    // final score when finished
    if ($method === 'GET' && preg_match('#^/games/(\d+)/final$#', $path, $m)) {
        $GAME_ID = (int)$m[1];
        require_once __DIR__ . '/games/games_final.php';
        exit;
    }

    // cancel game
    if ($method === 'POST' && preg_match('#^/games/(\d+)/cancel$#', $path, $m)) {
        $GAME_ID = (int)$m[1];
        require_once __DIR__ . '/games/games_cancel.php';
        exit;
    }


    json_response([
        'ok' => false,
        'error' => 'NOT_FOUND',
        'method' => $method,
        'path' => $path
    ], 404);

} catch (Throwable $e) {
    json_response([
        'ok' => false,
        'error' => 'SERVER_ERROR',
        'message' => $e->getMessage()
    ], 500);
}
