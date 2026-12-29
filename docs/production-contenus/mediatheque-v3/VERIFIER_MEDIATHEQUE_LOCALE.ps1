# Diagnostic local en lecture seule. Aucun appel Moodle, réseau, SQL ou publication.
[CmdletBinding()]
param(
    [string] $Configuration = 'C:\mycode\UCKK\UCKK_ops_console\config\uckk-ops-console.config.json',
    [string] $CheminManifeste = ''
)
$ErrorActionPreference = 'Stop'

function Lire-Propriete {
    param($Objet, [string[]]$Noms)
    if ($Objet -is [System.Collections.IDictionary]) {
        foreach ($Nom in $Noms) {
            if ($Objet.Contains($Nom)) {
                return ,$Objet[$Nom]
            }
        }
    }
    return $null
}

function Normaliser-Identifiant {
    param([string]$Valeur)
    $Texte = $Valeur.Trim().ToLowerInvariant().Normalize(
        [Text.NormalizationForm]::FormD
    )
    $Texte = [regex]::Replace($Texte, '\p{Mn}', '')
    return ([regex]::Replace($Texte, '[^a-z0-9]+', '-')).Trim('-')
}

$Rapport = [ordered]@{
    mode = 'Lecture seule'
    configuration = $Configuration
    configuration_presente = $false
    source_chemin = ''
    manifeste = ''
    manifeste_present = $false
    empreinte_sha256 = $null
    octets = $null
    enveloppe = $null
    entrees = $null
    minimum_configure = $null
    protection_source_partielle = $null
    titres_absents = $null
    identifiants_explicites_absents = $null
    identifiants_normalises_absents = $null
    groupes_identifiants_doublons = $null
    adresses_absentes = $null
    adresses_http_invalides = $null
    groupes_adresses_doublons = $null
    langues_fr_explicites = $null
    langues_autres_ou_absentes = $null
    avertissements = @()
    decision = 'Pas de publication : validation et rapprochement requis.'
}

