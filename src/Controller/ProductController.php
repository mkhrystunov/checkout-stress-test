<?php

namespace App\Controller;

use App\Entity\Product;
use App\Message\OrderCreatedMessage;
use App\Service\InventoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ProductController extends AbstractController
{
    #[Route('/product/{id}', name: 'app_product')]
    public function index(Product $product, InventoryService $inventoryService): Response
    {
        return $this->render('product/index.html.twig', [
            'product' => $product,
            'stock' => $inventoryService->getQuickStock($product->getId()),
        ]);
    }

    #[Route('/checkout/{id}', name: 'app_product_checkout', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function checkout(
        Product $product,
        Request $request,
        InventoryService $inventory,
        MessageBusInterface $bus
    ): Response {
        $quantity = $request->request->getInt('quantity', 1);

        if (!$inventory->reserveItem($product->getId(), $quantity)) {
            $this->addFlash('error', 'Insufficient stock.');
            return $this->redirectToRoute('app_product', ['id' => $product->getId()]);
        }

        $bus->dispatch(new OrderCreatedMessage(
            $product->getId(),
            $this->getUser()->getId(),
            $quantity
        ));

        $this->addFlash('success', "Requested {$quantity} {$product->getName()}");

        return $this->redirectToRoute('app_my_orders');
    }
}

