<?php

namespace App\Controller;

use App\Repository\LocationRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/contrats')]
class ContratController extends AbstractController
{
    #[Route('/', name: 'app_contrat_index', methods: ['GET'])]
    public function index(Request $request, LocationRepository $repo, PaginatorInterface $paginator): Response
    {
        $q = $request->query->get('q');

        $qb = $repo->createQueryBuilder('l')
            ->leftJoin('l.voiture', 'v')->addSelect('v')
            ->leftJoin('l.client', 'c')->addSelect('c')
            ->andWhere('l.statut != :annulee')
            ->setParameter('annulee', 'Annulée')
            ->orderBy('l.id', 'DESC');

        if ($q) {
            $qb->andWhere('v.marque LIKE :q OR v.modele LIKE :q OR v.immatriculation LIKE :q OR c.nom LIKE :q OR c.prenom LIKE :q')
               ->setParameter('q', '%'.$q.'%');
        }

        $contrats = $paginator->paginate($qb->getQuery(), $request->query->getInt('page', 1), 10);

        return $this->render('contrat/index.html.twig', [
            'contrats' => $contrats,
            'q' => $q,
        ]);
    }
}