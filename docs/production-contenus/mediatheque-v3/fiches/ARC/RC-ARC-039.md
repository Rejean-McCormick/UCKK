# RC-ARC-039 — Mimic et Annex : choix d’intégration sans contamination

**Statut :** proposition éditoriale française à qualifier · **Type :** methode · **Version :** 0.3

## Définition

Une stratégie d’appropriation d’une fonction externe examine si le besoin peut être satisfait par une capacité propre ou doit s’appuyer sur une interaction délimitée avec le service externe.

## Développement

Le cours KOA307 étudie Mimic et Annex dans le contexte de R-109. Décrire le besoin significatif plutôt que reproduire l’ensemble des écrans d’un outil. Si le choix favorise une capacité propre, formuler ses exigences originales et les preuves d’utilité. Si une intégration est retenue, distinguer demandes de changement, représentations de lecture, événements attestés et artefacts à provenance identifiable.

Attribuer chaque état à son propriétaire et préciser les contrats de passage, les permissions, la réponse au refus et le résultat observable. Préparer les conditions de remplacement ou de retrait afin qu’une dépendance externe n’acquière pas un contrôle implicite de la mission. La documentation opérationnelle datée doit être qualifiée; un raccord historiquement dessiné ne constitue pas une intégration déclarée active.

## Application pédagogique

Un groupe fictif veut faciliter la recherche de ses propres guides depuis un outil externe. Il compare une interface de recherche indépendante et une interaction de lecture autorisée. Dans les deux variantes, la modification des guides reste réservée à leur propriétaire.

## Limites et contre-exemples

Le choix ne se résume ni à « tout reconstruire » ni à « tout connecter ». Comparer le coût complet, les droits sur les informations, la maintenabilité et la capacité de sortie. Ne pas inventer de connecteur à partir d’un modèle.

## Question de vérification

Une demande de modification envoyée à un service externe permet-elle d’affirmer que son état a changé?

## Ancrages dans les cours V2

- [UCKK-KOA307 — Mimic vs Annex : intégration sans contamination](../../../cours-v2/KOA/UCKK-KOA307.md) : Leçon 1 — Répondre au besoin sans reproduire le système entier.

- [UCKK-KOA307 — Mimic vs Annex : intégration sans contamination](../../../cours-v2/KOA/UCKK-KOA307.md) : Leçon 2 — Intégrer en maintenant un propriétaire par état.

- [UCKK-KOA307 — Mimic vs Annex : intégration sans contamination](../../../cours-v2/KOA/UCKK-KOA307.md) : Leçon 4 — Trier les échanges selon le sens de l'autorité.

- [UCKK-KOA308 — Design d’un écosystème de systèmes](../../../cours-v2/KOA/UCKK-KOA308.md) : Leçon 5 — Gérer les interactions et les preuves sans fusionner les états.

- [UCKK-KOA309 — Déploiement local-global : du pilote communautaire au réseau fédéré](../../../cours-v2/KOA/UCKK-KOA309.md) : Leçon 4 — Construire un accord de fédération minimal.

## Repères documentaires

Ces références proviennent de la matrice. Les notices ne valent pas lecture intégrale ; les fiches V2 sont des adaptations pédagogiques, pas des preuves indépendantes.

- **R-109 — Intégration des systèmes externes** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-036 — Principes et invariants de kOA** — Spécification d’architecture, non preuve de déploiement ; extrait source consulté, adaptation française à valider. [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-105 — Révocabilité, réversibilité et portabilité** — Reconstruction analytique du corpus ; propositions à discuter [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-037 — Cycles de vie de kOA** — Référence de coordination datée, non garantie de déploiement ; extrait source consulté, adaptation française à valider. [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-110 — Annuaires et fédération v10** — Version indiquée ; ne pas la présenter comme déployée actuellement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

Correction conservée dans le dossier pédagogique distinct ; ne pas publier automatiquement les corrigés ni les documents de provenance.
