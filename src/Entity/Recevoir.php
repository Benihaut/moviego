<?php

namespace App\Entity;

use App\Repository\RecevoirRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RecevoirRepository::class)]
class Recevoir
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Artiste $Id_Artiste = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Proposition $Id_Proposition = null;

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

    public function getIdProposition(): ?Proposition
    {
        return $this->Id_Proposition;
    }

    public function setIdProposition(?Proposition $Id_Proposition): static
    {
        $this->Id_Proposition = $Id_Proposition;

        return $this;
    }
}
