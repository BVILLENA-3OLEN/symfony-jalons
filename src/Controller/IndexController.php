<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\JalonRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/', name: 'app_index')]
class IndexController extends AbstractController
{
    public function __invoke(
        Request $request,
        JalonRepository $jalonRepository
    ): Response {
        $jalons = $jalonRepository->findForIndex(excludeTermine: true);

        return $this->render(
            view: 'pages/index/index.html.twig',
            parameters: [
                'name' => $request->query->get('name'),
                'jalons' => $jalons,
            ],
        );
    }
}
