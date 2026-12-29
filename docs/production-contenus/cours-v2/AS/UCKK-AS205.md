# UCKK-AS205 — Écosystème numérique kOA : de la connaissance à l’action

**Voie :** Architecture sociotechnique. **Version :** V2 — rédaction pédagogique approfondie en français, à relire et valider. **Fiche de référence :** Complète.

Matière pédagogique approfondie en six leçons. Le registre et les ressources documentaires conservent leurs statuts. Les neuf sections suivent le format UCKK. Les leçons et activités proposées ne sont pas une instruction de déploiement ni une validation institutionnelle.

## 1. Orientation

L'écosystème numérique proposé par kOA cherche à soutenir plusieurs fonctions qui ne devraient pas être confondues : produire des connaissances, organiser une délibération, établir une orientation, gérer les actions et conserver un retour utile à l'apprentissage. Ce cours explique comment des composants distincts peuvent coordonner ces fonctions tout en restant responsables de leurs propres états.

Les descriptions de [R-037] précisent notamment que certains contrats correspondent à une cible ou à une voie d'intégration datée. L'étude de l'architecture ne doit pas être confondue avec une confirmation de toutes les connexions en production.

**Objectifs du registre :**

- expliquer l’écosystème numérique
- relier ses couches
- identifier ses modules
- décrire son usage institutionnel

## 2. Concepts

- **Écosystème numérique :** ensemble de composants et contrats coordonnant plusieurs fonctions, sans qu'un outil soit nécessairement l'autorité sur tous les états.
- **Couche fonctionnelle :** regroupement conceptuel de responsabilités selon leur objectif.
- **État de référence :** information qui relève de l'autorité d'un propriétaire désigné.
- **Cycle de vie :** succession de transitions et conditions propres à un objet ou une opération.
- **Contrat :** définition explicite d'une interaction, avec versions, attentes, autorisations et résultats.
- **Mémoire :** transformation de traces et retours d'expérience en ressources consultables et réutilisables.

## 3. Matière canonique

### Leçon 1 — Cartographier les fonctions plutôt que dresser une liste de logiciels

Pour comprendre une architecture, partir des opérations que la communauté doit accomplir. Le groupe doit documenter une question, rendre ses arguments accessibles, établir un choix, suivre les responsabilités et apprendre des résultats. Ce sont des fonctions distinctes. Une interface peut en présenter plusieurs sans les posséder ni les rendre équivalentes.

Le cycle de vie présenté dans [R-037] permet de situer des composants : EncyKlopedia contribue à l'acquisition; Kristal porte les états de connaissance structurée dans son périmètre; Konnaxion intervient dans la délibération et les décisions civiques; Orgo prend en charge les états du travail représenté sous son contrôle; UCKK peut utiliser des connaissances dans un contexte de formation. Ce découpage soutient la clarification des responsabilités. Le contexte daté du document distingue les intégrations actuellement déclarées des contrats cibles.

Le document de cycles de vie [R-037] distingue interaction entre propriétaires, délibération vers travail, acquisition vers connaissance et projection, activation locale et présentation d'espaces. Son cadrage daté du 12 décembre 2026 précise que Daat constitue la frontière d'interopérabilité avec des systèmes externes et qu'aucune connexion Daat n'était alors active selon la déclaration de l'opérateur. Les interactions internes ne passent pas obligatoirement par Daat. C'est une portée documentaire datée, pas l'état actuel d'un réseau. Représenter chaque chaîne et ses propriétaires séparément. [R-033] est une notice, non une lecture intégrale de l'article.

### Leçon 2 — Relier les cycles sans faire circuler silencieusement l'autorité

Une décision produite dans un système peut devenir une demande de travail dans un autre. Les deux états gardent des autorités et cycles distincts. L'envoi d'une décision n'établit pas que le travail a été exécuté; une transition de traitement peut être refusée ou ne pas être admissible. L'architecture établit donc des échanges explicites : proposition d'interaction, identification et autorisation, admission, traitement dans le périmètre du destinataire, reçu ou résultat, rapprochement.

De même, l'acquisition d'un document n'est pas sa validation. Sa mise en forme logique ne le reconnaît pas automatiquement comme une connaissance de référence. Une vue consommée par UCKK peut dériver d'un état sans changer le statut de la source. Le maintien de ces frontières rend possible la correction des erreurs et la vérification de ce qui a réellement eu lieu.

[R-037] décrit une décision finalisée de Konnaxion, le profil versionné `governance.decision.execute/1.0.0`, des objets de travail Orgo et, lorsque pertinent, un retour d'impact vers Konnaxion par `accountability.impact.publish/1.0.0`. Ces identifiants sont des références documentaires, non des instructions d'exécution ni preuves d'adaptateurs actifs. Le destinataire authentifie, autorise et admet selon ses règles. Le retour permet un rapprochement sans céder la propriété de l'état d'origine. Distinguer demande envoyée, transition acceptée et résultat observé.

