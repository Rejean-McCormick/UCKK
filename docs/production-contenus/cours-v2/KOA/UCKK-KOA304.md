# UCKK-KOA304 — Résilience hors ligne, fail-closed integrity et souveraineté numérique

> **Statut :** matière pédagogique V2 approfondie, proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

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

R-100 présente la couche Résilience/Autonomie comme une définition conceptuelle. Un Runtime Pack contient une projection dont le statut épistémique de source demeure explicite ; le Release Set relie compatibilités entre canaux ; le rôle local de kristal_runtime concerne vérification, état actif, santé et retour. Le Node Agent représente une transition privilégiée et étroite, non une autorité universelle. La distinction explique pourquoi la couche protège une transition sans tout immobiliser. Dans un atelier sans réseau, une consultation locale dont les conditions sont déjà établies peut rester admissible ; en revanche remplacer le contenu utilisé par un paquet dont l'intégrité est incertaine ne l'est pas. La décision de continuité repose sur les exigences du profil concerné. Le fonctionnement proposé dans ces documents ne constitue pas une vérification d'une application installée. Énumérer pour chaque fonction ce qui est maintenu, ce qui est suspendu et les conditions de reprise plutôt qu'annoncer une disponibilité indifférenciée.

### Leçon 2 — Assurer la reproductibilité d’une transformation

Une dérivation de l’état d’information n’est pas vérifiable si sa transformation dépend de fichiers modifiés sans identifiant ou de paramètres inconnus. La version 9 étudiée demande notamment l’identification de la transformation, des entrées logiques exactes, des paramètres, de la chaîne d’outils et des résultats, avec la nature de la garantie de déterminisme revendiquée. Si l’on recalcule un total à partir d’un tableau local sans noter la version du tableau, un autre intervenant n’a pas de base fiable pour comparer. On fixe donc la provenance avant de tirer une conclusion d’un résultat.

R-103 distingue explicitement identité et version de la transformation, entrées logiques exactes, paramètres, contexte des outils, résultats et engagement de déterminisme. Une entrée externe mutable non fixée ne doit pas influencer un calcul présenté comme déterministe. Dans une simulation, une somme annuelle dépend par exemple de la version des relevés, d'une règle d'arrondi, de la période et de la règle de traitement des valeurs manquantes. La comparaison de deux nombres suffit parfois à signaler une divergence, pas à établir que leurs processus sont équivalents. Préparer une fiche de dérivation contenant les éléments déterminants et signaler une dépendance encore inconnue. Lorsque les deux calculs aboutissent au même engagement logique, la spécification R-103 permet une optimisation de recalcul selon ses conditions ; cela n'autorise pas à omettre les entrées pertinentes ni à inventer une équivalence. Le cours utilise ces exigences comme principe de méthode et non comme invocation d'une interface logicielle.

### Leçon 3 — Mesurer l’autonomie réellement disponible

Un fournisseur peut autoriser le retrait d’un client dans un contrat sans lui donner la possibilité matérielle de récupérer ses données et de les utiliser ailleurs. L’audit des dépendances ne porte pas seulement sur un droit de sortie abstrait. Il estime les formats exportables, moyens de rétablir une identité, dépendances relationnelles, temps, coût, compétences, contraintes juridiques et pertes associées. La souveraineté devient une capacité à vérifier à l’avance. Il faut documenter également les dépendances qui sont volontairement conservées, et les raisons.

Le diagnostic R-104 demande deux résultats distincts : sortie accordée formellement et sortie effective. La deuxième tient compte de la migration et du temps, des formats, de l'identité, des preuves de réputation, des barrières juridiques, de la perte de réseau, de la formation, de l'infrastructure et des possibilités de reprise. Pour un organisme fictif, explorer une fonction à la fois. Pouvoir récupérer une copie du contenu ne signifie pas pouvoir restaurer la recherche, les mandats d'accès ou la continuité du travail. Définir une durée, les compétences et le coût estimé, la preuve de lisibilité et les fonctions perdues. Une alternative non qualifiée demeure une hypothèse ; une dépendance choisie n'est pas mauvaise par nature si ses effets sont connus et contestables. La sortie de crise peut consister à restaurer une capacité minimale, tandis qu'une sortie structurelle exige des choix supplémentaires.

### Leçon 4 — Matrice de fonctions et seuils de décision

Un mode hors ligne doit répondre aux usages, pas uniquement à la connexion. Énumérer par fonction l'objet de référence, le résultat attendu, les preuves nécessaires et l'action possible si elles manquent. Par exemple, consulter un guide déjà validé, préparer une observation locale et activer une nouvelle version mobilisent des exigences différentes. Le guide peut rester visible avec son âge et son état d'applicabilité ; une observation peut être conservée comme contribution en attente ; une nouvelle activation ne doit pas être entreprise lorsque le contrôle obligatoire échoue. Ne pas les réunir dans un statut binaire « serveur disponible ».

