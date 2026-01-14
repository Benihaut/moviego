<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class RegistrationForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('prenom')
            ->add('pseudonyme')
            ->add('telephone')
            ->add('ville')
            ->add('email', EmailType::class)
            ->add('roles', ChoiceType::class, [
                        'choices'  => [
                    'Artiste' => 'ROLE_ARTISTE',
                    'Réalisateur' => 'ROLE_REALISATEUR',
                ],
                'multiple' => true,
                'expanded' => true, // cases à cocher, sinon false pour liste multiple
                'label' => 'Profil',
            ])
            ->add('plainPassword', PasswordType::class, [
                'mapped' => false, // ce champ n’est pas une propriété de l’entité Utilisateur
                'attr' => ['autocomplete' => 'new-password'],
                'constraints' => [
                    new NotBlank(message: 'Veuillez entrer un mot de passe'),
                    new Length(
                        min: 6,
                        minMessage: 'Votre mot de passe doit contenir au moins {{ limit }} caractères',
                        max: 4096,
                    ),
                ],
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'mapped' => false,
                'constraints' => [
                    new IsTrue(message: 'Vous devez accepter les termes.'),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
            'csrf_protection' => true,  // Active explicitement (défaut)
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'register_user',  // ID unique pour ce formulaire
    
        ]);
    }
}
