<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\Constraints as Assert;
use App\Dto\UserCreateDTO;
use Symfony\Component\Mailer\MailerInterface;
use App\Entity\PasswordResetToken;
use App\Repository\PasswordResetTokenRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;



#[Route('/api/users')]
final class UserController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserRepository $userRepository,
        private PasswordResetTokenRepository $passwordResetTokenRepository,
        private MailerInterface $mailer,
        private UserPasswordHasherInterface $passwordHasher,
        private ValidatorInterface $validator
    ) {}

    // ============================
    // 👤 Listar usuarios
    // ============================

    /**
     * Lista todos los usuarios del sistema.
     * Solo accesible para administradores.
     */
    #[Route('', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function list(Request $request): JsonResponse
    {
        $role = $request->query->get('role');
        $name = $request->query->get('name');

        if ($role) {
            $users = $this->userRepository->findByRole($role);
        } elseif ($name) {
            $users = $this->userRepository->searchByName($name);
        } else {
            $users = $this->userRepository->findAllActive();
        }

        return $this->json($users, 200, [], ['groups' => 'user:list']);
    }

    /**
     * Devuelve los datos del usuario autenticado básicos
     */
    #[Route('/me', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function me(): JsonResponse
    {
        return $this->json($this->getUser(), 200, [], ['groups' => 'user:private']);
    }

    /**
     * Devuelve los admins
     */
    #[Route('/admins', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function listAdmins(): JsonResponse
    {
        $admins = $this->userRepository->findAdmins();
        return $this->json($admins, 200, [], ['groups' => 'user:list']);
    }

    /**
     * Muestra el perfil conpleto de un usuario por ID.
     * Solo accesible por el administrador.
     */
    #[Route('/{id}', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function detalle(int $id): JsonResponse
    {
        $user = $this->userRepository->findActiveById($id);

        if (!$user) {
            return $this->json(['error' => 'Usuario no encontrado o inactivo'], 404);
        }

        return $this->json($user, 200, [], ['groups' => 'user:detail']);
    }



    // ============================
    // 👤 Gestión del usuario actual
    // ============================


    /**
     * Elimina definitivamente la cuenta del usuario por ID.
     */
    #[Route('/delete/{id}', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(int $id): JsonResponse
    {
        $user = $this->userRepository->find($id);

        if (!$user) {
            return $this->json(['error' => 'Usuario no encontrado'], 404);
        }

        $this->userRepository->remove($user, true);

        return $this->json(['message' => 'Usuario eliminado']);
    }

    #[Route('/delete', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function deleteMultiple(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $ids = $data['ids'] ?? [];

        if (!is_array($ids) || empty($ids)) {
            return $this->json(['error' => 'No se proporcionaron IDs válidos'], 400);
        }

        $eliminados = [];
        $noEncontrados = [];

        foreach ($ids as $id) {
            $user = $this->userRepository->find($id);

            if ($user) {
                $this->userRepository->remove($user, false); // false para hacer flush al final
                $eliminados[] = $id;
            } else {
                $noEncontrados[] = $id;
            }
        }

        $this->em->flush();

        return $this->json([
            'message' => 'Proceso de eliminación completado',
            'eliminados' => $eliminados,
            'no_encontrados' => $noEncontrados
        ]);
    }

    /**
     * Desactiva la cuenta de un usuario por ID.
     * Solo accesible por el administrador.
     */
    #[Route('/desactivate/{id}', methods: ['PUT'])]
    #[IsGranted('ROLE_ADMIN')]
    public function deactivate(int $id): JsonResponse
    {
        $user = $this->userRepository->find($id);

        if (!$user) {
            return $this->json(['error' => 'Usuario no encontrado'], 404);
        }

        $user->setIsActive(false);
        $this->userRepository->save($user, true);

        return $this->json(['message' => 'Usuario desactivado']);
    }



    /**
     * Reactiva la cuenta del usuario por ID si estaba desactivada.
     */
    #[Route('/activate/{id}', methods: ['PUT'])]
    #[IsGranted('ROLE_ADMIN')]
    public function activate(int $id): JsonResponse
    {
        $user = $this->userRepository->find($id);

        if (!$user) {
            return $this->json(['error' => 'Usuario no encontrado'], 404);
        }

        $user->setIsActive(true);
        $this->userRepository->save($user, true);

        return $this->json(['message' => 'Usuario activado']);
    }



    /**
     * Registra un nuevo usuario.
     * Valida email, contraseña y evita duplicados.
     */
    #[Route('/register', methods: ['POST'])]
    public function register(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $dto = new UserCreateDTO();
        $dto->email = $data['email'] ?? '';
        $dto->password = $data['password'] ?? '';
        $dto->username = $data['username'] ?? '';
        $planId = $data['planId'] ?? null;

        if ($this->userRepository->findOneBy(['email' => $dto->email])) {
            return $this->json(['error' => 'Ya existe un usuario con ese email'], 400);
        }

        $errors = $this->validator->validate($dto, null, ['create']);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[$error->getPropertyPath()] = $error->getMessage();
            }
            return $this->json(['errors' => $errorMessages], 400);
        }

        $user = new User();
        $user->setEmail($dto->email);
        $user->setUsername($dto->username);
        $user->setPassword($this->passwordHasher->hashPassword($user, $dto->password));
        $user->setRoles(['ROLE_USER']);
        $user->setIsActive(true);
        $user->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($user);

        // 🧱 Si se pasa un planId, crear suscripción
        if ($planId) {
            $plan = $this->planRepository->find($planId);
            if (!$plan || !$plan->isActive()) {
                return $this->json(['error' => 'Plan no válido o inactivo'], 404);
            }

            $startedAt = new \DateTime();
            $expiresAt = (clone $startedAt)->modify("+{$plan->getDurationInDays()} days");

            $subscription = new UserSubscription();
            $subscription->setUser($user);
            $subscription->setPlan($plan);
            $subscription->setStartedAt($startedAt);
            $subscription->setExpiresAt($expiresAt);
            $subscription->setStatus(UserSubscription::STATUS_ACTIVE);

            $this->em->persist($subscription);

            // 🔥 Si el plan es TOTAL (id = 6), eliminar y crear newsletters de categorías 1–4
            if ($plan->getId() === 6) {
                $categoriesToAssign = [1, 2, 3, 4];
                foreach ($categoriesToAssign as $categoryId) {
                    $category = $this->em->getRepository(Category::class)->find($categoryId);
                    if ($category) {
                        $newsletter = new NewsletterSubscription();
                        $newsletter->setUser($user);
                        $newsletter->setCategory($category);
                        $newsletter->setSubscribedAt(new \DateTime());
                        $this->em->persist($newsletter);
                    }
                }
            }

            // 📨 Si el plan es CATEGORY, crear NewsletterSubscription
            if ($plan->getType() === SubscriptionPlan::TYPE_CATEGORY && $plan->getCategory()) {
                $existingNewsletter = $this->em->getRepository(NewsletterSubscription::class)
                    ->findOneBy(['user' => $user, 'category' => $plan->getCategory()]);

                if (!$existingNewsletter) {
                    $newsletter = new NewsletterSubscription();
                    $newsletter->setUser($user);
                    $newsletter->setCategory($plan->getCategory());
                    $newsletter->setSubscribedAt(new \DateTime());
                    $this->em->persist($newsletter);
                }
            }
        }

        $this->em->flush();

        return $this->json(['message' => 'Usuario registrado correctamente'], 201);
    }

    
    /**
     * Registra un nuevo usuario administrador
     * Valida email, contraseña y evita duplicados.
     */
    #[Route('/register/admin', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function registerAdmin(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $dto = new UserCreateDTO();
        $dto->email = $data['email'] ?? '';
        $dto->password = $data['password'] ?? '';
        $dto->username = $data['username'] ?? '';

        if ($this->userRepository->findOneBy(['email' => $dto->email])) {
            return $this->json(['error' => 'Ya existe un usuario con ese email'], 400);
        }

        $errors = $this->validator->validate($dto, null, ['create']);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[$error->getPropertyPath()] = $error->getMessage();
            }
            return $this->json(['errors' => $errorMessages], 400);
        }

        $user = new User();
        $user->setEmail($dto->email);
        $user->setUsername($dto->username);
        $user->setPassword($this->passwordHasher->hashPassword($user, $dto->password));
        $user->setRoles(['ROLE_ADMIN']);
        $user->setIsActive(true);
        $user->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($user);
        $this->em->flush();

        return $this->json(['message' => 'Administrador creado correctamente'], 201);
    }



    

    /**
     * Permite al usuario autenticado editar su perfil.
     * Se validan los campos enviados y se actualiza la entidad.
     */
    #[IsGranted('ROLE_USER')]
    #[Route('/edit/{id}', name: 'user_edit', methods: ['PUT'])]
    public function edit(
        int $id,
        Request $request,
        UserRepository $userRepository,
        ValidatorInterface $validator,
        UserPasswordHasherInterface $passwordHasher
    ): JsonResponse {
        $user = $userRepository->find($id);

        if (!$user) {
            return new JsonResponse(['error' => 'Usuario no encontrado'], 404);
        }

        if ($this->getUser()->getId() !== $id && !$this->isGranted('ROLE_ADMIN')) {
            return new JsonResponse(['error' => 'No tienes permiso para editar este perfil'], 403);
        }

        $data = json_decode($request->getContent(), true);

        $dto = new UserCreateDTO();
        $dto->email = $data['email'] ?? $user->getEmail();
        $dto->password = $data['password'] ?? null; // Solo si se envía
        $dto->username = $data['username'] ?? $user->getUsername();
        $dto->role = $data['role'] ?? $user->getRoles()[0];

        $errors = $this->validator->validate($dto, null, ['edit']);

        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[$error->getPropertyPath()] = $error->getMessage();
            }

            return new JsonResponse(['errors' => $errorMessages], 400);
        }

        $user->setEmail($dto->email);
        $user->setUsername($dto->username);
        $user->setRoles([$dto->role]);

        if (!empty($dto->password)) {
            $hashedPassword = $passwordHasher->hashPassword($user, $dto->password);
            $user->setPassword($hashedPassword);
        }

        $user->setUpdatedAt(new \DateTimeImmutable());

        $userRepository->save($user, true);

        return new JsonResponse(['message' => 'Usuario actualizado correctamente']);
    }



    // ============================
    // 🔐 Recuperación de contraseña
    // ============================

    /**
     * Inicia el proceso de recuperación de contraseña.
     * Envía un email con token de recuperación.
     */
    #[Route('/forgot-password', methods: ['POST'])]
    public function forgotPassword(Request $request): JsonResponse
    {
        $data = $request->toArray();
        $email = $data['email'] ?? null;

        if (empty($email)) {
            return $this->json(['error' => 'Email requerido'], 400);
        }

        $user = $this->userRepository->findOneBy(['email' => $email]);

        if (!$user) {
            return $this->json(['message' => 'Usuario no encontrado'], 404);
        }

        // Eliminar tokens anteriores no usados (opcional pero recomendable)
        $existingTokens = $this->passwordResetTokenRepository->findBy(['user' => $user, 'used' => false]);
        foreach ($existingTokens as $existingToken) {
            $this->em->remove($existingToken);
        }

        // Generar nuevo token
        $tokenString = bin2hex(random_bytes(32));
        $expiresAt = new \DateTimeImmutable('+1 hour');

        $token = new PasswordResetToken();
        $token->setToken($tokenString);
        $token->setUser($user);
        $token->setExpiresAt($expiresAt);

        $this->em->persist($token);
        $this->em->flush();

        // Generar URL de recuperación
        $resetUrl = $this->generateUrl('app_reset_password', ['token' => $tokenString], UrlGeneratorInterface::ABSOLUTE_URL);

        // Enviar email
        $emailMessage = (new Email())
            ->from('soporte@cenacherorevista.es')
            ->to($user->getEmail())
            ->subject('Recuperación de contraseña')
            ->html($this->renderView('emails/reset_password.html.twig', [
                'user' => $user,
                'resetUrl' => $resetUrl,
            ]));

        $this->mailer->send($emailMessage);

        return $this->json(['message' => 'Email enviado']);
    }



    /**
     * Permite al usuario autenticado cambiar su contraseña.
     * Invalida el token actual al incrementar la versión.
     */
    #[Route('/change-password', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function changePassword(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $user = $this->getUser();

        $violations = $this->validator->validate($data, new Assert\Collection([
            'currentPassword' => [new Assert\NotBlank()],
            'newPassword' => [new Assert\NotBlank(), new Assert\Length(min: 6)],
        ]));

        if (count($violations) > 0) {
            $errors = [];
            foreach ($violations as $violation) {
                $errors[] = $violation->getPropertyPath() . ': ' . $violation->getMessage();
            }
            return $this->json(['errors' => $errors], 400);
        }

        if (!$this->passwordHasher->isPasswordValid($user, $data['currentPassword'])) {
            return $this->json(['error' => 'Contraseña actual incorrecta'], 400);
        }

        if ($this->passwordHasher->isPasswordValid($user, $data['newPassword'])) {
            return $this->json(['error' => 'La nueva contraseña no puede ser igual a la actual'], 400);
        }

        $user->setPassword($this->passwordHasher->hashPassword($user, $data['newPassword']));
        $user->incrementTokenVersion();

        $this->userRepository->save($user, true);

        return $this->json(['message' => 'Contraseña actualizada. Por favor, vuelve a iniciar sesión.']);
    }

}
