# UCKK-KOA399 — Projet intégrateur : déployer un mini-écosystème kOA

> **Statut :** matière pédagogique V2 approfondie, proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Concevoir et documenter un mini-écosystème kOA complet : connaissance, choix, action, mémoire, audit, résilience et gouvernance.

Ce projet intégrateur demande de mobiliser l’ensemble des distinctions acquises en construisant sur papier un mini-écosystème qui fait coopérer connaissance, décision, organisation du travail et apprentissage. Les ateliers sont des prototypes de raisonnement et de coordination ; un déploiement technique réel nécessiterait notamment des contrats à jour, des systèmes disponibles, leurs responsables et des essais indépendants.

**Objectifs du registre :**

- déployer un prototype conceptuel.
- relier les couches kOA.
- documenter les risques.
- présenter un système opérable.

## 2. Concepts

**Démonstrateur** : réalisation limitée permettant d’éprouver des hypothèses. **Conformité** : correspondance vérifiée à un contrat et aux conditions d’une opération. **Admission** : acceptation d’une intention dans un contexte spécifié ; elle ne se confond pas avec la réussite terminale. **Portefeuille** : ensemble sélectionné de productions et de traces justifiant les apprentissages. **Critère de réception** : propriété observable permettant de déclarer une exigence satisfaite dans le périmètre de l’exercice.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Construire un problème et ses responsabilités

Un projet intégrateur débute par un besoin concret, par exemple l’amélioration d’un partage de matériel. L’équipe distingue la formulation d’un problème, les assertions de connaissance à vérifier, la décision de traiter ce problème, les tâches d’exécution et les preuves à conserver. En utilisant les fonctions différenciées de l’architecture kOA, on attribue chaque état et changement à un domaine compétent. Le projet ne sera pas évalué au nombre de composants mentionnés, mais à la possibilité de suivre un cas sans confondre les autorités.

La carte R-064 distingue plusieurs responsabilités. EncyKlopedia acquiert et documente des preuves ; Kristal tient un registre sémantique, distingue validation et reconnaissance, et n'est pas la source d'acquisition. Konnaxion porte les états civiques et les décisions qui lui appartiennent ; Orgo tient ses tâches et processus de travail. UCKK organise ses états pédagogiques et leurs projections, sans devenir pour autant l'autorité civique ou canonique. Le démonstrateur représente ces différences par des fiches de couleurs distinctes sur une table. Une fiche qui contient une référence n'autorise pas son détenteur à changer l'état propriétaire. On précise sur chaque fiche qui peut demander une modification, qui décide de l'admettre et quel enregistrement démontre sa réalisation.

### Leçon 2 — Vérifier les frontières et les effets

Un échange peut être techniquement reçu sans que l’intention demandée soit admissible ou que son effet soit déjà réalisé. Le guide de conformité étudié insiste sur les profils et schémas explicites, l’autorisation et l’idempotence : une même clé de répétition associée à une même intention peut permettre une remise de résultat reconnue ; son association à une intention divergente doit révéler un conflit. Une relance de message ne doit pas dupliquer un effet durable. Le démonstrateur distingue donc admission, réalisation et échec, au moyen d’essais positifs et négatifs ; il ne s’auto-déclare pas conforme à un service réel.

R-094 fournit des critères pour éprouver les frontières : cohérence des profils et des schémas, admission selon l'autorité, répétition d'une clé et d'une empreinte d'intention, traitement d'un conflit et maintien d'un effet unique lors d'une relance. Nous représentons une demande par une petite enveloppe en papier, portant des identifiants fictifs et une intention lisible. Une deuxième enveloppe à intention identique doit conduire au même effet connu plutôt qu'à un nouveau travail. Une troisième, de même clé mais avec une intention différente, fait constater un conflit. La mécanique illustre le guide sans implémenter de protocole. Le test note l'état du propriétaire avant et après chaque scénario et distingue le résultat attendu du résultat joué.

