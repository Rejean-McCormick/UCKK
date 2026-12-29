# UCKK-KOA211 — SwarmCraft : coordination distribuée humains-agents-outils

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Étudier la coordination distribuée entre humains, agents, outils, tâches, mémoires et contraintes de gouvernance.

La coordination de plusieurs humains, agents et outils ne doit pas rendre chacun incapable de comprendre l’action effectivement menée. Le cours porte sur des délégations bornées, des preuves partageables et des conditions d’arrêt.

**Objectifs du registre :**

- coordonner plusieurs agents.
- garder la responsabilité humaine.
- orchestrer les tâches.
- prévenir la dérive automatique.

## 2. Concepts

**Agent** : participant ou composant qui exécute une tâche bornée. **Délégation** : attribution contrôlée de la capacité d'agir. **Contrainte de lecture** : politique d’admissibilité des connaissances utilisées. **Télémétrie** : traces d’activité observables. **Arrêt** : suspension d’une action sous une condition explicite.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Découper des tâches sans distribuer l’autorité

R-095 positionne SwarmCraft comme une capacité d’exécution gouvernée, distincte de la décision civique, de l’autorité du travail d’Orgo, de la reconnaissance épistémique et de l’activation du système. Cela invite à séparer les responsabilités de préparation, exécution et contrôle. Un responsable attribue un travail borné à une personne ou un composant qui peut effectuer ce travail, sans lui transférer le pouvoir de choisir la finalité. Les entrées et sorties attendues de chaque tâche sont explicitées pour éviter qu’elles se redéfinissent automatiquement.

### Leçon 2 — Conserver les statuts dans les échanges

Une tâche peut utiliser une connaissance admissible selon les politiques applicables. Selon R-095, la consommation d’un artefact n’autorise pas la promotion silencieuse d’un contenu de travail ou contesté en référence reconnue. R-074 distingue actionnabilité et autorité humaine dans la version 6 : classifier un calcul comme automatisable n’est pas conférer la permission de modifier un système. Quand plusieurs agents collaborent, leur mémoire de travail conserve la provenance et la portée des résultats ; une observation nouvelle suit un parcours d’examen propre.

### Leçon 3 — Rendre la coordination réfutable

La responsabilité du travail demeure explicite dans le modèle Orgo R-091. Un agent renvoie les traces et résultats au propriétaire du travail ; il ne déclare pas seul le succès final. Une procédure d'arrêt est nécessaire : si une entrée est absente, si un accès n’est pas autorisé ou si deux agents proposent des résultats incompatibles, le traitement doit revenir à des conditions d’examen désignées. La simulation de ce cours ne suppose ni essaim opérationnel ni orchestration distribuée installée.

### Exemple appliqué (simulation)

Quatre rôles simulent la préparation d’un glossaire : le premier extrait les expressions à examiner, le deuxième vérifie les définitions, le troisième compose une synthèse, le quatrième contrôle les provenances. Un faux énoncé est injecté. Le groupe suspend la diffusion, compare ses preuves et retourne la proposition en correction plutôt que de l'admettre.

## 4. Atelier

Attribuer ces quatre cartes de tâches, fixer les entrées, les contraintes et les permissions. Simuler deux échanges et une interruption. Reprendre après un contrôle explicite du responsable ; le groupe peut simplement travailler avec des fiches papier.

## 5. Traces

Journal de délégation avec horodatages fictifs, entrée et sortie de chaque tâche, limites de droit, divergence et motif de reprise. Ne pas utiliser des dossiers privés.

## 6. Délibération

Un agent donne rapidement une réponse mais ne montre ni ses preuves ni sa méthode. Quand doit-on exiger le contrôle, et comment préserver la possibilité de faire la tâche autrement ?

## 7. Livrable

Graphe de délégation, registre de tâches et preuve d’arrêt/reprise, avec projection des résultats effectivement contrôlés.

## 8. Révision

Évaluer l’indépendance des rôles, la récupération des provenances et le refus de toute exécution non autorisée. Le cours ne prétend pas que SwarmCraft et les autres composants sont raccordés en production.

**Évaluation inscrite au registre :**

- Prototype ou production principale : 40 %.
- Journal de méthode : 20 %.
- Présentation / soutenance : 20 %.
- Révision et archive : 20 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Archiver les cartes de tâches, résultats et conditions d’arrêt. Dater la description du profil et conserver la divergence injectée.

### Références reliées à la matrice éditoriale

- **R-095 — Exécution gouvernée par SwarmCraft.** Délimiter l’exécution gouvernée. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components-SwarmCraft.md`.
- **R-074 — Capacité d’action et frontières humaines en v6.** Séparer compétence d’action et permission. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v6/Actionability-and-Human-Boundaries.md`.
- **R-091 — Orgo, système opérationnel.** Tracer les dossiers sous autorité du responsable. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components-Orgo.md`.

### Points ouverts avant publication

Démonstration contrôlée avec plusieurs participants, traces et arrêts.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