R-100 distingue projection locale, ensemble de compatibilité, vérification, activation et santé opérationnelle. Dans l'atelier, représenter ces responsabilités par des cartes sur papier plutôt que présumer un dispositif réel. Ajouter un événement d'échec de vérification : le changement est refusé, la dernière référence utilisable est identifiée et les fonctions sûres maintenues. Leur maintien doit rester explicitement conditionnel : échéance dépassée, règle d'accès devenue inconnue ou état non applicable peuvent imposer une limite supplémentaire. Le rétablissement du réseau ne vaut pas contrôle réussi. Décrire quel rôle confirme la réconciliation et quel élément de preuve autorise la transition.

### Leçon 5 — Réconcilier observations locales et états partagés

Deux nœuds peuvent accumuler des observations différentes pendant une interruption. La valeur d'une contribution locale n'est pas déterminée par l'heure la plus récente, surtout lorsque systèmes, synchronisations ou calendriers sont incertains. Préserver chaque observation, son auteur fictif, le contexte, l'objet observé, la version source et le statut. Le système peut ensuite examiner si les informations concernent des faits indépendants, des alternatives incompatibles ou une même opération transmise deux fois. Ne pas fusionner les états autorisés avant que leur propriétaire puisse appliquer les règles reconnues.

Construire un scénario de divergence : deux groupes notent séparément l'état d'un objet prêté et les traces ne concordent pas. La réconciliation conserve les deux observations et signale l'inconnue. Elle peut créer une question à traiter par l'autorité locale, pas une décision automatique de validation. Décrire l'effet attendu d'une répétition : si un événement déjà traité est reçu de nouveau, il ne doit pas conduire à une seconde conséquence. Un essai synthétique vérifie le rapprochement des identifiants et distingue erreur de transport, divergence de contenu et refus d'autorité. Le cours ne spécifie pas de format d'échange réel ; il propose une grille de méthode reproductible.

### Leçon 6 — Préparer un essai d'autonomie et de reprise

Un dispositif documentaire peut afficher une promesse de continuité, mais seule une épreuve circonscrite permet de savoir quelles fonctions continuent réellement. Décomposer les dépendances : accès à l'identité, modèle de données, logiciel, matériel, réseau, compétences et gouvernance. Fixer un périmètre synthétique et une durée cible d'indisponibilité ; noter quelles fonctions sont non essentielles. Simuler successivement une liaison interrompue, un paquet rejeté, une communication répétée et une ressource d'identité indisponible. L'indicateur n'est pas seulement « le fichier existe », mais « l'utilisateur autorisé retrouve l'objet correct et peut justifier son état ».

Pour chaque étape, enregistrer résultat attendu, observation du jeu de rôle, preuve conservée et écart. Un service resté accessible par hasard ne démontre pas la résilience. De même, la récupération d'une sauvegarde ne prouve pas sa compatibilité avec les permissions actuelles. Le rapport doit relier chaque fonction conservée aux conditions qui la rendent admissible et distinguer ce qui n'a pas été éprouvé. L'audit R-104 permet d'ajouter un exercice de sortie : un autre groupe reprend une copie autorisée et estime les compétences et délais manquants. Une reprise immédiate et une transition à long terme sont deux scénarios à qualifier.

### Étude de cas 1 — Analyse du scénario initial

Une bibliothèque fictive perd son accès au réseau et reçoit d’une clé de transfert une version de son registre dont le contrôle échoue. L’équipe refuse d’activer ce nouveau registre, mais continue à consulter la version antérieure avec sa date visible et consigne séparément de nouvelles observations. La réconciliation attend une procédure reconnue. Un calcul de fréquentation local indique ses fichiers sources et paramètres ; il ne se présente pas comme une mise à jour du registre de référence.

**Analyse :** le refus concerne la nouvelle activation, non toutes les activités. La lecture antérieure reste limitée par statut et date. Les nouvelles observations sont candidates à la réconciliation ; la dérivation de fréquentation indique ses entrées et n'altère pas la référence. Aucune mesure de sécurité ne constitue une permission de contourner un contrôle.

### Étude de cas 2 — La même somme, des entrées différentes

Deux lecteurs fictifs obtiennent 180 unités lors d'un comptage. Le premier utilise un relevé V2 dont les valeurs manquantes sont exclues ; le second un relevé V3 et remplace celles-ci par zéro. Le total coïncide. Ils souhaitent déclarer la dérivation identique.

**Analyse :** la sortie égale ne prouve pas l'identité des entrées, transformations ou engagements logiques. Décrire V2/V3, règle de traitement, période et paramètres, puis vérifier quel objet répond à la question. La dérivation doit pouvoir être répétée sous les mêmes conditions annoncées. Si le deuxième résultat est valable pour un autre usage, le conserver sans le confondre avec le premier. Le protocole R-103 demande d'identifier les entrées capables de modifier le résultat plutôt que déduire une garantie d'une seule coïncidence.

