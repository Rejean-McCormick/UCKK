# UCKK-KOA101 — Introduction à l’écosystème digital kOA

> **Statut :** matière pédagogique approfondie V2, proposition à valider. Cours avec atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Présentation globale du kOA Digital Ecosystem comme infrastructure numérique de connaissance, délibération, décision, exécution et mémoire.

Imaginez une communauté qui connaît un problème, décide d’une solution mais perd du temps entre la recherche, l’action et la transmission de ses résultats. L’écosystème numérique kOA propose d’organiser ces fonctions sans donner à un outil informatique le pouvoir de les confondre. On apprendra à repérer les responsabilités avant de chercher à connecter des composants.

**Objectifs du registre :**

- nommer les modules kOA.
- expliquer le pipeline complet.
- distinguer plateforme et système opérable.
- situer kOA Digital Ecosystem dans le mouvement kOA.

## 2. Concepts

**État faisant autorité** : état dont un système porte la responsabilité de modification. **Projection** : représentation dérivée de cet état destinée à un usage précis. **Contrat** : engagement explicite et versionné entre deux participants. **Cycle de vie** : ensemble des transitions d’un objet, depuis sa création jusqu’à sa conservation ou son remplacement.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Le mouvement, l’établissement et les outils

La présentation du mouvement (R-033) et la séparation des fonctions (R-065) invitent à distinguer une finalité collective de ses moyens. UCKK porte une fonction d’apprentissage ; l’infrastructure numérique fournit des moyens d’acquisition, de raisonnement, de décision et de coordination ; les participants apportent leurs connaissances, jugements et actions. L’appartenance à un mouvement ne confère pas une permission sur un système. Inversement, installer une plateforme n’installe pas une institution légitime. Cette distinction rend possible le remplacement d’un outil sans abandonner automatiquement la mission collective.

R-065 distingue sept fonctions : mouvement, apprentissage, infrastructure, récit, contrôle éthique, légitimité collective et mémoire. L’intérêt du découpage est qu’une défaillance de l’une n’hérite pas du pouvoir de décider pour les autres. Une interface publique peut rendre une proposition intelligible sans la ratifier ; une archive peut préserver le récit d’une assemblée sans devenir l’assemblée. L’apprenant identifiera dans chaque cas le mandat et l'objet de responsabilité, plutôt qu’une simple organisation de menus. Dans R-033, nous disposons uniquement de la notice d’introduction : son titre n’autorise pas à reconstituer son texte. L’évaluation d’une infrastructure demande des contrats et des preuves de fonctionnement distincts de l'adhésion aux buts du mouvement. Une proposition utile peut être maintenue même si le composant initial disparaît, pourvu que ses preuves et conditions restent consultables.

### Leçon 2 — Les responsabilités distinctes

La carte R-064 attribue des états civiques à Konnaxion, le travail opérationnel à Orgo, l’acquisition à EncyKlopedia, les assertions et leur statut à Kristal, les projections pédagogiques et l’état du campus à UCKK. kOA-Linux compose certains profils opérationnels et Koali Spaces compose des présentations ; ni l'hébergement ni l'affichage ne transfèrent l’autorité des participants. Le rôle d’un composant se comprend mieux en décrivant les objets qu’il peut modifier, ceux qu’il peut consulter et ceux qui restent sous une autre responsabilité.

R-064, lu dans le corpus livré, distingue également Daat, frontière d’intégration externe, Interaction Kernel (noyau d’interaction, lorsqu’un contrat l’adopte), le moteur de paquets Kristal et l’agent local privilégié. Le propriétaire du paquet actif est le moteur Kristal ; l’agent local exécute une transition privilégiée étroite lorsque le profil l’exige, pas la décision de publier une connaissance. SemantiK Architect assume la réalisation linguistique sans recevoir d’autorité épistémique. La carte précise aussi des applications en supplément : OrKestra, projet de composition du 25 décembre, ne possède pas les états de travail, et Kosmark peut composer des packs de mondes sans posséder leur état. Ces ajouts datés n’équivalent pas à des qualifications opérationnelles. Dessiner la relation « consomme une projection » différemment de « peut modifier » limite les erreurs d'attribution.

