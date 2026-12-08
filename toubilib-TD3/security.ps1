param(
    [string] $BaseUrl = 'http://localhost:8055',
    [string] $AdminEmail = 'admin@example.com',
    [string] $AdminPassword = 'directus-local'
)

$ErrorActionPreference = 'Stop'
$login = Invoke-RestMethod "$BaseUrl/auth/login" -Method Post -ContentType 'application/json' -Body (@{ email = $AdminEmail; password = $AdminPassword } | ConvertTo-Json)
$headers = @{ Authorization = "Bearer $($login.data.access_token)" }

function Post-Directus([string] $Path, [object] $Body) {
    $json = ConvertTo-Json -InputObject $Body -Depth 16
    Invoke-RestMethod "${BaseUrl}${Path}" -Method Post -Headers $headers -ContentType 'application/json' -Body $json
}

$roles = (Invoke-RestMethod "${BaseUrl}/roles" -Headers $headers).data
$role = $roles | Where-Object name -eq 'API TD4' | Select-Object -First 1
if (-not $role) { $role = (Post-Directus '/roles' @{ name = 'API TD4'; icon = 'vpn_key'; description = 'Acces API pour le TD4'; policies = @() }).data }

$policies = (Invoke-RestMethod "${BaseUrl}/policies" -Headers $headers).data
$apiPolicy = $policies | Where-Object name -eq 'API TD4' | Select-Object -First 1
if (-not $apiPolicy) { $apiPolicy = (Post-Directus '/policies' @{ name = 'API TD4'; icon = 'vpn_key'; description = 'Droits de lecture et mutations du TD4'; admin_access = $false; app_access = $false }).data }

$access = (Invoke-RestMethod "${BaseUrl}/access" -Headers $headers).data
if (-not ($access | Where-Object { $_.role -eq $role.id -and $_.policy -eq $apiPolicy.id })) {
    Post-Directus '/access' @{ role = $role.id; policy = $apiPolicy.id } | Out-Null
}

function Ensure-Permission([string] $PolicyId, [string] $Collection, [string] $Action) {
    $fields = @('*')
    if ($Action -ne 'read') {
        $fields = switch ($Collection) {
            'praticien' { @('id', 'nom', 'prenom', 'rpps_id', 'titre', 'ville', 'email', 'telephone', 'organisation', 'accepte_nouveau_patient', 'specialite_id', 'structure_id') }
            'specialite' { @('id', 'libelle', 'description') }
            'structure' { @('id', 'nom', 'adresse', 'ville', 'code_postal', 'telephone') }
        }
    }
    $all = (Invoke-RestMethod "${BaseUrl}/permissions?limit=-1" -Headers $headers).data
    $permission = $all | Where-Object { $_.policy -eq $PolicyId -and $_.collection -eq $Collection -and $_.action -eq $Action } | Select-Object -First 1
    $body = @{ policy = $PolicyId; collection = $Collection; action = $Action; permissions = $null; validation = $null; presets = $null; fields = @($fields) }
    if (-not $permission) {
        Post-Directus '/permissions' $body | Out-Null
    } elseif (($permission.fields -join ',') -ne ($fields -join ',')) {
        Invoke-RestMethod "${BaseUrl}/permissions/$($permission.id)" -Method Patch -Headers $headers -ContentType 'application/json' -Body (@{ fields = @($fields) } | ConvertTo-Json) | Out-Null
    }
}

$apiRead = @('praticien', 'specialite', 'structure', 'motif_visite', 'moyen_paiement', 'specialite_motif_visite')
foreach ($collection in $apiRead) { Ensure-Permission $apiPolicy.id $collection 'read' }
foreach ($collection in @('praticien', 'specialite', 'structure')) {
    foreach ($action in @('create', 'update', 'delete')) { Ensure-Permission $apiPolicy.id $collection $action }
}

$publicPolicy = $policies | Where-Object name -eq '$t:public_label' | Select-Object -First 1
foreach ($collection in @('praticien', 'specialite', 'structure')) { Ensure-Permission $publicPolicy.id $collection 'read' }
$publicRestricted = (Invoke-RestMethod "${BaseUrl}/permissions?limit=-1" -Headers $headers).data | Where-Object {
    $_.policy -eq $publicPolicy.id -and $_.action -eq 'read' -and $_.collection -in @('motif_visite', 'moyen_paiement')
}
foreach ($permission in $publicRestricted) {
    Invoke-RestMethod "${BaseUrl}/permissions/$($permission.id)" -Method Delete -Headers $headers | Out-Null
}

$users = (Invoke-RestMethod "${BaseUrl}/users" -Headers $headers).data
$staticUser = $users | Where-Object email -eq 'td4-statique@example.com' | Select-Object -First 1
if (-not $staticUser) {
    Post-Directus '/users' @{ email = 'td4-statique@example.com'; first_name = 'TD4'; last_name = 'Statique'; status = 'active'; role = $role.id; token = 'td4-token-statique-local' } | Out-Null
}
$jwtUser = $users | Where-Object email -eq 'td4-jwt@example.com' | Select-Object -First 1
if (-not $jwtUser) {
    Post-Directus '/users' @{ email = 'td4-jwt@example.com'; first_name = 'TD4'; last_name = 'JWT'; status = 'active'; role = $role.id; password = 'td4-jwt-local' } | Out-Null
}

Write-Output 'Policy, permissions et utilisateurs TD4 crees.'
Write-Output 'Token statique : td4-token-statique-local'
