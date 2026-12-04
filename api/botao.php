<?php
require_once __DIR__ . '/../auth.php';
app_require_login(true);

require_once __DIR__ . '/../auth.php';
app_require_login(true);

$chatproToken = getenv('CHATPRO_API_TOKEN');
if (!$chatproToken) { http_response_code(503); exit('Integracao ChatPro nao configurada.'); }

require_once __DIR__ . '/../auth.php';
app_require_login(true);

$curl = curl_init();

curl_setopt_array($curl, [
  CURLOPT_URL => "https://v5.chatpro.com.br/chatpro-49b472e11d/api/v1/send_button_message",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => "{\"button\":[{\"id\":\"\\\"1\\\"\",\"text\":\"Clique Aqui\"},{\"id\":\"\\\"2\\\"\",\"text\":\"Teste API\"}],\"number\":\"31999195336\",\"message\":\"Botao Teste\",\"footer\":\"Botao de teste AP\"}",
  CURLOPT_HTTPHEADER => [
    "Authorization: " . $chatproToken,
    "accept: application/json",
    "content-type: application/json"
  ],
]);

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
  echo "cURL Error #:" . $err;
} else {
  echo $response;
}