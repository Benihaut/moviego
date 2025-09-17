<?php

namespace App\Controller;

use App\Entity\Recevoir;
use App\Form\RecevoirForm;
use App\Repository\RecevoirRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/recevoir')]
final class RecevoirController extends AbstractController
{
    #[Route(name: 'app_recevoir_index', methods: ['GET'])]
    public function index(RecevoirRepository $recevoirRepository): Response
    {
        return $this->render('recevoir/index.html.twig', [
            'recevoirs' => $recevoirRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_recevoir_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $recevoir = new Recevoir();
        $form = $this->createForm(RecevoirForm::class, $recevoir);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($recevoir);
            $entityManager->flush();

            return $this->redirectToRoute('app_recevoir_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('recevoir/new.html.twig', [
            'recevoir' => $recevoir,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_recevoir_show', methods: ['GET'])]
    public function show(Recevoir $recevoir): Response
    {
        return $this->render('recevoir/show.html.twig', [
            'recevoir' => $recevoir,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_recevoir_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Recevoir $recevoir, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(RecevoirForm::class, $recevoir);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_recevoir_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('recevoir/edit.html.twig', [
            'recevoir' => $recevoir,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_recevoir_delete', methods: ['POST'])]
    public function delete(Request $request, Recevoir $recevoir, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$recevoir->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($recevoir);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_recevoir_index', [], Response::HTTP_SEE_OTHER);
    }
}
