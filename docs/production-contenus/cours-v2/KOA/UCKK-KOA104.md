# UCKK-KOA104 — Sémantique, graphes de connaissance et sens structuré

> **Statut :** matière pédagogique approfondie V2, proposition à valider. Cours avec atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Introduire les graphes de connaissance, les entités, relations, concepts, preuves, versions, définitions et mappings multilingues.

Une liste de mots ou un dossier de textes ne suffit pas à modéliser la connaissance. Apprendre à exprimer précisément les entités, les relations, les assertions et leurs justifications permet ensuite de préciser ce que l’on comprend et ce que l’on ignore.

**Objectifs du registre :**

- créer un mini-graphe de connaissance.
- distinguer mot et concept.
- relier source, claim et preuve.
- modéliser une définition contestable.

## 2. Concepts

**Entité** : élément distinct auquel on se réfère. **Concept** : unité de signification. **Propriété** : type de relation ou caractéristique. **Assertion** : énoncé explicite à évaluer. **Libellé** : manière d’exprimer une entité dans une langue. **Source** : objet documentaire identifiable qui étaye ou rapporte une assertion.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Une même graphie peut cacher plusieurs sens

Le mot « réseau » peut désigner un réseau informatique ou un ensemble de liens entre personnes. Deux mots peuvent aussi désigner le même concept à un moment donné sans être interchangeables dans tous leurs usages. La couche sémantique de R-069 vise à rendre ces distinctions explicites en reliant termes, entités, concepts, relations et contexte ; c’est un document d’orientation, non un schéma technique. Dans un graphe, la relation définit ce que les nœuds ont en commun et ce qui les distingue. On évite d’insérer une relation pour la seule raison que deux mots se ressemblent.

R-069, définition conceptuelle de la couche 02, situe la clarification après l’orientation et avant la structuration et la validation. Le terme « parchemin » peut par exemple désigner une reconnaissance interne, une preuve de compétence ou un diplôme formel selon le contexte ; la couche de sens doit préserver ces nuances sans décider d’une accréditation. Pour travailler sur un terme, collecter deux occurrences situées, proposer une définition locale, des exemples et des exclusions ; consigner les sens concurrents et les informations manquantes. Aucun mot ne devient une identité par simple répétition. Les relations entre notions peuvent être semblables, plus larges ou contradictoires selon le mandat ; ne déclarer une équivalence que si elle est argumentée. Ce n’est pas un contrat Kristal : R-069 précise que la couche d’orientation ne définit ni les schémas ni les règles techniques de canonicalisation.

### Leçon 2 — L’identité, le libellé et la source

Le projet de spécification v11 11.0.0-draft.4 (R-070) distingue identifiants sémantiques, libellés lexicaux et identifiants externes. Il prévoit notamment des rôles structurels distincts pour KQ, KP, KA et KS. Ne pas prendre un mot traduit ou un identifiant externe pour une identité canonique protège contre les homonymies et les faux rapprochements. Dans un exercice pédagogique, des identifiants fictifs peuvent tenir lieu de repères provisoires. Ils ne sont pas des artefacts conformes : une production réelle doit suivre les règles et le namespace de la version retenue.

R-070 précise, dans le brouillon v11.0.0-draft.4, que l’identité canonique est opaque et contient une portée de namespace. KQ sert à l’entité, KP à la propriété, KA à l’assertion, KS à la source ; une valeur littérale typée peut être un objet mais pas une identité de sujet ou de prédicat. Ainsi deux KQ1001 dans des namespaces différents ne désignent pas automatiquement le même concept ; aucun identifiant Wikidata Q ne se confond par égalité de chiffres avec une référence locale. Le dossier de brouillon sépare registre d’identité, graphe, dictionnaire lexical et correspondances externes fondées sur preuves. Une correspondance est révisable sans renuméroter l’identité locale. Le projet préserve en outre les engagements d’octets des anciennes versions : interpréter ou migrer une identité appelle un acte documenté, non une modification de l’histoire.

### Leçon 3 — Une assertion doit rester examinable

Un graphe n’est pas seulement un ensemble de relations attestées. Il peut représenter une proposition contestée sans lui accorder le statut d’un fait admis. Imaginons une assertion sur la fréquentation d’un atelier : une liste d’inscriptions et un comptage à la porte ne mesurent pas exactement la même chose. La mise en relation entre assertion, source et preuve exige donc un objet de mesure précis et un contexte. R-071 offre un contexte culturel de réseaux de connaissance à étudier, mais la notice d’un essai n’est pas une autorisation d’en dériver ou d’en publier une traduction.

