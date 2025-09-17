<?php

namespace App\Controller;

use App\Entity\Demander;
use App\Form\DemanderForm;
use App\Repository\DemanderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/demander')]
final class DemanderController extends AbstractController
{
    #[Route(name: 'app_demander_index', methods: ['GET'])]
    public function index(DemanderRepository $demanderRepository): Response
    {
        return $this->render('demander/index.html.twig', [
            'demanders' => $demanderRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_demander_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $demander = new Demander();
        $form = $this->createForm(DemanderForm::class, $demander);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($demander);
            $entityManager->flush();

            return $this->redirectToRoute('app_demander_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('demander/new.html.twig', [
            'demander' => $demander,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_demander_show', methods: ['GET'])]
    public function show(Demander $demander): Response
    {
        return $this->render('demander/show.html.twig', [
            'demander' => $demander,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_demander_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Demander $demander, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(DemanderForm::class, $demander);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_demander_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('demander/edit.html.twig', [
            'demander' => $demander,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_demander_delete', methods: ['POST'])]
    public function delete(Request $request, Demander $demander, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$demander->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($demander);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_demander_index', [], Response::HTTP_SEE_OTHER);
    }
}
