# UCKK-KOA211 — SwarmCraft : coordination distribuée humains-agents-outils

> **Statut :** matière pédagogique, version V2 approfondie proposée, non validée. Cours approfondi autonome ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Étudier la coordination distribuée entre humains, agents, outils, tâches, mémoires et contraintes de gouvernance.

La coordination de plusieurs humains, agents et outils ne doit pas rendre chacun incapable de comprendre l’action effectivement menée. Le cours porte sur des délégations bornées, des preuves partageables et des conditions d’arrêt.

**Objectifs du registre :**

- coordonner plusieurs agents.
- garder la responsabilité humaine.
- orchestrer les tâches.
- prévenir la dérive automatique.

## 2. Concepts

**Agent** : participant ou composant qui exécute une tâche bornée. **Délégation** : attribution contrôlée de la capacité d'agir. **Contrainte de lecture** : politique d’admissibilité des connaissances utilisées. **Télémétrie** : traces d’activité observables. **Arrêt** : suspension d’une action sous une condition explicite.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Découper des tâches sans distribuer l’autorité

R-095 positionne SwarmCraft comme une capacité d’exécution gouvernée, distincte de la décision civique, de l’autorité du travail d’Orgo, de la reconnaissance épistémique et de l’activation du système. Cela invite à séparer les responsabilités de préparation, exécution et contrôle. Un responsable attribue un travail borné à une personne ou un composant qui peut effectuer ce travail, sans lui transférer le pouvoir de choisir la finalité. Les entrées et sorties attendues de chaque tâche sont explicitées pour éviter qu’elles se redéfinissent automatiquement.

Cette distinction implique qu'un essaim pédagogique n'est ni une assemblée souveraine ni une somme de programmes auxquels on aurait donné toutes les permissions humaines. R-095 précise que l'exécution doit satisfaire la politique de lecture, la politique de déploiement et les conditions d'admissibilité du parcours de travail. Pour chaque tâche, on convient donc d'un périmètre : objet à traiter, version de l'entrée, durée maximale, moyens autorisés, résultat attendu et destinataire responsable. Un premier agent peut extraire les expressions d'un dossier sans être autorisé à publier ce dossier ; un second peut relever les ambiguïtés sans choisir la définition officielle. Le troisième reçoit seulement les résultats utiles à sa synthèse. Le quatrième ne possède pas nécessairement les droits des trois autres. Cette distribution réduit l'exposition du matériel et facilite l'imputation d'une erreur. Elle ne dispense pas le responsable de définir l'objectif et de prévenir les incompatibilités entre les tâches.

### Leçon 2 — Conserver les statuts dans les échanges

Une tâche peut utiliser une connaissance admissible selon les politiques applicables. Selon R-095, la consommation d’un artefact n’autorise pas la promotion silencieuse d’un contenu de travail ou contesté en référence reconnue. R-074 distingue actionnabilité et autorité humaine dans la version 6 : classifier un calcul comme automatisable n’est pas conférer la permission de modifier un système. Quand plusieurs agents collaborent, leur mémoire de travail conserve la provenance et la portée des résultats ; une observation nouvelle suit un parcours d’examen propre.

Conserver les références est particulièrement important lorsque plusieurs opérations transforment le même matériel. Une phrase issue d'un brouillon et reprise dans une synthèse demeure issue du brouillon, même si sa formulation devient plus fluide. R-095 exige que les artefacts reconnus et le matériel de travail gardent leur état épistémique ; les Runtime Packs et autres artefacts explicitement admissibles sont consommés sous conditions. L'essaim ne modifie pas les échanges de référence Kristal pour les faire correspondre à son résultat. Si le groupe découvre une contradiction, il produit une observation référencée, susceptible de déclencher une correction par le parcours gouverné approprié. De même, une suggestion automatique de traitement n'est pas un ordre. Les catégories de R-074 incluent l'examen humain, la décision humaine, le traitement manuel, l'interdiction et l'information insuffisante. Chacune a une suite différente ; l'incertitude ne doit pas être automatiquement résolue par le choix le plus facile à exécuter.

### Leçon 3 — Rendre la coordination réfutable

