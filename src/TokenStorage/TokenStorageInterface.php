<?php
declare(strict_types=1);

namespace ModernCSRF\TokenStorage;

use ModernCSRF\Exception\CsrfException;

/**
 * Einfaches Storage-Interface (standardmäßig Session).
 */
interface TokenStorageInterface
{
    /**
     * @return array{hash:string, createdAt:int}|null
     */
    public function get(string $key): ?array;

    /**
     * @param array{hash:string, createdAt:int} $record
     */
    public function put(string $key, array $record): void;

    public function clear(string $key): void;
}
