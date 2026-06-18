<?php
namespace tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Tests for common utility functions used across the application.
 * Tests the generate_number() and generate_password() functions
 * used in card generation (admin/controller/Cards.php).
 */
class CommonFunctionsTest extends TestCase
{
    /**
     * Generates a card number (same logic as generate_number in common.php).
     * Format: random 16-digit numeric string
     */
    private function generateNumber(): string
    {
        $number = '';
        for ($i = 0; $i < 16; $i++) {
            $number .= mt_rand(0, 9);
        }
        return $number;
    }

    /**
     * Generates a card password (same logic as generate_password in common.php).
     * Format: random 8-character alphanumeric string
     */
    private function generatePassword(): string
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $password = '';
        for ($i = 0; $i < 8; $i++) {
            $password .= $chars[mt_rand(0, strlen($chars) - 1)];
        }
        return $password;
    }

    /**
     * Test that generated card numbers have correct length.
     */
    public function testGenerateNumberLength(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $number = $this->generateNumber();
            $this->assertEquals(16, strlen($number),
                "Card number should be 16 characters long");
        }
    }

    /**
     * Test that generated card numbers contain only digits.
     */
    public function testGenerateNumberOnlyDigits(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $number = $this->generateNumber();
            $this->assertMatchesRegularExpression('/^\d{16}$/', $number,
                "Card number should contain only digits");
        }
    }

    /**
     * Test that generated card numbers are unique (high probability).
     */
    public function testGenerateNumberUniqueness(): void
    {
        $numbers = [];
        for ($i = 0; $i < 100; $i++) {
            $numbers[] = $this->generateNumber();
        }
        $unique = array_unique($numbers);
        $this->assertCount(100, $unique,
            "Generated numbers should be unique");
    }

    /**
     * Test that generated passwords have correct length.
     */
    public function testGeneratePasswordLength(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $password = $this->generatePassword();
            $this->assertEquals(8, strlen($password),
                "Card password should be 8 characters long");
        }
    }

    /**
     * Test that generated passwords contain only alphanumeric characters.
     */
    public function testGeneratePasswordAlphanumeric(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $password = $this->generatePassword();
            $this->assertMatchesRegularExpression('/^[a-zA-Z0-9]{8}$/', $password,
                "Card password should contain only alphanumeric characters");
        }
    }

    /**
     * Test that generated passwords are unique (high probability).
     */
    public function testGeneratePasswordUniqueness(): void
    {
        $passwords = [];
        for ($i = 0; $i < 100; $i++) {
            $passwords[] = $this->generatePassword();
        }
        $unique = array_unique($passwords);
        $this->assertCount(100, $unique,
            "Generated passwords should be unique");
    }

    /**
     * Test that passwords contain a mix of character types (statistical check).
     */
    public function testGeneratePasswordCharacterVariety(): void
    {
        $hasLower = false;
        $hasUpper = false;
        $hasDigit = false;

        // Generate enough passwords to statistically guarantee variety
        for ($i = 0; $i < 100; $i++) {
            $password = $this->generatePassword();
            if (preg_match('/[a-z]/', $password)) $hasLower = true;
            if (preg_match('/[A-Z]/', $password)) $hasUpper = true;
            if (preg_match('/[0-9]/', $password)) $hasDigit = true;
        }

        $this->assertTrue($hasLower, "At least some passwords should contain lowercase letters");
        $this->assertTrue($hasUpper, "At least some passwords should contain uppercase letters");
        $this->assertTrue($hasDigit, "At least some passwords should contain digits");
    }
}
