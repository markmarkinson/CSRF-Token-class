<?php
declare(strict_types=1);

namespace ModernCSRF;

use ModernCSRF\Exception\{CsrfException, ExpiredTokenException, InvalidTokenException, MissingTokenException};
use ModernCSRF\TokenStorage\TokenStorageInterface;

/**
 * ModernCSRF – sichere CSRF-Token-Verwaltung.
 *
 * - 32 Bytes Entropie via random_bytes() -> 64 Hex-Zeichen
 * - Timing-sicherer Vergleich via hash_equals()
 * - Optionales TTL & Single-Use
 */
final class Csrf
{
    public function __construct(
        private TokenStorageInterface $storage,
        private int $ttlSeconds = 1800,
        private bool $singleUse = true
    ) {}

    /**
     * Generiert ein neues Token für den angegebenen Schlüssel und speichert
     * nur den Hash serverseitig.
     */
    public function generate(string $key): string
    {
        if ($key === '') {
            throw new CsrfException('Key must not be empty.');
        }

        $token = bin2hex(random_bytes(32)); // 64 hex chars
        $record = [
            'hash' => hash('sha256', $token),
            'createdAt' => time(),
        ];

        $this->storage->put($this->prefix($key), $record);
        return $token;
    }

    /**
     * Validiert ein Token. Wirft spezifische Exceptions bei Fehlern.
     */
    public function validate(string $key, ?string $submittedToken): void
    {
        if ($submittedToken === null || $submittedToken === '') {
            throw new MissingTokenException('Submitted token is missing.');
        }

        $record = $this->storage->get($this->prefix($key));
        if ($record === null || !isset($record['hash'], $record['createdAt'])) {
            throw new MissingTokenException('Session token is missing.');
        }

        // TTL prüfen
        if ($this->ttlSeconds > 0 && (int)$record['createdAt'] + $this->ttlSeconds < time()) {
            $this->storage->clear($this->prefix($key));
            throw new ExpiredTokenException('CSRF token has expired.');
        }

        $submittedHash = hash('sha256', $submittedToken);
        if (!hash_equals($record['hash'], $submittedHash)) {
            throw new InvalidTokenException('Invalid CSRF token.');
        }

        if ($this->singleUse) {
            $this->storage->clear($this->prefix($key));
        }
    }

    private function prefix(string $key): string
    {
        return 'csrf_' . $key;
    }
}
