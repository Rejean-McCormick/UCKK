# UCKK-KOA308 — Design d’un écosystème de systèmes

> **Statut :** matière pédagogique V2 approfondie, proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Concevoir un système de systèmes cohérent, modulaire, remplaçable, auditables et capable de relier des sous-systèmes divers.

L’architecture d’un écosystème se construit d’abord en définissant les besoins et les responsabilités. L’assemblage de modules ne suffit pas : il faut savoir où se prend chaque décision, où réside l’état autoritatif et quelles relations sont acceptées. Ce cours synthétise les frontières décrites dans les documents de kOA sans présumer leur réalisation.

**Objectifs du registre :**

- cartographier un système de systèmes.
- définir les interfaces.
- réduire le monolithe.
- préserver l’interopérabilité.

## 2. Concepts

**Écosystème** : ensemble de systèmes coopérant sous des contrats et des responsabilités reconnaissables. **Frontière** : séparation des obligations, de l’autorité et des états de chaque domaine. **Projection** : représentation de données produite pour un usage de consultation, sans transférer l’autorité. **Cycle de vie** : transitions propres à un objet, régies par son propriétaire. **Couplage** : degré de dépendance qu’un changement impose aux autres systèmes.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Attribuer les responsabilités avant les messages

Dans le modèle documenté, Konnaxion traite la délibération civique et ses décisions, Orgo organise le travail, les dossiers et les tâches, EncyKlopedia intervient dans l’acquisition des connaissances et Kristal dans les assertions épistémiques. UCKK porte les fonctions du campus et les représentations de formation. Daat est associé à l’intégration dans les descriptions étudiées ; le périmètre daté doit cependant être relu avant de le considérer comme actif. Ces fonctions ne sont pas interchangeables : une décision civique et une tâche de travail peuvent se référer l’une à l’autre sans constituer le même objet.

Le tableau des responsabilités R-064 constitue un outil technique de cartographie. Il distingue, par exemple, EncyKlopedia propriétaire de la découverte et des preuves d'acquisition mais pas de la reconnaissance épistémique ; Kristal propriétaire des états et règles de connaissance documentés mais pas du déploiement de la matérialisation Moodle ; UCKK propriétaire de l'état académique local et des projections de consommation mais pas des décisions civiques de Konnaxion. Les entrées décrivent aussi des composants linguistiques : SemantiK Architect pour la planification/réalisation linguistique, SenTient pour l'extraction et la résolution de candidats, Orchestrator linguistique pour la coordination de cycles de publication. Une cible candidate datée du 21 décembre 2026 n'est pas une qualification de fonctionnement. Le tableau peut servir à marquer, pour chaque composant, l'objet détenu et les objets voisins qui ne le sont pas. Le problème n'est pas d'attribuer un catalogue infini de fonctions, mais de décrire les frontières utiles au cas étudié.

### Leçon 2 — Séparer exécution, présentation et interactions

L’architecture de référence distingue aussi kOA-Linux comme plateforme, kristal_runtime pour les fonctions d’activation décrites, le kOA Node Agent pour des opérations privilégiées délimitées et les Koali Spaces pour la présentation. L’Interaction Kernel intervient là où il est explicitement adopté. La distinction empêche d’inférer une autorité à partir du simple fait qu’un composant affiche ou transporte une information. L’accès à une page d’un espace présentant un état ne donne pas nécessairement la permission de modifier cet état.

R-036 précise que l'intégrité ne confère pas l'autorité, que la visibilité ne réécrit pas l'état sous-jacent et que la présentation ne devient pas la propriétaire des actions. Le document sépare aussi état de publication compatible, état du paquet actif, activation de l'espace et privilège du nœud. En pratique de conception, construire plusieurs vues : état produit, vue consommée, règle d'admission et état opérationnel. La vue n'est pas une deuxième source modifiable de référence. R-064 affirme qu'il n'existe pas de plan global de contrôle automatique ; la composition opérationnelle de kOA-Linux n'absorbe pas les responsabilités des applications indépendantes qu'elle héberge. Cette séparation aide à concevoir des alternatives et une continuité lorsque le composant de rendu change. Un module de coordination n'obtient aucune autorité sur les décisions de gouvernance par sa simple position centrale dans un dessin.

