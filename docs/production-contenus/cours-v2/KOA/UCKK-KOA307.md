# UCKK-KOA307 — Mimic vs Annex : intégration sans contamination

> **Statut :** matière pédagogique V2 approfondie, proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Étudier la stratégie d’intégration des outils externes : imiter quand l’intégration contamine, annexer quand le composant reste isolable.

Un écosystème peut répondre à un besoin couvert par un système externe soit en développant une fonctionnalité propre, soit en maintenant le système externe et en créant une relation explicite avec celui-ci. Les deux positions, désignées ici par Mimic et Annex, permettent d’examiner la maîtrise des fonctions, la séparation des autorités et les conséquences d’une future rupture de relation.

**Objectifs du registre :**

- distinguer mimic et annex.
- évaluer un outil externe.
- préserver le cœur.
- concevoir une intégration propre.

## 2. Concepts

**Mimic** : dans notre grille pédagogique, reproduction d’un besoin fonctionnel dans un périmètre propre, sans copier les éléments propriétaires. **Annex** : recours à un service externe clairement délimité par une intégration. **Adaptateur** : médiateur entre deux interfaces identifiées. **Autorité unique** : un seul domaine est propriétaire de l’état et de ses transitions. **Idempotence** : propriété qu’une répétition reconnue de la même intention n’en multiplie pas les effets.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Répondre au besoin sans reproduire le système entier

Lorsqu’un groupe désire retrouver une fonction particulière d’un outil extérieur, il doit commencer par décrire son besoin et non par dresser un inventaire des écrans de cet outil. Une réalisation propre peut avoir du sens si elle supprime une dépendance disproportionnée et si l’équipe a les compétences pour en garantir le maintien. Elle comporte cependant le coût des exceptions, de l’accessibilité, des migrations et de l’évolution des règles. La grille Mimic ou Annex n’est pas un contrat technique : elle sert ici à expliciter la décision.

Les mots Mimic et Annex forment ici la grille pédagogique du registre : reproduire une capacité sous une autorité propre lorsqu'une dépendance contaminerait le cœur, ou annexer un service lorsque ses responsabilités demeurent isolables. R-109 ne définit pas nécessairement ces noms comme les classes d'une interface ; il prescrit des modes d'intégration explicites, propriétaires et références de source, contrats ou adaptateurs et profils adoptés le cas échéant. Établir d'abord le résultat recherché, la compétence requise et les contraintes. Une fonctionnalité similaire peut être obtenue par une lecture, par un export ou par un service indépendant sans réimplémenter tout l'outil. Inversement, la copie d'un écran ne démontre ni une équivalence fonctionnelle ni un transfert de droits. Le choix Mimic engage la responsabilité et les coûts de maintenance de la nouvelle capacité ; Annex engage la qualité et la réversibilité du contrat. Ne pas présumer des permissions d'utilisation ou de reproduction de composants externes.

### Leçon 2 — Intégrer en maintenant un propriétaire par état

La proposition documentée d’intégration des systèmes externes distingue les commandes adressées au propriétaire, les consultations des représentations de lecture, les événements relatifs à un fait engagé et les artefacts versionnés ou immuables dont la provenance est explicite. Ces distinctions permettent de définir un adaptateur sans instaurer une base partagée où tous peuvent écrire. Si une opération concerne un état détenu par un autre domaine, le système demande au propriétaire de prendre position ; il ne modifie pas cet état par un autre accès. Les contrats et profils adoptés doivent être identifiés, ainsi que les résultats terminaux et la réconciliation des effets.

R-036 exige un propriétaire logique pour chaque état faisant autorité et interdit les écritures directes d'un système dans les données opérationnelles d'un autre. Le document distingue également statut d'artefact, reconnaissance, présentation, état d'exécution et permission d'agir. R-109 présente des entrées séparées : demande adressée au propriétaire, lecture sans transfert d'autorité, événement déjà engagé par l'émetteur, artefact référencé et effet externe durable qui exige rapprochement terminal des états. Les noms d'opérations exactes et la présence d'un profil doivent être vérifiés pour toute réalisation ; les exemples d'atelier utilisent des messages conceptuels. Une même donnée peut être lue depuis plusieurs systèmes, mais son état de référence et la capacité de le modifier ne doivent pas apparaître indistinctement partagés. L'intégration d'une vue consommatrice est différente de l'adoption d'une autorité métier. Définir les flux et les réponses sans inventer de contrat déployé.

