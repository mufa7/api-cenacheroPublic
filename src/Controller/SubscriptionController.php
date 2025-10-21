<?php

namespace App\Controller;

use App\Entity\UserSubscription;
use App\Entity\SubscriptionPlan;
use App\Entity\NewsletterSubscription;
use App\Entity\Category;
use App\Entity\User;
use App\Dto\UserSubscriptionDTO;
use App\Repository\UserSubscriptionRepository;
use App\Repository\SubscriptionPlanRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/subscriptions')]
final class SubscriptionController extends AbstractController
{
    public function __construct(
        private UserSubscriptionRepository $subscriptionRepository,
        private SubscriptionPlanRepository $planRepository,
        private UserRepository $userRepository,
        private ValidatorInterface $validator,
        private EntityManagerInterface $em
    ) {}

    // ============================
    // 🛠️ Crear suscripción
    // ============================

    /*
        Permite a un usuario autenticado crear una nueva suscripción a un plan específico.
        Si el plan es de tipo CATEGORY, también crea una suscripción al boletín correspondiente.
    */
    #[Route('/new', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function create(Request $request): JsonResponse
    {
        $user = $this->getUser();
        $data = json_decode($request->getContent(), true);
        $planId = $data['planId'] ?? null;

        if (!$planId) {
            return $this->json(['error' => 'Debes proporcionar un plan'], 400);
        }

        $plan = $this->planRepository->find($planId);
        if (!$plan || !$plan->isActive()) {
            return $this->json(['error' => 'Plan no válido o inactivo'], 404);
        }

        if ($this->subscriptionRepository->hasActiveSubscription($user, $plan)) {
            return $this->json(['error' => 'Ya tienes una suscripción activa a este plan'], 409);
        }

        $startedAt = new \DateTime();
        $expiresAt = (clone $startedAt)->modify("+{$plan->getDurationInDays()} days");

        // 🔥 Si el plan es el TOTAL (id = 6), eliminar newsletters de categorías 1–4 y crear nuevas
        if ($plan->getId() === 6) {
            $categoriesToAssign = [1, 2, 3, 4];

            // Eliminar suscripciones anteriores
            $existingNewsletters = $this->em->getRepository(NewsletterSubscription::class)
                ->createQueryBuilder('n')
                ->where('n.user = :user')
                ->andWhere('n.category IN (:categories)')
                ->setParameter('user', $user)
                ->setParameter('categories', $categoriesToAssign)
                ->getQuery()
                ->getResult();

            foreach ($existingNewsletters as $newsletter) {
                $this->em->remove($newsletter);
            }

            // Crear nuevas suscripciones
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

        // 🧱 Crear suscripción principal
        $subscription = new UserSubscription();
        $subscription->setUser($user);
        $subscription->setPlan($plan);
        $subscription->setStartedAt($startedAt);
        $subscription->setExpiresAt($expiresAt);
        $subscription->setStatus(UserSubscription::STATUS_ACTIVE);

        $this->em->persist($subscription);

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

        $this->em->flush();

        return $this->json($subscription, 201, [], ['groups' => 'user_subscription:detail']);
    }




    // ============================
    // 🔍 Verificar si tiene suscripción activa
    // ============================

    /*
        Verifica si el usuario autenticado tiene una suscripción activa a un plan específico.
    */
    #[Route('/check/{planId}', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function checkActive(int $planId): JsonResponse
    {
        $user = $this->getUser();
        $plan = $this->planRepository->find($planId);

        if (!$plan || !$plan->isActive()) {
            return $this->json(['error' => 'Plan no válido o inactivo'], 404);
        }

        $activeSubscription = $this->subscriptionRepository->findOneBy([
            'user' => $user,
            'plan' => $plan,
            'status' => UserSubscription::STATUS_ACTIVE
        ]);

        $isActive = $activeSubscription !== null;

        return $this->json(['active' => $isActive]);
    }

    /* 
        Devuelve todas las suscripciones activas del usuario autenticado que aún no han expirado.
    */
    #[Route('/mine', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function listMine(): JsonResponse
    {
        $user = $this->getUser();
        $now = new \DateTimeImmutable();

        $subscriptions = $this->subscriptionRepository->createQueryBuilder('s')
            ->where('s.user = :user')
            ->andWhere('s.status = :status')
            ->andWhere('s.expiresAt > :now')
            ->setParameter('user', $user)
            ->setParameter('status', UserSubscription::STATUS_ACTIVE)
            ->setParameter('now', $now)
            ->orderBy('s.expiresAt', 'ASC')
            ->getQuery()
            ->getResult();

        return $this->json($subscriptions, 200, [], ['groups' => 'user_subscription:detail']);
    }


    /* 
        Permite al usuario cancelar manualmente una suscripción activa antes de que expire.
    */
    #[Route('/cancel/{id}', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function cancel(int $id): JsonResponse
    {
        $user = $this->getUser();
        $subscription = $this->subscriptionRepository->find($id);

        if (!$subscription || $subscription->getUser() !== $user) {
            return $this->json(['error' => 'Suscripción no encontrada'], 404);
        }

        if ($subscription->getStatus() === UserSubscription::STATUS_EXPIRED) {
            return $this->json(['error' => 'La suscripción ya está expirada'], 400);
        }

        $subscription->setStatus(UserSubscription::STATUS_EXPIRED);
        $subscription->setExpiresAt(new \DateTimeImmutable());

        $this->em->flush();

        return $this->json($subscription, 200, [], ['groups' => 'user_subscription:detail']);
    }

    /* 
        Devuelve todos los planes de suscripción activos ordenados por tipo (TOTAL, CATEGORY, BASIC).
    */
    #[Route('/plans', methods: ['GET'])]
    public function listPlans(): JsonResponse
    {
        $plans = $this->planRepository->findActiveOrderedByType();
        return $this->json($plans, 200, [], ['groups' => 'subscription:list']);
    }

}
