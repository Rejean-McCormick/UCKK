# UCKK-KOA210 — Workflows, gates, escalades et clôture

> **Statut :** matière pédagogique, version V2 approfondie proposée, non validée. Cours approfondi autonome ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Concevoir des workflows gouvernables avec seuils, étapes, gates, exceptions, escalades, notifications et critères de clôture.

Une procédure gouvernable sait attendre, refuser, reprendre ou s’arrêter. Au lieu de dresser une suite d’étapes idéales, on modélise aussi les conditions d’admission, preuves, exceptions et états terminaux.

**Objectifs du registre :**

- modéliser un workflow.
- définir des gates.
- prévoir les exceptions.
- documenter la fermeture.

## 2. Concepts

**Procédure versionnée** : description précise d’un parcours de travail. **Condition de passage** : contrôle nécessaire à la transition. **Exception** : situation qui sort du parcours nominal. **Escalade** : impasse remise à une autorité désignée. **Réconciliation terminale** : confirmation du résultat réel d’une opération.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Choisir des transitions plutôt qu’un déroulé irréversible

Une procédure de publication documentaire peut autoriser la préparation d’un artefact avant sa qualification, mais refuser sa diffusion tant que les conditions publiques ne sont pas réunies. R-068 documente des conditions de politique et distingue leurs propriétaires ; R-093 décrit un plan de coordination de travaux aux dépendances explicites. Ce ne sont pas des assertions de mécanismes déployés. Dans une modélisation locale, chaque étape a une entrée, un acteur autorisé, des preuves, un résultat et une voie de refus.

Le plan R-093 distribue des chantiers entre propriétaires : qualification locale du Framework et de l'Authoring avec KristalDiag, préparation de politique avec Manager et Bootstrap, préparation de la publication, lecture de collection et compilation de contexte, puis remise bilatérale de sources à la médiathèque. Il pose une distinction entre préparations locales concurrentes et qualification d'interface : accord des producteurs et consommateurs sur les versions et les preuves exactes avant de déclarer une interface qualifiée. Il mentionne aussi que C6 ne dépend pas de C3/C4 tant qu'une dépendance n'est pas démontrée. C0 est une coordination des interfaces, pas un exécutant universel. Dans R-068, l'autorisation initiale pour un Kristal particulier peut permettre des révisions dans un périmètre explicite si chacune passe qualification ; le texte précise qu'il s'agit d'une politique acceptée, et non d'un mécanisme implémenté. La condition de publication est attachée à la transition qui expose les contenus, non à une étape administrative de fin.

### Leçon 2 — Prévoir les interruptions et les reprises

Une exception n’est pas une erreur dissimulable. Une source indisponible, une autorisation absente ou un état incohérent doit être traité par une transition définie : attente, demande de précision, rejet, reprise après correction ou escalade. Le test décrit dans R-094 insiste notamment sur l’idempotence et les reprises sans duplication d’effet. Une reprise d’instance doit conserver les références et le contexte de la demande initiale ; si son contenu change substantiellement, l’équipe le traite comme un conflit à résoudre, non comme une répétition identique.

Le guide R-094 consulté prévoit notamment l'authentification et l'admission, les empreintes de demandes et le traitement du rejeu à contenu identique ou divergent dans le noyau d'interaction. Il demande que plusieurs tentatives n'entraînent pas un double effet métier, et qu'une acceptation ne soit pas terminale. Un journal de simulation doit faire apparaître la distinction entre événements de transport et événements de résultat. Avant de réessayer après une perte de réponse, examiner si l'effet a déjà été réalisé et quel mécanisme de reprise est prévu. Une demande dont le contenu a changé ne peut pas emprunter automatiquement la même identité comme correction silencieuse. Dans R-068, l'absence ou la révocation de l'autorisation, l'écart de périmètre, l'écart entre les octets qualifiés et le candidat à diffuser, ou des manifestes incohérents constituent des cas de refus. L'escalade retourne vers la personne ou le propriétaire compétent pour cette condition ; un opérateur ne devient pas l'autorité universelle du flux.

### Leçon 3 — Rendre le succès terminal observable

