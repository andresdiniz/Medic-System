<?php
/**
 * Sessao e autorizacao centralizadas.
 * Configure HTTPS em producao; cookies Secure sao ativados automaticamente nele.
 */
function app_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    session_name('MEDICSESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function app_require_login(bool $json = false): void
{
    app_session_start();

    $userId = $_SESSION['user_id'] ?? null;
    $lastActivity = (int) ($_SESSION['last_activity'] ?? 0);
    $idleLimit = 1800;

    if (!$userId || !$lastActivity || (time() - $lastActivity) > $idleLimit) {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'] ?: '/',
                'domain' => $params['domain'] ?? '',
                'secure' => (bool) ($params['secure'] ?? false),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        session_destroy();

        if ($json) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Sessao ausente ou expirada.']);
        } else {
            header('Location: login.html');
        }
        exit;
    }

    $_SESSION['last_activity'] = time();

    if (empty($_SESSION['regenerated_at']) || (time() - (int) $_SESSION['regenerated_at']) > 900) {
        session_regenerate_id(true);
        $_SESSION['regenerated_at'] = time();
    }
}

function app_logout(): void
{
    app_session_start();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'] ?: '/',
            'domain' => $params['domain'] ?? '',
            'secure' => (bool) ($params['secure'] ?? false),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    session_destroy();
}