### Leçon 3 — Apprendre des essais et conserver la mémoire

Le projet doit rester intelligible après son exécution. On associe au besoin initial des critères de réception, on enregistre les résultats vérifiables de chaque scénario, puis on interprète les divergences dans un post-mortem. Le portefeuille peut réunir les schémas, argumentaires, essais, traces des décisions, réponses aux incidents et versions révisées. Le document de travail Orphée consacré à l’évaluation, aux portefeuilles et aux microcertifications inspire cette organisation ; il ne délivre pas à lui seul une certification. Une preuve est pertinente lorsqu’elle permet de constater la compétence exercée et ses limites.

Le rapport d'essais est utile lorsqu'il permet de refaire les observations en changeant de personnes. On attribue à chaque essai une référence, un état initial et un critère de réception. Si le dénouement du jeu de rôle ne correspond pas à l'attente, le responsable consigne la divergence avant de proposer une révision. R-113 met au premier plan la production, la procédure, les traces et la réflexion du participant, plutôt que la seule présence à une activité. On organise ainsi un dossier de preuves qui permet d'expliquer pourquoi chaque résultat soutient un apprentissage déterminé. Une réussite collective ne prouve pas que toutes les personnes ont exercé les mêmes compétences. Les éléments individuels restent distincts ; l'exercice n'attribue aucune microcertification réelle ni reconnaissance accréditée.

### Leçon 4 — Mettre en scène la composition et la souveraineté

La carte d'ensemble publiée dans R-064 associe le domaine de composition kOA-Linux à l'assemblage des fonctions ; l'activation et les transitions privilégiées sont distinguées dans l'architecture. Le runtime de Kristal vérifie les conditions de compatibilité et d'activation, tandis que l'agent du nœud intervient dans des transitions privilégiées étroitement délimitées. Koali Spaces relève de la présentation. Ces responsabilités ne se déduisent pas d'un nom. On précise quels états appartiennent à chacun, leurs conditions de modification et les preuves exigibles.

R-094 donne des critères de réception à la composition : propriétaire unique d'une activation, refus de procéder quand une vérification requise échoue, transition atomique et conservation d'un état antérieur valide. La simulation emploie deux cartes de configuration fictives. La première satisfait les conditions écrites ; la seconde présente une vérification manquante. Les participants jouent le refus de la deuxième activation et constatent l'état conservé. Ils n'exécutent aucune commande système. Ce scénario pédagogique ne permet pas de conclure qu'une implantation de kOA-Linux ou qu'un matériel donné satisfait ces conditions.

### Leçon 5 — Rendre vérifiables les faits, propositions et décisions

Les équipes doivent pouvoir distinguer une observation dans l'activité, une assertion proposée, une validation et une reconnaissance. R-094 traite notamment des contrôles de Kristal relatifs aux engagements précis des états et aux politiques de reconnaissance. Il ne suffit pas qu'une représentation soit lisible : l'état est soumis aux conditions prévues pour son traitement et la reconnaissance est un objet distinct. Le guide aborde aussi les représentations de travail et les ensembles destinés à l'exécution ; leur transfert doit préserver les indications relatives à leur statut et à la politique de lecture. On ne leur attribue pas artificiellement une reconnaissance finale.

Dans le mini-écosystème, un relevé indique qu'un objet fictif est endommagé. Un participant évalue la qualité de cet élément de preuve tandis qu'un autre joue la validation selon une règle écrite dans l'exercice. Une décision civique intervient ensuite dans son propre domaine : réparer, reporter ou refuser. Elle cite le fait examiné et explicite sa motivation. Un état d'EncyKlopedia, une reconnaissance de Kristal, un état civique et un enregistrement de tâche sont représentés par des fiches différentes. Si une information manque, le groupe le rapporte sans fabriquer de preuve. Aucun passage entre les fiches n'est réputé automatique.

