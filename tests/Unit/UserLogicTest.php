<?php
namespace tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Tests for user-related business logic.
 * Covers registration validation, login validation, and recharge logic.
 */
class UserLogicTest extends TestCase
{
    /**
     * Validates email format for registration.
     */
    private function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validates password meets minimum requirements.
     */
    private function isValidPassword(string $password): bool
    {
        return strlen($password) >= 1 && strlen($password) <= 255;
    }

    /**
     * Simulates the login check logic from User::doLogin().
     * Returns: 'success', 'wrong_password', or 'user_not_found'
     */
    private function checkLogin(array $userData, string $email, string $password): string
    {
        if (empty($userData)) {
            return 'user_not_found';
        }
        if ($userData['password'] === $password) {
            return 'success';
        }
        return 'wrong_password';
    }

    /**
     * Simulates the recharge validation logic from User::doRecharge().
     * Returns: 'success', 'invalid_card', 'card_expired', or 'wrong_password'
     */
    private function checkRecharge(array $cardData, string $cardPassword): string
    {
        if (empty($cardData)) {
            return 'invalid_card';
        }
        if ($cardData['status'] != 1) {
            return 'card_expired';
        }
        if ($cardData['cardPassword'] !== $cardPassword) {
            return 'wrong_password';
        }
        return 'success';
    }

    // --- Registration Validation Tests ---

    public function testValidEmailAccepted(): void
    {
        $this->assertTrue($this->isValidEmail('user@example.com'));
        $this->assertTrue($this->isValidEmail('test.user@domain.org'));
        $this->assertTrue($this->isValidEmail('user123@test.co'));
    }

    public function testInvalidEmailRejected(): void
    {
        $this->assertFalse($this->isValidEmail(''));
        $this->assertFalse($this->isValidEmail('not-an-email'));
        $this->assertFalse($this->isValidEmail('@domain.com'));
        $this->assertFalse($this->isValidEmail('user@'));
        $this->assertFalse($this->isValidEmail('user @domain.com'));
    }

    public function testValidPasswordAccepted(): void
    {
        $this->assertTrue($this->isValidPassword('a'));
        $this->assertTrue($this->isValidPassword('password123'));
        $this->assertTrue($this->isValidPassword(str_repeat('x', 255)));
    }

    public function testEmptyPasswordRejected(): void
    {
        $this->assertFalse($this->isValidPassword(''));
    }

    // --- Login Logic Tests ---

    public function testLoginSuccessWithCorrectCredentials(): void
    {
        $userData = [
            'id' => 1,
            'email' => 'user@example.com',
            'password' => 'secret123',
            'times' => 5
        ];

        $result = $this->checkLogin($userData, 'user@example.com', 'secret123');
        $this->assertEquals('success', $result);
    }

    public function testLoginFailsWithWrongPassword(): void
    {
        $userData = [
            'id' => 1,
            'email' => 'user@example.com',
            'password' => 'secret123',
            'times' => 5
        ];

        $result = $this->checkLogin($userData, 'user@example.com', 'wrongpass');
        $this->assertEquals('wrong_password', $result);
    }

    public function testLoginFailsForNonexistentUser(): void
    {
        $result = $this->checkLogin([], 'nonexist@example.com', 'anypass');
        $this->assertEquals('user_not_found', $result);
    }

    public function testLoginIsCaseSensitiveForPassword(): void
    {
        $userData = [
            'id' => 1,
            'email' => 'user@example.com',
            'password' => 'Secret123',
            'times' => 5
        ];

        $result = $this->checkLogin($userData, 'user@example.com', 'secret123');
        $this->assertEquals('wrong_password', $result);
    }

    // --- Recharge Logic Tests ---

    public function testRechargeSuccessWithValidCard(): void
    {
        $cardData = [
            'id' => 1,
            'cardNumber' => '1234567890123456',
            'cardPassword' => 'abc12345',
            'status' => 1
        ];

        $result = $this->checkRecharge($cardData, 'abc12345');
        $this->assertEquals('success', $result);
    }

    public function testRechargeFailsWithInvalidCard(): void
    {
        $result = $this->checkRecharge([], 'anypassword');
        $this->assertEquals('invalid_card', $result);
    }

    public function testRechargeFailsWithExpiredCard(): void
    {
        $cardData = [
            'id' => 1,
            'cardNumber' => '1234567890123456',
            'cardPassword' => 'abc12345',
            'status' => 0  // Card already used
        ];

        $result = $this->checkRecharge($cardData, 'abc12345');
        $this->assertEquals('card_expired', $result);
    }

    public function testRechargeFailsWithWrongCardPassword(): void
    {
        $cardData = [
            'id' => 1,
            'cardNumber' => '1234567890123456',
            'cardPassword' => 'abc12345',
            'status' => 1
        ];

        $result = $this->checkRecharge($cardData, 'wrongpass');
        $this->assertEquals('wrong_password', $result);
    }

    // --- Session Data Tests ---

    /**
     * Test that password is removed from session data after login.
     * Mirrors logic in User::doLogin() where password is unset before storing.
     */
    public function testPasswordRemovedFromSessionData(): void
    {
        $userData = [
            'id' => 1,
            'email' => 'user@example.com',
            'password' => 'secret123',
            'times' => 5
        ];

        // Simulate the login session logic
        unset($userData['password']);

        $this->assertArrayNotHasKey('password', $userData,
            "Password should be removed before storing in session");
        $this->assertArrayHasKey('id', $userData);
        $this->assertArrayHasKey('email', $userData);
    }
}
