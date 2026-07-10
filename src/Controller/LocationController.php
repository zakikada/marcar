<?php

namespace App\Controller;

use App\Entity\Location;
use App\Form\LocationType;
use App\Repository\LocationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Dompdf\Dompdf;
use Dompdf\Options;

#[Route('/locations')]
class LocationController extends AbstractController
{
    #[Route('/', name: 'app_location_index', methods: ['GET'])]
    public function index(Request $request, LocationRepository $repo, PaginatorInterface $paginator): Response
    {
        $statut = $request->query->get('statut');
        $q = $request->query->get('q');

        $qb = $repo->createQueryBuilder('l')
            ->leftJoin('l.voiture', 'v')->addSelect('v')
            ->leftJoin('l.client', 'c')->addSelect('c')
            ->orderBy('l.id', 'DESC');

        if ($statut) {
            $qb->andWhere('l.statut = :statut')->setParameter('statut', $statut);
        }
        if ($q) {
            $qb->andWhere('v.marque LIKE :q OR v.modele LIKE :q OR v.immatriculation LIKE :q OR c.nom LIKE :q OR c.prenom LIKE :q')
               ->setParameter('q', '%'.$q.'%');
        }

        $locations = $paginator->paginate($qb->getQuery(), $request->query->getInt('page', 1), 10);

        return $this->render('location/index.html.twig', [
            'locations' => $locations,
            'statut' => $statut,
            'q' => $q,
        ]);
    }

    #[Route('/new', name: 'app_location_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, LocationRepository $repo): Response
    {
        $location = new Location();
        $form = $this->createForm(LocationType::class, $location);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $erreur = $this->validerEtCalculer($location, $repo);

            if ($erreur) {
                $this->addFlash('danger', $erreur);
            } else {
                $em->persist($location);
                $em->flush();
                $this->addFlash('success', 'Location enregistrée avec succès.');
                return $this->redirectToRoute('app_location_show', ['id' => $location->getId()]);
            }
        }

        return $this->render('location/new.html.twig', ['form' => $form]);
    }

    #[Route('/{id}', name: 'app_location_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Location $location): Response
    {
        return $this->render('location/show.html.twig', ['location' => $location]);
    }

    #[Route('/{id}/edit', name: 'app_location_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(Request $request, Location $location, EntityManagerInterface $em, LocationRepository $repo): Response
    {
        $form = $this->createForm(LocationType::class, $location);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $erreur = $this->validerEtCalculer($location, $repo, $location->getId());

            if ($erreur) {
                $this->addFlash('danger', $erreur);
            } else {
                $em->flush();
                $this->addFlash('success', 'Location modifiée avec succès.');
                return $this->redirectToRoute('app_location_show', ['id' => $location->getId()]);
            }
        }

        return $this->render('location/edit.html.twig', [
            'form' => $form,
            'location' => $location,
        ]);
    }

    /** Change le statut de la location + synchronise la voiture */
    #[Route('/{id}/statut/{statut}', name: 'app_location_statut', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function changerStatut(Location $location, string $statut, EntityManagerInterface $em): Response
    {
        $valides = ['Réservée', 'En cours', 'Terminée', 'Annulée'];
        if (in_array($statut, $valides)) {
            $location->setStatut($statut);

            // Synchronise le statut de la voiture
            $voiture = $location->getVoiture();
            if ($statut === 'En cours') {
                $voiture->setStatut('Louée');
            } elseif (in_array($statut, ['Terminée', 'Annulée'])) {
                $voiture->setStatut('Disponible');
            }

            $em->flush();
            $this->addFlash('success', "Statut mis à jour : $statut");
        }
        return $this->redirectToRoute('app_location_show', ['id' => $location->getId()]);
    }

    #[Route('/{id}', name: 'app_location_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(Request $request, Location $location, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$location->getId(), $request->request->get('_token'))) {
            $em->remove($location);
            $em->flush();
            $this->addFlash('success', 'Location supprimée.');
        }
        return $this->redirectToRoute('app_location_index');
    }

    /**
     * Valide la dispo + calcule prix et montant.
     * Retourne un message d'erreur (string) si problème, sinon null.
     */
    private function validerEtCalculer(Location $location, LocationRepository $repo, ?int $ignoreId = null): ?string
    {
        $debut = $location->getDateDebut();
        $fin = $location->getDateFin();

        // 1. Cohérence des dates
        if ($fin < $debut) {
            return 'La date de fin doit être postérieure ou égale à la date de début.';
        }

        // 2. Vérification de disponibilité (pas de chevauchement)
        $conflits = $repo->findConflits($location->getVoiture(), $debut, $fin, $ignoreId);
        if (count($conflits) > 0) {
            return sprintf(
                'Cette voiture est déjà réservée sur cette période (conflit avec la location #%d).',
                $conflits[0]->getId()
            );
        }

        // 3. Calcul automatique du prix et du total
        $prixJour = $location->getVoiture()->getPrixParJour();
        $location->setPrixParJour($prixJour);
        $location->setMontantTotal($prixJour * $location->getNombreJours());

        // Statut par défaut si nouvelle
        if (!$location->getId() && !$location->getStatut()) {
            $location->setStatut('Réservée');
        }

        return null;
    }
     #[Route('/{id}/contrat', name: 'app_location_contrat', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function contrat(Location $location): Response
    {
        // Config dompdf
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans'); // gère les accents/UTF-8
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        // Génère le HTML du contrat
        $html = $this->renderView('location/contrat.html.twig', [
            'location' => $location,
            'agence' => $this->getParameter('agence'),
            'dateEmission' => new \DateTime(),
        ]);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Nom du fichier : Contrat-MarCar-3.pdf
        $filename = sprintf('Contrat-MarCar-%d.pdf', $location->getId());

        // "Attachment" = téléchargement direct. Mets "inline" pour ouvrir dans le navigateur.
        return new Response(
            $dompdf->output(),
            Response::HTTP_OK,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            ]
        );
    }
}