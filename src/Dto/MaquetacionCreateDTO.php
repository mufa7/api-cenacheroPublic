<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class MaquetacionCreateDTO
{
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(min: 3, max: 255, groups: ['create', 'edit'])]
    public ?string $name = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(min: 10, groups: ['create', 'edit'])]
    public ?string $description = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Url(groups: ['create', 'edit'])]
    public ?string $pdfUrl = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Choice(
        choices: ['public', 'private', 'draft'],
        groups: ['create', 'edit']
    )]
    public ?string $type = null;

    #[Assert\Positive(groups: ['create'])]
    public ?int $categoryId = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Type(type: \DateTime::class, groups: ['create', 'edit'])]
    public ?\DateTime $validFrom = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Type(type: \DateTime::class, groups: ['create', 'edit'])]
    #[Assert\GreaterThan(propertyPath: 'validFrom', message: 'La fecha de fin debe ser posterior a la de inicio', groups: ['create', 'edit'])]
    public ?\DateTime $validUntil = null;
}
