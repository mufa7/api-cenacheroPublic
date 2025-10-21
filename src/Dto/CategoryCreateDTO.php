<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class CategoryCreateDTO
{
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(min: 3, groups: ['create', 'edit'])]
    public ?string $name = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(min: 3, groups: ['create', 'edit'])]
    public ?string $slug = null;
}
