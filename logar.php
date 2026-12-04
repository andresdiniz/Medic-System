<?php
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['entrar'])) {
    header('Location: login.html');
    exit;
}

$login = trim((string) ($_POST['user'] ?? ''));
$senha = (string) ($_POST['pwd'] ?? '');

if ($login === '' || $senha === '' || strlen($login) > 190 || strlen($senha) > 4096) {
    header('Location: login.html?erro=1');
    exit;
}

try {
    $mysqli = conectadb();
    $stmt = $mysqli->prepare('SELECT id, username, senha, nivel, name FROM user WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $login);
    $stmt->execute();
    $usuario = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $mysqli->close();
} catch (Throwable $exception) {
    error_log('Medic-System login query failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Nao foi possivel realizar o login neste momento.');
}

if (!$usuario || !password_verify($senha, (string) $usuario['senha'])) {
    // Resposta generica: nao revela se o usuario existe nem dados de senha.
    header('Location: login.html?erro=1');
    exit;
}

app_session_start();
session_regenerate_id(true);
$_SESSION = [
    'user_id' => (int) $usuario['id'],
    'username' => (string) $usuario['username'],
    'name' => (string) ($usuario['name'] ?? ''),
    'role' => (string) ($usuario['nivel'] ?? ''),
    'last_activity' => time(),
    'regenerated_at' => time(),
];

try {
    date_default_timezone_set('America/Sao_Paulo');
    $dataLogin = date('Y-m-d H:i:s');
    $mysqli = conectadb();
    $stmt = $mysqli->prepare('UPDATE user SET ultimologin = ? WHERE id = ?');
    $stmt->bind_param('si', $dataLogin, $_SESSION['user_id']);
    $stmt->execute();
    $stmt->close();
    $mysqli->close();
} catch (Throwable $exception) {
    // O registro de ultimo login nao deve invalidar uma autenticacao valida.
    error_log('Medic-System failed to update last login: ' . $exception->getMessage());
}

header('Location: index.php');
exit;
