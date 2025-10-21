<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;
/**
 * DTO único para creación y edición de publicaciones.
 *
 * ⚠️ IMPORTANTE:
 * - Validar usando grupos dinámicos según el tipo: 'create_academica', 'edit_opinion', etc.
 * - Los campos específicos se activan solo si el tipo coincide.
 * - Los campos generales se validan siempre con 'create' o 'edit'.
 */
class PublicationCreateDTO
{
    // 🟦 Campos generales
    #[Assert\NotBlank(groups: ['create', 'edit'])]
    #[Assert\Length(min: 5, groups: ['create', 'edit'])]
    public ?string $title = null;

    #[Assert\NotBlank(groups: ['create', 'edit'])]
    #[Assert\Length(min: 5, groups: ['create', 'edit'])]
    public ?string $slug = null;

    #[Assert\NotBlank(groups: ['create', 'edit'])]
    #[Assert\Choice(choices: ['academica', 'opinion', 'artistica', 'documental'], groups: ['create', 'edit'])]
    public ?string $type = null;

    #[Assert\NotBlank(groups: ['create', 'edit'])]
    #[Assert\Choice(choices: ['public', 'private', 'draft'], groups: ['create', 'edit'])]
    public ?string $visibility = null;

    #[Assert\NotBlank(groups: ['create', 'edit'])]
    #[Assert\Positive(groups: ['create', 'edit'])]
    public ?int $authorId = null;

    #[Assert\NotBlank(groups: ['create', 'edit'])]
    #[Assert\Positive(groups: ['create', 'edit'])]
    public ?int $categoryId = null;

    // 🟨 PublicationAcademica
    #[Assert\NotBlank(groups: ['create_academica', 'edit_academica'])]
    public ?string $descripcionInterna = null;

    #[Assert\NotBlank(groups: ['create_academica', 'edit_academica'])]
    public ?string $textoInicial = null;

    #[Assert\NotBlank(groups: ['create_academica', 'edit_academica'])]
    public ?string $texto1 = null;

    #[Assert\NotBlank(groups: ['create_academica', 'edit_academica'])]
    public ?string $texto2 = null;

    #[Assert\NotBlank(groups: ['create_academica', 'edit_academica'])]
    public ?string $texto3 = null;

    #[Assert\NotBlank(groups: ['create_academica', 'edit_academica'])]
    public ?string $texto4 = null;

    #[Assert\NotBlank(groups: ['create_academica', 'edit_academica'])]
    public ?string $texto5 = null;

    #[Assert\NotBlank(groups: ['create_academica', 'edit_academica'])]
    #[Assert\Length(min: 5, groups: ['create_academica', 'edit_academica'])]
    public ?string $imagen1 = null;

    #[Assert\NotBlank(groups: ['create_academica', 'edit_academica'])]
    #[Assert\Length(min: 5, groups: ['create_academica', 'edit_academica'])]
    public ?string $imagen2 = null;

    #[Assert\NotBlank(groups: ['create_academica', 'edit_academica'])]
    #[Assert\Length(min: 5, groups: ['create_academica', 'edit_academica'])]
    public ?string $imagen3 = null;

    #[Assert\NotBlank(groups: ['create_academica', 'edit_academica'])]
    #[Assert\Length(min: 5, groups: ['create_academica', 'edit_academica'])]
    public ?string $imagen4 = null;

    #[Assert\NotBlank(groups: ['create_academica', 'edit_academica'])]
    #[Assert\Length(min: 5, groups: ['create_academica', 'edit_academica'])]
    public ?string $imagen5 = null;

    public ?string $videoExclusivoUrl = null;

    // 🟧 PublicationOpinion
    #[Assert\NotBlank(groups: ['create_opinion', 'edit_opinion'])]
    public ?string $opinionDescripcionInterna = null;

    #[Assert\NotBlank(groups: ['create_opinion', 'edit_opinion'])]
    public ?string $opinionTextoInicial = null;

    #[Assert\NotBlank(groups: ['create_opinion', 'edit_opinion'])]
    public ?string $opinionTexto1 = null;

    #[Assert\NotBlank(groups: ['create_opinion', 'edit_opinion'])]
    public ?string $opinionTexto2 = null;

    #[Assert\NotBlank(groups: ['create_opinion', 'edit_opinion'])]
    public ?string $opinionTexto3 = null;

    #[Assert\NotBlank(groups: ['create_opinion', 'edit_opinion'])]
    #[Assert\Length(min: 5, groups: ['create_opinion', 'edit_opinion'])]
    public ?string $opinionImagen1 = null;

    #[Assert\NotBlank(groups: ['create_opinion', 'edit_opinion'])]
    #[Assert\Length(min: 5, groups: ['create_opinion', 'edit_opinion'])]
    public ?string $opinionImagen2 = null;

    #[Assert\NotBlank(groups: ['create_opinion', 'edit_opinion'])]
    #[Assert\Length(min: 5, groups: ['create_opinion', 'edit_opinion'])]
    public ?string $opinionImagen3 = null;

    public ?string $opinionVideoExclusivoUrl = null;

    // 🟥 PublicationDocumental
    #[Assert\NotBlank(groups: ['create_documental', 'edit_documental'])]
    public ?string $documentalDescripcionInterna = null;

    #[Assert\NotBlank(groups: ['create_documental', 'edit_documental'])]
    public ?string $documentalTextoInicial = null;

    #[Assert\NotBlank(groups: ['create_documental', 'edit_documental'])]
    public ?string $documentalTexto1 = null;

    #[Assert\NotBlank(groups: ['create_documental', 'edit_documental'])]
    #[Assert\Length(min: 5, groups: ['create_documental', 'edit_documental'])]
    public ?string $documentalImagen1 = null;

    #[Assert\NotBlank(groups: ['create_documental', 'edit_documental'])]
    #[Assert\Length(min: 5, groups: ['create_documental', 'edit_documental'])]
    public ?string $documentalVideoExclusivoUrl = null;

    // 🟪 PublicationArtistica
    #[Assert\NotBlank(groups: ['create_artistica', 'edit_artistica'])]
    public ?string $artisticaDescripcionInterna = null;

    #[Assert\NotBlank(groups: ['create_artistica', 'edit_artistica'])]
    public ?string $artisticaTextoInicial = null;

    #[Assert\NotBlank(groups: ['create_artistica', 'edit_artistica'])]
    public ?string $artisticaTexto1 = null;

    #[Assert\NotBlank(groups: ['create_artistica', 'edit_artistica'])]
    #[Assert\Length(min: 5, groups: ['create_artistica', 'edit_artistica'])]
    public ?string $artisticaImagen1 = null;

    public ?string $artisticaVideoExclusivoUrl = null;
}
