# UCKK — Raccordement des 71 cours francophones

29 décembre 2026. Lot 03, sur le Moodle réel local. Les deux intégrations précédentes ont été validées : 234 médias, 234 sources, 68 œuvres externes, 64 versions et 128 enregistrements de fichiers d'archive.

## Contenu du lot

- 71 collections natives de médias, une par code de cours, dans le fonds UCKK et dans l'archive hôte existante (1), avec statut brouillon et visibilité restreinte.
- 347 appartenances aux collections correspondant exactement aux 102 fiches RC déjà intégrées.
- 418 ancrages pédagogiques conservés dans les métadonnées et dans 71 pages Moodle masquées, une par cours, placée dans la section existante 8 (Archive). Les pages signalent le fichier éditorial V2, son empreinte, les liens natifs vers les fiches RC et les références R à qualifier.
- 408 lignes du reçu réel des intégrations précédentes à vérifier par UUID et empreinte SHA-256. Les cours doivent exister, avoir les codes exacts en identifiant et nom court, le format UCKK et les neuf sections natives.

Les collections restent rattachées à leur véritable archive hôte, pas à une autre activité inventée. Le code et l'identifiant Moodle du cours cible figurent dans leurs métadonnées. L'index se trouve réellement dans le cours cible et ses liens pointent vers l'archive d'origine : ils ne contournent aucun contrôle d'accès.

Aucun lien historique n'est ajouté sur une simple similitude : l'audit des références documentaires n'a établi aucune égalité exacte d'adresse avec les 68 notices historiques francophones importées. Les 61 autres références restent hors de ce lot. Aucune nouvelle langue n'est produite.

## Exécution et effets

Installer sous `docs/production-contenus/mediatheque-v3/raccordement-cours`. Exécuter `RACCORDER_COURS_FR.ps1 -Appliquer -SansSauvegarde -ArchiveId 1 -OperateurId 2 -FichierRapport <nouveau chemin>`. La formule demandée est :

```
RACCORDER COURS FR UCKK ARCHIVE 1 OPERATEUR 2 SANS SAUVEGARDE
```

Le lanceur valide la syntaxe des trois scripts PHP avec le PHP local, fait un contrôle réel, puis demande la confirmation avant écriture. Le pilote recontrôle l'état en transaction et emploie les API natives pour créer les collections, appartenances et pages. Aucun import externe, serveur distant, changement de visibilité des cours ou des médias, fichier de version ou écrasement d'activité. Les séquences des sections 8, les contextes, événements et caches Moodle liés aux nouvelles pages sont mis à jour par Moodle. Ne pas administrer ou modifier les cours simultanément : le verrou d'intégration ne couvre pas toutes les actions interactives.

On attend exactement 71 nouvelles collections, 347 jonctions, 71 nouveaux modules Page. Les 234 médias, 234 sources, 68 œuvres, 64 versions et 128 enregistrements de fichiers d'archive restent inchangés. Les comptes de pages dans Moodle peuvent inclure des pages déjà existantes.

Le choix d'intégrer sans sauvegarde est celui de l'opérateur ; une transaction ne garantit pas de restauration globale après validation ou incident de stockage. En cas de blocage, ne pas contourner les contrôles et transmettre le rapport. Cet adaptateur est nouveau ; sa cohérence éditoriale et ses appels ont été vérifiés statiquement, non par exécution sur Moodle. 

## Limites et décisions éditoriales

Les pages sont masquées (non visibles et sans suivi d'achèvement). Les collections sont restreintes, mais le code de la liste interne UCKK ne filtre pas tous les titres/compteurs de collections selon leur visibilité. Leur intitulé se limite donc au code de cours et à « Ressources V3 (préparation) », et leur description ne contient aucune matière. Les notices membres conservent leur restriction et leur accès natif ; on ne promet pas l'invisibilité totale de l'enveloppe de collection.

La correction structurelle préexistante concernant les collisions d'identifiants média/version et les contrôles des fichiers reste à faire avant dépôt de versions ou ouverture de contenus. Ce lot n'est pas la publication des 426 leçons, 213 cas, 710 exercices ni des évaluations ; il établit leurs futurs points d'accès en respectant l'architecture des neuf sections.

## Correctif 1 — reprise après la première tentative

Le premier lancement a reconnu les 71 cours et vérifié les 408 lignes antérieures ; il s'est arrêté avant validation sur la relecture de la page UCKK-AS201. Les constantes Moodle de format peuvent être textuelles. Le contrôle compare maintenant le même type des deux côtés, sans modifier les vérifications des chaînes de contenu. Il signale le champ exact, les longueurs et empreintes si un écart subsiste. Aucune page existante n'est modifiée.

En reprise, si le lot n'est pas déjà complet, le pilote exige le retour aux comptes constatés avant la première tentative : aucun membre, aucune collection, aucune page, 332 modules et 4 675 options de format. En cas de nouvel échec il vérifie l'annulation sur les tables suivies lorsqu'elles peuvent être relues. Cet indicateur ne constitue pas une garantie de restauration globale.
