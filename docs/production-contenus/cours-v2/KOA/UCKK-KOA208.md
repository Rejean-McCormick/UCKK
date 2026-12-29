# UCKK-KOA208 — Smart Vote : lectures brutes, pondérées et comparables

> **Statut :** matière pédagogique, version V2 approfondie proposée, non validée. Cours approfondi autonome ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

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

Dans le fichier R-009, version 6.2 présentée comme reconstruction analytique, les choix de lecture, de critères, de valeurs par défaut et de classement sont eux-mêmes des lieux où se joue le pouvoir. Un résultat dont seule la valeur finale est affichée ne permet pas de reconstruire le poids attribué à chaque contribution. La possibilité de varier ou de comparer les lectures permet au contraire d'étudier les divergences. Le document R-090 situe plusieurs lectures dans une couche conceptuelle : résultat brut, regard consultatif de compétences situées, critères éthiques ou de risque, éventuellement perspectives de parties concernées. Leur présence dans une définition conceptuelle ne spécifie pas des champs d'entrée exécutables. Pour une comparaison pédagogique, annoncer la population, la règle d'admissibilité et la question à laquelle chacune répond avant de calculer. Ne pas affecter une note de valeur générale aux participants et ne pas substituer au vote brut un résultat dérivé.

### Leçon 2 — Calculer pour rendre l’écart contrôlable

Prenons huit bulletins fictifs pour deux options. Cinq soutiennent A, trois soutiennent B : A reçoit 5 / 8 = 62,5 % et B 37,5 % dans la lecture brute. Supposons des poids consultatifs annoncés de 1, 1, 1, 1, 1 pour les soutiens de A et de 2, 2, 2 pour ceux de B. On totalise 5 et 6, soit 45,45 % pour A et 54,55 % pour B sur onze points de poids. Chaque poids doit être justifiable et susceptible d’être contesté. Ce calcul fictif illustre deux lectures ; il ne décrit pas un algorithme Smart Vote qualifié.

Dans cet exemple, le vote brut de cinq voix sur huit ne change pas lorsqu'un poids consultatif change. Les proportions pondérées reposent sur un autre dénominateur : la somme des points de poids des bulletins inclus dans cette lecture. On peut vérifier les additions avant toute interprétation. Écrire séparément effectif consulté, nombre de bulletins admissibles, bulletins non classés et poids des bulletins utilisés. Si l'on exclut une contribution dont la preuve de compétence n'est pas établie, documenter cette exclusion dans la lecture consultative. Elle n'efface pas son vote brut déjà admissible. Un dénominateur nul signifie que la lecture n'est pas calculable selon la règle ; ne pas le convertir en score nul pour les personnes. Dans une table de calcul, annoncer la précision numérique et garder les sommes exactes. Le choix des poids fictifs est soumis à critique ; aucune généralisation statistique sur un scrutin réel n'est possible.

### Leçon 3 — Distinguer lecture et décision légitime

R-090 présente la fonction conceptuelle de rendre les choix visibles, comparables et contestables. Le résultat pondéré de l’exemple n’autorise pas à déclarer B vainqueur. R-007 pose une intention de visibilité du travail à étudier comme essai ; visibilité et décision collective ne se confondent pas. Le groupe doit expliquer quelle règle s’applique, qui finalise la décision, quelles alternatives demeurent discutables et quels intérêts entrent dans le choix. La transparence adéquate porte sur la formule et ses effets, sans exiger la divulgation de données individuelles inutiles.

La légitimité de la décision ne résulte pas de la simple comparaison des pourcentages. R-090 qualifie sa couche de non normative et insiste sur la qualité du choix sans redistribution silencieuse des droits de décision. La procédure doit donc préciser l'autorité, la règle et la manière de traiter contraintes et désaccords. Dans une simulation, si une option est écartée pour une raison de faisabilité, expliquer quelle condition est établie et conserver son soutien dans la lecture brute. Les travaux concernés par la notice R-007 peuvent être étudiés sous l'angle de la découvrabilité, mais une mise en avant dans un catalogue ne constitue pas une décision politique ni une autorisation d'exécuter. La formule de visibilité utilisée par un service réel n'est pas fournie par la seule notice. Les lecteurs doivent pouvoir comparer un classement de visibilité, les lectures de soutien et le choix final sans croire qu'il s'agit d'une seule variable.

