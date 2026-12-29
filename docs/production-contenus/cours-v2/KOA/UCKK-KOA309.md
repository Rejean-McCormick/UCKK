# UCKK-KOA309 — Déploiement local-global : du pilote communautaire au réseau fédéré

> **Statut :** matière pédagogique V2 approfondie, proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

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

L'équipe propose d'étudier, pendant deux semaines, la possibilité pour deux groupes fictifs de s'entraider en produisant des fiches d'atelier réutilisables. Elle relève d'abord, sans outil supplémentaire, la difficulté à retrouver le document pertinent et à expliquer une correction. Elle décide ensuite d'observer trois changements : retrouver une fiche précise, adapter son usage, et rendre la correction compréhensible pour l'autre groupe. R-112 décrit le circuit d'apprentissage par production, documentation, validation, amélioration et transfert : c'est un modèle de travail à éprouver, avec des formats sobres et la possibilité de travailler sans connexion. Les participants peuvent refuser de partager une production sans perdre leur accès aux activités locales. Les observations et non le nombre de comptes créés guideront la poursuite.

### Leçon 2 — Partager des références sans confondre leurs lieux et leurs états

Les versions 9 et 10 de Kristal examinées éclairent le passage d’engagements d’états externes à des mécanismes de découverte et de fédération. La version 10 distingue les annuaires qui aident à découvrir le lieu d’hébergement d’états et les références instantanées aux engagements précis des éléments concernés. Déplacer le lieu qui offre une ressource n’équivaut pas forcément à modifier cette ressource logique. Une coopération fiable doit conserver l’identifiant et l’état consulté, reconnaître qui contrôle sa diffusion et prévoir qu’un lieu de découverte puisse devenir indisponible.

R-110 formalise dans sa version 10 une séparation importante : un annuaire de découverte n'est pas un instantané des états fédérés. Dans notre exercice, le registre des fiches partagées et la liste de leurs lieux accessibles sont deux documents distincts. Le premier fixe la référence exacte à comparer ; le second indique comment retrouver une représentation. Deux sites peuvent héberger le même état identifié. Un site répertorié ne prouve pas que sa dernière représentation correspond toujours à l'état attendu. Par ailleurs, R-110 demande de ne pas révéler les métadonnées d'un nœud privé dans un annuaire public sans autorisation explicite. L'annuaire public peut donc être un sous-ensemble filtré du répertoire maître privé ; ce filtrage n'est pas une délégation de pouvoir.

### Leçon 3 — Préparer le changement d’échelle

L’approche conceptuelle du déploiement et de la traduction adapte les explications et les offres selon différents publics. Dans un deuxième groupe, les attentes, compétences, contraintes matérielles et usages existants ne seront pas nécessairement identiques. Pour fédérer, on décide ce qui doit rester compatible entre groupes : schémas, références, conditions d’admission, droits et garanties de sortie. On ne rend pas identiques les procédures locales lorsqu’il n’y a aucune raison de le faire. L’évaluation recueille les bénéfices mais aussi les coûts de coordination, les pertes d’autonomie et les dépendances nouvelles.

R-111 traite le déploiement et la traduction comme une couche conceptuelle d'adaptation de l'architecture à différents publics, et non comme la définition d'un service supplémentaire. Une association de formation, une équipe de maintenance et une instance de gouvernance n'abordent pas nécessairement le système par la même activité. Dans un pilote pédagogique, on peut montrer une chaîne allant de la question initiale à la production révisée ; dans une réunion des responsables, on documentera plutôt les responsabilités et les risques de retrait. On n'ajoutera pas des promesses de performance pour simplifier l'explication. Une présentation compréhensible conserve l'écart entre possibilité, démonstration limitée et capacité observée.

### Leçon 4 — Construire un accord de fédération minimal

Imaginons deux groupes, A et B, qui échangent des fiches d'atelier. Pour coopérer, ils doivent savoir comment identifier une fiche, préserver ses références et signaler qu'une autre version existe. Ils peuvent garder des calendriers, des dispositifs pédagogiques et des processus de validation différents. Leur accord précise les éléments communs nécessaires à l'échange et les éléments qui restent libres. Une hiérarchie d'annuaires ne définit ni la contenance sémantique des ressources, ni une appartenance exacte à un groupe, ni la responsabilité de leurs producteurs. R-110 distingue ces relations : un annuaire subordonné n'implique pas de délégation d'autorité.

