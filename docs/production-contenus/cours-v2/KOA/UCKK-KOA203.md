# UCKK-KOA203 — SenTient : ambiguïté, propositions incertaines et validation

> **Statut :** matière pédagogique approfondie V2, proposition à valider. Cours avec atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Apprendre à traiter l’incertitude, les propositions ambiguës, les conflits de sources et les états non résolus.

Une situation incertaine doit permettre une enquête, non inviter à remplir toutes les lacunes. Ce cours enseigne une méthode pour recueillir propositions et ambiguïtés, en préservant leurs statuts jusqu’à leur examen.

**Objectifs du registre :**

- marquer l’incertitude.
- conserver les conflits.
- éviter les conclusions forcées.
- documenter les conditions de validation.

## 2. Concepts

**Proposition candidate** : interprétation à vérifier. **Conflit** : divergence conservée entre deux énoncés. **Modalité** : distinction entre fait exprimé, souhait, possibilité ou obligation. **Portée** : partie de l’énoncé visée par une condition ou négation. **Résolution** : rapprochement documenté sans pouvoir de reconnaissance automatique.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Préserver les interprétations alternatives

R-079 situe SenTient comme une capacité facultative d’extraction et de résolution : une source nativement structurée n’exige pas nécessairement son intervention. Un texte comme « le groupe peut déposer une demande si le dossier est complet » expose une modalité et une condition ; le transformer en « demande déposée » invente un événement. Une extraction correcte conserve l’énoncé, ses bornes, ses alternatives et la condition. Si le contexte ne permet pas de résoudre l’ambiguïté, la lacune reste marquée.

R-079 précise que selon le profil adopté, SenTient peut recevoir des matériaux source, des représentations de propositions, des fragments d’état ou des données de jeux structurés et émettre des résolutions candidates ou des propositions de mise à jour. La présence de profils compatibles historiques v6 ne rend pas leur passage obligatoire. Dans une lecture prudente, préserver le passage exact, sa locale, sa source, ses bornes et ses réserves. Une phrase « le groupe ne souhaite pas encore décider » ne signifie pas que le groupe a rejeté la proposition ; elle exprime une volonté située avec une limite temporelle. Une liste d’interprétations doit inclure le statut de la recherche si elle est tronquée ou si les conditions permettant de départager les options manquent. L’ambiguïté conservée constitue un résultat utile : elle prévient une fausse certitude et rend une investigation prochaine possible.

### Leçon 2 — Conserver des statuts distincts

Le document de sécurité épistémique v7 (R-080) distingue assertion source, assertion dérivée, hypothèse et signal de ressemblance. Une relation repérée par similitude ne devient pas une assertion adjointe parce qu’elle paraît plausible ; une interprétation extraite ne reçoit pas le statut d’une connaissance reconnue. R-079 indique les limites de SenTient : ne pas promouvoir silencieusement une évaluation ni attribuer la reconnaissance. Cette discipline permet de corriger une proposition sans réécrire ce qu’a effectivement exprimé l’auteur.

R-080, note de sécurité épistémique v7, distingue également relation structurelle et chemin dans un réseau de relations : une relation de voisinage n’est pas en soi une proposition source. Une similitude lexicale peut produire une piste de rapprochement, non une validation d’identité. L'extracteur ne doit pas fusionner ce que les sources expriment, les calculs dérivés, les hypothèses et les signaux de rapprochement. Pour tester cette séparation, proposer deux textes synthétiques qui se contredisent sur une mesure située ; associer à chacun sa propre preuve et une question de résolution. Si une autre interprétation résout le conflit, noter d’abord sa justification plutôt que supprimer les énoncés précédents. R-079 fixe une autre limite : SenTient ne confère pas l’autorité de reconnaissance et ne modifie pas une référence par effet secondaire. Les résultats annotés sont des candidats à examiner par les propriétaires concernés, non des états canoniques.
Après l’annotation, comparer les relations effectivement présentes dans le texte à celles introduites par une hypothèse. Une liaison proposée par rapprochement n’est pas une assertion exprimée ; un chemin entre deux entités dans un graphe n’est pas une preuve de relation directe entre elles. Pour chaque ligne du compte rendu, noter explicitement si elle est exprimée, dérivée ou candidate et par quel élément elle est justifiée. Le diagnostic peut indiquer « indéterminé » ou « recherche tronquée » lorsque le périmètre d’analyse est incomplet. Une décision du propriétaire de l’assertion reste nécessaire lorsque plusieurs interprétations sont plausibles ; le graphe ne décide pas par simple voisinage.

### Leçon 3 — Le parcours linguistique candidat

