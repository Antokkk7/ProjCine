<?php

namespace App\Form;

use App\Entity\Acteur;
use App\Entity\Film;
use App\Entity\Genre;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FilmType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, ['label' => 'Titre'])
            ->add('synopsis', TextareaType::class, [
                'label' => 'Synopsis',
                'required' => false,
                'attr' => ['rows' => 4],
            ])
            ->add('realisateur', TextType::class, ['label' => 'Réalisateur', 'required' => false])
            ->add('dateSortie', DateType::class, [
                'label' => 'Date de sortie',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('affiche', UrlType::class, ['label' => 'Affiche (URL)', 'required' => false])
            ->add('genre', EntityType::class, [
                'class' => Genre::class,
                'choice_label' => 'nom',
                'label' => 'Genre',
            ])
            ->add('acteurs', EntityType::class, [
                'class' => Acteur::class,
                'choice_label' => fn (Acteur $a) => $a->getPrenom() . ' ' . $a->getNom(),
                'query_builder' => fn (EntityRepository $er) => $er->createQueryBuilder('a')->orderBy('a.nom', 'ASC'),
                'multiple' => true,
                'required' => false,
                'label' => 'Acteurs',
                'attr' => ['size' => 10],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Film::class]);
    }
}