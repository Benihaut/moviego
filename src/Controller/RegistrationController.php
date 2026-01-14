<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Entity\Artiste; 
use App\Entity\Realisateur;
use App\Form\RegistrationForm;
use App\Security\EmailVerifier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\Address;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;
use Symfony\Bundle\SecurityBundle\Security;

class RegistrationController extends AbstractController
{
    private EmailVerifier $emailVerifier;

    public function __construct(EmailVerifier $emailVerifier)
    {
        $this->emailVerifier = $emailVerifier;
    }

    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager, Security $security): Response
    {
        $user = new Utilisateur();

        $session = $request->getSession();
        dump('Session started?', $session->isStarted());

        $form = $this->createForm(RegistrationForm::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && !$form->isValid()) {
            foreach ($form->getErrors(true) as $error) {
                dump($error->getOrigin()->getName(), $error->getMessage());
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            // Hashage du mot de passe
            $hashedPassword = $userPasswordHasher->hashPassword(
                $user,
                $form->get('plainPassword')->getData()
            );
            $user->setPassword($hashedPassword);
            $user->setIsVerified(false);

                        // Attribue plusieurs rôles à l'utilisateur
            $user->setRoles(['ROLE_USER', 'ROLE_ARTISTE', 'ROLE_REALISATEUR']);

        if (in_array('ROLE_ARTISTE', $user->getRoles())) {
            $artiste = new Artiste();
            $artiste->setUtilisateur($user); // Liaison bidirectionnelle à gérer dans Entités
            $entityManager->persist($artiste);
        }

            // ← AJOUTEZ CETTE PARTIE POUR LE REALISATEUR
        if (in_array('ROLE_REALISATEUR', $user->getRoles())) {
            $realisateur = new Realisateur();
            $realisateur->setUtilisateur($user); // Même liaison que pour Artiste
            $entityManager->persist($realisateur);
        }



            $entityManager->persist($user);
            $entityManager->flush();

            // Connexion automatique après inscription
            $security->login($user);

            // Envoi du mail de confirmation d'adresse email
            $this->emailVerifier->sendEmailConfirmation(
                'app_verify_email',
                $user,
                (new TemplatedEmail())
                    ->from(new Address('ulrich.parfait@gmail.com', 'Moviego'))
                    ->to($user->getEmail())
                    ->subject('Merci de confirmer votre adresse email')
                    ->htmlTemplate('registration/confirmation_email.html.twig')
            );

            return $this->redirectToRoute('app_home');
        }

        if ($form->isSubmitted()) {
            $this->addFlash('info', 'Form submitted');
            if (!$form->isValid()) {
                $this->addFlash('error', 'Form invalid');
            }
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }

    #[Route('/verify/email', name: 'app_verify_email')]
    public function verifyUserEmail(Request $request, TranslatorInterface $translator): Response
    {
        $this->denyAccessUnlessGranted('PUBLIC_ACCESS');

        try {
            /** @var Utilisateur $user */
            $user = $this->getUser();
            $this->emailVerifier->handleEmailConfirmation($request, $user);
        } catch (VerifyEmailExceptionInterface $exception) {
            $this->addFlash('verify_email_error', $translator->trans($exception->getReason(), [], 'VerifyEmailBundle'));
            return $this->redirectToRoute('app_register');
        }

        $this->addFlash('success', 'Votre adresse email a bien été confirmée.');

        return $this->redirectToRoute('app_home');
    }
}
