<?php

declare(strict_types=1);

namespace App\Form\Type;

use App\Entity\Enum\JalonStatutEnum;
use App\Entity\Jalon;
use App\Entity\TypeJalon;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class JalonType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', options: [
                'attr' => [
                    'maxlength' => 100,
                ],
                'constraints' => [
                    new NotBlank(),
                    new Length(max: 100),
                ],
            ])
            ->add('date', type: DateType::class)
            ->add('heure_debut', type: TimeType::class, options: [
                'required' => false,
            ])
            ->add('date_fin', type: DateType::class, options: [
                'required' => false,
            ])
            ->add('heure_fin', type: TimeType::class, options: [
                'required' => false,
            ])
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

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefault('data_class', Jalon::class);
    }
}