On dessine un tableau à trois colonnes : obligations communes, décisions locales, procédure en cas de désaccord. Une obligation commune doit avoir un motif observable : par exemple, conserver une référence de version afin de ne pas confondre les consignes. Si son application coûte davantage à un groupe, le coût est discuté avant adoption. Chaque condition a son responsable de révision.

### Leçon 5 — Éprouver la continuité et le droit de sortie

Un groupe peut perdre l'accès au réseau, changer de lieu de travail, se retirer de la coopération ou cesser une activité. La fédération doit accueillir ces possibilités sans assimiler l'autonomie à un échec. Lors d'une simulation, le groupe B travaille toute une journée avec une fiche dont il possède une copie identifiée. Il sait à quelle version cette copie correspond et note que la synchronisation est indisponible. Il ne marque pas pour autant sa copie comme la version la plus récente. Lorsque la liaison revient, les écarts constatés sont soumis aux responsables concernés avant d'être résolus selon l'accord pédagogique.

Une sortie est différente d'une interruption provisoire. Le groupe qui sort précise les engagements qu'il accepte encore de respecter et les éléments qu'il cesse de publier. Un annuaire mis à jour peut signaler l'indisponibilité d'un lieu sans effacer la mémoire des échanges précédents, sous réserve des règles de conservation et de divulgation établies. L'autre groupe doit pouvoir continuer sa propre activité, rendre compte des données qu'il conserve légitimement et ne pas recréer artificiellement les permissions retirées. Ces invariants font partie de la réception du pilote, plutôt que d'une phase ultérieure laissée au hasard.

### Leçon 6 — Décider avec des preuves locales et comparables

Une expérimentation peut sembler réussie alors qu'elle repose sur le travail invisible d'une personne portant toute la coordination. Avant le lancement du jeu de rôle, on choisit des mesures : délai pour retrouver une fiche référencée, corrections compréhensibles par un second groupe, effort de documentation et capacité à reprendre une activité sans coordination centrale. Pour chaque mesure, on précise comment elle sera observée et quelles sont ses limites.

Le document R-112 propose une cohorte hybride locale et une pédagogie de production ; R-111 fournit un cadre d'adaptation aux publics. Ni l'un ni l'autre n'établit que la cohorte existe ou que la méthode fonctionne dans un milieu donné. Le rapport du pilote peut donc présenter une conclusion de simulation, une hypothèse à confirmer et une condition d'arrêt. On ne généralise pas les observations de deux ateliers fictifs à l'ensemble d'une population. On examine enfin trois décisions possibles, avec leurs conséquences : poursuivre à l'identique, modifier les conditions et refaire l'essai, ou arrêter sans ajouter de dépendance. Une fédération souhaitable doit demeurer une possibilité choisie.

### Étude de cas 1 — Analyse du scénario initial

Deux associations fictives organisent des ateliers de formation. Chacune maintient son propre calendrier et ses inscriptions. Elles expérimentent le partage de fiches pédagogiques versionnées et publient un répertoire des lieux où ces fiches sont accessibles. La première change de lieu d’hébergement sans modifier immédiatement une fiche. La seconde distingue désormais dans son registre l’ancienne adresse, la nouvelle adresse et la version de référence, et garde sa compétence sur ses propres inscriptions.

**Analyse :** la nouvelle adresse répond à une question de découverte ; la version de la fiche répond à une question de référence. L'une ne permet pas à elle seule de déduire l'autre. L'accord de coopération peut donc prévoir une mise à jour du répertoire sans modifier la manière dont la seconde association identifie les fiches utilisées. Les inscriptions restent sous l'autorité de chaque association. Pour éprouver la solution, on vérifie que les participants retrouvent l'état convenu après migration et qu'une adresse obsolète est signalée. Cet exemple applique la séparation d'objets décrite par R-110, mais ne constitue pas la mise en œuvre logicielle de sa version 10.

### Étude de cas 2 — La liaison intermittente

**Situation fictive :** un groupe éloigné dispose de créneaux de connexion limités. Il prépare une activité avec une fiche locale identifiée. L'autre groupe corrige entre-temps cette fiche. À la reprise de contact, chacun constate que la version consultée était différente.

