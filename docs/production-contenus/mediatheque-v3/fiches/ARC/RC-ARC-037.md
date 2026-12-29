# RC-ARC-037 — Admissibilité du calcul autonome dans Kristal Farms

**Statut :** proposition éditoriale française à qualifier · **Type :** concept · **Version :** 0.3

## Définition

L’admissibilité d’un calcul autonome exige de distinguer la charge informationnelle déplaçable des services nécessitant une interaction immédiate et les conditions physiques de sa production.

## Développement

R-106 décrit une architecture de référence du projet Kristal Farms, associant l’étude de ressources énergétiques disponibles à certaines charges informatiques. R-107 examine le calcul autonome et la livraison différée. Le modèle ne constitue pas une autorisation d’installation ni une preuve de viabilité. Définir les tâches dont les entrées peuvent être préparées, qui tolèrent un délai et dont les résultats peuvent être conservés puis vérifiés.

Séparer les contraintes du travail calculé (données, paramètres, preuves, délais et réception) des contraintes de l’infrastructure (ressources, maintenance, conditions locales). Une panne ne doit pas engager des activités dont l’interruption serait incompatible avec les besoins essentiels. Prévoir la possibilité d’arrêter, reprendre ou abandonner une charge et de constater son résultat sans inventer une livraison. Examiner la place des besoins de la communauté concernée avant d’étudier une capacité additionnelle.

## Application pédagogique

Dans un scénario fictif, un nœud reçoit des tâches d’indexation d’un corpus autorisé. Leur livraison peut être décalée; le groupe écarte un service exigeant des réponses synchrones. Il préserve les ressources déjà attribuées aux fonctions prioritaires.

## Limites et contre-exemples

Le fait qu’une charge puisse techniquement fonctionner par lots ne prouve pas sa pertinence énergétique, économique ou sociale. Les conditions locales et les droits restent à vérifier.

## Question de vérification

Une activité interactive exigeant une réponse immédiate est-elle automatiquement adaptée au calcul autonome avec livraison différée?

## Ancrages dans les cours V2

- [UCKK-KOA306 — Infrastructure distribuée et Kristal Farms](../../../cours-v2/KOA/UCKK-KOA306.md) : Leçon 1 — Raisonner à partir de la ressource et de la communauté.

- [UCKK-KOA306 — Infrastructure distribuée et Kristal Farms](../../../cours-v2/KOA/UCKK-KOA306.md) : Leçon 2 — Distinguer tâches admissibles et tâches essentielles.

- [UCKK-KOA304 — Résilience hors ligne, fail-closed integrity et souveraineté numérique](../../../cours-v2/KOA/UCKK-KOA304.md) : Leçon 4 — Matrice de fonctions et seuils de décision.

- [UCKK-AS201 — Résilience et efficacité des systèmes sociotechniques](../../../cours-v2/AS/UCKK-AS201.md) : Leçon 1 — Identifier la fonction à préserver.

## Repères documentaires

Ces références proviennent de la matrice. Les notices ne valent pas lecture intégrale ; les fiches V2 sont des adaptations pédagogiques, pas des preuves indépendantes.

- **R-106 — Architecture de référence du projet Kristal Farms** — Projet ou hypothèse ; ne prouve pas un déploiement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-107 — Calcul autonome et livraison différée** — Projet ou hypothèse ; ne prouve pas un déploiement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-100 — Résilience et autonomie** — Document d’orientation, non normatif [Voir l’index documentaire](../../INDEX_REFERENCES.md).

Correction conservée dans le dossier pédagogique distinct ; ne pas publier automatiquement les corrigés ni les documents de provenance.
