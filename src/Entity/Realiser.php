<?php

namespace App\Entity;

use App\Repository\RealiserRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RealiserRepository::class)]
class Realiser
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Realisateur $Id_Realisateur = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Clip $Id_Clip = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdRealisateur(): ?Realisateur
    {
        return $this->Id_Realisateur;
    }

    public function setIdRealisateur(?Realisateur $Id_Realisateur): static
    {
        $this->Id_Realisateur = $Id_Realisateur;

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
