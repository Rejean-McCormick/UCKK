# UCKK-KOA103 — Plateformes, rôles, permissions et gouvernance

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Étudier la structuration des rôles, permissions, responsabilités, accès, escalades et contrôles dans une plateforme civique.

Dans une plateforme civique, la personne qui s’identifie n’obtient pas nécessairement tous les pouvoirs associés à son organisation. L’objet de ce cours est de concevoir des accès explicites, limités et démontrables, avec des règles applicables par les propriétaires locaux.

**Objectifs du registre :**

- modéliser des permissions.
- définir des rôles.
- concevoir une gouvernance d’accès.
- documenter les responsabilités.

## 2. Concepts

**Authentification** : assurance sur l’identité présentée. **Autorisation** : permission d’effectuer une action sur un objet. **Rôle local** : ensemble de droits dans le périmètre d’un système. **Conditions d’admission** : vérifications nécessaires avant une transition. **Révocation** : retrait d’une permission future, distinct de l’annulation des effets anciens.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — La fédération n’est pas une permission

R-067 sépare la fédération qui répond à la question « qui se présente ? » des permissions que chaque application détermine. Ainsi, les inscriptions et rôles de contexte du campus relèvent d’UCKK-Moodle ; les responsabilités d’organisation et dossiers opérationnels appartiennent à Orgo ; les règles de participation et délibération à Konnaxion. Une identité reconnue par deux applications ne crée pas, à elle seule, le même rôle dans chacune. La conception doit prévoir l’absence de rôle local et le refus par défaut d’actions non attribuées.

### Leçon 2 — Distinguer rôles et objets

Une matrice utile comporte au moins l’acteur ou le rôle, le type d’objet, l’action, les conditions et le domaine du contrôle. Lire un document public n’implique pas de le publier ; proposer un changement n’implique pas de le valider ; administrer un dossier n’implique pas de modifier sa base de connaissances. R-036 rappelle que l’intégration passe par le contrat du propriétaire, non par une écriture directe. On teste les autorisations à la frontière du composant qui réalise l’action plutôt que de se fier seulement au masquage d’un bouton.

### Leçon 3 — Autoriser une publication sous conditions

R-068 conserve une décision de politique : une autorisation humaine initiale portant sur un Kristal spécifique peut permettre des révisions automatiques dans son périmètre public explicite, si chaque révision franchit la qualification. Ce document n’établit pas que le mécanisme est implémenté. Il illustre pourquoi « publier, toujours » serait une permission trop large : l’objet, l’étendue publique, la preuve exigée, le responsable et la révocation doivent être identifiables. Une modification qui sort de ce périmètre réclame un examen au lieu d’hériter arbitrairement de l’autorisation.

### Exemple appliqué (simulation)

Dans un dossier fictif de bibliothèque, le membre lit un document public et propose une correction ; l’éditeur vérifie la forme ; le responsable de publication peut autoriser l’objet P-1, pas P-2 ; un auditeur lit les décisions sans accéder aux dossiers privés. Une révision portant sur P-1 et restant dans le périmètre peut être étudiée pour publication selon les conditions de politique. Un changement d’objet doit être refusé.

## 4. Atelier

Créer une matrice de quatre rôles pour cinq actions : lire, proposer, qualifier, autoriser, publier. Ajouter les conditions propres à la publication. Effectuer six tests simulés, dont absence de rôle local, objet différent et permission révoquée.

## 5. Traces

Tableau initial et corrigé, cas positifs et négatifs, résultats attendus, responsable de chaque admission et question non résolue concernant la révocation.

## 6. Délibération

Un responsable absent impose-t-il une délégation temporaire ? Définir une durée, un domaine et une procédure de retrait qui ne confondent pas urgence et permission permanente.

## 7. Livrable

Matrice d’autorisations, scénarios de vérification et diagramme simple montrant la décision du propriétaire qui réalise l’action.

## 8. Révision

Vérifier que tout refus est motivé, que la fédération n’ouvre pas implicitement de permissions, que les conditions et la traçabilité sont testables et que R-068 reste une politique documentée.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Conserver les données fictives et la version de règles testée. Toute modification future de la matrice doit indiquer quelles permissions et quels tests elle affecte.

### Références reliées à la matrice éditoriale

- **R-067 — Autorisation locale et identité fédérée.** Séparer identité fédérée et autorisation locale. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/40-integration/identity-oidc/local-authorization.md`.
- **R-036 — Principes et invariants de kOA.** Interdire le transfert implicite d’autorité. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Principles-and-invariants.md`.
- **R-068 — Décisions et conditions de publication.** Étudier une autorisation de publication circonscrite. Décision documentée, à distinguer de son déploiement. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/40-integration/orchestration-c0/decisions-and-gates.md`.

### Points ouverts avant publication

Matrice des permissions d’un exemple fictif et jeux de tests.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