try {
    if (Test-Path -LiteralPath $Configuration -PathType Leaf) {
        $Rapport.configuration_presente = $true
        $Config = Get-Content -LiteralPath $Configuration -Raw -Encoding utf8 |
            ConvertFrom-Json -AsHashtable -Depth 100 -NoEnumerate
        $Section = Lire-Propriete $Config @('mediatheque')
        $Rapport.minimum_configure = Lire-Propriete $Section @('minimumExpectedItems')
        $Rapport.protection_source_partielle = Lire-Propriete $Section @('protectAgainstPartialSource')

        if (-not $CheminManifeste) {
            $CheminManifeste = [string](Lire-Propriete $Section @('manifestPath'))
            if ($CheminManifeste) {
                $Rapport.source_chemin = 'Configuration existante'
            }
        }
    }
    if ($CheminManifeste -and -not $Rapport.source_chemin) {
        $Rapport.source_chemin = 'Chemin explicitement fourni'
    }
    if (-not $CheminManifeste) {
        $CheminManifeste = 'C:\mycode\UCKK\uckk-moodle\content\mediatheque\mediatheque.catalog.json'
        $Rapport.source_chemin = 'Chemin documentaire non confirmé'
        $Rapport.avertissements += 'Configuration absente ou chemin non renseigné : le chemin documentaire ne prouve pas la source active.'
    }
    if (-not [IO.Path]::IsPathFullyQualified($CheminManifeste)) {
        throw 'Chemin relatif : fournir le chemin absolu confirmé avec -CheminManifeste.'
    }
    $Rapport.manifeste = $CheminManifeste
    if (Test-Path -LiteralPath $CheminManifeste -PathType Leaf) {
        $Rapport.manifeste_present = $true
        $Rapport.empreinte_sha256 = (Get-FileHash -LiteralPath $CheminManifeste -Algorithm SHA256).Hash
        $Rapport.octets = (Get-Item -LiteralPath $CheminManifeste).Length
        $Racine = Get-Content -LiteralPath $CheminManifeste -Raw -Encoding utf8 |
            ConvertFrom-Json -AsHashtable -Depth 100 -NoEnumerate
        if ($Racine -is [System.Collections.IDictionary]) {
            $Entrees = $null
            foreach ($Cle in @('entries','items','references','media','resources','records')) {
                if ($Racine.Contains($Cle)) {
                    $Entrees = $Racine[$Cle]
                    $Rapport.enveloppe = $Cle
                    break
                }
            }
            if (-not $Rapport.enveloppe) {
                throw 'Enveloppe non reconnue : vérifier le format réel avant toute action.'
            }
        } elseif ($Racine -is [System.Collections.IList]) {
            $Entrees = $Racine
            $Rapport.enveloppe = 'Tableau racine'
        } else {
            throw 'Le JSON ne contient pas un catalogue exploitable.'
        }
        if ($Entrees -isnot [System.Collections.IList]) {
            throw 'Les entrées ne constituent pas un tableau : vérifier le format réel.'
        }
        $Rapport.entrees = @($Entrees).Count

        $Identifiants = [System.Collections.Generic.List[string]]::new()
        $Adresses = [System.Collections.Generic.List[string]]::new()
        $Rapport.titres_absents = 0
        $Rapport.identifiants_explicites_absents = 0
        $Rapport.identifiants_normalises_absents = 0
        $Rapport.adresses_absentes = 0
        $Rapport.adresses_http_invalides = 0
        $Rapport.langues_fr_explicites = 0

        foreach ($Entree in $Entrees) {
            if ($Entree -isnot [System.Collections.IDictionary]) {
                throw "Une entrée n'est pas un objet JSON."
            }
            $Titre = ([string](Lire-Propriete $Entree @('title','name','label'))).Trim()
            $Identifiant = ([string](Lire-Propriete $Entree @('slug','key','id','idnumber'))).Trim()
            $Adresse = ([string](Lire-Propriete $Entree @('url','href','externalUrl','link'))).Trim()
            $Langue = ([string](Lire-Propriete $Entree @('language','lang','locale'))).Trim()

            if (-not $Titre) { $Rapport.titres_absents++ }
            if (-not $Identifiant) {
                $Rapport.identifiants_explicites_absents++
                $Identifiant = $Titre
            }
            $Normalise = Normaliser-Identifiant $Identifiant
            if (-not $Normalise) {
                $Rapport.identifiants_normalises_absents++
            } else {
                $Identifiants.Add($Normalise)
            }
            if (-not $Adresse) {
                $Rapport.adresses_absentes++
            } else {
                $Adresses.Add($Adresse)
                $Uri = $null
                if (-not [uri]::TryCreate($Adresse, [UriKind]::Absolute, [ref]$Uri) -or $Uri.Scheme -notin @('http','https')) {
                    $Rapport.adresses_http_invalides++
                }
            }
            if ($Langue -match '^fr(?:[-_]|$)') {
                $Rapport.langues_fr_explicites++
            }
        }
        $Rapport.langues_autres_ou_absentes = $Rapport.entrees - $Rapport.langues_fr_explicites
        $Rapport.groupes_identifiants_doublons = @(
            $Identifiants | Group-Object -CaseSensitive | Where-Object Count -gt 1
        ).Count
        $Rapport.groupes_adresses_doublons = @(
            $Adresses | Group-Object -CaseSensitive | Where-Object Count -gt 1
        ).Count
        $Minimum = 0
        if ($null -ne $Rapport.minimum_configure -and
            [int]::TryParse([string]$Rapport.minimum_configure, [ref]$Minimum) -and
            $Rapport.entrees -lt $Minimum) {
            $Rapport.avertissements += 'Le nombre est inférieur au seuil configuré : ne pas appliquer.'
        }
        if ($Rapport.entrees -le 5) {
            $Rapport.avertissements += 'Catalogue très petit : possible source partielle, à rapprocher de la cible.'
        }
        if ($Rapport.groupes_identifiants_doublons -gt 0 -or
            $Rapport.groupes_adresses_doublons -gt 0 -or
            $Rapport.titres_absents -gt 0 -or
            $Rapport.identifiants_normalises_absents -gt 0 -or
            $Rapport.adresses_http_invalides -gt 0) {
            $Rapport.avertissements += 'Anomalies potentielles : utiliser le validateur officiel et examiner les doublons.'
        }
        if ($Rapport.adresses_absentes -gt 0) {
            $Rapport.avertissements += 'Vérifier que chaque référence externe possède une adresse ; les objets internes suivent un circuit distinct.'
        }
    } else {
        $Rapport.avertissements += 'Manifeste absent à ce chemin. Ne pas constituer une source de remplacement depuis le paquet éditorial.'
    }
} catch {
    # Aucun extrait d'entrée ni contenu de configuration dans le rapport.
    $Rapport.avertissements += 'Lecture ou structure non reconnue : vérifier localement le fichier et le format. Aucun changement effectué.'
}
$Rapport | ConvertTo-Json -Depth 8