### Leçon 6 — Soutenir une réception contradictoire et proportionnée

L'intégration n'est pas une démonstration continue où toutes les étapes se déroulent idéalement. Une réception contradictoire demande aux évaluateurs de sélectionner une exigence et d'en rechercher une situation de non-satisfaction. On teste par exemple le renvoi d'une demande après perte d'une réponse, la réception d'une décision par un acteur non compétent, l'interruption de la présentation ou le refus d'une nouvelle configuration. R-094 distingue notamment les identifiants de corrélation, de causalité et de traçage : il s'agit de ne pas confondre le traitement d'un même dossier avec la relation par laquelle un événement conduit à un autre, ou avec le parcours technique d'un échange. Le journal de simulation conserve les liens qui lui sont nécessaires.

Le rapport répond à trois questions : qu'était-il prévu d'éprouver, que s'est-il réellement passé durant l'exercice, qu'est-ce qui reste à éprouver dans un environnement réel autorisé ? Selon R-113, on rattache chaque compétence aux preuves disponibles. Conserver les observations contraires permet aux participants de réviser le projet. Une limite clairement documentée vaut mieux qu'une conformité non établie.

### Étude de cas 1 — Analyse du scénario initial

Une bibliothèque d’objets fictive possède trois éléments et veut créer une tâche de remise en état pour un élément endommagé. Une assertion initiale signale le défaut avec sa preuve ; une délibération évalue la priorité ; une demande de travail est adressée au propriétaire des tâches ; une réparation simulée est enregistrée ; enfin, le dossier pédagogique explique le changement d’état. Une deuxième transmission de la même demande ne crée pas une seconde tâche. La perturbation du domaine de présentation n’efface ni la décision ni la tâche.

**Analyse :** la preuve du défaut, la décision et la tâche ont des propriétaires différents. La présentation aide les utilisateurs à suivre le cas, mais elle ne détient pas pour autant les états de décision et de travail. R-094 prévoit une frontière dans laquelle une décision finalisée de Konnaxion conduit à un effet durable dans Orgo, sans écriture directe dans la base d'un autre domaine. La répétition correcte de la demande facilite la reprise sans créer artificiellement un deuxième effet. Ici cette reprise est jouée ; elle ne démontre pas l'idempotence réelle des composants mentionnés.

### Étude de cas 2 — Un effet annoncé avant sa réalisation

**Situation fictive :** l'instance chargée de décider a jugé qu'un banc doit être remis en état. L'intention de tâche a été admise ; elle n'est pas encore exécutée. La page de présentation indique néanmoins que le banc a été réparé.

**Analyse :** l'erreur concerne la représentation d'une transition qui n'a pas eu lieu. Le fait qu'une intention soit reçue et admissible ne certifie pas sa réalisation terminale. Le propriétaire de la tâche documente l'état observé et l'interface en présente une vue appropriée. La correction de la page ne change pas à elle seule l'état de cette tâche. L'équipe teste une admission suivie d'une attente, puis une réalisation ou un échec explicite.  Elle conserve la source et le moment dans le journal fictif plutôt que de réécrire le passé.

### Étude de cas 3 — Un projet trop convaincant

**Situation fictive :** une équipe termine une soutenance avec un schéma couvrant la quasi-totalité des composants étudiés. Il ne documente qu'un scénario réussi, annoncé « conforme à kOA ». Un autre groupe présente moins de fonctionnalités, mais documente un conflit et un refus d'activation.

**Analyse :** R-094 permet de concevoir des essais de conformité, dont les résultats restent à mesurer dans un environnement approprié. Un diagramme ne remplace pas ces essais. Le portefeuille envisagé par R-113 donne une place aux productions et aux preuves de la méthode, y compris à la révision. On demande à la première équipe de préciser les hypothèses non vérifiées ; on examine avec la seconde la pertinence de ses critères et le traitement du refus. Aucune des deux ne reçoit une qualification technique réelle ni une certification à l'issue de la simulation.

