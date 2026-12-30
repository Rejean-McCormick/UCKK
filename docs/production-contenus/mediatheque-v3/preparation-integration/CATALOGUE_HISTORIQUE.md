# Proposition de reconstitution documentaire — références externes historiques

**État :** préparation éditoriale non directement importable, à qualifier.  
**Date :** 29 décembre 2026.

Le registre dérivé `data/play_inventory/uckk_play_reference_registry.json` et les quatre catalogues qui l'alimentent ont été comparés ensemble. Chaque objet de registre correspond exactement à l'objet de son catalogue d'origine, modulo le champ de provenance `_source_catalog` ajouté au registre. Le registre compte 129 références, toutes différentes par identifiant historique, adresse HTTP(S) normalisée par retrait des espaces extérieurs et minuscule (contrôle de doublons du module Ops Console), et slug normalisé selon le module fourni. Aucune référence de ce corpus ne disparaît pendant cette reconstitution.

Le résumé local fourni le 29 décembre confirme l'égalité des cinq empreintes avec l'instantané, mais ne confirme pas l'absence des œuvres sous toute autre représentation. Les 64 médias du fonds UCKK observés n'ont pas d'adresse HTTP(S) dans les champs `sourceurl` des médias et sources. Il n'y a ni œuvre externe ni collection globale ; les fonds 2 (UCC) et 3 (Math) sont distincts. Ces constats n'autorisent ni une mise à jour par titre ni une création automatique des 129 références.

## Répartition proposée (typologie du validateur Ops)

| Famille de catalogue | Type historique | Type Ops proposé | Nombre |
|---|---|---|---:|
| Vidéos | `youtube_video` | `external_video` | 66 |
| Articles | `medium_article` | `external_article` | 31 |
| Articles | `philpaper_article` | `external_article` | 5 |
| Articles | `amazon_book` | `external_book` | 5 |
| Audio | `spotify_podcast` | `external_audio` | 8 |
| Audio | `soundcloud_set` | `external_audio` | 3 |
| Code et technique | `github_wiki` | `external_website` | 9 |
| Code et technique | `github_repository` | `external_code` | 2 |
| **Total** | | | **129** |

La distinction entre dépôt de code et wiki permet de respecter leur forme historique. Ces correspondances sont des propositions pour les catégories reconnues dans `Normalize-UckkMediathequeSlug`, `ConvertTo-UckkMediathequeManifestEntry` et `Test-UckkMediathequeManifestEntry` du module `UckkOps.Mediatheque.Manifest.psm1` (instantané fourni), pas une garantie de compatibilité du mécanisme d'écriture.

**Langues historiques :** 68 françaises, 58 anglaises, 3 non renseignées. Les 129 références sont préservées, y compris les notices non françaises ou sans renseignement linguistique. Les métadonnées historiques, incluant leurs titres et descriptions, ne sont ni corrigées ni traduites dans ce dossier. Aucun contenu éditorial non français nouveau n'est produit. La publication française ne pourra être préparée qu'après examen des notices, de leur langue réelle, de leurs droits et de la pertinence pédagogique ; préserver les 61 références de langue anglaise ou indéterminée ne veut pas dire les publier.

## Structure du dossier candidat

`inventaire_externe_candidat.json` contient :

- l'origine exacte, les empreintes historiques et les taxonomies disponibles dans l'instantané ;
- le bilan local fourni et les réserves du rapprochement par adresse ;
- 129 objets sous **candidats_historiques** ; chaque objet comprend l'identité historique, l'objet original intégral conservé sous `metadata_historique`, une projection éditoriale proposée et les décisions restant à qualifier ;
- les adresses présentes dans l'inventaire uniquement. Aucune nouvelle adresse n'a été inventée ni vérifiée par accès réseau ;
- 71 thèmes historiques distincts, 7 sections distinctes, 7 albums historiques distincts. La section principale, le classement d'album, son ordre et la mise en avant demeurent des données historiques séparées. Ces regroupements ne sont **pas** des collections Moodle approuvées ;
- la plateforme historique, distincte de l'éditeur et de l'ayant droit : aucun de ces derniers n'est inféré en l'absence de donnée.

Le slug est basé sur l'identifiant historique, pas sur le titre. Il reproduit la normalisation déclarée par Ops Console : retrait des espaces extérieurs, minuscule, décomposition Unicode, retrait des marques diacritiques, recomposition, remplacement des séquences hors alphabet ASCII alphanumérique par des tirets, et retrait des tirets extérieurs. Aucun slug vide ni collision n'a été observé. L'identifiant externe proposé conserve l'identifiant historique exact et n'est pas un nouvel identifiant Moodle.

## Limite d'utilisation

Ce fichier est volontairement placé dans un dossier de production documentaire et possède une enveloppe non reconnue comme collection d'entrées du validateur Ops Console ; ses objets sont des dossiers éditoriaux imbriqués, pas un manifeste d'importation. Ne pas le renommer en manifeste actif ni l'aplatir pour contourner les protections de celui-ci. La validation décrite est une comparaison structurelle effectuée sur l'instantané et les empreintes locales fournies, pas une simulation d'importation et pas un test des adresses sur le Web.

Toute transformation en données de publication exige un rapprochement métier non destructif, un contrôle des droits et de la langue, des décisions sur le fonds d'origine, les statuts et la visibilité, puis un mécanisme d'import ou d'édition conforme au propriétaire `mod_uckkarchive`. Les 64 médias existants demeurent intacts. Aucune référence externe n'a été appliquée, aucun manifeste actif écrit et aucune collection Moodle créée.
