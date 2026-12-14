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

#[Route(path: '/', name: 'app_index')]
class IndexController extends AbstractController
{
    public function __invoke(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $jalon = new Jalon();
        $jalonForm = $this->createForm(
            type: JalonType::class,
            data: $jalon
        );

        if ($request->getMethod() === Request::METHOD_POST) {
            $jalonForm->handleRequest($request);

            $entityManager->persist($jalon);
            $entityManager->flush();
        }

        return $this->render(
            view: 'pages/index/index.html.twig',
            parameters: [
                'name' => $request->query->get('name'),
                'jalon_form' => $jalonForm,
            ],
        );
    }
}
