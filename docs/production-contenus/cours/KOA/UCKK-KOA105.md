# UCKK-KOA105 — IA comme outil d’analyse, jamais comme autorité finale

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Encadrer l’usage de l’IA dans les systèmes kOA : assistance, extraction, synthèse, critique, mais non autorité cachée.

Un modèle d’intelligence artificielle peut accélérer la recherche, la reformulation et la comparaison. Un risque apparaît quand la recommandation du modèle devient le résultat officiel par défaut, même si celui qui la reçoit ne peut ni en examiner la justification ni la refuser.

**Objectifs du registre :**

- identifier les risques d’IA.
- préserver la traçabilité.
- maintenir un jugement humain.
- définir des limites d’usage.

## 2. Concepts

**Suggestion** : résultat proposé sans pouvoir décisionnel. **Validation** : examen sous des critères identifiables. **Actionnabilité** : aptitude représentée à permettre une action dans un contexte. **Autorité d’exécution** : permission d’effectuer effectivement la transition. **Souveraineté cachée** : délégation de fait, différente d’une délégation déclarée.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Assister sans remplacer le jugement

R-072 présente l’usage de l’IA comme moyen au service d’une construction plus large. On peut partir d'un texte, demander de repérer ses affirmations, puis contrôler les passages proposés. Le résultat plausible d’une génération n’est pas une preuve que le passage existe. Le texte source, sa date et les extraits justifiant chaque proposition doivent rester consultables. Le travail de validation repose sur des conditions connues, pas sur une impression de confiance. On distingue donc gain de temps, qualité des propositions et exactitude des résultats contrôlés.

### Leçon 2 — Observer les délégations effectives

Le cas analytique R-073 décrit un risque de souveraineté cachée : des suggestions deviennent pratiquement souveraines si elles sont adoptées automatiquement, si les paramètres ou règles déterminantes ne peuvent pas être examinés, ou si aucun mode alternatif n’existe. Pour diagnostiquer cela, on demande ce qui se passe quand l’outil se trompe, cesse de fonctionner ou propose une option refusée par un participant. Un contrôle humain purement formel ne résout pas ces difficultés. Une procédure de révision doit prévoir le temps, les informations et les recours nécessaires à un examen réel.

### Leçon 3 — Classifier une action ne l’autorise pas

R-074, dans le contexte de Kristal v6, distingue la représentation d’une action éventuellement automatisable de l’autorité permettant son exécution. On peut donc décrire qu’un calcul est reproductible, ou que l’examen humain n’est nécessaire que dans certains cas, sans conférer de droit de modifier un autre système. Pour un usage local, le responsable décide des actions admissibles et des conditions d’arrêt. Les résultats contradictoires, les informations absentes et les instructions ambiguës doivent déclencher une demande de précision plutôt qu’un scénario artificiellement complet.

### Exemple appliqué (simulation)

Une note fictive dit : « Les documents sont prêts ; la salle n’est pas réservée ; le groupe souhaite se réunir mardi. » Une synthèse automatique propose : « Réunion confirmée mardi. » Les participants identifient la substitution d’un souhait à une confirmation. Ils corrigent le résumé, ajoutent la preuve de réservation à obtenir et interdisent tout envoi public tant qu’elle manque.

## 4. Atelier

Extraire à la main les assertions de cette note. Comparer avec la synthèse fictive ; distinguer assertion exprimée, erreur de modalité et proposition. Écrire une règle d’arrêt applicable à un outil qui rencontre une date souhaitée mais non confirmée.

## 5. Traces

Conserver la note intacte, le résultat proposé, les différences, la justification de la correction et la décision humaine de ne pas confirmer. Écarter toute donnée personnelle des exercices.

## 6. Délibération

Une automatisation répétitive est parfois utile. Préciser à partir de quel moment un résultat devient une décision à conséquence et quelles garanties sont nécessaires pour ne pas transférer de fait l’autorité à l’outil.

## 7. Livrable

Tableau des risques, deux versions de synthèse, règles de contrôle et arbre permettant à un humain de reprendre le travail en mode manuel.

## 8. Révision

Examiner la qualité des vérifications plutôt que la seule rapidité. Vérifier que les corrections reposent sur la source, que les refus sont possibles et que les limites d’automatisation ne sont pas assimilées à des permissions techniques.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Archiver les entrées fictives, règles, résultats contrôlés et date de la spécification v6. Ne pas conserver de données ou de sorties non nécessaires.

### Références reliées à la matrice éditoriale

- **R-072 — Construire avec l’IA sans construire une IA.** Entrer par l’usage non souverain. Référence externe recensée ; texte et version française à vérifier avant publication. Référence : `https://medium.com/@boatbuilder610/building-with-ai-without-building-ai-49348a92c10b`.
- **R-073 — Cas analytique de souveraineté cachée de l’IA.** Repérer les délégations de fait. Scénario ou cas analytique, non preuve empirique. Référence : `projets/power-dynamics-31578de7/documents/cases/ai-hidden-sovereignty.md`.
- **R-074 — Capacité d’action et frontières humaines en v6.** Séparer possibilité d’automatisation et droit d’exécuter. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v6/Actionability-and-Human-Boundaries.md`.

### Points ouverts avant publication

Ateliers de comparaison avec et sans modèle et critères d’arrêt.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
