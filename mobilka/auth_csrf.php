<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Odbieramy token ALBO z nagłówka (fetch), ALBO z ukrytego pola formularza ($_POST)
$receivedToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? '';

if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $receivedToken)
) {
    http_response_code(403);
    exit('Brak autoryzacji (nieprawidłowy token CSRF).');
}
