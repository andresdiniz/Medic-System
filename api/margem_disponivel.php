<?php
require_once __DIR__ . '/../auth.php';
app_require_login(true);
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Metodo nao permitido.']);
    exit;
}

$cpf = preg_replace('/\D+/', '', (string) ($_POST['cpf'] ?? ''));
$apiKey = getenv('PORTAL_TRANSPARENCIA_API_KEY');

if (strlen($cpf) !== 11) {
    http_response_code(422);
    echo json_encode(['error' => 'Informe um CPF valido.']);
    exit;
}
if (!$apiKey) {
    error_log('Medic-System: PORTAL_TRANSPARENCIA_API_KEY nao configurada.');
    http_response_code(503);
    echo json_encode(['error' => 'Consulta temporariamente indisponivel.']);
    exit;
}

$url = 'https://api.portaldatransparencia.gov.br/api-de-dados/consignacoes/margem/' . rawurlencode($cpf);
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['chave-api-dados: ' . $apiKey, 'Accept: application/json'],
    CURLOPT_TIMEOUT => 20,
    CURLOPT_CONNECTTIMEOUT => 10,
]);
$response = curl_exec($curl);

if ($response === false) {
    error_log('Medic-System transparency API request failed: ' . curl_error($curl));
    curl_close($curl);
    http_response_code(502);
    echo json_encode(['error' => 'Falha ao consultar servico externo.']);
    exit;
}

$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);
if ($status < 200 || $status >= 300) {
    http_response_code(502);
    echo json_encode(['error' => 'Servico externo indisponivel.']);
    exit;
}

http_response_code(200);
echo $response;
