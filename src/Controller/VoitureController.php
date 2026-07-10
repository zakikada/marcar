<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Form\VoitureType;
use App\Repository\VoitureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Knp\Component\Pager\PaginatorInterface;

#[Route('/voitures')]
class VoitureController extends AbstractController
{
   #[Route('/', name: 'app_voiture_index', methods: ['GET'])]
public function index(Request $request, VoitureRepository $repo, PaginatorInterface $paginator): Response
{
    $statut = $request->query->get('statut');
    $q = $request->query->get('q');

    $qb = $repo->createQueryBuilder('v')
        ->leftJoin('v.categorie', 'c')->addSelect('c')
        ->orderBy('v.id', 'DESC');

    if ($statut) {
        $qb->andWhere('v.statut = :statut')->setParameter('statut', $statut);
    }
    if ($q) {
        $qb->andWhere('v.marque LIKE :q OR v.modele LIKE :q OR v.immatriculation LIKE :q')
           ->setParameter('q', '%'.$q.'%');
    }

    $voitures = $paginator->paginate(
        $qb->getQuery(),
        $request->query->getInt('page', 1),
        9  // 9 voitures par page (3x3)
    );

    return $this->render('voiture/index.html.twig', [
        'voitures' => $voitures,
        'statut' => $statut,
        'q' => $q,
    ]);
}

    #[Route('/new', name: 'app_voiture_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $voiture = new Voiture();
        $form = $this->createForm(VoitureType::class, $voiture);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handlePhoto($form, $voiture, $slugger);
            $em->persist($voiture);
            $em->flush();
            $this->addFlash('success', 'Voiture ajoutée avec succès.');
            return $this->redirectToRoute('app_voiture_index');
        }

        return $this->render('voiture/new.html.twig', ['form' => $form]);
    }

    #[Route('/{id}', name: 'app_voiture_show', methods: ['GET'])]
    public function show(Voiture $voiture): Response
    {
        return $this->render('voiture/show.html.twig', ['voiture' => $voiture]);
    }

    #[Route('/{id}/edit', name: 'app_voiture_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Voiture $voiture, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(VoitureType::class, $voiture);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handlePhoto($form, $voiture, $slugger);
            $em->flush();
            $this->addFlash('success', 'Voiture modifiée avec succès.');
            return $this->redirectToRoute('app_voiture_index');
        }

        return $this->render('voiture/edit.html.twig', [
            'form' => $form,
            'voiture' => $voiture,
        ]);
    }

    #[Route('/{id}', name: 'app_voiture_delete', methods: ['POST'])]
    public function delete(Request $request, Voiture $voiture, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$voiture->getId(), $request->request->get('_token'))) {
            // supprime le fichier photo si présent
            if ($voiture->getPhoto()) {
                $file = $this->getParameter('voitures_directory').'/'.$voiture->getPhoto();
                if (file_exists($file)) { @unlink($file); }
            }
            $em->remove($voiture);
            $em->flush();
            $this->addFlash('success', 'Voiture supprimée.');
        }
        return $this->redirectToRoute('app_voiture_index');
    }

    /** Gère l'upload de la photo (factorisé pour new + edit) */
    private function handlePhoto($form, Voiture $voiture, SluggerInterface $slugger): void
    {
        /** @var UploadedFile $photoFile */
        $photoFile = $form->get('photoFile')->getData();
        if ($photoFile) {
            $originalFilename = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);
            $safeFilename = $slugger->slug($originalFilename);
            $newFilename = $safeFilename.'-'.uniqid().'.'.$photoFile->guessExtension();

            try {
                $photoFile->move($this->getParameter('voitures_directory'), $newFilename);
                // supprime l'ancienne photo si elle existe
                if ($voiture->getPhoto()) {
                    $old = $this->getParameter('voitures_directory').'/'.$voiture->getPhoto();
                    if (file_exists($old)) { @unlink($old); }
                }
                $voiture->setPhoto($newFilename);
            } catch (FileException $e) {
                $this->addFlash('danger', "Erreur lors de l'upload de la photo.");
            }
        }
    }
}