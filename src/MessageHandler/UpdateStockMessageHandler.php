<?php

namespace App\MessageHandler;

use App\Message\UpdateStockMessage;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class UpdateStockMessageHandler
{
    public function __construct(
        private readonly ProductRepository $productRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function __invoke(UpdateStockMessage $message): void
    {
        $productId = $message->getProductId();
        $product = $this->productRepository->find($productId);

        if (!$product) {
            $this->logger->error(sprintf('Product with id %d not found', $productId));
            return;
        }

        $newStock = $product->getStock() - $message->getQuantity();
        $product->setStock($newStock);

        $this->entityManager->flush();

        $this->logger->info(sprintf('Stock updated for product %d', $productId));
    }
}
