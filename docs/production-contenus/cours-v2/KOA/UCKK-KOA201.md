# UCKK-KOA201 — Kristals : connaissance vérifiable et artefacts sémantiques

> **Statut :** matière pédagogique approfondie V2, proposition à valider. Cours avec atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Étudier les Kristals comme unités de connaissance validées, traçables, structurées, portables et réutilisables.

Comment conserver une connaissance afin qu’une autre équipe puisse l’examiner, la réutiliser ou la corriger sans dépendre de la mémoire de son premier auteur ? Le cours propose de distinguer le contenu de connaissance de ses enveloppes techniques et des actes par lesquels il est reconnu.

**Objectifs du registre :**

- définir un Kristal.
- relier claim et preuve.
- préserver la provenance.
- préparer un artefact réutilisable.

## 2. Concepts

**Kristal** : artefact de connaissance dont les distinctions structurales et épistémiques sont régies par une spécification. **Assertion atomique** : énoncé dont on peut examiner la portée et les justifications. **Validation** : examen au regard d’un critère. **Reconnaissance** : décision d’autorité dans un périmètre. **Provenance de construction** : contexte et opérations de production d’un artefact.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Une assertion structurée ne se suffit pas

R-075 introduit la recherche d’une couche de connaissance fiable ; R-076, pour la version 6, distingue état Kristal, validation, reconnaissance et politiques de lecture. Un énoncé tel que « le réservoir est plein » devient réutilisable lorsqu’il indique quel réservoir, quelle mesure, quelle unité, quelle période et quelle méthode ont été retenues. Deux assertions apparemment contradictoires peuvent désigner des temps ou des conditions d’application différents. Les rendre explicites réduit le risque de conclure trop vite à une contradiction ou à une vérité générale.

Dans R-076, l’état Kristal v6 regroupe des assertions atomiques, des rapports de provenance, évaluations typées, coordonnées, conditions d’application et rôles. Les rôles de données distinguent notamment `authoritative_constraint`, `observed_state`, `organizational_rule` et `derived_state` : une règle et un constat ne sont pas la même sorte de contenu. Ces rôles n'instituent pas à eux seuls une autorité légitime. Une information peut être correctement représentée comme observation sans être reconnue comme référence. Pour l’exercice, décrire une assertion avec une source, une portée et une justification ; identifier les informations manquantes. Une trace d’origine peut soutenir une assertion exprimée sans prouver le fait rapporté. R-075 reste une notice d’article, et le cours ne traduit pas son contenu. Le but est de préparer une représentation réutilisable et discernable, pas de constituer un nouvel artefact officiel.

### Leçon 2 — Vérifier l’intégrité ne tranche pas l’autorité

La preuve qu’un contenu n’a pas changé n’établit pas que l’assertion est juste. La validation et la reconnaissance ne sont pas interchangeables : un contrôle peut dire qu’une mesure répond à un protocole ; une autorité compétente peut décider de la reconnaître dans un domaine donné. R-077, pour la version 9, précise que la provenance épistémique explique ce qui soutient l’assertion, alors que la provenance de construction explique sa fabrication. Faire référence à un document ne transfère pas son autorité au système qui l’affiche.

R-077 spécifie trois provenances distinctes : épistémique, expliquant ce qui soutient une proposition ; de construction, expliquant comment l’artefact est produit ; de publication, expliquant comment l’instantané a été publié. L’intégrité, l’authenticité, l’autorité, la validation et l’exactitude factuelle demeurent cinq assertions différentes. On ne peut pas inférer la seconde à partir de l’identité des octets sans une preuve appropriée, ni l’exactitude à partir de l’autorité d’un émetteur. Préparer deux questions de vérification : « Cette version correspond-elle à ce que j'ai reçu ? » et « Est-elle justifiée pour ce que j’en affirme ? ». La première ne répond pas à la seconde. Une fonction dérivée peut réutiliser des données avec leurs références sans hériter magiquement du statut de source reconnue. Dans un dossier scolaire, inscrire chaque type de preuve explicitement plutôt que cocher une seule case générique.

### Leçon 3 — Réutiliser sans transformer les statuts

Dans le modèle documenté par R-076, un échange de travail peut porter des connaissances préparatoires, sous les politiques qui s’appliquent ; une admission en référence correspond à un acte et à des conditions distincts. Une projection de lecture ne doit pas faire passer en référence ce qui demeure contesté. Pour enseigner la portabilité, on choisit un périmètre de version explicite : les termes de v6 et v9 aident à distinguer les enjeux, mais ils ne constituent pas ensemble un nouveau contrat. Un exercice papier ne produit donc pas un échange Kristal validé.

