# UCKK-KOA203 — SenTient : ambiguïté, propositions incertaines et validation

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Apprendre à traiter l’incertitude, les propositions ambiguës, les conflits de sources et les états non résolus.

Une situation incertaine doit permettre une enquête, non inviter à remplir toutes les lacunes. Ce cours enseigne une méthode pour recueillir propositions et ambiguïtés, en préservant leurs statuts jusqu’à leur examen.

**Objectifs du registre :**

- marquer l’incertitude.
- conserver les conflits.
- éviter les conclusions forcées.
- documenter les conditions de validation.

## 2. Concepts

**Proposition candidate** : interprétation à vérifier. **Conflit** : divergence conservée entre deux énoncés. **Modalité** : distinction entre fait exprimé, souhait, possibilité ou obligation. **Portée** : partie de l’énoncé visée par une condition ou négation. **Résolution** : rapprochement documenté sans pouvoir de reconnaissance automatique.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Préserver les interprétations alternatives

R-079 situe SenTient comme une capacité facultative d’extraction et de résolution : une source nativement structurée n’exige pas nécessairement son intervention. Un texte comme « le groupe peut déposer une demande si le dossier est complet » expose une modalité et une condition ; le transformer en « demande déposée » invente un événement. Une extraction correcte conserve l’énoncé, ses bornes, ses alternatives et la condition. Si le contexte ne permet pas de résoudre l’ambiguïté, la lacune reste marquée.

### Leçon 2 — Conserver des statuts distincts

Le document de sécurité épistémique v7 (R-080) distingue assertion source, assertion dérivée, hypothèse et signal de ressemblance. Une relation repérée par similitude ne devient pas une assertion adjointe parce qu’elle paraît plausible ; une interprétation extraite ne reçoit pas le statut d’une connaissance reconnue. R-079 indique les limites de SenTient : ne pas promouvoir silencieusement une évaluation ni attribuer la reconnaissance. Cette discipline permet de corriger une proposition sans réécrire ce qu’a effectivement exprimé l’auteur.

### Leçon 3 — Le parcours linguistique candidat

R-081 formule, au 21 décembre 2026, une cible de travail reliant éventuellement extraction sémantique candidate, vérification par les propriétaires et réalisation linguistique. Ce parcours n’est ni universel ni normatif. Dans une phrase, il faut préserver rôle, temps, négation et conditions. Deux formulations linguistiques différentes peuvent représenter le même contenu ; une formulation élégante peut aussi en effacer une réserve. L’architecture doit donc évaluer le sens et conserver les preuves, plutôt que mesurer seulement la réussite de l’analyse linguistique.

### Exemple appliqué (simulation)

Deux comptes rendus fictifs sur un événement disent « environ vingt participants présents » et « vingt-cinq personnes inscrites ». L’apparent conflit numérique peut disparaître grâce à la distinction des objets mesurés. Si deux présences sont rapportées pour la même période par des sources distinctes, on maintient les deux propositions et recherche le mode de comptage.

## 4. Atelier

Annoter les deux textes : mesure, estimation ou nombre exact, statut, période, source. Produire deux interprétations, une question de résolution et un critère de validation. Ne pas prendre l’inscription pour la présence.

## 5. Traces

Conserver les textes, raisons des divergences, bornes pertinentes et conditions de l’éventuelle résolution ; enregistrer l’état « non résolu » quand approprié.

## 6. Délibération

Une obligation de complétude pousse l’équipe à décider quelle source est la bonne. Comment organiser un usage de travail qui garde l’incertitude tout en évitant la paralysie ?

## 7. Livrable

Notice d’extraction annotée et petit registre des hypothèses et questions ; justification du statut final de chacune.

## 8. Révision

Contrôler distinction entre affirmation, modalité et fait admis ; identifier une erreur volontaire qui devrait rester non résolue en l’absence de preuve.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Archiver fiche et sources fictives en distinguant modèle conceptuel v7, rôle SenTient et cible linguistique candidate datée.

### Références reliées à la matrice éditoriale

- **R-079 — SenTient et résolution des propositions.** Définir le rôle facultatif de SenTient. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components-SenTient.md`.
- **R-080 — Sécurité épistémique v7.** Ne pas confondre assertion, hypothèse et relation. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v7/Epistemic-Safety.md`.
- **R-081 — Architecture linguistique candidate du 21 décembre 2026.** Étudier la cible linguistique non normative. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/40-integration/multilingual/SENTIENT_LINGUISTIC_ARCHITECTURE.md`.

### Points ouverts avant publication

Exemple de conflit présentant deux sources, seuils et trace de correction.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
