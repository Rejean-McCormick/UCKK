# UCKK-KOA306 — Infrastructure distribuée et Kristal Farms

> **Statut :** matière pédagogique V2 approfondie, proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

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

R-106 propose d'amener une charge flexible de calcul au lieu où une énergie éloignée peut être disponible, tout en protégeant les demandes communautaires prioritaires. Il décrit trois options physiques : calcul près de la centrale, près du village ou port, ou lieu hybride. Le choix dépend de la distance, des interfaces, de la valeur éventuelle de la chaleur, de la fibre, de la logistique, de l'environnement, de la maintenance et des choix communautaires. Le document ne classe pas activement les sites et n'établit aucun consentement ou capacité d'accueil existants. Il présente aussi l'hypothèse d'emplacements de calcul viabilisés dont l'infrastructure mutualisée relève d'un opérateur, tandis que matériel, données, systèmes et clés privées restent sous contrôle des locataires. Dans un dossier fictif, dessiner ces responsabilités distinctes avant d'annoncer une capacité. Une variante qui déplace des coûts ou contraintes vers une collectivité ne peut être privilégiée sur la seule distance.

### Leçon 2 — Distinguer tâches admissibles et tâches essentielles

Une activité informatique dont les délais peuvent être déplacés ne présente pas les mêmes contraintes qu’un service d’urgence ou un traitement interactif. Un système de calcul autonome par lots doit considérer les entrées préparées, les résultats à conserver, le traitement des interruptions et une remise ultérieure. On classe les tâches selon leur capacité à s’interrompre, leurs dépendances et leur échéance. Une activité essentielle à la communauté n’est pas mise en danger pour maintenir un lot de calcul : la flexibilité est une condition de la proposition, et doit être démontrée.

R-107 décrit trois profils candidats que le cours distingue : une petite cellule flexible, un calcul autonome de lots avec export différé et une ferme connectée. Le caractère « hors ligne » de la liaison externe n'implique pas l'absence de réseau interne performant, de stockage local ou de dépendances à examiner. Une tâche interactive ne peut être comparée à un lot de résultats livré après plusieurs jours comme si l'usage était identique. Le dossier candidat mentionne une chaîne allant de l'admission de la tâche à sa préparation, vérification, exécution, supervision facultative, export et acceptation. Il ne certifie ni protocole déployé ni rentabilité. Dans l'atelier, définir volumes, précision requise, dépendances, durée maximale et preuve de résultat avant de choisir le profil. Maintenir séparées priorités communautaires, sûreté physique indépendante, contrôle du locataire et livraison ; aucune décision technique issue de ce cours n'autorise une intervention sur une infrastructure électrique réelle.

### Leçon 3 — Passer du modèle conceptuel à un programme de vérification

La faisabilité d’une architecture dépend de mesures de terrain, du cadre des droits et consentements, des variations saisonnières, de la maintenance, de la connectivité, du matériel, des coûts complets et de l’intérêt des services produits. La liste des affirmations à vérifier du projet insiste sur ces inconnues. Une comparaison devrait opposer plusieurs usages de la même ressource, y compris l’absence de projet. La date d’un document de proposition, même récent, ne garantit ni l’existence d’une installation ni la rentabilité. On doit prévoir les critères selon lesquels le projet serait abandonné.

R-108 est un registre de questions à valider et non un catalogue de résultats confirmés. Il exige par exemple des mesures et études adaptées pour qu'une ressource hydrologique, la présence d'un port ou la possibilité de récupération de chaleur deviennent des données exploitables. La comparaison économique demande un périmètre égal, des coûts complets et des hypothèses de livraison compatibles avec le même usage. Une transmission différée peut convenir à certains lots, mais pas à un service interactif à délai court. Les affirmations de durabilité exigent une comparaison sur le cycle de vie et les impacts, pas uniquement le volume d'énergie consommé. L'exercice propose un registre où une hypothèse possède une preuve requise, un statut, une limite et un responsable fictif. Tant qu'une mesure manque, conserver l'incertitude. Les décisions réelles nécessitent des compétences d'ingénierie, des autorisations et une gouvernance communautaire appropriées ; notre modèle ne dimensionne aucune installation.

