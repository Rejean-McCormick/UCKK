# UCKK-KOA202 — SemantiK Architect : architecture du sens

> **Statut :** matière pédagogique approfondie V2, proposition à valider. Cours avec atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Concevoir des structures sémantiques cohérentes pour organiser les concepts, relations, règles et contraintes de sens.

Une langue, une ontologie et un jugement institutionnel ne remplissent pas les mêmes fonctions. Architecturer le sens signifie rendre les relations intelligibles, évaluer les ambiguïtés et rendre discutables les choix de classification.

**Objectifs du registre :**

- définir une ontologie légère.
- cartographier des relations.
- gérer l’ambiguïté.
- relier sens et gouvernance.

## 2. Concepts

**Ontologie légère** : modèle explicite d’entités, catégories et relations utiles dans un domaine limité. **Ambiguïté** : coexistence de plusieurs interprétations plausibles. **Condition de domaine** : périmètre dans lequel une relation a un sens. **Choix classificatoire** : décision d’utiliser une catégorie, qui peut produire des effets pratiques.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Construire une ontologie pour une tâche

Le modèle de R-069 expose le besoin de préciser les significations avant de structurer l’information. Une bonne ontologie légère ne prétend pas définir toute réalité, elle aide des personnes à accomplir une tâche. Dans un parcours de formation, les catégories « inscrit », « présent », « travail rendu » et « apprentissage démontré » distinguent quatre événements. Les relations gardent leur sens local : avoir rendu un devoir n’équivaut pas à avoir démontré une compétence. On définit chaque catégorie avec au moins un exemple et un contre-exemple.

R-069 décrit une couche de clarification du sens, non un contrat de réalisation linguistique. Une ontologie légère doit répondre aux besoins du mandat : quelles distinctions seront utilisées dans le processus et par qui ? Construire un tableau des notions, relations, types d’objets et conditions de leur usage. Définir chaque notion avec un exemple et un contre-exemple permet d’éviter qu’un ordre de préférence, un rôle ou une propriété d’objet soient confondus. Une taxonomie de ressources décrit par exemple comment trouver les supports ; elle ne garantit pas qu’ils valident leur contenu. Une relation sémantique explicite indique si elle est équivalence, spécialisation, association ou hypothèse. Les concepts liés par la même étiquette peuvent rester séparés. L'orientation de R-069 vise à conserver les distinctions locales et les ambiguïtés visibles en amont de toute validation, sans produire par elle-même un canon.

### Leçon 2 — Le pouvoir de catégoriser

R-078 aborde les effets des classifications et interprétations dans les systèmes SemantiK et SenTient. Classer « demande urgente » sous « demande obligatoire » peut modifier les décisions sans que l’utilisateur ait jamais accepté cette équivalence. Une architecture responsable identifie l’origine d’une catégorie, les cas qu’elle doit couvrir et qui peut la réviser. Les doutes peuvent être représentés en conservant plusieurs interprétations plutôt qu’en imposant une équivalence fondée sur la seule proximité des mots.

R-078, reconstruction analytique v6.0, met en avant la souveraineté sémantique : des catégories devenues obligatoires ou opaques créent un pouvoir constitutif. Le modèle peut déterminer ce qu’un formulaire permet d’exprimer, ce qu’une recherche retrouve et ce qu’une consultation peut compter. Les classifications doivent donc être versionnées, traçables et révisables avec des alternatives significatives lorsque nécessaire. Dans un scénario fictif, un terme de compétence désigne une expérience démontrée dans un cours, mais une agence le réutilise comme droit de pratiquer une profession. La relation entre ces catégories demande une décision située ; elle ne doit pas être importée comme une équivalence. Une bonne ontologie ne promet pas de supprimer toutes les ambiguïtés : elle identifie les divergences de sens qui influencent la tâche et conserve les questions ouvertes, notamment lorsque le vocabulaire d’un groupe diffère de celui d’une institution.

### Leçon 3 — Langage, identité et gouvernance

SemantiK Architect figure dans la documentation comme responsabilité de planification et de réalisation linguistique. Cette responsabilité ne lui confère ni autorité civique ni propriété des assertions. Le projet v11 (R-070) sépare identifiants d’entité et libellés, ce qui aide à comparer des réalisations différentes sans fusionner les identités. Il faut donc tracer trois actes : représenter un sens, proposer une manière de l’exprimer et admettre une assertion. Aucun succès grammatical ne prouve à lui seul l’exactitude ou l’autorisation du sens exprimé.