### Leçon 3 — Faire coopérer des cycles de vie distincts

Le principe propriétaire unique implique que les transitions de chaque état soient admises par le contexte qui en est responsable. La décision documentée de décembre permet d’étudier une relation directe de Konnaxion vers Orgo sans imposer un intermédiaire interne universel. Elle montre notamment que les dépendances doivent être motivées par un échange réel plutôt que par un diagramme abstrait. Une tâche dans Orgo n’est pas achevée simplement parce qu’une décision a été prise en amont ; sa propre conclusion, ses preuves et ses effets peuvent être suivis séparément.

R-037 décrit des cycles de vie indépendants : interaction propriétaire à propriétaire ; décision civique vers travail ; acquisition, connaissance, projection ; publication de version, activation et retour du paquet ; composition de présentation. Le document précise l'état déclaré au 12 décembre 2026 : Daat est la frontière externe, aucune connexion Daat active à ce moment et parcours historiques non qualifiés comme déploiements. Une interface directe adoptée peut donc préserver l'autonomie des deux propriétaires sans route imposée par un intermédiaire général. Le cycle d'interaction présenté distingue état de source, profil adopté, admission du récepteur, acte ou lecture, réponse et rapprochement. Dessiner ces moments avec des objets distincts plutôt que recopier une suite d'étapes comme une preuve de déploiement. Les noms de profils figurant dans la documentation sont des références, pas des instructions d'appel ni une preuve que toutes les liaisons existent. Un cas pédagogique définit des messages fictifs et leurs résultats attendus.

### Leçon 4 — Concevoir par vues et décisions d'architecture

L'architecte construit au moins trois vues complémentaires : la vue des responsabilités, la vue des dépendances et la vue des transitions. La première énumère domaines et états faisant autorité. La deuxième décrit les consommateurs, échanges et conséquences d'un retrait de composant. La troisième montre la durée de vie d'un objet et les points où un propriétaire décide. Un diagramme de composants seul ne suffit pas à répondre à la question « qui peut modifier cet état ? ». Une représentation d'interface ne doit pas être interprétée comme une autorisation.

Dans un projet fictif, dessiner la contribution de connaissance, la décision de réparation et la tâche de travail comme trois objets identifiés. Le domaine éducatif consomme une représentation de chacun, sans décider des états reçus. R-064 permet d'ancrer la carte en distinguant Konnaxion, Orgo, Kristal et UCKK ; le cours utilise ces frontières comme modèle et non comme déploiement. Pour chaque relation, écrire ce que l'émetteur possède, l'intention, le destinataire responsable, le résultat visible et les conséquences d'une indisponibilité. Une décision de conception peut supprimer une dépendance si elle n'est pas requise par un contrat. Le dossier précise les relations effectivement simulées et celles qui restent hypothétiques.

### Leçon 5 — Gérer les interactions et les preuves sans fusionner les états

La séparation des domaines ne signifie pas qu'ils n'échangent rien. L'interaction documentée peut produire un effet dans un système destinataire, mais l'admission reste propre à celui-ci. R-036 distingue acceptation et succès et demande que la répétition préserve l'unicité d'une conséquence logique. Dans une simulation, préparer un événement de décision, une demande de travail et une réponse terminale. Une réponse initiale acceptée indique que la demande a été reçue ou admise à un stade ; elle ne suffit pas à proclamer le travail terminé.

R-037 décrit une liaison de coordination entre la délibération et le travail, puis le retour éventuel des effets. L'état civique reste propriété du premier domaine ; la tâche et la réponse opérationnelle relèvent du second. Un export immuable peut ensuite alimenter une mémoire de connaissance selon ses propres règles de provenance et validation, sans transformer le statut de tâche en vérité canonique. Dans l'atelier, simuler premier envoi, envoi identique, résultat contradictoire et réconciliation. Définir une ligne de trace par événement ; vérifier que l'identifiant logique distingue le même effet d'une nouvelle intention. Aucune écriture croisée et aucune interface réelle n'est requise.

