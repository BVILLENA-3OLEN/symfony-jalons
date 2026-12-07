<?php

declare(strict_types=1);

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;

class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', options: [
                'label' => 'Objet de votre message',
            ])
            ->add('email', type: EmailType::class, options: [
                'label' => 'Adresse mail pour vous recontacter',
            ])
            ->add('message', type: TextareaType::class, options: [
                'label' => 'Contenu de votre message',
            ])
            ->add('envoyer', SubmitType::class, [
                'label' => 'Envoyer message',
            ]);
    }
}
