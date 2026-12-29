# UCKK-AS202 — Kristals : connaissance vérifiable et artefacts sémantiques

**Voie :** Architecture sociotechnique. **Version :** V2 — rédaction pédagogique approfondie en français, à relire et valider. **Fiche de référence :** Complète.

Matière pédagogique approfondie en six leçons. Le registre et les ressources documentaires conservent leurs statuts. Les neuf sections suivent le format UCKK. Les leçons et activités proposées ne sont pas une instruction de déploiement ni une validation institutionnelle.

## 1. Orientation

Une information utile peut devenir difficile à réutiliser lorsque son contexte, sa signification ou ses conditions de validation ont disparu. Une autre équipe peut lire le même texte et ne pas savoir s'il décrit un fait, une hypothèse, une recommandation ou une règle reconnue. Ce cours étudie les Kristals comme un modèle proposé de représentation structurée, vérifiable et réutilisable de connaissances dans un contexte sociotechnique.

Les documents techniques consultés appartiennent à des versions déterminées du cadre Kristal. La présente formation ne prétend pas que toute proposition de la documentation est déployée ni qu'un artefact bien formé constitue une vérité.

**Objectifs du registre :**

- comprendre les artefacts sémantiques
- relier preuve et structure
- documenter la portabilité
- préparer un usage institutionnel

## 2. Concepts

- **Artefact sémantique :** représentation structurée d'un contenu porteuse de sens explicite pour un domaine donné.
- **Référent :** élément de la réalité ou du modèle auquel une affirmation se rapporte.
- **Provenance épistémique :** raisons et sources à partir desquelles une affirmation est soutenue.
- **Provenance de production :** conditions dans lesquelles une représentation a été construite.
- **Intégrité :** propriété indiquant que le contenu n'a pas subi une modification non détectée selon une méthode.
- **Reconnaissance d'autorité :** reconnaissance d'un état ou d'une assertion dans un contexte et un périmètre définis.
- **Projection :** représentation dérivée de données de référence destinée à une lecture ou à un calcul.

## 3. Matière canonique

### Leçon 1 — Structurer un contenu afin que son sens reste discernable

Un compte rendu général peut mêler observations, estimations, règles, décisions et questions. Le structurer ne consiste pas à transformer automatiquement chaque phrase en vérité objective. Il faut établir les référents, décrire les relations et rendre visible le statut des affirmations. Deux personnes peuvent utiliser le même mot pour des concepts distincts; deux langues peuvent désigner le même concept par des expressions différentes.

Construire une fiche de connaissance minimale : objet concerné, assertion, contexte temporel, limites de son domaine, source et statut. Un système peut traiter explicitement certaines relations sans nécessairement résoudre les divergences d'interprétation. Il doit pouvoir conserver une information inconnue ou en révision sans inventer sa valeur. Le repère conceptuel de [R-075] aide à situer cette ambition; sa notice n'est pas une lecture intégrale.

Les ressources [R-077] et [R-099] sont des textes de la version 9 du cadre Kristal, et non une description universelle de toutes les versions. Pour l'exercice, représenter une proposition par un identifiant local, son contenu, son contexte, une référence justificative et un statut. L'identifiant indique ce qui est désigné, mais ne garantit ni la vérité ni une reconnaissance institutionnelle. Un terme ambigu exige une définition ou une référence explicite. Délimiter ce qui est directement exprimé et ce qui est seulement interprété. Ce modèle papier est volontairement pédagogique : il ne prétend pas reproduire une grammaire, une sérialisation ni un schéma contractuel Kristal.

### Leçon 2 — Distinguer intégrité, provenance et validité

Un document signé peut être authentique en un sens technique, mais contenir une estimation incorrecte. L'identité d'une source ne garantit pas son expertise sur le sujet. Une personne compétente peut aussi commettre une erreur. L'architecture doit donc conserver séparément les indications d'intégrité, d'authenticité, d'autorité, de validation et d'exactitude, comme le souligne la spécification v9 [R-077].

