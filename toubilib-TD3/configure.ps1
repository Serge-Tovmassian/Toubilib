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

$existingCollections = @((Invoke-RestMethod "$BaseUrl/collections" -Headers $headers).data | ForEach-Object collection)
foreach ($collection in @('structure', 'praticien', 'motif_visite', 'moyen_paiement', 'specialite_motif_visite')) {
    if ($collection -notin $existingCollections) {
        Send-DirectusPost '/collections' @{ collection = $collection; schema = @{}; meta = @{ icon = 'table'; note = 'TD3 - ' + $collection } } | Out-Null
    }
}

$definitions = @{
    specialite = @(
        @{ field = 'libelle'; type = 'string'; schema = @{ data_type = 'varchar'; max_length = 128; is_nullable = $false }; meta = @{ interface = 'input'; required = $true } },
        @{ field = 'description'; type = 'text'; schema = @{ data_type = 'text'; is_nullable = $true }; meta = @{ interface = 'input-multiline' } }
    )
    structure = @(
        @{ field = 'nom'; type = 'string'; schema = @{ data_type = 'varchar'; max_length = 128; is_nullable = $false }; meta = @{ interface = 'input'; required = $true } },
        @{ field = 'adresse'; type = 'text'; schema = @{ data_type = 'text'; is_nullable = $true }; meta = @{ interface = 'input-multiline' } },
        @{ field = 'ville'; type = 'string'; schema = @{ data_type = 'varchar'; max_length = 128; is_nullable = $false }; meta = @{ interface = 'input'; required = $true } },
        @{ field = 'code_postal'; type = 'string'; schema = @{ data_type = 'varchar'; max_length = 12; is_nullable = $true }; meta = @{ interface = 'input' } },
        @{ field = 'telephone'; type = 'string'; schema = @{ data_type = 'varchar'; max_length = 32; is_nullable = $true }; meta = @{ interface = 'input' } }
    )
    praticien = @(
        @{ field = 'nom'; type = 'string'; schema = @{ data_type = 'varchar'; max_length = 64; is_nullable = $false }; meta = @{ interface = 'input'; required = $true } },
        @{ field = 'prenom'; type = 'string'; schema = @{ data_type = 'varchar'; max_length = 64; is_nullable = $false }; meta = @{ interface = 'input'; required = $true } },
        @{ field = 'rpps_id'; type = 'string'; schema = @{ data_type = 'varchar'; max_length = 16; is_nullable = $true }; meta = @{ interface = 'input' } },
        @{ field = 'titre'; type = 'string'; schema = @{ data_type = 'varchar'; max_length = 16; is_nullable = $true }; meta = @{ interface = 'input' } },
        @{ field = 'ville'; type = 'string'; schema = @{ data_type = 'varchar'; max_length = 128; is_nullable = $false }; meta = @{ interface = 'input'; required = $true } },
        @{ field = 'email'; type = 'string'; schema = @{ data_type = 'varchar'; max_length = 128; is_nullable = $false }; meta = @{ interface = 'input'; required = $true } },
        @{ field = 'telephone'; type = 'string'; schema = @{ data_type = 'varchar'; max_length = 32; is_nullable = $false }; meta = @{ interface = 'input'; required = $true } },
        @{ field = 'organisation'; type = 'boolean'; schema = @{ data_type = 'boolean'; default_value = $false; is_nullable = $false }; meta = @{ interface = 'boolean' } },
        @{ field = 'accepte_nouveau_patient'; type = 'boolean'; schema = @{ data_type = 'boolean'; default_value = $true; is_nullable = $false }; meta = @{ interface = 'boolean' } },
        @{ field = 'specialite_id'; type = 'integer'; schema = @{ data_type = 'integer'; is_nullable = $true }; meta = @{ interface = 'select-dropdown-m2o' } },
        @{ field = 'structure_id'; type = 'integer'; schema = @{ data_type = 'integer'; is_nullable = $true }; meta = @{ interface = 'select-dropdown-m2o' } }
    )
    motif_visite = @(
        @{ field = 'libelle'; type = 'string'; schema = @{ data_type = 'varchar'; max_length = 64; is_nullable = $false }; meta = @{ interface = 'input'; required = $true } }
    )
    moyen_paiement = @(
        @{ field = 'libelle'; type = 'string'; schema = @{ data_type = 'varchar'; max_length = 64; is_nullable = $false }; meta = @{ interface = 'input'; required = $true } }
    )
    specialite_motif_visite = @(
        @{ field = 'specialite_id'; type = 'integer'; schema = @{ data_type = 'integer'; is_nullable = $false }; meta = @{ interface = 'input'; required = $true } },
        @{ field = 'motif_visite_id'; type = 'integer'; schema = @{ data_type = 'integer'; is_nullable = $false }; meta = @{ interface = 'input'; required = $true } }
    )
}

