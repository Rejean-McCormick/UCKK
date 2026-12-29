# UCKK-KOA302 — Runtime Packs, Kristal Exchange et distribution hors ligne

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Étudier la distribution portable de connaissances validées et l’usage hors ligne de packs vérifiables.

Un organisme doit pouvoir emporter une connaissance structurée dans un autre environnement, même lorsque l’accès au réseau n’est pas assuré. Le transport, la consultation et l’état de référence sont trois problèmes liés mais différents. Il faut apprendre à les séparer avant de concevoir des procédures de remise en service.

**Objectifs du registre :**

- expliquer un runtime pack.
- préparer une distribution.
- vérifier un paquet.
- concevoir une opération hors ligne.

## 2. Concepts

**Kristal Exchange** : dans les spécifications étudiées, emballage portable d’un état et de ses matérialisations, permettant d’en examiner l’intégrité ; il ne constitue pas à lui seul l’état logique. **Runtime Pack** : ensemble de représentations dérivées destinées à la lecture ou au calcul local ; ces représentations ne deviennent pas l’autorité de la connaissance. **Release Set** : regroupement de versions compatibles selon l’architecture étudiée. **Empreinte** : résultat d’un calcul sur des données, utilisable pour détecter une modification.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Distinguer contenu, transport et matérialisation

La même connaissance peut être transportée dans des emballages différents, tout comme un ouvrage peut être distribué dans plusieurs présentations sans changer ses propositions. La version 9 sépare ainsi l’état logique et les emballages d’échange qui le rendent portable. Il faut identifier la référence logique avant de comparer les fichiers. Deux emballages identiques en apparence ne prouvent pas qu’ils transportent la même version ; deux emballages distincts peuvent correspondre au même état. L’empreinte d’un fichier ne remplace pas sa position dans une chaîne de validation.

### Leçon 2 — Calculer localement sans établir une deuxième autorité

Une représentation conçue pour servir rapidement des consultations peut comporter des tableaux préparés, des index et des résultats de calcul. Ces représentations deviennent dangereuses lorsqu’une correction directe y échappe au mécanisme de gestion de la connaissance. La proposition du Runtime Pack consiste notamment à lier les dérivations à l’engagement de l’état logique source. Les index reconstruisibles peuvent être renouvelés, alors que l’évolution de l’autorité suit son propre processus. Le lecteur sait quel état lui est présenté et peut, lorsque les conditions le permettent, vérifier une dérivation.

### Leçon 3 — Préparer le fonctionnement hors connexion

La conservation locale d’un état vérifié réduit certaines conséquences d’une perte de connexion, mais ne garantit ni la fraîcheur des renseignements ni la disponibilité de tous les services. Dans l’architecture proposée, la vérification, l’état actif, le rétablissement et la santé d’exécution sont attribués à kristal_runtime ; le rôle du kOA Node Agent dans les transitions privilégiées demeure limité. La présentation d’un espace n’équivaut pas à une activation d’état. Un environnement autonome a besoin de critères de compatibilité, de vérification et de rétablissement explicites ; les documents étudiés ne prouvent pas que ces capacités soient installées.

### Exemple appliqué (simulation)

Un centre de formation fictif reçoit un ensemble portable contenant deux fiches de référence et un index alphabétique. Le manifeste désigne la version de chaque fiche et l’engagement source de l’index. Une nouvelle version de l’index peut être produite sans déclarer que les fiches ont changé. Si l’empreinte attendue d’une fiche ne correspond pas à celle reçue, on sépare cet ensemble de la version locale précédemment vérifiée.

## 4. Atelier

Créez trois fichiers texte fictifs : une fiche de connaissance, un index dérivé et un manifeste indiquant les versions et les empreintes calculées avec un outil local. Dupliquez le dossier, modifiez une fiche dans le duplicata et constatez le changement d’empreinte. Écrivez la conduite à tenir pour une réception invalide et une réception valide, sans supposer que l’intégrité technique suffit à autoriser une activation.

## 5. Traces

Gardez les manifestes, les empreintes obtenues, l’identifiant de l’état logique simulé, les contrôles effectués et les décisions de réception. Annotez clairement l’exercice comme une simulation hors contrat.

## 6. Délibération

Qui devrait pouvoir introduire une version nouvelle pendant une absence de connexion ? Distinguez l’intégrité du paquet, la provenance, la permission locale et l’éventuelle réconciliation ultérieure.

## 7. Livrable

Remettez le dossier d’échange simulé, le tableau des résultats de vérification et une procédure de réception et de retour à une version locale antérieure. Nommez les hypothèses de fonctionnement qui restent à vérifier en conditions réelles.

## 8. Révision

Expliquez en vos mots pourquoi le Runtime Pack n’est pas nécessairement une représentation canonique, et pourquoi un fichier intact peut toutefois être périmé ou non autorisé.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Les références techniques sont datées et peuvent être remplacées. Conservez le manifeste de l’exercice et notez la version des spécifications consultées, sans les présenter comme des garanties de logiciel opérationnel.

### Références reliées à la matrice éditoriale

- **R-099 — Échanges et paquets d’exécution en v9.** Distinguer état logique, échange et paquet dérivé. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v9/Exchange-and-Runtime.md`.
- **R-100 — Résilience et autonomie.** Comprendre vérification locale et retour arrière. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/10_resilience_autonomy.md`.
- **R-101 — Kristals hors ligne et procédures.** Examiner une voie de transport hors ligne proposée. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/kristal-farms-d9772a50/documents/docs/10-core/KRISTALS_OFFLINE_ET_PROCEDURES_FR.md`.

### Points ouverts avant publication

Paquet pédagogique figé, intégrité et procédure de vérification hors connexion.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
