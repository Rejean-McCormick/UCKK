# UCKK-KOA102 — Systèmes sociotechniques et Grand Jeu numérique

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Lire les plateformes numériques comme systèmes sociotechniques faits de rôles, règles, workflows, interfaces, données et pouvoirs.

Lire une plateforme comme un ensemble de relations entre personnes, règles et artefacts est plus instructif que dresser seulement une liste de boutons. Le cours porte sur l’observation de la puissance effective : qui peut faire quoi, imposer quelles conditions, refuser quel recours et interrompre quel service ?

**Objectifs du registre :**

- analyser un système numérique.
- décrire ses rôles et règles.
- identifier les risques de capture.
- proposer une architecture responsable.

## 2. Concepts

**Acteur** : personne, groupe ou institution capable d’agir. **Rôle** : fonction délimitée par des responsabilités. **Règle** : condition qui ouvre, contraint ou interdit une action. **Capture** : appropriation durable d’une fonction ou d’une relation au détriment de sa finalité. **Contre-pouvoir** : mécanisme rendant une décision ou une dépendance contestable.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — L’architecture est aussi sociale

Si une personne peut modifier des règles d’accès, classer l’information ou exclure un participant, elle détient une capacité qui dépasse l’usage d’un logiciel. Un audit sociotechnique examine simultanément les propriétés techniques et les personnes qui peuvent les changer. R-065 distingue les fonctions du mouvement et de ses outils : administration d’une interface, animation d’un apprentissage et légitimité d’une décision ne sont pas des synonymes. Une architecture robuste écrit ces séparations et organise leur contrôle au lieu de s’en remettre à une bonne intention.

### Leçon 2 — Diagnostiquer des concentrations cumulatives

R-066 propose une lecture multidimensionnelle de la concentration. Des responsabilités séparées en apparence peuvent dépendre du même administrateur, du même fournisseur ou du même canal de distribution. La capture peut aussi apparaître progressivement : une personne acquiert une fonction légitime, puis une seconde et une troisième, sans mécanismes de révocation. R-020 suggère d’examiner les conversions entre ressources et capacité effective : des données permettent une visibilité qui attire des contributions, renforçant l’influence du classement. Il faut localiser ces leviers, pas seulement mesurer un volume de ressources.

### Leçon 3 — La séparation d’autorité comme mécanisme

R-036 exprime des invariants utiles à cette analyse : un seul propriétaire logique par état, pas d’écriture directe dans un autre système, et pas de transfert de pouvoir par le seul rendu. Pour réduire une capture, on peut proposer une interface d’échange qui limite les opérations, un journal contrôlable, des recours indépendants et un mécanisme de remplacement. La possibilité de contester doit être testée : l’existence d’un bouton de réclamation ne dit rien sur l’indépendance du recours ou le délai de réponse.

### Exemple appliqué (simulation)

Un portail de quartier fictif laisse au même groupe la gestion des identités, la modération, le choix des publications visibles et les recours. Même si sa direction est régulièrement renouvelée, le groupe peut influencer quelles propositions sont discutées. Une alternative conserve le portail mais sépare recours, identité et sélection éditoriale. Le succès doit être évalué à partir des demandes de recours effectivement traitées et de la capacité des participants à récupérer leurs contributions.

## 4. Atelier

Tracer une matrice acteurs × règles × données × possibilités de recours pour ce portail. Identifier un chemin de conversion (accès aux traces → information → influence) et une concentration observable. Proposer deux garde-fous, puis expliquer ce qu’ils ne résolvent pas.

## 5. Traces

Noter les hypothèses sur les pouvoirs, les mécanismes observables et les éventuels contre-exemples. Attribuer chaque constat à une règle fictive ou à un texte indiqué.

## 6. Délibération

La concentration technique peut-elle parfois réduire des délais ou des coûts ? Débattre des conditions dans lesquelles elle reste révocable sans rendre l’organisation dépendante d’un seul gardien.

## 7. Livrable

Une carte sociotechnique, une analyse de capture et un projet de répartition de responsabilités contrôlable.

## 8. Révision

Évaluer la distinction entre observation, hypothèse et proposition, la précision des liens de pouvoir et la faisabilité du recours. Rejeter les accusations de capture dépourvues de mécanisme identifiable.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Enregistrer la carte avant et après correction, les critères et une question empirique à vérifier sur une plateforme réelle, avec autorisation de ses responsables.

### Références reliées à la matrice éditoriale

- **R-036 — Principes et invariants de kOA.** Identifier les séparations de responsabilités. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Principles-and-invariants.md`.
- **R-066 — Concentration, accumulation et capture du pouvoir.** Diagnostiquer une capture plurielle. Reconstruction analytique du corpus ; propositions à discuter. Référence : `projets/power-dynamics-31578de7/documents/dynamics/06-concentration-stacking-capture.md`.
- **R-020 — Audit des flux, conversions et captations.** Établir la circulation du pouvoir. Pistes de diagnostic, pas des mesures observées. Référence : `projets/power-dynamics-31578de7/documents/assessment/flow-conversion-capture-audit.md`.
- **R-065 — Séparation des fonctions du mouvement et de ses outils.** Distinguer les fonctions institutionnelles. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/00_separation_of_functions.md`.

### Points ouverts avant publication

Comparaison de plateformes non kOA à documenter.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
