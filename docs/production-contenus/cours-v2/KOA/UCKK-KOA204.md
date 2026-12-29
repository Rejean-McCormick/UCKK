# UCKK-KOA204 — Provenance, preuve, contexte et traçabilité

> **Statut :** matière pédagogique approfondie V2, proposition à valider. Cours avec atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Former à la gestion des preuves, sources, contextes, versions, permissions de citation et chaînes de justification.

La provenance ne consiste pas à ajouter un lien en fin de document : elle doit permettre de remonter du résultat aux données, méthodes et décisions qui le justifient, dans le respect du droit de communiquer les traces.

**Objectifs du registre :**

- attacher une preuve à un claim.
- documenter une source.
- versionner un changement.
- auditer une chaîne de preuve.

## 2. Concepts

**Source** : document ou observation identifiable. **Preuve** : élément mobilisé à l’appui d’une proposition déterminée. **Contexte** : conditions restrictives d’application. **Provenance épistémique** : chemin de justification. **Provenance de construction** : chemin de production et paramètres. **Version** : état identifié d’un document ou artefact.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — L’acquisition documente sans déclarer vrai

R-082 relie collecte et conservation de la source ; le compte rendu d’une personne est bien une source lorsqu’il est identifié, mais sa présence dans une archive ne confirme pas chaque énoncé qu’il contient. Une citation doit préciser l’affirmation qu’elle appuie, où retrouver le passage et dans quelles limites il s’applique. Si le texte donne un nombre d’inscrits, on ne le cite pas comme preuve de réussite. Un document contenant des informations privées peut demeurer vérifiable par un lecteur autorisé sans être publié à tous.

R-082 situe la couche de provenance avant l’interprétation et décrit notamment Chokmah, la frontière d’entrée, des instantanés immuables, leur ensemble stable, un manifeste, un reçu d’ingestion et éventuellement un rapport de mise en quarantaine. Ils servent à décrire ce qui a effectivement été acquis, pas à instituer la vérité. Dater l’accès, associer la source, les conditions d’autorisation, les transformations déclarées et les avertissements ; une transformation ne doit pas se faire passer pour l’original. Une entrée partielle ou bloquée reste représentée comme telle. La source capturée étant un objet de preuve, la correction crée un autre instantané sans modifier l’ancien. Cette couche d'orientation n'est pas un schéma à implémenter d’après ce cours. L'exercice utilise des documents synthétiques sans informations personnelles ; un contrôle de provenance n’est pas un motif pour exposer toutes les données d'une source.

### Leçon 2 — Reconstruire les deux chemins

R-077 sépare la provenance épistémique, qui explique le soutien d’une connaissance, et la provenance de construction, qui permet de comprendre comment un artefact a été produit. Un résultat chiffré peut dériver d’une transformation, d’une date de coupe ou d’un choix de données. Pour le vérifier, noter la source exacte, la version de la méthode, les étapes de transformation et les conditions. Pour le reconnaître, une autre procédure doit apprécier la qualité du raisonnement et la pertinence de ses sources. Une empreinte confirme une identité de contenu, pas un jugement de vérité.

Le court document v9 R-077 distingue aussi la provenance de publication : elle concerne l’acte de diffusion d’un instantané. La provenance d’un raisonnement, de sa construction et de sa publication ont des questions différentes. Une ligne de table peut renvoyer au passage source exact ; le calcul produit possède à son tour une méthode, des entrées et une version ; la publication possède une décision et le contenu diffusé. La composition de plusieurs états n’en fusionne pas les autorités. Les cinq notions — intégrité, authenticité, autorité, validation et exactitude factuelle — doivent rester séparées. Dans un scénario d’examen, vérifier chaque prétention avec sa preuve : l’identité d’octets ne prouve pas l’identité ou le mandat de la personne qui les a produits ; une décision de validation peut elle-même avoir une portée étroite. Un audit utile note ce qu'il ne peut établir.

### Leçon 3 — Gérer les corrections sans perdre l’histoire

La politique R-083 organise les versions et les couches de sources du projet éditorial. Dans le travail scientifique et civique, une correction n’est pas une effaceuse de responsabilité : conserver la version initiale, celle corrigée, la raison, la date et l’auteur de la correction permet de comprendre les usages passés. L’archive doit toutefois respecter les droits, limiter les données inutiles et distinguer la circulation d’une source de l’autorisation de la reproduire publiquement. Une notice d’article n’atteste pas à elle seule les passages que l’on voudrait en tirer.