R-076 décrit les états de travail et de revue `working` et `under_review` sans les assimiler à une référence. Une politique de lecture contrôle la visibilité ; elle ne remplace pas validation ou reconnaissance. Les matérialisations de requête, projections de consommateur et paquets d’exécution sont dérivés de l’état et doivent être reliés à leur source et aux entrées de construction. Leur utilité — recherche, rendu, consultation — ne justifie pas une seconde base faisant autorité. L’actionnabilité indique les conditions d’automatisation ou de décision humaine, jamais une permission d’écriture inter-système. Dans une simulation, le responsable d’un dossier documentaire peut lire l’assertion et produire une fiche pédagogique ; s’il découvre une erreur, sa correction de représentation ne révise pas automatiquement la source. Les références v6 et v9 sont présentées comme documents de version, sans hypothèse d’une compatibilité directe ni d’un déploiement effectif.

### Leçon 4 — Un dossier d’assertion conservant ses rôles

Une assertion atomique peut lier un sujet, une propriété et une valeur à des conditions d’application et à un support. Tester sa granularité revient à demander si chaque proposition indépendante peut être examinée avec des preuves pertinentes. « Le centre a accueilli trente personnes et leur a enseigné toutes les compétences » comprend au moins deux assertions ; le registre des présences peut soutenir le premier chiffre, non la réussite de tous. Dans un exercice fictif, représenter le chiffre, sa période, sa méthode d’observation et les exceptions. Représenter séparément le jugement sur la compétence et son protocole d’évaluation. Ne jamais qualifier automatiquement la seconde parce que la première est étayée.

Le rôle de la donnée explique à quoi sert la proposition. Une règle d’organisation peut fixer un seuil ; une observation indique une valeur ; une conclusion dérivée compare observation et seuil sous certaines hypothèses. Lier la règle et la mesure à une source propre et tracer le calcul. Examiner les divergences sans inventer de valeur de substitution. Une information indéterminée peut rester représentable à condition de préserver l’inconnue. Cette table est une méthode didactique ; les contrats et schémas de production du Framework diffèrent potentiellement selon version et ne sont pas reproduits ici.

### Leçon 5 — Construire une projection reproductible

Une bibliothèque fictive souhaite afficher des quantités mesurées à partir d’un ensemble d’assertions datées. La vue de lecture regroupe ces données par période, calcule un total et indique les éléments non comptés. Pour que le résultat soit reproductible, conserver le périmètre, l’identité de l’état d’origine, les règles de sélection, les unités et la méthode de calcul. Toute transformation doit rester explicable. Si un relevé porte sur une autre période, l’agrégat ne peut pas l’inclure silencieusement. R-076 décrit les projections dérivées comme non propriétaires et reliées à leur état, aux entrées déclarées de construction et à une possibilité de reconstruction.

Dans la simulation, deux versions du corpus sont disponibles. Une projection précise laquelle elle utilise ; l'autre peut conduire à un résultat différent. Ne pas écraser les sources depuis la vue de lecture afin d’obtenir artificiellement un total uniforme. Démonter l’agrégat en comparant les lignes sources et les opérations explicites. Une correction de calcul produit une nouvelle projection avec une trace distincte ; une correction de l’assertion doit être soumise au responsable de l’état. La preuve que la vue reproduit exactement les données choisies n'établit pas que toutes les données sont vraies.

### Leçon 6 — Séparer admission, reconnaissance et réutilisation

Pour réutiliser une connaissance, déterminer d’abord le contexte de lecture, le statut de l’information et l’autorité qui peut prononcer sa reconnaissance. Un travail préparatoire permet de collaborer sur des assertions incertaines ; la reconnaissance d’une référence dans une portée donnée relève d’une décision distincte. La présence d’une assertion dans un ensemble publié, une base de lecture ou une projection de cours ne lui confère pas automatiquement le statut de référence. La même proposition peut servir de matériau d’étude critique et ne pas être admissible comme donnée établie dans une autre tâche.

Exercice de conception : deux dossiers contiennent un chiffre identique mais l’un comporte une mesure étayée et l’autre une hypothèse. Une vue de travail doit préserver les deux statuts et permettre de repérer leur preuve. L’apprenant propose une décision d’admission en précisant qui est compétent, l’objet exact, les preuves et les motifs de refus. Lorsque le mandat d’une autorité n’est pas établi, aucune reconnaissance n’est simulée comme officielle. La réussite de l’exercice est de rendre chaque transition lisible. R-077 rappelle que la composition d’états ne fusionne pas les autorités ; la projection de cours reste sous sa responsabilité sans devenir l’autorité de l’assertion.

### Étude de cas 1 — Analyse du scénario initial