Une composition de documents ne fusionne pas automatiquement les mandats de leurs producteurs. Une référence préserve un lien avec un contenu; elle ne transfère pas à son utilisateur les responsabilités de la source. Lorsque plusieurs assertions se contredisent, la représentation doit permettre leur examen, avec les preuves et limites disponibles.

La provenance épistémique explique pourquoi une assertion est soutenue; la provenance de production explique comment son artefact a été fabriqué; la provenance de publication décrit la manière dont un instantané a été diffusé. Ces informations servent des vérifications différentes.

La spécification v9 [R-077] distingue provenance épistémique, provenance de construction et provenance de publication. Une source peut soutenir une affirmation, une trace de construction peut décrire comment l'artefact a été produit, et une trace de publication peut qualifier la version diffusée. Ces registres répondent à des questions différentes. Vérifier l'intégrité d'un fichier ne vérifie pas le contenu de la source ni les droits du publieur. Une signature authentifiée, selon les conditions applicables, n'est pas une preuve de vérité. La composition d'états et les références ne transfèrent pas la propriété ou l'autorité. Documenter les conditions de validation indépendamment de la portabilité.

### Leçon 3 — Préserver la portabilité malgré les représentations multiples

Le document v9 [R-099] distingue l'état logique de son empaquetage portable et vérifiable. Plusieurs paquets peuvent représenter le même état. Des index ou projections de lecture facilitent l'exécution de requêtes et la présentation, mais restent dérivés et reconstructibles. Il faut indiquer l'état source auquel ils correspondent.

Imaginez une même connaissance présentée dans un tableau, dans un article de synthèse et dans une fiche portable. Les trois formes doivent conserver la possibilité de retrouver la source, le statut et les limites de ce qu'elles présentent. Une remise en page ne modifie pas la validité de la connaissance; une version devenue obsolète ne doit pas continuer à se présenter comme l'état courant.

La spécification v9 [R-099] décrit Exchange comme un emballage portable et vérifiable de l'état et de ses matérialisations. Plusieurs emballages peuvent représenter un même état. Les Runtime Packs sont des projections dérivées de lecture et de calcul ; index et caches peuvent être reconstruits et ne constituent jamais une autorité canonique. Le document recommande de consigner l'engagement de l'état logique source. Pour la simulation, comparer deux représentations d'un même objet sans supposer que l'égalité de leurs octets est nécessaire. Une modification d'interprétation, de contexte ou de source doit être distinguée d'une modification purement présentative.

### Leçon 4 — Établir une fiche de proposition révisable

Une médiathèque propose une ressource sur l'organisation d'un atelier. Le contenu principal définit trois rôles ; un commentaire suggère un quatrième. Une carte sémantique peut relier le document source, les concepts définis, la proposition du commentaire, son auteur fictif et le statut de validation. Chaque élément doit être qualifié. Si le commentaire est seulement proposé, le présenter comme règle établie ferait perdre une distinction essentielle. Une fiche pédagogique peut contenir : identifiant, version, énoncé, contexte, référence, qualification épistémique, responsable de revue et décision éventuelle.

Le modèle ne correspond pas à une syntaxe officielle. Il permet d'exercer la séparation des statuts avant d'étudier une spécification complète. Tester la reprise par un lecteur qui ne connaît pas le contexte initial. Peut-il identifier l'énoncé exact, sa justification, la limite de sa validité et l'autorité qui l'a éventuellement reconnu ? Si une référence est inaccessible, inscrire l'inconnue et ne pas convertir l'absence de preuve en refus définitif. La qualité d'un artefact dépend autant de ses distinctions que de sa structure. [R-075] est une notice externe de la médiathèque : la présente leçon n'en reconstruit pas le texte.

### Leçon 5 — Comparer les preuves sans les additionner

Considérons trois documents synthétiques : une note de recherche soutenant une hypothèse, une fiche de construction décrivant la transformation d'un état en représentation et un reçu de publication attestant une diffusion fictive. Il serait erroné de dire « trois preuves, donc l'affirmation est trois fois plus vraie ». Ils établissent des objets différents. Le premier doit être analysé selon la question de connaissance ; le deuxième selon processus et paramètres ; le troisième selon événement et autorité déclarés.

