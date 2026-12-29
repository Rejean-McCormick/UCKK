# UCKK-AS206 — Systèmes d’exploitation sociotechniques

**Voie :** Architecture sociotechnique. **Version :** V2 — rédaction pédagogique approfondie en français, à relire et valider. **Fiche de référence :** Complète.

Matière pédagogique approfondie en six leçons. Le registre et les ressources documentaires conservent leurs statuts. Les neuf sections suivent le format UCKK. Les leçons et activités proposées ne sont pas une instruction de déploiement ni une validation institutionnelle.

## 1. Orientation

Un ensemble d'outils informatiques peut automatiser des opérations isolées sans pour autant rendre une organisation capable d'agir ensemble de manière responsable. Le concept de système d'exploitation sociotechnique met l'accent sur les conditions de coopération : rôles, règles, protocoles, décisions, ressources, tâches, preuves et capacité de reprendre le travail.

Le mot « système d'exploitation » est utilisé ici comme modèle fonctionnel de coordination collective, non comme affirmation qu'un logiciel remplace les institutions humaines.

**Objectifs du registre :**

- définir un runtime collectif
- concevoir un protocole
- relier gouvernance et workflow
- analyser un système opératoire social

## 2. Concepts

- **Système d'exploitation sociotechnique :** modèle de coordination entre acteurs humains, règles, connaissances et capacités techniques permettant des actions collectives organisées.
- **Protocole :** description partagée des échanges et responsabilités d'une opération.
- **Processus de travail :** séquence ou ensemble organisé de tâches et transitions.
- **Admission :** décision du propriétaire d'accepter une opération dans son contexte.
- **Reçu :** trace de ce qui a été traité ou refusé, distincte d'une promesse.
- **Idempotence :** propriété d'une opération permettant d'éviter qu'une répétition identifiée crée involontairement un résultat supplémentaire.

## 3. Matière canonique

### Leçon 1 — Expliciter les règles et les responsabilités du collectif

Le dispositif sociotechnique doit rendre visible la séparation des fonctions plutôt que renforcer une autorité générale indifférenciée. Une institution éducative établit ses méthodes et objectifs de transmission; une assemblée délibère dans un mandat; une infrastructure facilite des échanges; une archive conserve des traces. La couche conceptuelle de séparation des fonctions [R-065] distingue également mouvement, école, infrastructure, interface narrative, garde-fous et mécanismes de légitimité.

Pour concevoir un protocole, préciser son résultat, son responsable, ses conditions d'entrée, les étapes autorisées, les conséquences attendues et les cas d'arrêt. Lorsqu'une règle doit être modifiée, identifier l'autorité qui en a le mandat. Le statut d'une opération dans un logiciel ne remplace pas une décision humaine qui n'a pas été rendue ou un pouvoir qui n'a pas été attribué.

La couche 00 [R-065], d'orientation non normative, distingue mouvement kOA, UCKK comme cité d'apprentissage, infrastructure numérique, King Klown comme interface narrative, Inquisiteur comme protection éthique et probatoire, assemblées et archives. Cette séparation vise à éviter de concentrer savoir, expression, pouvoir, action et mémoire. Elle ne confère aucun statut officiel. Cartographier chaque fonction et sa limite : transmission n'est pas décision ; récit n'est pas preuve ; outil opérationnel n'est pas institution. [R-034] est une notice externe à vérifier.

### Leçon 2 — Construire un travail suivi plutôt que déclarer des intentions

Une orientation collective peut être abstraite : « rendre les guides plus accessibles ». Pour la rendre opératoire, déterminer quelles tâches contribueront à cet objectif, leurs dépendances, les personnes responsables et les observations nécessaires à l'acceptation. Une tâche peut être en préparation, terminée, refusée ou en attente d'une condition. Ces états doivent correspondre à des événements ou décisions vérifiables, non à des attentes invisibles.

Dans la documentation [R-091], Orgo est décrit comme propriétaire des états du travail qu'il représente, non du contrôle global de tout l'écosystème. Le rapprochement et l'identification des opérations peuvent aider à traiter des confirmations tardives ou des répétitions sans attribuer à l'outil de nouvelles autorités. Une intégration proposée demande à être vérifiée avant toute mise en œuvre.

Orgo [R-091] possède ses objets internes : Signals, WorkflowVersions, Cases, Tasks, IntegrationOperations et l'état de livraison/réessai. Il est un système de travail, pas plan de contrôle global. Konnaxion conserve l'état civique, Kristal les artefacts épistémiques et politiques, kOA-Linux l'activation locale lorsque déployée. Orgo ne reçoit pas un droit d'écriture directe dans une autre base. Transposer en rôles et fiches fictifs : un pont générique documenté ne prouve pas la qualification d'un adaptateur natif.