## 4. Atelier

Formez une petite équipe fictive ou travaillez seul en tenant chaque rôle séparément. Écrivez une charte, un jeu de trois données non personnelles, la carte des domaines et le catalogue des opérations. Jouez successivement les sept scénarios suivants : proposition documentée, contestation, décision, exécution, duplication, refus d’une opération non autorisée et perte de connexion. Pour chaque essai, écrivez l’état initial, l’intention, les propriétaires, la décision d’admission, l’état terminal attendu et observé dans la simulation.

### Exercice 1 — Décomposer une demande

Dans une bibliothèque d'objets, on signale un objet abîmé puis on demande sa réparation. Nommez trois états distincts et leurs responsables.

**Corrigé :** un élément de connaissance et sa preuve, une décision civique, une tâche de réparation. Ils relèvent respectivement du domaine de connaissance, de Konnaxion et d'Orgo dans la carte proposée ; Kristal intervient selon son rôle de validation et reconnaissance, distinct de l'acquisition.

### Exercice 2 — Séparer décision et présentation

Une page affiche l'étiquette « approuvé ». Peut-elle devenir l'enregistrement propriétaire de la décision ?

**Corrigé :** non, le fait de présenter une information ne transfère pas la compétence de l'état qu'elle représente. L'étiquette doit référer à la décision vérifiable.

### Exercice 3 — Préparer un test de répétition

Une demande T est admise, mais sa réponse se perd. La même intention est représentée à nouveau avec la même clé et la même empreinte. Quel effet attendez-vous ?

**Corrigé :** un effet durable unique ; le résultat reconnu du traitement doit pouvoir être retrouvé selon le contrat examiné. On teste en comptant les enregistrements de tâches avant et après répétition fictive.

### Exercice 4 — Tester une divergence

La demande répétée conserve la clé de T mais exprime une intention différente. Pourquoi ne faut-il pas la traiter comme une simple relance ?

**Corrigé :** la correspondance entre clé et empreinte d'intention ne tient plus. R-094 décrit ce cas comme un conflit à révéler. L'exercice constate l'incohérence avant tout nouvel effet.

### Exercice 5 — Décrire un état non terminal

Une intention de tâche est admissible, mais un travail simulé reste à faire. Quel état ne faut-il pas lui attribuer ?

**Corrigé :** un succès terminal. Consigner l'admission séparément de l'accomplissement, ou de l'échec constaté. Une information d'étape peut être présentée sans annoncer une réalisation.

### Exercice 6 — Vérifier une reconnaissance

Une fiche de travail valide selon une vérification locale est déclarée reconnue définitivement. Quel contrôle manque ?

**Corrigé :** la validation et la reconnaissance sont distinctes. Le statut doit dépendre de la politique applicable et des preuves requises. On ne peut pas déduire la reconnaissance finale de la seule validité de la représentation.

### Exercice 7 — Refuser une transition de composition

Une carte de configuration fictive ne satisfait pas une vérification obligatoire du scénario. Quel résultat attendre ?

**Corrigé :** une activation refusée et la conservation de l'ancien état valide. L'exercice enregistre le motif et l'état final ; aucune commande ou action sur une machine réelle n'est nécessaire.

### Exercice 8 — Préserver un lien causal

Deux tâches relèvent du même dossier. Qu'est-ce qui démontre qu'une décision donnée a causé l'une d'elles ?

**Corrigé :** un lien de causalité explicite entre la décision et cette tâche. Le seul identifiant commun de dossier établit la corrélation mais pas cette relation particulière.

### Exercice 9 — Qualifier les dépendances d'un composant

Pour ajouter une connexion à un système extérieur, un participant écrit « Daat est prêt, donc le lien existe ». Que faut-il corriger ?