### Leçon 3 — Anticiper la rupture plutôt que masquer la dépendance

L’intégration peut faciliter une expérience de travail tout en créant une dépendance de fait : perdre le service externe risque alors de dégrader une fonction centrale. Avant de choisir, on étudie la portée du droit de révocation, les effets passés à traiter, la portabilité des données et la possibilité d’un fonctionnement de remplacement. Lorsque la communication souffre de répétitions, les intentions doivent être reconnues sans répéter les effets durables. Une intégration réussie se juge donc par sa séparation des responsabilités et sa capacité de sortie, et non par l’illusion que les systèmes ne font qu’un.

R-105 distingue réversibilité, révocation, portabilité et sortie effective. Une annexe peut sembler facile à détacher alors que les données, l'identité ou la réputation ne sont pas réellement transférables. Un choix Mimic peut également créer une dépendance envers son propre outil si le remplacement est impossible et la maintenance inaccessible. Pour les deux variantes, définir une épreuve de sortie : quelles fonctions restent disponibles, quels artefacts autorisés sont récupérables, qui conserve les décisions et les traces, comment les utilisateurs reprennent les usages et quel coût subsiste ? La rupture du contrat d'intégration peut interrompre une liaison sans justifier une mutation non autorisée chez le partenaire. Le scénario de retrait comporte un effet déjà engagé, une demande en attente et un résultat référencé ; décrire ce qui sera conservé et qui le réexamine. Une indépendance uniquement formelle ne suffit pas à préserver la maîtrise du cœur.

### Leçon 4 — Trier les échanges selon le sens de l'autorité

Pour décider de la stratégie, classer chaque échange avant de dessiner un connecteur. Une demande de changement indique une intention et attend une décision du propriétaire destinataire. Une lecture produit une vue de son état sous une politique prévue. Un événement décrit un fait déjà engagé chez un émetteur et ne doit pas être interprété comme une demande d'écriture. Un artefact versionné contient ou référence du contenu avec identité et provenance, dont le statut demeure explicite. Cette distinction pédagogique reprend les entrées sûres dans R-109 et les principes R-036.

Dans une simulation, une application de cours souhaite présenter les disponibilités d'un service indépendant. L'affichage peut être réalisé avec une vue annexée sous contrat de lecture. Si un apprenant propose une autre date, sa proposition doit être adressée au propriétaire du calendrier ; le cours ne modifie pas directement son état. Le répondant peut refuser la demande ou l'accepter pour traitement, sans que l'acceptation soit un succès terminal. Définir pour chaque échange qui parle, qui décide, quel effet est attendu et comment le résultat est confirmé. Une réimplémentation propre de la fonction de calendrier répondrait à un besoin différent, avec une nouvelle responsabilité explicite. Les exemples du cours ne décrivent aucun point d'accès informatique réel.

### Leçon 5 — Préserver les frontières même lorsque des composants coopèrent

R-109 précise, au 12 décembre 2026 selon la déclaration opérateur, que Daat est la frontière d'interopérabilité externe et qu'aucune connexion Daat n'est alors active. Les échanges internes peuvent employer des contrats adoptés et Interaction Kernel lorsqu'applicable, sans route uniforme obligatoire par Daat. Le document conserve certains parcours historiques de la v6 comme références et non comme connexions déployées. Cette précision évite une erreur fréquente : une carte d'architecture n'est pas un inventaire des liaisons effectivement en service.

La documentation R-109 distingue aussi les échanges directionnels avec UCKK et une projection consommatrice reconstruisible sur état Kristal fixé. Elle rappelle que les données du campus demeurent propriété d'UCKK et que la projection ne devient pas canon épistémique. Ces éléments offrent des exemples concrets d'intégration sans transfert d'autorité. Pour l'atelier, représenter source, destination et état adopté ; noter où le résultat est matérialisé sans devenir un état modifiable de référence. Éprouver un événement de duplication et un retrait du partenaire : une demande répétée de même identité et contenu ne produit pas deux conséquences, une identité réutilisée avec contenu différent demande un traitement de conflit selon les contrats applicables. Ne pas inventer ici une implémentation ou un mécanisme de répétition déployé.