### Leçon 3 — Mettre à l'épreuve les procédures en situation inhabituelle

Un protocole n'est pas suffisant pour transformer une intention en résultat. Il faut tester plusieurs chemins : traitement normal, donnée manquante, permission insuffisante, erreur ou résultat incertain. Un message réémis après perte de sa confirmation peut produire un doublon si l'action n'est pas reconnue comme déjà traitée. Une solution consiste à identifier les demandes selon des règles explicites, puis à comparer les résultats avant de répéter une opération.

La communauté doit distinguer les opérations automatisables des cas requérant une décision compétente. Lors d'un problème non prévu, documenter l'exception, consulter l'autorité concernée et modifier le protocole si une règle est reconnue inadéquate. La mémoire des exceptions sert à l'amélioration, pas à introduire silencieusement des permissions nouvelles.

[R-091] qualifie la livraison intersystèmes comme au moins une fois avec traitement idempotent et rapprochement. Acceptation n'est pas succès ; même clef et contenus différents constituent conflit. Une tâche traversant des rôles peut être répétée, incertaine ou retardée. En simulation, enregistrer objet, identité, admission, résultat et contexte ; rapprocher sans effet réel. Le périmètre du 12 décembre 2026 ne déclarait aucune connexion Daat active, ce qui ne prouve pas l'état actuel.

### Leçon 4 — Distribuer les fonctions

La métaphore du système d'exploitation sociotechnique ne réduit pas les personnes à des mécanismes. Elle rend intelligibles ressources, règles, responsabilités et passages. [R-065] distingue orientation, apprentissage, infrastructure, accès narratif, protection éthique, légitimité collective et mémoire. Une organisation peut distribuer ces fonctions entre rôles ou structures. Leur cumul doit être explicite et contestable, non une autorité générale.

Construire un tableau : fonction, résultat, propriétaire, décisions autorisées, limites et recours. Une équipe de formation transmet un principe ; l'adopter comme règle demande mandat. Une interface narrative peut intéresser le public sans prouver une affirmation. Un outil opérationnel reçoit un travail autorisé sans déterminer la vérité ni modifier l'instance qui le mandate. Simuler une objection et observer quelle fonction l'examine. La couche 00 reste une orientation, aucune procédure réelle n'est déduite du tableau. Vérifier la possibilité de réexaminer une décision sans exiger l'adhésion au récit ou aux personnes.

Le tableau sert à interroger les limites de chaque fonction et les conditions de transmission, et non à attribuer définitivement les pouvoirs à des acteurs réels.

### Leçon 5 — Transmettre un travail

Une demande doit devenir un objet de travail compréhensible : finalité, description, responsable, conditions, résultat, statut et retour. Orgo [R-091] distingue signaux, versions de processus, dossiers, tâches et opérations d'intégration. Ces noms décrivent une responsabilité documentaire, non un schéma d'importation garanti. Créer des fiches papier de demande, règle, dossier et tâche. Les lier sans supposer qu'une tâche crée une décision.

Lors du passage entre propriétaires, la réception peut être acceptée ou refusée selon l'admission. Un traitement peut suivre. Si la réponse est perdue, rapprocher les traces avant de renvoyer. La livraison au moins une fois et l'idempotence de [R-091] éclairent les doublons. Une même identité et un contenu différent doivent faire apparaître un conflit, non une répétition innocente. Conserver les observations et ne pas inventer de confirmation. Une équipe suivante peut ainsi reprendre un travail sans reconstruire tout son contexte.

Si l'identifiant ne suffit pas à déterminer l'effet déjà produit, suspendre le renvoi et demander une vérification au propriétaire de l'objet concerné.

### Leçon 6 — Éprouver les règles humaines et opérationnelles

Un travail bien enregistré peut être inutile : responsabilités concentrées, objection inaccessible, critères de fin inadéquats ou retard de décision. Définir défaut observable, objectif et comparer deux modèles sous contraintes identiques. Prévoir cas normal, information insuffisante et refus ; conditions de suspension et reprise.

Exemple : une contribution fictive exige revue et décision d'intégration. Le modèle initial attribue les deux au même rôle ; l'alternative permet revue indépendante et conserve la décision à l'instance responsable. Comparer délai, qualité, charge et contestabilité. Une répartition plus complexe peut coûter en coordination : ne pas proclamer amélioration sans essai. Relier le retour aux archives, sans convertir les observations en règles. Le système sociotechnique doit accueillir jugement, désaccord et révision plutôt que réduire l'organisation à un tableau de tâches. Examiner comment corriger l'erreur sans supprimer une protection utile.