Dans le brouillon R-070, l’identité canonique opaque KQ/KP est séparée des dictionnaires, alias et correspondances externes. Les ressources lexicales et couches revues disposent d’une provenance et d’une portée propre ; elles ne constituent pas un second graphe canonique. Les assertions et sources ont aussi leurs rôles structurels distincts KA et KS. La réalisation linguistique peut varier avec la langue, le contexte d’usage ou une forme préférée, mais ne doit pas fabriquer une équivalence d’identité. Une traduction réussie selon la grammaire ne prouve pas l’exactitude du contenu exprimé. R-078 situe SemantiK Architect dans l’architecture des notions et SenTient dans la réconciliation de propositions ambiguës ; il s’agit d’une reconstruction analytique, pas d'une preuve de disponibilité. L’exercice sépare donc définitions, proposition d’interprétation, choix lexical, phrase rendue et décision de validation, sans instancier de moteur ou de contrat linguistique imaginaire.
Le dictionnaire lexical, le catalogue des dictionnaires et les ressources externes documentés dans R-070 appartiennent à des couches distinctes du registre d’identités. En simulation, inscrire deux définitions de « responsable », accompagnées de leurs contextes et de leurs sources. Vérifier ensuite qu’une modification de libellé n’entraîne aucune modification des identités utilisées dans les relations. Une autre identité dans un autre espace de noms doit rester distincte même lorsque son identifiant visible a les mêmes caractères. Le test échoue si le rendu identique rend les deux identités indiscernables pour l’examen ; il passe si les désaccords restent examinables séparément.

### Leçon 4 — Traiter la polysémie comme une question explicite

Le langage naturel ne possède pas une correspondance unique entre mot, concept et intention. Une expression comme « accès autorisé » peut porter sur une ressource publique, une consultation privée ou une décision de diffusion. Avant de définir une relation, préciser le domaine et le contexte d’usage. Une occurrence en archive indique une formulation située ; elle peut aider à construire un dictionnaire sans devenir une vérité générale. Les participants annotent les mots et repèrent les alternatives, notamment lorsqu’une expression change de sens entre administrations et groupes d’usage. Une question sans réponse n’est pas résolue par un nom intuitif.

Construire une fiche d’ambiguïté : passage exact fictif, deux sens candidats, conditions qui les départagent, conséquences d’une mauvaise lecture, source de la définition locale et décision de revue. Tester le tableau sur « retenu » : retenu pour examen n’est pas retenu définitivement. Si les documents ne précisent pas l’étape, afficher les deux interprétations. La méthode répond au besoin de R-069 de préparer le sens en conservant contexte et conflits. L’ontologie peut aider un utilisateur à clarifier sa demande, mais la sélection d’un terme n’est pas une décision institutionnelle ; conserver le mandat et l'autorité dans une colonne dédiée.

### Leçon 5 — Préserver le sens d’une formulation à l’autre

Une proposition structurée peut être exprimée avec différentes phrases. La réalisation linguistique correcte doit conserver le sujet, la relation, les valeurs, les conditions, la négation et le contexte temporel. L’exercice pédagogique ne suppose aucun moteur linguistique déployé ; il compare deux rendus préparés à la main. Pour une proposition « le dossier peut être soumis si les trois pièces sont reçues », un rendu « le dossier est accepté » échoue car il transforme possibilité conditionnelle en décision. L’intitulé d’une interface ou la beauté de la phrase ne dit rien sur la validité de ce changement.

Construire un test de conservation du sens. Le participant représente une relation avec des identifiants fictifs et une définition, propose une phrase à partir de cette représentation, puis un pair reconstitue les éléments qu’il comprend. Comparer les conditions et valeurs, identifier les omissions et réviser. La séparation du graphe et dictionnaire illustrée par R-070 permet d’améliorer les libellés sans fusionner les identités. Une correspondance convaincante ne suffit pas si l'expression a perdu une réserve. Les résultats de cet atelier ne constituent ni une validation de grammaire ni un test de compatibilité de SemantiK Architect.

### Leçon 6 — Gouverner la révision d’une ontologie

Une définition locale peut convenir à une procédure et devenir inadéquate lorsque le contexte change. Pour la réviser, préciser la question, les anciennes limites et les cas qui justifient une nouvelle notion. Tester des requêtes ou classements fictifs avec les versions antérieure et proposée. Identifier les conséquences pour les personnes dont la situation était représentée autrement ; consulter les responsables compétents. Documenter le statut de la proposition, la décision et la date. Une ancienne assertion garde la référence à son contexte et à sa définition d’origine jusqu’à une interprétation explicite. Une seule catégorie technique utilisée partout pourrait simplifier les écrans tout en masquant des différences importantes.

L’objectif n'est pas d'imposer une ontologie exhaustive. Prévoir des correspondances limitées entre vocabulaires et une voie de contestation, y compris un cas où aucun rapprochement acceptable n'existe. R-078 souligne le contrôle local lorsque pertinent et des transformations traçables. R-070 préserve les versions historiques et demande des résolutions explicites avant migration d’identités. Sur papier, conserver la version précédente, proposer un changement argumenté et examiner un contre-exemple. La sélection d'une ontologie prudente ne crée aucun droit de reconnaissance ni décision opérationnelle.

