# UCKK-KOA304 — Résilience hors ligne, fail-closed integrity et souveraineté numérique

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Former aux principes de résilience : offline-first, intégrité fail-closed, vérification, autonomie locale et souveraineté numérique.

La capacité d’un système à continuer un travail local sûr et à reconnaître ce qu’il ne sait plus garantit une partie de son autonomie. La résilience ne consiste pas à maintenir coûte que coûte chaque opération : elle exige que l’on sache interrompre précisément une transition non vérifiée tout en préservant les activités compatibles avec l’état connu.

**Objectifs du registre :**

- expliquer fail-closed.
- concevoir un mode hors ligne.
- réduire la dépendance.
- auditer une chaîne d’intégrité.

## 2. Concepts

**Résilience** : capacité à traverser une perturbation et à restaurer des fonctions essentielles. **Refus en cas d’intégrité incertaine (fail-closed)** : suspension de la transition protégée lorsqu’une condition obligatoire n’est pas établie. **Dérivation reproductible** : sortie obtenue de nouveau à partir d’entrées, paramètres et transformation identifiés. **Souveraineté numérique** : pouvoir effectif d’inspecter, conserver, utiliser et quitter des dépendances numériques.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Délimiter le refus de sécurité

Lorsqu’une nouvelle version provient d’une transmission incomplète, poursuivre son activation crée un risque de propager des résultats que l’on ne sait plus relier à l’état validé. Le refus doit viser l’opération concernée : il bloque cette activation. Il n’implique pas que toute lecture de l’état antérieur ni tout échange de travail non canonique doivent subir un arrêt général. On distingue les facultés sûres maintenues, les opérations suspendues et l’information nécessaire pour reprendre chacune. Cette distinction protège à la fois la fiabilité et l’autonomie des utilisateurs.

### Leçon 2 — Assurer la reproductibilité d’une transformation

Une dérivation de l’état d’information n’est pas vérifiable si sa transformation dépend de fichiers modifiés sans identifiant ou de paramètres inconnus. La version 9 étudiée demande notamment l’identification de la transformation, des entrées logiques exactes, des paramètres, de la chaîne d’outils et des résultats, avec la nature de la garantie de déterminisme revendiquée. Si l’on recalcule un total à partir d’un tableau local sans noter la version du tableau, un autre intervenant n’a pas de base fiable pour comparer. On fixe donc la provenance avant de tirer une conclusion d’un résultat.

### Leçon 3 — Mesurer l’autonomie réellement disponible

Un fournisseur peut autoriser le retrait d’un client dans un contrat sans lui donner la possibilité matérielle de récupérer ses données et de les utiliser ailleurs. L’audit des dépendances ne porte pas seulement sur un droit de sortie abstrait. Il estime les formats exportables, moyens de rétablir une identité, dépendances relationnelles, temps, coût, compétences, contraintes juridiques et pertes associées. La souveraineté devient une capacité à vérifier à l’avance. Il faut documenter également les dépendances qui sont volontairement conservées, et les raisons.

### Exemple appliqué (simulation)

Une bibliothèque fictive perd son accès au réseau et reçoit d’une clé de transfert une version de son registre dont le contrôle échoue. L’équipe refuse d’activer ce nouveau registre, mais continue à consulter la version antérieure avec sa date visible et consigne séparément de nouvelles observations. La réconciliation attend une procédure reconnue. Un calcul de fréquentation local indique ses fichiers sources et paramètres ; il ne se présente pas comme une mise à jour du registre de référence.

## 4. Atelier

Produisez une fiche des fonctions essentielles d’un organisme fictif. Pour chacune, décrivez le mode normal, le mode dégradé, les conditions de refus, l’état local utilisable, le responsable de reprise et les preuves de restauration. Simulez une altération de fichier, une coupure et une dépendance non exportable. Comparez le coût d’un remplacement et celui d’une simple restauration.

## 5. Traces

Conservez la liste des versions et empreintes, le tableau des fonctions, le journal des refus et des opérations maintenues, et les conditions de rétablissement. N’incluez pas de données sensibles ni de véritables secrets.

## 6. Délibération

Le droit d’ignorer un refus automatique devrait-il exister pour une personne responsable ? Distinguez décision d’urgence documentée, nouvelle donnée de confiance et simple contournement d’un contrôle, puis exposez les conséquences de chaque choix.

## 7. Livrable

Remettez une stratégie de résilience testée par les trois scénarios de l’atelier, un rapport d’autonomie numérique et une proposition de retour contrôlé à un état de référence connu, sans promettre une disponibilité totale.

## 8. Révision

Vérifiez qu’aucune fonction maintenue n’a besoin de la version refusée, que chaque dérivation indique ses entrées et que les coûts de sortie incluent les usages humains autant que les fichiers.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Datez les dépendances évaluées, les versions des références de résilience et de reproductibilité et les essais réalisés sur le matériel pédagogique fictif. Ne transposez pas les résultats à un déploiement non testé.

### Références reliées à la matrice éditoriale

- **R-100 — Résilience et autonomie.** Définir continuité sûre en mode local. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/10_resilience_autonomy.md`.
- **R-103 — Dérivations et reproductibilité en v9.** Identifier les dépendances non figées. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v9/Derivations-and-Reproducibility.md`.
- **R-104 — Audit de dépendance et de possibilité de sortie.** Évaluer la possibilité de sortie effective. Pistes de diagnostic, pas des mesures observées. Référence : `projets/power-dynamics-31578de7/documents/assessment/dependency-exit-audit.md`.

### Points ouverts avant publication

Essai local sans réseau avec paquet corrompu et retour sûr.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