Une fiche fictive atteste que le service a distribué 18 documents le 10 avril, avec un relevé de remise. Une deuxième fiche suggère « les usagers sont satisfaits ». Le premier énoncé porte sur un événement contrôlable ; le second nécessite une mesure distincte. Les associer au même relevé ne rend pas la satisfaction prouvée.

**Analyse.** Les dix-huit remises concernent un événement documenté et la satisfaction une évaluation. Distinguer les sources et les critères. Un éventuel taux de satisfaction réclamerait un protocole et un dénominateur appropriés. La fiche garde la seconde assertion sous statut à examiner.

### Étude de cas 2 — Deux chiffres différents

Un relevé fictif indique 30 documents distribués en matinée ; un second affiche 47 distributions sur la journée. Une projection compare les deux et annonce un conflit, puis remplace automatiquement 30 par 47.

**Analyse.** Examiner temps, unité et mode de collecte ; les propositions ne se contredisent pas nécessairement. Les deux mesures gardent leur contexte et leur identité. Si elles portent sur des intervalles compatibles, un calcul dérivé peut comparer les valeurs en expliquant son hypothèse. La projection ne doit pas corriger un chiffre source. Un éventuel écart de méthode reste une inconnue documentée.

### Étude de cas 3 — Une empreinte impressionnante

Un fichier fictif est reçu dans une version dont l’empreinte correspond à celle annoncée. L’auteur d’un rapport attribue ensuite une « reconnaissance officielle » à toutes ses assertions parce qu’il peut relier l’empreinte au fichier. Certaines propositions n’ont pourtant pas de preuve pertinente.

**Analyse.** L’empreinte concerne le contenu comparé. R-077 distingue intégrité, authenticité, autorité, validation et exactitude. Il faut identifier la source, le périmètre de reconnaissance et les supports de chaque assertion. Le dossier peut être conservé comme matériau de revue dans un cadre autorisé, sans promouvoir les propositions. Une projection indique ces statuts plutôt que d'afficher un sceau général trompeur.

## 4. Atelier

Séparer le nombre distribué de la satisfaction, définir pour chaque énoncé objet, méthode, source, portée, statut et condition de révision. Faire vérifier les deux fiches par un autre participant. Ne pas écrire dans un registre.

### Exercice 1 — Granularité

Décomposer « la séance a eu dix participants et a été réussie ».

**Corrigé :** nombre de participants situé et jugement de réussite distinct. Chercher relevé de présence et preuve d’apprentissage ; les critères ne sont pas interchangeables.

### Exercice 2 — Rôle de donnée

Distinguer « seuil de 10 » et « mesure constatée de 8 ».

**Corrigé :** règle de seuil et observation typée ; la comparaison peut être une conclusion dérivée et doit conserver les sources. Le rôle ne crée pas l’autorité.

### Exercice 3 — Contexte

Deux relevés indiquent 12 et 15 sur des périodes différentes. Sont-ils contradictoires ?

**Corrigé :** pas nécessairement. Identifier unités, temps, périmètre, méthode ; conserver les deux valeurs et l’incertitude de comparaison.

### Exercice 4 — Intégrité

Le fichier reçu correspond au fichier attendu. Qu’est-ce que cela n’établit pas ?

**Corrigé :** authenticité de l’émetteur, autorité, validité ou exactitude factuelle ; ces assertions demandent leurs preuves.

### Exercice 5 — Provenances

Associer « support de l’assertion », « version de la méthode de fabrication », « instantané diffusé » aux provenances.

**Corrigé :** épistémique, construction, publication, selon R-077. Les trois ne se remplacent pas.

### Exercice 6 — Revue

Un état de travail est partagé entre relecteurs. Est-il une référence reconnue ?

**Corrigé :** non automatiquement. R-076 sépare statut d’artefact, validation et reconnaissance. Conserver la portée de la revue et les preuves.

### Exercice 7 — Projection

Une fiche dérivée affiche un total incorrect. Où intervenir ?

**Corrigé :** examiner les entrées et la règle de calcul ; corriger la projection si erreur dérivée, soumettre au propriétaire une source éventuellement erronée. Ne pas modifier son état depuis le rendu.

### Exercice 8 — Politique de lecture

Le document permet la lecture d’une assertion à un participant. Peut-il l’annoncer partout comme reconnue ?

**Corrigé :** non. La visibilité ne transfère ni statut épistémique ni mandat ; vérifier les restrictions de diffusion.

### Exercice 9 — Reproductibilité

Quelles informations garder avec un total calculé ?

**Corrigé :** références exactes des sources, version, sélection, unités, méthode, résultats et limites ; l’agrégat doit être explicable à partir des entrées.