### Leçon 3 — Suivre plusieurs cycles sans les fusionner

R-037 présente plusieurs parcours indépendants : acquisition puis structuration et reconnaissance de connaissance ; décision civique puis travail et retour des effets ; qualification et activation d’un paquet ; composition d’un espace de présentation. La séparation protège contre deux confusions : une source acquise n’est pas forcément validée, une tâche acceptée n’est pas forcément achevée. La vue d’ensemble doit donc montrer les événements, admissions et reçus entre propriétaires. Une connexion documentée historiquement ne devient pas une connexion active par sa seule présence dans un diagramme ; le document du 12 décembre 2026 précise notamment qu’aucune connexion Daat n’est active à cette date.

Dans R-037, le profil d’interaction explicitement adopté fait précéder toute mutation locale d’une vérification d’authentification, d’autorisation et d’admissibilité chez le destinataire. Un reçu, un résultat de requête ou un événement revient ensuite pour que l’émetteur puisse réconcilier son état. Le document nomme les profils `governance.decision.execute/1.0.0` et `accountability.impact.publish/1.0.0` pour le parcours civique-opérationnel ; ils sont des références à consulter, pas des promesses de déploiement. De même, une définition de composition Koali ne dit pas que les paquets de connaissance sont activés. Pour mener une simulation, annoter chaque liaison avec le statut « documentée », « hypothétique » ou « non vérifiée », et refuser d’inventer une étape intermédiaire obligatoire. Une liaison historique via Daat peut rester instructive sans être une route active.

### Leçon 4 — Cartographier sans créer de centre unique

La documentation R-064 et ses ajouts de décembre présentent une pluralité de propriétaires. Cette pluralité est une propriété logique, pas une obligation de multiplier les serveurs : plusieurs fonctions peuvent partager une infrastructure physique sans partager leurs décisions. Un diagramme mixant composants, responsables et données doit rendre ces trois dimensions visibles. Pour analyser une plateforme, commencer par trois colonnes : objet, propriétaire logique, consommateurs. Konnaxion possède par exemple son état civique ; Orgo son état de travail ; UCKK ses projections locales et l’état du campus. Un héritage de propriété serait une erreur si le même document est visible dans toutes les interfaces. L’administration de l’hôte répond à un autre mandat que la reconnaissance d’une assertion.

Prenons une carte pédagogique d’un atelier : le corpus des décisions, la liste des tâches et le dossier d’apprentissage sont trois objets. Une révision de la projection ne doit pas déclencher automatiquement une nouvelle décision civique. Une nouvelle lecture de la preuve peut au contraire conduire à une demande de révision adressée au propriétaire de la décision. La distinction entre demande et mutation assure que plusieurs outils peuvent collaborer sans redéfinir silencieusement leurs responsabilités.

### Leçon 5 — De l’admission à l’observation d’un résultat

Une chaîne de travail utile comporte des preuves situées aux frontières. Une requête contient un objet identifiable sous un mandat donné ; la réception indique le traitement prévu ; un résultat terminal et les observations permettent de savoir ce qui s’est effectivement passé. Si l’interface retourne seulement un état intermédiaire, la présentation du suivi doit le dire. R-037 décrit ce parcours de réconciliation lorsque le profil est adopté ; il ne s’agit pas d’une spécification exhaustive des messages. L'exercice modélise les étapes avec des fiches en papier plutôt que des interfaces imaginaires.

Supposons qu’un groupe délibère puis décide de demander un inventaire fictif. L’atelier simule l'admission de la demande au responsable du travail, une tâche ouverte et une preuve de réalisation. Un reçu de demande ne remplace pas le résultat d'inventaire. Si une boîte d’admission est indisponible, conserver une trace de l’écart et une condition de reprise, plutôt que supposer l’achèvement. Le compte rendu civique peut inclure l’état connu et les incertitudes. À l’université, le même scénario sert d’étude de cas, mais une erreur dans sa représentation doit être corrigée dans la projection sans écraser le dossier d’origine.

### Leçon 6 — Travailler avec des documents de versions différentes

