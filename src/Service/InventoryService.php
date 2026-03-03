<?php

namespace App\Service;

use Psr\Log\LoggerInterface;
use Redis;

class InventoryService
{
    public function __construct(
        private readonly Redis $inventoryRedis,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function reserveItem(int $productId, int $quantity = 1): bool
    {
        $key = $this->getRedisKey($productId);

        $remaining = $this->inventoryRedis->decrBy($key, $quantity);

        if ($remaining < 0) {
            $this->inventoryRedis->incrBy($key, $quantity);

            $this->logger->warning("Insufficient stock for product ID: $productId. Requested quantity: $quantity");
            return false;
        }

        return true;
    }

    public function syncStock(int $productId, int $count): void
    {
        $key = $this->getRedisKey($productId);

        $this->inventoryRedis->set($key, $count);

        $this->logger->info("Stock synced for product ID: $productId. Count: $count");
    }

    public function getQuickStock(int $productId): int
    {
        $key = $this->getRedisKey($productId);

        $stock = $this->inventoryRedis->get($key);

        return $stock !== false ? (int)$stock : 0;
    }

    public function releaseItem(int $productId, int $quantity = 1): void
    {
        $key = $this->getRedisKey($productId);

        $this->inventoryRedis->incrBy($key, $quantity);

        $this->logger->info("Item released for product ID: $productId. Quantity: $quantity");
    }

    private function getRedisKey(int $productId): string
    {
        return "product:stock:$productId";
    }
}