R-081 formule, au 21 décembre 2026, une cible de travail reliant éventuellement extraction sémantique candidate, vérification par les propriétaires et réalisation linguistique. Ce parcours n’est ni universel ni normatif. Dans une phrase, il faut préserver rôle, temps, négation et conditions. Deux formulations linguistiques différentes peuvent représenter le même contenu ; une formulation élégante peut aussi en effacer une réserve. L’architecture doit donc évaluer le sens et conserver les preuves, plutôt que mesurer seulement la réussite de l’analyse linguistique.

R-081 décrit une cible candidate de travail, notamment un parcours texte vers interprétations SenTient, puis proposition vérifiée par les propriétaires, construction Kristal et réalisation SemantiK Architect. Les ressources linguistiques telles que diK, GF, les lexiques et structures de référence possèdent leurs identités et périmètres. Elles ne prouvent pas à elles seules des capacités de compréhension ou de déploiement. La cible stricte distingue outils d’assistance au développement et exécution sans inférence de modèle entraîné. Elle conserve les identités de forme, sens, fonction grammaticale et entité, et interdit des rapprochements par similarité seule. La feuille de route décrit le pilote U2a selon un rapport, mais U2b avec moteur GF réel reste à exécuter dans le corpus livré. Aucune extrapolation n’est permise du résultat d’analyse vers la compréhension exacte, la couverture d’une langue ou la certification du parcours. L’atelier reste manuel.

### Leçon 4 — Représenter une hypothèse avec ses conditions

Une extraction prudente décompose l'énoncé, puis indique les statuts de ses éléments. Dans « le comité envisage un atelier en juin si la salle est disponible », les rôles, la modalité, la temporalité, la condition et l’objet comptent. On peut représenter une proposition d’événement, non un événement constaté. Si le mot « atelier » se rapporte à l’activité ou à une salle, garder l’alternative et retrouver les éléments de contexte susceptibles de la clarifier. Une source qui ne donne aucun horaire ne permet pas de fabriquer une valeur. L’exercice utilise des extraits synthétiques ; il peut être réalisé avec des fiches annotées indiquant phrase d’origine, interprétations, preuves, lacunes, questions et état de révision.

Dans R-081, la cible de sortie évoque un ensemble borné d’analyses, des ancrages textuels, des identités typées et des relations avec polarité, modalités et qualificateurs. Ce n’est pas un nouveau schéma de transport. Transposer ces dimensions sur papier pour une comparaison manuelle, sans annoncer une compatibilité technique. Une interprétation peut être linguistiquement possible et insuffisamment soutenue. Le rôle de l’examen est de garder ce statut visible et de chercher ce qui pourrait l’infirmer plutôt que de choisir la lecture la plus expressive.

### Leçon 5 — Éprouver les conflits avant leur résolution

Deux documents peuvent sembler se contredire parce qu’ils parlent de populations ou de temps différents. Si leurs contextes sont communs, un conflit demeure et demande une procédure de vérification. L’analyse commence par vérifier les identités des entités, les prédicats, unités, modalités, périodes et critères de mesure. Puis elle compare les sources et relève ce qui soutient chacune. Une assertion dérivée du rapprochement garde son rôle et sa preuve distincts de ceux des assertions exprimées. Ne jamais écraser la source parce qu'une reformulation semble plus cohérente avec le récit attendu.

Construire une fiche de conflit avec deux énoncés, contexte, hypothèses de divergence, informations requises et propriétaire de la résolution éventuelle. Exemple : un registre fictif donne une disponibilité de cinq places, un second rapport en donne huit. Les unités et la période peuvent différer ; si elles sont identiques, rechercher mode de comptage et provenance. Une décision pourra retenir l’un des résultats dans une portée donnée, sans prétendre que l’autre formulation n’a jamais existé. Si le conflit n’est pas éclairci, maintenir les deux propositions avec leurs statuts et présenter une conclusion limitée.

### Leçon 6 — Évaluer une extraction sans confondre couverture et justesse

R-081 propose de mesurer séparément couverture lexicale, morphologique, grammaticale, sémantique et éditoriale. Une phrase grammaticalement analysée peut recevoir un rôle erroné ; une interprétation correcte sur quelques phrases ne prouve pas une couverture complète du vocabulaire. Dans une simulation, concevoir six extraits synthétiques comprenant négation, rôles ambigus, condition, quantification et temporalité. Définir les critères avant d’examiner les sorties : exactitude de l’ancrage, préservation de la polarité, maintien des alternatives, statut de preuve et refus de conclure lorsque le contexte manque. Comparer des réponses manuelles à ces critères.

