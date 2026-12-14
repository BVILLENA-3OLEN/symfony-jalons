<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Jalon;
use App\Form\Type\JalonType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/test')]
class TestController extends AbstractController
{
    public function __invoke(Request $request, EntityManagerInterface $entityManager): Response
    {
        $jalon = new Jalon();
        $formJalon = $this->createForm(JalonType::class, data: $jalon);

        if ($request->isMethod(Request::METHOD_POST)) {
            $formJalon->handleRequest($request);

            if ($formJalon->isSubmitted() && $formJalon->isValid()) {
                $entityManager->persist($jalon);
                $entityManager->flush();
            }
        }

        return $this->render('test.html.twig', parameters: [
            'form_jalon' => $formJalon,
        ]);
    }
}