Pour vérifier une relation, construire une fiche d’assertion comprenant le sujet identifié, la propriété définie, l’objet ou valeur typée, la source, la date et le contexte. Examiner si la preuve soutient exactement le prédicat retenu. Une ressemblance entre termes n’est pas une preuve de l’identité des entités ; une assertion explicite n’est pas pour autant démontrée. Les sources fictives peuvent comporter des extraits contradictoires : noter chaque énoncé et la question de résolution plutôt que normaliser sur l’un des nombres. R-070 mentionne des contrôles d’intégrité des références, d’unicité et de collision ; valider une forme de fichier ne suffit pas à valider le sens. L’exercice papier ne prétend pas satisfaire le schéma. R-071 demeure une notice externe, non le texte consulté ; l’étude du graphe se fonde ici sur les documents disponibles.

### Leçon 4 — Construire un graphe lisible et contestable

Un mini-graphe de connaissance peut être construit avec une table d’entités, une table de propriétés et une table d’assertions. Dans la première, l’identifiant fictif distingue la référence du libellé ; dans la deuxième, la définition précise domaine et type d’objet ; dans la troisième, chaque ligne associe les identifiants et une source qui soutient ou conteste la proposition. Ajouter contexte et date évite d’interpréter une valeur comme permanente. Pour la classe, les repères A1, P1 ou S1 sont pédagogiques et ne prétendent pas constituer des identités Framework officielles. Une définition de propriété indique également un contre-exemple. « Présent à » peut demander un relevé d’observation ; une inscription administrative ne le satisfait pas.

Analyser la table en recherchant une relation sans sujet référencé, une propriété dont le domaine change, une valeur sans unité et une assertion qui dépasse sa preuve. Les anomalies ont des conséquences différentes. La première gêne l’intégrité structurelle ; la deuxième menace la stabilité du sens ; la dernière est épistémique. Une correction peut préserver les éléments antérieurs avec une raison explicite. Le graphe n’est pas une déclaration de vérité universelle, mais une structure facilitant l’examen des propositions.

### Leçon 5 — Gérer plusieurs vocabulaires et identités

Un même nom français ou anglais peut être associé à plusieurs concepts ; inversement, plusieurs mots peuvent désigner localement une entité commune. R-070 propose des dictionnaires lexicaux séparés des arêtes canoniques, avec langues, alias, sources et priorité de sélection. Cela évite que le changement d’intitulé dans une interface modifie le graphe de référence. Un rapprochement externe doit être soutenu par une décision et une preuve, pas par un score de similarité. Le brouillon autorise une correspondance revue, mais ne demande pas que la lecture ou la vérification du graphe dépende d’un accès réseau à une base externe.

Construire deux glossaires fictifs : l’un administratif distingue « complet » et « retenu », l’autre utilise « admissible » pour le premier. Une ligne de correspondance stipule contexte administratif et restriction de portée. Si le nouvel usage signifie « retenu », ajouter une seconde définition ou une question de résolution, sans supprimer la première. En exercice, rendre la même assertion avec deux libellés sans modifier l’identifiant fictif. Vérifier que la relation demeure identique en sens et que les ambiguïtés restent visibles. La conception est conceptuelle et ne crée ni namespace ni dictionnaire canonique réel.

### Leçon 6 — Relire une définition avec ses conséquences

Une catégorie influence les recherches et les critères que d’autres systèmes utilisent. Modifier une définition peut donc modifier implicitement des décisions si les anciens résultats sont recalculés sans contexte. Pour prévenir cette erreur, dater la définition, préciser les cas inclus et exclus, conserver les questions ouvertes et demander un examen aux responsables concernés. Une définition contestée reste consultable sous un statut qui ne transforme pas son acceptation linguistique en validation d’assertion. Les conditions d’une révision comprennent ce que deviennent les références précédentes et comment un lecteur distingue versions anciennes et récentes.

Exemple : un groupe fictif élargit « participant » des personnes inscrites aux personnes effectivement présentes. Il ne doit pas recalculer secrètement les anciennes statistiques comme si ces catégories avaient toujours coïncidé. Décrire les deux ensembles, les preuves qu'ils demandent, et la portée des indicateurs historiques. Une comparaison temporelle précise sa méthode et ses limites. Le projet v11 dans R-070 préserve l’existence des artefacts historiques v6 à v10 : une interprétation nouvelle produit une révision explicite plutôt qu'une mutation cachée. L’atelier conserve ses versions sur papier. Il ne déclare aucun artefact réel migré ni aucune spécification opérationnelle.

### Étude de cas 1 — Analyse du scénario initial

Dans un graphe fictif, « Atelier A » est organisé par « Association X » ; « Participant B » est inscrit à « Atelier A » ; « Liste L » rapporte l’inscription, alors que « Relevé R » ne constate aucune présence. La proposition « B assiste à l’atelier » reste non établie malgré une inscription vérifiée. La distinction entre « inscrit » et « présent » devient une propriété pédagogique centrale du graphe.