### Leçon 6 — Comparer coût complet, autonomie et maintien du savoir

Mimic et Annex ne s'opposent pas comme bonne et mauvaise solutions en toutes circonstances. Une capacité native peut accroître la maîtrise du cycle de vie mais demande expertise, validation, entretien et compatibilité ; une annexe peut accélérer une réalisation si son contrat et sa sortie sont réellement assurés. Construire un tableau de comparaison comportant charge initiale, entretien, propriétaires, effets de remplacement, données nécessaires, dépendances d'identité et risque de perte d'usage. Ajouter une condition de révision : quelles preuves feraient changer la décision ?

Une organisation fictive estime une solution Mimic à 40 unités de conception et 20 d'entretien par période, une annexe à 15 d'intégration et 24 de service. Sur trois périodes entièrement inventées, la première vaut 100 et la seconde 87 avant coûts supplémentaires. L'écart ne suffit pas à choisir : qualité comparée, dépendances, formation et coût de sortie doivent être examinés. Si l'annexe n'exporte pas une preuve essentielle, l'alternative économique apparente ne garantit pas l'autonomie. R-105 invite à distinguer la possibilité formelle de départ et la reprise effective. La décision documente une option de retrait, les états conservés, les conditions d'acceptation et les preuves encore requises. On ne substitue pas un calcul synthétique à une décision d'architecture réelle.

### Étude de cas 1 — Analyse du scénario initial

Une organisation fictive veut accéder, depuis son espace d’apprentissage, à des horaires maintenus par un service indépendant. Une adaptation simple publie une représentation de consultation et indique la provenance, tandis que les changements d’horaire restent soumis au service détenteur de la référence. Une réalisation Mimic produirait plutôt une capacité d’horaire propre si cela répond à un besoin de maîtrise et justifie d’assumer le coût de maintenance. Dans aucun cas une base modifiée directement par les deux domaines ne doit apparaître comme deux sources concurrentes.

**Analyse :** la proposition de consultation relève d'une annexe isolable si la vue est contractualisée ; une imitation de capacité aurait son état propre. Il faut distinguer besoin d'information et droit de changer un horaire. Ajouter un cas de réception d'une vue ancienne et un cas de refus de modification. Aucun partage direct de base n'est justifié.

### Étude de cas 2 — Une annexe qui se transforme en autorité cachée

Un portail fictif reçoit une liste d'objets validés et la reproduit pour faciliter la recherche. Pour gagner du temps, l'équipe laisse les modérateurs changer le statut directement dans la copie. Deux groupes publient des informations divergentes, chacun prétendant posséder le bon état.

**Analyse :** la projection est transformée en seconde autorité sans décision explicite. R-036 distingue présentation et autorité ; R-109 demande des contrats et propriétaires séparés. Restaurer une vue en lecture, orienter la proposition de mutation vers le propriétaire et conserver les divergences comme éléments à examiner. Une capacité de remplacement indépendante pourrait être étudiée, mais elle n'absorbe pas silencieusement les décisions de l'autre domaine. Tester la réémission d'une lecture et un refus de changement. Ne pas effacer les traces de divergence.

### Étude de cas 3 — L'annexe disparaît après une demande acceptée

Une association fictive utilise un service externe pour recevoir des contributions. Le partenaire confirme la réception d'une demande, puis la liaison devient indisponible. Un opérateur local la présente comme terminée et l'envoie une seconde fois. Les échanges ne disposent pas d'état terminal visible.

**Analyse :** réception ou acceptation ne vaut pas succès. Prévoir identité logique, empreinte de contenu, réponse terminale ou état à réconcilier selon le contrat ; un nouvel envoi identique ne doit pas créer un nouvel effet. L'incertitude est visible pour le propriétaire du dossier. Examiner la sortie effective : les artefacts et traces autorisés sont-ils restituables, les personnes peuvent-elles reprendre l'activité et le propriétaire maintient-il sa compétence ? La simulation prépare une procédure de reprise mais ne cherche pas à accéder au service réel.

## 4. Atelier

