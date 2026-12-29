# UCKK-KOA105 — IA comme outil d’analyse, jamais comme autorité finale

> **Statut :** matière pédagogique approfondie V2, proposition à valider. Cours avec atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Encadrer l’usage de l’IA dans les systèmes kOA : assistance, extraction, synthèse, critique, mais non autorité cachée.

Un modèle d’intelligence artificielle peut accélérer la recherche, la reformulation et la comparaison. Un risque apparaît quand la recommandation du modèle devient le résultat officiel par défaut, même si celui qui la reçoit ne peut ni en examiner la justification ni la refuser.

**Objectifs du registre :**

- identifier les risques d’IA.
- préserver la traçabilité.
- maintenir un jugement humain.
- définir des limites d’usage.

## 2. Concepts

**Suggestion** : résultat proposé sans pouvoir décisionnel. **Validation** : examen sous des critères identifiables. **Actionnabilité** : aptitude représentée à permettre une action dans un contexte. **Autorité d’exécution** : permission d’effectuer effectivement la transition. **Souveraineté cachée** : délégation de fait, différente d’une délégation déclarée.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Assister sans remplacer le jugement

R-072 présente l’usage de l’IA comme moyen au service d’une construction plus large. On peut partir d'un texte, demander de repérer ses affirmations, puis contrôler les passages proposés. Le résultat plausible d’une génération n’est pas une preuve que le passage existe. Le texte source, sa date et les extraits justifiant chaque proposition doivent rester consultables. Le travail de validation repose sur des conditions connues, pas sur une impression de confiance. On distingue donc gain de temps, qualité des propositions et exactitude des résultats contrôlés.

Le titre recensé en R-072 nous situe dans la réflexion sur la construction aidée par l’IA ; seul l’enregistrement bibliographique est fourni ici, pas une lecture complète ni une traduction autorisée. Une méthode pédagogique simple consiste à donner un petit corpus de déclarations synthétiques, à demander une analyse structurée et à contrôler chaque proposition contre sa source. Conserver la question, les extraits autorisés, la version de la méthode employée, les hypothèses et les corrections. Tout résultat doit pouvoir être contesté sur des critères compréhensibles indépendamment de l’outil. Si l'analyse produit un nombre qui ne figure pas dans le matériau, le qualifier comme calcul expliqué ou hypothèse non établie. L'apprenant doit savoir s'arrêter face à une source absente, non remplir l’absence par plausibilité. Le test porte sur des sorties fictives ; il n’exige pas de compte ou de connexion à un fournisseur réel.

### Leçon 2 — Observer les délégations effectives

Le cas analytique R-073 décrit un risque de souveraineté cachée : des suggestions deviennent pratiquement souveraines si elles sont adoptées automatiquement, si les paramètres ou règles déterminantes ne peuvent pas être examinés, ou si aucun mode alternatif n’existe. Pour diagnostiquer cela, on demande ce qui se passe quand l’outil se trompe, cesse de fonctionner ou propose une option refusée par un participant. Un contrôle humain purement formel ne résout pas ces difficultés. Une procédure de révision doit prévoir le temps, les informations et les recours nécessaires à un examen réel.

R-073, reconstruction analytique v6.0, présente la souveraineté cachée comme un risque organisationnel : un modèle officiellement consultatif peut devenir pratiquement souverain si ses recommandations sont automatiquement suivies, impossibles à examiner, ou s’il n’existe ni recours gouverné ni solution de remplacement. Une procédure dite humaine peut conserver exactement ce défaut lorsque le lecteur n’a pas le temps ou les éléments nécessaires pour comprendre le résultat. Demander quels acteurs définissent le mandat, qui voit la source, qui peut réfuter la conclusion et qui reste responsable en cas d’erreur. Un taux d’accord important ne démontre pas une évaluation indépendante si les corrections sont découragées. L’observation de ces signaux ouvre une étude des conditions de travail ; elle ne prouve pas que toute IA ou tout fournisseur exerce une domination. La simulation construit des alternatives transparentes et une possibilité de désaccord.

### Leçon 3 — Classifier une action ne l’autorise pas

R-074, dans le contexte de Kristal v6, distingue la représentation d’une action éventuellement automatisable de l’autorité permettant son exécution. On peut donc décrire qu’un calcul est reproductible, ou que l’examen humain n’est nécessaire que dans certains cas, sans conférer de droit de modifier un autre système. Pour un usage local, le responsable décide des actions admissibles et des conditions d’arrêt. Les résultats contradictoires, les informations absentes et les instructions ambiguës doivent déclencher une demande de précision plutôt qu’un scénario artificiellement complet.

