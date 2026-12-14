<?php

declare(strict_types=1);

namespace App\Form\Type;

use App\Entity\Enum\JalonStatutEnum;
use App\Entity\TypeJalon;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;

class JalonType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('date', type: DateType::class)
            ->add('description', type: TextareaType::class)
            ->add('statut', type: EnumType::class, options: [
                'class' => JalonStatutEnum::class,
            ])
            ->add('typeJalon', type: EntityType::class, options: [
                'class' => TypeJalon::class,
                'choice_label' => 'nom',
                'choice_value' => 'id',
            ])
            ->add('submit', type: SubmitType::class)
        ;
    }
}