Un instantané de documentation permet d’étudier un état daté, non de garantir l’état vivant du système. La carte R-064 juxtapose une description générale et des suppléments ; R-037 distingue un trajet historique et une portée courante déclarée à une date précise. Préparer un dossier d’architecture consiste donc à relever la date, les termes du contrat, la portée, les inconnues et les éventuels conflits documentaires. On n’assemble pas les descriptions de versions différentes comme si elles constituaient une spécification nouvelle. L’identité d’un propriétaire peut demeurer tandis que ses interfaces et preuves de compatibilité changent.

En formation, une carte comportant une liaison de version non vérifiée doit l’indiquer avant d’être utilisée dans l’atelier. La validation du modèle se limite aux responsabilités et à l’interprétation documentées ; la qualification d’une implémentation serait un autre exercice avec composants précis, environnements et résultats de tests. Le rendu de la carte n'est pas une preuve de déploiement. Un inventaire qui garde séparés la cible, la description courante et la preuve observée permet de réviser les cours lorsque de nouveaux instantanés arrivent, sans effacer leur provenance.

### Étude de cas 1 — Analyse du scénario initial

Un quartier débat de l’aménagement d’un terrain vacant. Dans une simulation, trois observations documentées deviennent des propositions de connaissance, le groupe publie un choix motivé, le responsable attribue deux tâches, puis le résultat mesuré revient au dossier civique. La réunion reste distincte du suivi du travail. L’équipe UCKK en tire un cas d’étude : sa projection ne modifie ni la décision civique ni les observations recueillies.

**Analyse.** La proposition et la décision ne se confondent pas ; l’attribution de tâches non plus avec la mesure de l’effet. La carte relie chaque objet à un propriétaire et attribue au dossier d’apprentissage une fonction de projection. Le succès simulé est évalué sur la lisibilité des rôles et des preuves, pas sur la conformité d'un logiciel réellement déployé.

### Étude de cas 2 — Deux activations qui se ressemblent

Une équipe fictive présente une galerie d’artefacts par une composition d’interface et constate qu’une vue nouvelle est active. Une autre prétend en déduire que le paquet de connaissance correspondant est devenu actif sur l’hôte et que ses assertions sont reconnues. À partir de R-064 et R-037, distinguer les domaines : composition visuelle, vérification/compatibilité d’un paquet, état actif et reconnaissance épistémique.

**Analyse.** Une présentation réussie indique au mieux l’état de présentation. Un paquet nécessite sa propre qualification et admission ; une assertion reconnue exige son propre statut et une autorité située. Inscrire les trois reçus ou sources de lecture à retrouver. Ne pas faire intervenir l’agent hôte pour obtenir la reconnaissance d’une assertion. Dans cette simulation, les résultats des deux autres domaines restent inconnus. La projection peut afficher une information prudente plutôt qu'une garantie.

### Étude de cas 3 — Une ancienne liaison demeure sur la carte

Le manuel fictif d’un campus cite un trajet historique d’acquisition comportant Daat. L’équipe prépare un atelier où elle rend Daat obligatoire pour tout échange interne. Or R-037 déclare qu’au 12 décembre aucune connexion Daat n’est active ; R-064 rappelle le report de relations historiques et le besoin de contrats effectivement adoptés.

**Analyse.** Corriger la légende et conserver l'ancien chemin comme état historique. Décrire Daat en tant que frontière d’intégration externe, indépendamment de la preuve d’une connexion. Pour l’atelier, remplacer le transport imaginaire par des fiches d’envoi entre responsabilités explicites. Les participants peuvent ensuite indiquer les contrats à examiner si une vraie intégration devait être réalisée. L’exercice est réussi quand personne ne confond absence de preuve de déploiement et inexistence du projet.

## 4. Atelier

Dessiner six boîtes (sources, connaissances, consultation/décision, travail, mémoire, apprentissage). Nommer les propriétaires documentés et détailler un passage : objet transmis, condition d’admission, événement final et refus possible. Marquer en pointillé les liaisons proposées ou non vérifiées.

### Exercice 1 — Nommer les responsabilités

Attribuer dossier civique, tâche et dossier de cours aux trois propriétaires décrits.