Choisissez un besoin fictif, par exemple créer un rendez-vous, rechercher un document ou distribuer une notification. Remplissez deux colonnes Mimic et Annex, en indiquant coût, contrôle, maintenance, droits sur les données, caractère remplaçable et impact d’une panne. Pour l’option d’intégration, dessinez les échanges : commande, lecture, événement ou artefact. Simulez une double transmission et l’indisponibilité du partenaire.

### Exercice 1 — Besoin ou outil

Une équipe veut « intégrer l'agenda ». Reformuler le besoin.

**Corrigé :** préciser si elle doit consulter un horaire, proposer une modification ou administrer un calendrier propre, sous contraintes de version, accès et responsabilité. La stratégie découle de la fonction, pas du nom de l'outil.

### Exercice 2 — Annex ou Mimic

Un partenaire offre une vue documentée sans modifier les données chez le consommateur. Quelle stratégie examiner ?

**Corrigé :** Annex est candidate si l'isolement du service, les responsabilités et la sortie sont établis. Une décision finale exige critères et conditions.

### Exercice 3 — Propriétaire

Une vue affiche un statut mais permet sa modification directe dans deux bases. Quel risque ?

**Corrigé :** deux autorités concurrentes, incohérence et absence de preuve de l'état. Définir le propriétaire et adresser les mutations à son interface adoptée.

### Exercice 4 — Demande, événement, lecture

Classer « propose la date X », « date changée » et « retourne l'horaire ».

**Corrigé :** intention de commande, événement de fait engagé, lecture de projection. Les effets et propriétaires diffèrent.

### Exercice 5 — Architecture et déploiement

Une route historique v6 apparaît dans un document. Peut-on déclarer cette liaison active ?

**Corrigé :** non. R-109 indique la séparation du parcours historique et des connexions réellement adoptées. Vérifier versions et preuve de déploiement avant affirmation.

### Exercice 6 — Rejeu

Une demande synthétique est renvoyée avec même identifiant et contenu. Quel résultat attendu ?

**Corrigé :** pas de seconde conséquence métier ; retrouver la décision existante ou réconcilier selon le contrat applicable. L'exercice n'implémente pas un service réel.

### Exercice 7 — Conflit

La même identité logique est utilisée avec une modification de contenu. Que documenter ?

**Corrigé :** un conflit, pas une répétition identique. Bloquer l'hypothèse de succès et transmettre à l'autorité selon la politique.

### Exercice 8 — Coût en trois périodes

Mimic demande 30 unités et 10 par période ; Annex 12 et 14 par période. Comparer.

**Corrigé :** 60 contre 54 sur trois périodes, périmètre fictif. Ajouter formation, qualité, dépendances, compatibilité et sortie avant tout choix.

### Exercice 9 — Exit

Les fichiers de sortie sont lisibles mais perdent les preuves de décision. Quel constat ?

**Corrigé :** portabilité partielle ; l'activité effective n'est pas automatiquement récupérable. Vérifier chemins autorisés d'export, preuves et reconnaissance.

### Exercice 10 — Autorité locale

Une annexe de présentation est activée dans un espace. Cela confère-t-il la publication au composant affiché ?

**Corrigé :** non. L'activation de présentation ne transfère ni autorité de l'application, ni autorité du contenu, ni permission de publication, selon R-036 et R-109.

## 5. Traces

Déposez la comparaison, les responsabilités, les messages simulés, les identifiants et les états de réconciliation. Indiquez précisément les frontières qui n’ont pas été franchies et les hypothèses sur les droits à vérifier.

## 6. Délibération

Quels bénéfices immédiats justifient que l’on accepte une dépendance à long terme ? À quelles conditions une intégration pourrait-elle être jugée contraire à l’autonomie d’une communauté ?

### Évaluation formative 1 — Classer les échanges

Un outil externe reçoit une proposition, retourne un statut et émet un résultat. **Réponse indicative :** distinguer intention, lecture, événement, confirmation terminale. Rétroaction : si les échanges sont tous écrits comme mutations directes, rétablir les propriétaires et les réponses. Critères : type, autorité, contrat.

### Évaluation formative 2 — Matrice de stratégie

Un organisme a besoin d'un catalogue consultable, disponible aussi hors réseau. **Corrigé :** comparer annexe avec vue autorisée et capacité native redevable de son état ; examiner compatibilité, mise à jour, droits, coût et continuité. Critères : besoin réel, contours, sortie. Aucune préférence automatique.

