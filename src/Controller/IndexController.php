<?php

declare(strict_types=1);

namespace App\Controller;

use App\Form\Type\ContactType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/', name: 'app_index')]
class IndexController extends AbstractController
{
    public function __invoke(Request $request): Response
    {
        $contactForm = $this->createForm(type: ContactType::class);

        return $this->render(
            view: 'pages/index/index.html.twig',
            parameters: [
                'name' => $request->query->get('name'),
                'contact_form' => $contactForm,
            ],
        );
    }
}
