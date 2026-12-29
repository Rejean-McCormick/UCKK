# UCKK-KOA209 — Orgo : tâches, cases, responsabilités et exécution gouvernée

> **Statut :** matière pédagogique, version V2 approfondie proposée, non validée. Cours approfondi autonome ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Comprendre Orgo comme couche d’exécution : tâches, cases, assignation, escalade, clôture, logs et mémoire opérationnelle.

L’exécution ne se résume pas à la réception d’une décision. Il faut répartir les tâches, accepter ou refuser l’admission du travail, suivre des résultats et conserver une preuve de clôture compréhensible.

**Objectifs du registre :**

- transformer une décision en tâches.
- définir des responsabilités.
- suivre une clôture.
- conserver un historique.

## 2. Concepts

**Signal** : entrée reconnue dans un parcours opérationnel. **Dossier** : regroupement de travail pour un périmètre. **Tâche** : action attribuée, avec un objectif. **Reçu** : trace retournée d’une interaction. **Idempotence** : répétition d’une demande identique sans effet logique supplémentaire. **Réconciliation** : constat de l’état réel après échanges, erreurs et reprises.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Transformer l’intention en travail opérationnel

R-091 présente Orgo comme interface opérationnelle et propriétaire de ses signaux, versions de procédure, dossiers, tâches et opérations d’intégration. L’intention autorisée reçue doit être reliée à des responsabilités, critères et conditions de succès. Le dossier ne réécrit pas la décision civique source. R-087 précise le parcours de transmission envisagé après finalisation par Konnaxion/eThikos. Il faut distinguer ce parcours documenté de la preuve qu’un adaptateur natif est effectivement qualifié.

R-091, dont l'en-tête indique l'état déclaré par l'opérateur au 12 décembre 2026, décrit Daat comme frontière d'interopérabilité externe sans connexion active à cette date déclarée. Les échanges internes entre propriétaires suivent les contrats explicitement adoptés ; le document ne fait pas de Daat un intermédiaire interne obligatoire. Il identifie le noyau d'interaction (Interaction Kernel) comme protocole cible, notamment le profil de décision vers le travail et celui de publication d'impact. Les profils cibles ne démontrent pas un raccord natif. Dans le dossier pédagogique, on distingue une décision source et le travail reçu dans Orgo, qui conserve ses Signaux, WorkflowVersions, Cases, Tasks et IntegrationOperations. Le responsable du travail doit pouvoir retrouver la référence source sans modifier la décision dans le système qui la détient. Une procédure d'atelier associe une version de flux précise à un dossier : modifier ultérieurement le modèle ne signifie pas que les dossiers antérieurs peuvent changer de sens en silence.

### Leçon 2 — Réception et réalisation sont deux états

Une interface peut confirmer qu’un travail a été reçu sans certifier qu’il a été exécuté. R-092 distingue l’état opérationnel transactionnel des artefacts de connaissance et autres états propriétaires. R-091 demande une fiabilité par nouvelle tentative, idempotence et réconciliation, avec conflit lorsque la même clé transporte un contenu divergent. Une reprise du message d’origine ne doit pas créer deux dossiers pour une intention identique. Le dossier conserve l’état du travail et le responsable de sa clôture.

R-091 prescrit une livraison au moins une fois, un traitement idempotent et une réconciliation ; le même identifiant d'idempotence associé à un contenu divergent constitue un conflit. Une réception acceptée ne devient pas un succès terminal par simple passage du temps. R-092 définit l'état opérationnel comme mutable et transactionnel, détenu par le propriétaire du domaine. Une exportation immuable de cet état peut être utilisée comme preuve de source pour compiler une connaissance, à une révision et avec intégrité déclarées ; elle ne transfère pas la propriété du registre actif. On construit dans l'atelier un tableau reliant la demande, son identifiant synthétique, le contenu attendu, l'effet observé et le statut de réponse. En injectant une répétition, un échec ou une réponse inconclusive, le groupe apprend à distinguer transport et conséquence métier. Cette activité ne démontre pas l'implémentation réelle du noyau d'interaction ni ne fixe le contrat d'un profil.

### Leçon 3 — Clore par un constat contrôlé

