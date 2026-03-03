<?php

namespace App\DataFixtures;

use App\Entity\Product;
use App\Entity\User;
use App\Service\InventoryService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly InventoryService $inventoryService,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $user = new User();
        $user->setEmail('user@example.com');
        $user->setPassword($this->passwordHasher->hashPassword($user, 'password'));
        $user->setRoles(['ROLE_USER']);

        $manager->persist($user);

        $product = new Product();
        $product->setName('Post stamp');
        $product->setPrice('100.00');
        $product->setStock(1000);

        $manager->persist($product);

        $manager->flush();

        $this->inventoryService->syncStock($product->getId(), 1000);
    }
}
