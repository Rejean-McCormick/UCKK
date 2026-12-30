# Intégration native du référentiel de compétences dans l'instance Moodle locale réelle, sans publication.
[CmdletBinding()]
param(
    [string]$Repo = 'C:\mycode\UCKK\uckk-moodle',
    [string]$Ops = 'C:\mycode\UCKK\UCKK_ops_console',
    [ValidateRange(0, 2147483647)][int]$ArchiveId = 0,
    [ValidateRange(0, 2147483647)][int]$OperateurId = 0,
    [switch]$Appliquer,
    [string]$SauvegardeBase = '',
    [switch]$SauvegardeVerifiee,
    [switch]$SansSauvegarde,
    [string]$FichierRapport = '',
    [Parameter(Mandatory)][string]$RecuParcours,
    [ValidateRange(10, 7200)][int]$DelaiSecondes = 5400
)
$ErrorActionPreference = 'Stop'

function Test-DansChemin {
    param([string]$Chemin, [string]$Racine)
    $C = [IO.Path]::GetFullPath($Chemin).TrimEnd([char[]]@('\', '/'))
    $R = [IO.Path]::GetFullPath($Racine).TrimEnd([char[]]@('\', '/'))
    return ($C.Equals($R, [StringComparison]::OrdinalIgnoreCase) -or
        $C.StartsWith($R + [IO.Path]::DirectorySeparatorChar, [StringComparison]::OrdinalIgnoreCase))
}

if (-not (Test-Path -LiteralPath (Join-Path $Repo '.git'))) {
    throw 'Le dépôt source UCKK est introuvable.'
}
$Repo = (Get-Item -LiteralPath $Repo).FullName
$ConfigPath = Join-Path $Ops 'config\uckk-ops-console.config.json'
$Production = Join-Path $Repo 'docs\production-contenus\mediatheque-v3'
$Assistant = Join-Path $PSScriptRoot 'integrer_competences_fr.php'
if (-not (Test-Path -LiteralPath $ConfigPath -PathType Leaf)) { throw 'Configuration Ops introuvable.' }
if (-not (Test-Path -LiteralPath $Assistant -PathType Leaf)) { throw 'Assistant PHP introuvable.' }
if (-not (Test-Path -LiteralPath $Production -PathType Container)) { throw 'Production V3 introuvable.' }
$Production = (Get-Item -LiteralPath $Production).FullName
if (-not (Test-Path -LiteralPath $RecuParcours -PathType Leaf)) {
    throw 'Rapport complet des parcours introuvable.'
}
$RecuParcours = (Get-Item -LiteralPath $RecuParcours).FullName

# Ne jamais afficher la configuration ni les mots de passe.
$Config = Get-Content -LiteralPath $ConfigPath -Raw -Encoding utf8 | ConvertFrom-Json -Depth 100
$RacineMoodle = [string]$Config.paths.localMoodleRoot
$PHP = [string]$Config.moodle.localPhpPath
if ([string]::IsNullOrWhiteSpace($PHP)) { $PHP = 'php' }
if ([string]::IsNullOrWhiteSpace($RacineMoodle) -or
    -not (Test-Path -LiteralPath (Join-Path $RacineMoodle 'config.php') -PathType Leaf)) {
    throw 'La racine Moodle locale configurée n''est pas confirmée.'
}
$RacineMoodle = (Get-Item -LiteralPath $RacineMoodle).FullName
if (-not $RacineMoodle.Equals('C:\mycode\UCKK\moodle\moodle', [StringComparison]::OrdinalIgnoreCase)) {
    throw 'La racine Moodle diffère du moteur local UCKK convenu ; aucun traitement.'
}
if (-not (Test-Path -LiteralPath (Join-Path $RacineMoodle 'public\mod\uckkarchive') -PathType Container)) {
    throw 'Le module archive du Moodle local est absent du chemin attendu.'
}
Remove-Variable Config
# Vérifier la syntaxe avec le PHP réellement installé avant tout démarrage.
foreach ($FichierPHP in @($Assistant, (Join-Path $PSScriptRoot 'pages_competences.php'), (Join-Path $PSScriptRoot 'competences_natives.php'))) {
    & $PHP -l $FichierPHP 2>&1 | Out-Null
    if ($LASTEXITCODE -ne 0) { throw "La syntaxe PHP est invalide : $FichierPHP" }
}

$PreuveSauvegarde = $null
if ($SansSauvegarde -and (-not $Appliquer -or $SauvegardeVerifiee -or
    -not [string]::IsNullOrWhiteSpace($SauvegardeBase))) {
    throw 'SansSauvegarde exige Appliquer et exclut les paramètres de sauvegarde.'
}
if ($Appliquer) {
    if ($ArchiveId -lt 1 -or $OperateurId -lt 1) {
        throw 'L''application exige des identifiants archive et opérateur explicites. Lancer d''abord le contrôle.'
    }
    if (-not $SansSauvegarde -and (-not $SauvegardeVerifiee -or [string]::IsNullOrWhiteSpace($SauvegardeBase))) {
        throw 'L''application exige une sauvegarde de la base locale déclarée vérifiée par l''opérateur.'
    }
    if ([string]::IsNullOrWhiteSpace($FichierRapport)) {
        throw 'L''application exige un nouveau chemin -FichierRapport hors de Moodle.'
    }
    if ($SansSauvegarde) {
        $PreuveSauvegarde = [ordered]@{
            etat = 'Aucune sauvegarde pour cette application, sur décision de l''opérateur'
            verification_declaree_par_operateur = $false
        }
    }
    else {
        $Sauvegarde = Get-Item -LiteralPath $SauvegardeBase -ErrorAction Stop
        if ($Sauvegarde.PSIsContainer -or $Sauvegarde.Length -le 0) {
            throw 'La sauvegarde doit être un fichier existant non vide.'
        }
        if ((Test-DansChemin $Sauvegarde.FullName $Repo) -or
            (Test-DansChemin $Sauvegarde.FullName $RacineMoodle) -or
            (Test-DansChemin $Sauvegarde.FullName 'C:\mycode\UCKK\moodledata')) {
            throw 'La sauvegarde doit être conservée hors des sources et du stockage Moodle.'
        }
        $PreuveSauvegarde = [ordered]@{
            fichier = $Sauvegarde.FullName
            octets = $Sauvegarde.Length
            sha256 = (Get-FileHash -LiteralPath $Sauvegarde.FullName -Algorithm SHA256).Hash.ToLowerInvariant()
            verification_declaree_par_operateur = $true
        }
    }
}

function Invoke-AssistantMoodle {
    param([ValidateSet('controle','appliquer')][string]$Mode,
          [int]$Archive, [int]$Operateur, [string]$Signature)
    $Demarrage = [System.Diagnostics.ProcessStartInfo]::new()
    $Demarrage.FileName = $PHP
    $Demarrage.WorkingDirectory = $RacineMoodle
    $Demarrage.UseShellExecute = $false
    $Demarrage.RedirectStandardOutput = $true
    $Demarrage.RedirectStandardError = $true
    $Demarrage.StandardOutputEncoding = [Text.Encoding]::UTF8
    $Demarrage.StandardErrorEncoding = [Text.Encoding]::UTF8
    $Demarrage.CreateNoWindow = $true
    foreach ($Argument in @($Assistant, $Mode, $RacineMoodle, $Production,
                [string]$Archive, [string]$Operateur, $Signature, $RecuParcours)) {
        $Demarrage.ArgumentList.Add($Argument)
    }
    $Processus = [Diagnostics.Process]::new()
    $Processus.StartInfo = $Demarrage
    try {
        [void]$Processus.Start()
        $SortieTask = $Processus.StandardOutput.ReadToEndAsync()
        $ErreurTask = $Processus.StandardError.ReadToEndAsync()
        $Chrono = [Diagnostics.Stopwatch]::StartNew()
        while (-not $Processus.WaitForExit(2000)) {
            $Secondes = [int]$Chrono.Elapsed.TotalSeconds
            Write-Progress -Activity 'Intégration des compétences UCKK' -Status "Phase $Mode : $Secondes secondes écoulées"
            if ($Secondes -ge $DelaiSecondes) {
                try { $Processus.Kill($true) } catch {}
                throw 'Délai dépassé. Les groupes déjà validés peuvent rester intégrés : refaire un contrôle.'
            }
        }
        Write-Progress -Activity 'Intégration des compétences UCKK' -Completed
        $Code = $Processus.ExitCode
        $Brut = $SortieTask.GetAwaiter().GetResult()
        # Consommer l'erreur brute PHP sans l'afficher : elle peut contenir des données locales.
        [void]$ErreurTask.GetAwaiter().GetResult()
        if ([string]::IsNullOrWhiteSpace($Brut) -or $Brut.Length -gt 10000000) {
            throw "Sortie de l'assistant vide ou anormalement volumineuse (code $Code)."
        }
        try { $Rapport = $Brut | ConvertFrom-Json -Depth 100 -NoEnumerate }
        catch { throw "L'assistant n'a pas retourné un JSON valide (code $Code)." }
        if ($null -eq $Rapport -or $Rapport.mode -cne $Mode -or
            $Rapport.succes -isnot [bool] -or
            $Rapport.action -cnotin @('a_creer','deja_integre','cree','bloque')) {
            throw 'Le contrat de réponse de l''assistant est inattendu.'
        }
        if ($Code -ne 0 -and $Rapport.succes) {
            throw "Réponse incohérente : succès annoncé, code de sortie $Code."
        }
        return [PSCustomObject]@{ code = $Code; rapport = $Rapport }
    }
    finally { $Processus.Dispose() }
}

function Assert-RapportPositif {
    param($Resultat, [string]$Mode)
    $R = $Resultat.rapport
    if ($Resultat.code -ne 0 -or -not $R.succes -or $R.action -eq 'bloque') {
        throw 'Le contrôle natif est bloquant. Ne pas lancer d''autre opération avant examen du rapport.'
    }
    if (($Mode -eq 'controle' -and $R.action -cnotin @('a_creer','deja_integre')) -or
        ($Mode -eq 'appliquer' -and $R.action -cnotin @('cree','deja_integre'))) {
        throw 'Décision native inattendue.'
    }
    if ([string]$R.archiveid -notmatch '^[1-9][0-9]*$' -or
        [string]$R.operateur_id -notmatch '^[1-9][0-9]*$' -or
        [string]$R.signature -notmatch '^[0-9a-fA-F]{64}$') {
        throw 'Identifiants ou signature non valides.'
    }
    if ($ArchiveId -gt 0 -and [long]$R.archiveid -ne $ArchiveId) {
        throw 'L''activité archive retournée diffère de celle demandée.'
    }
    if ($OperateurId -gt 0 -and [long]$R.operateur_id -ne $OperateurId) {
        throw 'L''opérateur retourné diffère de celui explicitement choisi.'
    }
}

function Format-RapportVisible {
    param($Rapport)
    $Resume = [ordered]@{}
    foreach ($Propriete in $Rapport.PSObject.Properties) {
        if ($Propriete.Name -notin @('objets','cours_valides','elements_techniques_carnet_crees','identifiants_competences','associations_differees_detail')) {
            $Resume[$Propriete.Name] = $Propriete.Value
        }
    }
    if ($null -ne $Rapport.cours_valides) { $Resume['cours_valides_nombre'] = @($Rapport.cours_valides).Count }
    if ($null -ne $Rapport.elements_techniques_carnet_crees) { $Resume['elements_techniques_carnet_nombre'] = @($Rapport.elements_techniques_carnet_crees).Count }
    if ($null -ne $Rapport.objets) {
        if ($Rapport.objets -is [array]) {
            $Resume['objets_verifies'] = @($Rapport.objets).Count
        }
        else {
            $Resume['objets_verifies'] = @($Rapport.objets.PSObject.Properties).Count
        }
    }
    if (-not [string]::IsNullOrWhiteSpace($FichierRapport)) {
        $Resume['rapport_complet'] = $FichierRapport
    }
    $Resume | ConvertTo-Json -Depth 100
}

$FluxRapport = $null
$Journal = [ordered]@{
    mode = $(if ($Appliquer) { 'Application réelle locale' } else { 'Contrôle local' })
    commence_utc = [DateTime]::UtcNow.ToString('o')
    termine_utc = $null
    decision = 'Non exécuté'
    lot = 'Intégration native du référentiel de compétences'
    sans_sauvegarde = [bool]$SansSauvegarde
    sauvegarde = $PreuveSauvegarde
    controle = $null
    application = $null
}
function Ecrire-Journal {
    if ($null -eq $FluxRapport) { return }
    $Octets = [Text.UTF8Encoding]::new($false).GetBytes(($Journal | ConvertTo-Json -Depth 100))
    $FluxRapport.SetLength(0)
    $FluxRapport.Position = 0
    $FluxRapport.Write($Octets, 0, $Octets.Length)
    $FluxRapport.Flush($true)
}

try {
    if (-not [string]::IsNullOrWhiteSpace($FichierRapport)) {
        $FichierRapport = [IO.Path]::GetFullPath($FichierRapport)
        if ((Test-DansChemin $FichierRapport $Repo) -or
            (Test-DansChemin $FichierRapport $RacineMoodle) -or
            (Test-DansChemin $FichierRapport 'C:\mycode\UCKK\moodledata')) {
            throw 'Choisir un rapport hors des sources et de Moodle.'
        }
        # Réserver le nouveau chemin AVANT mutation. Aucun rapport préexistant n'est écrasé.
        $FluxRapport = [IO.File]::Open($FichierRapport, [IO.FileMode]::CreateNew,
            [IO.FileAccess]::Write, [IO.FileShare]::Read)
        Ecrire-Journal
    }
    $Controle = Invoke-AssistantMoodle -Mode controle -Archive $ArchiveId -Operateur $OperateurId -Signature '-'
    $Journal.controle = $Controle.rapport
    $Journal.decision = 'Contrôle retourné'
    Ecrire-Journal
    if (-not $Appliquer) {
        Format-RapportVisible -Rapport $Controle.rapport
        Assert-RapportPositif -Resultat $Controle -Mode controle
        $Journal.termine_utc = [DateTime]::UtcNow.ToString('o')
        Ecrire-Journal
        return
    }

    # Afficher le contrôle avant la confirmation ; seul le JSON final va dans le pipeline.
    Write-Host (Format-RapportVisible -Rapport $Controle.rapport)
    Assert-RapportPositif -Resultat $Controle -Mode controle
    if ($Controle.rapport.action -ceq 'deja_integre') {
        $Journal.decision = 'Déjà intégré : aucune écriture'
        $Journal.termine_utc = [DateTime]::UtcNow.ToString('o')
        Ecrire-Journal
        Format-RapportVisible -Rapport $Controle.rapport
        return
    }
    $A = [int]$Controle.rapport.archiveid
    $O = [int]$Controle.rapport.operateur_id
    $Signature = [string]$Controle.rapport.signature
    Write-Host 'Moodle réel local ; fonds UCKK ; création du référentiel de compétences masqué et des pages de preuves, sans attribution.' -ForegroundColor Yellow
    $Formule = "INTEGRER COMPETENCES FR UCKK ARCHIVE $A OPERATEUR $O"
    if ($SansSauvegarde) {
        Write-Host 'Application sans sauvegarde : pas de restauration globale garantie après validation.' -ForegroundColor Yellow
        $Formule += ' SANS SAUVEGARDE'
    }
    else {
        Write-Host ("Sauvegarde déclarée vérifiée, SHA-256 : " + $PreuveSauvegarde.sha256)
    }
    $Reponse = Read-Host "Pour autoriser exactement cette action, saisir $Formule"
    if ($Reponse -cne $Formule) {
        $Journal.decision = 'Annulé par l''opérateur avant écriture'
        $Journal.termine_utc = [DateTime]::UtcNow.ToString('o')
        Ecrire-Journal
        Write-Host 'Intégration annulée. Aucune écriture métier.' -ForegroundColor Yellow
        return
    }
    # Confirmer que la preuve de sauvegarde n'a pas été déplacée ou modifiée durant le contrôle.
    if (-not $SansSauvegarde -and (
        -not (Test-Path -LiteralPath $PreuveSauvegarde.fichier -PathType Leaf) -or
        (Get-FileHash -LiteralPath $PreuveSauvegarde.fichier -Algorithm SHA256).Hash -ine $PreuveSauvegarde.sha256
    )) {
        throw 'La sauvegarde a changé depuis le premier contrôle ; aucune application.'
    }
    $Journal.decision = 'Application lancée ; résultat non encore confirmé'
    Ecrire-Journal
    $Resultat = Invoke-AssistantMoodle -Mode appliquer -Archive $A -Operateur $O -Signature $Signature
    $Journal.application = $Resultat.rapport
    $Journal.decision = 'Réponse de l''application reçue ; validation en cours'
    Ecrire-Journal
    Format-RapportVisible -Rapport $Resultat.rapport
    Assert-RapportPositif -Resultat $Resultat -Mode appliquer
    if ([long]$Resultat.rapport.archiveid -ne $A -or
        [long]$Resultat.rapport.operateur_id -ne $O -or
        [string]$Resultat.rapport.signature -ine $Signature) {
        throw 'La réponse finale diffère du contrôle confirmé ; vérifier avant toute relance.'
    }
    $Journal.decision = $(if ($Resultat.rapport.action -ceq 'cree') {
        'Création annoncée et réponse cohérente'
    } else { 'Déjà intégré : aucune nouvelle création annoncée' })
    $Journal.termine_utc = [DateTime]::UtcNow.ToString('o')
    Ecrire-Journal
}
catch {
    if ($Journal.decision -eq 'Application lancée ; résultat non encore confirmé' -or
        $Journal.decision -eq 'Réponse de l''application reçue ; validation en cours') {
        $Journal.decision = 'Échec ou état incertain après lancement : contrôler avant toute relance'
    } else { $Journal.decision = 'Interrompu avant application confirmée' }
    $Journal.termine_utc = [DateTime]::UtcNow.ToString('o')
    try { Ecrire-Journal } catch {}
    throw
}
finally { if ($null -ne $FluxRapport) { $FluxRapport.Dispose() } }