### Leçon 4 — Décomposer le service physique et son travail calculé

Un nœud de calcul remplit au moins deux familles de fonctions. Une famille concerne les ressources physiques : alimentation, refroidissement, accès logistique, communication, sûreté, maintenance et continuité. L'autre concerne un travail informationnel : préparation d'entrées autorisées, transformation, conservation de résultats, vérification et livraison à un destinataire habilité. Ces familles sont reliées mais distinctes. Un résultat acceptable suppose que la tâche informatique satisfasse ses critères et que le dispositif physique puisse l'exécuter dans les contraintes établies.

R-106 et R-107 proposent une séparation entre infrastructure mutualisée et contenu privé des locataires. Pour un schéma pédagogique, attribuer à l'opérateur physique les services communs, au locataire le contrôle de ses entrées et résultats privés, et à la communauté les décisions prévues par le cadre applicable. Ne pas décrire l'opérateur comme propriétaire automatiquement autorisé à examiner le contenu calculé. Une mesure de charge physique peut servir à l'allocation ou à la sûreté dans un contexte défini, sans permettre des inférences illimitées sur les usages. Le dossier distingue également l'exécution locale, la communication externe et la remise de résultats. L'interruption d'une liaison n'a donc pas nécessairement le même effet qu'une indisponibilité physique, mais la continuité doit être démontrée pour la tâche considérée.

### Leçon 5 — Comparer énergie, résultat accepté et délai

Une installation fictive peut disposer de 60 unités d'énergie sur une période, dont 30 sont réservées aux besoins prioritaires et 10 à une marge simplifiée. Le solde de 20 unités ne correspond pas automatiquement à 20 unités de travail utile : consommation auxiliaire, pertes, limites de puissance et efficacité doivent être comptées par un dispositif qualifié. Si la tâche attendue dépasse les conditions disponibles, choisir un lot plus petit ou reporter l'admission dans la simulation. Il ne faut pas réduire une charge communautaire protégée pour tenir une promesse de calcul.

R-107 recommande d'évaluer le coût par travail accepté et l'énergie par travail accepté, avec débit vérifié, délais et incidents, plutôt que le seul volume de données produit. Dans une comparaison synthétique, A utilise 24 unités pour six résultats dont cinq conformes ; B en utilise 20 pour quatre résultats tous conformes. Les rapports sont 4,8 et 5 unités d'énergie par résultat accepté, sans conclure à un modèle réel. La qualité, la période, le type de tâche et les délais doivent être comparables. Ajouter coûts de maintenance, reprise, protection des supports et livraison. Une apparente baisse du coût de connexion peut déplacer des charges logistiques. Les seuils et décisions d'essai seront établis dans une étude réelle par des personnes compétentes.

### Leçon 6 — Gouverner un registre de preuves et des portes de validation

R-107 propose des portes candidat pour l'admissibilité, l'exécution autonome, le transport, l'économie et les autorisations. R-108 expose des hypothèses dont la validation exige notamment preuves techniques et économiques, impacts et processus communautaires. Transposer ces principes dans un scénario d'école : pour chaque porte, définir les éléments nécessaires, le responsable de leur examen, le résultat possible et les conditions d'un refus. Le fait qu'une hypothèse soit étudiée depuis longtemps ne la qualifie pas automatiquement. Une porte non satisfaite peut arrêter la variante sans condamner l'ensemble de l'idée.

Préparer trois états : proposition, preuve synthétique établie dans l'exercice, preuve externe non disponible. Un dossier qui présente un tableau inventé ne doit pas être transformé en argument commercial. Les résultats d'une simulation de site peuvent guider des questions, non remplacer études d'ingénierie ou concertation. Examiner également l'anti-capture : la propriété ou le financement d'une infrastructure ne confèrent pas automatiquement le mandat de décider sur la terre, les services communautaires, les données du locataire ou le processus public. Décrire les responsabilités en distinguant emploi, ressources partagées, contrats et décisions collectives. Prévoir une comparaison avec une solution plus simple, une possibilité de retrait et les conditions de passage à une étude réellement autorisée.

