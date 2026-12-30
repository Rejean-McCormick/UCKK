# UCKK — Première intégration directe dans Moodle

**29 décembre 2026 — premier lot d’intégration réel, pas de clone.**

Le dépôt source est `C:\mycode\UCKK\uckk-moodle`. La cible est le Moodle local réellement utilisé : `C:\mycode\UCKK\moodle\moodle`, avec le moteur exécutable dans `public`. Le script refuse une base ou une URL web qui n’est pas identifiée comme locale. Il ne contacte pas le serveur distant et ne modifie ni le code des plugins ni les réglages d’accès.

## Contenu du lot

- Référence historique **03- Intelligence Collective Organisée** : notice bibliographique externe, média de référence et source associée. L’adresse d’origine n’est pas téléchargée ni intégrée à un lecteur.
- **RC-TC-006 — Pluralité des connaissances et expertise située** : média de type document avec projection HTML du texte de la définition à la question de vérification, et sa source. Le code RC, son empreinte et les ancrages dans les trois cours TC102, TC104, TC106 restent en métadonnées. Le fichier Markdown original et les corrigés restent dans le dépôt éditorial. Il n’y a pas encore de version File API ni de lien pédagogique créé dans Moodle.

Les deux médias sont en état brouillon, visibilité restreinte, audience personnel, non indexés et non publics. Les sources reprennent les statuts de brouillon et la visibilité restreinte. Une notice externe est liée au média de référence par `externalworkid`. Aucun droit de diffusion n’est déduit.

## Conditions d’application

1. Fermer les opérations d’édition/import concurrentes le temps du lot, y compris les autres scripts de l’Ops Console. Le verrou de cet adaptateur ne bloque pas les autres éditeurs Moodle.
2. Le mode normal exige une sauvegarde récente, cohérente et effectivement récupérable de la base locale, hors du dépôt et de Moodledata. Sur décision explicite de l’opérateur, `-Appliquer -SansSauvegarde` est disponible ; ce choix est enregistré sans prétendre disposer d’une sauvegarde. Conserver également le point de restauration complet habituel (code/configuration/Moodledata). Le lot n’écrit pas dans File API. En dehors du mode explicite sans sauvegarde, si la base n’a pas de sauvegarde, la créer par la procédure MariaDB/MySQL habituelle avant application. Ne pas communiquer de mot de passe dans le clavardage ni mettre un dump dans Git.
3. Le contrôle identifie l'unique rattachement archive/cours/module/contexte des 64 médias existants du fonds primaire `uckk` (ou 66 pour le lot déjà intégré). Il ne suppose aucun code d'archive et vérifie l'activité hôte réelle, les 64 médias du socle, les capacités d’un administrateur local explicite et les classes PHP effectivement exécutées. Une empreinte différente, une ambiguïté, une collision de numéro ou un changement de données bloquent le lot. Le contrôle d’existence et d’empreinte d’un fichier de sauvegarde ne vérifie PAS son aptitude à la restauration : cet état doit être confirmé par l'opérateur.

Le lanceur appelle d'abord le contrôle (sans création métier), et **-Appliquer** appelle réellement les classes natives après contrôle frais, sauvegarde déclarée vérifiée ou choix explicite sans sauvegarde, confirmation interactive et signature d’état. Le reçu d’exécution doit être conservé hors dépôt. Les commandes sont dans la réponse d’accompagnement.

## Deltas attendus après application

| Table | Avant | Après |
|---|---:|---:|
| Médias | 64 | 66 |
| Sources | 64 | 66 |
| Œuvres externes | 0 | 1 |
| Versions | 64 | 64 |
| Étiquettes | 381 | 381 |
| Collections | 0 | 0 |
| Rattachements de collections | 0 | 0 |
| Fonds | 3 | 3 |
| Ponts entre fonds | 0 | 0 |

Le script compare les empreintes de chaque ligne préexistante des dix tables concernées avant validation de la transaction. Les fichiers Moodle ne sont ni déposés ni supprimés. Les classes natives normalisent les données et l’adaptateur relit les champs persistés, les identifiants, les liens et l’état non public. La source peut ne pas conserver certains champs facultatifs absents du schéma ; le lien œuvre/média contrôlé reste `media.externalworkid`. Aucune table parallèle n'est créée.

## Reprise et retrait

En cas de refus de contrôle ou d’erreur d’application, conserver le rapport et ne pas relancer aveuglément. Une transaction non validée doit être annulée par Moodle ; les compteurs auto-incrémentés peuvent avoir avancé. Le résultat peut être incertain en cas d’interruption du processus ou de perte du reçu. La relance en mode contrôle reconnaît les cinq UUID stables et vérifie leurs champs ; le lanceur n’applique rien si le lot complet est déjà conforme. Il s’arrête devant un lot partiel ou modifié.

Une fois la transaction validée, il n’y a pas de restauration globale automatique : le reçu contient les identifiants, UUID et empreintes des cinq lignes. Un retrait fonctionnel ciblé doit utiliser la suppression logique native après vérification de l’identité, de l'état, des dépendances et des droits ; ne jamais purger les fichiers ni restaurer aveuglément une base qui a évolué. Aucun script de retrait automatique n’est fourni pour cette première étape.

## Pourquoi le fichier RC est reporté

Le code examiné de `mod/uckkarchive/lib.php` résout les identifiants numériques de média avant les identifiants de version, ce qui peut créer des collisions dans le contrôle des fichiers. Le présent lot refuse un nouveau numéro déjà utilisé par une version ou un fichier de l'archive. Ce garde-fou ne répare pas les problèmes structurels du contrôle de téléchargement, ni ne démontre toutes les politiques par rôle. Tant que celles-ci ne sont pas vérifiées/corrigées sur la plateforme, ne pas ajouter le fichier original ou activer la publication automatique.

## Contrôle réalisé ici

Analyse statique des classes, du schéma et des documents éditoriaux fournis ; pas de PHP, ni PowerShell, ni instance Moodle exécutable dans l’environnement de rédaction. Le lanceur vérifie la syntaxe PHP avec l’interpréteur local. Les compatibilités de schéma et la transaction réelle ne sont pas attestées avant le premier retour de la plateforme. Les contenus existants, les cours et les fonds UCC/Math ne sont pas ciblés. Aucune publication serveur n’est proposée par ce paquet.

## Correctif de rattachement

Le code historique UCKK-MEDIATHEQUE peut être absent ou non unique. Le rapport expose les groupes de rattachement et les noms/codes/statuts des archives correspondantes. Si plusieurs groupes existent, l’intégration s’arrête sans élire arbitrairement un hôte. Une référence à la fonction de calcul d’empreinte du reçu a également été corrigée. Aucun élargissement des droits ou du périmètre des écritures.

## Option sans sauvegarde

À la demande de l’opérateur, le lanceur accepte `-Appliquer -SansSauvegarde`, sans `-SauvegardeBase` ni `-SauvegardeVerifiee`. La confirmation interactive ajoute les mots SANS SAUVEGARDE. Le rapport enregistre l’absence de sauvegarde. Les contrôles, la transaction native, les limites de périmètre, les vérifications des lignes précédentes et les identifiants stables restent identiques. La transaction protège contre des écritures partielles non validées ; elle ne remplace pas une sauvegarde après validation ni en cas d’incident de stockage.
