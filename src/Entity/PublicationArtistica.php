<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
class PublicationArtistica extends Publication
{
    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $descripcionInterna = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $textoInicial = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $texto1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $imagen1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $videoExclusivoUrl = null;

    // ✅ Getters y setters individuales

    public function getDescripcionInterna(): ?string
    {
        return $this->descripcionInterna;
    }

    public function setDescripcionInterna(string $descripcionInterna): static
    {
        $this->descripcionInterna = $descripcionInterna;
        return $this;
    }

    public function getTextoInicial(): ?string
    {
        return $this->textoInicial;
    }

    public function setTextoInicial(string $textoInicial): static
    {
        $this->textoInicial = $textoInicial;
        return $this;
    }

    public function getTexto1(): ?string
    {
        return $this->texto1;
    }

    public function setTexto1(string $texto1): static
    {
        $this->texto1 = $texto1;
        return $this;
    }

    public function getImagen1(): ?string
    {
        return $this->imagen1;
    }

    public function setImagen1(?string $imagen1): static
    {
        $this->imagen1 = $imagen1;
        return $this;
    }

    public function getVideoExclusivoUrl(): ?string
    {
        return $this->videoExclusivoUrl;
    }

    public function setVideoExclusivoUrl(?string $videoExclusivoUrl): static
    {
        $this->videoExclusivoUrl = $videoExclusivoUrl;
        return $this;
    }
}
