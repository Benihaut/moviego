<?php

namespace App\Controller;

use App\Entity\Artiste;
use App\Entity\Realisateur;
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
    public function index(): Response
    {
        return $this->render('artiste/index.html.twig');
    }

    #[Route('/profils-publics', name: 'app_artiste_profils_publics', methods: ['GET'])]
    public function consulterProfilsPublics(ArtisteRepository $artisteRepo): Response
    {
        $profils = $artisteRepo->findAll(); // filtre profils publics à ajouter si besoin
        return $this->render('artiste/profils_publics.html.twig', ['profils' => $profils]);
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
