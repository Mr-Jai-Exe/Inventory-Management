<?php
use App\Models\AdminCode;

class AuthCodeTest extends PHPUnit\Framework\TestCase
{
    public function testAdminCodeIsSixPlusHexChars(): void
    {
        $code = strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
        $this->assertMatchesRegularExpression('/^[0-9A-F]{8}$/', $code);
    }

    public function testCreateAndFindCode(): void
    {
        $codeModel = new AdminCode();
        $db = \App\Config\Database::connection();
        $db->prepare("DELETE FROM admin_codes WHERE code = 'TESTCODE1'")->execute();
        $id = $codeModel->createCode('TESTCODE1', 60);
        $this->assertGreaterThan(0, $id);

        $found = $codeModel->findByCode('TESTCODE1');
        $this->assertNotFalse($found);
        $this->assertSame('available', $found['status']);
    }

    public function testMarkUsed(): void
    {
        $codeModel = new AdminCode();
        $db = \App\Config\Database::connection();
        $db->prepare("DELETE FROM admin_codes WHERE code = 'TESTCODE2'")->execute();
        $id = $codeModel->createCode('TESTCODE2', 60);
        $codeModel->markUsed($id, 1);

        $found = $codeModel->findByCode('TESTCODE2');
        $this->assertSame('used', $found['status']);
    }

    public function testAvailableCodesExcludesExpired(): void
    {
        $codeModel = new AdminCode();
        // Insert an expired code directly
        $db = \App\Config\Database::connection();
        $db->prepare("DELETE FROM admin_codes WHERE code = 'EXPIRED1'")->execute();
        $past = date('Y-m-d H:i:s', strtotime('-1 hour'));
        $db->prepare("INSERT INTO admin_codes (code, status, created_at, expires_at)
                      VALUES (:c, 'available', :now, :past)")
            ->execute([':c' => 'EXPIRED1', ':now' => $past, ':past' => $past]);

        $codeModel->expireOld();
        $available = $codeModel->availableCodes();
        $codes = array_column($available, 'code');
        $this->assertNotContains('EXPIRED1', $codes);    }
}
