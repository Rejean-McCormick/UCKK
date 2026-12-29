# UCKK-KOA307 — Mimic vs Annex : intégration sans contamination

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Étudier la stratégie d’intégration des outils externes : imiter quand l’intégration contamine, annexer quand le composant reste isolable.

Un écosystème peut répondre à un besoin couvert par un système externe soit en développant une fonctionnalité propre, soit en maintenant le système externe et en créant une relation explicite avec celui-ci. Les deux positions, désignées ici par Mimic et Annex, permettent d’examiner la maîtrise des fonctions, la séparation des autorités et les conséquences d’une future rupture de relation.

**Objectifs du registre :**

- distinguer mimic et annex.
- évaluer un outil externe.
- préserver le cœur.
- concevoir une intégration propre.

## 2. Concepts

**Mimic** : dans notre grille pédagogique, reproduction d’un besoin fonctionnel dans un périmètre propre, sans copier les éléments propriétaires. **Annex** : recours à un service externe clairement délimité par une intégration. **Adaptateur** : médiateur entre deux interfaces identifiées. **Autorité unique** : un seul domaine est propriétaire de l’état et de ses transitions. **Idempotence** : propriété qu’une répétition reconnue de la même intention n’en multiplie pas les effets.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Répondre au besoin sans reproduire le système entier

Lorsqu’un groupe désire retrouver une fonction particulière d’un outil extérieur, il doit commencer par décrire son besoin et non par dresser un inventaire des écrans de cet outil. Une réalisation propre peut avoir du sens si elle supprime une dépendance disproportionnée et si l’équipe a les compétences pour en garantir le maintien. Elle comporte cependant le coût des exceptions, de l’accessibilité, des migrations et de l’évolution des règles. La grille Mimic ou Annex n’est pas un contrat technique : elle sert ici à expliciter la décision.

### Leçon 2 — Intégrer en maintenant un propriétaire par état

La proposition documentée d’intégration des systèmes externes distingue les commandes adressées au propriétaire, les consultations des représentations de lecture, les événements relatifs à un fait engagé et les artefacts versionnés ou immuables dont la provenance est explicite. Ces distinctions permettent de définir un adaptateur sans instaurer une base partagée où tous peuvent écrire. Si une opération concerne un état détenu par un autre domaine, le système demande au propriétaire de prendre position ; il ne modifie pas cet état par un autre accès. Les contrats et profils adoptés doivent être identifiés, ainsi que les résultats terminaux et la réconciliation des effets.

### Leçon 3 — Anticiper la rupture plutôt que masquer la dépendance

L’intégration peut faciliter une expérience de travail tout en créant une dépendance de fait : perdre le service externe risque alors de dégrader une fonction centrale. Avant de choisir, on étudie la portée du droit de révocation, les effets passés à traiter, la portabilité des données et la possibilité d’un fonctionnement de remplacement. Lorsque la communication souffre de répétitions, les intentions doivent être reconnues sans répéter les effets durables. Une intégration réussie se juge donc par sa séparation des responsabilités et sa capacité de sortie, et non par l’illusion que les systèmes ne font qu’un.

### Exemple appliqué (simulation)

Une organisation fictive veut accéder, depuis son espace d’apprentissage, à des horaires maintenus par un service indépendant. Une adaptation simple publie une représentation de consultation et indique la provenance, tandis que les changements d’horaire restent soumis au service détenteur de la référence. Une réalisation Mimic produirait plutôt une capacité d’horaire propre si cela répond à un besoin de maîtrise et justifie d’assumer le coût de maintenance. Dans aucun cas une base modifiée directement par les deux domaines ne doit apparaître comme deux sources concurrentes.

## 4. Atelier

Choisissez un besoin fictif, par exemple créer un rendez-vous, rechercher un document ou distribuer une notification. Remplissez deux colonnes Mimic et Annex, en indiquant coût, contrôle, maintenance, droits sur les données, caractère remplaçable et impact d’une panne. Pour l’option d’intégration, dessinez les échanges : commande, lecture, événement ou artefact. Simulez une double transmission et l’indisponibilité du partenaire.

## 5. Traces

Déposez la comparaison, les responsabilités, les messages simulés, les identifiants et les états de réconciliation. Indiquez précisément les frontières qui n’ont pas été franchies et les hypothèses sur les droits à vérifier.

## 6. Délibération

Quels bénéfices immédiats justifient que l’on accepte une dépendance à long terme ? À quelles conditions une intégration pourrait-elle être jugée contraire à l’autonomie d’une communauté ?

## 7. Livrable

Note de choix argumentée, carte des responsabilités et contrat d’intégration conceptuel d’une page comportant une procédure de révocation et de sortie. Le contrat est pédagogique, non une attestation de compatibilité réelle.

## 8. Révision

Vérifiez que chaque état a un propriétaire, que les effets répétés ne sont pas dupliqués dans le scénario et que l’option choisie demeure envisageable après la disparition du partenaire.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Conservez la grille de décision et les versions des sources. Marquez les mécanismes d’intégration proposés comme soumis aux profils et contrats réellement adoptés ; l’exercice ne décrète pas la prise en charge d’un service externe précis.

### Références reliées à la matrice éditoriale

- **R-109 — Intégration des systèmes externes.** Examiner les contrats et effets externes. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Integration-External-systems.md`.
- **R-036 — Principes et invariants de kOA.** Éviter les écritures directes et transferts de responsabilité. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Principles-and-invariants.md`.
- **R-105 — Révocabilité, réversibilité et portabilité.** Évaluer la réversibilité du choix. Reconstruction analytique du corpus ; propositions à discuter. Référence : `projets/power-dynamics-31578de7/documents/constitution/revocability-exit-portability.md`.

### Points ouverts avant publication

Critères de décision propres aux deux stratégies et cas comparatifs.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