### Leçon 3 — Faire du retour d'expérience une nouvelle capacité

Une organisation capable d'exécuter des tâches mais incapable de documenter ses réponses réapprendra des choses qu'elle savait déjà. La couche de mémoire et apprentissage [R-096] propose une mémoire active : les actions donnent lieu à des traces, les traces permettent une rétroaction, et la réflexion sur cette rétroaction peut améliorer la prochaine action.

Il reste à identifier le responsable de chaque trace et sa portée. Une observation issue d'une activité peut informer une nouvelle connaissance; elle ne devient pas de ce seul fait une vérité générale. L'équipe doit examiner ses conditions, la comparer aux objectifs et faire relire les conclusions si nécessaire. Les décisions modifiées gardent leur version antérieure et leur motivation.

La couche conceptuelle mémoire/apprentissage [R-096] relie traces d'exécution, résultats, erreurs, retours et connaissances réutilisables. Elle nourrit sens structuré, validation, délibération, exécution et interface. La couche est non normative : elle ne définit pas un format imposé. Dans un exercice, distinguer résultat de tâche, explication de réussite ou d'échec, modification proposée et décision d'adoption future. Un retour peut être utile sans être promu automatiquement au canon. La mémoire doit permettre réexamen et transmission sans accumulation disproportionnée.

### Leçon 4 — Suivre une décision à travers les frontières

Une assemblée fictive recommande la réorganisation d'un catalogue. Pour transformer la recommandation en travail, qualifier sa portée : avis ou résultat finalisé sous mandat autorisant une demande ? [R-037] présente un cycle où une décision finalisée est transmise par un profil explicite à Orgo. Le système opérationnel possède les objets de travail qu'il crée sans remplacer la décision civique ni la connaissance qui motive l'action.

Dessiner quatre objets : proposition, décision qualifiée, demande de travail, résultat opérationnel. Associer propriétaire, provenance, version, critère de changement et état. Une demande peut être refusée si elle ne respecte pas l'autorité ou l'admission du destinataire. Ne pas déduire d'un envoi que le travail est terminé. Le retour peut alimenter une mémoire ou un tableau de responsabilité, sans réécrire la décision originale. La simulation utilise le vocabulaire documentaire sans appeler un profil réel. L'apprenant doit pouvoir reproduire ces distinctions dans une architecture différente.

Dans le modèle, distinguer aussi la réponse au mandat de la preuve d'une amélioration du catalogue : même une réalisation conforme doit pouvoir être évaluée dans son contexte d'usage.

### Leçon 5 — Acquisition, reconnaissance et projection

[R-037] présente acquisition de sources et référents candidats, transformation vers état Kristal, Working Exchange, validation et reconnaissance selon le contexte, Reference Exchange reconnu et projections de lecture. Ces étapes ne garantissent pas l'usage opérationnel des connexions mentionnées. Le périmètre déclaré au 12 décembre 2026 limite l'interprétation des routes Daat et adaptateurs historiques.

Construire une séquence : repérer une notice, préparer une proposition référencée, vérifier conditions d'utilisation, soumettre à revue, conserver statut et produire une représentation de consultation si autorisée. La projection n'est pas l'autorité canonique. Une ressource inexaminée peut rester un matériau de travail sans reconnaissance automatique. Le lecteur doit identifier contenu source et portée de la version. Ces distinctions empêchent une interface de transformer une proposition incertaine en savoir légitime. Une carte fonctionnelle sépare étapes, acteurs, objets et permissions, ainsi que conditions permettant de reprendre l'activité après une interruption.

L'apprenant précise ce qui change lors d'une révision du référent et ce qui reste attaché à la décision de reconnaissance de la version précédente.

### Leçon 6 — Fermer la boucle par l'apprentissage

Une tâche terminée peut ne pas résoudre le besoin : document inaccessible, règle mal comprise ou dépendance nouvelle. [R-096] décrit la transformation des traces, erreurs et retours en capacité réutilisable. Associer au résultat un identifiant, critères initiaux, observations, écarts, limites et proposition de suite. Séparer observation et conclusion : « trois personnes trouvent la fiche » ne signifie pas « tout public peut utiliser le catalogue ».

L'équipe peut proposer une règle ou ressource, mais sa reconnaissance appartient à l'instance appropriée. Comparer versions et prévoir abandon d'une amélioration. Le retour nourrit connaissance, délibération et travail futur sans effacer les erreurs. Minimiser les renseignements personnels et garder les preuves nécessaires. La mémoire ne se mesure pas au nombre d'enregistrements : demander à une autre équipe de reprendre un problème similaire. Si elle reconstruit tout le contexte, identifier les connaissances manquantes et corriger le dispositif. Une leçon tirée d'un incident ne devient pas automatiquement une règle d'organisation.

