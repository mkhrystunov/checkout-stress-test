<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use App\Service\InventoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        ProductRepository $productRepository,
        InventoryService $inventoryService,
    ): Response
    {
        $products = $productRepository->findAll();

        $productStocks = [];
        foreach ($products as $product) {
            $productStocks[$product->getId()] = $inventoryService->getQuickStock($product->getId());
        }

        return $this->render('main/index.html.twig', [
            'products' => $products,
            'stocks' => $productStocks,
        ]);
    }
}
