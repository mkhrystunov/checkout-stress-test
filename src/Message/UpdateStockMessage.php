<?php

namespace App\Message;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage('async')]
final class UpdateStockMessage
{
    public function __construct(
        private readonly int $productId,
        private readonly int $quantity = 1,
    ) {
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getQuantity(): int
    {
        return $this->quantity;

    }
}
