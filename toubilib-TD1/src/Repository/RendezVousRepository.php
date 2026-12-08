<?php

declare(strict_types=1);

namespace Toubilib\Repository;

use DateTimeImmutable;
use Doctrine\ORM\EntityRepository;
use Toubilib\Entity\Praticien;
use Toubilib\Entity\RendezVous;

/** @extends EntityRepository<RendezVous> */
class RendezVousRepository extends EntityRepository
{
    /** Exercice 3.4 : rendez-vous d'un praticien sur une période. @return list<array<string, mixed>> */
    public function prevusPourPraticienSurPeriode(Praticien $praticien, DateTimeImmutable $debut, DateTimeImmutable $fin): array
    {
        return $this->createQueryBuilder('r')->select('r.dateHeureDebut AS dateDebut, r.duree AS duree, r.status AS statut')
            ->where('r.praticien = :praticien')->andWhere('r.status = :statutPlanifie')
            ->andWhere('r.dateHeureDebut >= :debut')->andWhere('r.dateHeureDebut < :fin')
            ->setParameter('praticien', $praticien)->setParameter('statutPlanifie', 0)
            ->setParameter('debut', $debut)->setParameter('fin', $fin)
            ->orderBy('r.dateHeureDebut', 'ASC')->getQuery()->getArrayResult();
    }

    /** Exercice 3.5 : agenda d'une journée avec les coordonnées du patient. @return list<array<string, mixed>> */
    public function agendaPourPraticienEtJour(Praticien $praticien, DateTimeImmutable $jour): array
    {
        $fin = $jour->modify('+1 day');
        return $this->createQueryBuilder('r')
            ->select('r.dateHeureDebut AS dateDebut, r.duree AS duree, r.motifVisite AS motif')
            ->addSelect('pa.nom AS patientNom, pa.prenom AS patientPrenom, pa.telephone AS patientTelephone, pa.email AS patientEmail')
            ->leftJoin('r.patient', 'pa')->where('r.praticien = :praticien')
            ->andWhere('r.dateHeureDebut >= :debut')->andWhere('r.dateHeureDebut < :fin')
            ->setParameter('praticien', $praticien)->setParameter('debut', $jour)->setParameter('fin', $fin)
            ->orderBy('r.dateHeureDebut', 'ASC')->getQuery()->getArrayResult();
    }
}
