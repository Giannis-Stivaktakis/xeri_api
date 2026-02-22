<?php
// helpers/session_helper.php

function start_app_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        // Για να δουλεύουν σωστά τα cookies στο localhost
        session_name('XERI_SESS');
        session_start();
    }
}

function set_logged_in_player(int $playerId): void
{
    $_SESSION['player_id'] = $playerId;
}

function get_logged_in_player_id(): ?int
{
    return isset($_SESSION['player_id']) ? (int)$_SESSION['player_id'] : null;
}

function require_login(): int
{
    $pid = get_logged_in_player_id();
    if (!$pid) {
        // 401 Unauthorized
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'ok' => false,
            'error' => 'UNAUTHORIZED',
            'message' => 'Please login first.'
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
    return $pid;
}

function logout(): void
{
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"], $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}