La responsabilité du travail demeure explicite dans le modèle Orgo R-091. Un agent renvoie les traces et résultats au propriétaire du travail ; il ne déclare pas seul le succès final. Une procédure d'arrêt est nécessaire : si une entrée est absente, si un accès n’est pas autorisé ou si deux agents proposent des résultats incompatibles, le traitement doit revenir à des conditions d’examen désignées. La simulation de ce cours ne suppose ni essaim opérationnel ni orchestration distribuée installée.

Un compte rendu de coordination n'est pas une collection de déclarations « terminé ». Associons chaque résultat à son entrée, à la méthode, à l'identifiant de la tâche et au périmètre d'autorité. Le propriétaire du dossier peut alors accepter la sortie, demander une correction ou interrompre les travaux. Le modèle d'Orgo décrit dans R-091 distingue l'acceptation d'une opération et son succès ; une nouvelle livraison du même message ne justifie pas un nouvel effet métier. Dans une simulation avec des fiches, l'arrivée du même avis d'achèvement ne crée donc pas deux glossaires reconnus. L'arrivée d'un avis incompatible pour le même travail déclenche un contrôle, non une simple substitution. R-091 décrit en outre, au 12 décembre 2026, une frontière externe Daat non activement raccordée : on n'ajoutera pas ce composant à la chaîne nécessaire sans preuve d'une telle intégration. Le diagramme de responsabilité du cours est une proposition de travail, non une topologie réseau vérifiée.

### Leçon 4 — Déterminer la suite autorisée d'une proposition

La classification de la capacité d'action doit apparaître au moment où l'agent reçoit une tâche et lorsque sa sortie déclenche une suite. R-074 v6 distingue les modes `automatic`, `human_review`, `human_decision`, `manual`, `prohibited`, `insufficient_information` et `not_applicable`. Ces modes ont chacun une signification propre : effectuer automatiquement une comparaison n'est ni interpréter un cas difficile, ni décider d'une exception, ni accomplir une opération réservée à un humain. Une tâche « examen humain » prépare les éléments d'appréciation à une personne désignée ; une tâche « décision humaine » exige une décision explicite avant la suite. Un traitement manuel peut lui-même produire une observation et un reçu.

Le document décrit ensuite le passage de l'actionnabilité à l'orchestration, au contrat explicite du propriétaire, au contrôle de l'autorité et de l'admission, à l'action chez le propriétaire, puis aux traces et nouveaux éléments. Cette séquence conceptuelle permet de repérer les sauts interdits : « la synthèse est bonne, donc publier » saute l'autorisation de publication et le contrôle du propriétaire cible. Dans une tâche sur le glossaire de cours, le public destinataire et la classification des notes ne sont pas changés par l'outil de synthèse. Modifions la simulation : si la provenance d'un extrait est inconnue, le statut d'information insuffisante conduit à suspendre son emploi, tout en autorisant éventuellement la préparation des autres entrées. Le responsable consigne ce périmètre partiel et ne présente pas directement l'ensemble comme prêt.

### Leçon 5 — Borner les relais et prévenir les effets cumulatifs

La collaboration distribuée crée des problèmes qui n'apparaissent pas dans une tâche isolée. Un résultat peut être remis plusieurs fois, être communiqué tardivement ou arriver après une modification de l'entrée. R-091 prévoit une livraison au moins une fois et la nécessité d'idempotence et de rapprochement. Le propriétaire des tâches et des opérations d'intégration gère le travail ; cela ne signifie pas qu'il puisse modifier la base d'un autre propriétaire. Il reçoit le retour, le corrèle et vérifie la destination. Le service effectuant une action conserve son autorité locale. R-095 limite également l'exécution de SwarmCraft à ses frontières d'admission et de privilège, notamment celles du contexte kOA-Linux.

Dans un atelier, on peut représenter un relais par une carte contenant une référence de tâche et une empreinte symbolique de son contenu. Deux cartes identiques pour une même tâche sont rapprochées ; deux contenus différents qui revendiquent la même identité sont signalés comme conflit. Un retour « reçu » indique que l'ordre ou le résultat a été admis, mais pas que toutes les vérifications sont conclues. Cette distinction évite de faire progresser silencieusement la coordination à partir d'un acquittement de transport. Une limite de deux tentatives ou de quinze minutes, choisie pour un exercice, prévient le cycle infini ; elle n'est pas un réglage documenté du produit. Le responsable examine la panne, choisit un nouveau périmètre ou met fin à la tâche.