### Leçon 6 — Concevoir pour substituer et maintenir

Une architecture modulaire est utile si un changement de représentation ou une interruption ne détruit pas une responsabilité qui appartient à un autre composant. Le remplacement d'un espace de présentation doit préserver les états métier, leurs versions et leurs critères d'accès ; sa remise en route peut demander une reconstruction de vues. Le remplacement d'un propriétaire d'état est un autre problème : migration autorisée et décision explicite sont nécessaires. Le dossier doit distinguer ces deux variantes pour ne pas présenter toute substitution comme triviale.

R-064 décrit également plusieurs applications spécialisées comme propriétaires de certaines productions ou diagnostics, sans leur attribuer par défaut une autorité globale. Par exemple, un diagnostic fournit ses rapports d'observation mais ne confère pas automatiquement la qualification ou la publication. Cette distinction est pertinente pour une architecture évolutive : un nouveau composant peut apporter une capacité sans absorber les responsabilités déjà établies. Tester trois perturbations synthétiques : indisponibilité de présentation, demande répétée, preuve de validation manquante. L'objectif est de vérifier les frontières de responsabilité et les conditions de continuité. Le dossier conserve les résultats attendus et observés dans le jeu de rôle. Toute revendication de fonctionnement réel demanderait des versions d'implémentation, contrats, essais et preuves de qualification séparés.

### Étude de cas 1 — Analyse du scénario initial

Dans un écovillage fictif, une proposition vise à réparer une serre. Un domaine de délibération examine des options ; un domaine de travail reçoit une demande d’organiser la réparation ; un domaine de connaissances conserve des observations ; un domaine d’apprentissage présente ensuite le dossier pédagogique. Le concepteur distingue le résultat de la délibération, les tâches qui suivent et la mémoire de la réparation. Le remplacement du domaine de présentation ne doit pas entraîner la perte de la décision ni celle des tâches.

**Analyse :** distinguer l'intention collective, le travail admis, son résultat et la représentation pédagogique. Un changement d'affichage n'affecte pas les deux états opérationnels. Décrire la demande, la réponse et les observations ; une réparation déclarée accomplie ne devient pas automatiquement une connaissance reconnue.

### Étude de cas 2 — Une publication interprétée comme reconnaissance

Une association fictive reçoit un artefact de recherche issu d'une acquisition documentée. La fiche est visible dans l'espace de cours ; un responsable y appose un état « diffusé ». Le groupe considère alors l'affirmation comme reconnue par tous, sans examiner son statut de connaissance.

**Analyse :** R-064 sépare acquisition, autorité épistémique et consommation académique. R-036 précise que l'affichage ne réécrit pas le statut et qu'une reconnaissance est liée à une autorité et au périmètre. Distinguer preuve d'acquisition, assertion candidate, validation, reconnaissance et projection ; étiqueter ce qui manque, adresser l'examen au propriétaire compétent. Le statut de diffusion ne démontre pas un fait extérieur. Tester deux vues de la même source pour éviter les conclusions incompatibles. Aucun système n'est effectivement modifié.

### Étude de cas 3 — Une composition centrale prend toutes les responsabilités

Une organisation fictive rassemble les accès, documents et décisions dans une seule interface. L'opérateur affirme que le composant de présentation peut désormais administrer les tâches, la gouvernance et le canon. Un défaut d'affichage empêche alors de retrouver ces responsabilités sur le diagramme.

**Analyse :** une composition peut simplifier les surfaces sans devenir l'autorité des systèmes. Construire une nouvelle carte avec propriétaire de l'état, composant de présentation et contrats nécessaires. Tester le remplacement de l'interface par deux vues textuelles synthétiques et vérifier la récupération de l'état depuis les domaines concernés. Ne pas déduire d'une interface unique que les bases doivent être partagées en écriture. Les concepts de modularité ne prouvent pas que tous les composants documentés sont déployés ensemble.

## 4. Atelier