R-094 distingue une réception d’une réussite. Une procédure fiable ne termine pas simplement au moment de l’envoi d’une requête : vérifier l’effet, son reçu, le statut observable et les éventuelles opérations restant à réconcilier. Le critère terminal doit être vérifiable par un responsable et couvrir aussi l’échec. Si la publication a été refusée, la procédure se termine avec un état approprié et une raison conservée. La notification et l’état effectif ne sont pas interchangeables.

La séquence minimale de publication dans R-068 est explicitement proposée et non déployée. La préparation privée précède validation propriétaire, qualification indépendante, autorisation de périmètre, publication immuable, vérification de la livraison et actualisation éventuelle du lecteur. L'activation reste une décision séparée. Le texte souligne que la visibilité peut commencer dès une contribution dans un dépôt public : le contrôle doit précéder cette exposition, pas seulement l'étape appelée « release ». Il cite le pilote Zoology bloqué pour de nouveaux contenus publics tant que qualification indépendante et autorisation spécifique manquent, malgré des tests structurels locaux mentionnés. L'apprenant doit traiter cette information comme statut documentaire daté, pas comme décision actuelle sur un dépôt. La preuve de succès dépend de la transition : intégrité et réception de l'artefact ne prouvent ni état actif ni usage réel. Dessiner une limite claire entre retour d'un reçu, résultat du propriétaire, notification et clôture du travail.

### Leçon 4 — Modéliser les garde-fous par état et par transition

Pour construire une procédure de publication fictive, partir d'un tableau comprenant état courant, événement attendu, acteur habilité, condition de passage, sortie, refus et état cible. Le dossier en rédaction peut être autorisé à passer à une revue locale sans autorisation publique. Une diffusion exige d'autres preuves. Les droits ne se déduisent pas de la proximité des étapes dans le dessin ; chaque transition possède une finalité et un risque propres. L'exercice représente les conditions de R-068 mais n'en prétend pas décrire un composant logiciel actuel.

Prévoir explicitement les états non terminaux, par exemple attente de preuve, attente d'autorisation, retour pour correction et effet à réconcilier. Ne pas utiliser une étiquette unique « en erreur » qui masque les actions distinctes. Une exception peut permettre de préparer un dossier localement tout en bloquant l'exposition publique. Elle ne doit pas contredire la contrainte du propriétaire. Si un seuil manque, rechercher la décision compétente et documenter l'inconnu. Une révocation peut interrompre des transitions futures ; elle ne permet pas de promettre la disparition des données déjà rendues publiques. Le contrôle vise à prévenir une exposition ou une action non autorisée, non à dissimuler ce qui s'est déjà produit.

### Leçon 5 — Distinguer corrélation, causalité et preuve

Le guide R-094 énumère des tests sur la compatibilité des profils, les réponses d'admission, l'idempotence, les reprises et la distinction entre corrélation, causalité et trace. Ces notions éclairent un problème concret : un identifiant qui rassemble des échanges autour d'un même dossier ne prouve pas qu'un événement particulier en a déclenché un autre. Une trace chronologique aide à reconstruire l'ordre des constatations ; l'examen des liens de causalité demande les références et les conditions applicables.

Dans un flux sur papier, envoyer une demande de publication fictive et noter l'acceptation. Simuler la perte du reçu terminal, puis une nouvelle demande identique. Le journal doit permettre d'identifier le dossier, le premier contenu, la tentative et l'état observé. S'il n'existe aucune preuve de résultat, ne pas déduire une réussite de deux messages ou du simple horodatage. Si un deuxième contenu diffère, isoler le conflit avant toute nouvelle conséquence. Un test de reprise examine le résultat logique attendu, avec les traces nécessaires ; il ne suffit pas d'avoir observé un retour « reçu ». Le cahier d'essais indique l'environnement synthétique et les conclusions limitées.

### Leçon 6 — Organiser les escalades et les responsabilités de qualification

R-093 invite à préparer certains travaux en parallèle chez les propriétaires concernés, et à distinguer la préparation d'un contrat de sa qualification conjointe. Cette séparation évite qu'un centre de coordination déclare seul l'interface d'un autre composant réussie. Dans une procédure fictive, établir qui produit la preuve, qui la vérifie, qui autorise la transition, qui observe l'effet et qui peut ouvrir un nouvel examen. Les rôles peuvent être représentés par des personnes qui jouent plusieurs cas dans un cours ; conserver leur distinction logique et ne pas simuler une approbation institutionnelle.

