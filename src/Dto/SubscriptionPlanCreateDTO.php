<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class SubscriptionPlanCreateDTO
{
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(min: 3, max: 100, groups: ['create', 'edit'])]
    public ?string $name = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\PositiveOrZero(groups: ['create', 'edit'])]
    public ?string $price = null;

    #[Assert\PositiveOrZero(groups: ['create', 'edit'])]
    public ?int $discountPercent = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Choice(choices: ['ONE_TIME', 'MONTHLY'], groups: ['create', 'edit'])]
    public ?string $subscriptionInterval = null;

    #[Assert\Length(min: 10, groups: ['create', 'edit'])]
    public ?string $description = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Choice(choices: ['TRIAL', 'CATEGORY', 'PREMIUM'], groups: ['create', 'edit'])]
    public ?string $type = null;

    #[Assert\Positive(groups: ['create', 'edit'])]
    public ?int $durationInDays = null;

    #[Assert\Positive(groups: ['create', 'edit'])]
    public ?int $categoryId = null;
}
