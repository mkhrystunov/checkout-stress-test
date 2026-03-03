<?php

namespace App\Tests\Service;

use App\Service\InventoryService;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class InventoryServiceTest extends KernelTestCase
{
    private InventoryService $inventoryService;
    private \Redis $redis;

    protected function setUp(): void
    {
        self::bootKernel();
        $container = static::getContainer();

        $this->inventoryService = $container->get(InventoryService::class);

        $this->redis = $container->get('inventory.redis_client');

        $this->redis->flushDB();
    }

    public function testReservationDecrementsStockAtomically(): void
    {
        $productId = 1;
        $this->inventoryService->syncStock($productId, 10);

        $this->assertTrue($this->inventoryService->reserveItem($productId, 3));

        $this->assertEquals(7, (int) $this->redis->get("product:stock:$productId"));
    }

    public function testCannotReserveMoreThanAvailable(): void
    {
        $productId = 2;
        $this->inventoryService->syncStock($productId, 1);

        $this->assertTrue($this->inventoryService->reserveItem($productId, 1));

        $this->assertFalse($this->inventoryService->reserveItem($productId, 1));

        $this->assertEquals(0, (int) $this->redis->get("product:stock:$productId"));
    }

    public function testConcurrencyRaceConditionSimulation(): void
    {
        $productId = 3;
        $this->inventoryService->syncStock($productId, 1);

        $results = [];
        for ($i = 0; $i < 10; $i++) {
            $results[] = $this->inventoryService->reserveItem($productId);
        }

        $successes = array_filter($results, fn($res) => $res === true);
        $this->assertCount(1, $successes);
        $this->assertEquals(0, (int) $this->redis->get("product:stock:$productId"));
    }
}
