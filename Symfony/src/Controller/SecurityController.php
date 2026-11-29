<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Firebase\JWT\JWT;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class SecurityController extends AbstractController
{
    #[Route('/login', name: 'login', methods: ['GET', 'POST'])]
    public function login(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher, #[Autowire('%kernel.secret%')] string $secret): Response
    {
        $error = null;

        if ($request->isMethod('POST')) {
            $user = $em->getRepository(User::class)->findOneBy(['email' => $request->request->getString('email')]);

            if ($user && $hasher->isPasswordValid($user, $request->request->getString('password'))) {
                $token = JWT::encode(['email' => $user->getEmail(), 'role' => $user->getRole(), 'exp' => time() + 3600], $secret, 'HS256');
                $response = new RedirectResponse($this->generateUrl('room_type_index'));
                $response->headers->setCookie(Cookie::create('token', $token, time() + 3600));

                return $response;
            }

            $error = 'Невірний email або пароль';
        }

        return $this->render('security/login.html.twig', ['error' => $error]);
    }

    #[Route('/register', name: 'register', methods: ['GET', 'POST'])]
    public function register(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $error = null;

        if ($request->isMethod('POST')) {
            $email = $request->request->getString('email');
            $password = $request->request->getString('password');

            if ($email === '' || $password === '') {
                $error = 'Заповніть усі поля';
            } elseif ($em->getRepository(User::class)->findOneBy(['email' => $email])) {
                $error = 'Такий email уже існує';
            } else {
                $user = (new User())->setEmail($email);
                $user->setPassword($hasher->hashPassword($user, $password));
                $em->persist($user);
                $em->flush();

                return $this->redirectToRoute('login');
            }
        }

        return $this->render('security/register.html.twig', ['error' => $error]);
    }

    #[Route('/logout', name: 'logout')]
    public function logout(): Response
    {
        $response = $this->redirectToRoute('login');
        $response->headers->clearCookie('token');

        return $response;
    }
}
