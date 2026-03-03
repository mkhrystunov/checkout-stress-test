<?php

namespace App\DataFixtures;

use App\Entity\Product;
use App\Service\InventoryService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly InventoryService $inventoryService,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $product = new Product();
        $product->setName('Post stamp');
        $product->setPrice('100.00');
        $product->setStock(1000);

        $manager->persist($product);

        $manager->flush();

        $this->inventoryService->syncStock($product->getId(), 1000);
    }
}