R-083 traite le projet de livre et ses spécifications : les couches narratives, sources documentaires, versions de recherche et décisions de spécification ont des autorités différentes. Le corpus de fiction informe l’examen des thèmes, des modèles et des trajectoires ; il n’est pas preuve empirique que les mécanismes décrits fonctionnent. Les anciens textes peuvent conserver explorations et contradictions ; une nouvelle conception ne doit pas être réattribuée silencieusement à la version historique. Pour une affirmation relative à une implémentation actuelle, la politique requiert de vérifier la source technique pertinente et récente. Cette politique est spécifique au projet éditorial et n’est pas une règle juridique générale. Elle souligne aussi l'indépendance des droits à l’égard de la provenance : une source correctement référencée peut ne pas être librement diffusable. Dans la classe, conserver une référence et son statut sans publier un contenu tiers.

### Leçon 4 — Joindre une preuve à une proposition précisément formulée

Le plus petit passage utile à un audit est celui qui soutient la proposition telle qu’elle est formulée. Un document entier ne justifie pas toutes les conclusions qu'on en tire. Établir une fiche contenant la formulation, l’objet, la propriété, la période, le statut de la mesure, la référence au passage et le raisonnement éventuel. Une phrase peut être fidèlement citée et présenter une assertion contestable. La distinction « source affirme X » et « X est établi » évite une erreur fréquente d’attribution : la première proposition peut être vérifiée en relisant la source, la seconde demande une évaluation de son contenu. Une transformation doit conserver ses opérations et hypothèses séparées de la capture.

Exemple fictif : un compte rendu déclare que quinze places sont réservées et que les participants ont exprimé une appréciation positive. L’examinateur peut enregistrer la réservation mentionnée et l’appréciation rapportée ; il ne peut pas en déduire quinze présences mesurées ni une satisfaction unanime. Pour ces affirmations, spécifier protocole de mesure et preuve indépendante. Une conclusion peut rester provisoire avec une lacune explicite, plutôt que devenir faussement certaine par ajout d’une référence. Le dossier pédagogique n'est pas une preuve de fonctionnement institutionnel.

### Leçon 5 — Rendre un calcul et une version auditables

Un résultat dérivé s’appuie sur un périmètre, des entrées et des opérations. Dans une simulation, relever trois mesures, vérifier qu'elles utilisent le même objet et la même unité, établir un dénominateur précis et conserver la méthode de calcul. Les références de l’instantané permettent de retrouver les entrées effectivement utilisées, tandis que la méthode et sa version permettent de comprendre ce qu’il s’est passé. R-082 présente la conservation d’entrées stables et la traçabilité des transformations ; R-077 distingue cette provenance de construction du soutien à l’assertion. Si le chiffre source n’est pas justifié, la reproduction du calcul reste possible sans prouver la factualité des entrées.

Supposons trente dossiers fictifs, dont dix-huit ont été attribués à un rôle ; neuf ont reçu une réponse vérifiée. L’indicateur d’attribution vaut 18/30, soit 60 %, tandis que l’indicateur de réponse selon la même population vaut 9/30, soit 30 %. Le rapport ne doit pas baptiser la première fraction « réussite ». Noter la règle de sélection et le contexte. Si une nouvelle version corrige l’état d’un dossier, conserver le rapport d’origine, produire un calcul révisé et expliquer pourquoi les valeurs divergent.

### Leçon 6 — Examiner restrictions, correction et histoire

Une archive utile retient ce qui permet de reconstruire et examiner une décision, mais n’est pas une publication de tout ce qu’elle contient. Les données ou sources dont la diffusion est limitée doivent rester soumises à leurs règles de lecture et de conservation. Une référence elle-même peut poser un risque si elle révèle un renseignement inutile ; prévoir une trace adaptée à sa portée. R-082 définit un reçu pouvant indiquer erreurs et résultats partiels, et une mise en quarantaine lorsque la politique ou les conditions de traitement l’exigent. Le lecteur ne doit pas déduire l’absence d’une source de l’absence de visibilité publique.

R-083 maintient les différences entre anciennes recherches, nouvelles spécifications et œuvres narratives. Une contradiction documentaire demande un relevé des versions, un examen de l’autorité pertinente et une proposition de correction justifiée. Dans un dossier de simulation, garder la première fiche, sa preuve et sa correction avec des identifiants distincts. Si la correction ne peut être publiée en raison d’une restriction, produire un avis indiquant la limitation autorisée sans exposer les détails. Le contrôle consiste à rendre les raisons accessibles aux rôles compétents, pas à collecter ou divulguer sans discernement.

### Étude de cas 1 — Analyse du scénario initial