Il faut documenter aussi les situations qui ne sont pas représentées dans l'essai et les conditions d'accès à un recours humain lorsque la règle ou son exécution est contestée.

### Étude de cas 1 — Demandes fictives de contribution documentaire

Une école simule un dispositif où les étudiants soumettent une nouvelle fiche de ressource. Le protocole reçoit une proposition, vérifie que les champs nécessaires sont présents et l'attribue à une personne qui examine sa pertinence. Une acceptation académique autorise ensuite un travail de publication selon les règles prévues. L'opérateur de publication ne décide pas lui-même du mérite de la ressource. Si une confirmation se perd, la demande est retrouvée avec son identifiant de travail; elle n'est pas renvoyée automatiquement comme une publication nouvelle. Les décisions et leurs motifs restent associés aux versions.

**Analyse du cas initial :** distinguer proposition, revue, décision, tâche et publication. L'outil opérationnel ne possède pas automatiquement l'autorité éditoriale.

### Étude de cas 2 — Deux demandes, résultat inconnu

Un groupe fictif transmet une demande de vérification. Réception confirmée, résultat inconnu. Une seconde transmission avec même identité et référence différente est préparée.

Selon [R-091], acceptation et succès sont distincts ; même clef et contenu différent sont un conflit. Examiner les traces, vérifier auprès du propriétaire et corriger par voie appropriée. Ne pas exécuter de nouveau une action dont le résultat est inconnu. Aucun accès réel.

### Étude de cas 3 — Narration et décision

Un personnage recommande une modification. Le groupe l'inscrit directement comme tâche, sans mandat. La scène était fictive.

[R-065] distingue narration, preuve, formation et autorité. La proposition ouvre un examen sans constituer décision. Garder statut fictionnel, instance compétente, objections et résultat. Aucun participant n'est contraint par une conclusion narrative. Une tâche éventuelle suit décision adaptée et admission.

## 4. Atelier

Établir le protocole de contribution ci-dessus : le schématiser par quatre états au minimum et préciser leurs transitions, responsables et preuves. Tester la soumission valide, l'information manquante, le refus d'autorisation et la confirmation perdue. Choisir pour chaque cas l'état résultant et l'action de reprise.

### Exercice 1 — Fonctions

Identifier trois rôles de [R-065] à distinguer.

**Corrigé :** apprentissage, infrastructure, assemblée ; ou narration, protection éthique, mémoire. Expliquer une limite de chacun.

### Exercice 2 — Apprentissage

Une formation explique une procédure. Confère-t-elle le droit de l'appliquer partout ?

**Corrigé :** non. Savoir et autorité d'action sont distincts. Vérifier domaine, mandat et règles du propriétaire.

### Exercice 3 — Objets de travail

Distinguer signal, version de processus, dossier et tâche.

**Corrigé :** déclencheur/demande, règle versionnée, contexte de suivi, action attribuée. Ce modèle n'est pas un schéma contractuel.

### Exercice 4 — Propriété

Un outil reçoit une demande sur une fiche externe. Peut-il écrire dans l'état de la source ?

**Corrigé :** non selon [R-091]. Il demande selon contrat ; propriétaire décide de sa transition.

### Exercice 5 — Acceptation

Le destinataire confirme l'admission. Que manque-t-il ?

**Corrigé :** succès, résultat et effets. Conserver états séparés et attendre résultat ou rapprochement.

### Exercice 6 — Idempotence

Deux messages ont même clef, contenu différent. Quel statut ?

**Corrigé :** conflit selon [R-091], non répétition équivalente. Suspendre interprétation automatique et examiner selon procédure.

### Exercice 7 — Daat

Le pont générique documenté prouve-t-il une intégration native ?

**Corrigé :** non. [R-091] indique aucune connexion Daat déclarée active le 12 décembre. Exiger qualification et vérification actualisée.

### Exercice 8 — Fin

Une tâche est complète quand un fichier est produit. Que manque-t-il ?

**Corrigé :** adéquation au besoin, statut de validation, utilisation et objections. La production est un résultat intermédiaire.

### Exercice 9 — Recours

Une décision de classement est contestée. Quelle fonction intervient ?

**Corrigé :** instance compétente de contestation/revue ; outil de suivi conserve la trace sans remplacer l'autorité. Pas d'accusation automatique.

### Exercice 10 — Réviser

Une attente réduite mais davantage de demandes non résolues. Que faire ?

**Corrigé :** examiner les deux mesures, charge, qualité, critères et personnes concernées. Révision réversible sans supprimer une protection sur ce seul constat.