Cartographiez quatre domaines pour un projet local imaginaire. Pour chaque état, désignez un propriétaire, son cycle de vie, ses utilisateurs autorisés et les représentations produites. Dessinez les relations nécessaires en identifiant le sens des échanges et les renseignements minimaux. Simulez la défaillance d’un domaine et la substitution du composant de présentation. Proposez les modifications qui réduiraient les dépendances sans perdre les preuves de coordination.

### Exercice 1 — Propriétaire de la décision

Une décision civique est rendue dans une interface. Quel domaine l'établit ?

**Corrigé :** dans le modèle R-064, Konnaxion porte l'état civique et non la tâche Orgo. L'application d'une autorité concrète reste soumise à son mandat et à sa qualification.

### Exercice 2 — État opérationnel

Un groupe reçoit une décision de réparer un bien. Quelle différence avec le travail ?

**Corrigé :** décision et tâche sont des objets distincts. Le propriétaire opérationnel admet la demande, attribue le travail et documente ses résultats.

### Exercice 3 — Connaissance ou acquisition

La source d'une notice est acquise. Son contenu est-il automatiquement reconnu ?

**Corrigé :** non. EncyKlopedia concerne acquisition et preuve ; la validation et reconnaissance appartiennent au domaine de connaissance selon les conditions.

### Exercice 4 — Projection de cours

Un guide apparaît dans l'espace d'apprentissage. Peut-on lui faire modifier la source de connaissance ?

**Corrigé :** pas par la projection seule. UCKK maintient ses propres états de campus ; un changement vers la source exige un échange admissible distinct.

### Exercice 5 — Présentation

Distinguer activation d'un espace Koali et état actif d'un Runtime Pack.

**Corrigé :** composition de surface d'une part, vérification et activation de projection de connaissance de l'autre. Les propriétaires et cycles de vie sont séparés selon R-036 et R-064.

### Exercice 6 — Carte de dépendance

Une vue rend deux états indépendants. Dessiner trois nœuds.

**Corrigé :** deux nœuds propriétaires avec références distinctes vers un nœud de présentation. Un changement de vue n'autorise pas de mutation des propriétaires ; préciser les dépendances de lecture.

### Exercice 7 — Acceptation ou résultat

Une demande de création de tâche est acceptée mais sans résultat final. Quel état ?

**Corrigé :** demande acceptée ou en cours selon le protocole fictif, pas succès terminal. Attendre la réponse du propriétaire ou tracer une réconciliation requise.

### Exercice 8 — Route documentée

Un schéma historique décrit une interconnexion Daat. Que vérifier avant de l'utiliser comme liaison active ?

**Corrigé :** état actuel, version, contrat adopté et preuve de qualification. R-037 conserve des routes historiques mais indique un périmètre externe déclaré à date.

### Exercice 9 — Rapport de diagnostic

Un outil spécialisé produit un rapport de test. Peut-il conférer un droit de publication ?

**Corrigé :** non de lui-même. Le rapport constitue une preuve dans sa portée, tandis que l'autorité de release et de publication relève de règles distinctes.

### Exercice 10 — Substitution

Que tester lorsqu'on remplace une interface de présentation ?

**Corrigé :** visibilité correcte des états de référence, permissions, provenance, reconstruction de la vue et maintien des décisions et tâches. Ne pas assume une migration des propriétaires.

## 5. Traces

Déposez le diagramme légendé, le registre des propriétaires, la liste des messages et un tableau des états modifiés ou maintenus lors de chaque simulation. Distinguez les fonctions documentées de vos choix de conception.

## 6. Délibération

Peut-on toujours réduire le nombre de composants sans perdre une séparation fondamentale des mandats ? Identifiez un regroupement utile et un regroupement qui instaurerait un conflit d’autorité.

### Évaluation formative 1 — Carte des propriétaires

Relier acquisition, canon, délibération, travail et cours dans une simulation. **Réponse attendue :** cinq responsabilités distinctes, états identifiés et interfaces explicites. Rétroaction : un système hébergeur ou une vue centrale ne devient pas l'autorité universelle. Critères : attribution, portée, distinctions.

### Évaluation formative 2 — Trajectoire d'une demande