Un relevé fictif compte 40 demandes, dont 28 ont reçu une préparation de réponse. Le premier rapport annonce « 70 % de demandes résolues ». Après lecture du protocole, il est corrigé en « 70 % de demandes préparées ». On conserve les deux rapports et la raison, sans prétendre que les 28 réponses ont été transmises.

**Analyse.** 28/40 = 70 %, mais le numérateur représente les réponses préparées. L’écart ne porte pas sur l’égalité numérique mais sur le sens. Séparer preuve de source, méthode de calcul et correction de publication ; conserver l’ancienne version avec une note de limite.

### Étude de cas 2 — Un corpus partiellement acquis

Un atelier fictif reçoit cinq fiches ; une est illisible, une autre est signalée privée et non admissible dans l’atelier. Le rapport affirme disposer de cinq sources complètes en invoquant l’enregistrement de la tentative. Un lecteur veut calculer le taux de réussite d’après les cinq fiches.

**Analyse.** Le reçu doit distinguer réception, instantanés autorisés disponibles, erreurs et restrictions. La trace d'une tentative n'est pas la preuve d’une acquisition complète. Ne pas utiliser le contenu restreint ni prétendre connaître celui de la fiche illisible. Pour un calcul éventuel, préciser le dénominateur effectivement étudié et les lacunes ; ne pas généraliser au corpus complet. La simulation se limite à des documents inventés.

### Étude de cas 3 — La fiction devient preuve technique

Un groupe fictif souhaite décrire une capacité actuellement utilisée ; il cite un récit ancien décrivant le mécanisme projeté. Il reprend aussi un document technique ancien sans comparer l'état de la spécification actuelle. Les deux sources sont correctement identifiées.

**Analyse.** La qualité de provenance ne confère pas la pertinence comme preuve de déploiement. R-083 sépare récit, exploration, choix de spécification et observation de fonctionnement. Le dossier doit conserver le récit comme matériau d’étude et le document ancien comme évolution historique. Pour une déclaration opérationnelle actuelle, rechercher une source technique datée ainsi qu’une preuve de fonctionnement située et indiquer la lacune si elle manque. La diffusion du récit requiert par ailleurs son autorisation propre.

## 4. Atelier

Créer une petite chaîne de provenance pour le calcul 28 / 40 = 70 %. Vérifier l’intitulé de la mesure, sa source et la règle de correction. Proposer un registre de versions et une citation qui respecte l’objet mesuré.

### Exercice 1 — Source et vérité

Une note dit que dix demandes ont été traitées. Que peut-on immédiatement établir en la lisant ?

**Corrigé :** la note exprime ce nombre ; exactitude et définition de « traitées » exigent d’autres éléments. Citer passage et portée.

### Exercice 2 — Instantané

Un contenu capturé est corrigé. Peut-on garder la même référence d’instantané ?

**Corrigé :** non pour des octets différents dans le modèle immuable. Créer une autre référence, relier correction et raison, ne pas réécrire l’ancienne preuve.

### Exercice 3 — Reçu partiel

Une tentative d’acquisition comporte deux réussites et une erreur. Comment la décrire ?

**Corrigé :** instantanés effectivement obtenus, erreur, périmètre et diagnostic; ne pas déclarer trois acquisitions complètes.

### Exercice 4 — Contexte

Une source donne vingt inscrits un lundi. Est-ce preuve de vingt personnes présentes mardi ?

**Corrigé :** non. Critères, propriété et temps différents. Garder inscription située et demander une observation de présence mardi.

### Exercice 5 — Calcul

Sur 25 dossiers, dix ont une réponse vérifiée. Donner le taux et sa limite.

**Corrigé :** 10/25 = 40 % dans ce périmètre, selon définition et données synthétiques. Ne pas généraliser au-delà.

### Exercice 6 — Trois provenances

Distinguer passage cité, version du calcul et reçu d’un instantané publié.

**Corrigé :** provenance épistémique, de construction et de publication selon R-077. Chacune répond à une question distincte.

### Exercice 7 — Droits

Une source est correctement référencée mais sa diffusion est restreinte. Peut-on la publier ?

**Corrigé :** pas sur la seule base de la provenance. Examiner permissions et accès au contenu ; produire une trace limitée compatible avec l'autorisation.

### Exercice 8 — Fiction

Un récit décrit une technologie idéale. Est-il une preuve de fonctionnement ?

**Corrigé :** non. Il documente proposition et imagination du modèle ; vérifier les sources techniques actuelles pour un constat de déploiement.

### Exercice 9 — Reproductibilité

Un agrégat est reproduit exactement mais ses entrées sont discutées. Quel résultat établir ?

**Corrigé :** calcul reproductible dans son périmètre, vérité des entrées et conclusion toujours à vérifier.