**Analyse :** le problème n'est pas résolu en interdisant partout les copies locales : ce choix compromettrait précisément l'activité du groupe éloigné. On sépare l'utilisation d'un état clairement identifié, le signalement d'une version différente et la décision de reprendre une activité avec celle-ci. La correction n'annule pas les traces d'une séance passée. Les choix de sobriété et de continuité évoqués dans R-112 conduisent ici à définir un exercice sans accès constant. On note aussi les limites, par exemple l'impossibilité de savoir, hors connexion, si une nouvelle version existe. Le groupe choisit lui-même le moment approprié pour la reprendre.

### Étude de cas 3 — Un annuaire plus public que prévu

**Situation fictive :** pour favoriser la découverte des ateliers, le groupe A propose de publier une liste centrale de tous les hébergements, dont une entrée relative à une activité réservée aux participants de B. Celui-ci n'a donné aucune autorisation explicite pour publier les métadonnées de cette entrée.

**Analyse :** R-110 ne permet pas d'assimiler la possession d'une entrée dans un répertoire maître et l'autorisation de la divulguer. On produit une vue publique dont B valide les éléments destinés à ce public ; la décision de participer à des échanges limités n'autorise pas une divulgation plus large. On soumet une fiche de test factice à l'examen de publication et on vérifie que les métadonnées réservées n'apparaissent pas dans la vue publique. La présentation de la coopération peut demeurer intelligible sans nommer l'activité privée. Si le désaccord persiste, le partage est limité ou suspendu selon l'accord local.

## 4. Atelier

Concevez un pilote de deux semaines sur papier, dans deux collectivités imaginaires. Définissez le problème local, les participantes et participants, les limites, trois mesures d’apprentissage, le mode d’arrêt, les références partagées et les autorisations. Simulez la perte d’un lien de découverte et la décision d’un groupe de se retirer. Définissez les conditions qui justifieraient une prolongation, une adaptation ou l’arrêt de la fédération.

### Exercice 1 — Définir le problème

Deux groupes veulent « créer une plateforme commune ». Reformulez cette intention en besoin et en hypothèse examinables.

**Corrigé :** les groupes consacrent du temps à rechercher la version d'une consigne. Hypothèse : une convention commune de références réduit les recherches infructueuses sans accroître excessivement le travail de tenue du registre. Une plateforme n'est pas la mesure du succès ; on peut commencer sur papier.

### Exercice 2 — Identifier le statut d'une source

R-112 décrit le projet d'une cohorte hybride. Quelle affirmation peut-on formuler sans inventer un résultat ?

**Corrigé :** le document propose d'étudier cette forme de cohorte dans un contexte local. On ne peut pas affirmer que les cours, les partenariats ou les transferts ont déjà été réalisés. Le plan de pilote et le rapport d'activités sont deux objets différents.

### Exercice 3 — Cartographier deux lieux et un état

Une fiche S1 est offerte aux lieux A1 et A2. A1 cesse d'être accessible. Quelle référence conserve-t-on ?

**Corrigé :** la référence à l'état précis S1 demeure. L'information sur les lieux change. Il faut vérifier que la représentation retrouvée en A2 correspond à S1 ; on ne déduit pas cette correspondance de la seule adresse.

### Exercice 4 — Distinguer état et nouveauté

Une copie locale de S1 reste utilisable. S2 a été préparé ailleurs. Peut-on présenter S1 comme actuel ?

**Corrigé :** non, sauf connaissance vérifiée de ce que signifie « actuel » dans le périmètre déclaré. On peut présenter S1 comme l'état identifié utilisé pour cette activité, et documenter la découverte de S2 au moment où elle se produit.

### Exercice 5 — Délimiter l'accord

Classez la référence à une fiche, le calendrier propre à A et le retrait de B dans un accord minimal.

**Corrigé :** la convention de référence est commune ; le calendrier de A relève de A ; le retrait est décidé par B selon une procédure convenue qui indique les conséquences sur les engagements partagés. Aucun groupe ne peut être réputé déléguer toutes ses décisions parce qu'il adopte une convention technique.

### Exercice 6 — Filtrer la découverte