Une tâche achevée selon son exécutant n’est pas forcément une opération réussie du point de vue du propriétaire. Pour clore, préciser la preuve requise, la règle de validation du résultat, les effets réellement observés et les incidents restant ouverts. Si une action externe est demandée, le système receveur garde la propriété de sa transition. Un retour d’impact vers l’état de responsabilité civique ne transfère pas la base opérationnelle à cet acteur. La clôture doit distinguer une réussite, un échec terminal ou une annulation motivée.

Le dossier R-091 précise que les frontières épistémiques et opérationnelles demeurent indépendantes. Il met en garde contre une règle universelle qui imposerait un résultat de validation final avant toute compilation Kristal : la spécification v6 distingue compilation, validation/revue, reconnaissance d'autorité, publication/distribution et activation. Un Working Exchange peut être permis avant reconnaissance finale selon sa politique ; une politique de production peut imposer des conditions plus strictes à la publication, à la diffusion ou à l'activation. Dans un flux opérationnel, il faut donc attacher le contrôle à la transition exacte demandée, plutôt qu'inventer un verrou unique pour tout le système. R-092 rappelle également qu'un Build Record constitue une preuve de corrélation ou de reproductibilité, pas un remplacement des artefacts sources ni des états actifs. Le dossier d'exécution doit conserver les résultats de ses tâches avec leurs statuts et référencer les preuves détenues ailleurs. Une clôture peut conclure « non réalisé » ou « à vérifier » au lieu de se limiter à une étiquette de succès.

### Leçon 4 — Construire la distinction entre modèle et instance

Un flux de travail versionné décrit une suite de transitions, des conditions et des responsabilités. Un dossier de travail représente une occurrence délimitée de cette procédure. L'instance rencontre des événements particuliers : entrée reçue, tâche attribuée, preuve attendue, réponse, blocage ou reprise. Une seule version de procédure peut s'appliquer à plusieurs dossiers sans rendre leurs états identiques. Cette distinction devient importante lorsqu'une procédure est corrigée : le lecteur doit savoir quelle règle était applicable à chaque dossier, et sur quelle base un changement autorisé pourrait intervenir.

Dans un atelier fictif de préparation d'un guide, la version initiale prévoit vérification des références, rédaction puis revue. Une version suivante ajoute un contrôle de lisibilité avant diffusion. Le dossier ouvert sous la première version ne doit pas être déclaré conforme à la seconde simplement parce que celle-ci est plus récente. On documente le périmètre, le statut, la version liée et la décision de migration ou de reprise éventuelle. Les documents R-091 et R-092 situent les versions, dossiers et tâches du côté opérationnel ; l'exemple de modèle reste pédagogique et ne constitue pas un schéma d'implémentation.

### Leçon 5 — Corréler une intégration sans fusionner les systèmes

R-087 attribue le DecisionRecord civique finalisé à Konnaxion/eThikos et le travail opérationnel à Orgo. Le document décrit une transmission directe sous contrat authentifié, versionné et idempotent. La référence à la décision source doit accompagner le dossier opérationnel ; elle n'autorise ni Konnaxion à écrire dans les tables Orgo ni Orgo à modifier l'état civique. Une publication durable de l'impact vers Konnaxion est aussi une interaction à part entière, dont l'opération d'intégration et le reçu terminal restent distincts.

Établir une carte de deux propriétaires et deux chemins : décision vers travail, puis impact vers la vue de responsabilité. Introduire un événement fictif de répétition et une observation contradictoire. Si le retour attendu manque, le propriétaire opérationnel ne fabrique pas l'état public ; on conserve l'inconnu et prépare une réconciliation selon le contrat applicable. Le lecteur doit expliquer comment le lien entre dossiers demeure lisible sans transformer une référence, un reçu ou une exportation en état partagé global. La démonstration sur papier vérifie la méthode de raisonnement, non les performances d'un système connecté.

### Leçon 6 — Clôturer à la bonne échelle

Une tâche peut terminer sa propre action sans clore le dossier auquel elle appartient. Par exemple, une demande d'impression a pu être transmise avec succès dans un scénario pédagogique ; le document imprimé peut néanmoins être manquant. L'effet externe appartient au domaine receveur, et ses observations doivent être distinguées du succès du transport. On définit au départ ce qui constitue une clôture à chaque échelle : tâche, opération d'intégration, dossier et retour à l'autorité qui suit le résultat.

