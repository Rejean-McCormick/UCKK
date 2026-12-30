# Préparation éditoriale des 102 fiches RC — V3

**29 décembre 2026 — proposition à qualifier, non publiée.** Ce dossier prépare la future intégration locale des fiches pédagogiques françaises au fonds logique UCKK. Il n'est ni un format d'import Moodle ni un nouveau manifeste actif. Il ne crée, ne met à jour et ne publie aucun média, aucune œuvre externe, aucune source, aucun tag, aucune collection, aucun pont documentaire ou lien de cours.

## Une source unique, plusieurs projections

Le fichier `docs/production-contenus/mediatheque-v3/ressources_canoniques.json` demeure l'autorité **éditoriale de travail** des définitions, développements, exemples, limites, questions et réponses. Les 102 fichiers Markdown déjà présents dans `mediatheque-v3/fiches/` constituent les projections de consultation ; la banque de questions, les corrigés, les index et le glossaire sont des projections distinctes. Les relations proposées sont dans `relations_editoriales.json`. Ni ce dossier ni aucune projection ne remplacent le registre institutionnel des cours, le manifeste de la médiathèque ou les décisions de modération.

`staging_fiches_rc.json` répertorie des pointeurs vers ces fichiers existants et leurs empreintes, ainsi que les ancrages, références et relations de spécialisation. Les chemins sont relatifs à `docs/production-contenus` ; aucun fichier pédagogique n'est copié et aucun lien public n'est inventé. Les chemins des dossiers V2, les empreintes V2 et les identifiants RC ne sont pas transformés en adresses visibles sur Internet. Le manifeste d'origine V3 reste intact. En cas de révision d'une fiche, réviser la source éditoriale, conserver son identité si le sens demeure le même, mettre à jour les projections et empreintes de préparation, puis requalifier. Ne pas maintenir de deuxième texte canonique dans un registre de migration.

## Cible et périmètre

L'observation locale du 29 décembre montre le fonds UCKK primaire actif avec `libraryid=1`, distinct des fonds UCC et Math. Les 64 médias et sources préexistants se trouvent dans UCKK et n'exposent pas d'adresse HTTP aux deux champs examinés ; cette observation n'identifie pas leur contenu ou leurs droits. Elle n'autorise pas de présumer qu'ils ne correspondent à aucun des documents à préparer.

La cible envisagée pour les 102 fiches est donc **le fonds logique UCKK**, jamais UCC ou Math par défaut. L'identifiant numérique 1 est une observation locale, non une valeur à réutiliser sur le serveur. Tous les champs de correspondance d'identifiants Moodle des candidats sont nuls. Aucun média, source, UUID, cours Moodle, activité, contexte, fichier, œuvre externe, collection ou identifiant de bibliothèque n'est attribué par ce dossier. Ne pas créer de pont entre les fonds ni augmenter la visibilité des contenus existants.

Les 129 références externes historiques et les 102 fiches RC sont deux ensembles de travail distincts : une référence de source n'est pas nécessairement une œuvre publiée ni une fiche pédagogique interne ; une fiche citant R-xxx n'autorise pas à télécharger, recopier, traduire ou publier la source. Ne pas additionner les candidats aux 64 médias comme un nombre attendu de créations.

## Séparer les contenus avant toute diffusion

| Objet | Préparation | Limite |
|---|---|---|
| Fiche pédagogique | Identité RC, titre original, français, version candidate 0.3, chemin et SHA256 de la fiche existante | Proposition à qualifier ; aucune diffusion automatique |
| Question de vérification | Présente dans la fiche Markdown, et aussi dans la banque de questions | Valider l'usage pédagogique, le périmètre de consultation et l'accessibilité |
| Corrigé | Réponse dans la source canonique et dans `CORRIGES.md` | Dossier de travail du responsable pédagogique ; ne pas le joindre ni le rendre consultable involontairement avec la fiche |
| Ancrages et références R | Liens de réutilisation et repères documentaires préservés dans le dossier | Ne pas diffuser les chemins de dépôt, les notices internes, les données de provenance sensibles ou les statuts d'approbation en bloc |
| Index, glossaire et gouvernance | Projections ou documents de travail | Ne pas publier indistinctement le dossier complet, ses rapports de diagnostic, ses fichiers JSON ou ses documents techniques |

Le contrôle montre que chacune des 102 projections Markdown comporte une question de vérification et qu'aucune réponse canonique intégrale, sous sa forme exacte, n'y figure. Cette comparaison textuelle **ne garantit pas** qu'un développement ne suggère pas une réponse ou ne contient aucun passage à accès réservé. La revue humaine et la séparation effective des documents avant diffusion restent obligatoires.

