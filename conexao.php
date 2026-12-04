<?php
/**
 * Credenciais somente por variaveis de ambiente.
 * Obrigatorias: DB_HOST, DB_USER, DB_PASS, DB_NAME.
 */
function conectadb(): mysqli
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $username = getenv('DB_USER');
    $password = getenv('DB_PASS');
    $dbname = getenv('DB_NAME');

    if ($username === false || $dbname === false) {
        error_log('Medic-System: configure DB_USER e DB_NAME no ambiente.');
        http_response_code(500);
        exit('Servico temporariamente indisponivel.');
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $mysqli = new mysqli($host, $username, $password ?: '', $dbname);
        $mysqli->set_charset('utf8mb4');
        return $mysqli;
    } catch (mysqli_sql_exception $exception) {
        error_log('Medic-System database connection failed: ' . $exception->getMessage());
        http_response_code(500);
        exit('Servico temporariamente indisponivel.');
    }
}