### Exercice 10 — Nouvelle version

Un rapport interprète mal une source. Comment le réviser ?

**Corrigé :** nouvelle version, passage exact, correction argumentée, impact sur les résultats, références anciennes conservées dans le périmètre autorisé et décision à soumettre.

## 5. Traces

Fiche source, passage ou repère, calcul, version corrigée et tableau des conditions ; mention des accès et restrictions fictives, sans données privées.

## 6. Délibération

La transparence exige-t-elle la diffusion des données originales à tous ? Comparer examen autorisé, communication d’agrégats et divulgation inutile selon la finalité.

### Évaluation formative 1 — Acquisition documentée

Construire un manifeste synthétique de quatre tentatives dont une erreur. **Réponse attendue :** source, temps, instantanés conservés, transformations éventuelles, statut et restriction. Rétroaction : distinguer tentative et résultat. Critères : traçabilité, stabilité, limite et accès.

### Évaluation formative 2 — Vérifier un calcul

Recalculer un taux sur un jeu de dossiers fictifs. **Corrigé :** expliciter population, état mesuré, références stables et méthode ; comparer calcul et justification épistémique. Critères : exactitude, portée, provenance, limites. Aucun état d'une institution réelle n'est modifié.

### Évaluation formative 3 — Versions divergentes

Une nouvelle source contredit une affirmation d’un rapport. **Réponse attendue :** conservation des deux références, comparaison des versions et autorités, proposition de révision et statut. Critères : raison et preuve, distinction de diffusion, respect de la lacune. Rétroaction : ne pas effacer l’ancienne conclusion.

## 7. Livrable

Dossier d’audit comprenant trois assertions, leur lignée, leur état, le changement et le test permettant à un autre lecteur de reproduire le calcul.

### Projet d’application — Audit d’une chaîne de preuves fictive

Créer six sources synthétiques, un manifeste d'acquisition avec une tentative partielle et une restriction, huit assertions de rôles distincts, deux mesures, un calcul dérivé, un rapport de publication simulé et une correction. Fournir un graphe de provenance, versions, méthode, preuves de soutien, limites de confidentialité, ainsi qu’une source narrative fictive et sa fonction. Relire trois affirmations auxquelles la preuve ne suffit pas, sans collecte, diffusion ou accès réel.

**Grille proposée sur 20 :** acquisition (4), granularité et preuve (4), trois provenances et calcul (4), versions et correction (4), droits et limites (4). 4 = complet et reconstructible dans la simulation ; 2 = partiel ; 0 = absent ou contradiction ; 1 et 3 = intermédiaires motivés.

## 8. Révision

Contrôler que l’assertion révisée correspond au relevé, que chaque source soutient effectivement son usage, et que le parcours de transformation ne sert pas de substitut à la validation.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Un chiffre et une preuve mal attribuée

Un rapport fictif annonce 80 % de dossiers résolus à partir de seize réponses préparées sur vingt dossiers. Deux sources sont incomplètes et une source narrative est invoquée pour annoncer le déploiement d’un composant. Une vérification d’empreinte est présentée comme preuve de vérité.

**Questions :** 1. recalculer et qualifier la mesure (4) ; 2. préciser le statut des acquisitions (4) ; 3. distinguer trois provenances (4) ; 4. corriger preuve de déploiement et intégrité (4) ; 5. définir la correction et les limites de diffusion (4).

**Corrigé :** 1. 16/20 = 80 % préparées, pas résolues ; 2. résultats et lacunes, population réellement mesurée ; 3. soutien, construction, publication ; 4. narrative non preuve empirique, intégrité distincte de vérité ; 5. nouvelle version, sources et raisons, restrictions de lecture et autorité compétente. Attribuer un point par identification, distinction, justification et limite. Les barèmes proposés restent à valider.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA204.

## 9. Archive

Conserver versions, note de correction et dossier de preuves fictif ; noter les restrictions de citation et la version des politiques sources.

### Références reliées à la matrice éditoriale

- **R-082 — Provenance et acquisition.** Décrire capture et contexte sans trancher la vérité. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/03_provenance_ingestion.md`.
- **R-077 — Autorité, provenance et confiance en v9.** Distinguer plusieurs provenances. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v9/Authority-Provenance-and-Trust.md`.
- **R-083 — Politique de sources et de versions.** Étudier la gestion éditoriale des versions. Architecture ou protocole du livre, non manuscrit publié. Référence : `projets/book-civilizational-coherence-7d59ee3b/documents/book-definition/core/14_SOURCE_AND_VERSION_POLICY.md`.

### Points ouverts avant publication

Jeu de sources et autorisations de citation vérifiées.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
