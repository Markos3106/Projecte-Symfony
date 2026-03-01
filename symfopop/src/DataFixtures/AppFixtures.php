<?php

namespace App\DataFixtures;

use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('es_ES');

        $users = [];
        
        // Creem 5 usuaris genèrics per a proves
        for ($i = 0; $i < 5; $i++) {
            $user = new User();
            $user->setEmail($faker->unique()->safeEmail());
            $user->setName($faker->name());
            
            $hashedPassword = $this->passwordHasher->hashPassword($user, '123456');
            $user->setPassword($hashedPassword);
            $user->setRoles(['ROLE_USER']);
            
            $manager->persist($user);
            $users[] = $user;
        }

        // Creem 20 productes per a omplir el catàleg
        for ($i = 0; $i < 20; $i++) {
            $product = new Product();
            $product->setTitle($faker->sentence(4));
            $product->setDescription($faker->paragraph(3));
            $product->setPrice($faker->randomFloat(2, 5, 500));
            $product->setImage('https://picsum.photos/seed/'.$faker->uuid().'/800/600');
            $product->setCreatedAt($faker->dateTimeBetween('-1 year', 'now'));
            
            // Cada producte pertany a un dels usuaris generats aleatòriament
            $product->setOwner($faker->randomElement($users));
            
            $manager->persist($product);
        }

        $manager->flush();
    }
}