**Corrigé :** R-064 décrit les responsabilités relatives aux correspondances externes de Daat, sans établir l'existence d'une connexion active dans l'état daté décrit. Avant une intégration réelle, confirmer le contrat, les responsables et la disponibilité ; dans l'atelier on peut représenter un lien hypothétique, identifié comme tel.

### Exercice 10 — Constituer une preuve d'apprentissage

Quel élément de portefeuille démontre la compréhension de la répétition d'une demande ?

**Corrigé :** un rapport de scénario reproduisant l'état initial, la première demande, la répétition, le résultat relevé et la justification de l'effet unique. L'apprenant explique ce que ce rapport ne permet pas de conclure sur un service réel.

## 5. Traces

Le portefeuille contient le jeu de données initial versionné, les décisions et justifications, les essais, les livrables, la liste des anomalies et le post-mortem. Les références aux sources portent leur version et leur statut. Distinguez les résultats observés dans le jeu de rôle des résultats nécessaires à un essai logiciel réel.

## 6. Délibération

Organisez une évaluation contradictoire : une personne défend le projet, une autre cherche les confusions d’autorité, les dépendances cachées et les lacunes de preuve. Les objections restant ouvertes accompagnent le dossier.

### Évaluation formative 1 — Relecture de la carte d'autorités

Montrez sur la carte à quelle frontière une décision civique devient une demande de travail et où vérifier son effet.

**Réponse attendue :** la décision propriétaire appartient à Konnaxion ; Orgo reçoit l'intention et tient les états de travail. On examine leurs références et l'enregistrement de l'effet durable, sans recopier arbitrairement les écritures de l'un dans le registre de l'autre.

**Rétroaction :** toute flèche sans motif et sans propriétaire doit être expliquée. La possession d'une vue de l'état ne confère pas son autorité.

### Évaluation formative 2 — Rejouer trois enveloppes

Préparez trois enveloppes factices : une intention initiale, la même intention répétée, puis une intention divergente avec la même clé. Quel tableau remplir ?

**Réponse attendue :** première admission et effet simulé, répétition avec effet connu unique, conflit à la troisième demande sans effet nouveau. Noter le résultat attendu et celui effectivement joué.

**Rétroaction :** si l'effet est compté deux fois, distinguez les traces de réception des enregistrements de tâche avant de reprendre l'essai.

### Évaluation formative 3 — Examiner le portefeuille

Une personne a participé à une équipe qui a réussi un scénario ; aucune contribution individuelle n'est tracée. Quelle décision pédagogique justifier ?

**Réponse attendue :** demander une explication, une trace attribuable ou une reprise distincte permettant de vérifier sa compétence personnelle.

**Rétroaction :** l'évaluation du collectif ne suffit pas à établir une compétence individuelle. Les preuves et les critères doivent rester réexaminables.

## 7. Livrable

Remettez un dossier intégrateur comprenant une architecture lisible, un démonstrateur sur papier, sept rapports d’essai, une analyse de souveraineté et de sécurité, une stratégie de révision et un portefeuille individuel de compétences. Joignez une liste des préconditions restant nécessaires à toute installation réelle.

### Projet d’application — Bibliothèque fictive : réception contradictoire

Construisez le mini-écosystème sur papier. Trois objets fictifs, trois éléments de connaissance et deux demandes de travail suffisent. Répartissez les rôles et écrivez une carte des propriétaires. Produisez un scénario heureux avec décision et tâche, puis des essais de contestation, de répétition, de conflit d'intention, de refus d'admission, d'interruption de présentation et de refus d'activation. Ajoutez une vérification de distinction des statuts de connaissance. Pour chaque essai, fixez l'état initial, le résultat attendu, l'observation effective dans le jeu de rôle et la décision de révision. Aucun essai ne touche un service, un nœud, un secret ou une machine en exploitation.