## Qualification proposée — sans dicter le contrat applicatif

1. **Identité et révision.** Relire la fiche française : définir sa portée, distinguer hypothèses, exemples pédagogiques et constats, vérifier ses références et la date de consultation, garder les limites et contre-exemples. Identifier le responsable, l'autorité et la décision d'approbation de cette version précise. Le numéro candidat n'est pas un numéro de version Moodle.
2. **Droits et public.** Vérifier la qualité d’auteur, le droit de diffuser, les traductions, la provenance et les personnes éventuellement impliquées ; évaluer la classe ou le groupe de consultation, l'accessibilité, la confidentialité et les restrictions applicables. Une fiche qualifiée pour un cours n'est pas automatiquement publique. Aucun droit de diffusion n'est déduit du statut d'une source. Les états de préparation restent à qualifier, les permissions et autorisations de diffusion restent indéterminées ; les champs `actif` et `public` sont `false` dans ce dossier.
3. **Représentation.** Après validation du contenu et des droits, choisir une représentation documentaire locale lisible avec l'API et la politique de médias/fichiers existantes, en préservant l'identité RC et la version de source. Les 102 Markdown restent des projections éditoriales internes, pas un nouveau format accepté par Moodle. Vérifier le mécanisme autorisé de rendu/stockage ; ne pas produire un faux `sourceurl` à partir d'un chemin Windows ou relatif. Assurer des liens réels et autorisés à la place d'un chemin de développement avant de rendre une fiche consultable. Ne pas publier les JSON de travail comme des documents pédagogiques.
4. **Catégorisation.** Les familles éditoriales TC, SOC et ARC et les natures méthode, concept, principe et grille fournissent une proposition de classement. Elles ne sont ni des catégories officielles, ni des types contractuels de média, ni des règles de visibilité. Vérifier les catégories et mots-clés existants avec leur propriétaire avant toute affectation, et ne pas créer de collection au seul motif d'une famille éditoriale.
5. **Rattachements de cours.** Une fiche est un objet pédagogique réutilisable : elle peut être reliée à plusieurs cours par les relations autorisées après revue, au lieu d'être copiée dans autant d'objets que de cours. Les codes UCKK et les sections V2 sont conservés exactement comme rapprochements éditoriaux. Vérifier les correspondances de cours réels, activités, portées, contextes et permissions ; aucun de ces identifiants n'est déduit du code du cours. Préserver les liens de socle et spécialisations et les repères transversaux après approbation.
6. **Contrôle de la base.** Réconcilier les identités existantes sans supposer que l'absence d'URL HTTP suffit à prouver l'absence d'un document. Après sauvegarde, identifier le contrat d'import local ou service Moodle officiellement autorisé, puis tester une petite intégration non publique en simulation, avec refus des collisions de titre, d'identité ou de fonds. Exiger un rapprochement explicite entre identifiant RC et objet effectivement créé ou réutilisé, preuve de contrôle et procédure de révision ou retour arrière. Ne passer à une application qu'après accord distinct sur les droits, le périmètre exact, les créations/réutilisations prévues et le circuit de publication. Ne pas exécuter les scripts historiques d'application depuis ce dossier.

## Vérification statique réalisée

| Indicateur | Résultat |
|---|---:|
| Identités RC distinctes et françaises, toutes version candidate 0.3 | 102 |
| Fichiers Markdown existants, chemins uniques et empreintes SHA256 conformes au manifeste V3 | 102 |
| Cours V2 existants, empreintes conformes au référentiel de relations | 71 |
| Associations cours–RC distinctes | 347 |
| Ancrages exacts de sections/leçons conservés | 418 |
| Liens fiche–référence R, notices distinctes | 384 / 111 |
| Fiches spécialisées, liens vers leurs socles | 24 / 33 |
| Parcours transversaux | 12 |
| Questions présentes dans les projections Markdown | 102 |
| Réponses canoniques intégrales identiques trouvées dans les projections Markdown | 0 |
| Identifiants Moodle attribués ou objets rendus actifs/publics par ce dossier | 0 |

La nature éditoriale se décompose en 25 concepts, 19 grilles, 41 méthodes et 17 principes ; le classement ne constitue pas une autorisation de créer des catégories. Les associations, ancrages et références sont conformes au fichier de relations V3 livré et les empreintes des fichiers sont contrôlées sur l'espace de préparation ; ce bilan est une **vérification documentaire statique**, pas un test d'intégration, de capacité technique ni une validation de droits de diffusion.
