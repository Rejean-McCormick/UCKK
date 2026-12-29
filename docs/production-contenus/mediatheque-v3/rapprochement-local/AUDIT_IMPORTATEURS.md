# Audit des voies de récupération et de publication

**Source :** fichiers des instantanés `UCKK_Code_snapshot.zip` et `UCKK-Ops-Console_Code_snapshot.zip` contenus dans le SmartDump fourni. Constats de code documentaire, non vérifications de la version installée.

## Frontières de la médiathèque

`mod/uckkarchive/docs/27_media_library_partition_and_bridges.md` définit les fonds UCKK, UCC et Math séparés par défaut. Le fonds d'origine est porté par `uckkarchive_media.libraryid` ; les affectations aux sites utilisent `uckkarchive_library_site` ; les ponts directionnels à un saut sont dans `uckkarchive_library_bridge`. Un média partagé n'est pas copié. Les comptes de la vérification Ops Console sont globaux et ne permettent pas d'attribuer les 64 médias à UCKK.

`mod/uckkarchive/db/install.xml` décrit les champs `uckkarchive_media.sourceurl`, `uckkarchive_media_source.mediaid` et `sourceurl`. Le rapprochement examine les deux emplacements et toutes les sources liées, y compris les sources de médias non publics. Il ne modifie pas de données ni ne revendique une visibilité. `public_mediatheque_repository.php` et `media_policy.php` traitent la qualification publique, laquelle ne se réduit pas à une adresse externe.

## Ancien import des références externes

`tools/Import-UckkPlayExternalRefs.ps1` demeure un élément historique important. Le code de son helper `validate_columns()` attend notamment des champs historiques de média/source/tag qui ne correspondent pas tous à l'actuel `install.xml` dans l'instantané. Les fonctions de recherche `find_media` et `find_external_work` utilisent une portée d'archive mais pas de fonds d'origine ; les opérations d'application fixent des statuts de publication. Les identifiants d'archive et de cours par défaut ne doivent pas être réutilisés sans décision explicite. Aucun mode d'application n'a été exécuté.

Dans `modules/mediatheque/UckkOps.Mediatheque.Moodle.psm1` de l'Ops Console, `find_record_by_candidates_uckk()` sélectionne un premier résultat sur un champ unique avec `IGNORE_MULTIPLE`, sans contraindre systématiquement le fonds ni l'archive. `upsert_media_uckk()` peut modifier des champs de contexte du média trouvé. Le circuit historique ne fournit donc pas encore les garanties d'un rapprochement sûr pour plusieurs fonds. Une simulation seule ne démontre pas que les identités et permissions seront préservées. Ne pas utiliser ces fonctions en application pour résoudre le présent diagnostic.

Le problème PowerShell `return if` signalé sur le poste se situe dans `Get-UckkMediathequeActionName` (trois occurrences) et `Get-UckkMediathequeTargetName` (une). La copie temporaire corrigée a permis la vérification sans modifier le module installé ; la correction permanente reste à proposer et tester séparément.

## Export et fiches locales

Le module d'archive documente `uckkarchive_export_v2`. Les services `classes/external/export_media.php` et `export_collection.php` exigent des capacités et enregistrent des opérations d'export ; ils ne constituent pas une simple vue de comparaison globale en lecture seule. La médiathèque publique filtre par fonds et politiques. Aucun outil global existant de rapprochement strict par URL sans écriture n'a été identifié dans les instantanés examinés.

Les 102 fiches RC sont des documents pédagogiques locaux, pas des liens externes. Le mécanisme d'import de fichiers `tools/uckk-ops/import/Import-UckkArchiveMedia.ps1` et `import_uckkarchive_media.php` utilise Moodle File API, les versions et un inventaire de fichiers. Le code documenté n'admet pas automatiquement l'inventaire éditorial V3 comme format d'import. En mode application, l'outil peut créer une archive de site selon ses paramètres ; ne pas le lancer sans portée, format, droits et décision d'archive explicites.

## Décisions à prendre après le rapport

1. Identifier les correspondances exactes, possibles, ambiguës et absentes du rapprochement ; préciser la portée par fonds, sans soustraire deux comptes globaux.
2. Vérifier la situation serveur séparément, sans publier ni remplacer le manifeste.
3. Faire une sauvegarde adaptée avant tout changement de données autorisé ; choisir et documenter le fonds de destination et les droits.
4. Mettre en œuvre un rapprochement non destructif qui refuse les conflits d'identité et de fonds, vérifie les permissions, conserve la provenance et trace précisément les créations/réutilisations.
5. Pour les fiches RC : valider le contenu, séparer les corrigés, choisir la représentation de fichier/référence et les associations aux cours par les contrats du propriétaire Moodle. Préparer une simulation dédiée ; ne pas transformer les fichiers locaux en URL inventées.
