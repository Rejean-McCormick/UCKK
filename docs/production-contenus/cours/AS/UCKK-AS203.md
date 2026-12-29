# UCKK-AS203 — Systèmes déterministes et IA générative

**Voie :** Architecture sociotechnique. **Version :** 0.1 — proposition pédagogique française à relire et valider. **Fiche de référence :** Complète.

Matière de cours préparatoire. Les neuf sections suivent le format UCKK. Les leçons et activités proposées ne sont pas une instruction de déploiement ni une validation institutionnelle.

## 1. Orientation

Certaines activités exigent une réponse identique à partir d'entrées et de conventions identiques : calcul, identité de document, comparaison d'empreintes ou application d'une règle de classement. D'autres nécessitent une exploration ouverte, une reformulation ou la recherche de possibilités nouvelles. Ce cours apprend à répartir les fonctions d'un processus entre mécanismes déterministes et outils génératifs, en conservant la responsabilité de l'autorité qui décide ou agit.

**Objectifs du registre :**

- choisir le bon type de système
- garder la vérifiabilité
- encadrer l’IA
- construire des workflows stables

## 2. Concepts

- **Déterminisme :** propriété d'une opération dont le résultat est défini par les entrées et conventions spécifiées.
- **Reproductibilité :** possibilité de reproduire un résultat dans des conditions et une version déclarées.
- **IA générative :** modèle capable de proposer des textes ou autres contenus, dont les réponses peuvent varier selon leurs paramètres et leur contexte.
- **Entrée figée :** donnée dont la version exacte est identifiée pour l'opération.
- **Validation :** examen indépendant de la conformité ou de la qualité d'un résultat.
- **Exécution autorisée :** action effectuée dans un périmètre explicitement reconnu par le système responsable.

## 3. Matière canonique

### Leçon 1 — Décider où l'identité d'un résultat importe

Une opération demandée plusieurs fois peut être exécutée avec des résultats différents si une entrée non déclarée change. Le classement d'une liste peut varier selon la convention linguistique; une date dépend du calendrier et du fuseau de référence; un résultat peut aussi contenir un numéro aléatoire. Il faut donc déclarer les entrées pertinentes, les versions et les règles.

La politique de déterminisme [R-114] prévoit cette exigence notamment lorsque la définition d'un contenu normalisé, le calcul d'une empreinte ou l'identité d'une opération l'exigent. Elle distingue en outre la production déterministe d'une représentation de sa validation et de sa reconnaissance. Une transformation peut être reproductible et néanmoins produire une représentation dont le sens contredit la règle métier. Le déterminisme ne garantit ni la vérité ni l'autorisation.

### Leçon 2 — Réserver la génération aux étapes qui bénéficient de la variété

Un outil génératif peut proposer des formulations, découvrir des questions supplémentaires, comparer des explications ou imaginer plusieurs plans. Une proposition peut être utile même si elle n'est pas reproduite à l'identique. Mais une étape de génération ne doit pas être substituée sans contrôle à une règle dont les résultats ont des conséquences réglementées ou dont l'identité exacte importe.

Un processus de production peut donc comprendre quatre fonctions :
1. Présenter les sources et la question autorisées.
2. Générer des propositions d'amélioration explicites.
3. Examiner leur sens et sélectionner une proposition.
4. Enregistrer une version choisie et appliquer des règles déterministes de production et de vérification.

Les propositions non sélectionnées restent distinctes du résultat approuvé. On conserve les limites de l'analyse plutôt que de déclarer la sortie vraie parce que la formulation paraît précise.

### Leçon 3 — Fixer les transformations et les frontières d'exécution

Le modèle de dérivation v9 [R-103] identifie la transformation, sa version, ses entrées, ses paramètres, son contexte d'outillage et la déclaration de déterminisme. Un résultat reproductible ne doit pas dépendre silencieusement d'une donnée externe mutable. Une date de consultation, la copie d'une donnée et une version de règle peuvent aider à reconstituer une opération.

La frontière entre connaissance et action est également essentielle. La spécification v6 sur la capacité d'action [R-074] distingue la représentation d'une activité pouvant être automatisée et la permission d'effectuer l'opération dans le système propriétaire. Déclarer qu'une action est prête pour exécution ne confère pas une autorisation. Le propriétaire établit encore leur admissibilité et la validité du contexte.

### Exemple concret — Générer un titre et attribuer un identifiant

Une médiathèque fictive veut produire des titres français descriptifs pour des fiches. L'IA suggère cinq titres; un responsable retient une formulation qui décrit correctement le document. Ensuite une opération déterministe dérive un identifiant de référence à partir d'une représentation normalisée dont la convention est fixée. Un changement de titre suivi d'une mise à jour dûment autorisée n'est pas une erreur aléatoire : il constitue un nouvel état à tracer selon les règles du contexte.

Le processus doit aussi prévoir qu'une proposition soit rejetée si elle introduit un fait inexistant. Ni la génération ni le calcul d'identifiant ne publient automatiquement la ressource.

## 4. Atelier

Décrire un processus fictif de six opérations de production d'un document. Classer les opérations en trois catégories : règle déterministe, proposition générative à relire, décision ou exécution autorisée. Choisir une transformation simple, définir les données et conventions attendues puis répéter un test sur deux entrées identiques et une entrée changée. Simuler une réponse générative incorrecte et préciser son mécanisme de rejet.

## 5. Traces

Conserver les entrées et versions, la règle de transformation, les propositions utiles, leur validation ou rejet et la fiche de test. Distinguer erreurs techniques, questions sémantiques et absence d'autorisation.

## 6. Délibération

Un classement déterministe peut-il reproduire un biais? Quand une variation générative est-elle utile? Quels éléments de contrôle seraient perdus si une proposition devenait silencieusement une action?

## 7. Livrable

Un diagramme d'opérations, un tableau de classification, trois scénarios de test et une justification des frontières d'autorité.

## 8. Révision

**Évaluation prévue au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Critères formatifs : pertinence de la répartition des tâches, explicitation des entrées, tests de réexécution cohérents, séparation entre génération, validation et autorisation.

## 9. Archive

Archiver le processus et ses données de test non sensibles, en différenciant résultats reproduits, résultats simulés et résultats simplement attendus. Aucune démonstration simplifiée ne certifie un composant kOA.

### Ressources documentaires et provenance

Références existantes de la matrice éditoriale. Une notice n’est pas une lecture intégrale. Les leçons sont une adaptation pédagogique originale en français, non une traduction officielle. Avant diffusion, vérifier les versions, le statut et les permissions des ressources.

- **[R-114] Politique de déterminisme.** `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/90-reference/adr/adr-0002-determinism-policy.md`
  - Statut : Décision documentée, à distinguer de son déploiement
  - Apport : Définir les exigences de déterminisme
- **[R-103] Dérivations et reproductibilité en v9.** `projets/kristal-framework-e1b4d9f9/documents/spec/v9/Derivations-and-Reproducibility.md`
  - Statut : Version indiquée ; ne pas la présenter comme déployée actuellement
  - Apport : Identifier les entrées figées
- **[R-074] Capacité d’action et frontières humaines en v6.** `projets/kristal-framework-e1b4d9f9/documents/spec/v6/Actionability-and-Human-Boundaries.md`
  - Statut : Version indiquée ; ne pas la présenter comme déployée actuellement
  - Apport : Maintenir le contrôle de l’exécution
