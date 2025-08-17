<?php
declare(strict_types=1);

use ModernCSRF\Csrf;
use ModernCSRF\TokenStorage\SessionTokenStorage;
use ModernCSRF\Exception\{MissingTokenException, InvalidTokenException, ExpiredTokenException};

require __DIR__ . '/../../vendor/autoload.php';

session_start();

$csrf = new Csrf(new SessionTokenStorage());

try {
    $csrf->validate('demo_form', $_POST['demo_form'] ?? null);
    echo "OK: " . htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES);
} catch (MissingTokenException|InvalidTokenException|ExpiredTokenException $e) {
    http_response_code(400);
    echo "CSRF-Fehler: " . htmlspecialchars($e->getMessage(), ENT_QUOTES);
}