Jouer décision, demande, réception, acceptation et résultat de travail, puis réception répétée. **Corrigé :** conserver identifiants logiques, statuts distincts et rapport terminal ; la même demande ne crée pas un second effet. Critères : contrat, unicité, trace. Ajouter un cas refusé.

### Évaluation formative 3 — Remplacement

Retirer la vue consommant deux états. **Réponse indicative :** retrouver les états chez les propriétaires, définir une autre vue admise et vérifier ses références ; ne pas prétendre remplacer les propriétaires. Rétroaction : noter dépendances perdues et fonctions maintenues. Critères : autonomie, limites, reconstruction.

## 7. Livrable

Dossier d’architecture d’un écosystème proposé, comprenant quatre domaines au minimum, un modèle d’échanges, les scénarios de défaillance et une décision de conception motivée pour les dépendances retenues.

### Projet d’application — Écosystème de quatre domaines au minimum

Concevoir un projet local fictif, par exemple l'entretien collectif d'un jardin. Remettre les vues de responsabilités, dépendances, transitions, et un tableau de messages ; distinguer décision, tâche, assertion candidate, reconnaissance éventuelle et projection. Proposer deux décisions d'architecture qui réduisent les dépendances et une condition de sortie. Jouer cinq interactions, dont une répétition identique, un refus et un retrait de présentation. Présenter traces et comparaison entre fonction prétendue et résultat réellement simulé. Préciser les références documentaires et les qualifications nécessaires avant un système réel.

**Grille pédagogique proposée sur 20 :** propriétaires et objets (4), interfaces et cycles de vie (4), réduction de dépendances (4), essais des frontières et traces (4), décisions, soutenance et limites (4). 4 = précis et vérifiable, 2 = partiel, 0 = absent ou confusion de responsabilité ; 1 et 3 = appréciations intermédiaires motivées. Les pondérations académiques restent celles du registre.

## 8. Révision

Relisez le diagramme : un lecteur peut-il retrouver le propriétaire d’une décision sans supposer que le composant de présentation la détient, et suivre une tâche jusque dans son cycle de vie propre ?

**Évaluation inscrite au registre :**

- Prototype ou production principale : 40 %.
- Journal de méthode : 20 %.
- Présentation / soutenance : 20 %.
- Révision et archive : 20 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Une interface ne peut pas gouverner les états

Dans un village fictif, une décision autorise l'examen d'un projet et déclenche une demande de travail. La même demande est reçue deux fois. L'état de tâche devient disponible dans un cours. Une interface unique est retirée et un ancien diagramme affirme à tort qu'elle possédait tous les états.

**Questions :** 1. attribuer les objets aux propriétaires (4) ; 2. dessiner les échanges nécessaires (4) ; 3. traiter réception, duplication et résultat (4) ; 4. distinguer retrait de présentation et migration de propriétaire (4) ; 5. proposer un dossier de preuves et révision (4).

**Corrigé :** 1. décision civique, travail, connaissance et projection appartiennent à leurs domaines ; 2. proposition explicite, admission, réponse, référence/projection selon conditions ; 3. confirmer résultat terminal, ne pas répéter l'effet, traiter conflit si contenu différent ; 4. reconstruire une vue admise sans déplacer l'autorité ; migration exige un projet séparé ; 5. versions, statuts, tests synthétiques, trace des refus, dépendances et qualifications non établies.

**Grille proposée :** quatre points par question pour distinction, justification, cohérence de simulation et limites. Les modalités officielles du registre ne sont pas modifiées.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA308.

## 9. Archive

Conservez le dossier de décisions d’architecture et les références datées qui le fondent. Les périmètres et l’état de réalisation des systèmes peuvent évoluer ; ce cours ne constitue donc pas une carte certifiée des services en ligne.

### Références reliées à la matrice éditoriale

- **R-064 — Composants de l’écosystème et propriétaires des états.** Identifier propriétaires et limites. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components.md`.
- **R-036 — Principes et invariants de kOA.** Établir les invariants. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Principles-and-invariants.md`.
- **R-037 — Cycles de vie de kOA.** Tracer les échanges entre propriétaires. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Lifecycle.md`.

### Points ouverts avant publication

Prototype de système simplifié et tests de remplacement.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
