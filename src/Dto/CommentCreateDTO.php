<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class CommentCreateDTO
{
    #[Assert\NotBlank(groups: ['create', 'edit'])]
    #[Assert\Length(min: 3, max: 1000, groups: ['create', 'edit'])]
    public ?string $content = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Positive(groups: ['create'])]
    public ?int $publicationId = null;
}