### Étude de cas 1 — Analyse du scénario initial

Scénario numérique fictif : une installation de petite capacité dispose de 25 kWh sur une période. La collectivité a retenu un besoin prioritaire de 10 kWh et une réserve de 5 kWh. Il reste théoriquement 10 kWh pour une activité flexible. Avec 16 kWh disponibles la période suivante, ce solde tombe à 1 kWh. Le calcul illustratif néglige volontairement les pertes, les limites de puissance et les variations de demande ; il ne décrit donc pas la faisabilité réelle d’un site.

**Analyse :** le solde de 10 puis de 1 kWh est un calcul abstrait, non une disponibilité électrique pratiquement établie. Le dispositif ne doit pas présumer que toute cette énergie peut être utilisée. Les besoins, marges et limites physiques doivent être vérifiés indépendamment ; seuls les travaux compatibles sont admissibles dans la simulation.

### Étude de cas 2 — Deux livraisons qui ne rendent pas le même service

Une organisation fictive souhaite livrer vingt résultats d'un lot sous quinze jours. Une liaison continue permet une livraison rapide à un coût synthétique de 400 unités ; une voie différée est estimée à 260 mais ajoute un délai de sept jours et un coût de vérification de 80. Le client a aussi une autre tâche dont la réponse doit être interactive.

**Analyse :** le lot peut justifier une comparaison entre 400 et 340 unités sous conditions égales de qualité, délai total, volume, accès et risques. La tâche interactive appartient à un autre profil et ne peut être incluse dans ce calcul sans requalification. Ajouter préparation, transport complet, reprises, sûreté, pertes et contexte saisonnier. R-107 insiste sur les octets reçus et vérifiés et le délai logistique complet, non le débit instantané. Les montants restent fictifs ; ils ne démontrent pas de rentabilité.

### Étude de cas 3 — La chaleur supposée utile

Un nœud fictif produit une chaleur de récupération potentielle. Un dossier annonce immédiatement une économie d'énergie communautaire. Or les besoins supposés dépendent de la saison, du lieu et des conditions de distribution, qui ne sont pas connus.

**Analyse :** R-106 traite la chaleur comme un coproduit éventuel dont l'utilité doit dépasser la complexité et le coût de récupération. R-108 demande des besoins réels, profils, températures et conception adaptée avant d'affirmer une valeur. En classe, identifier les inconnues, comparer variante avec et sans récupération, prévoir un examen indépendant. Ne pas déduire un gain climatique ou financier d'une disponibilité théorique. La décision réelle exige des études et autorisations adaptées.

## 4. Atelier

Décrivez un site imaginaire et trois usages concurrents d’une énergie variable. Établissez les besoins prioritaires et un budget de prudence. Choisissez deux tâches informatiques susceptibles d’être reportées et une qui ne le peut pas. Préparez les règles de suspension et de conservation des résultats. Terminez par les données scientifiques, territoriales, techniques et économiques qu’une étude réelle devrait recueillir ainsi que trois motifs d’abandon.

### Exercice 1 — Décrire un nœud

Citer trois fonctions physiques et trois fonctions informationnelles.

**Corrigé :** alimentation, refroidissement, maintenance ; préparation d'entrées, exécution, vérification/livraison. Les propriétaires et conditions doivent être indiqués.

### Exercice 2 — Solde synthétique

Disponibilité fictive 50 kWh, besoin prioritaire 32 et réserve 8. Quel solde ?

**Corrigé :** 10 kWh dans ce modèle, avant pertes et autres contraintes. Ne pas assimiler le solde à la capacité physique certifiée.

### Exercice 3 — Variation de disponibilité

La disponibilité tombe à 35 kWh avec les mêmes 32 et 8. Quel résultat ?

