<?php

namespace App\Form;

use App\Entity\Realisateur;
use App\Entity\Utilisateur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;

class RealisateurForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('bio')
            ->add('url')
            ->add('Utilisateur', EntityType::class, [
                'class' => Utilisateur::class,
                'choice_label' => 'id',
            ])
                        ->add('imagePath', FileType::class, [
                'label' => 'Image',
                'mapped' => false,  // Géré manuellement dans contrôleur
                'required' => false,
            ])
            ->add('audioPath', FileType::class, [
                'label' => 'Audio',
                'mapped' => false,
                'required' => false,
            ])
            ->add('videoPath', FileType::class, [
                'label' => 'Vidéo',
                'mapped' => false,
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Realisateur::class,
        ]);
    }
}
