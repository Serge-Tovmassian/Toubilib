<?php

declare(strict_types=1);

namespace Toubilib\Repository;

use Doctrine\ORM\EntityRepository;
use Toubilib\Entity\Specialite;

/** @extends EntityRepository<Specialite> */
class SpecialiteRepository extends EntityRepository
{
    /** @return list<Specialite> */
    public function rechercherParMotCle(string $motCle): array
    {
        return $this->createQueryBuilder('s')
            ->where('LOWER(s.libelle) LIKE :mot OR LOWER(s.description) LIKE :mot')
            ->setParameter('mot', '%' . strtolower($motCle) . '%')
            ->orderBy('s.libelle', 'ASC')
            ->getQuery()->getResult();
    }

    /** Exercice 2.3 : spécialité et praticiens associés. */
    public function trouverAvecPraticiensParLibelle(string $libelle): ?Specialite
    {
        return $this->createQueryBuilder('s')
            ->leftJoin('s.praticiens', 'p')->addSelect('p')
            ->where('LOWER(s.libelle) = LOWER(:libelle)')
            ->setParameter('libelle', $libelle)
            ->getQuery()->getOneOrNullResult();
    }
}
