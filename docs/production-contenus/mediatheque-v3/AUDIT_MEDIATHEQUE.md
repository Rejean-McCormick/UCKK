# UCKK — Médiathèque : constat documentaire et préparation éditoriale V3

**Date : 29 décembre 2026. Statut : diagnostic d'un instantané fourni, sans interrogation de Moodle en fonctionnement.**

## Décision

Ne pas créer une deuxième médiathèque UCKK, un nouveau registre académique, ni une table parallèle. Les fiches RC de ce paquet sont des objets de travail éditorial, conservés dans `docs/production-contenus/mediatheque-v3`. Elles ne sont pas des enregistrements Moodle, des Kristals reconnus ou des références déjà publiées. La matrice existante demeure l'autorité du rapprochement entre cours et références R ; le registre académique demeure celle des codes et intitulés officiels.

## Documents vérifiés

Les constats proviennent de `CONTEXTE_IA_UCKK_UCC_MOODLE_SWITCHER.md` et des contenus de `kOA_SMARTDUMP_42d31a09-5579-4d27-abc5-ca1070a75866.zip`, en particulier les instantanés `smartdump/UCKK_Code_snapshot.zip` (1 071 entrées) et `smartdump/UCKK-Ops-Console_Code_snapshot.zip` (61 entrées).

| Document ou code effectivement consulté | Constat |
|---|---|
| `CONTEXTE_IA_UCKK_UCC_MOODLE_SWITCHER.md`, § 11 et § 26 | Workflow déclaratif, absence précédemment signalée du manifeste du snapshot de septembre, obligation de vérifier son existence réelle. |
| `UCKK-Ops-Console/docs/08_MEDIATHEQUE_CONTRAT.md` | Source de vérité des références : manifeste configuré ; séquence manifeste, simulation, appliquer, vérifier ; éviter reconstruction totale et source partielle. |
| `UCKK-Ops-Console/config/uckk-ops-console.config.example.json` | Exemple de configuration : chemin `content/mediatheque/mediatheque.catalog.json` du dépôt, seuil minimal illustratif de 100 entrées et protection contre source partielle. Ce n'est pas la configuration active du poste. |
| `UCKK-Ops-Console/modules/mediatheque/UckkOps.Mediatheque.Manifest.psm1` | Lecture des enveloppes `entries`, `items`, `references`, `media`, `resources`, `records` et de tableaux ; normalisation des identifiants, vérification HTTP(S), détection de doublons et contrôle du nombre d'entrées. |
| `UCKK-Ops-Console/modules/mediatheque/UckkOps.Mediatheque.Moodle.psm1` | Le code distingue vérification, simulation et application ; l'assistant PHP prévu rapproche les œuvres externes, médias et sources. Son exécution n'a pas été testée ; aucun appel dans ce paquet. |
| `UCKK/docs/DOC_mediatheque_explorateur.md` et `UCKK/mod/uckkarchive/docs/25_mediatheque_public_explorer.md` | Nom public, propriété des données et politiques, surface publique et relations ; le module d'archive filtre, la composante publique présente. |
| `UCKK/mod/uckkarchive/classes/local/public_mediatheque_repository.php` | Code de recherche et de visibilité publique, contrôle par `media_policy`, filtrage des restrictions et protocoles culturels, qualification de la portée de bibliothèque. |
| `UCKK/mod/uckkarchive/classes/local/public_mediatheque_service.php` et `UCKK/local/uckk/mediatheque_add.php` | Le service normalise les objets publics, droits et visibilité ; la route d'ajout demande authentification et capacités du module d'archive. |
| `UCKK/mod/uckkarchive/db/install.xml` | Tables existantes pour médias, versions, sources, collections et adhésions, associations, mots-clés, œuvres externes et repères. |
| `UCKK/mod/uckkarchive/docs/28_standalone_mediatheque_boundary.md` | Médiathèque kOA privée distincte de Moodle ; échanges explicites ; format d'export UCKK `uckkarchive_export_v2` décrit comme contrat natif, pas une autorisation de publier. |

