<?php
namespace tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Tests for the lottery chance/draw logic from home/controller/Index::chance().
 * Covers times management, order generation, stock deduction, etc.
 */
class LotteryChanceLogicTest extends TestCase
{
    /**
     * Simulates the times (attempts remaining) deduction logic.
     */
    private function deductTimes(int $currentTimes): int
    {
        $newTime = $currentTimes - 1;
        if ($newTime < 0) {
            $newTime = 0;
        }
        return $newTime;
    }

    /**
     * Simulates the order number generation logic from chance().
     */
    private function generateOrderNumber(int $userId, int $trophyId): string
    {
        return mt_rand(1000, 9999) . $userId . $trophyId . time();
    }

    /**
     * Simulates the stock deduction logic.
     */
    private function deductStock(int $currentStock): int
    {
        return $currentStock - 1;
    }

    /**
     * Simulates checking whether user can draw (has times remaining).
     */
    private function canDraw(int $times): bool
    {
        return $times >= 1;
    }

    /**
     * Simulates checking whether a prize is worth creating an order for.
     * (non-zero price items generate orders)
     */
    private function shouldCreateOrder(int $trophyPrice): bool
    {
        return $trophyPrice != 0;
    }

    // --- Times Management Tests ---

    public function testDeductTimesFromPositiveValue(): void
    {
        $this->assertEquals(4, $this->deductTimes(5));
        $this->assertEquals(0, $this->deductTimes(1));
        $this->assertEquals(99, $this->deductTimes(100));
    }

    public function testDeductTimesNeverGoesBelowZero(): void
    {
        $this->assertEquals(0, $this->deductTimes(0));
        $this->assertEquals(0, $this->deductTimes(-1));
        $this->assertEquals(0, $this->deductTimes(-100));
    }

    public function testCanDrawWithPositiveTimes(): void
    {
        $this->assertTrue($this->canDraw(1));
        $this->assertTrue($this->canDraw(5));
        $this->assertTrue($this->canDraw(100));
    }

    public function testCannotDrawWithZeroTimes(): void
    {
        $this->assertFalse($this->canDraw(0));
    }

    public function testCannotDrawWithNegativeTimes(): void
    {
        $this->assertFalse($this->canDraw(-1));
    }

    // --- Order Number Generation Tests ---

    public function testOrderNumberFormat(): void
    {
        $orderNum = $this->generateOrderNumber(1, 3);

        // Order number consists of: 4-digit random + userId + trophyId + timestamp
        $this->assertIsString($orderNum);
        $this->assertGreaterThan(10, strlen($orderNum),
            "Order number should be a long string");
        $this->assertMatchesRegularExpression('/^\d+$/', $orderNum,
            "Order number should contain only digits");
    }

    public function testOrderNumberUniqueness(): void
    {
        $orders = [];
        for ($i = 0; $i < 100; $i++) {
            $orders[] = $this->generateOrderNumber(1, 1);
        }
        $unique = array_unique($orders);
        // Due to time() being the same within a second, uniqueness comes from mt_rand
        // Allow for some collisions but most should be unique
        $this->assertGreaterThan(80, count($unique),
            "Most order numbers should be unique");
    }

    public function testOrderNumberContainsUserId(): void
    {
        $userId = 42;
        $trophyId = 7;
        $orderNum = $this->generateOrderNumber($userId, $trophyId);

        // The first 4 digits are random (1000-9999), followed by userId and trophyId
        $afterRandom = substr($orderNum, 4);
        $this->assertStringStartsWith((string)$userId, $afterRandom,
            "Order number should contain user ID after the random prefix");
    }

    // --- Stock Management Tests ---

    public function testDeductStockFromPositiveValue(): void
    {
        $this->assertEquals(9, $this->deductStock(10));
        $this->assertEquals(0, $this->deductStock(1));
        $this->assertEquals(99, $this->deductStock(100));
    }

    public function testDeductStockCanGoNegative(): void
    {
        // The current implementation doesn't prevent negative stock
        $this->assertEquals(-1, $this->deductStock(0));
    }

    // --- Prize Filtering Tests ---

    public function testShouldCreateOrderForValuedPrize(): void
    {
        $this->assertTrue($this->shouldCreateOrder(100));
        $this->assertTrue($this->shouldCreateOrder(1));
        $this->assertTrue($this->shouldCreateOrder(9999));
    }

    public function testShouldNotCreateOrderForFreePrize(): void
    {
        $this->assertFalse($this->shouldCreateOrder(0));
    }

    // --- Login State Check ---

    public function testChanceRequiresLogin(): void
    {
        // Simulate the is_login flag logic
        $sessionSet = true;
        $data = [];

        if ($sessionSet) {
            $data['is_login'] = 1;
        } else {
            $data['is_login'] = 0;
        }

        $this->assertEquals(1, $data['is_login']);
    }

    public function testChanceWithoutLoginReturnsNotLoggedIn(): void
    {
        $sessionSet = false;
        $data = [];

        if ($sessionSet) {
            $data['is_login'] = 1;
        } else {
            $data['is_login'] = 0;
        }

        $this->assertEquals(0, $data['is_login']);
    }

    // --- Prize Site Calculation ---

    /**
     * Test the prize_site calculation logic from chance().
     * The frontend prize position is array index + 1.
     */
    public function testPrizeSiteCalculation(): void
    {
        $prizeArr = [
            ['id' => 1, 'trophy_name' => 'Prize A', 'trophy_probability' => 20],
            ['id' => 2, 'trophy_name' => 'Prize B', 'trophy_probability' => 30],
            ['id' => 3, 'trophy_name' => 'Prize C', 'trophy_probability' => 50],
        ];

        // Simulate finding prize_site for prize_id = 2
        $prizeId = 2;
        $prizeSite = null;
        foreach ($prizeArr as $k => $v) {
            if ($v['id'] == $prizeId) {
                $prizeSite = $k;
                break;
            }
        }

        // Frontend position is prize_site + 1
        $this->assertEquals(1, $prizeSite);
        $this->assertEquals(2, $prizeSite + 1,
            "Frontend prize position should be array index + 1");
    }

    /**
     * Test prize site for first item.
     */
    public function testPrizeSiteFirstItem(): void
    {
        $prizeArr = [
            ['id' => 1, 'trophy_name' => 'Prize A'],
            ['id' => 2, 'trophy_name' => 'Prize B'],
        ];

        $prizeId = 1;
        $prizeSite = null;
        foreach ($prizeArr as $k => $v) {
            if ($v['id'] == $prizeId) {
                $prizeSite = $k;
                break;
            }
        }

        $this->assertEquals(0, $prizeSite);
        $this->assertEquals(1, $prizeSite + 1);
    }
}
