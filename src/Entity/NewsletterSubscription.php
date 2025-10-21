<?php

namespace App\Entity;

use App\Repository\NewsletterSubscriptionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NewsletterSubscriptionRepository::class)]
class NewsletterSubscription
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['newsletter_subscription:list', 'newsletter_subscription:detail', 'newsletter_subscription:admin'])]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Groups(['newsletter_subscription:detail', 'newsletter_subscription:admin'])]
    private ?\DateTime $subscribedAt = null;

    #[ORM\ManyToOne(inversedBy: 'newsletterSubscriptions')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['newsletter_subscription:detail', 'newsletter_subscription:admin'])]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'newsletterSubscriptions')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['newsletter_subscription:list', 'newsletter_subscription:detail', 'newsletter_subscription:admin'])]
    private ?Category $category = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSubscribedAt(): ?\DateTime
    {
        return $this->subscribedAt;
    }

    public function setSubscribedAt(\DateTime $subscribedAt): static
    {
        $this->subscribedAt = $subscribedAt;
        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;
        return $this;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;
        return $this;
    }
}
