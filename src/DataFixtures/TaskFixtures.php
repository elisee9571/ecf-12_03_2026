<?php

namespace App\DataFixtures;

use App\Entity\Task;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker;

class TaskFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Faker\Factory::create('fr_FR');

        $statuses = ['IN_PROGRESS', 'COMPLETED'];

        for ($i = 0; $i < 200; $i++) {
            $task = new Task();

            $task->setTitle($faker->words(3, true))
                ->setDescription($faker->realText(rand(100, 200)))
                ->setStatus($faker->randomElement($statuses))
                ->setUser($this->getReference('user-' . rand(1, 10), User::class));

            $manager->persist($task);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
