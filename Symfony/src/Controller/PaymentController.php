<?php

namespace App\Controller;

use App\Entity\Payment;
use App\Form\PaymentType;
use App\Repository\PaymentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/payments', name: 'payment_')]
class PaymentController extends AbstractController
{
    private const VIEW = [
        'title' => 'Оплати',
        'prefix' => 'payment_',
        'columns' => ['id' => 'Id', 'booking' => 'Бронювання', 'amount' => 'Сума', 'method' => 'Спосіб', 'status' => 'Статус', 'paidAt' => 'Дата оплати'],
    ];

    #[Route('', name: 'index', methods: ['GET'])]
    public function index(PaymentRepository $repository): Response
    {
        return $this->render('crud/index.html.twig', self::VIEW + ['items' => $repository->findAll()]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $payment = new Payment();
        $form = $this->createForm(PaymentType::class, $payment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($payment);
            $em->flush();

            return $this->redirectToRoute('payment_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('crud/form.html.twig', self::VIEW + ['form' => $form, 'item' => null]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Payment $payment): Response
    {
        return $this->render('crud/show.html.twig', self::VIEW + ['item' => $payment]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(Request $request, Payment $payment, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(PaymentType::class, $payment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('payment_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('crud/form.html.twig', self::VIEW + ['form' => $form, 'item' => $payment]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(Request $request, Payment $payment, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$payment->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($payment);
            $em->flush();
        }

        return $this->redirectToRoute('payment_index', [], Response::HTTP_SEE_OTHER);
    }
}