Remettez la carte des responsabilités, les fiches et références, les rapports d'essai, les anomalies non résolues, le projet de révision et le portefeuille individuel. La liste des préconditions pour aller plus loin distingue les versions de contrat, l'autorisation des responsables, la disponibilité d'un environnement isolé et les critères qui resteraient à éprouver.

**Grille proposée sur 20 :** quatre points par critère : distribution des responsabilités ; parcours nominal ; scénarios contradictoires et continuité ; qualité des traces et du portefeuille ; limites et soutenance. 4 = résultat explicite et vérifiable ; 3 = une lacune mineure ; 2 = résultat partiel ; 1 = affirmation non étayée ; 0 = absent. La grille conserve les pondérations du registre.

## 8. Révision

Demandez à une personne extérieure de reprendre le scénario depuis l’état initial, sans explication orale. Corrigez les ambiguïtés et vérifiez le traitement de la duplication, du refus et de la reprise. Évaluez honnêtement les compétences couvertes et les fonctions non éprouvées.

**Évaluation inscrite au registre :**

- Prototype ou production principale : 40 %.
- Journal de méthode : 20 %.
- Présentation / soutenance : 20 %.
- Révision et archive : 20 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Soutenance d'une architecture opérable dans son périmètre

**Scénario fictif :** une proposition documentée conduit à une décision puis à une tâche. Orgo admet une intention de travail, la réponse se perd, la demande est répétée. La tâche n'est pas encore terminée, mais la présentation affiche « exécuté ». Une modification d'une configuration requise est proposée sans toutes les vérifications. Le dossier pédagogique comporte des observations et une conclusion générale qui déclare le service conforme.

1. Montrez les propriétaires de la décision, de la tâche et de la projection pédagogique.
2. Indiquez le résultat attendu de la relance et d'une troisième demande divergente conservant la même clé.
3. Expliquez l'inexactitude de la présentation et comment la rectifier.
4. Décrivez le résultat attendu de la transition de configuration.
5. Reformulez la conclusion en distinguant apprentissage, critères et conformité réelle.

**Corrigé indicatif :** (1) la décision propriétaire relève de Konnaxion, la tâche d'Orgo, la projection pédagogique d'UCKK ; une projection ne devient pas l'autorité de ses sources. (2) La répétition identique correspond à un effet durable unique ; la divergence doit révéler un conflit sans nouvel effet. (3) L'admission n'est pas un résultat terminal ; rapprocher la vue de l'état attesté par son propriétaire. (4) Refus de transition lorsque manque une vérification requise, conservation de l'état antérieur valide ; relever ce refus dans le scénario, sans opération réelle. (5) Le rapport atteste l'exercice de compétences définies dans une simulation ; les tests du produit et toute reconnaissance formelle restent à établir.

**Grille proposée :** quatre points par réponse : deux pour les distinctions d'architecture, un pour le traitement du cas, un pour les traces ou limites de preuve. Elle ne confère ni qualification logicielle ni certification personnelle et n'altère pas la pondération officielle du prototype, de la méthode, de la soutenance et de l'archive.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA399.

## 9. Archive

Archivez les livrables sous identifiants et versions cohérents. Ce projet documente les apprentissages issus d’un prototype fictif ; il ne revendique ni la disponibilité d’une plateforme, ni sa conformité technique, ni une microcertification accordée.

### Références reliées à la matrice éditoriale

- **R-064 — Composants de l’écosystème et propriétaires des états.** Construire la carte des responsabilités. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components.md`.
- **R-094 — Guide de tests de conformité.** Élaborer des tests de frontières. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/60-guides/testing.md`.
- **R-113 — Évaluation, dossiers de preuves et microcertifications.** Organiser le portefeuille de preuves. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/projet-orphee-walk-straight-6d4a52e5/documents/11_evaluation-portfolios-microcertifications.md`.

### Points ouverts avant publication

Énoncé, jeu de données, critères d’admission, démonstration et grille d’évaluation.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