### Leçon 4 — Définir la population et les règles avant le calcul

Une moyenne ou un pourcentage n'a de sens qu'en relation avec son dénominateur et les règles d'inclusion. Supposons que dix personnes puissent participer à une consultation fictive, huit déposent un bulletin, sept se prononcent entre A et B, et l'une s'abstient. Si la lecture brute porte sur les sept suffrages exprimés, indiquer ce périmètre et montrer aussi le nombre de personnes admissibles, de participants et d'abstentions. Si la procédure distingue les bulletins non valides, ne pas les mélanger aux abstentions. Ce sont des règles d'exemple, pas des règles de Smart Vote garanties.

Pour une lecture consultative, une compétence peut rester inconnue ou hors du domaine considéré. Écrire comment le modèle traite cette inconnue sans réduire la personne à zéro. Déclarer la portée de la lecture, les données utilisées, la version de la règle, le statut des poids et les éventuelles exclusions. Si plusieurs populations sont différentes, il est trompeur d'afficher leurs pourcentages comme des mesures directement interchangeables. Le lecteur doit savoir quelle question a été posée, à qui, avec quel critère et sous quelle contrainte de divulgation.

### Leçon 5 — Tester la sensibilité des lectures

La sensibilité est la variation d'un résultat lorsque l'on modifie une hypothèse déclarée. Reprendre l'exemple de huit bulletins. Dans la lecture consultative initiale, cinq points pondérés soutiennent A et six soutiennent B. Si un seul des trois soutiens de B passe de poids deux à poids un, le total devient cinq contre cinq. Si deux de ces poids deviennent un, les points deviennent cinq contre quatre ; les proportions sont alors environ 55,56 % pour A et 44,44 % pour B. Le résultat brut reste cinq contre trois.

Ces variations ne démontrent pas quelle formule est juste. Elles révèlent qu'une petite modification de la règle peut changer une préférence consultative apparente. Expliquer pourquoi les poids ont été retenus, qui en répond et dans quel contexte un changement ouvre une nouvelle version. Ne pas choisir rétroactivement une formule pour forcer le résultat. Préparer plusieurs hypothèses avant calcul, conserver les résultats et identifier les cas où un examen complémentaire est plus prudent qu'une affirmation catégorique. La robustesse mathématique n'est pas en elle-même une preuve de légitimité.

### Leçon 6 — Constituer un dossier de comparaison contestable

Le dossier devrait permettre à un lecteur autorisé de reconstruire les calculs. Dans l'atelier, cela comprend les bulletins fictifs, leur statut d'inclusion, la règle brute, chaque règle consultative, les poids associés et leur justification, les totaux et les arrondis. Le tableau final présente côte à côte les résultats et les limites. Un écart entre eux devient une question de discussion : est-il lié à une différence de composition, à un critère de contexte, à une valeur incertaine ou à une erreur de calcul ?

Prévoir un chemin de correction. Si un poids est contesté pour un domaine inadéquat, conserver la première version de la lecture, vérifier la preuve et produire si nécessaire une version suivante expliquée. Une contestation d'un calcul ne confère pas un accès illimité aux informations confidentielles des votants. Le dossier pédagogique utilise uniquement des bulletins synthétiques ; dans un contexte réel, l'accès aux données doit être proportionné aux règles et mandats applicables. La décision finale, si elle existe, cite les lectures pertinentes et leur écart, tout en indiquant sa propre règle et son autorité.

### Étude de cas 1 — Analyse du scénario initial

Une assemblée fictive choisit un horaire de travaux. Cinq membres préfèrent A ; trois personnes ayant étudié les contraintes techniques préfèrent B. Les deux lectures de la leçon précédente sont rapportées. Un décideur examine la faisabilité, cite les deux résultats et motive une expérimentation sans inventer un consentement unanime.

