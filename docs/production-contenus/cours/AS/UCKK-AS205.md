# UCKK-AS205 — Écosystème numérique kOA : de la connaissance à l’action

**Voie :** Architecture sociotechnique. **Version :** 0.1 — proposition pédagogique française à relire et valider. **Fiche de référence :** Complète.

Matière de cours préparatoire. Les neuf sections suivent le format UCKK. Les leçons et activités proposées ne sont pas une instruction de déploiement ni une validation institutionnelle.

## 1. Orientation

L'écosystème numérique proposé par kOA cherche à soutenir plusieurs fonctions qui ne devraient pas être confondues : produire des connaissances, organiser une délibération, établir une orientation, gérer les actions et conserver un retour utile à l'apprentissage. Ce cours explique comment des composants distincts peuvent coordonner ces fonctions tout en restant responsables de leurs propres états.

Les descriptions de [R-037] précisent notamment que certains contrats correspondent à une cible ou à une voie d'intégration datée. L'étude de l'architecture ne doit pas être confondue avec une confirmation de toutes les connexions en production.

**Objectifs du registre :**

- expliquer l’écosystème numérique
- relier ses couches
- identifier ses modules
- décrire son usage institutionnel

## 2. Concepts

- **Écosystème numérique :** ensemble de composants et contrats coordonnant plusieurs fonctions, sans qu'un outil soit nécessairement l'autorité sur tous les états.
- **Couche fonctionnelle :** regroupement conceptuel de responsabilités selon leur objectif.
- **État de référence :** information qui relève de l'autorité d'un propriétaire désigné.
- **Cycle de vie :** succession de transitions et conditions propres à un objet ou une opération.
- **Contrat :** définition explicite d'une interaction, avec versions, attentes, autorisations et résultats.
- **Mémoire :** transformation de traces et retours d'expérience en ressources consultables et réutilisables.

## 3. Matière canonique

### Leçon 1 — Cartographier les fonctions plutôt que dresser une liste de logiciels

Pour comprendre une architecture, partir des opérations que la communauté doit accomplir. Le groupe doit documenter une question, rendre ses arguments accessibles, établir un choix, suivre les responsabilités et apprendre des résultats. Ce sont des fonctions distinctes. Une interface peut en présenter plusieurs sans les posséder ni les rendre équivalentes.

Le cycle de vie présenté dans [R-037] permet de situer des composants : EncyKlopedia contribue à l'acquisition; Kristal porte les états de connaissance structurée dans son périmètre; Konnaxion intervient dans la délibération et les décisions civiques; Orgo prend en charge les états du travail représenté sous son contrôle; UCKK peut utiliser des connaissances dans un contexte de formation. Ce découpage soutient la clarification des responsabilités. Le contexte daté du document distingue les intégrations actuellement déclarées des contrats cibles.

### Leçon 2 — Relier les cycles sans faire circuler silencieusement l'autorité

Une décision produite dans un système peut devenir une demande de travail dans un autre. Les deux états gardent des autorités et cycles distincts. L'envoi d'une décision n'établit pas que le travail a été exécuté; une transition de traitement peut être refusée ou ne pas être admissible. L'architecture établit donc des échanges explicites : proposition d'interaction, identification et autorisation, admission, traitement dans le périmètre du destinataire, reçu ou résultat, rapprochement.

De même, l'acquisition d'un document n'est pas sa validation. Sa mise en forme logique ne le reconnaît pas automatiquement comme une connaissance de référence. Une vue consommée par UCKK peut dériver d'un état sans changer le statut de la source. Le maintien de ces frontières rend possible la correction des erreurs et la vérification de ce qui a réellement eu lieu.

### Leçon 3 — Faire du retour d'expérience une nouvelle capacité

Une organisation capable d'exécuter des tâches mais incapable de documenter ses réponses réapprendra des choses qu'elle savait déjà. La couche de mémoire et apprentissage [R-096] propose une mémoire active : les actions donnent lieu à des traces, les traces permettent une rétroaction, et la réflexion sur cette rétroaction peut améliorer la prochaine action.

Il reste à identifier le responsable de chaque trace et sa portée. Une observation issue d'une activité peut informer une nouvelle connaissance; elle ne devient pas de ce seul fait une vérité générale. L'équipe doit examiner ses conditions, la comparer aux objectifs et faire relire les conclusions si nécessaire. Les décisions modifiées gardent leur version antérieure et leur motivation.

### Exemple concret — Réorganiser une bibliothèque fictive

Une équipe souhaite améliorer le classement de guides pédagogiques. Elle acquiert des exemples de catalogues, précise leurs sources et organise les observations. Une assemblée compare quatre structures et recommande un essai. Le service responsable transforme ensuite l'orientation autorisée en tâches : préparer une classification, relire les notices et mesurer le temps nécessaire pour retrouver une ressource. Les observations sont documentées et la recommandation évolue. Cet exemple simule des fonctions de l'écosystème sans commander une intégration ou un outil particulier. Le résultat s'apprécie selon l'utilité du pilote, non la seule présence de chaque composant.

## 4. Atelier

Tracer une carte à cinq fonctions pour le cas proposé. Pour chaque fonction, préciser l'objet dont elle est responsable et l'information précisée à l'étape suivante. Décrire une interaction entre deux rôles, avec émission, réception, condition d'acceptation, traitement, résultat et rapprochement. Simuler l'absence d'un résultat et préciser la différence entre « inconnu », « refusé » et « effectué ».

## 5. Traces

Conserver la carte, les états simulés, les références des contrats étudiés et les résultats attendus et observés de la simulation. Distinguer les engagements des composants décrits dans la documentation et les hypothèses de la simulation.

## 6. Délibération

Pourquoi la décision et l'action devraient-elles préserver des états distincts? La multiplication des systèmes est-elle une fin? Quand l'intégration augmente-t-elle ou réduit-elle la responsabilité des autorités concernées?

## 7. Livrable

Une cartographie fonctionnelle de l'écosystème, un exemple de cycle de vie documenté et une fiche de retour d'expérience, avec une distinction des connexions réelles à vérifier et des interactions purement proposées.

## 8. Révision

**Évaluation prévue au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Critères formatifs : qualité du découpage fonctionnel, identification des propriétaires d'état, compréhension des transitions, distinction entre connaissance et autorisation et pertinence de la mémoire.

## 9. Archive

Archiver le schéma et la date des références techniques utilisées. Les propositions et exemples ne valent pas état courant démontré. Une mise en œuvre exige la lecture des contrats appropriés et la vérification du contexte effectif.

### Ressources documentaires et provenance

Références existantes de la matrice éditoriale. Une notice n’est pas une lecture intégrale. Les leçons sont une adaptation pédagogique originale en français, non une traduction officielle. Avant diffusion, vérifier les versions, le statut et les permissions des ressources.

- **[R-033] Qu’est-ce que l’écosystème numérique kOA ?.** https://medium.com/@boatbuilder610/what-is-the-koa-digital-ecosystem-7e5055f0b33b
  - Statut : Notice vérifiée ; texte original en anglais à traduire et valider avant diffusion. Titre français de travail.
  - Apport : Introduire l’écosystème
- **[R-037] Cycles de vie de kOA.** `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Lifecycle.md`
  - Statut : Référence de coordination datée, non garantie de déploiement ; extrait source consulté, adaptation française à valider.
  - Apport : Décrire les cycles distincts
- **[R-096] Mémoire et apprentissage.** `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/09_memory_learning.md`
  - Statut : Document d’orientation, non normatif
  - Apport : Relier l’action à la mémoire
