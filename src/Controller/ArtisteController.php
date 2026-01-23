<?php

namespace App\Controller;

use App\Entity\Artiste;
use App\Entity\Realisateur;
use App\Form\ArtisteForm;
use App\Entity\Clip;
use App\Entity\Proposition;
use App\Entity\Paiement;
use App\Repository\ArtisteRepository;
use App\Repository\RealisateurRepository;
use App\Repository\ClipRepository;
use App\Repository\PropositionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/artiste')]
class ArtisteController extends AbstractController
{
    #[Route('/', name: 'app_artiste_index', methods: ['GET'])]
    #[IsGranted('ROLE_ARTISTE')]
    public function index(ArtisteRepository $artisteRepo): Response
    {
        $artistes = $artisteRepo->findAll();
        return $this->render('artiste/index.html.twig', [
            'artistes' => $artistes
        ]);
    }


    #[Route('/profils-publics', name: 'app_artiste_profils_publics', methods: ['GET'])]
    public function consulterProfilsPublics(ArtisteRepository $artisteRepo): Response
    {
        $profils = $artisteRepo->findAll(); // filtre profils publics à ajouter si besoin
        return $this->render('artiste/profils_publics.html.twig', ['profils' => $profils]);
    }

    #[Route('/new', name: 'app_artiste_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ARTISTE')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $artiste = new Artiste();
        $form = $this->createForm(ArtisteForm::class, $artiste);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // **UPLOAD IMAGE MANUEL**
            $imageFile = $form->get('imagePath')->getData();
            if ($imageFile) {
                $uploadsDir = 'uploads/artistes/';
                if (!is_dir($this->getParameter('kernel.project_dir').'/public/'.$uploadsDir)) {
                    mkdir($this->getParameter('kernel.project_dir').'/public/'.$uploadsDir, 0775, true);
                }
                
                $newFilename = uniqid().'.'.$imageFile->guessExtension();
                $imageFile->move($this->getParameter('kernel.project_dir').'/public/'.$uploadsDir, $newFilename);
                $artiste->setImagePath($newFilename); // SEULEMENT le nom du fichier
            }

            $em->persist($artiste);
            $em->flush();