**Analyse.** Les deux résultats illustrent une divergence d'interprétation. Le choix du pilote se justifie à partir des contraintes matérielles et de la procédure annoncée ; il ne doit effacer ni les voix favorables à A ni celles de B. Une règle de réexamen permet de vérifier le résultat et de répondre à une objection documentée.

### Étude de cas 2 — Une abstention devenue un soutien

Dans une consultation fictive de douze personnes admissibles, neuf bulletins sont reçus : quatre A, quatre B et une abstention. Le tableau affiche 50 % pour A et 50 % pour B sans mention des trois personnes non participantes ni de l'abstention. Un lecteur annonce « l'ensemble du groupe s'est partagé également ».

L'analyse montre que le résultat de 4/8 pour chaque option ne porte que sur les suffrages exprimés. La participation est 9/12 soit 75 %. Une personne s'est abstenue et trois voix ne sont pas constatées. Ajouter la définition du périmètre à côté des résultats ; conserver les absences distinctes de l'abstention. Une lecture consultative peut avoir un autre dénominateur mais ne doit pas effacer cette information. Le cas illustre une erreur de portée, non une règle obligatoire pour un scrutin réel.

### Étude de cas 3 — Des poids ajustés après le résultat

Une consultation fictive présente un résultat brut favorable à A. Un organisateur propose de changer le poids d'une catégorie après avoir vu les résultats, pour mettre B en avant. Il invoque le besoin de mettre en évidence des connaissances spécialisées sans préciser les preuves ni le périmètre.

Le groupe demande de séparer la version initiale et la nouvelle proposition de lecture. Une formule alternative peut être étudiée de façon transparente et motivée, mais ne doit pas remplacer silencieusement une règle adoptée. Il faut préciser quels éléments de domaine sont pertinents et comparer la sensibilité sur un jeu synthétique. La décision relève de la procédure en vigueur ; aucune modification arbitraire de lecture ne crée rétroactivement une autorité. Le dossier conserve la contestation et les limites.

## 4. Atelier

Reproduire les deux calculs avec des fiches anonymes. Modifier un poids de 2 à 1 et noter les résultats : 5 points pour A et 5 pour B, soit 50 % chacun. Comparer la stabilité du choix et écrire une règle de traitement de l’égalité.

### Exercice 1 — Reconstituer le résultat brut

Sur dix suffrages exprimés fictifs, six soutiennent A et quatre B. Calculer les pourcentages.

**Corrigé :** 6/10 = 60 % pour A ; 4/10 = 40 % pour B. Le dénominateur est dix suffrages exprimés. Il faut indiquer séparément les personnes admissibles et éventuellement non participantes, si ces données sont définies. On ne déduit pas que tous les membres du collectif ont voté.

### Exercice 2 — Calculer une lecture pondérée

Quatre bulletins A portent des poids de 1 chacun, trois B des poids de 2 chacun. Calculer les deux lectures.

**Corrigé :** brut : 4/7 ≈ 57,14 % pour A et 3/7 ≈ 42,86 % pour B. Pondéré : 4/(4+6)=40 % pour A et 60 % pour B. Les deux dénominateurs sont différents ; le résultat consultatif ne proclame pas B élu.

### Exercice 3 — Tester une variation

Dans le cas précédent, un poids B passe de 2 à 1. Quel est le nouveau résultat consultatif ?

**Corrigé :** B totalise 5 points ; A, 4. Total 9, soit environ 44,44 % A et 55,56 % B. Le brut demeure inchangé. La variation ne justifie pas à elle seule une modification de l'autorité ou de la règle préalablement déclarée.

### Exercice 4 — Traiter le dénominateur nul

Aucun bulletin ne remplit les conditions d'une lecture consultative. Quelle valeur afficher ?

**Corrigé :** lecture non calculable selon le périmètre actuel ; préciser l'absence d'entrées admissibles. Ne pas afficher 0 % comme si une mesure avait été obtenue et ne pas l'utiliser pour pénaliser les participants. Conserver le vote brut, s'il est calculable.

