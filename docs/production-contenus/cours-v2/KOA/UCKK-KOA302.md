# UCKK-KOA302 — Runtime Packs, Kristal Exchange et distribution hors ligne

> **Statut :** matière pédagogique, version V2 approfondie proposée, non validée. Cours approfondi autonome ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Étudier la distribution portable de connaissances validées et l’usage hors ligne de packs vérifiables.

Un organisme doit pouvoir emporter une connaissance structurée dans un autre environnement, même lorsque l’accès au réseau n’est pas assuré. Le transport, la consultation et l’état de référence sont trois problèmes liés mais différents. Il faut apprendre à les séparer avant de concevoir des procédures de remise en service.

**Objectifs du registre :**

- expliquer un runtime pack.
- préparer une distribution.
- vérifier un paquet.
- concevoir une opération hors ligne.

## 2. Concepts

**Kristal Exchange** : dans les spécifications étudiées, emballage portable d’un état et de ses matérialisations, permettant d’en examiner l’intégrité ; il ne constitue pas à lui seul l’état logique. **Runtime Pack** : ensemble de représentations dérivées destinées à la lecture ou au calcul local ; ces représentations ne deviennent pas l’autorité de la connaissance. **Release Set** : regroupement de versions compatibles selon l’architecture étudiée. **Empreinte** : résultat d’un calcul sur des données, utilisable pour détecter une modification.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Distinguer contenu, transport et matérialisation

La même connaissance peut être transportée dans des emballages différents, tout comme un ouvrage peut être distribué dans plusieurs présentations sans changer ses propositions. La version 9 sépare ainsi l’état logique et les emballages d’échange qui le rendent portable. Il faut identifier la référence logique avant de comparer les fichiers. Deux emballages identiques en apparence ne prouvent pas qu’ils transportent la même version ; deux emballages distincts peuvent correspondre au même état. L’empreinte d’un fichier ne remplace pas sa position dans une chaîne de validation.

R-099 définit l'échange comme un emballage portable et vérifiable de l'état et de matérialisations associées. Le conditionnement peut varier sans modification de l'état logique représentant les connaissances. Dans un atelier, on peut conditionner une même fiche de référence avec ou sans index supplémentaire. La liste et l'empreinte des fichiers du paquet changent alors, mais on ne doit pas conclure automatiquement que la fiche logique a changé. Pour suivre les deux niveaux, désignons dans le manifeste pédagogique une identité et une version de l'état source, puis les fichiers et empreintes de cet emballage. Réservons la preuve d'intégrité à la conformité des octets attendus. Une empreinte correspondante ne prouve pas l'origine d'une référence si l'empreinte elle-même est fournie par une source inconnue, et ne renseigne pas sur l'autorisation, la pertinence ou la fraîcheur de l'état reçu.

### Leçon 2 — Calculer localement sans établir une deuxième autorité

Une représentation conçue pour servir rapidement des consultations peut comporter des tableaux préparés, des index et des résultats de calcul. Ces représentations deviennent dangereuses lorsqu’une correction directe y échappe au mécanisme de gestion de la connaissance. La proposition du Runtime Pack consiste notamment à lier les dérivations à l’engagement de l’état logique source. Les index reconstruisibles peuvent être renouvelés, alors que l’évolution de l’autorité suit son propre processus. Le lecteur sait quel état lui est présenté et peut, lorsque les conditions le permettent, vérifier une dérivation.

R-099 prévoit des représentations dérivées destinées à la lecture ou au calcul, dont certaines sont reconstruisibles. Le lien à l'engagement de l'état logique source permet d'examiner ce qui a été pris comme origine. Il aide notamment à repérer un pack construit pour une version antérieure qu'un opérateur voudrait associer au nouvel état. On ne corrige pas l'index afin de donner l'impression d'une correction de la référence : on prépare une nouvelle dérivation conforme ou on demande la révision gouvernée de la référence. R-100, document d'orientation non normatif, distingue également la source et la projection de son état épistémique. Le lecteur ne doit donc pas perdre le statut de la connaissance lorsqu'elle est rendue accessible hors ligne. L'atelier représente ce lien à l'aide de références explicites et d'empreintes ; il ne prétend ni calculer l'engagement logique réglementaire ni produire un Runtime Pack conforme à une version logicielle donnée.

