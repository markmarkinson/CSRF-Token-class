# ModernCSRF

> Eine moderne, sichere und getestete CSRF‑Token‑Bibliothek für PHP 8.2+.  
> Inspirierte, aber **von Grund auf neu geschriebene** Alternative zum alten [`BKcore/NoCSRF`](https://github.com/BKcore/NoCSRF).

[![CI](https://img.shields.io/github/actions/workflow/status/USER/REPO/ci.yml?branch=main)](https://github.com/USER/REPO/actions)
[![Packagist](https://img.shields.io/badge/packagist-coming_soon-inactive)](#)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777bb4)](#)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

## Warum dieses Repo?

Das ursprüngliche **NoCSRF** ist PHP5‑Code (2011) und enthält heute überholte Praktiken (u. a. `mt_rand`, `sha1`, fehlender Timing‑sicherer Vergleich, IP/UA‑Bindung). Dieses Projekt liefert eine **kompakte, PSR‑konforme** und **sichere** Umsetzung mit `random_bytes()` und `hash_equals()` sowie sauberer Fehlerbehandlung und Tests.

## Features

- 🔒 **Kryptografisch starke Tokens** via `random_bytes()` (64 Hex‑Zeichen / 32 Byte)
- ⏲️ **TTL** pro Token (optional, Standard 30 min)
- 🔁 **Single‑Use** (Standard) oder **Mehrfachverwendung** einstellbar
- 🧪 **PHPUnit‑Tests** & **GitHub Actions CI**
- 🧰 **PSR‑4 Autoloading**, `composer.json`, `phpstan`
- 🧩 Kleine Helper‑Funktion für `<input type="hidden">`

## Installation

```bash
composer require markmarkinson/nocsrf-modern
```

*(Bis zur Veröffentlichung: Repo klonen und `composer install` ausführen.)*

## Quick Start

```php
<?php
declare(strict_types=1);

use ModernCSRF\Csrf;
use ModernCSRF\TokenStorage\SessionTokenStorage;

session_start(); // Muss aktiv sein

$csrf = new Csrf(new SessionTokenStorage(), ttlSeconds: 1800, singleUse: true);

// Formular rendern
$token = $csrf->generate('contact_form');
?>
<form method="POST" action="/process.php">
  <input type="hidden" name="contact_form" value="<?= htmlspecialchars($token, ENT_QUOTES) ?>">
  <!-- Ihre Felder ... -->
  <button type="submit">Senden</button>
</form>
```

**Validierung:**

```php
<?php
declare(strict_types=1);

use ModernCSRF\Csrf;
use ModernCSRF\TokenStorage\SessionTokenStorage;
use ModernCSRF\Exception\{ExpiredTokenException, InvalidTokenException, MissingTokenException};

session_start();

$csrf = new Csrf(new SessionTokenStorage());

try {
    $csrf->validate('contact_form', $_POST['contact_form'] ?? null);
    // OK – hier die eigentliche Aktion durchführen
} catch (MissingTokenException $e) {
    http_response_code(400); echo 'Token fehlt';
} catch (ExpiredTokenException $e) {
    http_response_code(400); echo 'Token abgelaufen';
} catch (InvalidTokenException $e) {
    http_response_code(400); echo 'Token ungültig';
}
```

## Best Practices (Kurz)

- Tokens **nicht** in URLs übergeben; nur POST‑Body oder Header
- **`hash_equals()`** statt `===` (Timing‑Angriffe)
- **HTTPS** verwenden
- **SameSite=Lax/Strict** Cookies setzen (für Session)
- Optional: **Origin/Referer** prüfen (ergänzend, nicht statt Tokens)

## Sicherheitshinweise & Quellen

- OWASP CSRF Cheat Sheet – Token Synchronization Pattern (Empfehlung)  
- PHP `hash_equals()` – Timing‑sicherer Vergleich  
- `random_bytes()` für kryptografisch sichere Zufallswerte  

## Entwicklung

```bash
composer install
composer test
composer stan
```

## Ordnerstruktur

```
.
├─ src/
│  ├─ Csrf.php
│  ├─ helpers.php
│  ├─ Exception/
│  └─ TokenStorage/
├─ tests/
├─ examples/
└─ .github/workflows/ci.yml
```

## Lizenz & Credits

- **MIT** (siehe LICENSE)
- Inspiriert von **BKcore/NoCSRF** (MIT, 2011). Diese Implementierung ist komplett neu geschrieben und verwendet moderne PHP‑APIs.

