<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class VideoCreateDTO
{
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(min: 3, max: 255, groups: ['create', 'edit'])]
    public ?string $title = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Url(groups: ['create', 'edit'])]
    public ?string $youtubeUrl = null;

    #[Assert\Length(min: 10, groups: ['create', 'edit'])]
    public ?string $description = null;
}