R-074 énumère, pour Kristal v6, des modes d’actionnabilité typiques : `automatic`, `human_review`, `human_decision`, `manual`, `prohibited`, `insufficient_information`, `not_applicable`. Ce sont des possibilités de représentation versionnée, pas des permissions que le cours attribue. L’invariant sépare ce qui peut être tenté sans jugement humain et l’autorité réelle de muter le système destinataire. Une règle de calcul déterministe peut être disponible alors que le mandat est absent ; l’opération doit alors être rejetée ou rester en attente, même si le calcul est excellent. Pour examiner une sortie générée, demander s'il s'agit d'une suggestion, d'une observation, d'une interprétation ou d'une règle formellement validée. Les exceptions et changements de politique doivent rester examinables par les responsables compétents ; ne pas faire apprendre silencieusement une règle à partir de l’approbation d’un exemple isolé.

### Leçon 4 — Définir le mandat exact de l’assistance

Une demande d’analyse n'est pas une permission d'exécuter. On peut charger un outil de comparer deux textes ou de produire un résumé destiné à une relecture. L’entrée doit être autorisée pour cet usage, le résultat attendu circonscrit et les critères d’évaluation définis avant la production. Déterminer si l’outil peut seulement proposer, si un humain doit vérifier les extraits et qui est compétent pour décider. Éviter de demander à l’outil de mettre en ligne une décision pour le simple motif qu’il a produit un texte convaincant.

Dans une simulation, une équipe cherche à extraire des propositions d’un compte rendu. Elle fixe trois catégories : déclaré dans la source, déduit avec raisonnement visible, hypothèse à examiner. Une sortie « la salle est réservée » n’appartient pas à la première catégorie lorsque la source indique seulement une demande de réservation. La relecture identifie chaque passage, corrige le statut et marque les informations absentes. Si les documents nécessaires ne peuvent pas être vus par la personne responsable, le dispositif ne permet pas une validation. Le mandat prescrit une absence de mutation réelle : les propositions sont des fiches, non des instructions envoyées à un système.

### Leçon 5 — Comparer précision, coût et capacité de recours

Le gain de temps est un indicateur, pas le seul critère de l'utilité. Pour comparer assistance et lecture humaine directe, conserver les mêmes documents de test et les mêmes questions. Relever propositions examinées, passages effectivement retrouvés, erreurs de modalité ou de négation, éléments qui demandent une investigation et coût de la relecture. Dans un groupe fictif, un système génère douze formulations dont neuf sont correctement rattachées aux passages ; trois sont révisées ou non établies. Le taux de rattachement initial est de neuf sur douze pour ce jeu, pas un taux de fiabilité universel. La procédure peut même considérer que l'absence de propositions dans des passages pertinents est une erreur distincte.

Si un exercice renvoie seulement un score global, conserver le détail des erreurs : une information absente inventée diffère d’une reformulation imprécise. Déterminer les conditions qui déclenchent une vérification renforcée, une révision ou un arrêt. Le choix d’une méthode alternative ne dépend ni du prestige d’un fournisseur ni de l’adhésion majoritaire à une réponse. L’audit s’intéresse à la possibilité effective de comprendre, refaire et contester la conclusion.

### Leçon 6 — Relier décision, action et retour sans apprentissage silencieux

R-074 représente une chaîne : état de connaissance, action éventuellement admissible, orchestration par contrat, admission chez le propriétaire, mutation locale et observation ou reçu. Le jugement épistémique demeure distinct de la responsabilité opérationnelle. Si une règle est finalement proposée à l’automatisation, elle demande une preuve et une décision compatibles avec les conditions où elle s’appliquera. Une relecture humaine n’autorise pas une règle générale au-delà de son mandat. Une exception doit être représentée comme exception ou hypothèse à étudier, non transformée en politique permanente par accumulation de cas.

Prenons une tâche fictive de classement pédagogique. L'outil propose la catégorie d’un document ; un examinateur vérifie le contexte, accepte ou refuse la proposition et motive le choix. Ce résultat peut devenir un exemple documenté pour une future règle de classification. Avant de généraliser, tester les contre-exemples, qualifier les catégories et examiner les effets sur des lecteurs. Le rôle de l’extracteur reste consultatif tant que les conditions de généralisation ne sont pas acceptées par le propriétaire. Le dossier contient les décisions et corrections, sans données personnelles ni accès à un dispositif actif.

### Étude de cas 1 — Analyse du scénario initial

Une note fictive dit : « Les documents sont prêts ; la salle n’est pas réservée ; le groupe souhaite se réunir mardi. » Une synthèse automatique propose : « Réunion confirmée mardi. » Les participants identifient la substitution d’un souhait à une confirmation. Ils corrigent le résumé, ajoutent la preuve de réservation à obtenir et interdisent tout envoi public tant qu’elle manque.

