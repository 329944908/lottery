<?php
namespace tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Tests for order management logic from admin/controller/Order
 * and home/controller/Order.
 */
class OrderLogicTest extends TestCase
{
    /**
     * Simulates the order send/ship logic.
     * Changes order status from 0 (pending) to 1 (shipped).
     */
    private function sendOrder(array &$order): bool
    {
        if ($order['status'] == 0) {
            $order['status'] = 1;
            return true;
        }
        return false;
    }

    /**
     * Simulates building order list with associated trophy names.
     */
    private function buildOrderListWithTrophyNames(array $orders, array $trophies): array
    {
        foreach ($orders as $key => $order) {
            foreach ($trophies as $trophy) {
                if ($trophy['id'] == $order['trophy_id']) {
                    $orders[$key]['trophy_name'] = $trophy['trophy_name'];
                    break;
                }
            }
        }
        return $orders;
    }

    // --- Order Shipping Tests ---

    public function testSendOrderChangesStatusToShipped(): void
    {
        $order = ['id' => 1, 'user_id' => 1, 'trophy_id' => 2, 'status' => 0];

        $result = $this->sendOrder($order);

        $this->assertTrue($result);
        $this->assertEquals(1, $order['status'],
            "Order status should be changed to 1 (shipped)");
    }

    public function testCannotSendAlreadyShippedOrder(): void
    {
        $order = ['id' => 1, 'user_id' => 1, 'trophy_id' => 2, 'status' => 1];

        $result = $this->sendOrder($order);

        $this->assertFalse($result,
            "Should not be able to ship an already shipped order");
        $this->assertEquals(1, $order['status']);
    }

    // --- Order List Building Tests ---

    public function testBuildOrderListWithTrophyNames(): void
    {
        $orders = [
            ['id' => 1, 'user_id' => 1, 'trophy_id' => 1],
            ['id' => 2, 'user_id' => 2, 'trophy_id' => 3],
        ];
        $trophies = [
            ['id' => 1, 'trophy_name' => 'iPhone'],
            ['id' => 2, 'trophy_name' => 'iPad'],
            ['id' => 3, 'trophy_name' => 'MacBook'],
        ];

        $result = $this->buildOrderListWithTrophyNames($orders, $trophies);

        $this->assertEquals('iPhone', $result[0]['trophy_name']);
        $this->assertEquals('MacBook', $result[1]['trophy_name']);
    }

    public function testBuildOrderListWithEmptyOrders(): void
    {
        $orders = [];
        $trophies = [
            ['id' => 1, 'trophy_name' => 'iPhone'],
        ];

        $result = $this->buildOrderListWithTrophyNames($orders, $trophies);

        $this->assertEmpty($result);
    }

    public function testBuildOrderListPreservesOrderData(): void
    {
        $orders = [
            ['id' => 5, 'user_id' => 10, 'trophy_id' => 2, 'order_num' => '12345'],
        ];
        $trophies = [
            ['id' => 2, 'trophy_name' => 'Gift Card'],
        ];

        $result = $this->buildOrderListWithTrophyNames($orders, $trophies);

        $this->assertEquals(5, $result[0]['id']);
        $this->assertEquals(10, $result[0]['user_id']);
        $this->assertEquals('12345', $result[0]['order_num']);
        $this->assertEquals('Gift Card', $result[0]['trophy_name']);
    }
}
