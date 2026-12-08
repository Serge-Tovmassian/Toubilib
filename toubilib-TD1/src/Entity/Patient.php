<?php

declare(strict_types=1);

namespace Toubilib\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

class Patient
{
    /** @var Collection<int, RendezVous> */ 
    private Collection $rendezVous;

    public function __construct(
        private string $id,
        private string $nom,
        private string $prenom,
        private string $telephone,
        private ?string $email,
    ) {
        $this->rendezVous = new ArrayCollection();
    }

    public function getId(): string { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function getTelephone(): string { return $this->telephone; }
    public function getEmail(): ?string { return $this->email; }
    /** @return Collection<int, RendezVous> */
    public function getRendezVous(): Collection { return $this->rendezVous; }
}
