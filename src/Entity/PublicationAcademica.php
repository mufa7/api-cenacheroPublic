<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
class PublicationAcademica extends Publication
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

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $texto2 = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $texto3 = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $texto4 = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $texto5 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $imagen1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $imagen2 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $imagen3 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $imagen4 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $imagen5 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['publication:detail', 'publication:admin'])]
    private ?string $video_exclusivo_url = null;

    // ✅ Getters y setters individuales

    public function getDescripcionInterna(): ?string { return $this->descripcionInterna; }
    public function setDescripcionInterna(string $descripcionInterna): static {
        $this->descripcionInterna = $descripcionInterna;
        return $this;
    }

    public function getTextoInicial(): ?string { return $this->textoInicial; }
    public function setTextoInicial(string $textoInicial): static {
        $this->textoInicial = $textoInicial;
        return $this;
    }

    public function getTexto1(): ?string { return $this->texto1; }
    public function setTexto1(string $texto1): static {
        $this->texto1 = $texto1;
        return $this;
    }

    public function getTexto2(): ?string { return $this->texto2; }
    public function setTexto2(string $texto2): static {
        $this->texto2 = $texto2;
        return $this;
    }

    public function getTexto3(): ?string { return $this->texto3; }
    public function setTexto3(string $texto3): static {
        $this->texto3 = $texto3;
        return $this;
    }

    public function getTexto4(): ?string { return $this->texto4; }
    public function setTexto4(string $texto4): static {
        $this->texto4 = $texto4;
        return $this;
    }

    public function getTexto5(): ?string { return $this->texto5; }
    public function setTexto5(string $texto5): static {
        $this->texto5 = $texto5;
        return $this;
    }

    public function getImagen1(): ?string { return $this->imagen1; }
    public function setImagen1(?string $imagen1): static {
        $this->imagen1 = $imagen1;
        return $this;
    }

    public function getImagen2(): ?string { return $this->imagen2; }
    public function setImagen2(?string $imagen2): static {
        $this->imagen2 = $imagen2;
        return $this;
    }

    public function getImagen3(): ?string { return $this->imagen3; }
    public function setImagen3(?string $imagen3): static {
        $this->imagen3 = $imagen3;
        return $this;
    }

    public function getImagen4(): ?string { return $this->imagen4; }
    public function setImagen4(?string $imagen4): static {
        $this->imagen4 = $imagen4;
        return $this;
    }

    public function getImagen5(): ?string { return $this->imagen5; }
    public function setImagen5(?string $imagen5): static {
        $this->imagen5 = $imagen5;
        return $this;
    }

    public function getVideoExclusivoUrl(): ?string { return $this->video_exclusivo_url; }
    public function setVideoExclusivoUrl(?string $video_exclusivo_url): static {
        $this->video_exclusivo_url = $video_exclusivo_url;
        return $this;
    }

    // ✅ Métodos dinámicos (opcionales si usas los individuales)

    public function getTexto(int $index): ?string {
        return $this->{'texto' . $index} ?? null;
    }

    public function setTexto(int $index, string $value): static {
        if ($index >= 1 && $index <= 5) {
            $this->{'texto' . $index} = $value;
        }
        return $this;
    }

    public function getImagen(int $index): ?string {
        return $this->{'imagen' . $index} ?? null;
    }

    public function setImagen(int $index, ?string $value): static {
        if ($index >= 1 && $index <= 5) {
            $this->{'imagen' . $index} = $value;
        }
        return $this;
    }
}
