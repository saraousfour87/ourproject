<?php

namespace App\Form;

use App\Entity\Patient;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Length;

class PatientType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'mapped' => false,
                'constraints' => [new NotBlank(['message' => 'Le nom est obligatoire.'])]
            ])
            ->add('prenom', TextType::class, [
                'mapped' => false,
                'constraints' => [new NotBlank(['message' => 'Le prénom est obligatoire.'])]
            ])
            ->add('email', EmailType::class, [
                'mapped' => false,
                'constraints' => [new NotBlank(['message' => 'Email obligatoire.'])]
            ])
            ->add('password', PasswordType::class, [
                'mapped' => false,
                'constraints' => [
                    new NotBlank(['message' => 'Mot de passe obligatoire.']),
                    new Length(['min' => 6, 'minMessage' => 'Minimum 6 caractères.'])
                ]
            ])
            ->add('numeroDossier', TextType::class, [
                'constraints' => [new NotBlank(['message' => 'Numéro de dossier obligatoire.'])]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Patient::class,
        ]);
    }
}
