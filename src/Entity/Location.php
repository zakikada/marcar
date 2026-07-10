<?php

namespace App\Entity;

use App\Repository\LocationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LocationRepository::class)]
class Location
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'locations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Voiture $voiture = null;

    #[ORM\ManyToOne(inversedBy: 'locations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Client $client = null;

    #[ORM\Column(type: 'date')]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(type: 'date')]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(length: 80)]
    private ?string $lieuPriseEnCharge = null;

    #[ORM\Column(length: 80)]
    private ?string $lieuRetour = null;

    #[ORM\Column]
    private ?float $prixParJour = null; // copie du tarif au moment de la location

    #[ORM\Column]
    private ?float $montantTotal = null;

    #[ORM\Column]
    private ?float $caution = null;

    #[ORM\Column(length: 30)]
    private ?string $statut = 'Réservée'; // Réservée, En cours, Terminée, Annulée

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateCreation = null;

    public function __construct() { $this->dateCreation = new \DateTime(); }

    public function getId(): ?int { return $this->id; }

    public function getVoiture(): ?Voiture { return $this->voiture; }
    public function setVoiture(?Voiture $voiture): static { $this->voiture = $voiture; return $this; }

    public function getClient(): ?Client { return $this->client; }
    public function setClient(?Client $client): static { $this->client = $client; return $this; }

    public function getDateDebut(): ?\DateTimeInterface { return $this->dateDebut; }
    public function setDateDebut(\DateTimeInterface $d): static { $this->dateDebut = $d; return $this; }

    public function getDateFin(): ?\DateTimeInterface { return $this->dateFin; }
    public function setDateFin(\DateTimeInterface $d): static { $this->dateFin = $d; return $this; }

    public function getLieuPriseEnCharge(): ?string { return $this->lieuPriseEnCharge; }
    public function setLieuPriseEnCharge(string $l): static { $this->lieuPriseEnCharge = $l; return $this; }

    public function getLieuRetour(): ?string { return $this->lieuRetour; }
    public function setLieuRetour(string $l): static { $this->lieuRetour = $l; return $this; }

    public function getPrixParJour(): ?float { return $this->prixParJour; }
    public function setPrixParJour(float $p): static { $this->prixParJour = $p; return $this; }

    public function getMontantTotal(): ?float { return $this->montantTotal; }
    public function setMontantTotal(float $m): static { $this->montantTotal = $m; return $this; }

    public function getCaution(): ?float { return $this->caution; }
    public function setCaution(float $c): static { $this->caution = $c; return $this; }

    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(string $s): static { $this->statut = $s; return $this; }

    public function getDateCreation(): ?\DateTimeInterface { return $this->dateCreation; }
    public function setDateCreation(\DateTimeInterface $d): static { $this->dateCreation = $d; return $this; }

    /** Nombre de jours facturés (min. 1 jour) */
    public function getNombreJours(): int
    {
        if (!$this->dateDebut || !$this->dateFin) { return 0; }
        $diff = $this->dateDebut->diff($this->dateFin)->days;
        return max(1, $diff);
    }
}