**Corrigé :** Konnaxion, Orgo, UCKK pour leurs domaines respectifs. Une interface peut afficher les trois par des projections ; ce rôle de lecture ne transfère aucune propriété.

### Exercice 2 — Fonction ou institution

La disparition d’un écran supprime-t-elle le mouvement ou la légitimité d’une assemblée ?

**Corrigé :** non par elle-même. Les fonctions de récit, infrastructure et légitimité sont distinctes ; reconstituer l'accès aux traces et suivre les procédures de responsabilité compétentes.

### Exercice 3 — Séquence d'admission

Représenter l’envoi autorisé d’un objet vers son destinataire.

**Corrigé :** état chez l’émetteur, contrat explicite, admission chez le récepteur, action locale, reçu ou événement, réconciliation. La séquence de R-037 est un parcours documenté lorsqu’un profil est adopté.

### Exercice 4 — Rendu et modification

Une fiche UCKK affiche le résultat d’un dossier Orgo. Indiquer ce qui peut être modifié localement.

**Corrigé :** la projection et les données pédagogiques relevant d’UCKK, pas l’état du travail Orgo. Une correction de ce dernier doit être adressée à son propriétaire au moyen d’une voie admissible.

### Exercice 5 — Signal et résultat

Une requête fictive reçoit un accusé de réception. Peut-on écrire « effet observé » ?

**Corrigé :** non. Noter l’état intermédiaire, la preuve terminale attendue et le responsable de réconciliation. Le résultat réel du travail reste inconnu.

### Exercice 6 — Activation

Distinguer activation d’espace et activation de paquet de connaissance.

**Corrigé :** la première concerne composition et présentation ; la seconde l'état du paquet vérifié par son propriétaire. Joindre des preuves distinctes, sans supposer reconnaissance épistémique.

### Exercice 7 — Hôte et autorité

L’hébergement d’une application par kOA-Linux crée-t-il l’autorité sur les dossiers de cette application ?

**Corrigé :** non automatiquement ; R-064 distingue composition opérationnelle et responsabilités métier. Le propriétaire de l’hôte se limite à son mandat de plateforme.

### Exercice 8 — Route historique

Une route Daat figure dans un document ancien. Formuler une annotation correcte.

**Corrigé :** « trajet historique, état déployé à vérifier ; aucune connexion active déclarée au 12 décembre 2026 dans R-037 ». N’en déduire ni usage obligatoire ni suppression définitive.

### Exercice 9 — Documentation ou test

Un manuel indique un profil. Quelle preuve manque pour annoncer que l’échange fonctionne ?

**Corrigé :** version exacte, adoption du contrat, essai qualifié chez les participants et reçu réconcilié. Le manuel seul est insuffisant ; le test fictif éclaire seulement le modèle.

### Exercice 10 — Cartographier un retour

Le groupe civique veut connaître un résultat de tâche. Dessiner une relation annonçant le statut.

**Corrigé :** retour documenté du propriétaire Orgo vers l’état d’impact Konnaxion lorsque le contrat applicable l’autorise. La lecture de l’impact ne fait pas de Konnaxion l’administration d’Orgo.

## 5. Traces

Conserver une première carte, une version révisée et un tableau expliquant chaque changement de flèche et le document qui le motive.

## 6. Délibération

Une organisation voudrait centraliser tous les états pour simplifier l’administration. Quels avantages apparents et quelles pertes de responsabilité en résulteraient ? Défendre une simplification compatible avec les frontières du système.

### Évaluation formative 1 — Trois colonnes et deux limites

Faire une carte d’objet, propriétaire logique et consommateurs pour quatre objets dont une preuve de connaissance. **Réponse attendue :** identifier les domaines distincts et deux actions interdites par confusion de rôle. Rétroaction : recoder les flèches de lecture et demande séparément des mutations ; aucun besoin de connaître une adresse technique. Critères : 4 propriétaires clairs, 2 confusions rectifiées, provenance de la carte.

### Évaluation formative 2 — Un cycle inachevé

