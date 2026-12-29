# RC-ARC-025 — Modèle de procédure, instance de dossier et tâche

**Statut :** proposition éditoriale française à qualifier · **Type :** concept · **Version :** 0.3

## Définition

Le modèle de procédure définit transitions et conditions génériques; le dossier représente une occurrence de travail; la tâche délimite une responsabilité et une production particulière.

## Développement

R-091 décrit Orgo comme système opérationnel responsable de ses signaux, procédures, dossiers, tâches et opérations d’intégration. R-092 distingue ces états transactionnels d’autres artefacts du système de connaissance. Une activité enregistrée dans un dossier ne modifie pas nécessairement la procédure qui la régit.

Pour une occurrence, conserver la version du modèle appliqué, le contexte, les événements reçus, la responsabilité et les critères de clôture. Une procédure révisée doit préciser ce que deviennent les dossiers existants. Une tâche partielle peut être acceptée ou achevée sous ses conditions tandis que le dossier conserve des suites en attente. Le traitement des exceptions (information manquante, refus ou délai inattendu) mérite des transitions explicites. La représentation de suivi doit rester cohérente avec les preuves disponibles.

## Application pédagogique

Une institution fictive suit une procédure de prêt de matériel. Le modèle prévoit demande, vérification, remise et retour. Le dossier d’une demande précise la version appliquée. Une tâche de préparation du matériel est terminée alors que la remise n’a pas eu lieu et le dossier garde cet état.

## Limites et contre-exemples

La clôture d’une tâche n’établit pas celle du dossier ni la satisfaction du besoin initial. Un processus élaboré à partir d’une simulation ne constitue pas un traitement opérationnel ou clinique validé.

## Question de vérification

Comment préserver le sens des décisions antérieures lorsque la procédure générique est modifiée?

## Ancrages dans les cours V2

- [UCKK-KOA209 — Orgo : tâches, cases, responsabilités et exécution gouvernée](../../../cours-v2/KOA/UCKK-KOA209.md) : Leçon 4 — Construire la distinction entre modèle et instance.

- [UCKK-KOA210 — Workflows, gates, escalades et clôture](../../../cours-v2/KOA/UCKK-KOA210.md) : Leçon 4 — Modéliser les garde-fous par état et par transition.

- [UCKK-AS206 — Systèmes d’exploitation sociotechniques](../../../cours-v2/AS/UCKK-AS206.md) : Leçon 2 — Construire un travail suivi plutôt que déclarer des intentions.

- [UCKK-AS251 — Boucles de rétroaction clinique et apprentissage institutionnel](../../../cours-v2/AS/UCKK-AS251.md) : Leçon 4 — Structurer l'état sans confondre événement et résultat.

## Repères documentaires

Ces références proviennent de la matrice. Les notices ne valent pas lecture intégrale ; les fiches V2 sont des adaptations pédagogiques, pas des preuves indépendantes.

- **R-091 — Orgo, système opérationnel** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-092 — Artefacts d’intégration opérationnelle** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-094 — Guide de tests de conformité** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-117 — Inventaire des services publics et problématiques de santé** — Pistes de diagnostic, pas des mesures observées [Voir l’index documentaire](../../INDEX_REFERENCES.md).

Correction conservée dans le dossier pédagogique distinct ; ne pas publier automatiquement les corrigés ni les documents de provenance.