### Leçon 3 — Préparer le fonctionnement hors connexion

La conservation locale d’un état vérifié réduit certaines conséquences d’une perte de connexion, mais ne garantit ni la fraîcheur des renseignements ni la disponibilité de tous les services. Dans l’architecture proposée, la vérification, l’état actif, le rétablissement et la santé d’exécution sont attribués à kristal_runtime ; le rôle du kOA Node Agent dans les transitions privilégiées demeure limité. La présentation d’un espace n’équivaut pas à une activation d’état. Un environnement autonome a besoin de critères de compatibilité, de vérification et de rétablissement explicites ; les documents étudiés ne prouvent pas que ces capacités soient installées.

Le document R-100 distingue les responsabilités de la compilation, de la présentation, du regroupement des versions compatibles et des transitions d'activation locales. Un contrôle positif sur les octets d'un fichier n'est pas encore un contrôle de Release Set ni une autorisation d'activer un état. Une transition protégée doit être refusée lorsque les conditions requises sont absentes, sans interdire pour autant toutes les lectures permises d'artefacts de travail. Cette différence importe dans un centre de formation isolé : un paquet pédagogique de brouillon peut rester consultable dans son périmètre d'essai tout en étant exclu de l'état considéré comme référence. On peut garder séparément un état local précédemment vérifié. Son maintien dépend encore de son admissibilité et de son domaine de validité ; aucune règle ne rend automatiquement des données périmées exactes. Une réception partielle, un conflit de versions ou l'absence de permission doivent déclencher un traitement documenté plutôt qu'une assimilation silencieuse.

### Leçon 4 — Construire une chaîne de confiance pour la réception locale

Une réception hors ligne part d'une séparation entre le transport physique, l'intégrité des fichiers, l'authenticité de l'expéditeur et l'admissibilité du contenu dans un contexte local. R-101, document de projet du 12 octobre 2026, présente notamment des pistes de contrat de transport avec identités logiques, versions, manifestes, fragments, empreintes, signatures, dépendances, provenance, accès, confidentialité et limites d'usage. Ces propositions ne démontrent ni l'existence du protocole de transport ni sa compatibilité effective avec une version installée. Nous en retenons les questions d'architecture pour l'atelier.

Construisons une réception simulée d'un support contenant quatre fragments annoncés d'un même document. Trois arrivent, conformes aux empreintes indiquées. Le quatrième manque. Le paquet complet ne peut pas être déclaré reçu sur la seule réussite des trois contrôles. Une fois le fragment présent, il faut encore examiner la provenance du manifeste, la compatibilité des dépendances, le statut de la référence et les permissions. Une signature valide, quand un dispositif de confiance est établi, répond à une question différente de la connaissance actuellement admissible. La réception et l'activation ont chacune une trace, que l'on peut examiner indépendamment. Si le manifeste ne provient pas d'une source de confiance ou si un requis reste absent, le groupe enregistre la cause du blocage. Le cours ne fournit pas de commande d'activation : il travaille sur des décisions et des contrôles de réception fictifs.

### Leçon 5 — Maintenir une version locale et organiser le retour

La résilience n'est pas la capacité de remplacer l'état actif avec n'importe quel paquet présent. R-100 attribue notamment à `kristal_runtime` la vérification locale, l'état actif, le retour à un état antérieur et les signaux de santé. Le kOA Node Agent est présenté avec une responsabilité plus étroite sur certaines transitions privilégiées et locales. Koali Spaces peut intervenir dans la présentation et les cycles de vie, mais ne devient pas l'autorité de la référence. Le Release Set associe des versions compatibles ; une compilation réussie est un élément de preuve technique distinct de la décision d'activation appropriée.

