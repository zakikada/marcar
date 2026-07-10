<?php

namespace App\Repository;

use App\Entity\Location;
use App\Entity\Voiture;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class LocationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Location::class);
    }

    /**
     * Retourne les locations d'une voiture qui chevauchent la période donnée.
     * Sert à empêcher une double-réservation.
     * $ignoreId permet d'exclure la location en cours d'édition.
     */
    public function findConflits(Voiture $voiture, \DateTimeInterface $debut, \DateTimeInterface $fin, ?int $ignoreId = null): array
    {
        $qb = $this->createQueryBuilder('l')
            ->andWhere('l.voiture = :voiture')
            ->andWhere('l.statut != :annulee')
            // chevauchement : début <= finDemandée ET fin >= débutDemandé
            ->andWhere('l.dateDebut <= :fin')
            ->andWhere('l.dateFin >= :debut')
            ->setParameter('voiture', $voiture)
            ->setParameter('annulee', 'Annulée')
            ->setParameter('debut', $debut)
            ->setParameter('fin', $fin);

        if ($ignoreId !== null) {
            $qb->andWhere('l.id != :id')->setParameter('id', $ignoreId);
        }

        return $qb->getQuery()->getResult();
    }

    /** Locations actives (en cours) à une date donnée */
    public function countActives(): int
    {
        return (int) $this->createQueryBuilder('l')
            ->select('COUNT(l.id)')
            ->andWhere('l.statut = :statut')
            ->setParameter('statut', 'En cours')
            ->getQuery()->getSingleScalarResult();
    }

    /** Revenu total des locations non annulées */
    public function revenuTotal(): float
    {
        return (float) $this->createQueryBuilder('l')
            ->select('COALESCE(SUM(l.montantTotal), 0)')
            ->andWhere('l.statut != :annulee')
            ->setParameter('annulee', 'Annulée')
            ->getQuery()->getSingleScalarResult();
    }

    /** Revenus par mois sur l'année en cours (pour le graphique) */
    public function revenusParMois(int $annee): array
    {
        // Récupère toutes les locations non annulées de l'année
        $debut = new \DateTime("$annee-01-01");
        $fin = new \DateTime("$annee-12-31 23:59:59");

        $locations = $this->createQueryBuilder('l')
            ->andWhere('l.statut != :annulee')
            ->andWhere('l.dateDebut BETWEEN :debut AND :fin')
            ->setParameter('annulee', 'Annulée')
            ->setParameter('debut', $debut)
            ->setParameter('fin', $fin)
            ->getQuery()->getResult();

        // Initialise les 12 mois à 0
        $data = array_fill(1, 12, 0);
        foreach ($locations as $loc) {
            $mois = (int) $loc->getDateDebut()->format('n'); // 1 à 12
            $data[$mois] += (float) $loc->getMontantTotal();
        }

        return array_values($data);
    }

    /** Nombre de locations par statut (pour le donut) */
    public function locationsParStatut(): array
    {
        $rows = $this->createQueryBuilder('l')
            ->select('l.statut, COUNT(l.id) as nb')
            ->groupBy('l.statut')
            ->getQuery()->getResult();

        $data = [];
        foreach ($rows as $row) {
            $data[$row['statut']] = (int) $row['nb'];
        }
        return $data;
    }

    /** Top 5 des voitures les plus louées */
    public function voituresLesPlusLouees(int $limit = 5): array
    {
        return $this->createQueryBuilder('l')
            ->select('CONCAT(v.marque, \' \', v.modele) as voiture, v.immatriculation as immat, COUNT(l.id) as nb')
            ->join('l.voiture', 'v')
            ->andWhere('l.statut != :annulee')
            ->setParameter('annulee', 'Annulée')
            ->groupBy('v.id')
            ->orderBy('nb', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }

    /** Dernières locations */
    public function dernieresLocations(int $limit = 5): array
    {
        return $this->createQueryBuilder('l')
            ->leftJoin('l.voiture', 'v')->addSelect('v')
            ->leftJoin('l.client', 'c')->addSelect('c')
            ->orderBy('l.id', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }
}