<?php

namespace App\Entity;

use App\Repository\ClientRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ClientRepository::class)]
class Client
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 80)]
    private ?string $nom = null;

    #[ORM\Column(length: 80)]
    private ?string $prenom = null;

    #[ORM\Column(length: 20, unique: true)]
    private ?string $cin = null; // Carte d'Identité Nationale

    #[ORM\Column(length: 30)]
    private ?string $numeroPermis = null;

    #[ORM\Column(type: 'date')]
    private ?\DateTimeInterface $dateDelivrancePermis = null;

    #[ORM\Column(type: 'date')]
    private ?\DateTimeInterface $dateNaissance = null;

    #[ORM\Column(length: 20)]
    private ?string $telephone = null;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    #[ORM\Column(length: 60)]
    private ?string $ville = null;

    #[ORM\Column(length: 60)]
    private ?string $nationalite = 'Marocaine';

    #[ORM\OneToMany(mappedBy: 'client', targetEntity: Location::class)]
    private Collection $locations;

    public function __construct() { $this->locations = new ArrayCollection(); }

    public function getId(): ?int { return $this->id; }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(string $nom): static { $this->nom = $nom; return $this; }

    public function getPrenom(): ?string { return $this->prenom; }
    public function setPrenom(string $prenom): static { $this->prenom = $prenom; return $this; }

    public function getCin(): ?string { return $this->cin; }
    public function setCin(string $cin): static { $this->cin = $cin; return $this; }

    public function getNumeroPermis(): ?string { return $this->numeroPermis; }
    public function setNumeroPermis(string $numeroPermis): static { $this->numeroPermis = $numeroPermis; return $this; }

    public function getDateDelivrancePermis(): ?\DateTimeInterface { return $this->dateDelivrancePermis; }
    public function setDateDelivrancePermis(\DateTimeInterface $d): static { $this->dateDelivrancePermis = $d; return $this; }

    public function getDateNaissance(): ?\DateTimeInterface { return $this->dateNaissance; }
    public function setDateNaissance(\DateTimeInterface $d): static { $this->dateNaissance = $d; return $this; }

    public function getTelephone(): ?string { return $this->telephone; }
    public function setTelephone(string $telephone): static { $this->telephone = $telephone; return $this; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $email): static { $this->email = $email; return $this; }

    public function getAdresse(): ?string { return $this->adresse; }
    public function setAdresse(string $adresse): static { $this->adresse = $adresse; return $this; }

    public function getVille(): ?string { return $this->ville; }
    public function setVille(string $ville): static { $this->ville = $ville; return $this; }

    public function getNationalite(): ?string { return $this->nationalite; }
    public function setNationalite(string $nationalite): static { $this->nationalite = $nationalite; return $this; }

    /** @return Collection<int, Location> */
    public function getLocations(): Collection { return $this->locations; }

    public function __toString(): string { return $this->prenom . ' ' . $this->nom; }
}