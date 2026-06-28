<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Patient;
use App\Form\PatientType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class PatientController extends AbstractController
{
    #[Route('/patient', name: 'patient_index')]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_PATIENT');

        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('patient/index.html.twig', [
            'nom' => $user->getNom(),
            'prenom' => $user->getPrenom(),
        ]);
    }

    #[Route('/register/patient', name: 'register_patient')]
    public function register(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher
    ): Response {
        $user = new User();
        $patient = new Patient();
        $patient->setRelationP($user);

        $form = $this->createForm(PatientType::class, $patient);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setNom($form->get('nom')->getData());
            $user->setPrenom($form->get('prenom')->getData());
            $user->setEmail($form->get('email')->getData());
            $user->setRoles(['ROLE_PATIENT']);

            $hashedPassword = $hasher->hashPassword(
                $user,
                $form->get('password')->getData()
            );
            $user->setPassword($hashedPassword);

            try {
                $em->persist($user);
                $em->persist($patient);
                $em->flush();

                return $this->redirectToRoute('app_login');
            } catch (\Exception) {
                $this->addFlash('danger', 'Cet email est déjà utilisé.');
            }
        }

        return $this->render('patient/register.html.twig', [
            'form' => $form->createView()
        ]);
    }

    
}