Dans le dossier fictif, une tâche de rédaction peut se terminer avec un guide préparé, tandis qu'une tâche de revue reste bloquée par une source manquante. L'instance opérationnelle conserve cette contradiction sans la masquer dans une synthèse « tout terminé ». Une éventuelle annulation demande un motif et une responsabilité. Une preuve peut être contestée après clôture ; une correction ou une nouvelle instance peut alors suivre les règles applicables. Conserver le résultat réellement observé, l'état terminal correspondant et les effets non démontrés permet de répondre à l'examen des écarts. Le dossier appartient à Orgo dans l'architecture décrite ; ses traces ne sont pas un nouveau propriétaire de l'autorité politique ou épistémique.

### Étude de cas 1 — Analyse du scénario initial

Un établissement fictif décide de publier un calendrier. Le dossier comprend « vérifier dates » et « préparer publication ». Un service externe accepte la seconde demande mais ne la réalise pas en raison d’une condition manquante. Le dossier reste ouvert : réception n’est pas succès. Une demande identique reprise doit retrouver la conséquence du premier envoi, sans créer une seconde publication.

**Analyse.** Le calendrier n'est pas déclaré publié sur la base d'une réception acceptée. Le dossier conserve l'absence de la condition, la version de procédure, les tâches et responsables, puis attend une confirmation terminale ou un motif de non-réalisation. Le rejeu identique ne doit pas créer un deuxième effet métier.

### Étude de cas 2 — Deux demandes de contenu divergentes

Un atelier fictif transmet une demande de préparation du guide A, identifiée par une clé synthétique C12. À la suite d'un problème de communication, le même identifiant est présenté avec le contenu du guide B. Le responsable considère qu'il s'agit d'une mise à jour implicite de la première demande.

R-091 décrit une collision lorsque la même clé transporte un contenu divergent. Dans le modèle de simulation, l'état de la demande originale n'est pas écrasé ; le deuxième contenu est conservé comme conflit à examiner. Une modification réellement autorisée doit être explicitée et suivre la responsabilité du propriétaire. Un nouveau travail peut éventuellement être demandé selon les règles applicables, mais le conflit ne devient pas une autorisation automatique. Le groupe compare trace originale, nouvelle demande et résultat observé. Le test sur papier ne confirme aucun comportement logiciel réel.

### Étude de cas 3 — Travail exécuté, autorité non transférée

Un groupe fictif a décidé d'organiser une séance d'apprentissage. Orgo suit la préparation et produit un rapport de réalisation. Un participant propose de remplacer la décision civique par le rapport opérationnel, en prétendant qu'il est désormais la source unique de vérité.

L'analyse reprend R-087 et R-092 : décision et travail sont deux états propriétaires. Le rapport de résultat peut alimenter la vue de responsabilité et un retour d'expérience, mais il ne réécrit pas le DecisionRecord. Le dossier opérationnel garde l'historique des tâches et des effets observés ; une nouvelle connaissance candidate peut être dérivée d'un export daté sans modifier l'état source. Le groupe montre la référence entre les objets et une procédure de réexamen si un écart demande une décision suivante.

## 4. Atelier

Construire deux tâches et un dossier source, avec responsable, échéance indicative et critère terminal. Simuler un rejet, un reçu de réception, une reprise identique et un résultat terminal. Écrire une règle de clôture.

### Exercice 1 — Distinguer cinq objets

Associer entrée de travail, version de procédure, dossier, tâche et échange durable aux catégories documentées dans Orgo.

**Corrigé :** Signal pour l'entrée reconnue, WorkflowVersion pour la version du flux, Case pour le regroupement de travail, Task pour la tâche et IntegrationOperation pour l'interaction opérationnelle suivie. Les détails du modèle ne sont pas définis par ce simple exercice ; les contrats exacts restent à vérifier.

### Exercice 2 — Assigner un critère terminal

Une tâche fictive « préparer le rapport » reçoit une confirmation du responsable. Quel critère supplémentaire exiger?

**Corrigé :** définir le rapport attendu, la version et les critères de revue ou acceptation appropriés. La disponibilité de la personne ou la réception de la demande ne constitue pas la preuve que le rapport est prêt. Documenter les observations de résultat et leur source.

### Exercice 3 — Comparer acceptation et réussite

Un message est accepté, mais aucune conséquence n'est constatée. Quel état documenter?

