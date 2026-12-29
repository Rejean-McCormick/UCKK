# UCKK-KOA305 — Sécurité, auditabilité et non-domination

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Étudier les garde-fous de sécurité, d’audit, de protection des personnes, de transparence proportionnée et de non-domination.

Sécuriser un écosystème ne revient pas simplement à verrouiller une ressource. Il faut aussi rendre les détenteurs d’autorité identifiables, différencier leur mandat de leur capacité technique et offrir une voie de contestation. Une personne autorisée à agir ne dispose pas pour autant d’un mandat illimité.

**Objectifs du registre :**

- distinguer transparence et surveillance.
- concevoir des droits d’accès.
- prévenir la capture.
- rendre un système contestable.

## 2. Concepts

**Autorisation locale** : règle d’admission à une opération, déterminée par le propriétaire compétent dans un contexte. **Auditabilité** : possibilité de reconstruire les justifications d’un acte et les contrôles pertinents. **Révocabilité** : retrait de l’autorité future. **Réversibilité** : traitement des effets produits antérieurement. **Non-domination** : absence de pouvoir arbitraire impossible à inspecter, contester ou limiter.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Identifier n’est pas autoriser

Une identité fédérée facilite la reconnaissance d’une personne dans plusieurs systèmes. Elle ne lui attribue pas automatiquement les permissions de chaque contexte. Dans l’architecture kOA étudiée, l’organisation de travail et ses rôles relèvent du contexte local d’Orgo ; les règles de participation et de modération sont propres à Konnaxion ; les permissions d’apprentissage dépendent du contexte de cours dans UCKK Moodle. Confondre l’authentification partagée avec l’autorité locale permettrait de contourner des mandats qui ont précisément été confiés à des propriétaires différents.

### Leçon 2 — Auditer les actes sans instaurer une surveillance totale

Pour examiner un acte, on doit pouvoir retrouver le mandat applicable, le contexte, l’objet modifié et les résultats des validations nécessaires. Un registre de sécurité complet au sens opérationnel ne doit pas enregistrer sans discernement toutes les activités privées. On choisit des preuves proportionnées à l’acte et une durée de conservation justifiée. La contestabilité exige qu’un responsable puisse expliquer pourquoi la règle a été appliquée. La protection des traces exige qu’une personne n’obtienne pas, par la procédure de recours elle-même, les informations auxquelles elle n’avait pas accès.

### Leçon 3 — Éviter une souveraineté technique cachée

Une recommandation automatisée peut finir par imposer une décision quand personne ne sait comment elle a été produite, ne peut la mettre en doute, ni retrouver un processus alternatif. Le risque étudié n’est donc pas limité à la détention formelle du pouvoir. On vérifie si l’utilisateur peut demander les raisons, refuser une suggestion, recourir aux autorités responsables et poursuivre des activités essentielles autrement. La révocation retire une permission future ; le sort des effets déjà produits dépend d’un mécanisme de correction ou de réversibilité distinct. Prévoir la portabilité rend aussi la contestation plus effective.

### Exemple appliqué (simulation)

Dans une association fictive, un responsable d’un groupe de travail est également animateur d’une discussion civique. Sa permission d’attribuer une tâche interne ne l’autorise pas à effacer les objections publiques. On inspecte chaque contexte séparément. Si son mandat de travail lui est retiré, les tâches qu’il a créées ne disparaissent pas automatiquement : leur devenir est examiné par l’autorité compétente avec des traces et un recours appropriés.

## 4. Atelier

Dessinez une matrice de quatre rôles et quatre opérations dans deux contextes distincts. Écrivez pour chaque opération l’autorité qui décide, le mandat attendu, la trace minimale et le mécanisme de recours. Construisez deux essais négatifs : authentification valide sans permission locale et permission révoquée. Décrivez séparément une procédure de correction pour l’effet d’un acte déjà exécuté.

## 5. Traces

Conservez une matrice datée, les essais simulés, le résultat de chaque décision d’admission et une description de la protection des traces. Utilisez de faux identifiants. Notez les cas pour lesquels une procédure humaine est indispensable.

## 6. Délibération

Imaginez qu’une mesure de prévention empêche un participant autorisé d’exercer son mandat. Comment suspendre ou réexaminer la mesure sans créer un pouvoir de contournement sans contrôle ? Définissez une voie de recours et un délai.

## 7. Livrable

Rapport de sécurité et de non-domination comprenant la matrice d’autorité, les résultats de vérification et une analyse de la révocation, de la réversibilité et de la possibilité de quitter les dépendances.

## 8. Révision

Démontrez par les essais qu’un rôle n’agit pas hors de son contexte, qu’une révocation ne réécrit pas l’historique et que la contestation n’expose pas les traces privées.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Les analyses de profils et d’autorité sont des descriptions conditionnelles des documents datés. Conservez les décisions de sécurité étudiées, les exceptions proposées et leurs justifications ; un rapport simulé n’équivaut pas à un audit d’une installation réelle.

### Références reliées à la matrice éditoriale

- **R-067 — Autorisation locale et identité fédérée.** Définir les autorisations locales. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/40-integration/identity-oidc/local-authorization.md`.
- **R-105 — Révocabilité, réversibilité et portabilité.** Évaluer révocation et réversibilité. Reconstruction analytique du corpus ; propositions à discuter. Référence : `projets/power-dynamics-31578de7/documents/constitution/revocability-exit-portability.md`.
- **R-073 — Cas analytique de souveraineté cachée de l’IA.** Identifier la capture par les valeurs par défaut. Scénario ou cas analytique, non preuve empirique. Référence : `projets/power-dynamics-31578de7/documents/cases/ai-hidden-sovereignty.md`.

### Points ouverts avant publication

Scénario concret de transparence proportionnée, données personnelles fictives.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
