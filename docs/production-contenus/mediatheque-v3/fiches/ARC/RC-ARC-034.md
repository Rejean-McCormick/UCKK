# RC-ARC-034 — Dérivation reproductible et frontière de génération

**Statut :** proposition éditoriale française à qualifier · **Type :** methode · **Version :** 0.3

## Définition

Une dérivation reproductible identifie ses entrées, paramètres et transformation de manière à pouvoir contrôler le résultat; une génération de variantes reste une production candidate jusqu’à sa qualification.

## Développement

Le modèle v9 R-103 documente notamment l’identification de la transformation, de sa version, de ses entrées logiques, de ses paramètres et du contexte d’outillage. Pour chaque facteur qui peut modifier le résultat, préciser s’il fait partie des entrées déclarées. Consigner les propriétés attendues et le test qui peut détecter une divergence. Une provenance de construction documente comment le résultat est produit, pas si chaque donnée source est vraie.

Lorsque l’objectif est d’explorer une formulation ou une hypothèse, la variété d’un outil génératif peut être utile. Séparer alors cette exploration de la fabrication d’un artefact qui demande l’application stable de règles choisies. La validation et la reconnaissance doivent encore être organisées indépendamment de cette exécution. Éviter des dépendances cachées à un service mutable ou à une préférence implicite d’interface.

## Application pédagogique

Une médiathèque fictive génère des propositions de mots-clés. Après revue, une liste d’entrées retenues est fixée avec une convention de tri et un outil versionné. L’index produit est vérifié à partir de ces entrées sans prétendre que les propositions initiales étaient des faits.

## Limites et contre-exemples

Répéter un calcul dans une seule configuration ne démontre pas son déterminisme pour tous les contextes. Une construction reproductible n’est pas une autorisation de publier ni d’activer son résultat.

## Question de vérification

Un tableau reproduit à l’identique prouve-t-il l’exactitude des données de départ?

## Ancrages dans les cours V2

- [UCKK-KOA304 — Résilience hors ligne, fail-closed integrity et souveraineté numérique](../../../cours-v2/KOA/UCKK-KOA304.md) : Leçon 2 — Assurer la reproductibilité d’une transformation.

- [UCKK-KOA302 — Runtime Packs, Kristal Exchange et distribution hors ligne](../../../cours-v2/KOA/UCKK-KOA302.md) : Leçon 2 — Calculer localement sans établir une deuxième autorité.

- [UCKK-AS203 — Systèmes déterministes et IA générative](../../../cours-v2/AS/UCKK-AS203.md) : Leçon 3 — Fixer les transformations et les frontières d'exécution.

- [UCKK-AS203 — Systèmes déterministes et IA générative](../../../cours-v2/AS/UCKK-AS203.md) : Leçon 4 — Déclarer les entrées et les transformations.

- [UCKK-KOA204 — Provenance, preuve, contexte et traçabilité](../../../cours-v2/KOA/UCKK-KOA204.md) : Leçon 5 — Rendre un calcul et une version auditables.

## Repères documentaires

Ces références proviennent de la matrice. Les notices ne valent pas lecture intégrale ; les fiches V2 sont des adaptations pédagogiques, pas des preuves indépendantes.

- **R-103 — Dérivations et reproductibilité en v9** — Version indiquée ; ne pas la présenter comme déployée actuellement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-099 — Échanges et paquets d’exécution en v9** — Version indiquée ; ne pas la présenter comme déployée actuellement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-114 — Politique de déterminisme** — Décision documentée, à distinguer de son déploiement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-077 — Autorité, provenance et confiance en v9** — Version indiquée ; ne pas la présenter comme déployée actuellement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

Correction conservée dans le dossier pédagogique distinct ; ne pas publier automatiquement les corrigés ni les documents de provenance.