foreach ($collection in $definitions.Keys) {
    $existingFields = @((Invoke-RestMethod "$BaseUrl/fields/$collection" -Headers $headers).data | ForEach-Object field)
    foreach ($definition in $definitions[$collection]) {
        if ($definition.field -notin $existingFields) {
            Send-DirectusPost "/fields/$collection" $definition | Out-Null
        }
    }
}

$aliasFields = @(
    @{ collection = 'specialite'; field = 'praticiens'; special = @('o2m'); interface = 'list-o2m'; template = '{{nom}}' },
    @{ collection = 'structure'; field = 'praticiens'; special = @('o2m'); interface = 'list-o2m'; template = '{{nom}}' },
    @{ collection = 'specialite'; field = 'motifs_visite'; special = @('m2m'); interface = 'list-m2m'; template = '{{libelle}}' },
    @{ collection = 'motif_visite'; field = 'specialites'; special = @('m2m'); interface = 'list-m2m'; template = '{{libelle}}' }
)
foreach ($alias in $aliasFields) {
    $existingFields = @((Invoke-RestMethod "$BaseUrl/fields/$($alias.collection)" -Headers $headers).data | ForEach-Object field)
    if ($alias.field -notin $existingFields) {
        $fieldBody = @{ field = $alias.field; type = 'alias'; meta = @{ special = $alias.special; interface = $alias.interface; options = @{ template = $alias.template } } }
        Send-DirectusPost "/fields/$($alias.collection)" $fieldBody | Out-Null
    }
}

$relations = @(
    @{ collection = 'praticien'; field = 'specialite_id'; related_collection = 'specialite'; meta = @{ one_field = 'praticiens' } },
    @{ collection = 'praticien'; field = 'structure_id'; related_collection = 'structure'; meta = @{ one_field = 'praticiens' } },
    @{ collection = 'specialite_motif_visite'; field = 'specialite_id'; related_collection = 'specialite'; meta = @{ one_field = 'motifs_visite'; junction_field = 'motif_visite_id' } },
    @{ collection = 'specialite_motif_visite'; field = 'motif_visite_id'; related_collection = 'motif_visite'; meta = @{ one_field = 'specialites'; junction_field = 'specialite_id' } }
)
$knownRelations = (Invoke-RestMethod "$BaseUrl/relations" -Headers $headers).data
foreach ($relation in $relations) {
    $exists = $knownRelations | Where-Object { $_.collection -eq $relation.collection -and $_.field -eq $relation.field }
    if (-not $exists) {
        Send-DirectusPost '/relations' $relation | Out-Null
    } elseif ($relation.meta.junction_field -and $exists.meta.junction_field -ne $relation.meta.junction_field) {
        $patchBody = @{ meta = @{ junction_field = $relation.meta.junction_field; one_field = $relation.meta.one_field } } | ConvertTo-Json -Depth 8
        Invoke-RestMethod "$BaseUrl/relations/$($relation.collection)/$($relation.field)" -Method Patch -Headers $headers -ContentType 'application/json' -Body $patchBody | Out-Null
    }
}

Write-Output 'Collections, fields et relations Directus prêts.'