Dans une démarche simulée, le participant note avant la réception l'identité de l'état local vérifié, les dépendances pertinentes et les critères d'usage. Il contrôle ensuite le paquet entrant hors de l'état utilisé, détermine s'il satisfait les critères, puis soumet une demande de transition au rôle autorisé. Que se passe-t-il si un contrôle de santé échoue dans ce jeu ? On suspend la transition ou, si elle a eu lieu, on demande le retour contrôlé à un état admissible antérieur. La présence d'une copie ne constitue pas une preuve qu'on sait la restaurer : on doit vérifier l'identité restaurée et les fonctions nécessaires, signaler les restrictions et conserver le résultat du test. Les éléments relatifs aux états actifs dans cette leçon proviennent d'une architecture conceptuelle, non d'une démonstration de son exécution en production.

### Leçon 6 — Définir les activités adaptées à une autonomie locale

R-101 envisage des lots de connaissances cristallisées transférables et distingue leur consultation des activités impliquant des services connectés. L'absence de connexion ne produit pas le même effet sur un ouvrage de référence peu évolutif, un registre qui change à chaque opération et une demande adressée à une autorité distante. Pour chaque activité, identifions la durée de validité attendue du contenu, les dépendances, les délais de transfert tolérables, les ressources locales, les permissions et les actions à différer. Le choix éclaire les compromis entre continuité de consultation, fraîcheur, coûts et sécurité.

Le même document de projet envisage des procédures locales stables et contraintes. Leur usage doit être lié à des conditions d'entrée, à l'autorisation, aux critères de réussite, aux conditions d'interruption ou d'escalade et à des contrôles de non-régression. Il ne s'agit pas de rendre toute action autonome à la faveur d'un support local. Une bibliothèque fictive peut consulter un catalogue pédagogique validé à la date indiquée, mais pas vérifier l'accréditation actuelle d'une fiche auprès d'une autorité inaccessible. Un état de travail local éventuellement produit conserve sa provenance et reste distinct de la référence reçue ; la remise en connexion demande un traitement des versions en conflit, non leur fusion automatique. Les risques de perte de clé ou d'accès, de révision, de sauvegarde et de révocation doivent figurer aux conditions de continuité. L'atelier évalue le plan, pas un mécanisme spécifique de Kristal Farms dont la mise en œuvre ne serait pas démontrée.

### Étude de cas 1 — Analyse du scénario initial

Un centre de formation fictif reçoit un ensemble portable contenant deux fiches de référence et un index alphabétique. Le manifeste désigne la version de chaque fiche et l’engagement source de l’index. Une nouvelle version de l’index peut être produite sans déclarer que les fiches ont changé. Si l’empreinte attendue d’une fiche ne correspond pas à celle reçue, on sépare cet ensemble de la version locale précédemment vérifiée.

**Analyse.** Le centre peut traiter séparément les références logiques des deux fiches, l'intégrité des fichiers transportés et la dérivation de l'index. Une nouvelle édition de l'emballage comprenant un index différent ne constitue pas en soi une nouvelle version des références. Si l'index ne renvoie plus à l'état source correct, le lecteur le signale et utilise une représentation admissible plutôt que d'adapter les fiches à un mauvais index. La fiche dont l'empreinte diffère fait l'objet d'une vérification séparée ; elle ne remplace pas automatiquement la copie précédemment vérifiée. La poursuite d'une activité sur cette ancienne copie exige encore le respect de son domaine et une indication de sa version. Le manifeste fictif ne prouve pas l'autorisation de publication ou d'activation et les catégories employées n'impliquent pas la conformité du jeu au contrat v9.

### Étude de cas 2 — Ensemble d'étude incomplet

Une petite antenne de formation fictive reçoit par courrier quatre supports contenant un ensemble annoncé de vingt fiches de référence. Un support manque. Les quinze fiches présentes correspondent à leurs empreintes attendues et les références d'origine sont disponibles. Le responsable espérait présenter l'ensemble à une séance le lendemain.

Le contrôle d'intégrité de quinze fiches ne démontre pas la réception complète. Le responsable relève exactement les fragments absents et les dépendances touchées. Il ne déclare pas la nouvelle version active pour le tout. Une activité indépendante peut être poursuivie à partir d'une version locale admissible ou d'un sous-ensemble expressément permis, avec la version et la restriction indiquées. Une activité nécessitant les cinq fiches absentes est différée. R-101 éclaire la planification d'un transfert physique, ses coûts et délais ; R-099 aide à distinguer l'emballage de la connaissance. Le contrôle est répété à la réception du support manquant. Le rapport montre que la continuité partielle du service et l'échec de la réception complète peuvent être simultanément vrais.