**Corrigé :** le solde arithmétique est -5 kWh ; aucune énergie flexible n'est admissible selon l'hypothèse. Le déficit doit être signalé aux responsables, sans recommander de conduite électrique réelle.

### Exercice 4 — Profil interactif

Une tâche exige réponse rapide et échanges fréquents. Quel profil étudier ?

**Corrigé :** un profil connecté qualifié selon les besoins. Un lot autonome livré tardivement ne répond pas au même contrat d'usage.

### Exercice 5 — Distinguer réseau interne et externe

Pourquoi une ferme déconnectée ne signifie-t-elle pas l'absence de réseau rapide ?

**Corrigé :** les serveurs et le stockage peuvent exiger une communication interne performante pour traiter le lot. L'extérieur différé et l'intérieur local répondent à deux fonctions différentes.

### Exercice 6 — Énergie par résultat

Un lot fictif utilise 30 unités d'énergie et livre six résultats, cinq acceptés. Calculer l'indicateur.

**Corrigé :** 30/5 = 6 unités par résultat accepté. Préciser qualité, période, entrées, coûts et éventuelles reprises.

### Exercice 7 — Localisation

Une carte indique proximité d'un port. Peut-on conclure que la logistique de l'installation est qualifiée ?

**Corrigé :** non. R-108 demande preuves adaptées d'accès, capacité, saison, opérateur et autres conditions. Une localisation est un indice, non une preuve de faisabilité.

### Exercice 8 — Frontière locataire

Qui contrôle les contenus privés lors d'une location d'emplacement telle que proposée dans R-106 ?

**Corrigé :** le locataire conserve le contrôle de ses données, clés, modèles et systèmes ; l'opérateur fournit les services physiques prévus. L'application effective des contrats reste à vérifier.

### Exercice 9 — Coût à périmètre égal

Une voie de livraison A est estimée à 210 ; B à 170 plus 60 de préparation. Quel écart ?

**Corrigé :** B vaut 230, soit 20 de plus, dans ces hypothèses. Examiner mêmes résultats acceptés, délai, risques et coûts manquants.

### Exercice 10 — Hypothèse écologique

Un projet affirme une empreinte inférieure parce qu'il calcule près de l'énergie. Quelle preuve demander ?

**Corrigé :** analyse de cycle de vie comparable, périmètre et usages identiques, matériaux, énergie, eau, transport, impacts et restauration. Une supposition géographique seule n'établit pas le gain.

## 5. Traces

Identifiez hypothèses, quantités illustratives, unités, priorités, limites et calculs. Séparez soigneusement les observations simulées des affirmations qu’une étude réelle devrait chercher à vérifier.

## 6. Délibération

Lorsqu’une ressource permettrait plusieurs utilisations, qui choisit l’usage prioritaire ? Comment organiser la décision sans réduire les communautés concernées à une simple contrainte du projet informatique ?

### Évaluation formative 1 — Ressource et priorités

Une disponibilité synthétique de 100 kWh doit couvrir 65 prioritaires, 15 de réserve et 25 flexibles. **Corrigé :** le solde théorique 20 est inférieur au besoin flexible 25. Reporter ou réduire l'admission dans la simulation ; examiner toutes les limites réelles. Critères : unités, priorité et portée.

### Évaluation formative 2 — Choisir un profil

Comparer un travail de plusieurs jours livré sous une échéance souple et une consultation interactive. **Réponse attendue :** profil autonome candidat pour le premier selon dépendances, livraison et critères ; profil connecté qualifié pour le second. Rétroaction : ajouter réseau interne et acceptation, sans présumer de disponibilité. Critères : usage, délai, preuves.

### Évaluation formative 3 — Registre des hypothèses

Un document de site annonce une rentabilité et une chaleur utile sans données. **Corrigé :** classer les deux comme hypothèses ; associer preuves comparables, étude de besoin, périmètre et autorité. Critères : non-inférence, gouvernance, étude de variantes. Révision : retirer tout résultat réel non établi.