### Étude de cas 1 — Réorganiser une bibliothèque fictive

Une équipe souhaite améliorer le classement de guides pédagogiques. Elle acquiert des exemples de catalogues, précise leurs sources et organise les observations. Une assemblée compare quatre structures et recommande un essai. Le service responsable transforme ensuite l'orientation autorisée en tâches : préparer une classification, relire les notices et mesurer le temps nécessaire pour retrouver une ressource. Les observations sont documentées et la recommandation évolue. Cet exemple simule des fonctions de l'écosystème sans commander une intégration ou un outil particulier. Le résultat s'apprécie selon l'utilité du pilote, non la seule présence de chaque composant.

**Analyse du cas initial :** vérifier autorité de décision, admission du travail, résultat et retour. Une autre équipe doit pouvoir qualifier ce qui est reconnu et ce qui demeure proposé.

### Étude de cas 2 — Décision absente du travail

Une assemblée fictive produit un compte rendu consultatif. Un outil de suivi reçoit une demande de classement, sans mandat ni responsable. Le tableau affiche « action lancée ».

Distinguer avis, décision finalisée, demande et admission. Un avis ne confère pas un droit d'écriture. Le modèle [R-037] distingue rôle civique et travail opérationnel. Identifier l'autorité susceptible de qualifier la demande, noter l'état et le retour. Une transmission ne contourne pas un refus. Aucun profil réel n'est utilisé.

### Étude de cas 3 — Mémoire sans apprentissage

Un collectif fictif conserve tous les comptes rendus, mais les nouvelles équipes redécouvrent les critères. Les documents sont disponibles sans décisions et raisons repérables.

Selon [R-096], stocker ne suffit pas. Préparer fiche de décision, preuves utiles, version et leçon de retour distincte d'une règle adoptée. Tester si un pair comprend les critères et formule une objection. Préserver les informations nécessaires sans publier les notes individuelles. Toute mise à jour du canon exige revue.

## 4. Atelier

Tracer une carte à cinq fonctions pour le cas proposé. Pour chaque fonction, préciser l'objet dont elle est responsable et l'information précisée à l'étape suivante. Décrire une interaction entre deux rôles, avec émission, réception, condition d'acceptation, traitement, résultat et rapprochement. Simuler l'absence d'un résultat et préciser la différence entre « inconnu », « refusé » et « effectué ».

### Exercice 1 — Cycles

Différencier acquisition, décision et travail.

**Corrigé :** sources/propositions, délibération/autorité, action/objet de travail et résultat. Relier par demandes et traces sans fusionner les propriétaires.

### Exercice 2 — Daat

Le périmètre de [R-037] du 12 décembre prouve-t-il une connexion active aujourd'hui ?

**Corrigé :** non. Il indique une frontière externe et aucune connexion active alors déclarée. Vérifier état et contrats. Pas d'intermédiaire universel interne.

### Exercice 3 — Avis

Une assemblée recommande une option. Est-ce un ordre ?

**Corrigé :** non sans mandat et finalisation. Identifier la compétence et portée avant toute demande au propriétaire.

### Exercice 4 — Retour

Orgo reçoit une demande mais aucun résultat confirmé. Quels états ?

**Corrigé :** demande, admission si connue, travail et résultat distincts. Rapprocher par trace autorisée ; ne pas déclarer succès.

### Exercice 5 — Profil

Que désigne un identifiant de profil versionné ?

**Corrigé :** référence à un contrat à examiner, non preuve d'adaptateur actif ni permission. Vérifier versions et politique.

### Exercice 6 — Acquisition

Notice repérée, texte non consulté. Statut ?

**Corrigé :** source candidate, contenu et adaptation à vérifier. Ne pas produire de citation ni reconnaître une proposition non étayée.

### Exercice 7 — Projection

Un affichage rend accessible une connaissance. Détermine-t-il son autorité ?

**Corrigé :** non. Identifier état source, provenance, statut et domaine de reconnaissance. Présentation distincte.

### Exercice 8 — Mémoire

Une tâche est terminée, besoin non vérifié. Que consigner ?

**Corrigé :** résultat de tâche, critère de besoin, preuve, écart et prochaine vérification. Ne pas confondre production et utilité.

### Exercice 9 — Révision

Une observation contredit une décision passée. Comment conserver ?

**Corrigé :** observation et contexte, version concernée, modification proposée, décision de revue et historique. Aucun remplacement silencieux du canon.

### Exercice 10 — Reprise

