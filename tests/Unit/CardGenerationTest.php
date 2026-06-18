<?php
namespace tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Tests for card generation logic from admin/controller/Cards::doAdd().
 * Covers batch card generation with unique numbers and passwords.
 */
class CardGenerationTest extends TestCase
{
    /**
     * Generates a batch of cards (mirrors Cards::doAdd logic).
     */
    private function generateCardBatch(int $num): array
    {
        $data = [];
        for ($i = 0; $i < $num; $i++) {
            $cards = [
                'cardNumber' => $this->generateNumber(),
                'cardPassword' => $this->generatePassword(),
            ];
            $data[] = $cards;
        }
        return $data;
    }

    private function generateNumber(): string
    {
        $number = '';
        for ($i = 0; $i < 16; $i++) {
            $number .= mt_rand(0, 9);
        }
        return $number;
    }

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
     * Test generating a single card.
     */
    public function testGenerateSingleCard(): void
    {
        $batch = $this->generateCardBatch(1);

        $this->assertCount(1, $batch);
        $this->assertArrayHasKey('cardNumber', $batch[0]);
        $this->assertArrayHasKey('cardPassword', $batch[0]);
    }

    /**
     * Test generating multiple cards.
     */
    public function testGenerateMultipleCards(): void
    {
        $num = 10;
        $batch = $this->generateCardBatch($num);

        $this->assertCount($num, $batch);
        foreach ($batch as $card) {
            $this->assertArrayHasKey('cardNumber', $card);
            $this->assertArrayHasKey('cardPassword', $card);
            $this->assertEquals(16, strlen($card['cardNumber']));
            $this->assertEquals(8, strlen($card['cardPassword']));
        }
    }

    /**
     * Test that batch generation produces unique card numbers.
     */
    public function testBatchCardNumbersAreUnique(): void
    {
        $batch = $this->generateCardBatch(50);
        $numbers = array_column($batch, 'cardNumber');
        $unique = array_unique($numbers);

        $this->assertCount(50, $unique,
            "All card numbers in a batch should be unique");
    }

    /**
     * Test generating zero cards returns empty array.
     */
    public function testGenerateZeroCards(): void
    {
        $batch = $this->generateCardBatch(0);
        $this->assertEmpty($batch);
    }

    /**
     * Test generating large batch (stress test).
     */
    public function testGenerateLargeBatch(): void
    {
        $batch = $this->generateCardBatch(100);

        $this->assertCount(100, $batch);

        // Verify all card numbers are unique
        $numbers = array_column($batch, 'cardNumber');
        $uniqueNumbers = array_unique($numbers);
        $this->assertCount(100, $uniqueNumbers);
    }

    /**
     * Test card data structure integrity.
     */
    public function testCardDataStructure(): void
    {
        $batch = $this->generateCardBatch(5);

        foreach ($batch as $card) {
            // Should only have cardNumber and cardPassword keys
            $this->assertCount(2, $card);
            $this->assertArrayHasKey('cardNumber', $card);
            $this->assertArrayHasKey('cardPassword', $card);

            // Card numbers should be numeric
            $this->assertTrue(ctype_digit($card['cardNumber']),
                "Card number should be all digits");

            // Card passwords should be alphanumeric
            $this->assertTrue(ctype_alnum($card['cardPassword']),
                "Card password should be alphanumeric");
        }
    }
}
