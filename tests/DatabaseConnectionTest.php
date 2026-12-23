<?php
use App\Models\User;

class DatabaseConnectionTest extends PHPUnit\Framework\TestCase
{
    public function testDefaultAdminUserExists(): void
    {
        $user = (new User())->findByUsername('admin');
        $this->assertNotFalse($user);
        $this->assertSame('admin', $user['username']);
        $this->assertSame('admin', $user['role']);
        $this->assertTrue(password_verify('admin123', $user['password']));
    }

    public function testReferenceTablesAreSeeded(): void
    {
        $this->assertGreaterThan(0, count((new \App\Models\Category())->all()));
        $this->assertGreaterThan(0, count((new \App\Models\Department())->all()));
        $this->assertGreaterThan(0, count((new \App\Models\Building())->all()));
    }

    public function testUnknownUserReturnsNull(): void
    {
        $this->assertNull((new User())->findByUsername('does-not-exist'));
    }

    public function testUsernameExistsOnlyForExistingUsers(): void
    {
        $userModel = new User();
        $this->assertTrue($userModel->usernameExists('admin'));
        $this->assertFalse($userModel->usernameExists('does-not-exist'));
        $this->assertFalse($userModel->usernameExists('another-new-user'));
    }
}