La séparation de [R-077] permet de construire un tableau d'examen à trois lignes, sans score global fictif. Pour chaque preuve, consigner source, objet, périmètre et résultat de vérification. Vérifier aussi le lien entre l'artefact et les documents référencés. Un référentiel peut indiquer une décision de validation sans prétendre que chaque proposition est vraie pour tout contexte. Un domaine d'autorité peut reconnaître une règle pour son organisation, mais une autre organisation n'est pas obligée de l'adopter. La documentation v9 maintient également distinctes intégrité, authenticité, autorité, validation et exactitude factuelle. Les mêmes contrôles ne répondent pas à toutes ces questions.

### Leçon 6 — Distinguer identité logique, emballage et projection

Deux enveloppes synthétiques décrivent la même carte de connaissances. L'une ajoute un index alphabétique, l'autre un index par concept. Selon [R-099], l'Exchange est un emballage, alors que l'état logique et ses matérialisations sont distingués ; plusieurs emballages peuvent correspondre au même état. Une projection de lecture peut être adaptée à une interface sans devenir la source canonique. Conseiller une procédure de comparaison : identifier l'état source déclaré, comparer les énoncés et liens, vérifier les informations de provenance et qualifier les différences.

Un cache de recherche mal reconstruit peut masquer une ressource malgré un état source inchangé. Corriger le cache n'implique pas de modifier le canon. Inversement, lorsqu'une proposition reconnue est révisée, la projection doit pouvoir indiquer de quel état logique elle dérive et à quel moment sa reconstruction a eu lieu. Dans l'exercice, simuler deux représentations sur papier ou dans un fichier Markdown local synthétique. Aucun format officiel n'est inventé ; la comparaison est conceptuelle. La portabilité n'établit pas les droits de modifier ou de diffuser le contenu. Une réception doit respecter les règles du destinataire et la portée de reconnaissance de la référence.

### Étude de cas 1 — Une ressource de médiathèque fictive

Un dossier indique qu'un atelier fournit trois guides d'apprentissage. La source précise cependant une date et que l'un des guides est à relire. Une fiche de connaissance conserve les trois références, leur statut individuel et la date du constat. Une projection publique montre « deux guides disponibles et un en préparation » plutôt que « trois guides validés ». Une autre interface peut offrir la même information en liste. Ni l'interface ni l'intégrité d'un fichier ne rendent eux-mêmes le troisième guide validé.

**Analyse du cas initial :** la ressource est un objet à distinguer de son affichage, de son évaluation et de son éventuelle reconnaissance. Examiner les références et leur provenance, la construction de l'artefact et la publication de la projection séparément, conformément au principe v9 documenté.

### Étude de cas 2 — Deux enveloppes, une connaissance

Une équipe fictive conserve une fiche sémantique comportant trois propositions et une référence. Elle prépare deux enveloppes de présentation : l'une ajoute un index, l'autre un résumé de recherche. Les équipes constatent que les fichiers diffèrent et concluent à deux versions incompatibles de la connaissance.

Comparer les contenus logiques et leurs références avant de conclure. La différence de présentation ou d'index peut ne pas affecter l'état logique. En revanche, une divergence d'énoncé ou de qualification doit être consignée. Dans l'atelier, créer une table des propositions, du statut et du contexte pour chaque représentation. Qualifier l'équivalence comme hypothèse de l'exercice, pas comme preuve de conformité à un format Kristal.

### Étude de cas 3 — Une référence qui ne confère pas de mandat

Un collectif fictif cite dans son dossier une règle reconnue par une autre organisation. La référence est correctement conservée et le document est intact. Un lecteur en déduit que la règle devient obligatoire pour le collectif.

[R-077] distingue composition et autorité : la référence ne transfère pas la propriété ou la compétence normative. Le collectif peut décider d'examiner puis d'adopter une règle selon son mandat, ou la citer à titre d'information. Consigner la différence dans le statut de la proposition. La provenance de publication et la provenance de reconnaissance restent à examiner séparément. Une trace d'intégrité ne résout pas la question de légitimité.

## 4. Atelier