Un annuaire maître contient une entrée privée identifiée comme P. Le groupe souhaite montrer la liste à un public extérieur. Quelle vérification prépare-t-il ?

**Corrigé :** il vérifie que P et les métadonnées qui lui sont propres sont absents de la vue publique, sauf autorisation explicite applicable. La vue de découverte doit être conçue pour le public autorisé et non obtenue par simple duplication du répertoire.

### Exercice 7 — Adapter la présentation

Expliquez la même fiche partagée à une personne apprenante et à une responsable du pilote.

**Corrigé :** pour la première, l'explication montre comment retrouver puis annoter la consigne utilisée. Pour la seconde, elle montre qui répond de sa version, de son accès et de son éventuel retrait. Dans les deux cas, on parle d'un exercice simulé, sans annoncer une capacité en production.

### Exercice 8 — Choisir un seuil d'arrêt simulé

Proposez un seuil d'arrêt relatif à l'autonomie, plutôt qu'au nombre de connexions.

**Corrigé :** si un groupe ne peut pas poursuivre une activité locale sans obtenir l'autorisation d'un autre groupe pour une décision qui lui appartient, l'essai est suspendu et l'accord révisé. Le seuil est une proposition pour l'exercice, non une exigence officielle de kOA.

### Exercice 9 — Préparer un retrait

B quitte la coopération. Quels éléments faut-il distinguer pour que A poursuive son activité ?

**Corrigé :** les références des activités passées dont A peut légitimement conserver des traces, les accès qui ne sont plus accordés, et l'activité future de A. Le retrait ne donne pas le droit à A de republier les contenus ou de maintenir une autorisation désormais retirée.

### Exercice 10 — Interpréter des résultats contradictoires

Les recherches diminuent dans le jeu de rôle mais la charge de coordination double. Quelle décision justifier ?

**Corrigé :** recueillir les mesures de départ et les raisons de l'augmentation ; suspendre l'expansion rapide, simplifier l'accord et refaire l'observation. Poursuivre pourrait être justifié si les personnes concernées acceptent ce compromis et si les bénéfices le compensent selon des critères explicites.

## 5. Traces

Distinguez le journal de chaque groupe, les accords conjoints, les observations simulées et les engagements précis de versions. Documentez également les désaccords et conditions de retrait.

## 6. Délibération

Le passage à une échelle plus grande crée-t-il nécessairement des avantages pour le premier groupe ? Proposez des critères permettant de lui reconnaître le droit de ne pas adopter les phases suivantes.

### Évaluation formative 1 — Vérifier l'hypothèse

Formulez une hypothèse testable relative à l'accès à une fiche et précisez deux observations nécessaires. 

**Réponse attendue :** une convention de référence rend une fiche plus facile à retrouver par les deux groupes. On relève les recherches abouties avant/après et les minutes consacrées aux corrections de registre.

**Rétroaction :** la mention d'un délai plus court n'a de sens que si le point de départ et les conditions restent comparables. Si les activités changent, noter ces différences.

### Évaluation formative 2 — Examiner une carte de la fédération

Les nœuds A et B apparaissent sous le même répertoire. A peut-il imposer une règle pédagogique à B ?

**Réponse attendue :** non, la hiérarchie de découverte ne suffit pas à établir l'autorité. Il faut un accord distinct.

**Rétroaction :** justifier la règle par un propriétaire et le périmètre de sa compétence. Une carte d'accès à elle seule n'est pas une charte de gouvernance.

### Évaluation formative 3 — Séparer preuve et décision

Une démonstration papier trouve trois fiches en utilisant une adresse alternative. Quelle conclusion écrire dans le rapport ?

**Réponse attendue :** dans les trois situations simulées, les références ont permis de retrouver les fiches représentées aux lieux proposés. Le test ne démontre ni la disponibilité d'un réseau réel ni la conformité d'une implantation.

**Rétroaction :** la généralisation exige d'autres essais. Documenter les scénarios non couverts et l'obligation éventuelle de revoir les conventions.

## 7. Livrable

Plan de pilote et de fédération hypothétique, carte de gouvernance, conventions de découverte, tableau des indicateurs et des seuils décisionnels, procédures de sortie et de poursuite conditionnelle.

### Projet d’application — Deux groupes, trois fiches, un accord