### Leçon 6 — Évaluer la qualité d'une coopération, pas sa seule vitesse

L'efficacité d'un essaim n'est pas mesurable uniquement par le nombre de productions. Un groupe qui rédige cent définitions sans vérifier les références peut créer plus de reprises que le groupe qui traite dix définitions correctement. Pour comparer les deux procédés, on annonce une unité de travail identique, par exemple la définition examinée et accompagnée d'une décision motivée sur son admissibilité. On observe le nombre de reprises, de divergences détectées, de tâches bloquées par absence d'information, le temps écoulé et la capacité de la personne responsable à expliquer les sorties. Le journal doit indiquer les entrées exclues ; sans ce dénominateur, le taux d'accord serait trompeur.

La rapidité peut s'améliorer grâce à la préparation parallèle des sources, mais une revue indépendante ne doit pas être réduite à la répétition de la première conclusion. On organise une vérification distincte, puis on rapproche les résultats. R-095 positionne notamment le retour d'observations dans le parcours gouverné de connaissance ; un désaccord est donc utile s'il est présenté avec sa provenance, même s'il ralentit la publication. Un opérateur autorisé peut clore une séance en laissant des tâches ouvertes, avec leurs limites et motifs. Il serait alors possible à un autre participant de reprendre le travail contrôlé sans devoir faire confiance à une mémoire implicite. Les critères du cours évaluent cette continuité, les protections contre la dérive et le respect des responsabilités, non une capacité présumée de l'application installée.

### Étude de cas 1 — Analyse du scénario initial

Quatre rôles simulent la préparation d’un glossaire : le premier extrait les expressions à examiner, le deuxième vérifie les définitions, le troisième compose une synthèse, le quatrième contrôle les provenances. Un faux énoncé est injecté. Le groupe suspend la diffusion, compare ses preuves et retourne la proposition en correction plutôt que de l'admettre.

**Analyse.** Le glossaire fictif est scindé en quatre opérations : repérer, vérifier, synthétiser et examiner la provenance. Ce découpage évite qu'une seule sortie d'extraction fasse naître une définition reconnue. Si l'entrée injectée déclare à tort que « tous les artefacts compilés sont des références officielles », l'équipe peut la comparer à R-095. La compilation et la reconnaissance ne sont pas synonymes. La personne chargée de la provenance doit signaler la contradiction avec la référence, le travail de synthèse peut marquer l'expression à réexaminer et le responsable décide de la reprise autorisée. Les entrées indépendantes ne sont pas forcément perdues. La décision de suspendre concerne le périmètre contaminé, et la reprise garde la trace de la proposition rejetée. La sortie de la quatrième tâche ne doit pas être une modification du Kristal de référence : ce serait confondre l'exécution bornée et le parcours de reconnaissance.

### Étude de cas 2 — Inventaire d'outils en atelier municipal fictif

Un groupement fictif souhaite classer dix fiches de matériel : trois agents préparent le classement, vérifient les unités et rédigent un résumé. Une quatrième personne tient le registre du dossier. Le second agent trouve un document marqué « brouillon, quantités indicatives ». Le troisième voudrait réutiliser les quantités pour signaler qu'il faut immédiatement commander plus de matériel. Il n'existe ni inventaire confirmé ni mandat de commande dans l'atelier.

Il faut scinder la question technique du contrôle humain. Le groupe peut comparer les unités, identifier l'incertitude des quantités et fournir une proposition d'enquête ; il ne déduit pas de cette possibilité une autorisation de dépenser. Le responsable conserve le document de travail comme tel, indique le périmètre où les quantités sont incertaines et classe la suite comme information insuffisante ou examen humain selon la question. Il réunit des preuves complémentaires et désigne séparément l'autorité compétente. Le mode de décision ne change pas simplement parce qu'un agent est capable de produire un formulaire. Sous R-095 et R-074, ce résultat utile ne doit pas déclencher silencieusement la publication, la mutation d'un registre ou une action financière. Le traitement finit avec des réserves plutôt qu'avec une certitude artificielle.

### Étude de cas 3 — Double retour après interruption