**Analyse.** Comment qualifier l’assertion « B assiste » ? Le graphe distingue inscription, présence et preuve de présence. L’absence de relevé n’est pas forcément preuve d’absence. Conserver le statut non établi, préciser le temps d’observation et expliquer la comparaison des deux documents.

### Étude de cas 2 — Homonymes dans un registre

Deux groupes fictifs utilisent « atelier » : l’un désigne un espace équipé, le second une séance pédagogique. Une recherche rapproche automatiquement les deux entrées à partir de leur nom, alors que la relation « se déroule dans » présuppose une distinction. Le groupe tente ensuite de partager des identifiants qui ont la même forme dans deux espaces fictifs.

**Analyse.** Créer deux entités, préciser leur type et leur contexte. La similarité du nom ne démontre pas l’identité ; l’égalité de la valeur locale n’établit pas non plus l’identité inter-namespace d’après R-070. Une relation documentée peut être ajoutée, par exemple une séance se déroule dans un espace, sans fusionner les entités. Annoter la tentative de rapprochement comme hypothèse et indiquer une procédure de revue.

### Étude de cas 3 — Une traduction qui change le prédicat

Un graphe fictif comporte une assertion selon laquelle un organisme peut consulter un document. Un autre glossaire traduit « consulter » comme « approuver ». Une nouvelle interface affiche alors l'organisme comme titulaire d’un droit de validation, alors que la preuve ne porte que sur une lecture.

**Analyse.** Séparer dictionnaire d’affichage, identité de propriété et contenu de preuve. Réexaminer la définition de la relation et conserver la proposition erronée comme écart documenté. Le succès d’une reformulation linguistique ne vaut pas correspondance sémantique. Une modification de définition représente une version à examiner, non une simple mise en page. La correction reste conceptuelle.

## 4. Atelier

Dessiner cinq nœuds, deux sources, trois types de relations et une assertion contestée. Ajouter deux libellés français à une même entité sans en créer une seconde. Écrire où placer le contexte de mesure et ce qui ferait changer l’état de l’assertion.

### Exercice 1 — Mot et concept

Donner deux sens de « réseau ».

**Corrigé :** infrastructure technique et ensemble de relations sociales, selon contexte. Une homographie ne justifie pas la fusion des notions.

### Exercice 2 — Relation

Décrire « inscription » et « présence » avec un contre-exemple chacune.

**Corrigé :** inscription = enregistrement d’une participation prévue, contre-exemple : visite sans inscription ; présence = observation située, contre-exemple : inscription sans preuve de présence.

### Exercice 3 — Identités

Dans le projet v11, quel rôle distinguent KQ, KP, KA et KS ?

**Corrigé :** entité, propriété, assertion, source. Ce sont les rôles du brouillon R-070 ; utiliser ses règles et le namespace en situation réelle.

### Exercice 4 — Espaces de noms

Deux identifiants locaux égaux en chiffres mais émis dans des namespaces distincts coïncident-ils ?

**Corrigé :** pas automatiquement. Une comparaison inclut la portée, puis exige une correspondance argumentée. Ne pas renuméroter le local par égalité apparente.

### Exercice 5 — Littéral

Une assertion a pour objet un nombre mesuré. Est-ce un identifiant de propriété ?

**Corrigé :** non. Une valeur littérale typée peut être l'objet prévu ; elle n’est pas le sujet, le prédicat ou l’identité source.

### Exercice 6 — Statut

Un texte rapporte « les participants sont satisfaits », mais aucune mesure n'est jointe. Comment le structurer ?

**Corrigé :** assertion exprimée, source identifiée, preuve de satisfaction manquante. Ne pas lui attribuer une validation parce qu’elle est dans le graphe.

### Exercice 7 — Correspondance externe

Deux entités reçoivent le même libellé. Peut-on les considérer comme une correspondance exacte ?

**Corrigé :** non. Rechercher preuves, contexte, décision acceptée et alternatives. Le libellé seul ne constitue pas une identité.

### Exercice 8 — Portée d’une définition

Une notion administrative n’est pas valable dans un contexte universitaire différent. Que noter ?

**Corrigé :** domaines respectifs, définitions, exclusions, questions ouvertes. Une correspondance peut être limitée plutôt qu’unifiée.

### Exercice 9 — Erreur de référence

Une assertion pointe vers un sujet inexistant dans le registre pédagogique. Quel contrôle relève du problème ?

**Corrigé :** intégrité référentielle ; corriger la référence ou conserver l’inconnue. Ce contrôle structurel ne juge pas la vérité de l’assertion.

### Exercice 10 — Version

