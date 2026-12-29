# UCKK-KOA202 — SemantiK Architect : architecture du sens

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Concevoir des structures sémantiques cohérentes pour organiser les concepts, relations, règles et contraintes de sens.

Une langue, une ontologie et un jugement institutionnel ne remplissent pas les mêmes fonctions. Architecturer le sens signifie rendre les relations intelligibles, évaluer les ambiguïtés et rendre discutables les choix de classification.

**Objectifs du registre :**

- définir une ontologie légère.
- cartographier des relations.
- gérer l’ambiguïté.
- relier sens et gouvernance.

## 2. Concepts

**Ontologie légère** : modèle explicite d’entités, catégories et relations utiles dans un domaine limité. **Ambiguïté** : coexistence de plusieurs interprétations plausibles. **Condition de domaine** : périmètre dans lequel une relation a un sens. **Choix classificatoire** : décision d’utiliser une catégorie, qui peut produire des effets pratiques.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Construire une ontologie pour une tâche

Le modèle de R-069 expose le besoin de préciser les significations avant de structurer l’information. Une bonne ontologie légère ne prétend pas définir toute réalité, elle aide des personnes à accomplir une tâche. Dans un parcours de formation, les catégories « inscrit », « présent », « travail rendu » et « apprentissage démontré » distinguent quatre événements. Les relations gardent leur sens local : avoir rendu un devoir n’équivaut pas à avoir démontré une compétence. On définit chaque catégorie avec au moins un exemple et un contre-exemple.

### Leçon 2 — Le pouvoir de catégoriser

R-078 aborde les effets des classifications et interprétations dans les systèmes SemantiK et SenTient. Classer « demande urgente » sous « demande obligatoire » peut modifier les décisions sans que l’utilisateur ait jamais accepté cette équivalence. Une architecture responsable identifie l’origine d’une catégorie, les cas qu’elle doit couvrir et qui peut la réviser. Les doutes peuvent être représentés en conservant plusieurs interprétations plutôt qu’en imposant une équivalence fondée sur la seule proximité des mots.

### Leçon 3 — Langage, identité et gouvernance

SemantiK Architect figure dans la documentation comme responsabilité de planification et de réalisation linguistique. Cette responsabilité ne lui confère ni autorité civique ni propriété des assertions. Le projet v11 (R-070) sépare identifiants d’entité et libellés, ce qui aide à comparer des réalisations différentes sans fusionner les identités. Il faut donc tracer trois actes : représenter un sens, proposer une manière de l’exprimer et admettre une assertion. Aucun succès grammatical ne prouve à lui seul l’exactitude ou l’autorisation du sens exprimé.

### Exemple appliqué (simulation)

Une administration fictive utilise le mot « admissible » pour dire qu’un dossier contient les pièces requises. Une équipe de sélection l’utilise pour dire que le dossier est retenu. En distinguant les deux notions, l’ontologie permet de publier des étapes lisibles sans annoncer une sélection prématurée.

## 4. Atelier

Modéliser « dossier », « demande », « admissibilité documentaire », « décision de sélection », « recours ». Définir trois relations permises et une relation interdite ; proposer une procédure de correction d’une catégorie ambiguë.

## 5. Traces

Définitions initiales et révisions, exemples positifs et négatifs, désaccords et éventuels effets sur les utilisateurs.

## 6. Délibération

Une équipe veut un seul vocabulaire pour toutes les organisations. À quelles conditions les équivalences entre vocabulaires peuvent-elles être testées sans supprimer une distinction locale essentielle ?

## 7. Livrable

Carte d’ontologie légère, glossaire et fiche de contestation d’une catégorie indiquant quelle décision elle pourrait influencer.

## 8. Révision

Vérifier que les concepts ne sont pas de simples mots interchangeables, que la relation interdite est justifiée, et que le traitement du sens ne confère pas d'autorité sur l'état.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Archiver l’ontologie fictive et les variantes non retenues. Identifier la version de spécification de référence sans inventer de nouveaux identifiants canoniques.

### Références reliées à la matrice éditoriale

- **R-078 — SemantiK Architect et SenTient.** Relier catégories, contextes et pouvoir sémantique. Reconstruction analytique du corpus ; propositions à discuter. Référence : `projets/power-dynamics-31578de7/documents/koa/semantik-sentient.md`.
- **R-069 — Sémantique et sens.** Structurer concepts et relations. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/02_semantics_meaning.md`.
- **R-070 — Spécification d’identité sémantique v11, projet de version 4.** Séparer identité et vocabulaire dans le projet v11. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v11/01-core-spec/kristal-v11-core-spec.md`.

### Points ouverts avant publication

Ontologie légère et cas d’ambiguïté avec correction.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