## 5. Traces

Conserver les règles, les formulaires fictifs, les déclarations de rôle, les identifiants de simulation, les résultats observés et les changements proposés. Les tests sont réalisés sur papier ou avec un prototype isolé, non avec des états d'un système réel.

## 6. Délibération

Quelle fonction devrait être séparée des autres dans le protocole? Quelles décisions ne peuvent pas être déléguées au logiciel? Comment prévenir le contrôle arbitraire des transitions sans supprimer les contrôles légitimes? Quelle voie de correction maintiendrait la cohérence du travail en cas de problème?

### Évaluation formative 1 — Fonctions

Tracer carte récit, formation, autorité, travail et mémoire. **Corrigé :** finalité, limites de rôles, liens sous mandat et recours. Rétroaction : corriger flèche supposant une autorité générale. Critères : distinction, contestabilité.

### Évaluation formative 2 — Travail et résultat

Reconstituer signal, admission, résultat manquant. **Réponse attendue :** objet, rôle, état, incertitude et rapprochement. Critères : acceptation/succès distincts, propriétaire, aucun contournement.

### Évaluation formative 3 — Conflit

Même identité avec contenu différent. **Corrigé :** identifier conflit, comparer versions, déclarer inconnue, traiter modification sous mandat. Critères : traces, non-duplication et responsabilité.

## 7. Livrable

Un modèle de protocole, une carte des autorités, un tableau des états, quatre scénarios d'essai et une fiche d'amélioration issue de la simulation.

### Projet d’application — Processus collaboratif gouverné

Concevoir un atelier fictif : carte des fonctions, demande, règle versionnée, dossier, tâches, critères d'admission, états et résultat, recours, mémoire. Simuler absence de responsable, objection et conflit de demandes. Comparer deux organisations et proposer révision. Identifier l'inspiration [R-065] et [R-091] et les éléments techniques non qualifiés. Aucun accès réel.

**Grille proposée sur 20 :** fonctions (4), objets/rôles (4), contrat/admission (4), événements et objections (4), mémoire/limites (4). 4 = documenté et éprouvé, 2 = partiel, 0 = absent/contradictoire, 1 et 3 = intermédiaires motivés.

## 8. Révision

**Évaluation prévue au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Critères formatifs : précision des rôles et états, lisibilité des transitions, traitement des cas inhabituels, distinction entre état affiché et résultat constaté, preuve de reprise.

### Évaluation finale — Organisation qui fusionne ses pouvoirs

Un scénario transforme une scène pédagogique en ordre, attribue à l'outil la modification d'une source externe, annonce succès sur simple admission. Une autre demande réemploie la même clef avec un objet différent.

Questions : 1. distinguer trois fonctions (4) ; 2. qualifier proposition narrative (4) ; 3. préciser frontières/admission (4) ; 4. traiter états et conflit (4) ; 5. proposer recours, mémoire et révision (4).

**Corrigé :** 1. récit/formation, décision, travail avec limites ; 2. proposition à discuter, non mandat ; 3. propriétaire décide de sa transition ; 4. admission ≠ succès, conflit à examiner, résultat inconnu ; 5. instance compétente, traces, essai et révision.

**Grille proposée :** quatre points par question pour exactitude, distinction, justification et limites. Pondérations officielles préservées.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-AS206.

## 9. Archive

Archiver la version du protocole, les preuves de simulation et les propositions de modification. Une fiche de travail pédagogique ne définit pas des permissions ni des configurations techniques en production.

### Ressources documentaires et provenance

Références existantes de la matrice éditoriale. Une notice n’est pas une lecture intégrale. Les leçons sont une adaptation pédagogique originale en français, non une traduction officielle. Avant diffusion, vérifier les versions, le statut et les permissions des ressources.

- **[R-034] Systèmes d’exploitation sociotechniques : rendre l’intelligence collective opérationnelle.** https://medium.com/@boatbuilder610/sociotechnical-operating-systems-when-collective-intelligence-becomes-executable-d5d116a177e3
  - Statut : Notice vérifiée ; texte original en anglais à traduire et valider avant diffusion. Titre français de travail.
  - Apport : Poser la notion de système sociotechnique opérable
- **[R-065] Séparation des fonctions du mouvement et de ses outils.** `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/00_separation_of_functions.md`
  - Statut : Document d’orientation, non normatif
  - Apport : Séparer les fonctions institutionnelles
- **[R-091] Orgo, système opérationnel.** `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components-Orgo.md`
  - Statut : Description technique à dater et vérifier avant mise en pratique
  - Apport : Donner un exemple de gestion du travail
