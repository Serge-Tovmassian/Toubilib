<?php

declare(strict_types=1);

namespace Toubilib\Repository;

use Doctrine\ORM\EntityRepository;
use Toubilib\Entity\Praticien;
use Toubilib\Entity\Specialite;

/** @extends EntityRepository<Praticien> */
class PraticienRepository extends EntityRepository
{
    public function trouverParEmail(string $email): ?Praticien
    {
        return $this->createQueryBuilder('p')->where('LOWER(p.email) = LOWER(:email)')
            ->setParameter('email', $email)->getQuery()->getOneOrNullResult();
    }

    public function trouverParNomEtVille(string $nom, string $ville): ?Praticien
    {
        return $this->createQueryBuilder('p')->where('LOWER(p.nom) = LOWER(:nom)')
            ->andWhere('LOWER(p.ville) = LOWER(:ville)')
            ->setParameter('nom', $nom)->setParameter('ville', $ville)
            ->getQuery()->getOneOrNullResult();
    }

    /** @return list<Praticien> */
    public function rechercherParMotCleSpecialite(string $motCle): array
    {
        return $this->createQueryBuilder('p')->join('p.specialite', 's')->addSelect('s')
            ->where('LOWER(s.libelle) LIKE :mot OR LOWER(s.description) LIKE :mot')
            ->setParameter('mot', '%' . strtolower($motCle) . '%')
            ->orderBy('p.nom', 'ASC')->getQuery()->getResult();
    }

    /** Exercice 2.4 et exercice 3.3. @return list<Praticien> */
    public function trouverParSpecialiteEtVille(Specialite $specialite, string $ville): array
    {
        return $this->createQueryBuilder('p')->where('p.specialite = :specialite')
            ->andWhere('LOWER(p.ville) = LOWER(:ville)')
            ->setParameter('specialite', $specialite)->setParameter('ville', $ville)
            ->orderBy('p.nom', 'ASC')->getQuery()->getResult();
    }
}
