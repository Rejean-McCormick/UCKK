# Audit du lot éditorial francophone 02

Date : 29 décembre 2026.

## Périmètre exact

- 67 références historiques déclarées `fr` dans les métadonnées d'origine ; 101 fiches RC francophones restantes : **168 notices nouvelles proposées**.
- Le premier lot confirmé en base est exclu : `youtube_video-03-intelligence-collective-organis-e-b255d969` et `RC-TC-006`.
- 61 références historiques sont hors lot (58 `en`, trois sans langue renseignée). Rien n'est supprimé ou traduit dans le fonds historique. Le libellé `fr` reste une déclaration d'origine : le titre de la notice GitHub, « π Cosmology: The Blueprint Engine », par exemple, est conservé exactement tel quel.
- Aucun téléchargement, aucun contenu musical reproduit, aucun lecteur intégré, aucune publication ni conclusion sur les licences. Les liens sont de simples notices bibliographiques : les textes et titres d'origine sont préservés. La langue et les droits des œuvres restent à qualifier.
- Pour les 101 fiches restantes : TC 23, SOC 36, ARC 42. Les liens aux cours, références et ancrages éditoriaux sont conservés comme données ; aucun lien Moodle ni activité n’est créé par le catalogue.

## Vérifications locales

- Les 102 fichiers Markdown RC d'origine ont été relus par chemin, longueur en octets, SHA-256 et structure. Les 101 fiches restantes sont toutes marquées `fr`, destinées au fonds logique UCKK, non publiques et non actives.
- Les champs de projection historiques (titre, adresse, résumé, identifiant, type, langue) concordent exactement avec les métadonnées historiques pour les 68 entrées déclarées `fr`, y compris celle du pilote.
- Sur les 170 notices francophones (pilote inclus) : 170 identifiants distincts, 170 titres distincts après normalisation Unicode NFKC et repli de casse, 68 adresses historiques distinctes, y compris après regroupement des variantes d’identifiants vidéo YouTube. Les 101 empreintes de fiches restantes sont distinctes.
- Les 403 UUID nouveaux sont uniques et distincts des cinq UUID du pilote. La dérivation stable utilise UUIDv5, espace de noms URL, nom constant `urn:uckk:mediatheque:fr:integration:<historique|fiche>:<id>:<media|source|oeuvre>`. Le nom de dérivation est un identifiant interne, pas une adresse à consulter.
- Les 67 listes de thèmes historiques (topics) et les classements (sections, section principale, albums, statut mis en avant, rang de piste) sont conservés tels que projetés depuis les métadonnées d’origine. Aucun nouveau thème, tag ou classement Moodle n’est créé ; ces champs servent à un classement ultérieur.
- Les références ont été associées aux types natifs : 58 vidéos externes, 4 balados, 3 références de type « autre » (ensembles SoundCloud), 1 livre et 1 site web.
- Les chemins des fiches dans le JSON sont relatifs au dossier V3. Les empreintes des fichiers de préparation sont conservées dans `dependances`. L'empreinte du présent catalogue est `0b1d7b7e61bafb07c69973673f9976c274209592c85bbe30a398c977321783dd`.

## Limites et décisions

Cet audit statique n'établit pas l'identité des notices historiques avec des médias préexistants dans la base réelle. La détection et les contrôles d'intégrité en base restent à effectuer par l'adaptateur natif. Il ne renseigne aucune autorisation de mise à disposition. Il préserve les adresses d'origine, même si elles comportent des paramètres de fournisseur.