### Exercice 5 — Distinguer abstention et absence

Sur dix admissibles, huit participent, dont deux s'abstiennent, trois A et trois B. Donner les indicateurs.

**Corrigé :** participation 8/10=80 % ; abstentions 2/8=25 % des participants ; A et B obtiennent chacun 3/6=50 % des suffrages exprimés selon cette règle fictive. Deux personnes n'ont pas participé. Présenter les trois dénominateurs.

### Exercice 6 — Identifier la portée du poids

Un poids élevé est fondé sur une preuve de gestion documentaire. Peut-il être utilisé sans justification pour une question d'organisation artistique?

**Corrigé :** non. Vérifier le lien de la preuve au domaine et au problème. Si le poids ne s'applique pas, signaler cette limite ou proposer une lecture distincte. Une réputation ne constitue pas un indicateur universel de valeur ni une autorisation politique.

### Exercice 7 — Distinguer recommandation et règle

Deux lectures favorisent des options différentes. Qui tranche?

**Corrigé :** l'instance habilitée selon la procédure adoptée. Elle examine les lectures, leurs limites et les objections, puis explique son choix. Si le mandat manque, on ne finalise pas une décision simplement en prenant la moyenne ou en sélectionnant la lecture préférée.

### Exercice 8 — Documenter un arrondi

Une lecture fictive donne 5/11. Quel résultat afficher et que conserver?

**Corrigé :** environ 45,45 % avec deux décimales ; conserver 5 points sur 11 dans les données de calcul. L'arrondi n'est pas une nouvelle valeur exacte. Préciser la précision choisie avant de comparer des écarts proches.

### Exercice 9 — Définir un contrôle d'audit

Un lecteur soupçonne que des poids ont changé. Quelles traces demander sous un cadre autorisé?

**Corrigé :** version des règles, critères, portée, justification et historique des poids, totaux et statut des corrections. Utiliser des données synthétiques ou autorisées ; ne pas demander les informations personnelles non nécessaires au contrôle. Produire une comparaison reproductible.

### Exercice 10 — Distinguer classement et décision

Une proposition arrive en première position d'une lecture de découvrabilité. Peut-elle être déclarée adoptée?

**Corrigé :** non. La notice R-007 concerne une proposition de visibilité ; le classement renseigne une recherche ou une mesure, pas l'autorité finale. Identifier la procédure et les conditions de décision et distinguer les résultats de la lecture.

## 5. Traces

Conserver la table des bulletins fictifs, règles, calculs, modifications des poids, divergences, objections et justification de l’option retenue.

## 6. Délibération

Un vote très proche entre A et B change avec un seul poids. Ce seuil doit-il déclencher une nouvelle consultation, une expérimentation ou un choix direct selon la procédure ? Justifier.

### Évaluation formative 1 — Vérifier les calculs

Produire les résultats de l'exercice 2 et montrer les sommes exactes puis les arrondis. Expliquer l'écart. **Réponse attendue :** 4/7 et 3/7 en brut ; 4/10 et 6/10 en pondéré. **Rétroaction :** corriger toute division par le nombre de personnes dans la lecture de points de poids ; le dénominateur est la somme des poids inclus. Ne pas interpréter 60 % pondérés comme six votes physiques.

### Évaluation formative 2 — Tester deux hypothèses

Construire une variante où chaque poids B de l'exercice 2 devient 1, puis une variante où un poids seulement change. **Corrigé :** à poids tous égaux, la lecture reproduit 4/7 contre 3/7 ; à un seul poids modifié, 4/9 contre 5/9. Décrire pourquoi la conclusion consultative change ou non. **Critères :** règles explicites, conservation de la lecture brute et limites d'interprétation.

### Évaluation formative 3 — Expliquer la légitimité

Rédiger une note où les lectures divergent, une contrainte est discutée, et l'autorité doit finaliser. **Réponse indicative :** conserver les deux lectures, identifier les preuves de faisabilité, expliciter la procédure et les motifs, préserver les objections et la possibilité de révision. **Rétroaction :** si un résultat consultatif devient automatiquement une décision, identifier l'étape et le mandat manquants. Les sources R-009 et R-090 orientent la conception mais ne valident pas la formule.

