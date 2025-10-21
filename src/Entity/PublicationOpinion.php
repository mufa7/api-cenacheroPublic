<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;


#[ORM\Entity]
class PublicationOpinion extends Publication
{
    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['publication:admin', 'publication:admin'])]
    private ?string $descripcionInterna = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['publication:admin', 'publication:admin'])]
    private ?string $textoInicial = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['publication:admin', 'publication:admin'])]
    private ?string $texto1 = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['publication:admin', 'publication:admin'])]
    private ?string $texto2 = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['publication:admin', 'publication:admin'])]
    private ?string $texto3 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['publication:admin', 'publication:admin'])]
    private ?string $imagen1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['publication:admin', 'publication:admin'])]
    private ?string $imagen2 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['publication:admin', 'publication:admin'])]
    private ?string $imagen3 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['publication:admin', 'publication:admin'])]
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

    public function getTexto2(): ?string
    {
        return $this->texto2;
    }

    public function setTexto2(string $texto2): static
    {
        $this->texto2 = $texto2;
        return $this;
    }

    public function getTexto3(): ?string
    {
        return $this->texto3;
    }

    public function setTexto3(string $texto3): static
    {
        $this->texto3 = $texto3;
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

    public function getImagen2(): ?string
    {
        return $this->imagen2;
    }

    public function setImagen2(?string $imagen2): static
    {
        $this->imagen2 = $imagen2;
        return $this;
    }

    public function getImagen3(): ?string
    {
        return $this->imagen3;
    }

    public function setImagen3(?string $imagen3): static
    {
        $this->imagen3 = $imagen3;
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
