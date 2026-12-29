# UCKK-KOA210 — Workflows, gates, escalades et clôture

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Concevoir des workflows gouvernables avec seuils, étapes, gates, exceptions, escalades, notifications et critères de clôture.

Une procédure gouvernable sait attendre, refuser, reprendre ou s’arrêter. Au lieu de dresser une suite d’étapes idéales, on modélise aussi les conditions d’admission, preuves, exceptions et états terminaux.

**Objectifs du registre :**

- modéliser un workflow.
- définir des gates.
- prévoir les exceptions.
- documenter la fermeture.

## 2. Concepts

**Procédure versionnée** : description précise d’un parcours de travail. **Condition de passage** : contrôle nécessaire à la transition. **Exception** : situation qui sort du parcours nominal. **Escalade** : impasse remise à une autorité désignée. **Réconciliation terminale** : confirmation du résultat réel d’une opération.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Choisir des transitions plutôt qu’un déroulé irréversible

Une procédure de publication documentaire peut autoriser la préparation d’un artefact avant sa qualification, mais refuser sa diffusion tant que les conditions publiques ne sont pas réunies. R-068 documente des conditions de politique et distingue leurs propriétaires ; R-093 décrit un plan de coordination de travaux aux dépendances explicites. Ce ne sont pas des assertions de mécanismes déployés. Dans une modélisation locale, chaque étape a une entrée, un acteur autorisé, des preuves, un résultat et une voie de refus.

### Leçon 2 — Prévoir les interruptions et les reprises

Une exception n’est pas une erreur dissimulable. Une source indisponible, une autorisation absente ou un état incohérent doit être traité par une transition définie : attente, demande de précision, rejet, reprise après correction ou escalade. Le test décrit dans R-094 insiste notamment sur l’idempotence et les reprises sans duplication d’effet. Une reprise d’instance doit conserver les références et le contexte de la demande initiale ; si son contenu change substantiellement, l’équipe le traite comme un conflit à résoudre, non comme une répétition identique.

### Leçon 3 — Rendre le succès terminal observable

R-094 distingue une réception d’une réussite. Une procédure fiable ne termine pas simplement au moment de l’envoi d’une requête : vérifier l’effet, son reçu, le statut observable et les éventuelles opérations restant à réconcilier. Le critère terminal doit être vérifiable par un responsable et couvrir aussi l’échec. Si la publication a été refusée, la procédure se termine avec un état approprié et une raison conservée. La notification et l’état effectif ne sont pas interchangeables.

### Exemple appliqué (simulation)

Un dossier de cours fictif passe de « rédigé » à « examiné » puis « admissible ». Une publication est demandée, mais le service ne retourne qu’un accusé de réception. On crée un état « effet à réconcilier ». Un document corrigé arrive alors : la demande modifiée est distincte ; l’équipe contrôle l’effet de la première avant d’en soumettre une autre.

## 4. Atelier

Dessiner un graphe d’états comprenant succès, échec, attente et escalade. Injecter trois événements : preuve absente, message identique reçu deux fois, reçu accepté sans effet terminal. Préciser l’autorité et la preuve nécessaires.

## 5. Traces

Écrire version de procédure, tableaux de transitions, clés fictives, résultats attendus/observés et raisons d’escalade.

## 6. Délibération

Faut-il prévoir une exception humaine aux conditions de passage ? Identifier les conditions visibles, la personne compétente et les traces nécessaires, sans accorder de pouvoir général à l’opérateur.

## 7. Livrable

Procédure annotée et cahier d’essais avec au moins cinq cas, dont refus, reprise idempotente et succès terminal.

## 8. Révision

Vérifier que chaque état terminal est motivé et que les erreurs sont traçables. Aucune simulation ne certifie la conformité d’un système réel.

**Évaluation inscrite au registre :**

- Prototype ou production principale : 40 %.
- Journal de méthode : 20 %.
- Présentation / soutenance : 20 %.
- Révision et archive : 20 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Conserver état de départ, version corrigée, résultats des cas et traité des exceptions ; l’archive ne produit aucune activation ni publication.

### Références reliées à la matrice éditoriale

- **R-093 — Plan de coordination des travaux et dépendances.** Étudier la dépendance des lots et les preuves attendues. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/40-integration/orchestration-c0/integration-plan.md`.
- **R-068 — Décisions et conditions de publication.** Comprendre les conditions de publication. Décision documentée, à distinguer de son déploiement. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/40-integration/orchestration-c0/decisions-and-gates.md`.
- **R-094 — Guide de tests de conformité.** Distinguer acceptation et succès terminal. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/60-guides/testing.md`.

### Points ouverts avant publication

Exemple complet avec échec, reprise et critère terminal.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