            return $this->redirectToRoute('app_artiste_index');
        }

        return $this->render('artiste/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/artiste/{id}', name: 'app_artiste_show', methods: ['GET'])]
    public function show(Artiste $artiste): Response
    {
        return $this->render('artiste/show.html.twig', [
            'artiste' => $artiste,
        ]);
    }
    #[Route('/artiste/{id}/edit', name: 'app_artiste_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Artiste $artiste, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ArtisteForm::class, $artiste);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Upload nouvelle image si fournie
            $imageFile = $form->get('imagePath')->getData();
            if ($imageFile) {
                // Supprime ancienne image si existe
                if ($artiste->getImagePath()) {
                    $oldFile = $this->getParameter('kernel.project_dir').'/public/uploads/artistes/'.$artiste->getImagePath();
                    if (file_exists($oldFile)) unlink($oldFile);
                }
                
                $uploadsDir = 'uploads/artistes/';
                if (!is_dir($this->getParameter('kernel.project_dir').'/public/'.$uploadsDir)) {
                    mkdir($this->getParameter('kernel.project_dir').'/public/'.$uploadsDir, 0775, true);
                }
                
                $newFilename = uniqid().'.'.$imageFile->guessExtension();
                $imageFile->move($this->getParameter('kernel.project_dir').'/public/'.$uploadsDir, $newFilename);
                $artiste->setImagePath($newFilename);
            }

            $em->flush();
            return $this->redirectToRoute('app_artiste_index');
        }

        return $this->render('artiste/edit.html.twig', [
            'artiste' => $artiste,
            'form' => $form->createView(),
        ]);
    }



    #[Route('/artiste/{id}', name: 'app_artiste_delete', methods: ['POST'])]
    public function delete(Request $request, Artiste $artiste, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$artiste->getId(), $request->request->get('_token'))) {
            $entityManager->remove($artiste);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_artiste_index');
    }



    #[Route('/clip/publier', name: 'app_artiste_publier_clip', methods: ['POST'])]
    #[IsGranted('ROLE_ARTISTE')]
    public function publierClip(Request $request, EntityManagerInterface $em): Response
    {
        /** @var Artiste $artiste */
        $artiste = $this->getUser()->getArtiste();

        $clip = new Clip();
        $clip->setTitre($request->request->get('titre'));
        $clip->setDescription($request->request->get('description'));
        $clip->setEtat('demande');  // état initial
        $clip->setArtiste($artiste);

        $em->persist($clip);
        $em->flush();

        return $this->redirectToRoute('app_artiste_index');
    }

    #[Route('/clips', name: 'app_artiste_consulter_clips', methods: ['GET'])]
    #[IsGranted('ROLE_ARTISTE')]
    public function consulterClips(ClipRepository $clipRepo): Response
    {
        /** @var Artiste $artiste */
        $artiste = $this->getUser()->getArtiste();
        $clips = $clipRepo->findBy(['artiste' => $artiste]);

        return $this->render('artiste/clips.html.twig', ['clips' => $clips]);
    }

    #[Route('/clip/{id}/selectionner-realisateur/{realisateurId}', name: 'app_artiste_selectionner_realisateur', methods: ['POST'])]
    #[IsGranted('ROLE_ARTISTE')]
    public function selectionnerRealisateur(int $id, int $realisateurId, ClipRepository $clipRepo, RealisateurRepository $realisateurRepo, EntityManagerInterface $em): Response
    {
        $clip = $clipRepo->find($id);
        $realisateur = $realisateurRepo->find($realisateurId);

        if (!$clip || !$realisateur) {
            throw $this->createNotFoundException('Clip ou Réalisateur introuvable');
        }

        $clip->setRealisateur($realisateur);
        $clip->setEtat('selectionne');

        $em->flush();

        return $this->json(['success' => true]);
    }

    #[Route('/clip/{id}/propositions', name: 'app_artiste_recevoir_propositions', methods: ['GET'])]
    #[IsGranted('ROLE_ARTISTE')]
    public function recevoirPropositions(int $id, ClipRepository $clipRepo): Response
    {
        $clip = $clipRepo->find($id);

        if(!$clip){
            throw $this->createNotFoundException('Clip introuvable');
        }

        $propositions = $clip->getPropositions(); // suppose relation OneToMany Clip->Propositions

        return $this->render('artiste/propositions.html.twig', [
            'clip' => $clip,
            'propositions' => $propositions,
        ]);
    }

    #[Route('/proposition/{id}/payer', name: 'app_artiste_payer_prestation', methods: ['POST'])]
    #[IsGranted('ROLE_ARTISTE')]
    public function payerPrestation(int $id, PropositionRepository $propositionRepo, EntityManagerInterface $em): Response
    {
        $proposition = $propositionRepo->find($id);

        if(!$proposition){
            throw $this->createNotFoundException('Proposition introuvable');
        }

        $paiement = new Paiement();
        $paiement->setMontant($proposition->getMontant());
        $paiement->setDate(new \DateTime());
        $paiement->setProposition($proposition);

        $em->persist($paiement);

        $proposition->setEtat('payee');

        $em->flush();

        return $this->json(['success' => true]);
    }

    #[Route('/realisateurs', name: 'app_artiste_rechercher_realisateurs', methods: ['GET'])]
    public function rechercherRealisateurs(RealisateurRepository $repo): Response
    {
        $realisateurs = $repo->findAll();
        return $this->render('artiste/realisateurs.html.twig', ['realisateurs' => $realisateurs]);
    }

    #[Route('/realiste/{id}/noter', name: 'app_artiste_noter_realisateur', methods: ['POST'])]
    #[IsGranted('ROLE_ARTISTE')]
    public function noterRealisateur(Request $request, Realisateur $realisateur, EntityManagerInterface $em): Response
    {
        $note = $request->request->get('note');

        // À implémenter : ajouter la note au réalisateur, ex via une entité NoteRealisateur

        return $this->json(['success' => true]);
    }
}
