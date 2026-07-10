<?php

namespace App\Controller;

use App\Entity\Client;
use App\Form\ClientType;
use App\Repository\ClientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Knp\Component\Pager\PaginatorInterface;


#[Route('/clients')]
class ClientController extends AbstractController
{
    #[Route('/', name: 'app_client_index', methods: ['GET'])]
public function index(Request $request, ClientRepository $repo, PaginatorInterface $paginator): Response
{
    $q = $request->query->get('q');

    $qb = $repo->createQueryBuilder('c')->orderBy('c.id', 'DESC');
    if ($q) {
        $qb->andWhere('c.nom LIKE :q OR c.prenom LIKE :q OR c.cin LIKE :q OR c.telephone LIKE :q')
           ->setParameter('q', '%'.$q.'%');
    }

    $clients = $paginator->paginate(
        $qb->getQuery(),
        $request->query->getInt('page', 1),
        10  // 10 clients par page
    );

    return $this->render('client/index.html.twig', [
        'clients' => $clients,
        'q' => $q,
    ]);
}

    #[Route('/new', name: 'app_client_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $client = new Client();
        $form = $this->createForm(ClientType::class, $client);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($client);
            $em->flush();
            $this->addFlash('success', 'Client ajouté avec succès.');
            return $this->redirectToRoute('app_client_index');
        }

        return $this->render('client/new.html.twig', ['form' => $form]);
    }

    #[Route('/{id}', name: 'app_client_show', methods: ['GET'])]
    public function show(Client $client): Response
    {
        return $this->render('client/show.html.twig', ['client' => $client]);
    }

    #[Route('/{id}/edit', name: 'app_client_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Client $client, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ClientType::class, $client);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Client modifié avec succès.');
            return $this->redirectToRoute('app_client_index');
        }

        return $this->render('client/edit.html.twig', [
            'form' => $form,
            'client' => $client,
        ]);
    }

    #[Route('/{id}', name: 'app_client_delete', methods: ['POST'])]
    public function delete(Request $request, Client $client, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$client->getId(), $request->request->get('_token'))) {
            if (count($client->getLocations()) > 0) {
                $this->addFlash('danger', 'Impossible de supprimer : ce client a des locations enregistrées.');
            } else {
                $em->remove($client);
                $em->flush();
                $this->addFlash('success', 'Client supprimé.');
            }
        }
        return $this->redirectToRoute('app_client_index');
    }
}