La fermeture d'un chantier exige un rapport précisant version, périmètre, résultats, preuves, écarts et conditions encore ouvertes. À partir du plan C0, on peut demander à chaque groupe de présenter ses engagements et ses tests, puis identifier les dépendances non satisfaites. Une pièce manquante ne devient pas une validation parce qu'un autre lot progresse. Tester un cas de refus, un refus temporaire suivi de correction, un conflit de reprise et un échec terminal. Le bilan distingue ce qui a été observé, ce qui était attendu et ce qui reste à vérifier en véritable environnement. Les contrôles du guide R-094 ne certifient aucune infrastructure dans cette activité.

### Étude de cas 1 — Analyse du scénario initial

Un dossier de cours fictif passe de « rédigé » à « examiné » puis « admissible ». Une publication est demandée, mais le service ne retourne qu’un accusé de réception. On crée un état « effet à réconcilier ». Un document corrigé arrive alors : la demande modifiée est distincte ; l’équipe contrôle l’effet de la première avant d’en soumettre une autre.

**Analyse.** La première demande doit être réconciliée avant toute conclusion de publication ; le nouveau document constitue un contenu différent, qui demande une vérification et une autorisation adaptées. Le groupe garde la version qualifiée et la candidate distinctes. Il ne met pas simplement à jour la demande identique.

### Étude de cas 2 — Une préparation locale confondue avec qualification

Deux équipes fictives préparent un lecteur de collection et un producteur de catalogue. Le premier réussit des tests sur des documents synthétiques tandis que le second n'a pas encore fourni de contrat et de version de sortie approuvés. La coordination déclare néanmoins l'interface qualifiée.

R-093 demande l'accord sur les versions et les preuves entre producteur et consommateur avant de qualifier le raccordement. L'équipe peut continuer des préparations locales et annoncer leur périmètre ; la qualification demeure bloquée à la frontière réelle. Elle identifie la preuve à obtenir et le propriétaire concerné. Un résultat local ne doit pas être présenté comme essai bilatéral. La procédure de révision conserve les statuts et prévoit une nouvelle vérification sur les données et versions adoptées.

### Étude de cas 3 — Autorisation et apparition d'un nouveau contenu

Un dossier pédagogique fictif contient une ressource A examinée, dont la publication est autorisée dans une audience définie. Un fichier B ajouté après qualification comporte une nouvelle catégorie de contenu. L'équipe invoque l'autorisation initiale pour publier l'ensemble.

R-068 distingue autorisation de périmètre, qualification exacte et nouvelle catégorie. Le fichier B n'est pas implicitement couvert. On conserve le candidat en contexte privé, vérifie droits et portée, et sollicite une nouvelle autorisation si nécessaire. Les octets candidats doivent correspondre aux preuves qualifiées avant exposition. Un résultat publié ne vaut pas activation ; les états et reçus sont conservés séparément. La simulation n'exécute aucune opération sur un dépôt public.

## 4. Atelier

Dessiner un graphe d’états comprenant succès, échec, attente et escalade. Injecter trois événements : preuve absente, message identique reçu deux fois, reçu accepté sans effet terminal. Préciser l’autorité et la preuve nécessaires.

### Exercice 1 — Définir une transition

Rédiger une condition pour le passage d'un document synthétique de « préparé » à « admissible à diffusion ».

**Corrigé :** préciser version du document, vérification propriétaire, droits et qualification applicables, auteur de l'autorisation, périmètre et état cible. Un document préparé n'est pas mécaniquement admissible. Si un élément est absent, rester en attente ou rejeter selon une règle explicite.

### Exercice 2 — Repérer une permission prématurée

Une modification de dépôt pourrait être visible au public avant la livraison finale. À quel moment contrôler les conditions ?

**Corrigé :** avant l'écriture qui expose le contenu. R-068 explicite cette frontière pour les dépôts publics. Les contrôles limités à la création d'une publication finale arrivent trop tard. Dans l'atelier, simuler uniquement ces états, sans action réelle.

### Exercice 3 — Distinguer politique et outil

R-068 permet des révisions sous autorisation initiale délimitée avec qualification. Peut-on annoncer une automatisation installée?

**Corrigé :** non, le texte pose une politique acceptée, pas un mécanisme implémenté. Chaque révision devrait satisfaire les conditions de portée et de qualification. La simulation n'établit pas l'existence de l'automatisation.

