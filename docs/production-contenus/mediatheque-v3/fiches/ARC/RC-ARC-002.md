# RC-ARC-002 — Propriétaire logique unique d’un état

**Statut :** proposition éditoriale française à qualifier · **Type :** principe · **Version :** 0.3

## Définition

Le propriétaire logique d’un état est le domaine chargé d’admettre ses changements, de maintenir ses règles et de rendre compte de la version qui fait autorité.

## Développement

Identifier d’abord l’objet métier et son état; ensuite seulement dessiner les échanges. Dans la documentation kOA étudiée, Konnaxion conserve son état civique, Orgo son état de travail, Kristal ses assertions et leurs statuts, tandis qu’UCKK possède ses projections pédagogiques et l’état du campus. Ce partage décrit des responsabilités, pas un modèle obligatoire de serveurs.

Un destinataire reçoit une demande de changement ou une représentation de lecture. Il ne reçoit pas automatiquement la capacité d’écrire dans la source. La réception d’un résultat par un second système ne permet pas à ce dernier de réattribuer son origine. Les invariants documentés dans R-036 offrent une grille de conception; la présence d’un lien entre deux composants dans les documents ne démontre pas un raccord opérationnel.

## Application pédagogique

Un groupe fictif choisit de produire un guide. La décision civique reste référencée dans le domaine décisionnel; le dossier de préparation, ses responsables et son avancement sont maintenus dans le domaine de travail. Le tableau pédagogique lit une vue de ces objets sans pouvoir déclarer leur état.

## Limites et contre-exemples

Le propriétaire n’est pas nécessairement le créateur physique du fichier ni l’administrateur de l’hôte. Une copie de lecture ancienne ne devient pas un second état canonique en l’absence de son propriétaire.

## Question de vérification

Comment une tâche exécutée peut-elle être liée à une décision sans permettre au système opérationnel de réécrire cette décision?

## Ancrages dans les cours V2

- [UCKK-KOA101 — Introduction à l’écosystème digital kOA](../../../cours-v2/KOA/UCKK-KOA101.md) : Leçon 2 — Les responsabilités distinctes.

- [UCKK-KOA102 — Systèmes sociotechniques et Grand Jeu numérique](../../../cours-v2/KOA/UCKK-KOA102.md) : Leçon 3 — La séparation d’autorité comme mécanisme.

- [UCKK-KOA103 — Plateformes, rôles, permissions et gouvernance](../../../cours-v2/KOA/UCKK-KOA103.md) : Leçon 2 — Distinguer rôles et objets.

- [UCKK-KOA205 — Konnaxion : espace public de contribution et collaboration](../../../cours-v2/KOA/UCKK-KOA205.md) : Leçon 1 — Une surface publique lisible.

- [UCKK-KOA209 — Orgo : tâches, cases, responsabilités et exécution gouvernée](../../../cours-v2/KOA/UCKK-KOA209.md) : Leçon 1 — Transformer l’intention en travail opérationnel.

- [UCKK-KOA307 — Mimic vs Annex : intégration sans contamination](../../../cours-v2/KOA/UCKK-KOA307.md) : Leçon 2 — Intégrer en maintenant un propriétaire par état.

- [UCKK-KOA308 — Design d’un écosystème de systèmes](../../../cours-v2/KOA/UCKK-KOA308.md) : Leçon 3 — Faire coopérer des cycles de vie distincts.

- [UCKK-AS205 — Écosystème numérique kOA : de la connaissance à l’action](../../../cours-v2/AS/UCKK-AS205.md) : Leçon 2 — Relier les cycles sans faire circuler silencieusement l'autorité.

## Repères documentaires

Ces références proviennent de la matrice. Les notices ne valent pas lecture intégrale ; les fiches V2 sont des adaptations pédagogiques, pas des preuves indépendantes.

- **R-064 — Composants de l’écosystème et propriétaires des états** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-036 — Principes et invariants de kOA** — Spécification d’architecture, non preuve de déploiement ; extrait source consulté, adaptation française à valider. [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-084 — Konnaxion et frontières de responsabilité** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-091 — Orgo, système opérationnel** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-109 — Intégration des systèmes externes** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-037 — Cycles de vie de kOA** — Référence de coordination datée, non garantie de déploiement ; extrait source consulté, adaptation française à valider. [Voir l’index documentaire](../../INDEX_REFERENCES.md).

Correction conservée dans le dossier pédagogique distinct ; ne pas publier automatiquement les corrigés ni les documents de provenance.