Créer six fiches de connaissances fictives sur une médiathèque, dont deux hypothèses et une affirmation contestée. Relier chaque assertion à un objet, une date et une source fictive explicitement identifiée. Définir une vue publique ne présentant comme validé que ce qui dispose d'un statut approprié. Modifier une donnée source et expliquer quelles vues devraient être reconstruites.

### Exercice 1 — Qualifier une proposition

Une fiche dit « ce processus réduit le délai ». La seule source est une simulation. Quel statut ?

**Corrigé :** résultat conditionnel de simulation, à vérifier dans un périmètre réel ; distinguer hypothèse, fait observé et règle de fonctionnement.

### Exercice 2 — Provenance épistémique

Quel document répond à « pourquoi accepter cet énoncé » ?

**Corrigé :** référence, observation ou argument pertinent avec contexte et limites. Une trace de construction n'établit pas le contenu de la référence.

### Exercice 3 — Provenance de construction

Quelles informations conserver pour comprendre une transformation fictive ?

**Corrigé :** entrée identifiée, version et paramètres du procédé, sortie et conditions d'exécution. Cela décrit la production ; ne pas lui attribuer une vérité automatique.

### Exercice 4 — Provenance de publication

Un reçu de diffusion daté prouve-t-il la qualité factuelle ?

**Corrigé :** non. Il documente la publication selon son contexte et son autorité. L'exactitude et la validation demandent des éléments distincts.

### Exercice 5 — Intégrité

Deux fichiers présentent la même empreinte attendue dans une simulation. Qu'est-ce que le contrôle ne prouve pas ?

**Corrigé :** il ne prouve pas l'origine autorisée, le mandat, la validité réelle ni l'exactitude de chaque proposition. Préciser le mécanisme et l'objet vérifiés.

### Exercice 6 — Autorité composée

Deux états citent les règles de deux organisations. La composition les fusionne-t-elle ?

**Corrigé :** non, selon [R-077]. Maintenir les domaines d'autorité et les statuts ; une adoption distincte doit être documentée par le rôle compétent.

### Exercice 7 — Différence de représentation

Deux enveloppes ont des index différents mais les mêmes propositions et liens. Quelle hypothèse examiner ?

**Corrigé :** état logique possiblement identique, emballages distincts. Vérifier l'identité déclarée, provenance et critères contractuels applicables.

### Exercice 8 — Projection dérivée

Un index ne retrouve plus une ressource présente dans l'état source. Quelle action conceptuelle ?

**Corrigé :** vérifier et reconstruire la projection dérivée à partir de l'état identifié, selon mandat. Ne pas modifier le canon pour réparer une erreur d'index.

### Exercice 9 — Incertitude

Une source manque mais la phrase apparaît plausible. Que conserver ?

**Corrigé :** proposition avec statut à vérifier et référence manquante, question de revue. Aucune preuve n'est inventée.

### Exercice 10 — Portabilité

Une enveloppe transférable contient un document soumis à des restrictions de diffusion. Quel examen ?

**Corrigé :** vérifier les permissions, finalité de réception et conditions de réutilisation. La capacité technique de transfert ne confère aucun droit supplémentaire.

## 5. Traces

Conserver les fiches, les règles de projection, les cas contradictoires, les versions et les résultats de comparaison. Identifier clairement ce qui relève d'un modèle didactique simplifié.

## 6. Délibération

Un document valide sur le plan technique peut-il contenir une conclusion erronée? Qui peut reconnaître une assertion et dans quelle limite? Quelles métadonnées sont nécessaires pour qu'une autre équipe puisse reprendre le contenu?

### Évaluation formative 1 — Trois provenances

Annoter trois traces fictives : source d'une affirmation, description de production, preuve de diffusion. **Corrigé :** épistémique, construction, publication ; préciser objet, contexte et limite. Rétroaction : si une preuve est utilisée hors de son objet, corriger la qualification. Critères : précision et séparation des registres.

### Évaluation formative 2 — Deux représentations

Comparer deux enveloppes de même état déclaré, dont une possède un index supplémentaire. **Réponse indicative :** comparer propositions, références, statut et identité logique déclarée ; examiner l'index comme dérivé. Critères : distinction état/emballage/projection, incertitudes, pas de conformité inventée.

