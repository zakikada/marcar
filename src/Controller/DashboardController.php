<?php

namespace App\Controller;

use App\Repository\ClientRepository;
use App\Repository\LocationRepository;
use App\Repository\VoitureRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard')]
    public function index(
        VoitureRepository $voitureRepo,
        ClientRepository $clientRepo,
        LocationRepository $locationRepo
    ): Response {
        $annee = (int) date('Y');

        return $this->render('dashboard/index.html.twig', [
            'nbVoitures' => $voitureRepo->count([]),
            'nbVoituresDispo' => $voitureRepo->count(['statut' => 'Disponible']),
            'nbClients' => $clientRepo->count([]),
            'nbLocationsActives' => $locationRepo->countActives(),
            'revenuTotal' => $locationRepo->revenuTotal(),
            'revenusParMois' => $locationRepo->revenusParMois($annee),
            'locationsParStatut' => $locationRepo->locationsParStatut(),
            'topVoitures' => $locationRepo->voituresLesPlusLouees(5),
            'dernieresLocations' => $locationRepo->dernieresLocations(5),
            'annee' => $annee,
        ]);
    }
}