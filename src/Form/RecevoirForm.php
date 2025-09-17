<?php

namespace App\Form;

use App\Entity\Artiste;
use App\Entity\Proposition;
use App\Entity\Recevoir;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RecevoirForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Id_Artiste', EntityType::class, [
                'class' => Artiste::class,
                'choice_label' => 'id',
            ])
            ->add('Id_Proposition', EntityType::class, [
                'class' => Proposition::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Recevoir::class,
        ]);
    }
}