### Évaluation formative 3 — Décision de revue

Une proposition transférée est reconnue dans une organisation mais pas dans une autre. **Corrigé indicatif :** conserver statut et autorité d'origine, examiner adoption selon mandat local, documenter résultat séparément. Critères : autonomie, provenance et contestabilité. Pas de transfert automatique d'autorité.

## 7. Livrable

Un dossier de connaissances structuré, ses sources simulées, deux représentations dérivées et une fiche décrivant la vérification de portabilité et les conditions de reconnaissance.

### Projet d’application — Dossier de connaissance portable

Construire une fiche synthétique de médiathèque contenant cinq propositions, deux références, un énoncé incertain et une règle reconnue dans un domaine fictif. Produire tableau des trois provenances, deux représentations du même contenu logique, exemple de projection dérivée et procédure de correction d'un index. Simuler une demande de validation et d'adoption dans un second domaine ; distinguer décisions et statuts. Indiquer précisément ce qui est une adaptation pédagogique de v9 et ce qui exigerait une spécification et un test de conformité.

**Grille proposée sur 20 :** structure et sens (4), provenance et qualification (4), frontières d'autorité (4), distinctions état/emballage/projection (4), revue et limites (4). Chaque dimension : 4 documenté, cohérent et testé fictivement ; 2 partiel ; 0 absent ou contradictoire ; 1 et 3 intermédiaires motivés. Pas de publication réelle ni de déclaration de conformité logicielle.

## 8. Révision

**Évaluation prévue au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Critères formatifs : distinction des référents et statuts, provenance complète, explicitation de l'autorité, indépendance de la représentation dérivée et gestion des révisions.

### Évaluation finale — Vérifier une ressource transférée

Une fiche fictive contient deux propositions, une référence à une règle externe, un reçu de publication et une trace de construction. Une nouvelle enveloppe ajoute un index, mais un lecteur annonce que l'intégrité du paquet prouve la vérité et l'autorité de toute la fiche.

Questions : 1. distinguer les trois provenances (4) ; 2. expliquer les limites du contrôle d'intégrité (4) ; 3. qualifier la règle référencée (4) ; 4. comparer état, emballage et projection (4) ; 5. proposer une procédure de revue révisable (4).

**Corrigé :** 1. source de connaissance, processus de production, événement de publication ; 2. ne prouve ni vérité, ni autorité, ni validité ; 3. référence à domaine externe, adoption distincte ; 4. comparer identité logique et contenus, index dérivé ; 5. sources à examiner, statut incertain, instance compétente, correction et trace.

**Grille proposée :** quatre points par question pour exactitude, distinction, justification et limites ; pondérations officielles préservées.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-AS202.

## 9. Archive

Archiver séparément les assertions sources et les vues calculées ainsi que les règles de transformation. Ne pas considérer le schéma pédagogique comme une spécification complète de Kristal ou une preuve de compatibilité réelle.

### Ressources documentaires et provenance

Références existantes de la matrice éditoriale. Une notice n’est pas une lecture intégrale. Les leçons sont une adaptation pédagogique originale en français, non une traduction officielle. Avant diffusion, vérifier les versions, le statut et les permissions des ressources.

- **[R-075] Kristal : infrastructure pour une connaissance fiable.** https://medium.com/@boatbuilder610/kristal-the-next-infrastructure-layer-for-reliable-knowledge-and-for-developing-knowledge-556f2926db51
  - Statut : Référence externe recensée ; texte et version française à vérifier avant publication
  - Apport : Donner le contexte conceptuel
- **[R-077] Autorité, provenance et confiance en v9.** `projets/kristal-framework-e1b4d9f9/documents/spec/v9/Authority-Provenance-and-Trust.md`
  - Statut : Version indiquée ; ne pas la présenter comme déployée actuellement
  - Apport : Étudier provenance et autorité
- **[R-099] Échanges et paquets d’exécution en v9.** `projets/kristal-framework-e1b4d9f9/documents/spec/v9/Exchange-and-Runtime.md`
  - Statut : Version indiquée ; ne pas la présenter comme déployée actuellement
  - Apport : Expliciter la portabilité et les modèles dérivés
