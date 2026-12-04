<?php
require_once __DIR__ . '/auth.php';
app_logout();
header('Location: login.html');
exit;
