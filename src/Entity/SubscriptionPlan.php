<?php

namespace App\Entity;

use App\Repository\SubscriptionPlanRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\UserSubscription;
use Symfony\Component\Serializer\Annotation\Groups;
use App\Entity\Category;

#[ORM\Entity(repositoryClass: SubscriptionPlanRepository::class)]
class SubscriptionPlan
{
    public const TYPE_TRIAL = 'TRIAL';
    public const TYPE_CATEGORY = 'CATEGORY';
    public const TYPE_PREMIUM = 'PREMIUM';

    public const INTERVAL_ONE_TIME = 'ONE_TIME';
    public const INTERVAL_MONTHLY = 'MONTHLY';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['subscription:list', 'subscription:detail', 'subscription:admin', 'user_subscription:detail'])]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Groups(['subscription:list', 'subscription:detail', 'subscription:admin', 'user_subscription:detail'])]
    private ?string $name = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Groups(['subscription:list', 'subscription:detail', 'subscription:admin'])]
    private ?string $price = null;

    #[ORM\Column(type: Types::INTEGER)]
    #[Groups(['subscription:list', 'subscription:detail', 'subscription:admin'])]
    private ?int $discountPercent = 0;

    #[ORM\Column(length: 20)]
    #[Groups(['subscription:list', 'subscription:detail', 'subscription:admin'])]
    private ?string $subscriptionInterval = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['subscription:list', 'subscription:detail', 'subscription:admin', 'user_subscription:detail'])]
    private ?string $description = null;

    #[ORM\Column(length: 30)]
    #[Groups(['subscription:list', 'subscription:detail', 'subscription:admin', 'user_subscription:detail'])]
    private ?string $type = null;

    #[ORM\ManyToOne(targetEntity: Category::class)]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['subscription:detail', 'subscription:admin', 'user_subscription:detail'])]
    private ?Category $category = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    #[Groups(['subscription:list', 'subscription:detail', 'subscription:admin'])]
    private ?int $durationInDays = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    #[Groups(['subscription:list', 'subscription:admin'])]
    private bool $isActive = true;

    /**
     * @var Collection<int, UserSubscription>
     */
    #[ORM\OneToMany(mappedBy: 'plan', targetEntity: UserSubscription::class)]
    private Collection $subscriptions;

    public function __construct()
    {
        $this->subscriptions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(string $price): static
    {
        $this->price = $price;
        return $this;
    }

    public function getDiscountPercent(): ?int
    {
        return $this->discountPercent;
    }

    public function setDiscountPercent(?int $discountPercent): static
    {
        $this->discountPercent = $discountPercent;
        return $this;
    }

    public function getSubscriptionInterval(): ?string
    {
        return $this->subscriptionInterval;
    }

    public function setSubscriptionInterval(string $subscriptionInterval): static
    {
        if (!in_array($subscriptionInterval, [self::INTERVAL_ONE_TIME, self::INTERVAL_MONTHLY])) {
            throw new \InvalidArgumentException("Invalid interval value");
        }
        $this->subscriptionInterval = $subscriptionInterval;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        if (!in_array($type, [self::TYPE_TRIAL, self::TYPE_CATEGORY, self::TYPE_PREMIUM])) {
            throw new \InvalidArgumentException("Invalid type value");
        }
        $this->type = $type;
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

    public function getDurationInDays(): ?int
    {
        return $this->durationInDays;
    }

    public function setDurationInDays(?int $durationInDays): static
    {
        $this->durationInDays = $durationInDays;
        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;
        return $this;
    }

    /**
     * @return Collection<int, UserSubscription>
     */
    public function getSubscriptions(): Collection
    {
        return $this->subscriptions;
    }

    public function addSubscription(UserSubscription $subscription): static
    {
        if (!$this->subscriptions->contains($subscription)) {
            $this->subscriptions->add($subscription);
            $subscription->setPlan($this);
        }
        return $this;
    }

    public function removeSubscription(UserSubscription $subscription): static
    {
        if ($this->subscriptions->removeElement($subscription)) {
            if ($subscription->getPlan() === $this) {
                $subscription->setPlan(null);
            }
        }
        return $this;
    }
}
