<?php

namespace App\DataFixtures;

use App\Entity\Acteur;
use App\Entity\Film;
use App\Entity\Genre;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        $listeGenres = [
            'Action' => 'Films avec beaucoup d action.',
            'Thriller' => 'Films à suspense.',
            'Romance' => 'Films d amour.',
            'Comédie' => 'Films droles.',
            'Science-fiction' => 'Récits basés sur des avancées scientifiques ou le futur.',
        ];
        $genres = [];
        foreach ($listeGenres as $nom => $description) {
            $genre = new Genre();
            $genre->setNom($nom)->setDescription($description);
            $manager->persist($genre);
            $genres[] = $genre;
        }

        // 50 acteurs
        $acteurs = [];
        for ($i = 0; $i < 50; $i++) {
            $sexe = $faker->randomElement(['Masculin', 'Féminin']);
            $acteur = new Acteur();
            $acteur->setNom($faker->lastName())
                   ->setPrenom($faker->firstName($sexe === 'Masculin' ? 'male' : 'female'))
                   ->setDateNaissance($faker->dateTimeBetween('-75 years', '-16 years'))
                   ->setSexe($sexe)
                   ->setNationalite($faker->country())
                   ->setPhoto('https://i.pravatar.cc/200?img=' . $faker->numberBetween(1, 70));

            $manager->persist($acteur);
            $acteurs[] = $acteur;
        }

        $titres = [
            'Inazuma Eleven : Le Film', 'Mewtwo Contre-Attaque',
            "Le Train de l'Infini", 'One Piece Film Strong World',
            'Exiled from paradise', 'Assassination Classroom',
            'A Silent Voice', 'Les Enfants Loups',
            'Ghost in the Shell', 'Konosuba',
        ];
        foreach ($titres as $titre) {
            $film = new Film();
            $film->setTitre($titre)
                 ->setSynopsis($faker->paragraph(3))
                 ->setRealisateur($faker->name())
                 ->setDateSortie($faker->dateTimeBetween('-40 years', 'now'))
                 ->setAffiche('https://picsum.photos/300/450?image=' . $faker->numberBetween(100, 300))
                 ->setGenre($faker->randomElement($genres));

            foreach ($faker->randomElements($acteurs, $faker->numberBetween(3, 8)) as $acteur) {
                $film->addActeur($acteur);
            }
            $manager->persist($film);
        }

        $manager->flush();
    }
}