**Corrigé :** réception acceptée, résultat non confirmé. Conserver l'attente, le blocage éventuel ou la vérification à effectuer selon les règles. Ne pas déclarer la réussite par défaut et ne pas relancer une action susceptible de créer un doublon sans contrôler le mécanisme de reprise.

### Exercice 4 — Simuler un rejeu identique

Le même contenu portant la même clé fictive est présenté deux fois. Quel résultat logique le test cherche-t-il à établir?

**Corrigé :** une seule conséquence métier logique. Les traces peuvent contenir plusieurs événements de transport, mais elles doivent être reliées à la même opération si les conditions d'idempotence sont réunies. Ce résultat attendu ne constitue pas un test exécuté sur Orgo.

### Exercice 5 — Traiter un rejeu divergent

La clé précédente porte ensuite un contenu différent. Comment éviter une modification silencieuse?

**Corrigé :** reconnaître le conflit au lieu de remplacer la demande. Conserver les contenus, la provenance et l'état connu ; adresser la divergence au propriétaire. Une nouvelle intention autorisée exige une décision explicite sous les règles applicables.

### Exercice 6 — Identifier les propriétaires

Une tâche Orgo dépend d'une décision civique et d'une source de connaissance. Peut-il modifier les trois états?

**Corrigé :** Orgo possède son travail ; Konnaxion/eThikos possède la décision civique dans ce périmètre ; Kristal conserve son état épistémique. Les interactions passent par des contrats adoptés et les états distants restent sous leur propriétaire. Un accès à une référence ne confère pas droit de modification.

### Exercice 7 — Qualifier une preuve de compilation

Un Working Exchange a été produit alors que sa reconnaissance finale reste en attente. Est-il automatiquement interdit selon le modèle décrit dans R-091 ?

**Corrigé :** non, la compilation peut être distincte de validation et reconnaissance selon la politique applicable. Une production ou une activation peut exiger des conditions supplémentaires. Vérifier la transition et la politique exactes ; ne pas convertir une compilation en reconnaissance.

### Exercice 8 — Relier deux versions

Le flux de travail change alors qu'un dossier est ouvert. Que tracer?

**Corrigé :** version liée au dossier, modification apportée, règles de continuité et décision éventuelle de migration. Ne pas déclarer le dossier conforme à la nouvelle version sans examen. Les anciens états doivent rester lisibles.

### Exercice 9 — Décrire un retour d'impact

Une tâche est terminée et un résultat attendu est observé. Quelle matière retourner à l'autorité civique?

**Corrigé :** référence à la décision source, résultat constaté, restrictions, état terminal et traces nécessaires via la voie d'intégration applicable. Ne pas exposer des informations non autorisées ni demander de modifier directement les tables du propriétaire civique.

### Exercice 10 — Examiner le statut d'une intégration

R-091 indique qu'un pont générique est documenté et qu'aucune connexion Daat n'est active au 12 décembre 2026 selon le statut déclaré. Peut-on annoncer un adaptateur natif qualifié?

**Corrigé :** non. Distinguer compatibilité d'architecture, présence documentée d'un pont et preuve de qualification native. Daat n'est pas un passage obligatoire pour tous les échanges internes. Tout déploiement demanderait une vérification actualisée.

## 5. Traces

Table des demandes et reçus, identifiants fictifs, état du dossier à chaque étape, preuve attendue, conflit injecté et motif de réconciliation.

## 6. Délibération

L’urgence pousse à marquer « terminé » dès que le message est accepté. Quels effets pourraient être invisibilisés et quel état intermédiaire serait plus précis ?

### Évaluation formative 1 — Carte des états

Tracer une procédure à deux tâches et un dossier fictif, avec version, entrée, responsable, état et preuve de résultat. **Réponse indicative :** chaque tâche possède un état et un critère ; le dossier relie le travail et la décision source sans la réécrire. **Rétroaction :** supprimer une colonne fusionnant acceptation et clôture ; conserver les observations manquantes comme inconnues.

### Évaluation formative 2 — Tester deux reprises

Jouer le rejeu identique puis divergent d'une demande. **Corrigé :** première répétition attendue sans effet supplémentaire ; deuxième contenu différent traité comme conflit, sans écrasement. **Critères :** pertinence des identifiants synthétiques, état du propriétaire, conservation des traces, distinction entre résultat attendu et preuve de logiciel réel. Le jeu ne certifie aucun adaptateur.

