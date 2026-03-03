<?php

namespace App\MessageHandler;

use App\Entity\Order;
use App\Message\OrderCreatedMessage;
use App\Repository\ProductRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class OrderCreatedMessageHandler
{
    public function __construct(
        private readonly ProductRepository $productRepository,
        private readonly UserRepository $userRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function __invoke(OrderCreatedMessage $message): void
    {
        $productId = $message->getProductId();
        $product = $this->productRepository->find($productId);

        $userId = $message->getUserId();
        $user = $this->userRepository->find($userId);

        if (!$product || !$user) {
            $this->logger->error(sprintf('Product or user not found for product ID %d or user ID %d', $productId, $userId));
            return;
        }

        $order = new Order();
        $order->setProduct($product);
        $order->setCustomer($user);
        $order->setQuantity($message->getQuantity());
        $this->entityManager->persist($order);

        $newStock = $product->getStock() - $message->getQuantity();
        $product->setStock($newStock);

        $this->entityManager->flush();
    }
}