### Exercice 10 — Actionnabilité

Une connaissance indique une action possible. Est-elle autorisée automatiquement ?

**Corrigé :** non. L’actionnabilité est une sémantique distincte d’une autorisation réelle ; le destinataire conserve son admission.

## 5. Traces

Conserver le relevé fictif, deux versions des assertions, les observations du second lecteur et la liste des vérifications qui manquent.

## 6. Délibération

Une connaissance imparfaite peut être utile à une recherche. À quelles conditions peut-on la communiquer sans qu’elle soit reçue comme référence reconnue ?

### Évaluation formative 1 — Assertion et preuve

Annoter quatre phrases dont règle, observation, hypothèse et conclusion. **Réponse attendue :** rôles distincts, unités/contextes, sources et questions non étayées. Critères : granularité, provenance, rôle, statut. Rétroaction : diviser toute phrase dont les parties demandent des preuves différentes.

### Évaluation formative 2 — Projection de lecture

Calculer dans une simulation un total des distributions sur une période commune. **Corrigé indicatif :** inclusion explicite des relevés, exclusion des autres périodes, somme expliquée, statut des données et résultat de lecture non propriétaire. Critères : reproductibilité, périmètre et limites.

### Évaluation formative 3 — Trois décisions

Décrire contrôle du contenu, revue de la preuve et reconnaissance dans un cadre fictif. **Réponse attendue :** contrôles séparés, mandat et décision qualifiée, preuve d’intégrité insuffisante pour reconnaissance. Rétroaction : aucune mention de référence officielle en l’absence de décision par l’autorité compétente.

## 7. Livrable

Deux fiches de connaissance réutilisables et un tableau de correspondance entre les distinctions pédagogiques et celles du document v6, avec mention séparée de v9.

### Projet d’application — Artefact conceptuel de suivi d’une bibliothèque

Construire un dossier papier de douze assertions fictives avec rôles, coordonnées, unités, sources, hypothèses et preuves. Fournir deux versions d’une assertion, une question de validation, un exemple de reconnaissance seulement proposée et une vue de calcul reproductible. Décrire les trois provenances, une condition de lecture et deux erreurs de promotion de statut à refuser. Aucun fichier canonique ni échange réel exigé.

**Grille proposée sur 20 :** assertions atomiques (4), preuves et provenance (4), statuts et autorité (4), vue et reproductibilité (4), correction et limites (4). 4 = complet et reproductible en simulation ; 2 = partiel ; 0 = absence ou contradiction ; 1 et 3 = intermédiaires motivés.

## 8. Révision

Contrôler la délimitation de l’assertion, sa provenance et la préservation des états ; vérifier que l’atelier ne prétend pas produire un artefact conforme ni une reconnaissance universelle.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Une connaissance promue par le rendu

Une bibliothèque fictive possède deux assertions de distribution, une hypothèse de satisfaction et une règle de seuil. Une vue affiche le total en mélangeant deux périodes, qualifie toutes les assertions de « reconnues » et annonce qu’une action suggérée peut modifier automatiquement un dossier externe.

**Questions :** 1. classer les rôles de données (4) ; 2. identifier la confusion entre preuve et statut (4) ; 3. construire une vue reproductible (4) ; 4. distinguer trois provenances (4) ; 5. corriger la conclusion d’action (4).

**Corrigé :** 1. observations, hypothèse, règle ; 2. rendu et statut d’artefact distincts de validation et autorité ; 3. sélection de période, références, unités, méthode ; 4. soutien, fabrication, publication ; 5. actionnabilité distincte de l’admission du propriétaire. Un point par identification, distinction, justification et limite de chaque question. La note proposée n’est pas une qualification officielle de Kristal.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA201.

## 9. Archive

Archiver la version pédagogique et les sources utilisées, noter quel contrat est à étudier pour une édition technique.

### Références reliées à la matrice éditoriale

- **R-075 — Kristal : infrastructure pour une connaissance fiable.** Présenter la finalité épistémique. Référence externe recensée ; texte et version française à vérifier avant publication. Référence : `https://medium.com/@boatbuilder610/kristal-the-next-infrastructure-layer-for-reliable-knowledge-and-for-developing-knowledge-556f2926db51`.
- **R-076 — Artefacts Kristal et statuts distincts en version 6.** Comprendre les statuts de la présentation v6. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Artifacts-Kristal.md`.
- **R-077 — Autorité, provenance et confiance en v9.** Séparer preuves d’autorité, construction et publication. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v9/Authority-Provenance-and-Trust.md`.

### Points ouverts avant publication

Choisir une version d’enseignement explicite sans fusionner les règles v6 à v11.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
