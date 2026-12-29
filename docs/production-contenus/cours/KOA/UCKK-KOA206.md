# UCKK-KOA206 — ethiKos : délibération structurée et décision civique

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Étudier la délibération comme pipeline : consultation, arguments structurés, drafting, décision, accountability.

Une discussion qui accumule des commentaires sans rendre visibles les options, les objections et l’autorité de décision risque de prolonger le conflit. Ici, on construit une délibération dont la décision peut être expliquée et contestée, puis suivie dans le temps.

**Objectifs du registre :**

- structurer un débat.
- produire une décision publiable.
- documenter la contestation.
- relier délibération et exécution.

## 2. Concepts

**Consultation** : collecte d’avis. **Argument** : justification délimitée d’une proposition. **Amendement** : modification soumise à examen. **Lecture** : résultat brut ou interprété d’une mesure de soutien. **Décision civique finalisée** : choix enregistré par le propriétaire compétent, distinct de la lecture et du travail qui en découle.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Transformer une discussion en matière examinable

R-086 présente la délibération comme une mise en forme du raisonnement collectif, sans lui donner la fonction de décider. La formulation d’un enjeu précède les options ; chaque option doit avoir des raisons, des objections identifiables et une description de ses contraintes. On garde les amendements et leurs auteurs dans un périmètre proportionné. Un désaccord ne se résout pas en fusionnant tous les textes : il faut préciser la question à laquelle chaque proposition répond et ce qu’il faudrait vérifier pour faire évoluer l’opinion.

### Leçon 2 — Distinguer les lectures du choix final

La décision d’architecture R-087 attribue la finalisation des décisions civiques de Konnaxion à eThikos après des lectures éventuelles, notamment Smart Vote ou EkoH. Le résultat d’une lecture est une aide à la décision, pas un acte final à lui seul. Une décision publiable doit donc préciser l’option retenue, la procédure et la justification de l’autorité compétente ; une lecture défavorable ne doit pas être supprimée pour rendre la décision plus consensuelle qu’elle ne l’est. Un choix qui suit une majorité et un choix qui s’en écarte demandent tous deux une procédure lisible.

### Leçon 3 — Passer du choix au travail sans fusionner les rôles

R-087 prévoit, pour une décision civique de ce périmètre, une transmission directe du DecisionRecord finalisé de Konnaxion vers Orgo. La conséquence opérationnelle relève d’Orgo ; Konnaxion conserve l’état civique, et UCKK peut, indépendamment, exploiter la décision pour sa fonction de diffusion. Une transmission documentée ne prouve pas qu’un raccord natif soit déployé. R-010, document de cadrage d’Orphée, rappelle que la couche de gouvernance ne se confond pas avec l’autorité humaine, pédagogique ou institutionnelle.

### Exemple appliqué (simulation)

Un groupe fictif hésite entre ouvrir un local en soirée, ouvrir le samedi ou tester une formule hybride. Les raisons portent sur l’accès, les coûts et la présence de responsables. Un amendement limite le pilote à quatre semaines. La décision motivée retient le pilote hybride et demande une évaluation après la dernière semaine ; la tâche de collecte revient à une équipe distincte.

## 4. Atelier

Distribuer les rôles de participant, modérateur, décideur et responsable de travail. Rédiger une question, trois options, six arguments et un amendement. Simuler une décision et un refus de mise en œuvre si une condition attendue n’est pas remplie.

## 5. Traces

Conserver la question initiale, les arguments numérotés, les différentes lectures, l’option choisie, les contestations non résolues et la condition d’exécution.

## 6. Délibération

La décision motivée peut-elle s’écarter d’un avis majoritaire pour une raison procédurale ou matérielle ? Dans cette simulation, quelles conditions empêchent l’exception de devenir un pouvoir discrétionnaire ?

## 7. Livrable

Dossier de décision et fiche de transmission du travail comportant l’objet, le responsable, le critère de résultat et les raisons conservées.

## 8. Révision

Contrôler que la consultation ne se confond pas avec la décision, que celle-ci reste reliée au raisonnement public et que l’exécutant n’est pas déclaré simple propriétaire de l’autorité civique.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Verser les pièces fictives à l’archive du cours ; conserver la version de la décision d’architecture et le statut de simulation de la transmission.

### Références reliées à la matrice éditoriale

- **R-086 — Délibération structurée.** Structurer arguments et objections. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/06_deliberation.md`.
- **R-087 — Décision d’architecture sur la finalisation civique.** Situer la finalisation par eThikos et le transfert à Orgo. Décision documentée, à distinguer de son déploiement. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/90-reference/adr/adr-0007-konnaxion-ethikos-decision-authority.md`.
- **R-010 — Orphée — Gouvernance Ethikos et Konnaxion.** Questionner l’autorité humaine dans un projet concret. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/projet-orphee-walk-straight-6d4a52e5/documents/08_gouvernance-ethikos-konnaxion.md`.

### Points ouverts avant publication

Jeu de profils contradictoires et gabarit d’enregistrement de décision.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
