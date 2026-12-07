<?php

namespace App\DataFixtures;

use App\Entity\TypeJalon;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $typeJalonEc = new TypeJalon()
            ->setCode('EC')
            ->setNom('Épreuve certifiante');
        $typeJalonDossier = new TypeJalon()
            ->setCode('DOSSIER')
            ->setNom('Dossier');

        $manager->persist($typeJalonEc);
        $manager->persist($typeJalonDossier);

        $manager->flush();
    }
}