### Évaluation formative 3 — Examiner un dossier terminal

Le responsable déclare une tâche terminée, mais le résultat externe n'est pas confirmé. **Réponse attendue :** préciser chaque statut, la condition de vérification, la responsabilité du receveur et le retour au dossier. **Rétroaction :** une réussite terminale ne peut pas être inférée d'une réponse d'acceptation ni d'un Build Record isolé. La clôture doit expliquer l'issue constatée ou le blocage.

## 7. Livrable

Fiche de dossier, deux fiches de tâche, journal d’interaction et rapport final avec motif de clôture ou non-clôture.

### Projet d’application — Mini-registre opérationnel sur papier

Imaginer la production d'une fiche d'atelier. Définir une décision ou intention source fictive, une version de flux, trois tâches et un dossier. Définir rôles, conditions, critères terminaux, statuts de réception et de résultat. Préparer une carte des propriétaires, un plan de transmission et retour d'impact. Simuler réception, interruption, reprise identique, collision de contenu, constat final ou blocage terminal. Le journal relie demandes, opérations et conséquences sans modifier un état de domaine distant. Ajouter un exemple de nouvelle version de procédure et expliquer le traitement du dossier antérieur. Aucun accès SQL ni exécution sur une infrastructure n'est demandé.

**Grille formative proposée sur 20 :** modèle/instance et responsabilités (4) ; traçabilité d'interaction et propriétaires (4) ; traitement du rejeu et conflits (4) ; critères de clôture et résultat (4) ; limitation, réconciliation et archive (4). 4 = cohérent et vérifiable en simulation, 2 = partiel, 0 = absent ou faux ; 1 et 3 selon justification. Les pondérations du registre demeurent distinctes.

## 8. Révision

Vérifier responsabilité, preuve terminale, reprise sans duplication et séparation entre état de travail, autorisation externe et connaissance produite.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Dossier confondu avec ses preuves

Un collectif fictif finalise une décision autorisant un guide. Un dossier reçu dans Orgo utilise la version 1 de procédure. La rédaction est confirmée, la revue reste ouverte ; le système externe accepte une demande mais l'effet ne peut être constaté. Deux messages de même clé sont présentés, d'abord identiques puis divergents. L'équipe propose d'écraser la décision civique et de marquer le guide réalisé.

**Questions :** 1. distinguer les objets et leurs propriétaires (4) ; 2. qualifier l'acceptation et la clôture (4) ; 3. traiter les deux rejeux (4) ; 4. expliquer le retour d'impact et la trace de provenance (4) ; 5. décrire un traitement de la version de procédure et des preuves sans généraliser les résultats (4).

**Corrigé :** 1. DecisionRecord civique détenu par Konnaxion/eThikos, dossier, tâches et opérations Orgo, état externe détenu par son propriétaire ; 2. rédaction accomplie selon preuve, revue ouverte, acceptation ne démontrant pas le résultat, pas de succès global ; 3. une conséquence pour rejeu identique, conflit pour contenu divergent, sans écrasement ; 4. impact par contrat adopté, référence source, état terminal et observation, aucun transfert de base ; 5. version 1 conservée et migration éventuelle explicite, preuves distinctes des états actifs, pas de qualification inférée. R-091 est daté du 12 décembre 2026 ; R-087 documente la frontière d'architecture.

**Grille proposée :** quatre points par question sur exactitude, distinction, justification et limites. Aucun système réel n'est connecté.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA209.

## 9. Archive

Archiver la décision source fictive, journal, reçus et le tableau des effets ; dater la référence de l’architecture Orgo utilisée.

### Références reliées à la matrice éditoriale

- **R-091 — Orgo, système opérationnel.** Distinguer dossiers, tâches et états. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components-Orgo.md`.
- **R-092 — Artefacts d’intégration opérationnelle.** Séparer état de travail et connaissance. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Artifacts-Operational.md`.
- **R-087 — Décision d’architecture sur la finalisation civique.** Situer l’origine de l’intention autorisée. Décision documentée, à distinguer de son déploiement. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/90-reference/adr/adr-0007-konnaxion-ethikos-decision-authority.md`.

### Points ouverts avant publication

Jeu d’exemples de dossier, tâche, escalade et clôture.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
