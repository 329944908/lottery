<?php
namespace tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Tests for the getRand() probability-based random selection algorithm
 * from app\home\controller\Index.
 *
 * This is the core lottery logic that selects a prize based on weighted probabilities.
 */
class GetRandAlgorithmTest extends TestCase
{
    /**
     * Reimplementation of the getRand algorithm for isolated testing.
     * This mirrors the logic in app\home\controller\Index::getRand()
     */
    private function getRand(array $proArr)
    {
        $data = '';
        $proSum = array_sum($proArr);

        foreach ($proArr as $k => $v) {
            $randNum = mt_rand(1, $proSum);
            if ($randNum <= $v) {
                $data = $k;
                break;
            } else {
                $proSum -= $v;
            }
        }
        unset($proArr);
        return $data;
    }

    /**
     * Test that getRand returns a valid key from the probability array.
     */
    public function testReturnsValidKey(): void
    {
        $proArr = [1 => 20, 2 => 30, 3 => 50];

        for ($i = 0; $i < 100; $i++) {
            $result = $this->getRand($proArr);
            $this->assertContains($result, [1, 2, 3],
                "getRand should return a key from the probability array");
        }
    }

    /**
     * Test with a single item — should always return that item.
     */
    public function testSingleItemAlwaysReturned(): void
    {
        $proArr = [5 => 100];

        for ($i = 0; $i < 50; $i++) {
            $result = $this->getRand($proArr);
            $this->assertEquals(5, $result,
                "With only one item, it should always be selected");
        }
    }

    /**
     * Test that probability distribution is roughly correct over many iterations.
     * With items having probability 10, 20, 70, we expect roughly 10%, 20%, 70% distribution.
     */
    public function testProbabilityDistribution(): void
    {
        $proArr = [1 => 10, 2 => 20, 3 => 70];
        $counts = [1 => 0, 2 => 0, 3 => 0];
        $iterations = 10000;

        for ($i = 0; $i < $iterations; $i++) {
            $result = $this->getRand($proArr);
            $counts[$result]++;
        }

        // Allow 5% tolerance for randomness
        $tolerance = 0.05;

        $this->assertEqualsWithDelta(0.10, $counts[1] / $iterations, $tolerance,
            "Item 1 should be selected ~10% of the time");
        $this->assertEqualsWithDelta(0.20, $counts[2] / $iterations, $tolerance,
            "Item 2 should be selected ~20% of the time");
        $this->assertEqualsWithDelta(0.70, $counts[3] / $iterations, $tolerance,
            "Item 3 should be selected ~70% of the time");
    }

    /**
     * Test with equal probabilities — distribution should be roughly uniform.
     */
    public function testEqualProbabilities(): void
    {
        $proArr = [1 => 25, 2 => 25, 3 => 25, 4 => 25];
        $counts = [1 => 0, 2 => 0, 3 => 0, 4 => 0];
        $iterations = 10000;

        for ($i = 0; $i < $iterations; $i++) {
            $result = $this->getRand($proArr);
            $counts[$result]++;
        }

        $tolerance = 0.05;
        foreach ($counts as $key => $count) {
            $this->assertEqualsWithDelta(0.25, $count / $iterations, $tolerance,
                "Item $key should be selected ~25% of the time");
        }
    }

    /**
     * Test with a zero-probability item — it should never be selected
     * when other items have non-zero probability.
     */
    public function testZeroProbabilityNeverSelected(): void
    {
        $proArr = [1 => 0, 2 => 50, 3 => 50];
        $iterations = 1000;

        for ($i = 0; $i < $iterations; $i++) {
            $result = $this->getRand($proArr);
            $this->assertNotEquals(1, $result,
                "Item with 0 probability should never be selected");
        }
    }

    /**
     * Test with very skewed probabilities (1 item dominates).
     */
    public function testSkewedProbability(): void
    {
        $proArr = [1 => 99, 2 => 1];
        $counts = [1 => 0, 2 => 0];
        $iterations = 10000;

        for ($i = 0; $i < $iterations; $i++) {
            $result = $this->getRand($proArr);
            $counts[$result]++;
        }

        // Item 1 should dominate (>90% due to randomness tolerance)
        $this->assertGreaterThan(0.90, $counts[1] / $iterations,
            "Item with 99% probability should be selected most of the time");
    }

    /**
     * Test that non-sequential keys work correctly.
     */
    public function testNonSequentialKeys(): void
    {
        $proArr = [10 => 30, 20 => 30, 30 => 40];
        $iterations = 1000;

        for ($i = 0; $i < $iterations; $i++) {
            $result = $this->getRand($proArr);
            $this->assertContains($result, [10, 20, 30],
                "Result should be one of the non-sequential keys");
        }
    }

    /**
     * Test with large probability values.
     */
    public function testLargeProbabilityValues(): void
    {
        $proArr = [1 => 1000, 2 => 2000, 3 => 7000];
        $counts = [1 => 0, 2 => 0, 3 => 0];
        $iterations = 5000;

        for ($i = 0; $i < $iterations; $i++) {
            $result = $this->getRand($proArr);
            $counts[$result]++;
        }

        $tolerance = 0.05;
        $this->assertEqualsWithDelta(0.10, $counts[1] / $iterations, $tolerance);
        $this->assertEqualsWithDelta(0.20, $counts[2] / $iterations, $tolerance);
        $this->assertEqualsWithDelta(0.70, $counts[3] / $iterations, $tolerance);
    }

    /**
     * Test that the algorithm handles two items with equal probability.
     */
    public function testTwoEqualItems(): void
    {
        $proArr = [1 => 50, 2 => 50];
        $counts = [1 => 0, 2 => 0];
        $iterations = 10000;

        for ($i = 0; $i < $iterations; $i++) {
            $result = $this->getRand($proArr);
            $counts[$result]++;
        }

        $tolerance = 0.05;
        $this->assertEqualsWithDelta(0.50, $counts[1] / $iterations, $tolerance,
            "Each item should be selected ~50% of the time");
        $this->assertEqualsWithDelta(0.50, $counts[2] / $iterations, $tolerance,
            "Each item should be selected ~50% of the time");
    }
}