Un libellé préféré change sans modification du sens. Que réviser ?

**Corrigé :** dictionnaire lexical et provenance de la révision, en gardant l’identité du concept. Vérifier qu’il ne s’agit pas en réalité d’un changement de définition.

## 5. Traces

Préserver les libellés, les identifiants fictifs, les corrections de relation et le raisonnement sur les deux sources. Annoter toute relation inférée et toute preuve manquante.

## 6. Délibération

Doit-on fusionner des entités portant le même nom ? Comparer le coût d’une fusion incorrecte et celui d’une duplication provisoire, puis proposer un processus de résolution.

### Évaluation formative 1 — Deux définitions situées

Créer deux définitions distinctes d’un homonyme, chacune avec exemple et exclusion. **Réponse attendue :** contexte, repère distinct, relation argumentée. Rétroaction : toute fusion par similarité doit être remplacée par une question de résolution. Critères : identité, clarté, contexte et contre-exemple.

### Évaluation formative 2 — Trois assertions

Modéliser une inscription, une présence rapportée et une hypothèse. **Corrigé :** propriétés distinctes, preuves et statuts. La présence ne se déduit pas de l’inscription ; l’hypothèse reste une hypothèse. Critères : source, précision, portée, distinction de preuve et proposition.

### Évaluation formative 3 — Contrôle de référence

Introduire une référence absente et un rapprochement lexical non justifié dans un graphe papier. **Réponse attendue :** signaler séparément intégrité et ambiguïté, corriger ou marquer la lacune, conserver la version. Rétroaction : ne pas déclarer la conformité technique à partir de ce contrôle pédagogique.

## 7. Livrable

Mini-graphe légendé, tableau assertion-source-contexte et glossaire où la définition discutée est explicitement contestable.

### Projet d’application — Mini-graphe d’un campus imaginaire

Construire huit entités, quatre propriétés définies, dix assertions dont deux non établies, trois sources synthétiques et deux glossaires locaux. Fournir une table d’identités fictives, définitions versionnées, preuves, alternatives, contrôle des références et note de révision. Examiner un changement de libellé et une correspondance externe hypothétique sans créer d'identité externe réelle.

**Grille proposée sur 20 :** séparation des identités (4), définitions et relations (4), preuve et contexte (4), ambiguïtés et contrôle (4), version et limites (4). 4 = complet et testable sur papier, 2 = partiel, 0 = contradiction ou absence, 1 et 3 = intermédiaires motivés. Ce projet n’est pas un artefact conforme au Framework.

## 8. Révision

Évaluer la séparation des significations, l’origine des relations, le traitement des ambiguïtés et la capacité d’expliquer pourquoi le mini-graphe illustratif n’est pas une qualification v11.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Un graphe qui mélange les sens

Dans un campus fictif, le mot « admissible » désigne à la fois « dossier complet » et « dossier retenu ». Un script de démonstration fusionne les deux concepts par leur nom et déduit la sélection de la complétude. Une source déclare seulement que quatre pièces ont été reçues.

**Questions :** 1. définir les deux concepts (4) ; 2. séparer identité, libellé et preuve (4) ; 3. modéliser trois relations (4) ; 4. contrôler les références et le statut (4) ; 5. proposer révision et conservation historique (4).

**Corrigé indicatif :** 1. complétude et sélection selon leurs critères ; 2. repères locaux distincts, libellé contextualisé, preuve des pièces seulement ; 3. dossier comporte pièces, dossier rapporté complet si critère attesté, retenu reste non établi ; 4. contrôler source et identités, ne pas fusionner par nom ; 5. conserver versions, décision de rapprochement et inconnues. Un point par sous-critère d’identification, distinction, justification et limite ; toute formulation équivalente motivée est recevable.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA104.

## 9. Archive

Conserver une exportation lisible de la carte, la version de référence R-070 et les décisions des participants portant sur les concepts litigieux.

### Références reliées à la matrice éditoriale

- **R-069 — Sémantique et sens.** Clarifier termes, concepts et relations. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/02_semantics_meaning.md`.
- **R-070 — Spécification d’identité sémantique v11, projet de version 4.** Expliquer la distinction identité, libellé et identifiant externe dans le projet v11. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v11/01-core-spec/kristal-v11-core-spec.md`.
- **R-071 — De la parole au Web sémantique : réseaux de connaissance.** Contextualiser historiquement les réseaux de connaissances. Référence externe recensée ; texte et version française à vérifier avant publication. Référence : `https://medium.com/@boatbuilder610/from-the-first-spoken-words-to-the-semantic-web-how-humanity-built-knowledge-networks-that-can-a36577c88f68`.

### Points ouverts avant publication

Exemples simplifiés de graphes et distinctions multilingues.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
