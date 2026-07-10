<?php

namespace App\Entity;

use App\Repository\VoitureRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VoitureRepository::class)]
class Voiture
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 80)]
    private ?string $marque = null;

    #[ORM\Column(length: 80)]
    private ?string $modele = null;

    #[ORM\Column(length: 20, unique: true)]
    private ?string $immatriculation = null;

    #[ORM\Column]
    private ?int $annee = null;

    #[ORM\Column(length: 40)]
    private ?string $couleur = null;

    #[ORM\Column(length: 30)]
    private ?string $carburant = null; // Essence, Diesel, Hybride, Électrique

    #[ORM\Column(length: 30)]
    private ?string $transmission = null; // Manuelle, Automatique

    #[ORM\Column]
    private ?int $nombrePlaces = null;

    #[ORM\Column]
    private ?int $kilometrage = null;

    #[ORM\Column]
    private ?float $prixParJour = null; // en MAD

    #[ORM\Column(length: 30)]
    private ?string $statut = 'Disponible'; // Disponible, Louée, Maintenance

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    #[ORM\ManyToOne(inversedBy: 'voitures')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Categorie $categorie = null;

    #[ORM\OneToMany(mappedBy: 'voiture', targetEntity: Location::class)]
    private Collection $locations;

    public function __construct() { $this->locations = new ArrayCollection(); }

    public function getId(): ?int { return $this->id; }

    public function getMarque(): ?string { return $this->marque; }
    public function setMarque(string $marque): static { $this->marque = $marque; return $this; }

    public function getModele(): ?string { return $this->modele; }
    public function setModele(string $modele): static { $this->modele = $modele; return $this; }

    public function getImmatriculation(): ?string { return $this->immatriculation; }
    public function setImmatriculation(string $immatriculation): static { $this->immatriculation = $immatriculation; return $this; }

    public function getAnnee(): ?int { return $this->annee; }
    public function setAnnee(int $annee): static { $this->annee = $annee; return $this; }

    public function getCouleur(): ?string { return $this->couleur; }
    public function setCouleur(string $couleur): static { $this->couleur = $couleur; return $this; }

    public function getCarburant(): ?string { return $this->carburant; }
    public function setCarburant(string $carburant): static { $this->carburant = $carburant; return $this; }

    public function getTransmission(): ?string { return $this->transmission; }
    public function setTransmission(string $transmission): static { $this->transmission = $transmission; return $this; }

    public function getNombrePlaces(): ?int { return $this->nombrePlaces; }
    public function setNombrePlaces(int $nombrePlaces): static { $this->nombrePlaces = $nombrePlaces; return $this; }

    public function getKilometrage(): ?int { return $this->kilometrage; }
    public function setKilometrage(int $kilometrage): static { $this->kilometrage = $kilometrage; return $this; }

    public function getPrixParJour(): ?float { return $this->prixParJour; }
    public function setPrixParJour(float $prixParJour): static { $this->prixParJour = $prixParJour; return $this; }

    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(string $statut): static { $this->statut = $statut; return $this; }

    public function getPhoto(): ?string { return $this->photo; }
    public function setPhoto(?string $photo): static { $this->photo = $photo; return $this; }

    public function getCategorie(): ?Categorie { return $this->categorie; }
    public function setCategorie(?Categorie $categorie): static { $this->categorie = $categorie; return $this; }

    /** @return Collection<int, Location> */
    public function getLocations(): Collection { return $this->locations; }

    public function __toString(): string
    {
        return sprintf('%s %s (%s)', $this->marque, $this->modele, $this->immatriculation);
    }
}