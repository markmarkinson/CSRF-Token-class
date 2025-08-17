<?php
declare(strict_types=1);

namespace ModernCSRF;

/**
 * Helper zum bequemen Einbetten des Tokens als Hidden-Input.
 * Achtung: Ruft generate() auf – also nur beim Rendern des Formulars verwenden.
 */
function csrf_field(Csrf $csrf, string $key): string
{
    $token = $csrf->generate($key);
    return '<input type="hidden" name="' . htmlspecialchars($key, ENT_QUOTES) . '" value="' . htmlspecialchars($token, ENT_QUOTES) . '">';
}
