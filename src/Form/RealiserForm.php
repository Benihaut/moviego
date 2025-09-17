<?php

namespace App\Form;

use App\Entity\Clip;
use App\Entity\Realisateur;
use App\Entity\Realiser;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RealiserForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Id_Realisateur', EntityType::class, [
                'class' => Realisateur::class,
                'choice_label' => 'id',
            ])
            ->add('Id_Clip', EntityType::class, [
                'class' => Clip::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Realiser::class,
        ]);
    }
}