La date dans le contexte et celle de l'archive sont des repères historiques. La présence du code dans l'instantané n'atteste ni de son activation ni de son bon fonctionnement sur le poste actuel.

## Architecture et frontières existantes

```mermaid
flowchart TD
  E["Travail éditorial : fiches RC en français"] --> V["Revue : exactitude, droits, accès"]
  V --> Q{"Objet qualifié ?"}
  Q -->|"Non"| E
  Q -->|"Oui, référence externe avec URL vérifiée"| M["Manifeste Médiathèque existant"]
  Q -->|"Oui, document interne"| A["Circuit autorisé du module d'archive à confirmer"]
  M --> S["Simulation Ops Console"]
  S --> P{"Validation de la simulation"}
  P -->|"Après approbation"| A
  A --> D["mod_uckkarchive : données, fichiers, droits et politiques"]
  D --> L["local_uckk : surface publique filtrée"]
  D --> R["Vérification et rapport"]
```

Les flèches représentent le circuit de qualification proposé et les responsabilités documentées, pas une intégration déjà réalisée. Un document interne et un lien externe ne suivent pas nécessairement le même circuit ; ne jamais fabriquer une URL de publication pour satisfaire le contrat.

## Divergence bloquant une publication automatique

Le chemin attendu dans l'instantané UCKK est `content/mediatheque/mediatheque.catalog.json`. La recherche de ce chemin exact dans les 1 071 entrées de l'archive UCKK n'a retourné aucun fichier. Le contexte fourni signalait déjà une divergence de ce type. Ce résultat ne permet pas de déduire l'état de `C:\mycode\UCKK\uckk-moodle` aujourd'hui.

La présence de catalogues historiques dans `data/play_inventory` ou de registres spécifiques UCC/Math n'est pas une preuve qu'ils constituent le manifeste complet de la Médiathèque UCKK. Ne pas se servir d'un catalogue partiel pour remplacer l'état actuel. Ne pas importer les fiches V3 comme une liste externe : elles sont des textes pédagogiques locaux, sans URL publique reconnue.

Le script local `VERIFIER_MEDIATHEQUE_LOCALE.ps1` inspecte la configuration et le manifeste en lecture seule. Il fournit le chemin examiné, l'empreinte, les comptes, la forme et les anomalies manifestes. Il ne collecte pas les titres ni les adresses individuelles ; il ne se connecte ni à la base de données ni au serveur, et ne prétend pas reproduire tout le validateur officiel. Son résultat permet de préparer la prochaine décision sans modifier quoi que ce soit.

## Qualification et rapprochement avant diffusion

1. Valider chaque fiche française et sa provenance, séparer les corrigés. L'identifiant RC est une clé éditoriale stable, distincte des identifiants Moodle ou Kristal.
2. Vérifier configuration réelle, manifeste complet et minimum configuré ; comparer aux comptes de la cible à l'aide du circuit de vérification prévu par Ops Console, sans effacement ni reconstruction.
3. Réconcilier les références éditoriales R avec les références existantes d'après identifiants, adresses et versions effectivement vérifiées. Une traduction ou synthèse française n'est pas l'œuvre originale. Vérifier le droit de diffusion.
4. Déterminer, pour chaque ressource approuvée, si elle relève d'un document d'archive interne servi par Moodle File API, d'une référence externe authentique, ou d'une activité Moodle. Ne pas traiter un texte Markdown local comme un URL externe.
5. Confirmer bibliothèque d'origine, visibilité, droits et public cible auprès du propriétaire des données. Ne pas déduire une autorisation de publication de la seule présence d'un lien dans un cours.
6. Préparer une modification additive de la vraie source, puis passer par simulation ; contrôler les nombres avant et après, les créations et rapprochements, les refus et avertissements.
7. Appliquer seulement après validation explicite de la simulation ; vérifier le résultat par les surfaces autorisées et contrôler que les contenus existants ont été préservés.

Le présent paquet s'arrête aux fiches, relations éditoriales et contrôles hors publication. Aucun manifeste de remplacement, patch de base de données, code d'import automatique, ajout de politique ou modification d'activité Moodle.
