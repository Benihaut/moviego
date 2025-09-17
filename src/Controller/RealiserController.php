<?php

namespace App\Controller;

use App\Entity\Realiser;
use App\Form\RealiserForm;
use App\Repository\RealiserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/realiser')]
final class RealiserController extends AbstractController
{
    #[Route(name: 'app_realiser_index', methods: ['GET'])]
    public function index(RealiserRepository $realiserRepository): Response
    {
        return $this->render('realiser/index.html.twig', [
            'realisers' => $realiserRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_realiser_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $realiser = new Realiser();
        $form = $this->createForm(RealiserForm::class, $realiser);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($realiser);
            $entityManager->flush();

            return $this->redirectToRoute('app_realiser_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('realiser/new.html.twig', [
            'realiser' => $realiser,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_realiser_show', methods: ['GET'])]
    public function show(Realiser $realiser): Response
    {
        return $this->render('realiser/show.html.twig', [
            'realiser' => $realiser,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_realiser_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Realiser $realiser, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(RealiserForm::class, $realiser);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_realiser_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('realiser/edit.html.twig', [
            'realiser' => $realiser,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_realiser_delete', methods: ['POST'])]
    public function delete(Request $request, Realiser $realiser, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$realiser->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($realiser);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_realiser_index', [], Response::HTTP_SEE_OTHER);
    }
}
