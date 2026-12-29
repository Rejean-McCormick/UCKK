# UCKK-KOA208 — Smart Vote : lectures brutes, pondérées et comparables

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Étudier les votes à lectures multiples : baseline, advisory weighting, seuils, comparaison, transparence et limites.

Une lecture pondérée peut rendre visible le poids de certaines compétences pour une question précise. Elle devient dominatrice si elle remplace silencieusement la voix brute ou masque la règle qui produit ses résultats.

**Objectifs du registre :**

- préserver le vote brut.
- expliquer une lecture pondérée.
- comparer les résultats.
- auditer une décision.

## 2. Concepts

**Vote brut** : lecture où chaque voix admissible compte selon la règle de base. **Poids** : coefficient annoncé pour une lecture consultative. **Dénominateur** : somme sur laquelle le résultat est rapporté. **Divergence** : différence entre les lectures. **Légitimité** : caractère justifiable d’un choix au regard de la procédure et de son autorité.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Deux lectures, deux questions

R-009 distingue les lectures brutes et consultatives. Le vote brut répond par exemple à « combien de voix se prononcent pour chaque option selon la règle commune ? » La lecture pondérée peut répondre à « que suggère une expertise située selon ces poids et cette question ? » Si les lectures sont affichées côte à côte avec leurs hypothèses, l’écart est intelligible. On ne devrait ni réduire toutes les observations à un indice secret ni supprimer une lecture désavantageuse. La règle de décision demeure un objet à documenter séparément.

### Leçon 2 — Calculer pour rendre l’écart contrôlable

Prenons huit bulletins fictifs pour deux options. Cinq soutiennent A, trois soutiennent B : A reçoit 5 / 8 = 62,5 % et B 37,5 % dans la lecture brute. Supposons des poids consultatifs annoncés de 1, 1, 1, 1, 1 pour les soutiens de A et de 2, 2, 2 pour ceux de B. On totalise 5 et 6, soit 45,45 % pour A et 54,55 % pour B sur onze points de poids. Chaque poids doit être justifiable et susceptible d’être contesté. Ce calcul fictif illustre deux lectures ; il ne décrit pas un algorithme Smart Vote qualifié.

### Leçon 3 — Distinguer lecture et décision légitime

R-090 présente la fonction conceptuelle de rendre les choix visibles, comparables et contestables. Le résultat pondéré de l’exemple n’autorise pas à déclarer B vainqueur. R-007 pose une intention de visibilité du travail à étudier comme essai ; visibilité et décision collective ne se confondent pas. Le groupe doit expliquer quelle règle s’applique, qui finalise la décision, quelles alternatives demeurent discutables et quels intérêts entrent dans le choix. La transparence adéquate porte sur la formule et ses effets, sans exiger la divulgation de données individuelles inutiles.

### Exemple appliqué (simulation)

Une assemblée fictive choisit un horaire de travaux. Cinq membres préfèrent A ; trois personnes ayant étudié les contraintes techniques préfèrent B. Les deux lectures de la leçon précédente sont rapportées. Un décideur examine la faisabilité, cite les deux résultats et motive une expérimentation sans inventer un consentement unanime.

## 4. Atelier

Reproduire les deux calculs avec des fiches anonymes. Modifier un poids de 2 à 1 et noter les résultats : 5 points pour A et 5 pour B, soit 50 % chacun. Comparer la stabilité du choix et écrire une règle de traitement de l’égalité.

## 5. Traces

Conserver la table des bulletins fictifs, règles, calculs, modifications des poids, divergences, objections et justification de l’option retenue.

## 6. Délibération

Un vote très proche entre A et B change avec un seul poids. Ce seuil doit-il déclencher une nouvelle consultation, une expérimentation ou un choix direct selon la procédure ? Justifier.

## 7. Livrable

Tableau des résultats comparables, note de méthode et décision motivée qui conserve le vote brut.

## 8. Révision

Vérifier les totaux, les dénominateurs et la portée des poids. Exiger que le résultat brut reste visible et qu'aucune lecture consultative ne devienne automatiquement la décision.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Archiver le jeu de bulletins synthétique, les calculs reproductibles et le statut d’exercice non représentatif d’un scrutin réel.

### Références reliées à la matrice éditoriale

- **R-009 — Vote éclairé.** Préserver le résultat brut et les vues concurrentes. Reconstruction analytique du corpus ; propositions à discuter. Référence : `projets/power-dynamics-31578de7/documents/koa/smartvote.md`.
- **R-007 — Vote éclairé : rendre les meilleurs travaux visibles dans Konnaxion.** Discuter la mise en valeur des contributions. Référence externe recensée ; texte et version française à vérifier avant publication. Référence : `https://medium.com/@boatbuilder610/smartvote-a-governance-grade-like-that-surfaces-the-best-work-in-konnaxion-9110973383e4`.
- **R-090 — Décision et légitimité.** Distinguer l’aide et la décision légitime. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/07_decision_legitimacy.md`.

### Points ouverts avant publication

Exemple chiffré reproductible avec calculs et interprétation des divergences.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
