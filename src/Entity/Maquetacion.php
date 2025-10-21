<?php

namespace App\Entity;

use App\Repository\MaquetacionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\User;
use App\Entity\Category;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MaquetacionRepository::class)]
class Maquetacion
{
    public const TYPE_PUBLIC = 'public';
    public const TYPE_PRIVATE = 'private';
    public const TYPE_DRAFT = 'draft';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['maquetacion:list', 'maquetacion:detail', 'maquetacion:admin'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(min: 3, groups: ['create', 'edit'])]
    #[Groups(['maquetacion:list', 'maquetacion:detail', 'maquetacion:admin'])]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(min: 10, groups: ['create', 'edit'])]
    #[Groups(['maquetacion:detail', 'maquetacion:admin'])]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Url(groups: ['create', 'edit'])]
    #[Groups(['maquetacion:list', 'maquetacion:detail', 'maquetacion:admin'])]
    private ?string $pdfUrl = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Groups(['maquetacion:detail', 'maquetacion:admin'])]
    private ?\DateTime $uploadedAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    #[Groups(['maquetacion:detail', 'maquetacion:admin'])]
    private ?\DateTime $validFrom = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    #[Groups(['maquetacion:detail', 'maquetacion:admin'])]
    private ?\DateTime $validUntil = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Choice(choices: [
        self::TYPE_PUBLIC,
        self::TYPE_PRIVATE,
        self::TYPE_DRAFT
    ], groups: ['create', 'edit'])]
    #[Groups(['maquetacion:list', 'maquetacion:detail', 'maquetacion:admin'])]
    private ?string $type = null;

    #[ORM\ManyToOne(targetEntity: Category::class)]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['maquetacion:detail', 'maquetacion:admin'])]
    private ?Category $category = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['maquetacion:admin'])]
    private ?User $uploadedBy = null;

    public function __construct()
    {
        $this->uploadedAt = new \DateTime();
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getPdfUrl(): ?string
    {
        return $this->pdfUrl;
    }

    public function setPdfUrl(string $pdfUrl): static
    {
        $this->pdfUrl = $pdfUrl;
        return $this;
    }

    public function getUploadedAt(): ?\DateTime
    {
        return $this->uploadedAt;
    }

    public function setUploadedAt(\DateTime $uploadedAt): static
    {
        $this->uploadedAt = $uploadedAt;
        return $this;
    }

    public function getValidFrom(): ?\DateTime
    {
        return $this->validFrom;
    }

    public function setValidFrom(?\DateTime $validFrom): static
    {
        $this->validFrom = $validFrom;
        return $this;
    }

    public function getValidUntil(): ?\DateTime
    {
        return $this->validUntil;
    }

    public function setValidUntil(?\DateTime $validUntil): static
    {
        $this->validUntil = $validUntil;
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        if (!in_array($type, [self::TYPE_PUBLIC, self::TYPE_PRIVATE, self::TYPE_DRAFT])) {
            throw new \InvalidArgumentException("Invalid type");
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

    public function getUploadedBy(): ?User
    {
        return $this->uploadedBy;
    }

    public function setUploadedBy(?User $uploadedBy): static
    {
        $this->uploadedBy = $uploadedBy;
        return $this;
    }
}
