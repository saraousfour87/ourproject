<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Medecin;
use App\Entity\Disponibilite;
use App\Form\MedecinType;
use App\Form\DisponibiliteType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class MedecinController extends AbstractController
{
    // =======================================
    // Page d'accueil du médecin
    // =======================================
    #[Route('/medecin', name: 'medecin_index')]
    public function index(EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_MEDECIN');

        // Récupérer l'utilisateur connecté
        $user = $this->getUser();

        // Vérifier qu'il est bien un médecin
        $medecin = $em->getRepository(Medecin::class)->findOneBy(['relation' => $user]);

        if (!$medecin) {
            $this->addFlash('danger', 'Médecin non trouvé.');
            return $this->redirectToRoute('app_home');
        }

        $disponibilites = $medecin->getDisponibilites();

        return $this->render('medecin/index.html.twig', [
            'medecin' => $medecin,
            'disponibilites' => $disponibilites,
        ]);
    }

    // =======================================
    // Inscription médecin
    // =======================================
    #[Route('/register/medecin', name: 'register_medecin')]
    public function register(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher
    ): Response {
        $user = new User();
        $medecin = new Medecin();

        // Lier Medecin -> User
        $medecin->setRelation($user);

        $form = $this->createForm(MedecinType::class, $medecin);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                // ===== USER =====
                $user->setNom($form->get('nom')->getData());
                $user->setPrenom($form->get('prenom')->getData());
                $user->setEmail($form->get('email')->getData());
                $user->setRoles(['ROLE_MEDECIN']);

                $hashedPassword = $hasher->hashPassword(
                    $user,
                    $form->get('password')->getData()
                );
                $user->setPassword($hashedPassword);

                // ===== SAVE =====
                $em->persist($user);
                $em->persist($medecin);
                $em->flush();

                $this->addFlash('success', 'Inscription réussie ! Connectez-vous.');
                return $this->redirectToRoute('app_login');

            } catch (\Exception $e) {
                $this->addFlash('danger', 'Cet email est déjà utilisé.');
            }
        }

        return $this->render('medecin/register.html.twig', [
            'form' => $form->createView()
        ]);
    }

    // =======================================
    // Ajouter une nouvelle disponibilité
    // =======================================
    #[Route('/medecin/disponibilite/new', name: 'medecin_new_date')]
    public function newDisponibilite(
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_MEDECIN');

        $disponibilite = new Disponibilite();

        $form = $this->createForm(DisponibiliteType::class, $disponibilite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Récupérer le médecin connecté
            $user = $this->getUser();
            $medecin = $em->getRepository(Medecin::class)->findOneBy(['relation' => $user]);

            if (!$medecin) {
                $this->addFlash('danger', 'Médecin non trouvé.');
                return $this->redirectToRoute('medecin_index');
            }

            // Associer la disponibilité au médecin connecté
            $disponibilite->setMedecin($medecin);

            // Par défaut, la date n'est pas réservée
            $disponibilite->setEstReserve(false);

            $em->persist($disponibilite);
            $em->flush();

            $this->addFlash('success', 'Nouvelle disponibilité ajoutée !');

            return $this->redirectToRoute('medecin_liste_disponibilite');
        }

        return $this->render('medecin/newDate.html.twig', [
            'form' => $form->createView()
        ]);
    }

      #[Route('/medecin/disponibilite/liste', name: 'medecin_liste_disponibilite')]
    public function listeDisponibilite(
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_MEDECIN');

       $user = $this->getUser();
        $medecin = $em->getRepository(Medecin::class)->findOneBy(['relation' => $user]);

        if (!$medecin) {
            $this->addFlash('danger', 'Médecin non trouvé.');
            return $this->redirectToRoute('app_home');
        }

        $disponibilites = $medecin->getDisponibilites();

        return $this->render('medecin/listeDisponibilite.html.twig', [
            'disponibilites' => $disponibilites,
        ]);



}
}
