<?php
declare(strict_types=1);

use ModernCSRF\Csrf;
use ModernCSRF\TokenStorage\SessionTokenStorage;
use ModernCSRF\Exception\{MissingTokenException, InvalidTokenException, ExpiredTokenException};
use PHPUnit\Framework\TestCase;

final class CsrfTest extends TestCase
{
    protected function setUp(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }
        // leere Namespace Session
        $_SESSION['moderncsrf'] = [];
    }

    public function testValidToken(): void
    {
        $csrf = new Csrf(new SessionTokenStorage(), ttlSeconds: 60);
        $t = $csrf->generate('k');
        $csrf->validate('k', $t);
        $this->assertTrue(true);
    }

    public function testInvalidToken(): void
    {
        $csrf = new Csrf(new SessionTokenStorage(), ttlSeconds: 60);
        $csrf->generate('k');
        $this->expectException(InvalidTokenException::class);
        $csrf->validate('k', 'wrong');
    }

    public function testMissingToken(): void
    {
        $csrf = new Csrf(new SessionTokenStorage(), ttlSeconds: 60);
        $this->expectException(MissingTokenException::class);
        $csrf->validate('k', null);
    }

    public function testExpiredToken(): void
    {
        $csrf = new Csrf(new SessionTokenStorage(), ttlSeconds: 0);
        $t = $csrf->generate('k');
        // ttlSeconds = 0 -> sofort abgelaufen
        $this->expectException(ExpiredTokenException::class);
        $csrf->validate('k', $t);
    }
}
