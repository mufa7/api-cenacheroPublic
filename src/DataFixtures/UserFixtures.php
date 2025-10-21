<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\UserSubscription;
use App\Entity\SubscriptionPlan;
use App\Entity\Category;
use App\Entity\NewsletterSubscription;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher) {}

    public function load(ObjectManager $manager): void
    {
        // 1. Crear categorías
        $categories = [];
        foreach (['Académicas', 'Opinión', 'Artísticas', 'Documentales'] as $name) {
            $category = new Category();
            $category->setName($name);
            $category->setSlug(strtolower($name));
            $manager->persist($category);
            $categories[$name] = $category;
        }

        // 2. Crear planes
        $plans = [];

        $plans['Académicas'] = (new SubscriptionPlan())
            ->setName('Académicas')
            ->setPrice('14.99')
            ->setDiscountPercent(0)
            ->setType(SubscriptionPlan::TYPE_CATEGORY)
            ->setSubscriptionInterval(SubscriptionPlan::INTERVAL_MONTHLY)
            ->setCategory($categories['Académicas'])
            ->setDurationInDays(30)
            ->setIsActive(true);

        $plans['Opinión'] = (new SubscriptionPlan())
            ->setName('Opinión')
            ->setPrice('6.99')
            ->setDiscountPercent(0)
            ->setType(SubscriptionPlan::TYPE_CATEGORY)
            ->setSubscriptionInterval(SubscriptionPlan::INTERVAL_MONTHLY)
            ->setCategory($categories['Opinión'])
            ->setDurationInDays(30)
            ->setIsActive(true);

        $plans['Artísticas'] = (new SubscriptionPlan())
            ->setName('Artísticas')
            ->setPrice('6.99')
            ->setDiscountPercent(0)
            ->setType(SubscriptionPlan::TYPE_CATEGORY)
            ->setSubscriptionInterval(SubscriptionPlan::INTERVAL_MONTHLY)
            ->setCategory($categories['Artísticas'])
            ->setDurationInDays(30)
            ->setIsActive(true);

        $plans['Documentales'] = (new SubscriptionPlan())
            ->setName('Documentales')
            ->setPrice('17.99')
            ->setDiscountPercent(0)
            ->setType(SubscriptionPlan::TYPE_CATEGORY)
            ->setSubscriptionInterval(SubscriptionPlan::INTERVAL_MONTHLY)
            ->setCategory($categories['Documentales'])
            ->setDurationInDays(30)
            ->setIsActive(true);

        $plans['Único'] = (new SubscriptionPlan())
            ->setName('Plan Único')
            ->setPrice('5.00')
            ->setDiscountPercent(0)
            ->setType(SubscriptionPlan::TYPE_TRIAL)
            ->setSubscriptionInterval(SubscriptionPlan::INTERVAL_ONE_TIME)
            ->setCategory(null)
            ->setDurationInDays(7)
            ->setIsActive(true);

        $plans['Total'] = (new SubscriptionPlan())
            ->setName('Plan Total')
            ->setPrice('110.00')
            ->setDiscountPercent(30)
            ->setType(SubscriptionPlan::TYPE_PREMIUM)
            ->setSubscriptionInterval(SubscriptionPlan::INTERVAL_MONTHLY)
            ->setCategory(null)
            ->setDurationInDays(30)
            ->setIsActive(true);

        foreach ($plans as $plan) {
            $manager->persist($plan);
        }

        // 3. Usuario normal sin suscripción
        $user = new User();
        $user->setEmail('normal@correo.com');
        $user->setUsername('Normalito');
        $user->setRoles(['ROLE_USER']);
        $user->setIsActive(true);
        $user->setPassword($this->passwordHasher->hashPassword($user, 'password123'));
        $user->setCreatedAt(new \DateTimeImmutable());
        $manager->persist($user);

        // 4. Usuario administrador
        $admin = new User();
        $admin->setEmail('admin@correo.com');
        $admin->setUsername('AdminMaster');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setIsActive(true);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'adminpass'));
        $admin->setCreatedAt(new \DateTimeImmutable());
        $manager->persist($admin);

        // 5. Usuarios PRO con suscripciones específicas
        $pro1 = new User();
        $pro1->setEmail('pro1@correo.com');
        $pro1->setUsername('Pro1');
        $pro1->setRoles(['ROLE_PRO']);
        $pro1->setIsActive(true);
        $pro1->setPassword($this->passwordHasher->hashPassword($pro1, 'password123'));
        $pro1->setCreatedAt(new \DateTimeImmutable());
        $manager->persist($pro1);

        $sub1 = new UserSubscription();
        $sub1->setUser($pro1);
        $sub1->setPlan($plans['Académicas']);
        $sub1->setStartedAt(new \DateTime('-1 month'));
        $sub1->setExpiresAt(new \DateTime('+11 months'));
        $sub1->setStatus(UserSubscription::STATUS_ACTIVE);
        $manager->persist($sub1);

        $newsletter1 = new NewsletterSubscription();
        $newsletter1->setUser($pro1);
        $newsletter1->setCategory($categories['Académicas']);
        $newsletter1->setSubscribedAt(new \DateTime());
        $manager->persist($newsletter1);

        $pro2 = new User();
        $pro2->setEmail('pro2@correo.com');
        $pro2->setUsername('Pro2');
        $pro2->setRoles(['ROLE_PRO']);
        $pro2->setIsActive(true);
        $pro2->setPassword($this->passwordHasher->hashPassword($pro2, 'password123'));
        $pro2->setCreatedAt(new \DateTimeImmutable());
        $manager->persist($pro2);

        $sub2 = new UserSubscription();
        $sub2->setUser($pro2);
        $sub2->setPlan($plans['Único']);
        $sub2->setStartedAt(new \DateTime('-1 month'));
        $sub2->setExpiresAt(new \DateTime('+6 days'));
        $sub2->setStatus(UserSubscription::STATUS_ACTIVE);
        $manager->persist($sub2);

        $pro3 = new User();
        $pro3->setEmail('pro3@correo.com');
        $pro3->setUsername('Pro3');
        $pro3->setRoles(['ROLE_PRO']);
        $pro3->setIsActive(true);
        $pro3->setPassword($this->passwordHasher->hashPassword($pro3, 'password123'));
        $pro3->setCreatedAt(new \DateTimeImmutable());
        $manager->persist($pro3);

        // Solo una suscripción al Plan Total
        $sub = new UserSubscription();
        $sub->setUser($pro3);
        $sub->setPlan($plans['Total']);
        $sub->setStartedAt(new \DateTime('-1 month'));
        $sub->setExpiresAt(new \DateTime('+11 months'));
        $sub->setStatus(UserSubscription::STATUS_ACTIVE);
        $manager->persist($sub);

        // Boletines por categoría (aunque el plan las incluya)
        foreach (['Académicas', 'Opinión', 'Artísticas', 'Documentales'] as $catName) {
            $newsletter = new NewsletterSubscription();
            $newsletter->setUser($pro3);
            $newsletter->setCategory($categories[$catName]);
            $newsletter->setSubscribedAt(new \DateTime());
            $manager->persist($newsletter);
        }

        $manager->flush();
    }
}