### Étude de cas 3 — Deux versions apparemment correctes

Un organisme fictif reçoit un paquet A puis un paquet B portant tous deux la mention « référence pédagogique ». Ils sont intègres relativement à leurs manifestes. B est plus récent mais contient des restrictions pour un domaine différent ; son index renvoie en outre à un état source autre que celui déclaré dans le dossier d'activation. Le site conserve encore une version admissible antérieure.

La récence seule ne décide ni de l'applicabilité ni de la compatibilité. Le responsable compare les identités logiques, les portées et les dépendances, examine la provenance des deux paquets et signale l'écart de dérivation. Il conserve les versions séparément et peut suspendre l'activation de B en attendant l'éclaircissement. La version précédemment vérifiée ne sert que dans le périmètre effectivement autorisé. Le conflit est envoyé au propriétaire compétent lorsqu'une communication appropriée redevient possible. Cette procédure traite l'écart comme un renseignement à rapprocher, plutôt qu'elle ne choisit la version la plus récente en ignorant les contradictions. Les rôles proposés dans R-100 justifient de séparer l'environnement de présentation de la décision de transition. On n'annonce pas la réussite d'un retour arrière que l'équipe n'a pas testé.

## 4. Atelier

Créez trois fichiers texte fictifs : une fiche de connaissance, un index dérivé et un manifeste indiquant les versions et les empreintes calculées avec un outil local. Dupliquez le dossier, modifiez une fiche dans le duplicata et constatez le changement d’empreinte. Écrivez la conduite à tenir pour une réception invalide et une réception valide, sans supposer que l’intégrité technique suffit à autoriser une activation.

### Exercice 1 — Deux emballages
Deux archives différentes contiennent les mêmes assertions dans des formats différents. Leurs empreintes globales diffèrent. Est-ce nécessairement deux états logiques ?
**Corrigé :** Non. Comparer les engagements et identités de l'état logique et les matérialisations, distinctement des fichiers de l'emballage suivant R-099.

### Exercice 2 — Reconstruire un index
L'ordre alphabétique de l'index est incorrect mais les fiches références sont correctes. Proposer une correction.
**Corrigé :** Reconstruire la dérivation avec les bonnes références et conserver le lien à l'état source ; vérifier le nouvel index et n'affirmer un changement de l'état logique que si un changement de connaissance a suivi le processus approprié.

### Exercice 3 — Empreinte identique
Une fiche a l'empreinte correspondant à son manifeste, mais on ignore la provenance du manifeste. Le contenu est-il de confiance ?
**Corrigé :** Le fichier est conforme à cette empreinte ; l'authenticité du manifeste, la source, l'autorité, la portée et l'admissibilité restent à établir.

### Exercice 4 — Contrôle des fragments
Six fragments sont attendus, cinq sont disponibles et intègres. Quelle est la couverture et quelle est la décision sur le paquet complet ?
**Corrigé :** 5/6, soit environ 83 % des fragments attendus, pas nécessairement 83 % du contenu utile. La réception du paquet complet n'est pas confirmée.

### Exercice 5 — Identifier les responsabilités
Distinguer : compilation d'une représentation, contrôle de l'état actif local, présentation et transition privilégiée.
**Corrigé :** Dérivation distincte de l'autorité ; R-100 associe contrôle de l'état actif local et retour à `kristal_runtime`, transitions privilégiées étroitement au kOA Node Agent et présentation possible à Koali Spaces. Aucun succès de compilation n'autorise à lui seul une transition.

### Exercice 6 — Version périmée
Un catalogue local est intègre mais son champ de validité n'inclut plus la date de consultation. Peut-on le présenter comme actuel ?
**Corrigé :** Non. Indiquer sa date, son statut et ses limites ; ne conserver que les usages encore admissibles, par exemple l'étude historique si elle est permise.