## 7. Livrable

Tableau des résultats comparables, note de méthode et décision motivée qui conserve le vote brut.

### Projet d’application — Dossier d'audit de lectures comparatives

Produire un jeu de douze participants fictifs, avec au moins huit suffrages exprimés, une abstention et une absence. Définir une règle brute et deux lectures consultatives contextualisées, dont les poids sont justifiés. Calculer toutes les valeurs et garder les totaux exacts, puis comparer deux variantes de sensibilité. Préparer une vue montrant participation, abstentions, suffrages et périmètres. Introduire une contestation de poids et une correction versionnée. Rédiger un dossier de décision fictif, ou expliquer pourquoi une décision ne peut être finalisée faute de mandat. Décrire la différence entre visibilité publique d'une contribution et décision collective. Aucun vote réel ni profil personnel n'est utilisé.

**Grille proposée sur 20 :** définition du périmètre (4) ; exactitude et reproductibilité des calculs (4) ; contextualisation, sensibilité et limites (4) ; procédure, justification et séparation des lectures (4) ; contestabilité et traces (4). 4 = complet et démontré, 2 = partiel, 0 = absent ou contradictoire, 1 et 3 selon justification. Les barèmes formatifs sont des propositions, sans modification des modalités du registre.

## 8. Révision

Vérifier les totaux, les dénominateurs et la portée des poids. Exiger que le résultat brut reste visible et qu'aucune lecture consultative ne devienne automatiquement la décision.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Une lecture opaque

Un groupe fictif compte douze personnes admissibles. Six votent pour A et quatre pour B ; une s'abstient et une ne participe pas. Dans une lecture consultative proposée, chaque A porte un poids de 1 et chaque B de 2. L'équipe annonce « B a gagné avec 57,14 % » sans autre information. Un poids B est ensuite diminué de 2 à 1.

**Questions :** 1. établir les résultats bruts, participation et abstention (4) ; 2. calculer la lecture initiale pondérée (4) ; 3. recalculer après variation (4) ; 4. corriger l'annonce et préciser la procédure (4) ; 5. proposer un dossier de traces et de recours (4).

**Corrigé :** 1. 60 % A et 40 % B sur dix exprimés ; onze participants sur douze, soit environ 91,67 %, une abstention et une absence ; 2. A six points, B huit, total quatorze, 42,86 % A et 57,14 % B ; 3. A six, B sept, total treize, 46,15 % A et 53,85 % B ; 4. B est privilégié par ces lectures consultatives, pas déclaré vainqueur par ce seul résultat. Indiquer mandat, règles, pouvoirs et objections ; 5. conserver données synthétiques, versions, critères, totaux, provenance des poids, justification et mécanisme de correction. Ne pas confondre note de visibilité et décision.

**Grille proposée :** quatre points par question répartis sur résultat, méthode, interprétation et limites. Rien dans ces chiffres ne constitue une qualification de Smart Vote en production.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA208.

## 9. Archive

Archiver le jeu de bulletins synthétique, les calculs reproductibles et le statut d’exercice non représentatif d’un scrutin réel.

### Références reliées à la matrice éditoriale

- **R-009 — Vote éclairé.** Préserver le résultat brut et les vues concurrentes. Reconstruction analytique du corpus ; propositions à discuter. Référence : `projets/power-dynamics-31578de7/documents/koa/smartvote.md`.
- **R-007 — Vote éclairé : rendre les meilleurs travaux visibles dans Konnaxion.** Discuter la mise en valeur des contributions. Référence externe recensée ; texte et version française à vérifier avant publication. Référence : `https://medium.com/@boatbuilder610/smartvote-a-governance-grade-like-that-surfaces-the-best-work-in-konnaxion-9110973383e4`.
- **R-090 — Décision et légitimité.** Distinguer l’aide et la décision légitime. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/07_decision_legitimacy.md`.

### Points ouverts avant publication

Exemple chiffré reproductible avec calculs et interprétation des divergences.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
