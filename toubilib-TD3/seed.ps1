param(
    [string] $BaseUrl = 'http://localhost:8055',
    [string] $AdminEmail = 'admin@example.com',
    [string] $AdminPassword = 'directus-local'
)

$ErrorActionPreference = 'Stop'
$login = Invoke-RestMethod "$BaseUrl/auth/login" -Method Post -ContentType 'application/json' -Body (@{ email = $AdminEmail; password = $AdminPassword } | ConvertTo-Json)
$headers = @{ Authorization = "Bearer $($login.data.access_token)" }

function Send-DirectusPost([string] $Path, [object] $Body) {
    $json = ConvertTo-Json -InputObject $Body -Depth 16
    Invoke-RestMethod "$BaseUrl$Path" -Method Post -Headers $headers -ContentType 'application/json' -Body $json
}

function Add-ItemsIfEmpty([string] $Collection, [array] $Items) {
    $collectionUrl = "${BaseUrl}/items/${Collection}?limit=1"
    $existing = Invoke-RestMethod $collectionUrl -Headers $headers
    if ($existing.data.Count -eq 0) {
        foreach ($item in $Items) { Send-DirectusPost "/items/$Collection" $item | Out-Null }
    }
}

Add-ItemsIfEmpty 'specialite' @(
    @{ id = 1; libelle = 'medecine generale'; description = 'Soins de premier recours' },
    @{ id = 2; libelle = 'dermatologie'; description = 'Maladies de la peau' },
    @{ id = 3; libelle = 'pediatrie'; description = 'Sante des enfants' },
    @{ id = 4; libelle = 'ophtalmologie'; description = 'Sante des yeux' },
    @{ id = 5; libelle = 'ORL'; description = 'Oto-rhino-laryngologie' }
)
Add-ItemsIfEmpty 'structure' @(
    @{ id = 1; nom = 'Centre Paris'; adresse = '10 rue de Paris'; ville = 'Paris'; code_postal = '75001'; telephone = '0100000001' },
    @{ id = 2; nom = 'Centre des Sources'; adresse = '2 avenue des Thermes'; ville = 'Bourdon-les-Bains'; code_postal = '52000'; telephone = '0300000002' },
    @{ id = 3; nom = 'Maison de Sante du Rivage'; adresse = '4 rue du Port'; ville = 'Riviere-sur-Mer'; code_postal = '17000'; telephone = '0500000003' }
)
Add-ItemsIfEmpty 'motif_visite' @(
    @{ id = 1; libelle = 'consultation initiale' },
    @{ id = 2; libelle = 'consultation de suivi' },
    @{ id = 3; libelle = 'urgence' }
)
Add-ItemsIfEmpty 'moyen_paiement' @(
    @{ id = 1; libelle = 'carte bancaire' },
    @{ id = 2; libelle = 'especes' },
    @{ id = 3; libelle = 'cheque' }
)
Add-ItemsIfEmpty 'praticien' @(
    @{ id = 1; nom = 'Martin'; prenom = 'Alice'; rpps_id = '10000000001'; titre = 'Dr'; ville = 'Paris'; email = 'alice.martin@example.fr'; telephone = '0100000101'; organisation = $false; accepte_nouveau_patient = $true; specialite_id = 2; structure_id = 1 },
    @{ id = 2; nom = 'Bernard'; prenom = 'Paul'; rpps_id = '10000000002'; titre = 'Dr'; ville = 'Paris'; email = 'paul.bernard@example.com'; telephone = '0100000102'; organisation = $false; accepte_nouveau_patient = $true; specialite_id = 4; structure_id = 1 },
    @{ id = 3; nom = 'Petit'; prenom = 'Jeanne'; rpps_id = '10000000003'; titre = 'Dr'; ville = 'Bourdon-les-Bains'; email = 'jeanne.petit@example.fr'; telephone = '0300000103'; organisation = $false; accepte_nouveau_patient = $true; specialite_id = 3; structure_id = 2 },
    @{ id = 4; nom = 'Roux'; prenom = 'Marc'; rpps_id = '10000000004'; titre = 'Dr'; ville = 'Bourdon-les-Bains'; email = 'marc.roux@example.org'; telephone = '0300000104'; organisation = $false; accepte_nouveau_patient = $false; specialite_id = 5; structure_id = 2 },
    @{ id = 5; nom = 'Moreau'; prenom = 'Lea'; rpps_id = '10000000005'; titre = 'Dr'; ville = 'Riviere-sur-Mer'; email = 'lea.moreau@example.fr'; telephone = '0500000105'; organisation = $false; accepte_nouveau_patient = $true; specialite_id = 1; structure_id = 3 }
)
Add-ItemsIfEmpty 'specialite_motif_visite' @(
    @{ specialite_id = 1; motif_visite_id = 1 },
    @{ specialite_id = 1; motif_visite_id = 2 },
    @{ specialite_id = 2; motif_visite_id = 1 },
    @{ specialite_id = 2; motif_visite_id = 3 },
    @{ specialite_id = 3; motif_visite_id = 1 },
    @{ specialite_id = 4; motif_visite_id = 1 },
    @{ specialite_id = 5; motif_visite_id = 2 }
)

Write-Output 'Donnees Directus de demonstration inserees.'
