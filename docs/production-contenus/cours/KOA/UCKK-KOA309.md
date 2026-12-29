# UCKK-KOA309 — Déploiement local-global : du pilote communautaire au réseau fédéré

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Passer d’un pilote local à une fédération de communautés, avec autonomie, synchronisation, standards et gouvernance.

Une expérience communautaire ne se transforme pas en réseau fédéré par la seule augmentation du nombre d’utilisateurs. Il faut pouvoir définir les responsabilités locales, éprouver la portabilité et établir une coopération entre groupes sans leur imposer systématiquement un fonctionnement centralisé. Ce cours propose une méthode de préfiguration du déploiement, et non un programme d’installation.

**Objectifs du registre :**

- concevoir un pilote.
- définir des standards.
- préserver l’autonomie locale.
- planifier une fédération.

## 2. Concepts

**Pilote** : expérimentation limitée, assortie d’objectifs vérifiables et de critères d’arrêt. **Fédération** : relation entre domaines autonomes offrant des mécanismes définis de coopération et de découverte. **Engagement d’état** : référence à un état logique déterminé. **Annuaire** : mécanisme de découverte indiquant où trouver des ressources ou leurs représentations. **Traduction** : adaptation de l’explication et de l’offre à un public, sans masquer les changements de fonction.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Partir d’un besoin local et d’une hypothèse testable

L’expérimentation gagne à commencer dans un milieu ayant une activité réelle à examiner, avec des personnes capables de décrire le problème et de participer à l’évaluation. On spécifie ce qui change, le travail qui reste local et les conditions dans lesquelles les intéressés pourraient refuser le projet. Le document de travail Orphée sur une cohorte locale hybride autour du Cégep de Baie-Comeau fournit une piste pédagogique, non le compte rendu d’une cohorte réalisée. Une première étape peut donc être une simulation d’apprentissage, avant toute expérimentation en situation.

### Leçon 2 — Partager des références sans confondre leurs lieux et leurs états

Les versions 9 et 10 de Kristal examinées éclairent le passage d’engagements d’états externes à des mécanismes de découverte et de fédération. La version 10 distingue les annuaires qui aident à découvrir le lieu d’hébergement d’états et les références instantanées aux engagements précis des éléments concernés. Déplacer le lieu qui offre une ressource n’équivaut pas forcément à modifier cette ressource logique. Une coopération fiable doit conserver l’identifiant et l’état consulté, reconnaître qui contrôle sa diffusion et prévoir qu’un lieu de découverte puisse devenir indisponible.

### Leçon 3 — Préparer le changement d’échelle

L’approche conceptuelle du déploiement et de la traduction adapte les explications et les offres selon différents publics. Dans un deuxième groupe, les attentes, compétences, contraintes matérielles et usages existants ne seront pas nécessairement identiques. Pour fédérer, on décide ce qui doit rester compatible entre groupes : schémas, références, conditions d’admission, droits et garanties de sortie. On ne rend pas identiques les procédures locales lorsqu’il n’y a aucune raison de le faire. L’évaluation recueille les bénéfices mais aussi les coûts de coordination, les pertes d’autonomie et les dépendances nouvelles.

### Exemple appliqué (simulation)

Deux associations fictives organisent des ateliers de formation. Chacune maintient son propre calendrier et ses inscriptions. Elles expérimentent le partage de fiches pédagogiques versionnées et publient un répertoire des lieux où ces fiches sont accessibles. La première change de lieu d’hébergement sans modifier immédiatement une fiche. La seconde distingue désormais dans son registre l’ancienne adresse, la nouvelle adresse et la version de référence, et garde sa compétence sur ses propres inscriptions.

## 4. Atelier

Concevez un pilote de deux semaines sur papier, dans deux collectivités imaginaires. Définissez le problème local, les participantes et participants, les limites, trois mesures d’apprentissage, le mode d’arrêt, les références partagées et les autorisations. Simulez la perte d’un lien de découverte et la décision d’un groupe de se retirer. Définissez les conditions qui justifieraient une prolongation, une adaptation ou l’arrêt de la fédération.

## 5. Traces

Distinguez le journal de chaque groupe, les accords conjoints, les observations simulées et les engagements précis de versions. Documentez également les désaccords et conditions de retrait.

## 6. Délibération

Le passage à une échelle plus grande crée-t-il nécessairement des avantages pour le premier groupe ? Proposez des critères permettant de lui reconnaître le droit de ne pas adopter les phases suivantes.

## 7. Livrable

Plan de pilote et de fédération hypothétique, carte de gouvernance, conventions de découverte, tableau des indicateurs et des seuils décisionnels, procédures de sortie et de poursuite conditionnelle.

## 8. Révision

Évaluez la différence entre un lieu de découverte et une version identifiée, vérifiez que chaque groupe conserve ses responsabilités propres et que les indicateurs mesurent aussi les difficultés, non seulement la croissance.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Conservez les versions des stratégies de déploiement, des textes de spécification et du document de travail Orphée. Tous les résultats de cet exercice sont des résultats simulés ; aucun groupe, partenariat ou service réel n’est déclaré opérationnel.

### Références reliées à la matrice éditoriale

- **R-110 — Annuaires et fédération v10.** Séparer localisation et engagements de fédération. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v10/Directories-and-Federation.md`.
- **R-111 — Déploiement et adaptation aux publics.** Adapter l’explication et les pilotes aux publics. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/13_deployment_translation.md`.
- **R-112 — Projet pilote de cohorte hybride locale.** Étudier un projet de cohorte locale non établi comme résultat. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/projet-orphee-walk-straight-6d4a52e5/documents/06_pilote-cohorte-hybride-locale.md`.

### Points ouverts avant publication

Plan d’un déploiement vérifiable, critères terrain et partenaires confirmés.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
