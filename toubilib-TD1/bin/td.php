<?php

declare(strict_types=1);

use Ramsey\Uuid\Uuid;
use Toubilib\Entity\Praticien;
use Toubilib\Entity\Specialite;

/** @param mixed $value */
function convertir(mixed $value): mixed
{
    if ($value instanceof DateTimeInterface) {
        return $value->format('Y-m-d H:i:s');
    }
    if ($value instanceof Praticien) {
        return [
            'id' => $value->getId(), 'nom' => $value->getNom(), 'prenom' => $value->getPrenom(),
            'ville' => $value->getVille(), 'email' => $value->getEmail(),
            'telephone' => $value->getTelephone(), 'specialite' => convertir($value->getSpecialite()),
        ];
    }
    if ($value instanceof Specialite) {
        return ['id' => $value->getId(), 'libelle' => $value->getLibelle(), 'description' => $value->getDescription()];
    }
    if ($value instanceof Traversable) {
        $value = iterator_to_array($value);
    }
    if (is_array($value)) {
        foreach ($value as $key => $item) {
            $value[$key] = convertir($item);
        }
    }
    return $value;
}

/** @param mixed $value */
function afficher(string $titre, mixed $value): void
{
    echo "\n--- {$titre} ---\n";
    echo json_encode(convertir($value), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
}

$em = require dirname(__DIR__) . '/bootstrap.php';
$exercice = $argv[1] ?? '';
$specialites = $em->getRepository(Specialite::class);
$praticiens = $em->getRepository(Praticien::class);

if ($exercice === 'ex1') {
    // 1. Spécialité d'identifiant 1.
    afficher('Ex. 1.1 — spécialité 1', $specialites->find(1));

    // 2 et 3. Praticien identifié par UUID, puis sa spécialité.
    $praticien = $praticiens->find('8ae1400f-d46d-3b50-b356-269f776be532');
    afficher('Ex. 1.2 — praticien', $praticien === null ? null : [
        'id' => $praticien->getId(), 'nom' => $praticien->getNom(), 'prenom' => $praticien->getPrenom(),
        'ville' => $praticien->getVille(), 'email' => $praticien->getEmail(), 'telephone' => $praticien->getTelephone(),
    ]);
    afficher('Ex. 1.3 — sa spécialité', $praticien?->getSpecialite());

    // 4. Spécialité et liste de praticiens associés.
    $specialite = $specialites->find(1);
    afficher('Ex. 1.4 — spécialité et praticiens', [
        'specialite' => $specialite,
        'praticiens' => $specialite?->getPraticiens(),
    ]);

    // 5. Création en pédiatrie ; 6. modification ; 7. suppression.
    $pediatrie = $specialites->find(3);
    $nouveau = new Praticien(
        Uuid::uuid4()->toString(), 'TD1 Doctrine', 'Exercice', 'Nancy',
        'td1-' . bin2hex(random_bytes(4)) . '@example.test', '0600000000', $pediatrie,
    );
    $em->persist($nouveau);
    $em->flush();
    afficher('Ex. 1.5 — praticien créé', $nouveau);

    $nouveau->changerCoordonnees('Paris', '0611223344');
    $em->flush();
    afficher('Ex. 1.6 — praticien modifié', $nouveau);

    $em->remove($nouveau);
    $em->flush();
    afficher('Ex. 1.7 — praticien supprimé de la base', ['id' => $nouveau->getId(), 'supprime' => true]);
    exit(0);
}

if ($exercice === 'ex2') {
    afficher('Ex. 2.1 — praticien par email', $praticiens->trouverParEmail('Gabrielle.Klein@live.com'));
    afficher('Ex. 2.2 — Goncalves à Paris', $praticiens->trouverParNomEtVille('Goncalves', 'Paris'));
    afficher('Ex. 2.3 — pédiatrie et praticiens', $specialites->trouverAvecPraticiensParLibelle('pédiatrie'));
    afficher('Ex. 2.4 — ophtalmologues à Paris', $praticiens->trouverParSpecialiteEtVille($specialites->find(4), 'Paris'));
    exit(0);
}

if ($exercice === 'ex3') {
    $motCle = 'diatrie'; // Le jeu SQL du TD contient le libellé avec son accent ; le fragment reste identique.
    afficher('Ex. 3.1 — spécialités correspondant au mot-clé', $specialites->rechercherParMotCle($motCle));
    afficher('Ex. 3.2 — praticiens de ces spécialités', $praticiens->rechercherParMotCleSpecialite($motCle));
    afficher('Ex. 3.3 — praticiens pédiatres à Joubert', $praticiens->trouverParSpecialiteEtVille($specialites->find(3), 'Joubert'));

    $praticien = $praticiens->find('8ae1400f-d46d-3b50-b356-269f776be532');
    $rendezVous = $em->getRepository(\Toubilib\Entity\RendezVous::class);
    afficher('Ex. 3.4 — rendez-vous du 1 au 6 décembre 2025', $rendezVous->prevusPourPraticienSurPeriode(
        $praticien, new DateTimeImmutable('2025-12-01'), new DateTimeImmutable('2025-12-07'),
    ));
    afficher('Ex. 3.5 — agenda du 3 décembre 2025', $rendezVous->agendaPourPraticienEtJour(
        $praticien, new DateTimeImmutable('2025-12-03'),
    ));
    afficher('Ex. 3.6 — historique patient', $em->getRepository(\Toubilib\Entity\Patient::class)
        ->historiqueAvecPraticienEtSpecialite($em->find(\Toubilib\Entity\Patient::class, 'd975aca7-50c5-3d16-b211-cf7d302cba50')));
    exit(0);
}

fwrite(STDERR, "Usage : php bin/td.php ex1|ex2|ex3\n");
exit(2);
