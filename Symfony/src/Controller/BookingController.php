<?php

namespace App\Controller;

use App\Entity\Booking;
use App\Form\BookingType;
use App\Repository\BookingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/bookings', name: 'booking_')]
class BookingController extends AbstractController
{
    private const VIEW = [
        'title' => 'Бронювання',
        'prefix' => 'booking_',
        'columns' => ['id' => 'Id', 'client' => 'Клієнт', 'room' => 'Номер', 'checkIn' => 'Заїзд', 'checkOut' => 'Виїзд', 'guests' => 'Гостей', 'status' => 'Статус'],
    ];

    #[Route('', name: 'index', methods: ['GET'])]
    public function index(BookingRepository $repository): Response
    {
        return $this->render('crud/index.html.twig', self::VIEW + ['items' => $repository->findAll()]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $booking = new Booking();
        $form = $this->createForm(BookingType::class, $booking);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($booking);
            $em->flush();

            return $this->redirectToRoute('booking_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('crud/form.html.twig', self::VIEW + ['form' => $form, 'item' => null]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Booking $booking): Response
    {
        return $this->render('crud/show.html.twig', self::VIEW + ['item' => $booking]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(Request $request, Booking $booking, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(BookingType::class, $booking);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('booking_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('crud/form.html.twig', self::VIEW + ['form' => $form, 'item' => $booking]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(Request $request, Booking $booking, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$booking->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($booking);
            $em->flush();
        }

        return $this->redirectToRoute('booking_index', [], Response::HTTP_SEE_OTHER);
    }
}
