# UCKK-KOA306 — Infrastructure distribuée et Kristal Farms

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Introduire les nœuds distribués, calcul local, ressources physiques, durabilité et résilience matérielle de l’écosystème.

Les Kristal Farms forment une proposition d’aménagement d’une infrastructure de calcul qui examine ensemble les lieux de production d’énergie, les besoins des populations, le transport de valeur et les activités informatiques qui tolèrent des interruptions. Le cours apprend à évaluer cette hypothèse sans faire passer une architecture sur papier pour une infrastructure existante.

**Objectifs du registre :**

- décrire un nœud distribué.
- relier calcul et territoire.
- analyser la durabilité.
- proposer une infrastructure locale.

## 2. Concepts

**Charge flexible** : calcul dont l’exécution peut être reportée, réduite ou interrompue sous certaines conditions. **Calcul par lots** : exécution d’un ensemble de tâches ne nécessitant pas nécessairement une interaction immédiate. **Valeur transportable** : résultats, connaissances ou artefacts numériques que l’on peut remettre ultérieurement. **Coût d’opportunité énergétique** : valeur des autres usages d’une ressource employée pour le calcul.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Raisonner à partir de la ressource et de la communauté

L’architecture de référence du projet imagine certaines infrastructures informatiques près de sources d’énergie éloignées, notamment pour étudier des formes de valorisation autres que la construction d’un long corridor électrique. Cette piste ne décide pas à elle seule des choix locaux. Une source apparente d’énergie peut représenter un usage déjà établi, un écosystème vulnérable ou une capacité indispensable aux besoins futurs d’une communauté. L’évaluation commence donc par les besoins, droits et ressources existants, avant de calculer une quantité réputée excédentaire.

### Leçon 2 — Distinguer tâches admissibles et tâches essentielles

Une activité informatique dont les délais peuvent être déplacés ne présente pas les mêmes contraintes qu’un service d’urgence ou un traitement interactif. Un système de calcul autonome par lots doit considérer les entrées préparées, les résultats à conserver, le traitement des interruptions et une remise ultérieure. On classe les tâches selon leur capacité à s’interrompre, leurs dépendances et leur échéance. Une activité essentielle à la communauté n’est pas mise en danger pour maintenir un lot de calcul : la flexibilité est une condition de la proposition, et doit être démontrée.

### Leçon 3 — Passer du modèle conceptuel à un programme de vérification

La faisabilité d’une architecture dépend de mesures de terrain, du cadre des droits et consentements, des variations saisonnières, de la maintenance, de la connectivité, du matériel, des coûts complets et de l’intérêt des services produits. La liste des affirmations à vérifier du projet insiste sur ces inconnues. Une comparaison devrait opposer plusieurs usages de la même ressource, y compris l’absence de projet. La date d’un document de proposition, même récent, ne garantit ni l’existence d’une installation ni la rentabilité. On doit prévoir les critères selon lesquels le projet serait abandonné.

### Exemple appliqué (simulation)

Scénario numérique fictif : une installation de petite capacité dispose de 25 kWh sur une période. La collectivité a retenu un besoin prioritaire de 10 kWh et une réserve de 5 kWh. Il reste théoriquement 10 kWh pour une activité flexible. Avec 16 kWh disponibles la période suivante, ce solde tombe à 1 kWh. Le calcul illustratif néglige volontairement les pertes, les limites de puissance et les variations de demande ; il ne décrit donc pas la faisabilité réelle d’un site.

## 4. Atelier

Décrivez un site imaginaire et trois usages concurrents d’une énergie variable. Établissez les besoins prioritaires et un budget de prudence. Choisissez deux tâches informatiques susceptibles d’être reportées et une qui ne le peut pas. Préparez les règles de suspension et de conservation des résultats. Terminez par les données scientifiques, territoriales, techniques et économiques qu’une étude réelle devrait recueillir ainsi que trois motifs d’abandon.

## 5. Traces

Identifiez hypothèses, quantités illustratives, unités, priorités, limites et calculs. Séparez soigneusement les observations simulées des affirmations qu’une étude réelle devrait chercher à vérifier.

## 6. Délibération

Lorsqu’une ressource permettrait plusieurs utilisations, qui choisit l’usage prioritaire ? Comment organiser la décision sans réduire les communautés concernées à une simple contrainte du projet informatique ?

## 7. Livrable

Étude de préfiguration fictive : bilan simplifié, matrice des usages, contraintes de fonctionnement, risques, programme de consultation et de mesures, seuils justifiés de poursuite ou d’arrêt.

## 8. Révision

Vérifiez les unités et l’absence de double comptage. Repérez toute phrase qui sous-entend une installation effective ou une rentabilité sans donnée. Expliquez ce qui changerait en période d’indisponibilité de l’énergie ou du réseau.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Conservez l’état documentaire de la proposition Kristal Farms, notamment les dates des textes consultés. Les estimations de l’exercice ne sont ni des conseils d’investissement ni des caractéristiques d’un site existant ; leur rôle est de former à l’évaluation.

### Références reliées à la matrice éditoriale

- **R-106 — Architecture de référence du projet Kristal Farms.** Présenter la thèse calcul-énergie-territoire. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/kristal-farms-d9772a50/documents/docs/10-core/Architecture_de_reference_du_projet_Kristal_Farms_FR.md`.
- **R-107 — Calcul autonome et livraison différée.** Décrire le calcul local différé comme proposition. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/kristal-farms-d9772a50/documents/docs/10-core/AUTONOMOUS_BATCH_COMPUTE_FR.md`.
- **R-108 — Hypothèses du projet à valider.** Identifier les mesures et preuves à obtenir. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/kristal-farms-d9772a50/documents/docs/00-control/CLAIMS_TO_VALIDATE.md`.

### Points ouverts avant publication

Vérification empirique des données de territoire, d’énergie et de coûts.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
