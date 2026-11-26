<?php

namespace App\DataFixtures;

use App\Factory\AuthorFactory;
use App\Factory\CategoryFactory;
use App\Factory\CopyFactory;
use App\Factory\UserFactory;
use App\Factory\WorkPieceFactory;
use App\Factory\WorkTypeFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);

        WorkTypeFactory::createMany(6);
        CategoryFactory::createMany(10);
        AuthorFactory::createMany(20);
        WorkPieceFactory::createMany(50);
        CopyFactory::createMany(60);
        UserFactory::createMany(20);

        $manager->flush();
    }
}