Une association fictive prépare un calendrier d'activités avec un document unique, déjà distribué à deux agents. Dans l'atelier, une sortie portant la référence de tâche T-04 revient deux fois. Puis une troisième sortie portant le même identifiant modifie la date et ne renvoie pas à la version de document initiale. Le responsable ne dispose pas immédiatement de la nouvelle source. Un agent propose de conserver simplement le message le plus récent.

Les deux réponses identiques sont rapprochées comme duplicata. La nouvelle réponse modifiée constitue un conflit : son identifiant et son contenu ne suffisent pas à établir une révision autorisée. La tâche de synthèse dépendante est arrêtée sur le créneau concerné. Le responsable compare les versions, confirme la source autorisée ou redemande un travail explicitement versionné, puis transmet la correction avec sa preuve. R-091 distingue notamment l'acceptation de l'opération de son succès et prévoit des efforts de rapprochement ; le journal de l'atelier matérialise cette responsabilité. Le participant qui revient après l'interruption peut comprendre pourquoi la dernière réponse n'a pas été sélectionnée par défaut. L'examen se termine même si le conflit n'est pas encore résolu : une date contestée conservée comme telle est une meilleure sortie qu'une date publiée sans justification.

## 4. Atelier

Attribuer ces quatre cartes de tâches, fixer les entrées, les contraintes et les permissions. Simuler deux échanges et une interruption. Reprendre après un contrôle explicite du responsable ; le groupe peut simplement travailler avec des fiches papier.

### Exercice 1 — Séparer délégation et décision
Un agent extrait trois expressions d'un dossier de travail. La tâche lui donne le droit d'écrire une sortie dans l'atelier. Peut-il en déduire le droit de changer les définitions reconnues ?
**Corrigé :** Non. Extraction et écriture du résultat de tâche sont bornées ; la reconnaissance nécessite le parcours distinct du propriétaire et le maintien des statuts de source (R-095).

### Exercice 2 — Carte de travail
Rédiger une carte de tâche pour relever cinq expressions d'un document fictif sans modifier ce dernier.
**Corrigé :** Attendu : identifiant de tâche, responsable, référence/version du document, périmètre de lecture admissible, méthode de repérage, cinq expressions maximum avec emplacement et statut, résultat adressé au propriétaire ; interdiction de mutation et arrêt si document absent.

### Exercice 3 — Choisir un mode
Classer a) comparaison déterministe autorisée d'unités ; b) choix d'une exception réglementaire ; c) extrait sans provenance ; d) modification explicitement interdite de la base d'un autre propriétaire.
**Corrigé :** a) automatique sous conditions, b) décision humaine, c) information insuffisante, d) interdit. L'automaticité ne crée pas de permission (R-074).

### Exercice 4 — Tracer une observation
Un agent détecte une contradiction entre une fiche de travail et une référence reconnue. Proposer une sortie utile.
**Corrigé :** Consigner les deux identités/versions/statuts, les assertions contradictoires, la méthode et les limites ; soumettre l'observation au parcours gouverné. Ne pas éditer ni promouvoir directement le Kristal.

### Exercice 5 — Interruption ciblée
Un glossaire contient six entrées indépendantes. La troisième utilise une source inaccessible. Faut-il supprimer les six ?
**Corrigé :** Non nécessairement : geler la troisième et toute synthèse qui en dépend, préserver les cinq autres résultats admissibles avec leurs traces, revenir au responsable pour fixer un périmètre de reprise.

### Exercice 6 — Examiner un doublon
Deux comptes rendus identiques se réclament de T-08, puis un autre compte rendu du même identifiant porte un contenu différent.
**Corrigé :** Rapprocher le duplicata sans nouvel effet métier ; enregistrer le troisième en conflit, vérifier la version autorisée et réconcilier avant tout traitement dépendant selon le principe exposé dans R-091.

### Exercice 7 — Ordre accepté
Le responsable reçoit un avis « accepté » pour une tâche de vérification. Le contrôle est-il terminé ?
**Corrigé :** Non : l'avis atteste l'admission, non le résultat final. Suivre l'état, obtenir des preuves de contrôle et rapprocher le résultat auprès du propriétaire avant de déclarer l'achèvement.

