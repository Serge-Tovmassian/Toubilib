<?php

declare(strict_types=1);

namespace Toubilib\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

class Praticien
{
    /** @var Collection<int, RendezVous> */
    private Collection $rendezVous;

    public function __construct(
        private string $id,
        private string $nom,
        private string $prenom,
        private string $ville,
        private string $email,
        private string $telephone,
        private Specialite $specialite,
    ) {
        $this->rendezVous = new ArrayCollection();
    }

    public function getId(): string { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function getVille(): string { return $this->ville; }
    public function getEmail(): string { return $this->email; }
    public function getTelephone(): string { return $this->telephone; }
    public function getSpecialite(): Specialite { return $this->specialite; }
    /** @return Collection<int, RendezVous> */
    public function getRendezVous(): Collection { return $this->rendezVous; }
    public function changerCoordonnees(string $ville, string $telephone): void
    {
        $this->ville = $ville;
        $this->telephone = $telephone;
    }
}