### Exercice 7 — Procédure bornée
Décrire une consultation hors ligne de fiches validées sans changer le registre.
**Corrigé :** Identifier versions et provenance autorisées, contrôler l'intégrité et les conditions, consulter en lecture, produire une trace et faire cesser l'usage si les critères de validité ou d'accès ne sont plus satisfaits.

### Exercice 8 — Contrôle de santé
Un nouveau paquet passe son contrôle d'intégrité ; une fonction requise échoue au contrôle de santé de la simulation. Que déclarer ?
**Corrigé :** Intégrité positive, santé insuffisante, état de transition bloqué ou retour contrôlé à l'état admissible antérieur. Le journal distingue chaque résultat.

### Exercice 9 — Réconciliation
Deux antennes fictives produisent hors connexion des propositions divergentes sur une même version source. Que préparer ?
**Corrigé :** Conserver les deux observations, versions, preuves, auteurs autorisés et motifs de divergence ; soumettre au parcours du propriétaire. Ne pas transformer le dernier fichier reçu en nouvelle référence reconnue.

### Exercice 10 — Coûts de transport
Une antenne reçoit un support toutes les deux semaines ; une connaissance requise devrait être mise à jour chaque jour. Que conclure ?
**Corrigé :** Le rythme ne satisfait pas le besoin de fraîcheur de cette activité. Adapter l'organisation ou prévoir un autre moyen autorisé ; conserver les usages compatibles de l'ancienne version, sans prétendre résoudre la dépendance réseau.

## 5. Traces

Gardez les manifestes, les empreintes obtenues, l’identifiant de l’état logique simulé, les contrôles effectués et les décisions de réception. Annotez clairement l’exercice comme une simulation hors contrat.

## 6. Délibération

Qui devrait pouvoir introduire une version nouvelle pendant une absence de connexion ? Distinguez l’intégrité du paquet, la provenance, la permission locale et l’éventuelle réconciliation ultérieure.

### Évaluation formative 1 — Les trois identités
Présenter un état de référence, deux emballages et un index, puis attribuer à chacun une identité et des relations utiles.
**Réponse attendue :** Identité de l'état source, identités d'emballage, liste de fichiers et empreintes, dérivation liée à sa source, aucune assimilation de l'index à l'autorité.
**Retour pédagogique :** Si la version de référence change à chaque recompression, retravailler la distinction état logique et matérialisation.

### Évaluation formative 2 — Admission et vérification
Un paquet correctement vérifié techniquement ne porte pas les permissions locales nécessaires. Définir son traitement.
**Réponse attendue :** Séparer réception, vérification et autorisation ; conserver seulement dans le périmètre permis, suspendre la transition, expliquer ce qui doit être validé.
**Retour pédagogique :** Ni l'intégrité ni la disponibilité physique ne confèrent l'autorité de publication ou d'activation.

### Évaluation formative 3 — Continuité hors ligne
Classer une consultation de références stables, une vérification de registre distant et des propositions de correction non reconnues.
**Réponse attendue :** Consultation conditionnée par la validité locale ; vérification distante différée si inaccessible ; propositions conservées avec leur statut et destinées à rapprochement ultérieur.
**Retour pédagogique :** Préciser les dépendances et délais de validité de chaque activité avant d'annoncer une autonomie générale.

## 7. Livrable

Remettez le dossier d’échange simulé, le tableau des résultats de vérification et une procédure de réception et de retour à une version locale antérieure. Nommez les hypothèses de fonctionnement qui restent à vérifier en conditions réelles.

### Projet d’application — Distribuer et contrôler des connaissances portables

Construire un dossier local fictif avec deux fiches de référence, un index et un manifeste pédagogique indiquant les identités, versions, portées, relations de dérivation, fichiers, empreintes, sources et limites. Prévoir une copie locale antérieure identifiée. Créer trois réceptions : emballage intègre, emballage altéré et emballage intègre mais de provenance ou d'admissibilité insuffisamment établie. Pour chacune, conserver les observations, contrôles et décisions : reçu, incomplet ou contesté ; lecture permise ou non ; transition suspendue ou demande d'autorisation.