## 7. Livrable

Étude de préfiguration fictive : bilan simplifié, matrice des usages, contraintes de fonctionnement, risques, programme de consultation et de mesures, seuils justifiés de poursuite ou d’arrêt.

### Projet d’application — Dossier conceptuel d'une ferme fictive

Construire une carte de nœud, ses services mutualisés, les frontières des locataires et de la communauté. Définir trois profils de charge et des critères d'acceptation. Utiliser uniquement données inventées pour comparer deux périodes énergétiques, calculer énergie par résultat accepté et examiner deux options de livraison. Préparer registre d'hypothèses, responsabilités, portes de validation, questions d'impact environnemental et gouvernance. Remettre une liste d'études ou autorisations encore nécessaires avant tout projet réel. Aucune installation, commande d'équipement, estimation commerciale ou intervention électrique.

**Grille pédagogique proposée sur 20 :** responsabilités et nœud (4), profils et priorités (4), calcul et périmètre comparable (4), preuves et impacts (4), limites, gouvernance et révision (4). 4 = précis et justifié, 2 = partiel, 0 = absent ou confusion simulation/réalité ; 1 et 3 = niveaux intermédiaires motivés. Pondérations officielles préservées.

## 8. Révision

Vérifiez les unités et l’absence de double comptage. Repérez toute phrase qui sous-entend une installation effective ou une rentabilité sans donnée. Expliquez ce qui changerait en période d’indisponibilité de l’énergie ou du réseau.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Comparer des variantes sans promettre leur réussite

Données fictives : un nœud dispose de 48 kWh, réserve 26 aux besoins prioritaires et 7 à la marge. Une tâche A utilise 12 unités et livre 3 résultats acceptés ; B utilise 15 et livre 4 résultats acceptés. Les délais et la qualité ne sont pas encore comparés. Un dossier prétend que la proximité de l'énergie et d'un port suffit pour prouver la viabilité.

**Questions :** 1. calculer le solde et ses limites (4) ; 2. calculer énergie par résultat et décrire les données manquantes (4) ; 3. distinguer profils de charge et communication (4) ; 4. qualifier les hypothèses de site et gouvernance (4) ; 5. proposer des portes de validation (4).

**Corrigé :** 1. 15 kWh théoriques, pas preuve de capacité ; 2. 4 contre 3,75 unités par résultat, mêmes critères, délais, coûts, interventions à vérifier ; 3. lot différé versus service connecté, réseau intérieur distinct ; 4. hypothèses non validées, logistique, impacts, ressources, droits et décisions communautaires à étudier ; 5. admissibilité, exécution et transport synthétiques, économie comparable, autorisations réelles indispensables.

**Grille proposée :** quatre points par question pour précision, distinction des statuts, justification et limites. Aucun projet réel ne résulte de cet exercice ; modalités du registre inchangées.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA306.

## 9. Archive

Conservez l’état documentaire de la proposition Kristal Farms, notamment les dates des textes consultés. Les estimations de l’exercice ne sont ni des conseils d’investissement ni des caractéristiques d’un site existant ; leur rôle est de former à l’évaluation.

### Références reliées à la matrice éditoriale

- **R-106 — Architecture de référence du projet Kristal Farms.** Présenter la thèse calcul-énergie-territoire. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/kristal-farms-d9772a50/documents/docs/10-core/Architecture_de_reference_du_projet_Kristal_Farms_FR.md`.
- **R-107 — Calcul autonome et livraison différée.** Décrire le calcul local différé comme proposition. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/kristal-farms-d9772a50/documents/docs/10-core/AUTONOMOUS_BATCH_COMPUTE_FR.md`.
- **R-108 — Hypothèses du projet à valider.** Identifier les mesures et preuves à obtenir. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/kristal-farms-d9772a50/documents/docs/00-control/CLAIMS_TO_VALIDATE.md`.

### Points ouverts avant publication

Vérification empirique des données de territoire, d’énergie et de coûts.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
