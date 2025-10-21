<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class UserCreateDTO
{
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Email(groups: ['create', 'edit'])]
    public ?string $email = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(min: 6, groups: ['create', 'edit'])]
    public ?string $password = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(min: 3, groups: ['create', 'edit'])]
    public ?string $username = null;

    #[Assert\Choice(choices: ['ROLE_USER', 'ROLE_PRO', 'ROLE_ADMIN'], groups: ['create', 'edit'])]
    public string $role = 'ROLE_USER';
}