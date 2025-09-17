<?php

namespace App\Controller;

use App\Entity\Clip;
use App\Form\ClipForm;
use App\Repository\ClipRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/clip')]
final class ClipController extends AbstractController
{
    #[Route(name: 'app_clip_index', methods: ['GET'])]
    public function index(ClipRepository $clipRepository): Response
    {
        return $this->render('clip/index.html.twig', [
            'clips' => $clipRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_clip_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $clip = new Clip();
        $form = $this->createForm(ClipForm::class, $clip);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($clip);
            $entityManager->flush();

            return $this->redirectToRoute('app_clip_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('clip/new.html.twig', [
            'clip' => $clip,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_clip_show', methods: ['GET'])]
    public function show(Clip $clip): Response
    {
        return $this->render('clip/show.html.twig', [
            'clip' => $clip,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_clip_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Clip $clip, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ClipForm::class, $clip);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_clip_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('clip/edit.html.twig', [
            'clip' => $clip,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_clip_delete', methods: ['POST'])]
    public function delete(Request $request, Clip $clip, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$clip->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($clip);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_clip_index', [], Response::HTTP_SEE_OTHER);
    }
}
