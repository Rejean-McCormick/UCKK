# UCKK-KOA399 — Projet intégrateur : déployer un mini-écosystème kOA

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Concevoir et documenter un mini-écosystème kOA complet : connaissance, choix, action, mémoire, audit, résilience et gouvernance.

Ce projet intégrateur demande de mobiliser l’ensemble des distinctions acquises en construisant sur papier un mini-écosystème qui fait coopérer connaissance, décision, organisation du travail et apprentissage. Les ateliers sont des prototypes de raisonnement et de coordination ; un déploiement technique réel nécessiterait notamment des contrats à jour, des systèmes disponibles, leurs responsables et des essais indépendants.

**Objectifs du registre :**

- déployer un prototype conceptuel.
- relier les couches kOA.
- documenter les risques.
- présenter un système opérable.

## 2. Concepts

**Démonstrateur** : réalisation limitée permettant d’éprouver des hypothèses. **Conformité** : correspondance vérifiée à un contrat et aux conditions d’une opération. **Admission** : acceptation d’une intention dans un contexte spécifié ; elle ne se confond pas avec la réussite terminale. **Portefeuille** : ensemble sélectionné de productions et de traces justifiant les apprentissages. **Critère de réception** : propriété observable permettant de déclarer une exigence satisfaite dans le périmètre de l’exercice.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Construire un problème et ses responsabilités

Un projet intégrateur débute par un besoin concret, par exemple l’amélioration d’un partage de matériel. L’équipe distingue la formulation d’un problème, les assertions de connaissance à vérifier, la décision de traiter ce problème, les tâches d’exécution et les preuves à conserver. En utilisant les fonctions différenciées de l’architecture kOA, on attribue chaque état et changement à un domaine compétent. Le projet ne sera pas évalué au nombre de composants mentionnés, mais à la possibilité de suivre un cas sans confondre les autorités.

### Leçon 2 — Vérifier les frontières et les effets

Un échange peut être techniquement reçu sans que l’intention demandée soit admissible ou que son effet soit déjà réalisé. Le guide de conformité étudié insiste sur les profils et schémas explicites, l’autorisation et l’idempotence : une même clé de répétition associée à une même intention peut permettre une remise de résultat reconnue ; son association à une intention divergente doit révéler un conflit. Une relance de message ne doit pas dupliquer un effet durable. Le démonstrateur distingue donc admission, réalisation et échec, au moyen d’essais positifs et négatifs ; il ne s’auto-déclare pas conforme à un service réel.

### Leçon 3 — Apprendre des essais et conserver la mémoire

Le projet doit rester intelligible après son exécution. On associe au besoin initial des critères de réception, on enregistre les résultats vérifiables de chaque scénario, puis on interprète les divergences dans un post-mortem. Le portefeuille peut réunir les schémas, argumentaires, essais, traces des décisions, réponses aux incidents et versions révisées. Le document de travail Orphée consacré à l’évaluation, aux portefeuilles et aux microcertifications inspire cette organisation ; il ne délivre pas à lui seul une certification. Une preuve est pertinente lorsqu’elle permet de constater la compétence exercée et ses limites.

### Exemple appliqué (simulation)

Une bibliothèque d’objets fictive possède trois éléments et veut créer une tâche de remise en état pour un élément endommagé. Une assertion initiale signale le défaut avec sa preuve ; une délibération évalue la priorité ; une demande de travail est adressée au propriétaire des tâches ; une réparation simulée est enregistrée ; enfin, le dossier pédagogique explique le changement d’état. Une deuxième transmission de la même demande ne crée pas une seconde tâche. La perturbation du domaine de présentation n’efface ni la décision ni la tâche.

## 4. Atelier

Formez une petite équipe fictive ou travaillez seul en tenant chaque rôle séparément. Écrivez une charte, un jeu de trois données non personnelles, la carte des domaines et le catalogue des opérations. Jouez successivement les sept scénarios suivants : proposition documentée, contestation, décision, exécution, duplication, refus d’une opération non autorisée et perte de connexion. Pour chaque essai, écrivez l’état initial, l’intention, les propriétaires, la décision d’admission, l’état terminal attendu et observé dans la simulation.

## 5. Traces

Le portefeuille contient le jeu de données initial versionné, les décisions et justifications, les essais, les livrables, la liste des anomalies et le post-mortem. Les références aux sources portent leur version et leur statut. Distinguez les résultats observés dans le jeu de rôle des résultats nécessaires à un essai logiciel réel.

## 6. Délibération

Organisez une évaluation contradictoire : une personne défend le projet, une autre cherche les confusions d’autorité, les dépendances cachées et les lacunes de preuve. Les objections restant ouvertes accompagnent le dossier.

## 7. Livrable

Remettez un dossier intégrateur comprenant une architecture lisible, un démonstrateur sur papier, sept rapports d’essai, une analyse de souveraineté et de sécurité, une stratégie de révision et un portefeuille individuel de compétences. Joignez une liste des préconditions restant nécessaires à toute installation réelle.

## 8. Révision

Demandez à une personne extérieure de reprendre le scénario depuis l’état initial, sans explication orale. Corrigez les ambiguïtés et vérifiez le traitement de la duplication, du refus et de la reprise. Évaluez honnêtement les compétences couvertes et les fonctions non éprouvées.

**Évaluation inscrite au registre :**

- Prototype ou production principale : 40 %.
- Journal de méthode : 20 %.
- Présentation / soutenance : 20 %.
- Révision et archive : 20 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Archivez les livrables sous identifiants et versions cohérents. Ce projet documente les apprentissages issus d’un prototype fictif ; il ne revendique ni la disponibilité d’une plateforme, ni sa conformité technique, ni une microcertification accordée.

### Références reliées à la matrice éditoriale

- **R-064 — Composants de l’écosystème et propriétaires des états.** Construire la carte des responsabilités. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components.md`.
- **R-094 — Guide de tests de conformité.** Élaborer des tests de frontières. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/60-guides/testing.md`.
- **R-113 — Évaluation, dossiers de preuves et microcertifications.** Organiser le portefeuille de preuves. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/projet-orphee-walk-straight-6d4a52e5/documents/11_evaluation-portfolios-microcertifications.md`.

### Points ouverts avant publication

Énoncé, jeu de données, critères d’admission, démonstration et grille d’évaluation.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
