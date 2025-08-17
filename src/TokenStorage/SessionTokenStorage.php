<?php
declare(strict_types=1);

namespace ModernCSRF\TokenStorage;

use ModernCSRF\Exception\CsrfException;

/**
 * Session-basiertes Token-Storage.
 */
final class SessionTokenStorage implements TokenStorageInterface
{
    public function __construct(private string $namespace = 'moderncsrf')
    {
    }

    private function ensureSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            throw new CsrfException('PHP session must be started before using CSRF tokens.');
        }

        if (!isset($_SESSION[$this->namespace])) {
            $_SESSION[$this->namespace] = [];
        }
    }

    public function get(string $key): ?array
    {
        $this->ensureSession();
        return $_SESSION[$this->namespace][$key] ?? null;
    }

    public function put(string $key, array $record): void
    {
        $this->ensureSession();
        $_SESSION[$this->namespace][$key] = $record;
    }

    public function clear(string $key): void
    {
        $this->ensureSession();
        unset($_SESSION[$this->namespace][$key]);
    }
}