**Analyse.** La synthèse invente un état de confirmation. Revenir à la source et préserver le souhait ainsi que l'information absente. Un humain peut décider de demander une réservation ; il ne doit pas annoncer un résultat que le compte rendu ne démontre pas. L'exercice n'utilise aucune messagerie réelle.

### Étude de cas 2 — Un contrôle purement formel

Un centre fictif examine vingt propositions en cinq minutes. Chaque recommandation doit être confirmée par un lecteur, mais la source permettant de justifier chaque recommandation n'est pas jointe. La direction déduit de l’accord des lecteurs une validation humaine indépendante et demande un élargissement automatique de la politique.

**Analyse.** Le contrôle est potentiellement formel, car les informations et le temps de vérification sont insuffisants. R-073 propose d’interroger cette dépendance, pas de présumer une intention d’emprise. Réduire le volume du test, joindre les extraits et critères, rendre l’objection possible et examiner quelques erreurs distinctes. Le taux de confirmation ne suffit pas à établir la qualité de jugement. Une règle nouvelle exige sa propre validation.

### Étude de cas 3 — Recommandation automatique et mandat absent

Un artefact fictif représente un calcul de total comme automatisable. Le groupe demande ensuite de modifier le dossier d’une organisation externe en invoquant cette classification. Aucune autorisation locale ni contrat de mutation n’a été établi dans le scénario.

**Analyse.** Le calcul peut être réalisé sur un jeu de données synthétique, mais la mutation ne peut être déduite de l’actionnabilité. R-074 place l’admission chez le propriétaire. Consigner calcul, statut, mandat manquant et prochaine décision à soumettre. Comparer une voie manuelle autorisée ; aucune écriture inter-système n’est effectuée.

## 4. Atelier

Extraire à la main les assertions de cette note. Comparer avec la synthèse fictive ; distinguer assertion exprimée, erreur de modalité et proposition. Écrire une règle d’arrêt applicable à un outil qui rencontre une date souhaitée mais non confirmée.

### Exercice 1 — Source ou proposition

Une synthèse introduit une date absente du texte. Quel statut attribuer ?

**Corrigé :** information non établie, à examiner avec une preuve. Ne pas la présenter comme déclarée par la source.

### Exercice 2 — Négation

La source dit « le dossier n’est pas complet » et l’outil écrit « dossier complet ». Comment corriger ?

**Corrigé :** rétablir la négation, relier le passage et consigner l’erreur ; ne pas déduire de suite d’action avant une vérification.

### Exercice 3 — Mandat

Distinguer comparer deux propositions et approuver l’une d’entre elles.

**Corrigé :** comparaison = analyse dans un périmètre ; approbation = décision de l’autorité compétente. Une suggestion de classement n’attribue pas ce mandat.

### Exercice 4 — Mesure d’un test

Sur dix sorties fictives, sept sont convenablement rattachées aux extraits. Donner le taux et sa limite.

**Corrigé :** 7/10, soit 70 % sur ce jeu selon le critère choisi. Aucune extrapolation à tout modèle ou à toute autre tâche n’est permise.

### Exercice 5 — Contrôle formel

Un lecteur confirme une sortie sans voir la source. Quel risque ?

**Corrigé :** validation seulement apparente ; préparer accès autorisé à la preuve, critères, temps et voie d’objection. Distinguer approbation d'exactitude démontrée.

### Exercice 6 — Mode insuffisant

Une observation indispensable manque. Proposer un mode d’actionnabilité à examiner.

**Corrigé :** `insufficient_information` peut représenter l’absence selon R-074 v6 ; rechercher la donnée autorisée ou arrêter le scénario. Ne pas fabriquer une permission.

### Exercice 7 — Autorité d’exécution

Une action est classée `automatic`. Peut-on écrire dans le système d’un autre propriétaire ?

**Corrigé :** non sur cette seule base. Autorisation, contrat et admission restent chez le destinataire. Un calcul fictif admis ne qualifie pas une mutation réelle.

### Exercice 8 — Alternative

La méthode assistée devient indisponible. Comment tester la continuité ?

**Corrigé :** conserver les sources autorisées, utiliser un traitement manuel défini et comparer résultats et coût sur un exemple synthétique. Noter les opérations encore dépendantes.

### Exercice 9 — Règle induite

Trois corrections similaires semblent former une politique. Que manque-t-il ?

**Corrigé :** définition, portée, exceptions, contre-exemples et décision explicite du responsable. La répétition n’autorise aucune règle implicite.

### Exercice 10 — Limite d’usage

Une source externe est uniquement recensée dans le catalogue. Quel usage prudent ?

**Corrigé :** citer sa notice et ne pas attribuer de contenu détaillé ou de traduction non examinée. Fonder l’analyse sur les documents disponibles.

