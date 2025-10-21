<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class AuthorCreateDTO
{
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(min: 3, groups: ['create', 'edit'])]
    public ?string $name = null;

    #[Assert\Length(min: 10, groups: ['create', 'edit'])]
    public ?string $description = null;

    #[Assert\Url(groups: ['create', 'edit'])]
    public ?string $photoUrl = null;
}