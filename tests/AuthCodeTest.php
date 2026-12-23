<?php
use App\Controllers\AuthController;

class AuthCodeTest extends PHPUnit\Framework\TestCase
{
    public function testAdminCodeIsSixHexChars(): void
    {
        $code = AuthController::generateAdminCode();
        $this->assertMatchesRegularExpression('/^[0-9a-f]{6}$/', $code);
    }

    public function testAdminCodeVerifiesInCurrentWindow(): void
    {
        $code = AuthController::generateAdminCode();
        $this->assertTrue(AuthController::verifyAdminCode($code));
    }

    public function testAdminCodeRejectsInvalidCode(): void
    {
        $this->assertFalse(AuthController::verifyAdminCode(''));
        $this->assertFalse(AuthController::verifyAdminCode('000000'));
    }
}