Si cinq phrases sur six ont une interprétation manuellement acceptable et une conserve une ambiguïté légitime, ne pas compter cette dernière automatiquement comme échec. Décrire séparément la couverture de l’exercice, les erreurs et les questions ouvertes. Un taux de parse ne mesure ni la factualité ni la compétence d’un autre dispositif linguistique. La feuille de route candidate dans R-081 indique justement des étapes de qualification à poursuivre ; le cours ne fabrique aucun résultat. Toute proposition qui touche l’identité, la validation ou la reconnaissance doit être examinée auprès du propriétaire compétent.

### Étude de cas 1 — Analyse du scénario initial

Deux comptes rendus fictifs sur un événement disent « environ vingt participants présents » et « vingt-cinq personnes inscrites ». L’apparent conflit numérique peut disparaître grâce à la distinction des objets mesurés. Si deux présences sont rapportées pour la même période par des sources distinctes, on maintient les deux propositions et recherche le mode de comptage.

**Analyse.** Inscription et présence ne sont pas équivalentes ; conserver les valeurs, types d’observation et période. Une correction de formulation ne remplace pas l’examen des sources. Si un vrai conflit demeure, enregistrer les éléments concurrents et la question à résoudre.

### Étude de cas 2 — Une négation disparaît

Une note fictive indique « le groupe ne souhaite pas encore diffuser la fiche ; il propose de la relire ». Une extraction candidate présente le groupe comme ayant validé la diffusion. L’auteur de la note demande une rectification du rendu. Un rédacteur tente d'utiliser l'extraction pour établir une décision.

**Analyse.** La négation, la limite temporelle et la distinction de proposition/décision ont disparu. Réviser l’interprétation candidate en conservant l’ancrage exact et le statut incertain de la diffusion future. R-079 interdit de conférer une reconnaissance par résolution. L’exercice explique l’erreur et conserve la trace de correction ; aucun outil réel n’est modifié.

### Étude de cas 3 — Un pilote est déclaré déployé

Dans un atelier fictif, un tableau reprend la feuille de route candidate de R-081. L'équipe annonce que le moteur réel et toutes les ressources de vocabulaire couvrent déjà toutes les langues de référence parce que le document mentionne le rapport du pilote et des inventaires de lexiques.

**Analyse.** Distinguer les jalons, les ressources recensées et les résultats qualifiés. U2b est marqué à exécuter dans le corpus et l’architecture reste candidate. Un inventaire de ressources ne prouve pas une réalisation linguistique testée. Préparer une lecture prudente avec questions et critères, sans inventer un score ni lancer d'installation. L’existence de la cible est documentée ; son fonctionnement effectif reste à vérifier.

## 4. Atelier

Annoter les deux textes : mesure, estimation ou nombre exact, statut, période, source. Produire deux interprétations, une question de résolution et un critère de validation. Ne pas prendre l’inscription pour la présence.

### Exercice 1 — Modalité

Transformer correctement « le groupe peut proposer » en fiche.

**Corrigé :** possibilité de proposition, pas action accomplie. Identifier acteur, objet, condition éventuelle, ancrage et statut candidat.

### Exercice 2 — Temporalité

« La salle sera peut-être disponible mardi. » Peut-on inscrire une réservation validée ?

**Corrigé :** non. Prévision incertaine située, absence de confirmation. Préserver le modalisateur et chercher la preuve appropriée.

### Exercice 3 — Polarité

Une source dit « non confirmé » et la sortie « confirmé ». Que documenter ?

**Corrigé :** erreur de polarité, passage exact et correction candidate, statut non confirmé. Ne pas déclencher d’action.

### Exercice 4 — Alternative

Le terme « atelier » désigne peut-être un espace ou une séance. Comment relier la source au concept ?

**Corrigé :** conserver les deux candidats avec preuves et conditions de départage. Aucune équivalence par libellé seul.

### Exercice 5 — Nature de proposition

Une relation est inférée d’une similitude entre textes. Est-ce une assertion source ?

**Corrigé :** non. C’est une piste ou conclusion dérivée, distincte d’une déclaration citée ; R-080 sépare ces statuts.

### Exercice 6 — Source structurée

Un producteur fournit déjà une entrée native supportée. SenTient est-il obligatoire ?

**Corrigé :** non selon R-079 ; vérifier profil et contrat du propriétaire. Le parcours texte n’est pas un intermédiaire universel.

### Exercice 7 — Conflit

Deux chiffres, même période et unité, viennent de deux rapports indépendants. Que faire ?

**Corrigé :** conserver chacun avec provenance et conditions, chercher protocole et explication, soumettre résolution au responsable. Ne choisir ni le plus élevé ni le plus récent par défaut.

### Exercice 8 — Jalons

R-081 mentionne un rapport U2a et U2b à exécuter. Que conclure ?

**Corrigé :** résultat du pilote rapporté dans sa portée ; qualification du jalon suivant non documentée. Aucun test réalisé dans ce cours.