### Exercice 4 — Local ou bilatéral?

Le producteur a réussi un essai local. Le consommateur n'a pas testé la version correspondante. Quel statut?

**Corrigé :** essai local réussi selon son périmètre, interface bilatérale non qualifiée. Identifier les éléments attendus du consommateur, les versions et les conditions d'accord ; éviter une conclusion globale à partir d'une réussite partielle.

### Exercice 5 — Définir le traitement d'une absence

La source de preuve attendue n'est pas disponible. Que doit produire la procédure?

**Corrigé :** un état d'attente ou de rejet motivé selon le contrat et la criticité de la transition, avec demande de clarification ou escalade au rôle compétent. Ne pas créer fictivement une preuve pour franchir la condition de passage.

### Exercice 6 — Examiner un rejeu

Une opération reçue deux fois porte les mêmes données. Que veut vérifier le test?

**Corrigé :** absence de conséquence logique supplémentaire malgré les deux événements de transport, et possibilité de retrouver l'opération correspondante. Les traces décrivent le rejeu. Ce résultat attendu correspond au guide, pas à un test réellement exécuté sur l'écosystème.

### Exercice 7 — Traiter une divergence

Un contenu différent porte la même identité d'idempotence. Quelles suites?

**Corrigé :** constater le conflit, conserver les contenus et leurs références, empêcher le remplacement silencieux et demander un examen. Une modification autorisée doit être identifiée comme telle ; elle n'est pas un simple rejeu.

### Exercice 8 — Distinguer les reçus

Une demande de diffusion est acceptée, puis un message de notification indique « en traitement ». Le dossier peut-il être clos en succès?

**Corrigé :** non. Les deux informations portent sur la réception et le traitement ; rechercher la preuve terminale et l'effet chez le propriétaire. Si le résultat est inconnu, enregistrer l'état de réconciliation plutôt qu'un succès.

### Exercice 9 — Localiser la responsabilité de C0

Le coordinateur décide d'écrire lui-même l'état actif d'un composant pour rendre son travail disponible. Que dit le plan R-093?

**Corrigé :** C0 coordonne les interfaces, résout les divergences entre propriétaires et actualise les statuts, mais n'exécute pas les opérations de ces propriétaires. Une préparation ou coordination ne transfère pas l'autorité d'activation ou de publication.

### Exercice 10 — Documenter un arrêt

Une autorisation est révoquée alors qu'un candidat attend sa diffusion. Décrire l'état terminal ou intermédiaire.

**Corrigé :** bloquer les transitions futures qui exigent cette autorisation ; conserver la décision de révocation, son périmètre et le candidat privé. Examiner la suite auprès du propriétaire. Ne pas promettre d'effacer des contenus déjà publics ; distinguer les effets réellement constatés.

## 5. Traces

Écrire version de procédure, tableaux de transitions, clés fictives, résultats attendus/observés et raisons d’escalade.

## 6. Délibération

Faut-il prévoir une exception humaine aux conditions de passage ? Identifier les conditions visibles, la personne compétente et les traces nécessaires, sans accorder de pouvoir général à l’opérateur.

### Évaluation formative 1 — Graphe de conditions

Dessiner quatre états et leurs transitions, avec un contrôle de diffusion et un retour de correction. **Réponse attendue :** chaque passage identifie rôle, preuve, condition, sortie et cas de refus, la diffusion restant bloquée en l'absence d'autorisation adéquate. **Rétroaction :** une flèche automatique entre préparation et diffusion masque une frontière. Ajouter le propriétaire et un état de blocage précis.

### Évaluation formative 2 — Cahier de reprise

Simuler un message répété à contenu identique, un message divergent et un reçu perdu. **Corrigé :** vérifier une conséquence logique, isoler la collision, réconcilier l'effet avant toute affirmation ou action nouvelle. **Critères :** références maintenues, absence de duplication, résultat attendu distinct de l'observation. Un test papier ne signifie pas mécanisme qualifié.

### Évaluation formative 3 — Examiner une proposition de publication

