<?php

declare(strict_types=1);

namespace Toubilib\Entity;

use DateTimeImmutable;

class RendezVous
{
    public function __construct(
        private string $id,
        private Praticien $praticien,
        private ?Patient $patient,
        private DateTimeImmutable $dateHeureDebut,
        private int $status,
        private int $duree,
        private ?DateTimeImmutable $dateHeureFin,
        private ?DateTimeImmutable $dateCreation,
        private ?string $motifVisite,
    ) {}

    public function getDateHeureDebut(): DateTimeImmutable { return $this->dateHeureDebut; }
}