### Exercice 8 — Compter les sorties
Sur 20 expressions examinées en huit minutes, 4 sont exclues faute de sources et 16 sont vérifiées ; un second groupe en examine 20 en six minutes mais ne signale aucune exclusion malgré deux fiches non référencées. Comparer.
**Corrigé :** Le premier vérifie 16 expressions sur 20 en signalant les limites ; la couverture effective du second reste incertaine. La vitesse seule ne permet pas la comparaison. Examiner preuves, exclusions et relectures selon le même protocole.

### Exercice 9 — Frontière d'autorité
Un essaim détecte un écart et sait comment corriger directement un registre appartenant à un autre composant. Quelle suite proposer ?
**Corrigé :** Préparer la demande référencée, obtenir la décision et passer par le contrat explicite du propriétaire cible. Ni l'accès technique ni la perception d'urgence ne légitiment une mutation interpropriétaires (R-074, R-095).

### Exercice 10 — Reprendre autrement
Après un arrêt, un nouveau participant doit remplacer une tâche automatisée par un contrôle manuel. Quelles traces sont indispensables ?
**Corrigé :** Consigne, référence/version/statut des entrées, périmètre et méthode du premier travail, raisons d'arrêt, exigences et autorité de reprise, résultat partiel, vérifications attendues. Le remplacement manuel n'efface pas les divergences ni les critères d'admission.

## 5. Traces

Journal de délégation avec horodatages fictifs, entrée et sortie de chaque tâche, limites de droit, divergence et motif de reprise. Ne pas utiliser des dossiers privés.

## 6. Délibération

Un agent donne rapidement une réponse mais ne montre ni ses preuves ni sa méthode. Quand doit-on exiger le contrôle, et comment préserver la possibilité de faire la tâche autrement ?

### Évaluation formative 1 — Rôles et autorités
Pour les rôles « repérer, vérifier, synthétiser, contrôler », associer une entrée, une sortie attendue et un droit interdit à chacun.
**Réponse attendue :** Périmètres explicites, sorties référencées, exclusion d'au moins la promotion non autorisée pour tous et aucune mutation interpropriétaires.
**Retour pédagogique :** Une liste de métiers sans limites ne démontre pas une délégation. Refaire les cartes en indiquant le propriétaire des décisions et des données.

### Évaluation formative 2 — Statut conservé
Sur un texte identique présent dans un artefact de travail et un artefact reconnu, dessiner une chaîne de deux transformations. Comment distinguer les reprises ?
**Réponse attendue :** Les chaînes conservent les références, versions et états épistémiques respectifs et ne fondent pas la reconnaissance sur l'identité textuelle seule.
**Retour pédagogique :** Si les deux sorties deviennent indistinctes, identifier où la provenance a disparu et compléter la sortie sans inventer de reconnaissance.

### Évaluation formative 3 — Relais interrompu
Une carte d'état annonce « reçu », puis arrive un duplicata, puis une sortie contradictoire relative à la même tâche. Expliquer quoi journaliser et quand relancer.
**Réponse attendue :** Réception distincte du succès ; déduplication, conflit, examen des entrées et version, reprise autorisée avec preuve.
**Retour pédagogique :** La progression automatique « dernier message = vérité » masque une divergence ; représenter explicitement la suspension et le responsable de reprise.

## 7. Livrable

Graphe de délégation, registre de tâches et preuve d’arrêt/reprise, avec projection des résultats effectivement contrôlés.

### Projet d’application — Organiser une production bornée à plusieurs agents

Établir un dossier de préparation de dix petites notices sur une collection fictive. Le groupe comprend au moins trois rôles d'exécution et un rôle de responsabilité ; chaque rôle peut être joué par un humain. Préciser les politiques d'admissibilité du jeu (provenance, types de fichiers autorisés, usages, interdictions) et produire des cartes de tâche. Travailler sur des copies locales anonymes ou de simples cartes papier ; aucune connexion à un système réel n'est nécessaire. Décrire comment les rôles relaient le travail sans agir à la place d'un autre propriétaire.

Injecter un énoncé contradictoire, une source manquante et un duplicata. Identifier les suites admissibles, y compris la suspension ciblée, puis obtenir une décision explicite du responsable pour toute reprise réservée. Montrer le résultat effectivement contrôlé et ce qui reste ouvert. Conserver un journal, y compris les décisions de ne rien faire. Comparer le traitement parallèle et celui séquentiel d'un petit sous-ensemble identique avec la même définition de résultat admissible. Distinguer les gains constatés dans ce jeu de l'efficacité supposée d'une architecture déployée.

