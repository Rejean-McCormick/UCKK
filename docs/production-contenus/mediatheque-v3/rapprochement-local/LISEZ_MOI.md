# Rapprochement local des références historiques et des médias Moodle

**29 décembre 2026 — diagnostic local en lecture seule — aucun import.**

## Situation observée

Le manifeste configuré `content/mediatheque/mediatheque.catalog.json` est absent du poste, et la commande Git sur ce chemin n'a montré aucun historique dans les références accessibles. En revanche, l'inventaire historique `data/play_inventory` subsiste.

La vérification officielle Ops Console, après correction temporaire de quatre instructions PowerShell `return if`, a réussi sur le poste de Réjean : 64 médias, 64 sources, 381 tags, aucune œuvre externe, aucune collection ni association à une collection. Ces comptes sont ceux des tables globales, pas ceux du fonds UCKK public. La correction du module source n'a pas été appliquée.

Dans l'instantané fourni, les quatre catalogues historiques et le registre dérivé correspondent exactement : 129 identités distinctes, 129 adresses exactes distinctes, aucune entrée sans titre ou adresse. Localement, il faut vérifier que les fichiers correspondent toujours à cet instantané. Une soustraction entre 129 et 64 ne donne pas une liste de références à importer.

## Exécution

Lancer `RAPPROCHER_MEDIATHEQUE.ps1` depuis PowerShell 7. Il utilise la configuration **locale** existante de l'Ops Console (`paths.localMoodleRoot` et `moodle.localPhpPath`). Il ne contacte pas la cible serveur et n'emploie pas les anciens scripts d'application. Il lance un assistant PHP avec Moodle en mode CLI. Comme dans le vérificateur officiel, le démarrage Moodle peut initialiser ses composants locaux ; le code du diagnostic effectue seulement des lectures.

Pour afficher uniquement la synthèse, utiliser le paramètre `-Resume`. Pour créer un rapport complet à joindre à une prochaine discussion, spécifier aussi `-FichierRapport` avec le chemin d'un nouveau fichier JSON. Ce fichier n'est pas écrasé s'il existe déjà. Il ne s'agit pas d'une source d'import.

## Interprétation

- **URL exacte** : même chaîne HTTP(S), après retrait d'espaces extérieurs, dans le champ `sourceurl` du média ou d'une source liée par `mediaid`.
- **Variante YouTube** : même identifiant vidéo dans des formats d'adresse reconnus. C'est un indice, jamais une identité métier ni une validation de doublon. Des paramètres ou passages peuvent différer.
- **Non retrouvé par le test** : ni URL exacte ni variante YouTube reconnue ; une adresse différente, une autre relation ou une migration peut encore représenter la même œuvre.
- **Média hors rapprochement** : média existant dont les adresses ne correspondent à aucun élément de cet inventaire historique. Il peut être légitime et doit être préservé.
- **Sans URL HTTP(S)** : possiblement contenu interne, source sans adresse exploitable ou autre situation. Ne pas supprimer.
- **Ambiguïté** : plusieurs médias associés à la même référence, ou plusieurs références associées au même média. Examiner individuellement.
- **Contexte** : fonds d'origine (si la colonne existe), archive, statut, visibilité, lien à une œuvre externe, indice de filtrage public de base. Cet indice ne reproduit pas les décisions du service public et ne résout pas les ponts inter-fonds.

Le script compare les quatre fichiers source et le registre dérivé, vérifie les identifiants et adresses, renseigne leurs empreintes, lit les seuls champs pertinents des médias/sources et décompte les tables du module. Aucun titre ou URL individuel de Moodle, mot de passe, donnée utilisateur ou contenu des médias n'est affiché ou conservé dans le rapport. Les identifiants historiques validés par leur forme et les identifiants numériques Moodle sont présents dans le rapport complet afin de permettre un rapprochement administratif.

## Portée et limites

L'archive livre le diagnostic, pas un manifeste de remplacement ni un script d'application. Aucun accès HTTP, changement de statut, upsert, ajout de collection, changement de fonds ou création de contenu n'est déclenché. Les droits et l'identité métier doivent être vérifiés. Les données lues ne constituent pas nécessairement une vue transactionnelle à un instant unique. Le contrôle détecte un changement des comptes au cours de la lecture, pas toutes les modifications concurrentes.

Les scripts ont fait l'objet d'une vérification structurelle et d'une revue du schéma de l'instantané. PHP et PowerShell ne sont pas installés dans l'environnement de préparation ; l'exécution du nouveau rapprochement reste à réaliser sur le poste. Le succès de la vérification officielle antérieure n'est pas un test d'exécution de ce nouveau code.