## 5. Traces

Conserver la note intacte, le résultat proposé, les différences, la justification de la correction et la décision humaine de ne pas confirmer. Écarter toute donnée personnelle des exercices.

## 6. Délibération

Une automatisation répétitive est parfois utile. Préciser à partir de quel moment un résultat devient une décision à conséquence et quelles garanties sont nécessaires pour ne pas transférer de fait l’autorité à l’outil.

### Évaluation formative 1 — Rattacher les propositions

Annoter quatre sorties fictives par passage, type de relation à la source et statut. **Réponse attendue :** déclarations, déductions justifiées, hypothèses et lacunes séparées. Critères : rattachement et modalité, correction, limites. Rétroaction : toute proposition sans source reste non établie.

### Évaluation formative 2 — Concevoir un contrôle humain réel

Définir critères, temps, preuve, voie de désaccord et solution de reprise pour une note de décision. **Corrigé indicatif :** lecture autorisée des documents, révision argumentée indépendante, absence d’exécution automatique, procédure en cas d’indisponibilité. Critères : maîtrise, recours, responsabilité et alternative.

### Évaluation formative 3 — Actionnabilité et décision

Un calcul est déclaré déterministe, mais le destinataire ne reconnaît aucun mandat. **Réponse attendue :** distinguer calcul, classification représentée et admission. Maintenir le refus de mutation. Critères : rôle, preuve, statut et limite ; ne pas proposer de contournement.

## 7. Livrable

Tableau des risques, deux versions de synthèse, règles de contrôle et arbre permettant à un humain de reprendre le travail en mode manuel.

### Projet d’application — Évaluer une assistance sans lui céder l’autorité

Construire un corpus de six déclarations fictives contenant condition, négation et valeur incertaine. Produire douze sorties simulées, un tableau de vérification des extraits, des erreurs classées et corrigées, un mandat clair, un chemin manuel de secours, trois modes d’actionnabilité discutés et des décisions de refus. Inclure une mesure de coût de relecture et présenter une règle candidate avec contre-exemples. Aucun modèle connecté ni source privée exigé.

**Grille proposée sur 20 :** qualité des preuves (4), correction et ambiguïtés (4), mandat humain (4), admission et solution alternative (4), mesure et limites (4). 4 = complet et éprouvé sur fiches ; 2 = partiel ; 0 = absent ou contradictoire ; 1 et 3 = intermédiaires motivés.

## 8. Révision

Examiner la qualité des vérifications plutôt que la seule rapidité. Vérifier que les corrections reposent sur la source, que les refus sont possibles et que les limites d’automatisation ne sont pas assimilées à des permissions techniques.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Une réponse plausible devient une décision

Un service fictif reçoit dix comptes rendus. Une assistance suggère une conclusion dont la source est absente, fournit néanmoins un taux de confiance élevé et propose d'exécuter les mesures associées d'après une classification automatique. Le comité accepte chaque sortie en quelques secondes.

**Questions :** 1. qualifier les propositions et leurs preuves (4) ; 2. identifier le risque de souveraineté cachée (4) ; 3. distinguer actionnabilité et autorité (4) ; 4. proposer un protocole de contrôle et de recours (4) ; 5. définir mesures et limites (4).

**Corrigé :** 1. source absente donc non établie, confiance distincte de preuve ; 2. adoption accélérée et absence d'examen réel, aucun abus présumé ; 3. classification sans droit de mutation ; 4. sources autorisées, relecteur, refus et méthode alternative ; 5. rattachements, erreurs, corrections, coût, limites du jeu de test. Pour chaque question, un point pour identification, distinction, justification et limite. Aucune autorisation technique réelle n’est conférée.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA105.

## 9. Archive

Archiver les entrées fictives, règles, résultats contrôlés et date de la spécification v6. Ne pas conserver de données ou de sorties non nécessaires.

### Références reliées à la matrice éditoriale

- **R-072 — Construire avec l’IA sans construire une IA.** Entrer par l’usage non souverain. Référence externe recensée ; texte et version française à vérifier avant publication. Référence : `https://medium.com/@boatbuilder610/building-with-ai-without-building-ai-49348a92c10b`.
- **R-073 — Cas analytique de souveraineté cachée de l’IA.** Repérer les délégations de fait. Scénario ou cas analytique, non preuve empirique. Référence : `projets/power-dynamics-31578de7/documents/cases/ai-hidden-sovereignty.md`.
- **R-074 — Capacité d’action et frontières humaines en v6.** Séparer possibilité d’automatisation et droit d’exécuter. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v6/Actionability-and-Human-Boundaries.md`.

### Points ouverts avant publication

Ateliers de comparaison avec et sans modèle et critères d’arrêt.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
