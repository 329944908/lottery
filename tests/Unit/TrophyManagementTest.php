<?php
namespace tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Tests for trophy/prize management logic from admin/controller/Trophy.
 * Covers trophy data validation, image URL construction, and update logic.
 */
class TrophyManagementTest extends TestCase
{
    /**
     * Validates trophy data for update (mirrors Trophy::doEdit logic).
     */
    private function validateTrophyData(array $data): array
    {
        $errors = [];

        if (empty($data['trophy_name'])) {
            $errors[] = 'trophy_name_required';
        }
        if (!isset($data['trophy_price']) || $data['trophy_price'] < 0) {
            $errors[] = 'trophy_price_invalid';
        }
        if (!isset($data['trophy_probability']) || $data['trophy_probability'] < 0 || $data['trophy_probability'] > 100) {
            $errors[] = 'trophy_probability_invalid';
        }
        if (!isset($data['trophy_stock']) || $data['trophy_stock'] < 0) {
            $errors[] = 'trophy_stock_invalid';
        }

        return $errors;
    }

    /**
     * Builds the full image URL (mirrors Index::index logic).
     */
    private function buildImageUrl(string $trophyImg): string
    {
        return 'http://lottery.com/uploads/' . $trophyImg;
    }

    /**
     * Builds a probability array from trophy records (mirrors Index::chance logic).
     */
    private function buildProbabilityArray(array $trophies): array
    {
        $arr = [];
        foreach ($trophies as $trophy) {
            $arr[$trophy['id']] = $trophy['trophy_probability'];
        }
        return $arr;
    }

    // --- Trophy Data Validation ---

    public function testValidTrophyDataPassesValidation(): void
    {
        $data = [
            'trophy_name' => 'iPhone 13',
            'trophy_price' => 5999,
            'trophy_probability' => 5,
            'trophy_stock' => 10,
        ];

        $errors = $this->validateTrophyData($data);
        $this->assertEmpty($errors, "Valid trophy data should have no errors");
    }

    public function testEmptyNameFailsValidation(): void
    {
        $data = [
            'trophy_name' => '',
            'trophy_price' => 100,
            'trophy_probability' => 10,
            'trophy_stock' => 5,
        ];

        $errors = $this->validateTrophyData($data);
        $this->assertContains('trophy_name_required', $errors);
    }

    public function testNegativePriceFailsValidation(): void
    {
        $data = [
            'trophy_name' => 'Test',
            'trophy_price' => -1,
            'trophy_probability' => 10,
            'trophy_stock' => 5,
        ];

        $errors = $this->validateTrophyData($data);
        $this->assertContains('trophy_price_invalid', $errors);
    }

    public function testZeroPricePassesValidation(): void
    {
        $data = [
            'trophy_name' => 'Thank you for playing',
            'trophy_price' => 0,
            'trophy_probability' => 50,
            'trophy_stock' => 999,
        ];

        $errors = $this->validateTrophyData($data);
        $this->assertEmpty($errors,
            "Zero price (consolation prize) should be valid");
    }

    public function testProbabilityOverHundredFailsValidation(): void
    {
        $data = [
            'trophy_name' => 'Test',
            'trophy_price' => 100,
            'trophy_probability' => 101,
            'trophy_stock' => 5,
        ];

        $errors = $this->validateTrophyData($data);
        $this->assertContains('trophy_probability_invalid', $errors);
    }

    public function testNegativeProbabilityFailsValidation(): void
    {
        $data = [
            'trophy_name' => 'Test',
            'trophy_price' => 100,
            'trophy_probability' => -1,
            'trophy_stock' => 5,
        ];

        $errors = $this->validateTrophyData($data);
        $this->assertContains('trophy_probability_invalid', $errors);
    }

    public function testNegativeStockFailsValidation(): void
    {
        $data = [
            'trophy_name' => 'Test',
            'trophy_price' => 100,
            'trophy_probability' => 10,
            'trophy_stock' => -1,
        ];

        $errors = $this->validateTrophyData($data);
        $this->assertContains('trophy_stock_invalid', $errors);
    }

    // --- Image URL Construction ---

    public function testBuildImageUrl(): void
    {
        $url = $this->buildImageUrl('prize1.jpg');
        $this->assertEquals('http://lottery.com/uploads/prize1.jpg', $url);
    }

    public function testBuildImageUrlWithSubdirectory(): void
    {
        $url = $this->buildImageUrl('20210101/abc123.png');
        $this->assertEquals('http://lottery.com/uploads/20210101/abc123.png', $url);
    }

    // --- Probability Array Building ---

    public function testBuildProbabilityArray(): void
    {
        $trophies = [
            ['id' => 1, 'trophy_name' => 'Prize A', 'trophy_probability' => 20],
            ['id' => 2, 'trophy_name' => 'Prize B', 'trophy_probability' => 30],
            ['id' => 3, 'trophy_name' => 'Prize C', 'trophy_probability' => 50],
        ];

        $result = $this->buildProbabilityArray($trophies);

        $this->assertEquals([1 => 20, 2 => 30, 3 => 50], $result);
    }

    public function testBuildProbabilityArrayEmpty(): void
    {
        $result = $this->buildProbabilityArray([]);
        $this->assertEmpty($result);
    }

    public function testBuildProbabilityArraySingleItem(): void
    {
        $trophies = [
            ['id' => 5, 'trophy_name' => 'Only Prize', 'trophy_probability' => 100],
        ];

        $result = $this->buildProbabilityArray($trophies);
        $this->assertEquals([5 => 100], $result);
    }

    public function testProbabilityArraySumsCorrectly(): void
    {
        $trophies = [
            ['id' => 1, 'trophy_probability' => 10],
            ['id' => 2, 'trophy_probability' => 20],
            ['id' => 3, 'trophy_probability' => 30],
            ['id' => 4, 'trophy_probability' => 40],
        ];

        $result = $this->buildProbabilityArray($trophies);
        $this->assertEquals(100, array_sum($result),
            "All probabilities should sum to 100");
    }
}