Proposer un test de mémoire collective.

**Corrigé :** un pair explique question, décision, résultat, raisons, limites et prochaine étape depuis le dossier ; signale les liens manquants. Pas de certification d'infrastructure.

## 5. Traces

Conserver la carte, les états simulés, les références des contrats étudiés et les résultats attendus et observés de la simulation. Distinguer les engagements des composants décrits dans la documentation et les hypothèses de la simulation.

## 6. Délibération

Pourquoi la décision et l'action devraient-elles préserver des états distincts? La multiplication des systèmes est-elle une fin? Quand l'intégration augmente-t-elle ou réduit-elle la responsabilité des autorités concernées?

### Évaluation formative 1 — Propriétaires

Construire carte décision/demande/action/retour. **Corrigé :** objets qualifiés, propriétaires, contrat, admission et retour indépendants. Rétroaction : supprimer les flèches supposant une écriture directe. Critères : mandat, frontières et états.

### Évaluation formative 2 — Acquisition et projection

Comparer notice, état de préparation, validation/reconnaissance, projection. **Réponse :** étapes et statuts distincts, preuve source et portée de projection. Critères : pas de vérité par affichage ni de déploiement inféré.

### Évaluation formative 3 — Apprentissage

Trois demandes ont un résultat, deux une information insuffisante. **Corrigé :** cinq traces qualifiées, limites et charges, amélioration soumise à revue. Critères : utilité, réutilisation, confidentialité.

## 7. Livrable

Une cartographie fonctionnelle de l'écosystème, un exemple de cycle de vie documenté et une fiche de retour d'expérience, avec une distinction des connexions réelles à vérifier et des interactions purement proposées.

### Projet d’application — Du besoin à la mémoire

Concevoir une réorganisation de médiathèque fictive : carte des propriétaires, deux sources et statuts, proposition, délibération, décision qualifiée, demande autorisée dans le scénario, événements, résultat et retour. Simuler refus et résultat incomplet. Créer dossier de reprise et projection avec version source. Préciser l'inspiration [R-037] et [R-096] et les vérifications nécessaires. Aucune connexion réelle.

**Grille proposée sur 20 :** carte (4), connaissance (4), mandat/frontières (4), exécution/retour (4), mémoire et limites (4). 4 = cohérent et testé, 2 = partiel, 0 = absent/contradictoire, 1 et 3 = intermédiaires justifiés.

## 8. Révision

**Évaluation prévue au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Critères formatifs : qualité du découpage fonctionnel, identification des propriétaires d'état, compréhension des transitions, distinction entre connaissance et autorisation et pertinence de la mémoire.

### Évaluation finale — Cycle incomplet

Un collectif fictif dispose d'une notice non examinée, d'un avis, d'une demande de travail transmise sans résultat et d'un tableau de publication. Le compte rendu annonce succès sans preuve que le besoin est satisfait.

Questions : 1. qualifier connaissances (4) ; 2. distinguer avis et décision (4) ; 3. décrire interaction sous contrat et états (4) ; 4. distinguer projection et canon (4) ; 5. proposer mémoire de retour (4).

**Corrigé :** notice candidate, source à vérifier ; avis non exécutoire sans mandat ; demande, admission, résultat propriétaire, retour ; affichage distinct, état source ; traces de résultat, écart, proposition, revue et test de reprise.

**Grille proposée :** quatre points par question pour exactitude, distinction, justification et limites. Pondération officielle préservée.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-AS205.

## 9. Archive

Archiver le schéma et la date des références techniques utilisées. Les propositions et exemples ne valent pas état courant démontré. Une mise en œuvre exige la lecture des contrats appropriés et la vérification du contexte effectif.

### Ressources documentaires et provenance

Références existantes de la matrice éditoriale. Une notice n’est pas une lecture intégrale. Les leçons sont une adaptation pédagogique originale en français, non une traduction officielle. Avant diffusion, vérifier les versions, le statut et les permissions des ressources.

- **[R-033] Qu’est-ce que l’écosystème numérique kOA ?.** https://medium.com/@boatbuilder610/what-is-the-koa-digital-ecosystem-7e5055f0b33b
  - Statut : Notice vérifiée ; texte original en anglais à traduire et valider avant diffusion. Titre français de travail.
  - Apport : Introduire l’écosystème
- **[R-037] Cycles de vie de kOA.** `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Lifecycle.md`
  - Statut : Référence de coordination datée, non garantie de déploiement ; extrait source consulté, adaptation française à valider.
  - Apport : Décrire les cycles distincts
- **[R-096] Mémoire et apprentissage.** `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/09_memory_learning.md`
  - Statut : Document d’orientation, non normatif
  - Apport : Relier l’action à la mémoire
