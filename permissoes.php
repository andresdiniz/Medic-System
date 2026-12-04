<?php
require_once __DIR__ . '/auth.php';

// As paginas protegidas usam a sessao do servidor. Cookies de perfil/ID
// enviados pelo navegador nao sao considerados prova de autenticacao.
app_require_login();