Organiser une petite simulation hors ligne avec un exercice de consultation et une activité suspendue faute d'accès à une donnée actuelle. Décrire les critères de retour à l'état local antérieur et de vérification après retour. Consigner les hypothèses qui restent à vérifier sur les contrats, outils de confiance, mécanismes d'activation et usages réels. Un répertoire de fichiers ordinaires suffit ; il ne sera pas présenté comme un Exchange ou un Runtime Pack conforme.

**Grille formative proposée sur 20 :** séparation des identités et états 4 ; manifeste et intégrité 4 ; provenance, compatibilité et autorité 4 ; plan de continuité et retour 4 ; traces reproductibles et limites 4. Pour chaque dimension : 4 = preuve complète, 3 = omissions mineures, 2 = démonstration partielle, 1 = assertion, 0 = absence ou contradiction. Cette grille ne modifie pas la pondération du registre.

## 8. Révision

Expliquez en vos mots pourquoi le Runtime Pack n’est pas nécessairement une représentation canonique, et pourquoi un fichier intact peut toutefois être périmé ou non autorisé.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Examiner un transfert hors connexion

Une antenne fictive conserve l'état L1 vérifié. Elle reçoit un paquet désigné L2 avec deux fiches et un index. L'empreinte de la première fiche correspond au manifeste ; celle de la seconde diffère. L'index est indiqué comme dérivé de L1. Un opérateur propose de remplacer tous les fichiers L1 car la date de L2 est plus récente. Le réseau est inaccessible.

**Questions (4 points chacune).**

1. Distinguer les états logiques, l'emballage reçu et l'index.
2. Identifier les deux écarts et leurs conséquences sur la réception.
3. Expliquer pourquoi une date récente et des empreintes positives ne suffisent pas à justifier l'activation.
4. Concevoir un maintien local ou un retour contrôlé, avec responsabilités et vérifications.
5. Déterminer le traitement de deux types d'activité : consultation de L1 et vérification d'une information actualisée à distance.

**Corrigé de référence.**

1. L1 et L2 sont des identités/version d'état ; le paquet L2 est un emballage ; l'index est une représentation liée à sa source L1, donc pas une autorité autonome.
2. Seconde fiche non conforme au manifeste ; index inadéquat pour L2 sauf disposition explicite. Isoler l'emballage entrant, tracer les contradictions et ne pas déclarer la réception vérifiée.
3. Contrôler provenance, authenticité, applicabilité, dépendances, politique d'accès et autorité du propriétaire ; l'intégrité seule ne démontre pas ces éléments.
4. Maintenir L1 s'il reste admissible ; conserver L2 séparément ; demander la correction et vérifier la décision. Tester l'identité et la disponibilité des fonctions utiles après un éventuel retour. R-100 distingue la vérification et activation locale de la présentation et de la compilation.
5. Autoriser les consultations de L1 dans leur périmètre avec indication de version ; différer les vérifications qui nécessitent un état actuel indisponible. Préparer un compte rendu de reprise et de rapprochement, sans effacer les limites.

**Grille proposée sur 20 :** pour chaque réponse, 4 = séparation et justification complètes, 3 = bonne solution légèrement incomplète, 2 = distinction partielle, 1 = assertion sans contrôle, 0 = absence ou confusion majeure. Conserver les pondérations du registre pour le cours ; seules les réponses de cette simulation sont notées ici.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA302.

## 9. Archive

Les références techniques sont datées et peuvent être remplacées. Conservez le manifeste de l’exercice et notez la version des spécifications consultées, sans les présenter comme des garanties de logiciel opérationnel.

### Références reliées à la matrice éditoriale

- **R-099 — Échanges et paquets d’exécution en v9.** Distinguer état logique, échange et paquet dérivé. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v9/Exchange-and-Runtime.md`.
- **R-100 — Résilience et autonomie.** Comprendre vérification locale et retour arrière. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/10_resilience_autonomy.md`.
- **R-101 — Kristals hors ligne et procédures.** Examiner une voie de transport hors ligne proposée. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/kristal-farms-d9772a50/documents/docs/10-core/KRISTALS_OFFLINE_ET_PROCEDURES_FR.md`.

### Points ouverts avant publication

Paquet pédagogique figé, intégrité et procédure de vérification hors connexion.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
