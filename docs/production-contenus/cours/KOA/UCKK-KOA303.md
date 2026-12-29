# UCKK-KOA303 — Archives vivantes, post-mortems et mise à jour du canon

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Apprendre à maintenir un canon documentaire vivant : versions, décisions éditoriales, corrections, post-mortems et révisions.

Une archive vivante conserve simultanément les traces du passé et les conditions de leur réutilisation. Pour un collectif, le défi n’est pas de choisir entre tout garder et actualiser : il faut savoir distinguer le document adopté qui sert à agir, les sources qui le justifient et les versions qui éclairent l’évolution de cette décision.

**Objectifs du registre :**

- tenir un registre.
- versionner un canon.
- documenter une correction.
- relier archive et apprentissage.

## 2. Concepts

**Canon** : version explicitement retenue comme référence pour un contexte donné. **Historique** : succession d’états, de changements et de justifications. **Révision** : nouvelle formulation ou correction, documentée. **Retour à une version antérieure** : choix d’une version précédemment connue sous des conditions déterminées ; ce n’est pas l’annulation de l’existence des versions intermédiaires.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Séparer récit, source et version normative

Un texte de synthèse peut aider le lecteur à comprendre une longue documentation sans devenir la source de toutes les prescriptions. La politique éditoriale étudiée du livre kOA distingue les couches de récit et les sources de référence. Lors d’une mise à jour pédagogique, on conserve la référence à la spécification et à sa version ; on vérifie si le passage vulgarisé la représente encore correctement. Une note de travail ou un scénario ne bénéficie pas automatiquement de l’autorité d’un document adopté.

### Leçon 2 — Intégrer les enseignements d’un post-mortem

Le post-mortem indique les circonstances, faits et incertitudes d’une action ainsi que les suites proposées. Pour transformer une de ses recommandations en canon, il faut une décision de modification qui précise pourquoi la version précédente ne suffit plus. La discussion doit aussi déterminer si ce problème justifie une modification générale ou une simple exception locale. Un changement sans motif lisible constitue en pratique une perte de mémoire, même si l’historique logiciel des fichiers reste disponible.

### Leçon 3 — Réviser sans faire disparaître le passé

Dans la proposition de fonctionnement de Kristal en version 6, sélectionner une version n’équivaut pas à modifier l’histoire, et le retour à un état antérieur obéit à des vérifications : intégrité, état du cycle de vie, références de validation et reconnaissance, conditions d’applicabilité et politique du propriétaire. Ces distinctions sont utiles en dehors du logiciel : un collectif peut revenir à une procédure éprouvée tout en reconnaissant l’essai suivant et sa conclusion. Il faut néanmoins vérifier que le retour n’introduit pas d’incompatibilité avec des décisions ou obligations entrées en vigueur depuis.

### Exemple appliqué (simulation)

Le guide d’accueil fictif d’une maison communautaire a deux versions : la première donne une marche à suivre orale, la seconde prévoit uniquement un formulaire. Un bilan documente l’impossibilité d’accès au formulaire pour certains usagers. L’équipe élabore une troisième version offrant les deux voies, désigne explicitement cette version comme actuelle et conserve l’explication des deux versions antérieures. Une personne consultant un ancien guide peut découvrir qu’il n’est plus celui qui s’applique.

## 4. Atelier

Écrivez une première version de dix lignes d’une règle locale fictive. Simulez un incident qui révèle sa limite, rédigez un court post-mortem et proposez une nouvelle version. Séparez dans votre dossier les sources, les versions du texte, la décision d’adoption, les annotations du lecteur et les procédures antérieures. Ajoutez les conditions d’un éventuel retour, avec un cas où il faudrait le refuser.

## 5. Traces

Consignez l’identifiant de la règle, les dates et responsables fictifs, la version de référence, les versions remplacées, les enjeux d’applicabilité et les preuves qui ont justifié la révision. Identifiez le statut des propositions encore en discussion.

## 6. Délibération

Une ancienne version conserve-t-elle une valeur pédagogique même lorsqu’elle ne doit plus être appliquée ? Débattez des avantages du maintien des erreurs passées et des nécessités de confidentialité.

## 7. Livrable

Dossier d’évolution d’un article canonique : version initiale, post-mortem, nouvelle rédaction, journal de révision, statut de chaque objet et stratégie de retour documentée.

## 8. Révision

Faites identifier par une autre équipe, sans assistance, le texte actuel, la raison du changement et l’état de la version antérieure. Si un de ces éléments est ambigu, améliorez le dossier.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

L’archive du dossier indique la politique de conservation applicable, ses références, le statut de validité de chaque texte et un index des liens. Elle conserve les divergences significatives plutôt que de réécrire les traces comme si tous avaient toujours été d’accord.

### Références reliées à la matrice éditoriale

- **R-083 — Politique de sources et de versions.** Séparer sources, versions et couches narratives. Architecture ou protocole du livre, non manuscrit publié. Référence : `projets/book-civilizational-coherence-7d59ee3b/documents/book-definition/core/14_SOURCE_AND_VERSION_POLICY.md`.
- **R-096 — Mémoire et apprentissage.** Transformer les incidents en leçons. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/09_memory_learning.md`.
- **R-102 — Activation et retour à un état antérieur en v6.** Montrer qu’un retour arrière ne réécrit pas l’historique. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v6/Workflow-Activate-Rollback-Downgrade.md`.

### Points ouverts avant publication

Gabarit de registre de révision avec responsabilité et justification.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