Les participants jouent deux groupes autonomes qui ont besoin de retrouver trois fiches fictives, sans utiliser de données personnelles ni établir de connexion à un service. Ils dressent le tableau des versions convenues, les répertoires maître et public simulés et leurs règles de modification. Ils conçoivent cinq essais sur papier : partage initial, changement de lieu, perte temporaire de connexion, découverte d'une autre version et retrait d'une autorisation de partage. Pour chaque essai, ils indiquent les états initiaux, les hypothèses, le périmètre et les résultats de la simulation. Les décisions de retrait doivent demeurer sous la responsabilité définie dans l'accord.

Le dossier contient une charte courte, une carte des domaines de responsabilité, un tableau des essais reproductibles, un relevé des coûts de coordination et une décision argumentée de poursuivre, modifier ou arrêter. Il inclut deux présentations adaptées à différents publics, qui ne revendiquent aucun service réel.

**Grille proposée sur 20 :** cinq critères de quatre points chacun : hypothèse et mesures ; convention de références et de découverte ; séparation des responsabilités ; continuité et retrait ; rapport et décision. Pour chaque critère : 4 = complet, justifié et vérifiable dans le scénario ; 3 = cohérent, une lacune mineure ; 2 = partiel ; 1 = énoncé non justifié ; 0 = absent. Cette grille indicative ne modifie pas les pondérations du registre.

## 8. Révision

Évaluez la différence entre un lieu de découverte et une version identifiée, vérifiez que chaque groupe conserve ses responsabilités propres et que les indicateurs mesurent aussi les difficultés, non seulement la croissance.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — D'une production pédagogique à une coopération durable

**Scénario fictif :** A et B échangent des fiches et conservent chacun leurs activités. La fiche F1 reste lisible à un emplacement alternatif, alors que son ancien emplacement est indisponible. B garde une copie d'une version antérieure. L'annuaire maître contient une entrée privée de B. Les recherches de fiches semblent plus rapides, mais le temps consacré au registre augmente.

1. Proposez une hypothèse initiale et un moyen d'observation.
2. Expliquez comment garder distincts les engagements d'état et les lieux de découverte.
3. Définissez la publication acceptable de l'annuaire.
4. Montrez comment B peut utiliser sa copie et se retirer sans perdre ses décisions locales.
5. Rédigez la conclusion du pilote, en indiquant sa limite de preuve.

**Corrigé indicatif :** (1) Mesurer le taux de recherches réussies et le temps de coordination relativement à une situation initiale comparable. (2) Conserver la référence à F1, vérifier sa correspondance au lieu alternatif et signaler séparément le changement de lieu. (3) Publier seulement les entrées explicitement autorisées et ne pas dévoiler l'entrée privée par défaut. (4) Identifier la copie disponible comme un état connu, sans prétendre qu'elle est la dernière ; prévoir le retrait selon l'accord et traiter les autorisations séparément des archives dont la conservation reste justifiée. (5) Présenter un gain et un coût observés dans une simulation ; demander une révision ou un autre essai avant toute extension.

**Grille proposée :** quatre points par réponse, dont deux pour la distinction conceptuelle, un pour l'application au cas et un pour la justification ou la limite explicitée. Aucun point ne dépend de l'installation d'un outil réel. La grille évalue la méthode, pas un résultat de déploiement.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA309.

## 9. Archive

Conservez les versions des stratégies de déploiement, des textes de spécification et du document de travail Orphée. Tous les résultats de cet exercice sont des résultats simulés ; aucun groupe, partenariat ou service réel n’est déclaré opérationnel.

### Références reliées à la matrice éditoriale

- **R-110 — Annuaires et fédération v10.** Séparer localisation et engagements de fédération. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v10/Directories-and-Federation.md`.
- **R-111 — Déploiement et adaptation aux publics.** Adapter l’explication et les pilotes aux publics. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/13_deployment_translation.md`.
- **R-112 — Projet pilote de cohorte hybride locale.** Étudier un projet de cohorte locale non établi comme résultat. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/projet-orphee-walk-straight-6d4a52e5/documents/06_pilote-cohorte-hybride-locale.md`.

### Points ouverts avant publication

Plan d’un déploiement vérifiable, critères terrain et partenaires confirmés.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
