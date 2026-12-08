<?php

declare(strict_types=1);

namespace Toubilib\Repository;

use Doctrine\ORM\EntityRepository;
use Toubilib\Entity\Patient;

/** @extends EntityRepository<Patient> */
class PatientRepository extends EntityRepository
{
    /** Exercice 3.6 : historique détaillé des rendez-vous. @return list<array<string, mixed>> */
    public function historiqueAvecPraticienEtSpecialite(Patient $patient): array
    {
        return $this->getEntityManager()->createQueryBuilder()
            ->select('r.dateHeureDebut AS dateHeure, r.duree AS duree, r.motifVisite AS motif')
            ->addSelect("CONCAT(p.nom, ' ', p.prenom) AS praticien, s.libelle AS specialite")
            ->from(\Toubilib\Entity\RendezVous::class, 'r')
            ->join('r.praticien', 'p')->join('p.specialite', 's')
            ->where('r.patient = :patient')->setParameter('patient', $patient)
            ->orderBy('r.dateHeureDebut', 'DESC')->getQuery()->getArrayResult();
    }
}
