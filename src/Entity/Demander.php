<?php

namespace App\Entity;

use App\Repository\DemanderRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DemanderRepository::class)]
class Demander
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    private ?Artiste $Id_Artiste = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Clip $Id_Clip = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdArtiste(): ?Artiste
    {
        return $this->Id_Artiste;
    }

    public function setIdArtiste(?Artiste $Id_Artiste): static
    {
        $this->Id_Artiste = $Id_Artiste;

        return $this;
    }

    public function getIdClip(): ?Clip
    {
        return $this->Id_Clip;
    }

    public function setIdClip(?Clip $Id_Clip): static
    {
        $this->Id_Clip = $Id_Clip;

        return $this;
    }
}
