<?php

namespace App\Entity;

use App\Repository\CategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use App\Entity\Publication;
use App\Entity\NewsletterSubscription;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
class Category
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['category:list', 'category:detail', 'publication:detail', 'publication:admin', 'maquetacion:detail', 'maquetacion:admin'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['category:list', 'category:detail', 'publication:detail', 'publication:admin', 'maquetacion:detail', 'maquetacion:admin'])]
    private ?string $name = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Groups(['category:list', 'category:detail', 'publication:detail', 'publication:admin', 'maquetacion:detail', 'maquetacion:admin'])]
    private ?string $slug = null;

    /**
     * @var Collection<int, Publication>
     */
    #[ORM\OneToMany(mappedBy: 'category', targetEntity: Publication::class)]
    private Collection $publications;

    /**
     * @var Collection<int, NewsletterSubscription>
     */
    #[ORM\OneToMany(mappedBy: 'category', targetEntity: NewsletterSubscription::class)]
    private Collection $newsletterSubscriptions;

    public function __construct()
    {
        $this->publications = new ArrayCollection();
        $this->newsletterSubscriptions = new ArrayCollection();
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

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): static
    {
        $this->slug = $slug;
        return $this;
    }

    /**
     * @return Collection<int, Publication>
     */
    public function getPublications(): Collection
    {
        return $this->publications;
    }

    public function addPublication(Publication $publication): static
    {
        if (!$this->publications->contains($publication)) {
            $this->publications->add($publication);
            $publication->setCategory($this);
        }
        return $this;
    }

    public function removePublication(Publication $publication): static
    {
        if ($this->publications->removeElement($publication)) {
            if ($publication->getCategory() === $this) {
                $publication->setCategory(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, NewsletterSubscription>
     */
    public function getNewsletterSubscriptions(): Collection
    {
        return $this->newsletterSubscriptions;
    }

    public function addNewsletterSubscription(NewsletterSubscription $newsletterSubscription): static
    {
        if (!$this->newsletterSubscriptions->contains($newsletterSubscription)) {
            $this->newsletterSubscriptions->add($newsletterSubscription);
            $newsletterSubscription->setCategory($this);
        }
        return $this;
    }

    public function removeNewsletterSubscription(NewsletterSubscription $newsletterSubscription): static
    {
        if ($this->newsletterSubscriptions->removeElement($newsletterSubscription)) {
            if ($newsletterSubscription->getCategory() === $this) {
                $newsletterSubscription->setCategory(null);
            }
        }
        return $this;
    }
}
