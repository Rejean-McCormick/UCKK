# RC-ARC-027 — Idempotence, corrélation et répétition contrôlée

**Statut :** proposition éditoriale française à qualifier · **Type :** concept · **Version :** 0.3

## Définition

L’idempotence vise à éviter des effets indus lors d’une répétition admissible; la corrélation relie des échanges, tandis que la causalité exige de vérifier leur relation avec l’effet observé.

## Développement

Le modèle de travail R-091 prévoit des tentatives de livraison, des répétitions et un traitement idempotent. Le guide R-094 propose d’éprouver les reprises et les conflits. Pour chaque échange, prévoir le contexte d’origine, les éléments exacts de requête, le repère de répétition et le résultat déjà enregistré, selon le contrat applicable.

Une répétition ne doit pas créer un nouvel effet simplement parce que la première réponse est perdue. À l’inverse, un repère réutilisé avec un contenu différent doit être traité comme un conflit à examiner. Le lien de corrélation aide à regrouper les événements mais ne prouve pas que chacun a causé l’effet. Prévoir le retour des reçus, la vérification de l’état chez son propriétaire et une transition d’escalade. L’échange entre agents doit conserver ces limites lorsque les tâches sont déléguées.

## Application pédagogique

Un service fictif demande la réservation d’un équipement. Son accusé est perdu, puis la même demande est renvoyée. Le système de travail retrouve la première réservation et ne réserve pas deux fois. Une demande différente portant le même repère est signalée comme conflictuelle.

## Limites et contre-exemples

Ce scénario illustre le principe, pas une spécification d’API existante. L’idempotence dépend de l’opération et de son contexte; elle ne résout ni les erreurs métier ni l’absence d’autorisation.

## Question de vérification

Pourquoi un repère de corrélation commun ne démontre-t-il pas l’existence d’un effet?

## Ancrages dans les cours V2

- [UCKK-KOA209 — Orgo : tâches, cases, responsabilités et exécution gouvernée](../../../cours-v2/KOA/UCKK-KOA209.md) : Leçon 2 — Réception et réalisation sont deux états.

- [UCKK-KOA210 — Workflows, gates, escalades et clôture](../../../cours-v2/KOA/UCKK-KOA210.md) : Leçon 5 — Distinguer corrélation, causalité et preuve.

- [UCKK-KOA211 — SwarmCraft : coordination distribuée humains-agents-outils](../../../cours-v2/KOA/UCKK-KOA211.md) : Leçon 5 — Borner les relais et prévenir les effets cumulatifs.

- [UCKK-KOA399 — Projet intégrateur : déployer un mini-écosystème kOA](../../../cours-v2/KOA/UCKK-KOA399.md) : Leçon 2 — Vérifier les frontières et les effets.

- [UCKK-AS206 — Systèmes d’exploitation sociotechniques](../../../cours-v2/AS/UCKK-AS206.md) : Leçon 3 — Mettre à l'épreuve les procédures en situation inhabituelle.

## Repères documentaires

Ces références proviennent de la matrice. Les notices ne valent pas lecture intégrale ; les fiches V2 sont des adaptations pédagogiques, pas des preuves indépendantes.

- **R-091 — Orgo, système opérationnel** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-094 — Guide de tests de conformité** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-095 — Exécution gouvernée par SwarmCraft** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

Correction conservée dans le dossier pédagogique distinct ; ne pas publier automatiquement les corrigés ni les documents de provenance.
