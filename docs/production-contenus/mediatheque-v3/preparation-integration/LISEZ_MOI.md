# UCKK — préparation d'intégration de la médiathèque V3

**29 décembre 2026 · français · préparation éditoriale et diagnostic local. Aucun import.**

## État constaté sur le poste

Le rapprochement exécuté avec succès indique que les cinq fichiers de l'inventaire historique sont identiques à l'instantané fourni. Les quatre catalogues et le registre dérivé correspondent : 129 références, dont 68 en français, 58 dans une autre langue et 3 sans langue renseignée. Les références historiques sont préservées telles quelles ; leur conservation n'autorise pas leur diffusion ni leur traduction. La première production de fiches RC reste exclusivement française.

Le poste Moodle local dispose des fonds primaires actifs UCKK (1), UCC (2) et Math (3), sans pont entre fonds. Les 64 médias appartiennent au fonds UCKK. Ils ont 64 sources et 381 tags ; aucune œuvre externe, collection ni adhésion à une collection n'a été relevée à cet instant. Les 64 médias n'ont aucune adresse HTTP(S) exploitable dans les champs directs et les sources examinés. Les 129 références historiques n'ont donc pas été retrouvées **par ce test**. Ce constat ne signifie ni que les 64 sont tous des fichiers, ni que les 129 sont tous absents au sens métier.

## Les deux ensembles candidats

- [Inventaire externe candidat](inventaire_externe_candidat.json) et [méthode du catalogue historique](CATALOGUE_HISTORIQUE.md) : préservent intégralement les 129 identités et métadonnées du registre historique. Les correspondances de champs proposées sont à qualifier, les références non françaises sont conservées pour l'intégrité historique, et l'enveloppe n'est pas un manifeste actif.
- [Préparation des fiches RC](staging_fiches_rc.json) et [guide éditorial](PREPARATION_FICHES_RC.md) : 102 références vers les fichiers RC français déjà installés, avec leurs empreintes, relations aux 71 cours, ancrages et provenance. Il n'y a pas de deuxième copie de ces fiches ; tous les identifiants Moodle de destination restent inconnus.
- [Contrats natifs](CONTRATS_NATIFS.md) : bilan du code d'archive, des services et des conditions de sécurité de publication, établi sur l'instantané fourni.
- [Qualification des médias existants](QUALIFIER_MEDIAS_EXISTANTS.ps1) : complément de lecture seule ; l'assistant PHP ne modifie pas la base Moodle.

L'objectif est de qualifier **231 candidats éditoriaux**. Ce nombre n'est pas une prédiction du nombre de créations Moodle. Une référence peut déjà correspondre à un objet sans adresse directe ; un même document peut avoir plusieurs liens pédagogiques. Le rapprochement ne doit jamais remplacer un média simplement parce que son titre paraît identique.

## Contrôle complémentaire du fonds UCKK

Le script utilise la configuration locale existante et vérifie que le fonds primaire UCKK est toujours actif et correspond à l'identifiant local 1. Il vérifie les empreintes du registre historique, du catalogue V3 de travail et des 102 fiches locales. Il examine les métadonnées JSON du média, des sources et des versions sans afficher leur contenu, puis recherche les valeurs scalaires égales aux identifiants ou adresses du registre historique ou aux identifiants RC. Un indice dans une métadonnée n'est pas une reconnaissance d'identité.

Il compte les types, origines, statuts, visibilités et versions des médias. Lorsque le modèle de version courante est reconnu, il consulte uniquement les métadonnées des fichiers originaux via Moodle File API. Il compare les empreintes de fichier et tailles aux fiches RC de travail ; il n'ouvre ni n'exporte les octets des médias. Un fichier non trouvé dans la zone examinée ne prouve pas son absence dans toutes les zones Moodle. Une empreinte SHA-1 File API et la taille constituent un indice de correspondance à qualifier. La comparaison porte uniquement sur le Markdown V3 exact, pas une conversion ultérieure en HTML ou PDF.

Le rapport ne reproduit aucun titre, adresse URL, nom de fichier, donnée de compte utilisateur, texte libre de métadonnée ou configuration secrète. Il fournit des comptes et des identifiants connus. Le démarrage Moodle peut initialiser ses caches et composants ; aucune opération de création ou modification de contenu n'est présente dans le script. Un rapport JSON est créé seulement si le paramètre `-FichierRapport` est fourni, et jamais en écrasant un fichier existant.

## Conditions avant la publication

1. Identifier les indices concernant les 64 médias et examiner les autres cas, sans présumer d'une absence.
2. Rapprocher la cible serveur indépendamment si une publication serveur est envisagée. Les identifiants numériques de la base locale ne sont pas réutilisables sur le serveur par simple copie.
3. Qualifier les droits, le public cible, l'activité/archive et le fonds de destination ; les fiches et corrigés ne doivent pas être publiés ensemble.
4. Distinguer référence externe, œuvre externe, média et version de fichier. Utiliser les contrats natifs de `mod_uckkarchive` et le mécanisme de liaison pédagogique approprié, après validation de leurs signatures et de leur disponibilité effective.
5. Proposer un premier pilote sur une référence externe francophone et une fiche RC, avec identité explicite, droits et lecteur, état initial, plan de récupération, vérification et refus des ambiguïtés. Aucun pilote n'est réalisé par ce paquet.
6. Si le pilote est qualifié, étendre progressivement la production. Régulariser le manifeste **après** rapprochement et décision du propriétaire des données, puis préparer une simulation fiable qui ne traverse pas les fonds.

Le correctif temporaire du bogue PowerShell de l'Ops Console n'a pas été appliqué à son dépôt. Les scripts de publication historiques ne sont pas utilisés par ce paquet. Le contraste entre leurs contrats anciens et les fonds actuels impose de sécuriser un chemin de création additive avant toute application.

## Limites de validation

Projections et empreintes vérifiées contre les fichiers de travail et les archives déjà livrées. Les scripts complémentaires ont été relus statiquement ; PHP et PowerShell ne sont pas disponibles dans l'environnement de conception, donc ils restent à exécuter sur le poste. L'archive ne modifie ni le registre académique, ni les dossiers V2/V3, ni les fonds Moodle, ni le manifeste attendu. Elle ne transforme pas la proposition de réconciliation en autorisation de publication.