### Étude de cas 3 — Un droit de sortie sans reprise effective

Un organisme fictif reçoit une archive de 200 documents exportables. L'outil de remplacement ne connaît pas les liens entre les documents et les états de validation. De plus, aucun transfert des informations de formation ou des règles d'accès n'a été préparé.

**Analyse :** une sortie formelle existe, mais la continuité effective est incertaine. Cartographier formats, relations, identité et compétences ; estimer le délai de reconstitution sur cinq dossiers fictifs, noter les éléments non exportés, chercher un format ou une solution de transition autorisés. Ne pas considérer les 200 fichiers comme preuve de souveraineté. Le rapport indique les fonctions réellement restaurées et celles qui nécessitent une décision et une validation supplémentaires.

## 4. Atelier

Produisez une fiche des fonctions essentielles d’un organisme fictif. Pour chacune, décrivez le mode normal, le mode dégradé, les conditions de refus, l’état local utilisable, le responsable de reprise et les preuves de restauration. Simulez une altération de fichier, une coupure et une dépendance non exportable. Comparez le coût d’un remplacement et celui d’une simple restauration.

### Exercice 1 — Délimiter le refus

Un paquet candidat échoue à la vérification. Une version précédente demeure intacte. Faut-il tout arrêter ?

**Corrigé :** refuser la transition protégée. Examiner séparément les conditions de consultation de l'état antérieur et celles des activités locales ; ne pas déduire une autorisation inconditionnelle.

### Exercice 2 — Classer les états

Un document est reçu, contrôlé puis transmis à un rôle autorisé. Quelle distinction ?

**Corrigé :** réception, résultat de contrôle et passage à l'autorité sont des événements différents. Aucun ne prouve par lui-même activation ou validation.

### Exercice 3 — Dérivation documentée

Un total dépend d'un relevé, d'une date et d'une règle d'arrondi. Quels champs consigner ?

**Corrigé :** identifier version exacte du relevé, transformation et version, paramètres temporels et arrondi, contexte des outils, résultat et degré de déterminisme revendiqué. Signaler les entrées non déterminées.

### Exercice 4 — Entrée mutable

Une transformation utilise des valeurs provenant d'une source extérieure qui change chaque heure. Peut-elle être qualifiée de reproductible ?

**Corrigé :** pas sur cette seule description. Selon R-103, l'entrée déterminante doit être fixée ou éliminée. Documenter la version retenue et les conditions de reproduction.

### Exercice 5 — Sortie formelle et effective

Une association peut exporter ses fiches, mais doit encore reconstituer tous les liens et rôles. Quel constat ?

**Corrigé :** sortie formelle possible ; capacité effective non établie. Mesurer sur un échantillon le délai, les coûts, les formats et les compétences manquants.

### Exercice 6 — Deux observations

Après une coupure, deux dossiers attribuent des états divergents au même objet. Proposer une reprise.

**Corrigé :** conserver les deux observations, identifiants, versions et provenance ; signaler la divergence, traiter par l'autorité concernée. Ne pas écraser l'état partagé par simple copie.

### Exercice 7 — Une dépendance d'identité

Un document local est accessible, mais une autorisation nécessaire n'est plus confirmée. Quelle réponse ?

**Corrigé :** limiter l'opération concernée conformément aux conditions prévues ; ne pas supposer que la copie locale accorde une permission. Documenter l'inconnue et la voie de reprise.

### Exercice 8 — Test de reprise

Proposer un critère observable pour la consultation de dix fiches synthétiques.

**Corrigé :** nombre de fiches dont l'utilisateur autorisé retrouve version, statut, contenu lisible et provenance sous conditions déclarées ; noter les fiches non testées. Le résultat concerne le test, pas une production réelle.

### Exercice 9 — État d'activation

La réception d'une projection valide est annoncée comme activation réussie. Corriger.

**Corrigé :** remplacer par « contrôles de réception effectués », puis préciser décision d'activation, propriétaire et preuve requise. La validité du paquet ne prouve pas son usage actif.

### Exercice 10 — Analyse du périmètre

Une interruption de deux heures a empêché une fonction essentielle mais pas les autres. Que rapporter ?

**Corrigé :** l'écart de la fonction essentielle, les conditions et durée observées, fonctions maintenues, mesures de rétablissement et résultats non établis. Ne pas annoncer une disponibilité globale.

## 5. Traces

Conservez la liste des versions et empreintes, le tableau des fonctions, le journal des refus et des opérations maintenues, et les conditions de rétablissement. N’incluez pas de données sensibles ni de véritables secrets.

