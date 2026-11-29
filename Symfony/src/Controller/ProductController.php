<?php

namespace App\Controller;

use App\Form\ProductType;
use App\Model\Product;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/product')]
class ProductController extends AbstractController
{
    public function __construct(private readonly ProductRepository $products)
    {
    }

    // Read: список усіх записів
    #[Route('/', name: 'app_product_index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('product/index.html.twig', ['products' => $this->products->findAll()]);
    }

    // Create
    #[Route('/new', name: 'app_product_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->products->save($product);

            return $this->redirectToRoute('app_product_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('product/new.html.twig', ['form' => $form]);
    }

    // Read: один запис
    #[Route('/{id<\d+>}', name: 'app_product_show', methods: ['GET'])]
    public function show(int $id): Response
    {
        return $this->render('product/show.html.twig', ['product' => $this->findOr404($id)]);
    }

    // Update
    #[Route('/{id<\d+>}/edit', name: 'app_product_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, int $id): Response
    {
        $product = $this->findOr404($id);
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->products->save($product);

            return $this->redirectToRoute('app_product_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('product/edit.html.twig', ['product' => $product, 'form' => $form]);
    }

    // Delete
    #[Route('/{id<\d+>}', name: 'app_product_delete', methods: ['POST'])]
    public function delete(Request $request, int $id): Response
    {
        $product = $this->findOr404($id);

        if ($this->isCsrfTokenValid('delete'.$id, $request->getPayload()->getString('_token'))) {
            $this->products->remove($product);
        }

        return $this->redirectToRoute('app_product_index', [], Response::HTTP_SEE_OTHER);
    }

    private function findOr404(int $id): Product
    {
        return $this->products->find($id) ?? throw $this->createNotFoundException('Товар не знайдено');
    }
}
