<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Voiture;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class VoitureType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('marque', TextType::class, [
                'label' => 'Marque',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: Dacia, Renault, Peugeot...'],
            ])
            ->add('modele', TextType::class, [
                'label' => 'Modèle',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: Logan, Clio, 208...'],
            ])
            ->add('immatriculation', TextType::class, [
                'label' => 'Immatriculation',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: 12345-A-1'],
            ])
            ->add('annee', IntegerType::class, [
                'label' => 'Année',
                'attr' => ['class' => 'form-control', 'placeholder' => '2022'],
            ])
            ->add('couleur', TextType::class, [
                'label' => 'Couleur',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: Blanc, Gris...'],
            ])
            ->add('carburant', ChoiceType::class, [
                'label' => 'Carburant',
                'choices' => [
                    'Essence' => 'Essence',
                    'Diesel' => 'Diesel',
                    'Hybride' => 'Hybride',
                    'Électrique' => 'Électrique',
                ],
                'attr' => ['class' => 'form-select'],
            ])
            ->add('transmission', ChoiceType::class, [
                'label' => 'Transmission',
                'choices' => [
                    'Manuelle' => 'Manuelle',
                    'Automatique' => 'Automatique',
                ],
                'attr' => ['class' => 'form-select'],
            ])
            ->add('nombrePlaces', IntegerType::class, [
                'label' => 'Nombre de places',
                'attr' => ['class' => 'form-control', 'placeholder' => '5'],
            ])
            ->add('kilometrage', IntegerType::class, [
                'label' => 'Kilométrage (km)',
                'attr' => ['class' => 'form-control', 'placeholder' => '45000'],
            ])
            ->add('prixParJour', NumberType::class, [
                'label' => 'Prix par jour (MAD)',
                'attr' => ['class' => 'form-control', 'placeholder' => '300'],
            ])
            ->add('statut', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Disponible' => 'Disponible',
                    'Louée' => 'Louée',
                    'Maintenance' => 'Maintenance',
                ],
                'attr' => ['class' => 'form-select'],
            ])
            ->add('categorie', EntityType::class, [
                'class' => Categorie::class,
                'choice_label' => 'nom',
                'label' => 'Catégorie',
                'placeholder' => '-- Choisir une catégorie --',
                'attr' => ['class' => 'form-select'],
            ])
            ->add('photoFile', FileType::class, [
                'label' => 'Photo du véhicule',
                'mapped' => false,
                'required' => false,
                'attr' => ['class' => 'form-control', 'accept' => 'image/*'],
                'constraints' => [
                    new File([
                        'maxSize' => '4M',
                        'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp'],
                        'mimeTypesMessage' => 'Veuillez charger une image valide (JPG, PNG, WEBP).',
                    ]),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Voiture::class]);
    }
}