### Exercice 9 — Couverture

Une analyse grammaticale réussit. Peut-on affirmer que le sens et la factualité sont corrects ?

**Corrigé :** non. Tester rôle, modalité, portée, preuve et correspondance. La réussite grammaticale mesure une dimension distincte.

### Exercice 10 — Reconnaissance

Une interprétation est jugée convaincante. Peut-elle être admise en référence automatiquement ?

**Corrigé :** non. SenTient prépare des candidats ; validation et reconnaissance relèvent des propriétaires, sans mutation canonique implicite.

## 5. Traces

Conserver les textes, raisons des divergences, bornes pertinentes et conditions de l’éventuelle résolution ; enregistrer l’état « non résolu » quand approprié.

## 6. Délibération

Une obligation de complétude pousse l’équipe à décider quelle source est la bonne. Comment organiser un usage de travail qui garde l’incertitude tout en évitant la paralysie ?

### Évaluation formative 1 — Annotation sémantique

Annoter un extrait fictif contenant une négation et une condition. **Réponse attendue :** passage, proposition, rôle, polarité, modalité, question ouverte et statut. Critères : fidélité, preuve, alternatives et absence d’invention. Rétroaction : rétablir toute condition perdue.

### Évaluation formative 2 — Comparer deux observations

Créer une fiche de conflit avec deux mesures. **Corrigé indicatif :** mêmes ou différentes unités, dates, prédicats et provenance ; conflit réellement établi ou apparent, hypothèses et décision à demander. Critères : différence des objets, examen et limite.

### Évaluation formative 3 — Mesurer une sortie candidate

Évaluer quatre analyses simulées avec grille grammaticale, préservation du sens et preuves. **Réponse attendue :** dimensions distinctes, erreurs annotées et ambiguïtés conservées. Rétroaction : pas de score de langue extrapolé, pas de promotion d’assertion par le résultat.

## 7. Livrable

Notice d’extraction annotée et petit registre des hypothèses et questions ; justification du statut final de chacune.

### Projet d’application — Jeu de propositions ambiguës non résolues

Créer huit extraits fictifs comprenant négation, condition, temporalité et homonymie. Fournir deux interprétations pour trois extraits, fiches d’ancrage, conflit numérique, preuves, questions et décisions à soumettre. Comparer une interprétation erronée et une corrigée, définir une grille de couverture et de fidélité, et une route possible pour une source structurée. Référencer la cible candidate sans créer de schéma ni exécuter de moteur.

**Grille proposée sur 20 :** conservation du texte (4), alternatives et conflits (4), preuve et statuts (4), mesure et corrections (4), responsabilité et limites (4). 4 = complet et reproductible manuellement ; 2 = partiel ; 0 = absent ou contradiction ; 1 et 3 = intermédiaires motivés.

## 8. Révision

Contrôler distinction entre affirmation, modalité et fait admis ; identifier une erreur volontaire qui devrait rester non résolue en l’absence de preuve.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Résolution forcée

Une source fictive déclare que « quatre documents pourraient être publiés si le comité les valide », une autre mentionne cinq dossiers préparés. Une extraction présente cinq documents publiés et décide que la source est reconnue. Elle annonce une certification à partir d’une réussite grammaticale.

**Questions :** 1. rétablir la modalité et les objets (4) ; 2. distinguer candidat et assertion source (4) ; 3. examiner le conflit numérique (4) ; 4. rectifier la décision de reconnaissance (4) ; 5. proposer critères de qualification et limites (4).

**Corrigé :** 1. possibilité conditionnelle portant sur quatre documents, cinq dossiers préparés distincts ; 2. sortie candidate non établie, préserver passages et rôles ; 3. comparer objets, temps, preuves, conserver les incertitudes ; 4. décision chez propriétaire, aucune promotion ; 5. fidélité, polarité, couverture et preuves séparées, aucun résultat de déploiement. Un point par identification, distinction, justification et limite. Les barèmes ne changent pas le registre.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA203.

## 9. Archive

Archiver fiche et sources fictives en distinguant modèle conceptuel v7, rôle SenTient et cible linguistique candidate datée.

### Références reliées à la matrice éditoriale

- **R-079 — SenTient et résolution des propositions.** Définir le rôle facultatif de SenTient. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components-SenTient.md`.
- **R-080 — Sécurité épistémique v7.** Ne pas confondre assertion, hypothèse et relation. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v7/Epistemic-Safety.md`.
- **R-081 — Architecture linguistique candidate du 21 décembre 2026.** Étudier la cible linguistique non normative. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/40-integration/multilingual/SENTIENT_LINGUISTIC_ARCHITECTURE.md`.

### Points ouverts avant publication

Exemple de conflit présentant deux sources, seuils et trace de correction.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
