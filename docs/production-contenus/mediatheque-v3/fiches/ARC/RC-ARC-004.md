# RC-ARC-004 — Qualification des documents d’architecture datés

**Statut :** proposition éditoriale française à qualifier · **Type :** grille · **Version :** 0.3

## Définition

Une qualification documentaire sépare les prescriptions approuvées, les propositions de conception, les résultats d’essai localisés et les énoncés historiques qui ne décrivent pas nécessairement l’état courant.

## Développement

Pour chaque affirmation technique, relever la date, la version, le propriétaire de la documentation, sa portée et la nature de l’énoncé. Reporter aussi les restrictions explicites, les dépendances et les questions ouvertes. Une décision acceptée indique une frontière de conception; elle ne prouve pas l’existence d’un raccord déployé. Un rapport d’essai atteste seulement les vérifications décrites dans son périmètre.

La politique de sources R-083 et les vues de composants R-064 permettent de distinguer niveaux de récit et documents de référence. En cas d’écart de vocabulaire, ne pas fusionner deux spécifications. Conserver une fiche de comparaison et rechercher le document qui précise la transition entre leurs versions. Les informations absentes restent inconnues plutôt qu’inférées.

## Application pédagogique

Une équipe fictive trouve une carte ancienne représentant une interface externe et un document plus récent limitant la portée du raccord. Elle conserve la première comme historique, utilise le second pour cadrer ses tests et laisse l’existence d’une instance active à vérifier.

## Limites et contre-exemples

L’édition la plus récente d’un fichier n’est pas nécessairement la version applicable à un déploiement. Vérifier la version effectivement adoptée et les critères de compatibilité; ne pas déclarer un statut opérationnel d’après une notice.

## Question de vérification

Peut-on additionner les fonctions décrites dans un ancien diagramme et dans une spécification candidate pour obtenir la liste des fonctions opérationnelles?

## Ancrages dans les cours V2

- [UCKK-KOA101 — Introduction à l’écosystème digital kOA](../../../cours-v2/KOA/UCKK-KOA101.md) : Leçon 6 — Travailler avec des documents de versions différentes.

- [UCKK-KOA303 — Archives vivantes, post-mortems et mise à jour du canon](../../../cours-v2/KOA/UCKK-KOA303.md) : Leçon 1 — Séparer récit, source et version normative.

- [UCKK-KOA309 — Déploiement local-global : du pilote communautaire au réseau fédéré](../../../cours-v2/KOA/UCKK-KOA309.md) : Leçon 2 — Partager des références sans confondre leurs lieux et leurs états.

- [UCKK-KOA399 — Projet intégrateur : déployer un mini-écosystème kOA](../../../cours-v2/KOA/UCKK-KOA399.md) : Leçon 5 — Rendre vérifiables les faits, propositions et décisions.

- [UCKK-KOA306 — Infrastructure distribuée et Kristal Farms](../../../cours-v2/KOA/UCKK-KOA306.md) : Leçon 3 — Passer du modèle conceptuel à un programme de vérification.

## Repères documentaires

Ces références proviennent de la matrice. Les notices ne valent pas lecture intégrale ; les fiches V2 sont des adaptations pédagogiques, pas des preuves indépendantes.

- **R-064 — Composants de l’écosystème et propriétaires des états** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-037 — Cycles de vie de kOA** — Référence de coordination datée, non garantie de déploiement ; extrait source consulté, adaptation française à valider. [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-083 — Politique de sources et de versions** — Architecture ou protocole du livre, non manuscrit publié [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-110 — Annuaires et fédération v10** — Version indiquée ; ne pas la présenter comme déployée actuellement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-094 — Guide de tests de conformité** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-108 — Hypothèses du projet à valider** — Projet ou hypothèse ; ne prouve pas un déploiement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

Correction conservée dans le dossier pédagogique distinct ; ne pas publier automatiquement les corrigés ni les documents de provenance.
