<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Article;
use App\Entity\Category;
use App\Entity\User;
use Faker;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
class AppFixtures extends Fixture
{
    private const PLAIN_PASSWORD = 'password';
    public function __construct(
        private readonly UserPasswordHasherInterface $hasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        $faker = Faker\Factory::create('fr_FR');
        $users =[];
        $categories=[];
        $articles=[];
        for ($i = 0; $i < 20; $i++) {
            $user = (new User())
                ->setEmail($i === 0 ? 'test@gmail.com' : $faker->unique()->safeEmail())
                ->setRoles($i === 0 ? ['ROLE_ADMIN'] : ['ROLE_USER'])
                ->setUsername($faker->userName());
            $user->setPassword($this->hasher->hashPassword($user, self::PLAIN_PASSWORD));

            $manager->persist($user);
            $users[] = $user;
        }
        for ($i = 0; $i < 6; $i++) {
            $category = (new Category())
                ->setName(ucfirst($faker->unique()->word()));

            $manager->persist($category);
            $categories[] = $category;
       }

       for ($i = 0; $i < 20; $i++) {
            $article = (new Article())
                ->setTitle($faker->sentence(6))
                ->setContent($faker->paragraphs(3, true))
                ->setAuthor($faker->randomElement($users));
            $randomCategories = $faker->randomElements($categories);
            foreach ($randomCategories as $cat) {
                $article->addCategory($cat);
            }

            $manager->persist($article);
        }
        $manager->flush();
    }
}