### Étude de cas 1 — Analyse du scénario initial

Une administration fictive utilise le mot « admissible » pour dire qu’un dossier contient les pièces requises. Une équipe de sélection l’utilise pour dire que le dossier est retenu. En distinguant les deux notions, l’ontologie permet de publier des étapes lisibles sans annoncer une sélection prématurée.

**Analyse.** Les deux usages d’« admissible » répondent à des questions différentes : dossier complet et décision de sélection. Créer deux concepts, documenter leurs critères et prévoir une lecture explicite du statut. Le rendu est corrigé sans inventer la décision.

### Étude de cas 2 — Catégories imposées par un formulaire

Un service fictif ne permet aux participants que deux réponses : « qualifié » ou « non qualifié ». Plusieurs souhaitent indiquer une compétence attestée dans une portée limitée, en attente d’une seconde évaluation. L’interface transforme leur contribution en absence générale de qualification et transmet cette catégorie à une recherche.

**Analyse.** La structure du formulaire crée un effet constitutif : une nuance ne peut plus être exprimée. R-078 invite à rendre les catégories révisables et traçables. Proposer statut partiel, périmètre, conditions et possibilité de signaler une ambiguïté ; le propriétaire de la validation décide de son propre état. Le groupe examine les effets sur recherche et représentation, sans annoncer une injustice démontrée chez un service réel.

### Étude de cas 3 — L’expression change une condition

Deux rédacteurs fictifs présentent une même proposition, l’un écrit que la transmission est possible lorsque l’autorisation est accordée, l’autre écrit que la transmission sera réalisée. La recherche ne retient que la deuxième phrase car elle est plus courte.

**Analyse.** La nouvelle formulation efface la condition et transforme le mode de possibilité en prévision. Conserver la représentation, le rôle de chaque acteur et les deux formulations comparées. Tester la reconstitution de la proposition avec un pair ; corriger le rendu et conserver la réserve. R-070 distingue libellé et identité. Le test manuel ne prouve pas une capacité opérationnelle d’analyse ou de traduction.

## 4. Atelier

Modéliser « dossier », « demande », « admissibilité documentaire », « décision de sélection », « recours ». Définir trois relations permises et une relation interdite ; proposer une procédure de correction d’une catégorie ambiguë.

### Exercice 1 — Objet de l’ontologie

Quelles notions définir pour étudier le suivi d’un cours ?

**Corrigé :** inscription, présence, travail remis, compétence démontrée et état de décision, avec conditions d’application. Leur relation n’est pas une équivalence automatique.

### Exercice 2 — Relation de spécialisation

Proposer une définition de « dossier complet » et un contre-exemple.

**Corrigé :** ensemble de pièces répondant à une liste locale de critères ; un dossier éligible mais sans pièce nécessaire est un contre-exemple. Le statut ne dit pas sélection.

### Exercice 3 — Homonymes

Un service indique « retenu ». Formuler deux sens.

**Corrigé :** retenu pour examen et retenu définitivement. Rechercher contexte, preuve et autorité ; préserver l’alternative si la précision manque.

### Exercice 4 — Négation

Réviser l’énoncé « le dossier peut être publié » lorsque la représentation dit « ne peut pas être publié ».

**Corrigé :** rétablir la négation, vérifier le prédicat et sa portée ; ne pas modifier la décision source depuis la formulation.

### Exercice 5 — Identité

Pourquoi changer la langue du libellé ne doit-il pas changer l’identité de la notion ?

**Corrigé :** dans R-070 graphe et dictionnaire sont distincts ; maintenir l’identité et la portée, sauf décision explicite de redéfinition.

### Exercice 6 — Correspondance

Un concept local et un identifiant externe ont des nombres égaux. Peut-on déclarer une équivalence ?

**Corrigé :** non. Examiner la portée du namespace, l’évidence et la décision. Le même chiffre ou la traduction seule ne suffit pas.

### Exercice 7 — Rendu

Une phrase grammaticalement acceptable signifie-t-elle nécessairement la bonne proposition ?

**Corrigé :** non. Comparer sujet, relation, valeur, polarité, modalités et contexte, et chercher les éléments perdus. Le test est conceptuel.

### Exercice 8 — Contre-pouvoir

Une catégorie devient obligatoire dans un formulaire fictif. Quel examen proposer ?

**Corrigé :** versions, responsable, alternatives, recours et conséquences observables d’une classification. Une restriction n’établit pas automatiquement une domination.

### Exercice 9 — Périmètre

Une preuve de compétence dans un cours devient droit d’exercice partout. Quelle confusion ?

