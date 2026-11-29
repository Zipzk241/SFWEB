<?php

namespace App\Controller;

use App\Entity\RoomType;
use App\Form\RoomTypeType;
use App\Repository\RoomTypeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/room-types', name: 'room_type_')]
class RoomTypeController extends AbstractController
{
    private const VIEW = [
        'title' => 'Типи номерів',
        'prefix' => 'room_type_',
        'columns' => ['id' => 'Id', 'name' => 'Назва', 'pricePerNight' => 'Ціна за ніч', 'capacity' => 'Місткість', 'description' => 'Опис'],
    ];

    #[Route('', name: 'index', methods: ['GET'])]
    public function index(RoomTypeRepository $repository): Response
    {
        return $this->render('crud/index.html.twig', self::VIEW + ['items' => $repository->findAll()]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $roomType = new RoomType();
        $form = $this->createForm(RoomTypeType::class, $roomType);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($roomType);
            $em->flush();

            return $this->redirectToRoute('room_type_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('crud/form.html.twig', self::VIEW + ['form' => $form, 'item' => null]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(RoomType $roomType): Response
    {
        return $this->render('crud/show.html.twig', self::VIEW + ['item' => $roomType]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(Request $request, RoomType $roomType, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(RoomTypeType::class, $roomType);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('room_type_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('crud/form.html.twig', self::VIEW + ['form' => $form, 'item' => $roomType]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(Request $request, RoomType $roomType, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$roomType->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($roomType);
            $em->flush();
        }

        return $this->redirectToRoute('room_type_index', [], Response::HTTP_SEE_OTHER);
    }
}
