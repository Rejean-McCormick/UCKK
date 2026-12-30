# Audit de projection de la matière pédagogique — version française V2

**État du 29 décembre 2026 : rédaction proposée pour relecture pédagogique ; aucun contenu à publier automatiquement.**

## Périmètre et contrôle d'intégrité

Les 71 cours proviennent des trois chantiers V2 déjà produits et installés dans `docs/production-contenus/cours-v2`. Le code, le titre, le chemin et l'empreinte SHA-256 de chaque source brute sont identiques au corpus de raccordement précédemment validé.

| Élément | Quantité |
|---|---:|
| Cours | 71 |
| Pages Moodle natives au format Markdown prévues | 1 136 |
| Pages destinées aux apprenants, **masquées** | 1 065 |
| Dossiers de corrigés destinés au personnel, **masqués** | 71 |
| Leçons individuelles | 426 |
| Études de cas | 213 |
| Exercices | 710 |
| Évaluations formatives | 213 |
| Évaluations finales | 71 |
| Projets d’application | 71 |
| Octets de matière source | 1 778 773 |
| Octets source séparés dans les dossiers personnel | 367 572 |

Chaque cours a exactement 16 pages. Il n'est créé ici ni question Moodle notée, ni test, ni devoir, ni activité de délibération supplémentaire : les énoncés, projets et barèmes de la rédaction V2 demeurent des propositions documentaires, sans modification des pondérations ou du registre officiel.

## Répartition dans les sections canoniques existantes

| Section native | Contenu par cours | Total de pages |
|---|---|---:|
| 0 — Orientation | Préambule et orientation | 71 |
| 1 — Concepts | Les concepts | 71 |
| 2 — Matière canonique | Six leçons et une page des trois cas | 497 |
| 3 — Atelier | Atelier et dix énoncés d'exercice | 71 |
| 4 — Traces | Traces et documentation de travail | 71 |
| 5 — Délibération | Délibération et formatives prévues à cet endroit | 71 |
| 6 — Livrable | Livrable et projet | 71 |
| 7 — Révision | Révision, énoncés d'évaluation de cette section et dossier pédagogique séparé des corrigés | 142 |
| 8 — Archive | Matière d'archive, provenance et ressources mentionnées | 71 |
| **Total** | | **1 136** |

Chaque marqueur natif de page est stable : `UCKK-V2-MAT-<CODE>-<TYPE>`. Les titres sont distincts à l'intérieur d'un même cours. Les six leçons reprennent leurs titres exacts dans la rédaction V2.

## Séparation des réponses

- Les 710 exercices ont un corrigé explicite en source ; les blocs de réponse sont déplacés dans une unique page personnel par cours.
- Les 284 évaluations formatives et finales sont également séparées de leurs réponses, rétroactions et grilles situées après ces réponses. Les marqueurs de rétroaction ou de correction, y compris les marqueurs situés à l'intérieur d'un paragraphe, ont été reconnus. Les trois formatives atypiques de UCKK-AS252 ont été découpées aux phrases exactes, sans transformation de leur texte.
- Pour les 213 études de cas, les synthèses, discussions et réponses guidées sont isolées. Le découpage reprend 166 marqueurs explicites d'analyse, 44 analyses présentées dans un deuxième paragraphe et les trois cas particuliers d'UCKK-AS252 (calculs, résultats et reformulations mêlés à la prose originale). Dans ce dernier cours, les résultats explicites et certaines précisions intégrées à leurs phrases sont conservés dans le dossier personnel plutôt que réécrits. Les consignes et questions identifiables sont conservées côté apprenant. Les pistes de travail délimitées et suggestions de schémas restent avec les cas ; les propositions de réforme et de test intégrées aux analyses sont déplacées avec les corrections.
- Les explications, exemples démonstratifs et notions définies au sein des leçons restent des formes d'apprentissage, et non des réponses masquées à une épreuve. Le libellé conceptuel « Rétroaction » dans UCKK-IS201 n'est pas une correction.

Il s'agit d'une séparation éditoriale conservatrice, non d'une garantie d'exclusivité d'accès attachée au contenu. **Toutes les pages restent masquées**, les droits de modification et d'accès des personnels sont vérifiés par Moodle ; une future ouverture des pages apprenant demande une revue distincte des consignes, des corrigés, des évaluations et des permissions.

## Preuve de conservation intégrale

Les 71 fichiers ont été découpés en intervalles d'octets UTF-8 non chevauchants. La reconstruction dans l'ordre des positions d'origine a été vérifiée octet par octet et par SHA-256, soit **1 778 773 octets conservés**, sans omission ou doublon de matière dans la partition. Le catalogue contient la preuve de reconstruction `preuve_partition` et, par page, `segments_source` : coordonnées d'origine et coordonnées dans la page.

Les titres de cas/exercices/évaluations sont répétés dans les dossiers de correction à des fins de lecture. Les seuls autres ajouts dans les textes sont des retours à la ligne séparateurs lors de la scission. Les titres des pages et marqueurs sont des métadonnées de navigation, pas de nouveaux contenus pédagogiques. Chaque contenu possède son empreinte SHA-256 UTF-8 dans `sha256`.

Les URL et les mentions documentaires de provenance sont conservées telles quelles. Les 71 liens relatifs vers les schémas du dépôt demeurent des références de travail non résolues dans Moodle. Il faudra vérifier ces destinations et les ressources à traduire/valider avant publication. Aucun contenu anglais n'a été produit ; les références historiques et chemins de dépôt restent ceux du texte d'origine.

**Aucun fichier Moodle, registre, média ou droit d'accès ne doit être modifié par le chargement de ce catalogue.** Les 1 136 modules Page attendus sont des créations additives dans les neuf sections natives ; les 71 pages de ressources précédemment créées demeurent distinctes dans la section Archive.
