<?php
require_once __DIR__ . '/auth.php';
app_logout();

// Remove cookies legados da autenticacao anterior baseada no navegador.
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
foreach (['login', 'tp', 'username', 'ID', 'ger', 'atd', 'med', 'lat', 'lng'] as $cookieName) {
    setcookie($cookieName, '', [
        'expires' => time() - 42000,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
header('Location: login.html');
exit;
