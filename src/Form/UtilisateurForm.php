<?php

namespace App\Form;

use App\Entity\Artiste;
use App\Entity\Realisateur;
use App\Entity\Utilisateur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UtilisateurForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('prenom')
            ->add('email')
            ->add('pseudonyme')
            ->add('telephone')
            ->add('role')
            ->add('ville')
            ->add('motdepasse')
            ->add('realisateur', EntityType::class, [
                'class' => Realisateur::class,
                'choice_label' => 'id',
            ])
            ->add('bio', EntityType::class, [
                'class' => Artiste::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}