Un lot est prêt localement mais contient un fichier ajouté après qualification. **Réponse indicative :** conserver le blocage de visibilité, identifier la nouvelle catégorie, renouveler les preuves et autorisations nécessaires, vérifier l'intégrité des octets puis la publication. L'activation reste une transition différente. **Rétroaction :** une approbation globale imprécise ne répond pas à la condition documentée de portée.

## 7. Livrable

Procédure annotée et cahier d’essais avec au moins cinq cas, dont refus, reprise idempotente et succès terminal.

### Projet d’application — Procédure de publication réversible

Concevoir un prototype sur papier pour des documents pédagogiques fictifs : dossier préparé, revue, admissibilité à publication, demande, réception, réconciliation et clôture. Construire les propriétaires des étapes, les versions adoptées, le contrôle exact des données candidates et les cas de refus ; distinguer travail local, qualification d'interface et autorisation d'exposition. Préparer six essais synthétiques au minimum : preuve absente, révocation, candidat modifié, rejeu identique, conflit divergent, succès terminal. Ajouter un cas de consommateur non qualifié. Pour chaque essai, écrire le résultat attendu, le résultat simulé et les observations. Décrire une escalade légitime et une synthèse terminale avec limites. Ne pas écrire sur un dépôt, contacter un service ou effectuer une activation.

**Grille proposée sur 20 :** transitions et conditions (4) ; rôles et périmètres d'exposition (4) ; exceptions et reprises (4) ; preuves et critères terminaux (4) ; journal, tests et révision (4). 4 = vérifiable et cohérent, 2 = partiel, 0 = absent ou contradictoire, 1 et 3 selon justification. Cette grille formative distincte ne modifie pas les pondérations officielles 40/20/20/20.

## 8. Révision

Vérifier que chaque état terminal est motivé et que les erreurs sont traçables. Aucune simulation ne certifie la conformité d’un système réel.

**Évaluation inscrite au registre :**

- Prototype ou production principale : 40 %.
- Journal de méthode : 20 %.
- Présentation / soutenance : 20 %.
- Révision et archive : 20 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Un flux fermé trop tôt

Une équipe fictive déclare une interface qualifiée parce que son producteur a réussi un essai local. Le consommateur reste non vérifié ; un nouveau fichier n'entre pas dans le périmètre initial d'autorisation. La demande de publication reçoit un accusé d'acceptation. L'opérateur veut déjà activer le contenu ; un second message divergent porte la même clé.

**Questions :** 1. distinguer les conditions selon chaque transition (4) ; 2. traiter la qualification et l'autorisation de périmètre (4) ; 3. traiter la reprise divergente (4) ; 4. expliquer les preuves nécessaires avant clôture et activation (4) ; 5. rédiger un statut terminal ou d'attente et un rapport d'escalade (4).

**Corrigé :** 1. préparation locale, qualification conjointe, autorisation d'exposition, réalisation, activation séparées ; 2. obtenir les preuves exactes du producteur et du consommateur, contrôler le fichier nouveau et les conditions de partage avant visibilité ; 3. constater le conflit, ne pas réécrire silencieusement la demande ; 4. reçu d'acceptation distinct de l'effet, intégrité et état réellement constaté auprès du propriétaire ; aucune activation par simple publication ; 5. rester bloqué ou en réconciliation selon les états connus, documenter versions, preuves manquantes, rôle compétent et prochaine vérification. Aucun résultat réel n'est prouvé.

**Grille proposée :** quatre points par question pour identification, règle, justification et limites. Les sources R-068/R-093 décrivent décisions/propositions et coordination ; R-094 fournit des axes d'essais, non des résultats de tests réalisés par l'apprenant.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA210.

## 9. Archive

Conserver état de départ, version corrigée, résultats des cas et traité des exceptions ; l’archive ne produit aucune activation ni publication.

### Références reliées à la matrice éditoriale

- **R-093 — Plan de coordination des travaux et dépendances.** Étudier la dépendance des lots et les preuves attendues. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/40-integration/orchestration-c0/integration-plan.md`.
- **R-068 — Décisions et conditions de publication.** Comprendre les conditions de publication. Décision documentée, à distinguer de son déploiement. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/40-integration/orchestration-c0/decisions-and-gates.md`.
- **R-094 — Guide de tests de conformité.** Distinguer acceptation et succès terminal. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/60-guides/testing.md`.

### Points ouverts avant publication

Exemple complet avec échec, reprise et critère terminal.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
