<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class UserSubscriptionCreateDTO
{
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\DateTime(groups: ['create', 'edit'])]
    public ?\DateTimeInterface $startedAt = null;

    #[Assert\DateTime(groups: ['create', 'edit'])]
    public ?\DateTimeInterface $expiresAt = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Choice(choices: ['ACTIVE', 'EXPIRED'], groups: ['create', 'edit'])]
    public ?string $status = null;

    #[Assert\Positive(groups: ['create'])]
    public ?int $userId = null;

    #[Assert\Positive(groups: ['create'])]
    public ?int $planId = null;
}
