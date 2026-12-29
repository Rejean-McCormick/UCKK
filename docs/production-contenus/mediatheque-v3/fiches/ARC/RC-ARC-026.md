# RC-ARC-026 — Admission, exécution et preuve de succès terminal

**Statut :** proposition éditoriale française à qualifier · **Type :** grille · **Version :** 0.3

## Définition

La réussite d’une intégration ou d’un dossier se contrôle en distinguant la réception du message, l’admission de la demande, la réalisation de l’action et l’observation de l’effet attendu.

## Développement

Pour chaque transition, définir les preuves acceptables, le responsable du contrôle, les éventuels refus et les informations qui restent inconnues. Le guide de conformité R-094 traite précisément l’écart entre réponse d’admission et réussite. Des opérations restant à réconcilier doivent demeurer visibles. La clôture ne peut se fonder uniquement sur l’existence d’un accusé de réception.

Dans une procédure, placer les contrôles au propriétaire de l’état concerné. Une confirmation d’envoi peut documenter une tentative, une confirmation d’admission peut documenter le traitement autorisé; ni l’une ni l’autre n’est forcément une preuve d’effet externe. Concevoir des états intermédiaires et prévoir une escalade lorsque le résultat reste incertain. Les essais doivent inclure des réponses perdues ou partielles et des résultats qui ne satisfont pas le besoin.

## Application pédagogique

Dans une simulation, une demande d’inscription à un atelier est admise; le dossier d’organisation est créé. L’atelier lui-même reste à confirmer. La fiche de suivi conserve la référence de la demande, l’état du dossier et le résultat observé séparément.

## Limites et contre-exemples

Un test simulé ou local ne permet pas d’affirmer que toute intégration réelle fonctionne. Dans un processus clinique, aucune transition administrative ne permet d’inférer un diagnostic, un traitement approprié ou un effet sur la santé.

## Question de vérification

Quel état attribuer si une demande a été reçue mais que son résultat n’est pas observable?

## Ancrages dans les cours V2

- [UCKK-KOA209 — Orgo : tâches, cases, responsabilités et exécution gouvernée](../../../cours-v2/KOA/UCKK-KOA209.md) : Leçon 2 — Réception et réalisation sont deux états.

- [UCKK-KOA209 — Orgo : tâches, cases, responsabilités et exécution gouvernée](../../../cours-v2/KOA/UCKK-KOA209.md) : Leçon 6 — Clôturer à la bonne échelle.

- [UCKK-KOA210 — Workflows, gates, escalades et clôture](../../../cours-v2/KOA/UCKK-KOA210.md) : Leçon 3 — Rendre le succès terminal observable.

- [UCKK-KOA399 — Projet intégrateur : déployer un mini-écosystème kOA](../../../cours-v2/KOA/UCKK-KOA399.md) : Leçon 2 — Vérifier les frontières et les effets.

- [UCKK-AS251 — Boucles de rétroaction clinique et apprentissage institutionnel](../../../cours-v2/AS/UCKK-AS251.md) : Leçon 2 — Conserver les responsabilités et limiter la circulation des données.

- [UCKK-KOA308 — Design d’un écosystème de systèmes](../../../cours-v2/KOA/UCKK-KOA308.md) : Leçon 5 — Gérer les interactions et les preuves sans fusionner les états.

## Repères documentaires

Ces références proviennent de la matrice. Les notices ne valent pas lecture intégrale ; les fiches V2 sont des adaptations pédagogiques, pas des preuves indépendantes.

- **R-091 — Orgo, système opérationnel** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-092 — Artefacts d’intégration opérationnelle** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-094 — Guide de tests de conformité** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-117 — Inventaire des services publics et problématiques de santé** — Pistes de diagnostic, pas des mesures observées [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-036 — Principes et invariants de kOA** — Spécification d’architecture, non preuve de déploiement ; extrait source consulté, adaptation française à valider. [Voir l’index documentaire](../../INDEX_REFERENCES.md).

Correction conservée dans le dossier pédagogique distinct ; ne pas publier automatiquement les corrigés ni les documents de provenance.