Simuler un signal civique admis mais sans résultat de travail. **Corrigé indicatif :** marquer les états connus, le résultat inconnu, la personne responsable d'examiner le reçu et la condition d'une reprise. Le dossier de cours peut rendre compte du cas sans inventer une preuve. Critères : statut, frontière, retour et limite ; refaire l’exercice si la réception est comptée comme effet.

### Évaluation formative 3 — Lecture de version

Comparer les deux formulations « trajet historique avec Daat » et « aucune connexion active au 12 décembre ». **Réponse attendue :** elles peuvent coexister : l’une décrit une architecture historique, l’autre une déclaration de portée. Réviser le commentaire et conserver les deux sources. Critères : date, statut, distinction documentaire et inconnues de déploiement.

## 7. Livrable

Carte commentée d’une page, légende des états et chaîne narrative complète d’un problème à son apprentissage. Marquer ce qui est simulé.

### Projet d’application — Carte d’un mini-écosystème fictif

Concevoir le parcours d’une proposition de quartier et sa réutilisation dans un apprentissage. Fournir : une carte de cinq états au moins ; les propriétaires et limites ; un cycle de décision et de travail simulé avec reçu et preuve terminale ; une projection de cours ; un inventaire des liaisons documentées, à vérifier ou exclues. Ajouter une panne simulée et une possibilité de correction, sans exécution à distance ou accès à un service.

**Grille formative proposée sur 20 :** responsabilités (4), cycle et preuve (4), projection et indépendance (4), lecture versionnée des sources (4), argumentation et limites (4). Par dimension, 4 = complet et éprouvé en simulation ; 2 = partiel ; 0 = absent ou contradictoire ; 1 et 3 = niveaux intermédiaires justifiés. Les critères sont proposés et ne remplacent pas les modalités du registre.

## 8. Révision

Vérifier que tout état modifiable a un responsable, que chaque transition a un contrat ou une question ouverte, et que le parcours ne suppose aucun outil déployé sur la seule foi de R-037.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Le portail universel

Un portail fictif veut gérer les tâches, les décisions, l’identité des assertions et la présentation des cours. Il affirme qu’un rendu réussi valide les connaissances et qu’une requête admise prouve l’exécution. Il inscrit également tout échange interne sur une route Daat d'un ancien schéma.

**Questions :** 1. identifier quatre propriétés et leurs responsables (4) ; 2. expliquer trois distinctions d’état (4) ; 3. proposer un échange simulé avec réconciliation (4) ; 4. corriger l’usage de la route historique (4) ; 5. préparer une projection et ses avertissements (4).

**Corrigé indicatif :** 1. états civiques, travail, assertions Kristal et projection de campus séparés ; 2. reçu/résultat, rendu/autorité, intégrité/reconnaissance ; 3. contrat versionné, admission, mutation locale, reçu terminal ; 4. état déclaré daté et adoption de contrat à confirmer, aucune route obligatoire inventée ; 5. projection de lecture citant source, version, statut et limites, correction adressée au propriétaire. Attribuer pour chaque question un point pour l'identification, un pour la justification, un pour la correction et un pour la reconnaissance de la limite. Les exemples fictifs ne certifient ni version opérationnelle ni intégration.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA101.

## 9. Archive

Archiver la carte et les hypothèses non vérifiées ; enregistrer les identifiants des sources et la date d’extraction plutôt que diffuser une carte supposée actuelle indéfiniment.

### Références reliées à la matrice éditoriale

- **R-033 — Qu’est-ce que l’écosystème numérique kOA ?.** Lecture d’introduction. Référence externe recensée ; texte et version française à vérifier avant publication. Référence : `https://medium.com/@boatbuilder610/what-is-the-koa-digital-ecosystem-7e5055f0b33b`.
- **R-064 — Composants de l’écosystème et propriétaires des états.** Repérer les systèmes et leurs responsabilités. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components.md`.
- **R-065 — Séparation des fonctions du mouvement et de ses outils.** Distinguer mouvement, institution et infrastructure. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/00_separation_of_functions.md`.
- **R-037 — Cycles de vie de kOA.** Suivre un cycle d’interaction documenté. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Lifecycle.md`.

### Points ouverts avant publication

Carte d’entrée illustrée, avec état réel des composants.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
