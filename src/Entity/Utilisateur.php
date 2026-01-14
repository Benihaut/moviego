<?php
namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
#[UniqueEntity(fields: ['email'], message: 'There is already an account with this email')]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le nom ne peut pas être vide")]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le prénom ne peut pas être vide")]
    private ?string $prenom = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Assert\NotBlank(message: "L'email ne peut pas être vide")]
    #[Assert\Email(message: "Le format de l'email n'est pas valide")]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le pseudonyme ne peut pas être vide")]
    public ?string $pseudonyme = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $telephone = null;

    #[ORM\Column(type: Types::JSON)]
    #[Assert\NotNull(message: "Le rôle ne peut pas être nul")]
    private array $role = [];

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "La ville ne peut pas être vide")]
    private ?string $ville = null;

    #[ORM\Column(name: "motdepasse", length: 255)]
    #[Assert\NotBlank(message: "Le mot de passe ne peut pas être vide", groups: ['registration'])]
    private ?string $password = null;

    // Champ pour stocker le mot de passe en clair temporairement, non persistant en base
    #[Assert\NotBlank(message: "Le mot de passe ne peut pas être vide", groups: ['registration'])]
    #[Assert\Length(min: 6, minMessage: "Le mot de passe doit contenir au moins 6 caractères", groups: ['registration'])]
    private ?string $plainPassword = null;

    #[ORM\OneToOne(mappedBy: 'utilisateur', cascade: ['persist', 'remove'])]
    private ?Realisateur $realisateur = null;


    #[ORM\OneToOne(mappedBy: 'utilisateur', cascade: ['persist', 'remove'])]
    private ?Artiste $artiste = null;

    #[ORM\Column]
    private bool $isVerified = false;

    // ------------ Méthodes pour Symfony Security ------------
    
        public function getArtiste(): ?Artiste
    {
        return $this->artiste;
    }

    public function setArtiste(?Artiste $artiste): static
    {
        // Synchronisation inverse
        if ($artiste !== null && $artiste->getUtilisateur() !== $this) {
            $artiste->setUtilisateur($this);
        }
        $this->artiste = $artiste;

        return $this;
    }
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getRoles(): array
    {
        $roles = $this->role;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    public function setRoles(array $roles): static
    {
        $this->role = $roles;
        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function getPlainPassword(): ?string
    {
        return $this->plainPassword;
    }

    public function setPlainPassword(?string $plainPassword): static
    {
        $this->plainPassword = $plainPassword;
        return $this;
    }

    public function eraseCredentials(): void
    {
        // Effacer la donnée sensible après traitement
        $this->plainPassword = null;
    }

    // ------------ Getters et Setters ------------

    public function getId(): ?int { return $this->id; }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(string $nom): static { $this->nom = $nom; return $this; }

    public function getPrenom(): ?string { return $this->prenom; }
    public function setPrenom(string $prenom): static { $this->prenom = $prenom; return $this; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): static { $this->email = $email; return $this; }

    public function getPseudonyme(): ?string { return $this->pseudonyme; }
    public function setPseudonyme(string $pseudonyme): static { $this->pseudonyme = $pseudonyme; return $this; }

    public function getTelephone(): ?string { return $this->telephone; }
    public function setTelephone(?string $telephone): static { $this->telephone = $telephone; return $this; }

    public function getVille(): ?string { return $this->ville; }
    public function setVille(string $ville): static { $this->ville = $ville; return $this; }

    public function getRealisateur(): ?Realisateur { return $this->realisateur; }
    public function setRealisateur(Realisateur $realisateur): static
    {
        if ($realisateur->getUtilisateur() !== $this) {
            $realisateur->setUtilisateur($this);
        }
        $this->realisateur = $realisateur;
        return $this;
    }

    public function getBio(): ?Artiste { return $this->bio; }
    public function setBio(Artiste $bio): static
    {
        if ($bio->getIdUtilisateur() !== $this) {
            $bio->setIdUtilisateur($this);
        }
        $this->bio = $bio;
        return $this;
    }

    public function isVerified(): bool
    {
        return $this->isVerified;
    }

    public function setIsVerified(bool $isVerified): static
    {
        $this->isVerified = $isVerified;
        return $this;
    }
}
