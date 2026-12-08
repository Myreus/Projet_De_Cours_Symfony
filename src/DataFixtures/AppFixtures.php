<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Category;
use App\Entity\Book;
use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

use Faker;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
        #[Autowire(env: 'TEST_USER_PASSWORD')]
        private readonly string $testUserPassword
    )
    {}

    public function load(ObjectManager $manager): void
    {
        //Création d'un objet Faker
        $faker = Faker\Factory::create('fr_FR');
        $categories = [];
        //Créer les 20 categories
        for ($i = 0; $i < 20; $i++) {
            //Créer des objets 
            $category = (new Category())
                ->setName($faker->word());
            //persister l'objet
            $manager->persist($category);
            $categories[] = $category;
        }

        //Créer les 60 Book
        for ($i = 0; $i < 60; $i++) {
            $book = (new Book())
                ->setTitle($faker->sentence(3))
                ->setResume($faker->paragraph(2))
                ->setPublishAt(new \DateTimeImmutable($faker->date('Y-m-d')))
                ->setAuthor($faker->firstName() . " " . $faker->lastName());
            for ($j = 0; $j < 5; $j++) {
                $book->addCategory($faker->randomElement($categories));
            }
            
            $manager->persist($book);
        }

        // création de l'utilisateur de test
        $user = (new User())
            ->setEmail('test@test.fr')
            ->setFirstname('Testeur')
            ->setLastname('Test');
        $user->setPassword(
            $this->passwordHasher->hashPassword($user, $this->testUserPassword)
        );
        $manager->persist($user);

        //envoyer et exécuter la requête insert
        $manager->flush();
    }
}
