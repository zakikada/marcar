<?php

namespace App\Form;

use App\Entity\Client;
use App\Entity\Location;
use App\Entity\Voiture;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LocationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('voiture', EntityType::class, [
                'class' => Voiture::class,
                'choice_label' => fn(Voiture $v) => sprintf('%s %s (%s) — %s MAD/j', $v->getMarque(), $v->getModele(), $v->getImmatriculation(), $v->getPrixParJour()),
                'label' => 'Voiture',
                'placeholder' => '-- Choisir une voiture --',
                'attr' => ['class' => 'form-select'],
                // On ne propose pas les voitures en maintenance
                'query_builder' => fn(EntityRepository $er) => $er->createQueryBuilder('v')
                    ->where('v.statut != :m')->setParameter('m', 'Maintenance')
                    ->orderBy('v.marque', 'ASC'),
            ])
            ->add('client', EntityType::class, [
                'class' => Client::class,
                'choice_label' => fn(Client $c) => sprintf('%s %s (%s)', $c->getPrenom(), $c->getNom(), $c->getCin()),
                'label' => 'Client',
                'placeholder' => '-- Choisir un client --',
                'attr' => ['class' => 'form-select'],
            ])
            ->add('dateDebut', DateType::class, [
                'label' => 'Date de début',
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('dateFin', DateType::class, [
                'label' => 'Date de fin',
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('lieuPriseEnCharge', TextType::class, [
                'label' => 'Lieu de prise en charge',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: Agence Berkane'],
            ])
            ->add('lieuRetour', TextType::class, [
                'label' => 'Lieu de retour',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: Agence Berkane'],
            ])
            ->add('caution', NumberType::class, [
                'label' => 'Caution (MAD)',
                'attr' => ['class' => 'form-control', 'placeholder' => '3000'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Location::class]);
    }
}