**Corrigé :** reconnaissance locale et habilitation externe confondues. Définir les deux notions et rechercher une décision distincte, sans promesse d’équivalence.

### Exercice 10 — Révision

Modifier une définition pour inclure un cas nouveau. Que conserver ?

**Corrigé :** ancienne définition/version, nouvelle proposition, exemple, validation éventuelle, portée et effets. Garder les références historiques et tracer les migrations justifiées.

## 5. Traces

Définitions initiales et révisions, exemples positifs et négatifs, désaccords et éventuels effets sur les utilisateurs.

## 6. Délibération

Une équipe veut un seul vocabulaire pour toutes les organisations. À quelles conditions les équivalences entre vocabulaires peuvent-elles être testées sans supprimer une distinction locale essentielle ?

### Évaluation formative 1 — Fiche de sens

Construire la fiche d’un terme ambigu avec deux définitions et leurs conséquences. **Réponse attendue :** passages, alternatives, preuves et conditions de départage. Rétroaction : un libellé préféré ne confirme pas la notion. Critères : distinction des sens, contexte et question ouverte.

### Évaluation formative 2 — Comparaison de rendus

Restituer deux phrases à partir d’une proposition conditionnelle. **Corrigé :** vérifier que les deux conservent acteur, relation, valeur, condition et modalité. Marquer la formulation qui ajoute une affirmation comme erronée. Critères : conservation, précision, correction, limite du test.

### Évaluation formative 3 — Demande de modification

Proposer une catégorie nouvelle pour un formulaire fictif. **Réponse attendue :** justification, cas inclus/exclus, effets sur recherche, équivalences non établies et procédure de décision versionnée. Critères : portée, alternatives, révision et limite opérationnelle.

## 7. Livrable

Carte d’ontologie légère, glossaire et fiche de contestation d’une catégorie indiquant quelle décision elle pourrait influencer.

### Projet d’application — Ontologie située et glossaire comparé

Choisir un processus pédagogique imaginaire. Définir dix notions, six relations et deux glossaires locaux, cinq assertions fictives dont une négative et une conditionnelle. Créer quatre fiches d’ambiguïté, deux rendus pour chaque proposition à comparer par reconstitution, une définition contestée et une version révisée après contre-exemple. Présenter propriétaires, limitations du modèle et mécanisme de revue.

**Grille proposée sur 20 :** définitions et portée (4), relations et ambiguïtés (4), conservation du sens (4), révision et contestabilité (4), preuve et limites (4). 4 = complet et testable sur papier ; 2 = partiel ; 0 = absent ou contradiction ; 1 et 3 = intermédiaires motivés. Aucune capacité de moteur ni identité canonique réelle n’est démontrée.

## 8. Révision

Vérifier que les concepts ne sont pas de simples mots interchangeables, que la relation interdite est justifiée, et que le traitement du sens ne confère pas d'autorité sur l'état.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Le glossaire gouverne par défaut

Dans un campus fictif, le mot « admissible » apparaît dans deux dossiers : un dossier a les pièces requises, un autre est retenu par le jury. Une traduction unique fusionne les deux ; l’interface indique ensuite que toute personne au dossier complet est retenue et peut publier.

**Questions :** 1. définir les concepts en contexte (4) ; 2. proposer relations et identités séparées (4) ; 3. comparer assertion et rendu (4) ; 4. identifier le pouvoir constitutif de la confusion (4) ; 5. définir une révision traçable (4).

**Corrigé indicatif :** 1. complétude et sélection selon critères distincts ; 2. identités fictives contextualisées, relation non d’équivalence ; 3. compléter ne prouve ni retenir ni publier, la phrase est fautive ; 4. classification impacte l’accès sans mandat, examen requis ; 5. ancienne version, nouvelle définition, contre-exemple, vérification et décision locale. Attribuer un point par identification, distinction, justification et limite. Les barèmes sont proposés à validation.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA202.

## 9. Archive

Archiver l’ontologie fictive et les variantes non retenues. Identifier la version de spécification de référence sans inventer de nouveaux identifiants canoniques.

### Références reliées à la matrice éditoriale

- **R-078 — SemantiK Architect et SenTient.** Relier catégories, contextes et pouvoir sémantique. Reconstruction analytique du corpus ; propositions à discuter. Référence : `projets/power-dynamics-31578de7/documents/koa/semantik-sentient.md`.
- **R-069 — Sémantique et sens.** Structurer concepts et relations. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/02_semantics_meaning.md`.
- **R-070 — Spécification d’identité sémantique v11, projet de version 4.** Séparer identité et vocabulaire dans le projet v11. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v11/01-core-spec/kristal-v11-core-spec.md`.

### Points ouverts avant publication

Ontologie légère et cas d’ambiguïté avec correction.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