## 6. Délibération

Le droit d’ignorer un refus automatique devrait-il exister pour une personne responsable ? Distinguez décision d’urgence documentée, nouvelle donnée de confiance et simple contournement d’un contrôle, puis exposez les conséquences de chaque choix.

### Évaluation formative 1 — Matrice de continuité

Classer consultation locale, nouvelle saisie et activation candidate en cas de contrôle d'intégrité négatif. **Réponse attendue :** lecture sous conditions de validité, saisie comme observation locale, activation bloquée. Rétroaction : préciser les dépendances et le rôle de reprise. Critères : refus circonscrit, statut, autorité.

### Évaluation formative 2 — Reproductibilité examinée

Deux équipes calculent 180 à partir d'entrées non documentées. **Corrigé :** identifier exactes versions d'entrée, paramètres, transformation et contexte d'exécution ; distinguer égalité de sortie, reproductibilité et reconnaissance. Critères : preuve pertinente, transparence des inconnues, absence de garantie non démontrée.

### Évaluation formative 3 — Sortie effective

Une archive est lisible mais ne permet pas de restaurer les mandats d'accès. **Réponse indicative :** cartographier les fonctions satisfaites et restantes, estimer délai et ressources sur dossiers synthétiques, préparer un recours ou un mécanisme autorisé de reprise. Critères : sortie formelle/effective, protection et qualification du test.

## 7. Livrable

Remettez une stratégie de résilience testée par les trois scénarios de l’atelier, un rapport d’autonomie numérique et une proposition de retour contrôlé à un état de référence connu, sans promettre une disponibilité totale.

### Projet d’application — Essai de résilience documentaire

Concevoir un organisme fictif avec quatre fonctions essentielles. Pour chacune, documenter propriétaire, état local, conditions de maintien, refus et reprise. Préparer cinq objets synthétiques avec statut explicite, une dérivation documentée et un journal de quatre perturbations : réseau coupé, transfert candidat refusé, observations divergent, sortie non immédiatement effective. Comparer résultats attendus et observés dans la simulation. Définir dépendances, délais et limites de reprise et proposer des corrections. Aucun système réel, secret ou contournement technique.

**Grille proposée sur 20 :** fonctions et états (4), refus proportionné (4), dérivation vérifiable (4), dépendances et sortie (4), essais, traces et limites (4). 4 = complet et éprouvé en simulation ; 2 = partiel ; 0 = absent ou contraire aux conditions ; 1 et 3 = niveaux intermédiaires argumentés. Pondérations institutionnelles inchangées.

## 8. Révision

Vérifiez qu’aucune fonction maintenue n’a besoin de la version refusée, que chaque dérivation indique ses entrées et que les coûts de sortie incluent les usages humains autant que les fichiers.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Continuité hors ligne

Une archive fictive dispose d'une version active V4. V5 est reçue mais un contrôle obligatoire échoue. Deux personnes prennent des notes locales contradictoires. Une synthèse calcule 45 dossiers à partir d'un relevé dont la version est inconnue. Une autre application lit les fichiers exportés sans savoir reconstruire leurs liens.

**Questions :** 1. distinguer maintien, refus et reprise (4) ; 2. traiter les observations locales (4) ; 3. documenter la dérivation (4) ; 4. qualifier la sortie (4) ; 5. construire un essai et son rapport (4).

**Corrigé :** 1. refus V5, V4 consultable si conditions applicables, contrôle et admission avant changement ; 2. conserver séparément observations, identifiants, contexte et provenance, réconcilier par propriétaire ; 3. retrouver entrée exacte, paramètres, transformation et outils ou qualifier le résultat comme non reproductible ; 4. sortie partielle établie, reprise effective à tester ; 5. états attendus, observations, conditions, écarts, corrections et limites sur données synthétiques.

**Grille proposée :** quatre points par question pour distinction, preuve, justification et limites. Les modalités officielles demeurent celles du registre.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA304.

## 9. Archive

Datez les dépendances évaluées, les versions des références de résilience et de reproductibilité et les essais réalisés sur le matériel pédagogique fictif. Ne transposez pas les résultats à un déploiement non testé.

### Références reliées à la matrice éditoriale

- **R-100 — Résilience et autonomie.** Définir continuité sûre en mode local. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/10_resilience_autonomy.md`.
- **R-103 — Dérivations et reproductibilité en v9.** Identifier les dépendances non figées. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v9/Derivations-and-Reproducibility.md`.
- **R-104 — Audit de dépendance et de possibilité de sortie.** Évaluer la possibilité de sortie effective. Pistes de diagnostic, pas des mesures observées. Référence : `projets/power-dynamics-31578de7/documents/assessment/dependency-exit-audit.md`.

### Points ouverts avant publication

Essai local sans réseau avec paquet corrompu et retour sûr.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
