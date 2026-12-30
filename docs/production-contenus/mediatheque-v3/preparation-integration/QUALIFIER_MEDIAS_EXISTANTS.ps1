# Contrôle complémentaire en lecture seule des médias et fichiers UCKK.
[CmdletBinding()]
param(
    [string] $Repo = 'C:\mycode\UCKK\uckk-moodle',
    [string] $Ops = 'C:\mycode\UCKK\UCKK_ops_console',
    [ValidateRange(10,300)][int] $DelaiSecondes = 120,
    [switch] $Resume,
    [string] $FichierRapport = ''
)
$ErrorActionPreference = 'Stop'

$Configuration = Join-Path $Ops 'config\uckk-ops-console.config.json'
$Inventaire = Join-Path $Repo 'data\play_inventory'
$Production = Join-Path $Repo 'docs\production-contenus\mediatheque-v3'
$Assistant = Join-Path $PSScriptRoot 'qualifier_medias_existants.php'

if (-not (Test-Path -LiteralPath $Configuration -PathType Leaf)) {
    throw 'Configuration Ops Console introuvable.'
}
if (-not (Test-Path -LiteralPath $Inventaire -PathType Container)) {
    throw 'Inventaire historique introuvable.'
}
if (-not (Test-Path -LiteralPath $Assistant -PathType Leaf)) {
    throw 'Assistant de rapprochement introuvable.'
}

# Utiliser les paramètres de cible locale du module Ops Console.
# Ne pas afficher la configuration ou le contenu de config.php.
$ConfigurationMoodle = Get-Content -LiteralPath $Configuration -Raw -Encoding utf8 |
    ConvertFrom-Json -Depth 100
$RacineMoodle = [string]$ConfigurationMoodle.paths.localMoodleRoot
$PHP = [string]$ConfigurationMoodle.moodle.localPhpPath
if ([string]::IsNullOrWhiteSpace($PHP)) {
    $PHP = 'php'
}
if ([string]::IsNullOrWhiteSpace($RacineMoodle) -or
    -not (Test-Path -LiteralPath (Join-Path $RacineMoodle 'config.php') -PathType Leaf)) {
    throw 'Racine Moodle locale non confirmée.'
}
$RacineMoodle = (Get-Item -LiteralPath $RacineMoodle).FullName
$Inventaire = (Get-Item -LiteralPath $Inventaire).FullName
$Production = (Get-Item -LiteralPath $Production).FullName

$Demarrage = [System.Diagnostics.ProcessStartInfo]::new()
$Demarrage.FileName = $PHP
$Demarrage.WorkingDirectory = $RacineMoodle
$Demarrage.UseShellExecute = $false
$Demarrage.RedirectStandardOutput = $true
$Demarrage.RedirectStandardError = $true
$Demarrage.StandardOutputEncoding = [System.Text.Encoding]::UTF8
$Demarrage.StandardErrorEncoding = [System.Text.Encoding]::UTF8
$Demarrage.CreateNoWindow = $true
foreach ($Argument in @($Assistant, $RacineMoodle, $Inventaire, $Production)) {
    $Demarrage.ArgumentList.Add($Argument)
}

$Processus = [System.Diagnostics.Process]::new()
$Processus.StartInfo = $Demarrage
try {
    [void]$Processus.Start()
    $Sortie = $Processus.StandardOutput.ReadToEndAsync()
    $Erreur = $Processus.StandardError.ReadToEndAsync()
    if (-not $Processus.WaitForExit($DelaiSecondes * 1000)) {
        try { $Processus.Kill($true) } catch {}
        throw 'Délai de vérification dépassé.'
    }
    $Code = $Processus.ExitCode
    $Brut = $Sortie.GetAwaiter().GetResult()
    $Diagnostic = $Erreur.GetAwaiter().GetResult()
    try {
        $Rapport = $Brut | ConvertFrom-Json -Depth 100 -NoEnumerate
    } catch {
        throw "Réponse de diagnostic non JSON (code $Code). Aucune donnée source affichée."
    }
    if ($null -eq $Rapport -or $Rapport.mode -ne 'Qualification des médias locaux en lecture seule') {
        throw 'Réponse de diagnostic inattendue.'
    }
    # Option explicite : écrire le rapport JSON à un nouvel emplacement,
    # sans écraser un rapport précédent. Aucune écriture dans Moodle.
    if ($FichierRapport) {
        $Flux = [IO.File]::Open(
            $FichierRapport, [IO.FileMode]::CreateNew,
            [IO.FileAccess]::Write, [IO.FileShare]::None
        )
        try {
            $Ecrivain = [IO.StreamWriter]::new(
                $Flux, [Text.UTF8Encoding]::new($false)
            )
            try {
                $Ecrivain.WriteLine(($Rapport | ConvertTo-Json -Depth 100))
            } finally {
                $Ecrivain.Dispose()
            }
        } finally {
            $Flux.Dispose()
        }
        $Rapport | Add-Member -NotePropertyName 'rapport_complet' -NotePropertyValue $FichierRapport
    }
    # Aucune URL ou titre individuel ni donnée de configuration dans le rapport.
    if ($Resume) {
        $Rapport.PSObject.Properties.Remove('details')
    }
    $Rapport | ConvertTo-Json -Depth 100
    if ($Code -ne 0 -or $Rapport.succes -ne $true) {
        Write-Warning 'La qualification est incomplète. Ne pas appliquer de catalogue.'
    }
} finally {
    $Processus.Dispose()
}
