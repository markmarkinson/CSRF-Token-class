<?php
declare(strict_types=1);

use ModernCSRF\Csrf;
use ModernCSRF\TokenStorage\SessionTokenStorage;

require __DIR__ . '/../../vendor/autoload.php';

session_start();

$csrf = new Csrf(new SessionTokenStorage());
$token = $csrf->generate('demo_form');
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8">
    <title>ModernCSRF Demo</title>
  </head>
  <body>
    <h1>ModernCSRF Demo</h1>
    <form action="/process.php" method="post">
      <input type="hidden" name="demo_form" value="<?= htmlspecialchars($token, ENT_QUOTES) ?>">
      <label>
        Nachricht:
        <input type="text" name="message">
      </label>
      <button type="submit">Senden</button>
    </form>
  </body>
</html>