### Évaluation formative 3 — Retrait d'une annexe

Le partenaire est indisponible alors qu'une demande a été acceptée. **Réponse attendue :** identifier le résultat non terminal, ne pas dupliquer l'effet, préserver journal et déterminer la reprise autorisée. Rétroaction : ajouter les conditions de migration des objets et permissions. Critères : réversibilité, reconnaissance des inconnues, absence de contournement.

## 7. Livrable

Note de choix argumentée, carte des responsabilités et contrat d’intégration conceptuel d’une page comportant une procédure de révocation et de sortie. Le contrat est pédagogique, non une attestation de compatibilité réelle.

### Projet d’application — Décider d'une intégration propre

Prendre un service fictif d'inventaire, d'horaire ou de catalogue. Définir besoin, propriétaires, quatre types d'échanges, stratégie Mimic et stratégie Annex, coûts synthétiques comparables et matrice de risques. Dessiner la frontière de confiance et la procédure de refus, rejouabilité, conflit et retrait. Jouer un scénario d'annexe disponible, un retour non terminal, une disparition et une reprise ; présenter résultats attendus et limites. Choisir une variante conditionnelle et expliciter les preuves requises pour décider réellement. Aucun accès à un système externe ni reproduction d'interface propriétaire.

**Grille pédagogique proposée sur 20 :** besoin et stratégies (4), propriété et échanges (4), coût/risques (4), réversibilité et essais (4), décisions, provenance et limites (4). 4 = complet et éprouvé en simulation ; 2 = partiel ; 0 = absent ou contradiction ; 1 et 3 = états intermédiaires justifiés. Les modalités officielles demeurent inchangées.

## 8. Révision

Vérifiez que chaque état a un propriétaire, que les effets répétés ne sont pas dupliqués dans le scénario et que l’option choisie demeure envisageable après la disparition du partenaire.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Intégrer sans créer une autorité concurrente

Une plateforme pédagogique fictive désire consulter, puis modifier, les horaires d'un service indépendant. Un ancien parcours décrit une liaison externe comme prévue ; aucune qualification actuelle n'est établie. Une demande acceptée est retransmise pendant une coupure et la copie locale se présente comme état de référence. Mimic est estimé à 70 unités, Annex à 55 plus 20 de migration.

**Questions :** 1. reformuler besoin et option (4) ; 2. attribuer propriétaires et types d'échanges (4) ; 3. traiter la duplication et l'état non terminal (4) ; 4. comparer coûts et sortie (4) ; 5. qualifier la liaison historique et concevoir un essai (4).

**Corrigé :** 1. consultation et modification sont distinctes ; comparer lecture annexe et capacité propre ; 2. source indépendante propriétaire de son état, consultation projetée, demande à l'autorité ; 3. résultat à réconcilier, identité logique stable, aucun double effet, conflit si contenu diverge ; 4. 70 contre 75 dans le scénario, vérifier coûts, qualité, preuves et reprise ; 5. référence historique, pas preuve d'activation ; simulation avec cas accepté, refusé, rejoué, interrompu.

**Grille proposée :** quatre points par question pour exactitude, distinction, justification et limites. Le barème d'activité ne modifie pas l'évaluation du registre.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA307.

## 9. Archive

Conservez la grille de décision et les versions des sources. Marquez les mécanismes d’intégration proposés comme soumis aux profils et contrats réellement adoptés ; l’exercice ne décrète pas la prise en charge d’un service externe précis.

### Références reliées à la matrice éditoriale

- **R-109 — Intégration des systèmes externes.** Examiner les contrats et effets externes. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Integration-External-systems.md`.
- **R-036 — Principes et invariants de kOA.** Éviter les écritures directes et transferts de responsabilité. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Principles-and-invariants.md`.
- **R-105 — Révocabilité, réversibilité et portabilité.** Évaluer la réversibilité du choix. Reconstruction analytique du corpus ; propositions à discuter. Référence : `projets/power-dynamics-31578de7/documents/constitution/revocability-exit-portability.md`.

### Points ouverts avant publication

Critères de décision propres aux deux stratégies et cas comparatifs.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
