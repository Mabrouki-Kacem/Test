<?php

namespace App\Controller;

use App\Entity\UsineKacemMabrouki;
use App\Form\UsineKacemMabroukiType;
use App\Repository\UsineKacemMabroukiRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/usine/kacem/mabrouki')]
final class UsineKacemMabroukiController extends AbstractController
{
    #[Route(name: 'app_usine_kacem_mabrouki_index', methods: ['GET'])]
    public function index(UsineKacemMabroukiRepository $usineKacemMabroukiRepository): Response
    {
        return $this->render('usine_kacem_mabrouki/index.html.twig', [
            'usine_kacem_mabroukis' => $usineKacemMabroukiRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_usine_kacem_mabrouki_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $usineKacemMabrouki = new UsineKacemMabrouki();
        $form = $this->createForm(UsineKacemMabroukiType::class, $usineKacemMabrouki);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($usineKacemMabrouki);
            $entityManager->flush();

            return $this->redirectToRoute('app_usine_kacem_mabrouki_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('usine_kacem_mabrouki/new.html.twig', [
            'usine_kacem_mabrouki' => $usineKacemMabrouki,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_usine_kacem_mabrouki_show', methods: ['GET'])]
    public function show(UsineKacemMabrouki $usineKacemMabrouki): Response
    {
        return $this->render('usine_kacem_mabrouki/show.html.twig', [
            'usine_kacem_mabrouki' => $usineKacemMabrouki,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_usine_kacem_mabrouki_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, UsineKacemMabrouki $usineKacemMabrouki, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(UsineKacemMabroukiType::class, $usineKacemMabrouki);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_usine_kacem_mabrouki_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('usine_kacem_mabrouki/edit.html.twig', [
            'usine_kacem_mabrouki' => $usineKacemMabrouki,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_usine_kacem_mabrouki_delete', methods: ['POST'])]
    public function delete(Request $request, UsineKacemMabrouki $usineKacemMabrouki, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$usineKacemMabrouki->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($usineKacemMabrouki);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_usine_kacem_mabrouki_index', [], Response::HTTP_SEE_OTHER);
    }
}
