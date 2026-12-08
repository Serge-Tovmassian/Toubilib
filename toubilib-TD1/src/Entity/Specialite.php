<?php

declare(strict_types=1);

namespace Toubilib\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

class Specialite
{
    /** @var Collection<int, Praticien> */
    private Collection $praticiens;

    public function __construct(
        private int $id,
        private string $libelle,
        private ?string $description = null,
    ) {
        $this->praticiens = new ArrayCollection();
    }

    public function getId(): int { return $this->id; }
    public function getLibelle(): string { return $this->libelle; }
    public function getDescription(): ?string { return $this->description; }
    /** @return Collection<int, Praticien> */
    public function getPraticiens(): Collection { return $this->praticiens; }
}
