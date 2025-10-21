<?php

namespace App\Entity;

use App\Repository\PublicationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\Author;
use App\Entity\Comment;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: PublicationRepository::class)]
#[ORM\InheritanceType("JOINED")]
#[ORM\DiscriminatorColumn(name: "category", type: "string")]
#[ORM\DiscriminatorMap([
    "academica" => PublicationAcademica::class,
    "documental" => PublicationDocumental::class,
    "opinion" => PublicationOpinion::class,
    "artistica" => PublicationArtistica::class,
])]
abstract class Publication
{

    public const VISIBILITY_PUBLIC = 'public';
    public const VISIBILITY_PRIVATE = 'private';
    public const VISIBILITY_DRAFT = 'draft';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['publication:admin'])]
    protected ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['publication:detail', 'publication:admin'])]
    protected ?string $title = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Groups(['publication:detail', 'publication:admin'])]
    protected ?string $slug = null;

    #[ORM\Column(type: 'string', length: 20)]
    #[Groups(['publication:detail', 'publication:admin'])]
    protected string $visibility = self::VISIBILITY_DRAFT;

    #[ORM\Column]
    #[Groups(['publication:detail', 'publication:admin'])]
    protected ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    #[Groups(['publication:detail', 'publication:admin'])]
    protected ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToOne(inversedBy: 'publications')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['publication:detail', 'publication:admin'])]
    protected ?Author $author = null;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'publications')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['publication:detail', 'publication:admin'])]
    protected ?Category $category = null;

    #[ORM\OneToMany(mappedBy: 'publication', targetEntity: Comment::class, cascade: ['remove'], orphanRemoval: true)]
    protected Collection $comments;


    public function __construct()
    {
        $this->comments = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;
        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;
        return $this;
    }

    public function getVisibility(): string
    {
        return $this->visibility;
    }

    public function setVisibility(string $visibility): static
    {
        if (!in_array($visibility, [
            self::VISIBILITY_PUBLIC,
            self::VISIBILITY_PRIVATE,
            self::VISIBILITY_DRAFT
        ])) {
            throw new \InvalidArgumentException("Visibilidad inválida");
        }

        $this->visibility = $visibility;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    public function getAuthor(): ?Author
    {
        return $this->author;
    }

    public function setAuthor(?Author $author): static
    {
        $this->author = $author;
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

    

    /**
     * @return Collection<int, Comment>
     */
    public function getComments(): Collection
    {
        return $this->comments;
    }

    public function addComment(Comment $comment): static
    {
        if (!$this->comments->contains($comment)) {
            $this->comments->add($comment);
            $comment->setPublication($this);
        }
        return $this;
    }

    public function removeComment(Comment $comment): static
    {
        if ($this->comments->removeElement($comment)) {
            if ($comment->getPublication() === $this) {
                $comment->setPublication(null);
            }
        }
        return $this;
    }
}