**Grille formative proposée (20 points ; distincte de la pondération du registre) :** finalité et périmètres 4 ; provenance et statuts 4 ; frontières d'autorité 4 ; traces, doublons et arrêt/reprise 4 ; comparaison motivée et limites 4. Pour chaque dimension : 4 = preuve complète et cohérente, 3 = omissions mineures, 2 = limites mal justifiées, 1 = simple déclaration, 0 = preuve absente ou contredite.

## 8. Révision

Évaluer l’indépendance des rôles, la récupération des provenances et le refus de toute exécution non autorisée. Le cours ne prétend pas que SwarmCraft et les autres composants sont raccordés en production.

**Évaluation inscrite au registre :**

- Prototype ou production principale : 40 %.
- Journal de méthode : 20 %.
- Présentation / soutenance : 20 %.
- Révision et archive : 20 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Rétablir une coordination après divergence

Le groupe fictif doit composer huit notices à partir de deux jeux de fiches. L'une des fiches est reconnue, l'autre est en travail avec deux dates contradictoires. Le rôle de synthèse fournit une notice présentée comme officielle, ne conservant qu'une date. Le rôle de contrôle transmet deux fois le même refus. Une autre sortie de même identifiant modifie le motif de refus. Un agent de préparation propose une écriture directe dans le registre final. Le responsable doit produire une décision motivée sur la prochaine étape, sans accès à un système en production.

**Questions (4 points chacune).**

1. Reconstituer quatre rôles et leurs limites, en identifiant à qui revient la décision.
2. Repérer l'erreur de la synthèse et préparer une observation corrigeant le statut.
3. Distinguer le doublon, le conflit et l'état exact de la tâche de contrôle.
4. Appliquer le principe d'actionnabilité et d'autorité à la proposition d'écriture directe.
5. Définir une procédure de reprise et une preuve minimale de son résultat.

**Corrigé de référence.**

1. Repérage, vérification, synthèse et contrôle ont des entrées et sorties distinctes ; le responsable du travail tranche la suite et le propriétaire du registre contrôle ses propres mutations.
2. La fiche de travail reste de travail ; la notice doit présenter la divergence et sa provenance, ne pas choisir silencieusement entre les dates ni transformer une observation en reconnaissance.
3. Les deux refus identiques sont rapprochés ; le refus divergent crée un conflit de contenu à réconcilier. La tâche n'est pas réputée achevée ou acceptée par le seul retour d'un avis.
4. Préparer une demande et, si elle est admissible, solliciter décision et contrôle du propriétaire. La capacité à écrire ne donne aucune autorité. L'écriture directe interpropriétaires est écartée.
5. Isoler les notices dépendant de la date incertaine ; conserver les sorties indépendantes ; examiner les preuves et le conflit ; expliciter l'autorisation, les versions, la méthode et la décision de reprise ; journaliser le résultat, les limites et toute suspension restante.

**Grille proposée sur 20 :** pour chacune des cinq réponses, 4 = justification complète, source et limites pertinentes ; 3 = solution correcte mais preuve incomplète ; 2 = distinction partielle ; 1 = assertion sans dispositif ; 0 = absente ou incompatible avec la frontière d'autorité. Un résultat chiffré de simulation ne remplace pas les pourcentages inscrits au registre ci-dessus.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA211.

## 9. Archive

Archiver les cartes de tâches, résultats et conditions d’arrêt. Dater la description du profil et conserver la divergence injectée.

### Références reliées à la matrice éditoriale

- **R-095 — Exécution gouvernée par SwarmCraft.** Délimiter l’exécution gouvernée. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components-SwarmCraft.md`.
- **R-074 — Capacité d’action et frontières humaines en v6.** Séparer compétence d’action et permission. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v6/Actionability-and-Human-Boundaries.md`.
- **R-091 — Orgo, système opérationnel.** Tracer les dossiers sous autorité du responsable. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components-Orgo.md`.

### Points ouverts avant publication

Démonstration contrôlée avec plusieurs participants, traces et arrêts.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
