<?php

namespace App\Message;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage('async')]
final class OrderCreatedMessage
{
    public function __construct(
        private readonly int $productId,
        private readonly int $userId,
        private readonly int $quantity,
    ) {
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getUserId(): int
    {
        return $this->userId;

    }

    public function getQuantity(): int
    {
        return $this->quantity;

    }
}
