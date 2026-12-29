# UCKK-KOA308 — Design d’un écosystème de systèmes

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Concevoir un système de systèmes cohérent, modulaire, remplaçable, auditables et capable de relier des sous-systèmes divers.

L’architecture d’un écosystème se construit d’abord en définissant les besoins et les responsabilités. L’assemblage de modules ne suffit pas : il faut savoir où se prend chaque décision, où réside l’état autoritatif et quelles relations sont acceptées. Ce cours synthétise les frontières décrites dans les documents de kOA sans présumer leur réalisation.

**Objectifs du registre :**

- cartographier un système de systèmes.
- définir les interfaces.
- réduire le monolithe.
- préserver l’interopérabilité.

## 2. Concepts

**Écosystème** : ensemble de systèmes coopérant sous des contrats et des responsabilités reconnaissables. **Frontière** : séparation des obligations, de l’autorité et des états de chaque domaine. **Projection** : représentation de données produite pour un usage de consultation, sans transférer l’autorité. **Cycle de vie** : transitions propres à un objet, régies par son propriétaire. **Couplage** : degré de dépendance qu’un changement impose aux autres systèmes.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Attribuer les responsabilités avant les messages

Dans le modèle documenté, Konnaxion traite la délibération civique et ses décisions, Orgo organise le travail, les dossiers et les tâches, EncyKlopedia intervient dans l’acquisition des connaissances et Kristal dans les assertions épistémiques. UCKK porte les fonctions du campus et les représentations de formation. Daat est associé à l’intégration dans les descriptions étudiées ; le périmètre daté doit cependant être relu avant de le considérer comme actif. Ces fonctions ne sont pas interchangeables : une décision civique et une tâche de travail peuvent se référer l’une à l’autre sans constituer le même objet.

### Leçon 2 — Séparer exécution, présentation et interactions

L’architecture de référence distingue aussi kOA-Linux comme plateforme, kristal_runtime pour les fonctions d’activation décrites, le kOA Node Agent pour des opérations privilégiées délimitées et les Koali Spaces pour la présentation. L’Interaction Kernel intervient là où il est explicitement adopté. La distinction empêche d’inférer une autorité à partir du simple fait qu’un composant affiche ou transporte une information. L’accès à une page d’un espace présentant un état ne donne pas nécessairement la permission de modifier cet état.

### Leçon 3 — Faire coopérer des cycles de vie distincts

Le principe propriétaire unique implique que les transitions de chaque état soient admises par le contexte qui en est responsable. La décision documentée de décembre permet d’étudier une relation directe de Konnaxion vers Orgo sans imposer un intermédiaire interne universel. Elle montre notamment que les dépendances doivent être motivées par un échange réel plutôt que par un diagramme abstrait. Une tâche dans Orgo n’est pas achevée simplement parce qu’une décision a été prise en amont ; sa propre conclusion, ses preuves et ses effets peuvent être suivis séparément.

### Exemple appliqué (simulation)

Dans un écovillage fictif, une proposition vise à réparer une serre. Un domaine de délibération examine des options ; un domaine de travail reçoit une demande d’organiser la réparation ; un domaine de connaissances conserve des observations ; un domaine d’apprentissage présente ensuite le dossier pédagogique. Le concepteur distingue le résultat de la délibération, les tâches qui suivent et la mémoire de la réparation. Le remplacement du domaine de présentation ne doit pas entraîner la perte de la décision ni celle des tâches.

## 4. Atelier

Cartographiez quatre domaines pour un projet local imaginaire. Pour chaque état, désignez un propriétaire, son cycle de vie, ses utilisateurs autorisés et les représentations produites. Dessinez les relations nécessaires en identifiant le sens des échanges et les renseignements minimaux. Simulez la défaillance d’un domaine et la substitution du composant de présentation. Proposez les modifications qui réduiraient les dépendances sans perdre les preuves de coordination.

## 5. Traces

Déposez le diagramme légendé, le registre des propriétaires, la liste des messages et un tableau des états modifiés ou maintenus lors de chaque simulation. Distinguez les fonctions documentées de vos choix de conception.

## 6. Délibération

Peut-on toujours réduire le nombre de composants sans perdre une séparation fondamentale des mandats ? Identifiez un regroupement utile et un regroupement qui instaurerait un conflit d’autorité.

## 7. Livrable

Dossier d’architecture d’un écosystème proposé, comprenant quatre domaines au minimum, un modèle d’échanges, les scénarios de défaillance et une décision de conception motivée pour les dépendances retenues.

## 8. Révision

Relisez le diagramme : un lecteur peut-il retrouver le propriétaire d’une décision sans supposer que le composant de présentation la détient, et suivre une tâche jusque dans son cycle de vie propre ?

**Évaluation inscrite au registre :**

- Prototype ou production principale : 40 %.
- Journal de méthode : 20 %.
- Présentation / soutenance : 20 %.
- Révision et archive : 20 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Conservez le dossier de décisions d’architecture et les références datées qui le fondent. Les périmètres et l’état de réalisation des systèmes peuvent évoluer ; ce cours ne constitue donc pas une carte certifiée des services en ligne.

### Références reliées à la matrice éditoriale

- **R-064 — Composants de l’écosystème et propriétaires des états.** Identifier propriétaires et limites. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components.md`.
- **R-036 — Principes et invariants de kOA.** Établir les invariants. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Principles-and-invariants.md`.
- **R-037 — Cycles de vie de kOA.** Tracer les échanges entre propriétaires. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Lifecycle.md`.

### Points ouverts avant publication

Prototype de système simplifié et tests de remplacement.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
