<?php

namespace App\Form;

use App\Entity\Medecin;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Length;

class MedecinType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder

            // ===== NOM =====
            ->add('nom', TextType::class, [
                'mapped' => false,
                'constraints' => [
                    new NotBlank(['message' => 'Le nom est obligatoire']),
                ],
            ])

            // ===== PRENOM =====
            ->add('prenom', TextType::class, [
                'mapped' => false,
                'constraints' => [
                    new NotBlank(['message' => 'Le prénom est obligatoire']),
                ],
            ])

            // ===== EMAIL =====
            ->add('email', EmailType::class, [
                'mapped' => false,
                'constraints' => [
                    new NotBlank(['message' => 'Email obligatoire']),
                ],
            ])

            // ===== PASSWORD =====
            ->add('password', PasswordType::class, [
                'mapped' => false,
                'constraints' => [
                    new NotBlank(['message' => 'Mot de passe obligatoire']),
                    new Length([
                        'min' => 6,
                        'minMessage' => 'Minimum 6 caractères',
                    ]),
                ],
            ])

            // ===== SPECIALITE (SELECT) =====
            ->add('specialite', ChoiceType::class, [
                'choices' => [
                    'Cardiologue' => 'Cardiologue',
                    'Dermatologue' => 'Dermatologue',
                    'Dentiste' => 'Dentiste',
                    'Ophtalmologue' => 'Ophtalmologue',
                ],
                'placeholder' => 'Choisir une spécialité',
                'constraints' => [
                    new NotBlank(['message' => 'La spécialité est obligatoire']),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Medecin::class,
        ]);
    }
}
