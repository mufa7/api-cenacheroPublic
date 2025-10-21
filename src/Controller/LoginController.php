<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Repository\UserRepository;
use App\Service\RefreshTokenManager;
use Doctrine\ORM\EntityManagerInterface;
use App\Service\PasswordResetService;
use App\Entity\User;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;



class LoginController extends AbstractController
{

    public function __construct(
        private RefreshTokenManager $refreshManager,
        private UserRepository $userRepository,
        private UserPasswordHasherInterface $passwordHasher,
        private EntityManagerInterface $em,
        private ValidatorInterface $validator,
        private PasswordResetService $resetService,
        private MailerInterface $mailer,
    ) {}


    /**
     * Endpoint de prueba para verificar que Symfony ejecuta correctamente el controlador.
     */
    #[Route('/api/login-test', name: 'api_login_test', methods: ['POST'])]
    public function loginTest(): JsonResponse
    {
        return new JsonResponse(['message' => 'Symfony ejecutó el controlador']);
    }


    /**
     * Endpoint para iniciar sesión.
     */
    #[Route('/api/login', name: 'api_login', methods: ['POST'])]
    public function login(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        $user = $this->userRepository->findOneBy(['email' => $email]);

        if (!$user || !$this->passwordHasher->isPasswordValid($user, $password)) {
            return new JsonResponse(['error' => 'Credenciales inválidas'], 401);
        }

        if (!$user->isActive()) {
            return new JsonResponse(['error' => 'Usuario inactivo'], 403);
        }

        // Generar access token
        $accessToken = $this->refreshManager->createAccessToken($user);

        // Generar y guardar refresh token
        $refreshToken = $this->refreshManager->createRefreshToken($user);
        $this->em->persist($refreshToken);
        $this->em->flush();

        return new JsonResponse([
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken->getToken(),
        ]);
    }

    /**
     * Cierra la sesión del usuario invalidando los refreshs token de ese usuario por si esta logueado en distitnos dispositivos.
     * Este token se recibe en el cuerpo del request.
     */
    #[Route('/api/logout', name: 'api_logout', methods: ['POST'])]
    public function logout(
        Request $request,
        RefreshTokenManager $refreshManager
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        $token = $data['refresh_token'] ?? null;

        if (!$token || !is_string($token)) {
            return new JsonResponse(['error' => 'Missing or invalid refresh token'], 400);
        }

        // Elimina solo el token actual, sin validar ni buscar el usuario
        $refreshManager->invalidate($token);

        return new JsonResponse(['message' => 'Session closed successfully']);
    }



    /** 
     * Continuación de forgot password por email
     */
    #[Route('/api/reset-password', name: 'app_reset_password', methods: ['GET', 'POST'])]
    public function resetPassword(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        ValidatorInterface $validator,
        EntityManagerInterface $em,
        PasswordResetService $resetService
    ): Response {
        $token = $request->query->get('token');

        if ($request->isMethod('GET')) {
            if (!$token) {
                return new Response('Token no proporcionado', 400);
            }

            return $this->render('emails/form-reset-password.html.twig', [
                'token' => $token,
            ]);
        }

        // POST
        $data = json_decode($request->getContent(), true);

        $violations = $validator->validate($data, new Assert\Collection([
            'token' => [new Assert\NotBlank()],
            'newPassword' => [new Assert\NotBlank(), new Assert\Length(min: 6)],
        ]));

        if (count($violations) > 0) {
            $errors = array_map(fn($v) => $v->getPropertyPath() . ': ' . $v->getMessage(), iterator_to_array($violations));
            return new JsonResponse(['errors' => $errors], 400);
        }

        $resetToken = $resetService->validateToken($data['token']);

        if (!$resetToken) {
            return new JsonResponse(['error' => 'Token inválido o expirado'], 404);
        }

        $user = $resetToken->getUser();

        if (!$user->isActive()) {
            return new JsonResponse(['error' => 'Usuario inactivo'], 403);
        }

        $user->setPassword($passwordHasher->hashPassword($user, $data['newPassword']));
        $user->incrementTokenVersion();
        $resetService->markTokenUsed($resetToken);
        $em->flush();

        try {
            $emailMessage = (new Email())
                ->from('soporte@cenacherorevista.es')
                ->to($user->getEmail())
                ->subject('Recuperación de contraseña')
                ->html($this->renderView('emails/email-password-changed.html.twig', [
                    'user' => $user
                ]));

            $this->mailer->send($emailMessage);
        } catch (\Throwable $e) {

            return new JsonResponse([
                'message' => 'Contraseña restablecida, pero no se pudo enviar el correo',
                'error' => $e->getMessage()
            ], 500);
        }

        return new JsonResponse(['message' => 'Contraseña restablecida correctamente'], 200);
    }
}