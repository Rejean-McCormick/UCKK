# UCKK-KOA103 — Plateformes, rôles, permissions et gouvernance

> **Statut :** matière pédagogique approfondie V2, proposition à valider. Cours avec atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Étudier la structuration des rôles, permissions, responsabilités, accès, escalades et contrôles dans une plateforme civique.

Dans une plateforme civique, la personne qui s’identifie n’obtient pas nécessairement tous les pouvoirs associés à son organisation. L’objet de ce cours est de concevoir des accès explicites, limités et démontrables, avec des règles applicables par les propriétaires locaux.

**Objectifs du registre :**

- modéliser des permissions.
- définir des rôles.
- concevoir une gouvernance d’accès.
- documenter les responsabilités.

## 2. Concepts

**Authentification** : assurance sur l’identité présentée. **Autorisation** : permission d’effectuer une action sur un objet. **Rôle local** : ensemble de droits dans le périmètre d’un système. **Conditions d’admission** : vérifications nécessaires avant une transition. **Révocation** : retrait d’une permission future, distinct de l’annulation des effets anciens.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — La fédération n’est pas une permission

R-067 sépare la fédération qui répond à la question « qui se présente ? » des permissions que chaque application détermine. Ainsi, les inscriptions et rôles de contexte du campus relèvent d’UCKK-Moodle ; les responsabilités d’organisation et dossiers opérationnels appartiennent à Orgo ; les règles de participation et délibération à Konnaxion. Une identité reconnue par deux applications ne crée pas, à elle seule, le même rôle dans chacune. La conception doit prévoir l’absence de rôle local et le refus par défaut d’actions non attribuées.

Dans R-067, aucune table universelle ne rend les rôles équivalents entre applications. Les correspondances éventuellement configurées restent des politiques locales, non une propriété intrinsèque de l’identité fédérée. Pour le diagnostic, noter quatre étapes : identification présentée, compte local, mandat local, action admissible sur un objet. Un même individu peut intervenir comme enseignant dans un cours et simple lecteur dans un portail public, voire ne posséder aucun rôle dans un espace opérationnel. Une permission doit toujours se comprendre relativement à l’objet et à son contexte. L'accès à l'interface ne vaut donc pas attribution générale de pouvoir. Demander aux apprenants de décrire sur papier une opération refusée malgré une identité reconnue, puis une opération admise dans un seul contexte local. La formation n’emploie aucun jeton, mot de passe ou procédure sur une installation réelle.

### Leçon 2 — Distinguer rôles et objets

Une matrice utile comporte au moins l’acteur ou le rôle, le type d’objet, l’action, les conditions et le domaine du contrôle. Lire un document public n’implique pas de le publier ; proposer un changement n’implique pas de le valider ; administrer un dossier n’implique pas de modifier sa base de connaissances. R-036 rappelle que l’intégration passe par le contrat du propriétaire, non par une écriture directe. On teste les autorisations à la frontière du composant qui réalise l’action plutôt que de se fier seulement au masquage d’un bouton.

R-036 place l’écriture chez le propriétaire logique de l’état. Une application qui reçoit le document d’une autre ne reçoit pas automatiquement son autorité, même si l’intégrité du contenu a été vérifiée. Le même raisonnement vaut pour la visibilité : une règle de lecture détermine ce que le consommateur peut consulter, pas la transformation d'un statut sous-jacent. Une table de permissions doit donc distinguer consultation, proposition, validation, publication, révocation et traitement d’un recours. Les opérations réelles et les ressources protégées dépendent des contrats effectivement adoptés ; la table construite en classe n’est pas le modèle d’autorisation installé dans kOA. Le contrôle à la frontière du propriétaire permet de tester si un objet peut être modifié même quand l’interface ne l’affiche pas. Pour l’exercice, le cas négatif est une fiche de demande non admissible et sa décision motivée, sans aucune tentative de contournement.

### Leçon 3 — Autoriser une publication sous conditions

R-068 conserve une décision de politique : une autorisation humaine initiale portant sur un Kristal spécifique peut permettre des révisions automatiques dans son périmètre public explicite, si chaque révision franchit la qualification. Ce document n’établit pas que le mécanisme est implémenté. Il illustre pourquoi « publier, toujours » serait une permission trop large : l’objet, l’étendue publique, la preuve exigée, le responsable et la révocation doivent être identifiables. Une modification qui sort de ce périmètre réclame un examen au lieu d’hériter arbitrairement de l’autorisation.

R-068 expose une décision D-001 de politique acceptée : autorisation propre au Kristal, périmètre public défini et qualification de chaque nouvelle révision. Le texte la distingue du mécanisme implémenté. Il décrit aussi le rejet d’une qualification qui ne porte pas sur les octets ou la révision exacts du candidat. Une publication et une activation restent deux actes distincts ; même une écriture dans un dépôt public peut constituer une exposition. L’exemple Zoology y est décrit comme bloqué pour le nouveau contenu public, en attente d’autorisation spécifique et de qualification indépendante. Ne pas convertir ces résultats locaux et cette décision en permission générale ni en test effectué dans ce cours. Transposer seulement le principe à un projet fictif : définir le titulaire de la décision, la procédure, la ressource et la portée ; arrêter si une condition manque ou si le périmètre change.

### Leçon 4 — Une matrice d’autorisation contrôlable

Une permission abstraite « écrire » est trop large pour représenter une gouvernance. Écrire quoi, dans quel état, au nom de quel mandat et pour quelle finalité ? Construire une table où chaque ligne relie un rôle, un objet, une opération, une portée de contexte, une condition préalable et une décision de propriétaire. Une ligne peut être absente : aucune autorisation ne doit être inventée pour la compléter. Une proposition de nouvelle règle ne vaut pas application de la règle. R-067 donne les frontières : UCKK protège ses propres inscriptions et capacités, Orgo son organisation et ses dossiers, Konnaxion sa participation et son contenu civique. Une projection ne fait pas disparaître ces frontières.

Dans une bibliothèque pédagogique simulée, le rôle de relecteur peut commenter des corrections d’un dossier de cours, sans pouvoir le publier. Le rôle de publication peut rendre visible une version précisément autorisée. Le lecteur peut consulter la projection publique, sans obtenir automatiquement le dossier des corrections privées. Pour évaluer la matrice, examiner une demande admise et une demande refusée, chacune avec une raison vérifiable. Toute révision de contexte exige un nouvel examen de la ligne concernée, au lieu d’étendre silencieusement les droits.

### Leçon 5 — Distinguer plusieurs contrôles avant une décision

Une publication gouvernée requiert une preuve que l’objet est admissible et que son exposition respecte le périmètre autorisé. Le projet C0 décrit dans R-068 distingue acquisition, sémantique, construction, diagnostic indépendant, publication et lecture. C0 coordonne des preuves d’interface, pas la propriété universelle des opérations. La même fiche technique peut démontrer son intégrité sans attester qu’elle a été validée pour diffusion. Construire une suite de contrôles lisible : candidat privé, examen de son périmètre et des droits, qualification des éléments exacts, autorisation spécifique, publication éventuelle, reçu vérifié. Ce parcours est un modèle pédagogique des conditions évoquées par la source, jamais la promesse que la chaîne est active.

Un dossier fictif change après contrôle : on remplace une image par un texte qui cite une nouvelle catégorie de données. L’ancienne qualification ne s’applique plus automatiquement au candidat. Exiger une nouvelle preuve pour la version exacte et vérifier que l’autorisation couvre la nouvelle catégorie. Si elle ne la couvre pas, le modèle ne libère aucun fichier. La révision des traces permet d’expliquer qui doit se prononcer ; la fiche ne commande aucun outil réel.

### Leçon 6 — Le cycle des permissions dans le temps

Les permissions ne sont pas des caractéristiques éternelles d’une personne. Un mandat peut expirer, une inscription peut prendre fin ou un périmètre être réduit. On doit donc dater les décisions et les relier à l’état et à la portée où elles s’appliquent. Une opération différée doit se fonder sur une admissibilité encore valable, sans remplacer le contrôle par un souvenir ancien. R-068 précise notamment l’arrêt des publications futures lorsqu’une autorisation est révoquée et rappelle que les octets déjà diffusés ne redeviennent pas secrets. Les mesures de prévention ont une finalité différente des corrections après exposition.

Préparer un dossier fictif avec une autorisation de consulter un document et une seconde autorisation permettant sa diffusion sous condition de qualification. Lorsque la seconde est retirée, le parcours doit bloquer une nouvelle publication. Les consultations déjà réalisées ne démontrent pas une autorisation de republier. Les traces utiles contiennent décision, portée, motif, date et statut, sans enregistrer de secrets inutiles. Un examinateur doit pouvoir vérifier le refus indépendamment du graphisme du bouton. En formation, tester ce cycle sur des cartes de rôle et non sur des comptes actifs.

### Étude de cas 1 — Analyse du scénario initial

Dans un dossier fictif de bibliothèque, le membre lit un document public et propose une correction ; l’éditeur vérifie la forme ; le responsable de publication peut autoriser l’objet P-1, pas P-2 ; un auditeur lit les décisions sans accéder aux dossiers privés. Une révision portant sur P-1 et restant dans le périmètre peut être étudiée pour publication selon les conditions de politique. Un changement d’objet doit être refusé.

**Analyse.** L’identité de chaque acteur demeure compatible avec plusieurs rôles, mais les conditions sont locales et relatives aux objets. Pour P-2, aucune extension silencieuse de l’autorisation de P-1 n’est légitime. Contrôler séparément qualification, admissibilité et périmètre de diffusion.

### Étude de cas 2 — Une fédération mal comprise

Le campus fictif reconnaît une personne inscrite comme enseignante à l’aide d’un même fournisseur d’identité qu’un service de dossiers. Une demande simulée propose de lui attribuer automatiquement l’administration des dossiers parce que le nom de compte correspond. Un second utilisateur n’a pas de compte local malgré une identité reconnue.

**Analyse.** La fédération présente une identité ; les rôles locaux sont des attributions situées. R-067 ne prévoit aucune équivalence de ce type. L’absence de rôle local donne lieu à un arrêt motivé, pas à une permission par défaut. Construire une matrice séparée pour le contexte des cours et celui des dossiers. Vérifier les états par une lecture des responsabilités documentées, sans tester de compte réel.

### Étude de cas 3 — Une nouvelle annexe après qualification

Dans un atelier fictif, une révision d'un artefact comprend deux annexes, dont une nouvelle catégorie de données. L’autorisation préalable portait sur le Kristal précis et le périmètre texte seulement. Une qualification a été obtenue sur la version antérieure, non sur les nouvelles annexes.

**Analyse.** Deux conditions manquent : qualification exacte et autorisation couvrant le fichier nouveau. R-068 demande de ne pas exposer des éléments avant les contrôles ; la procédure de publication décrite est une proposition, pas une fonctionnalité établie. Conserver la version antérieure comme référence historique. Préparer une demande de décision sur le nouveau périmètre, sans mise en ligne ni démonstration de contournement.

## 4. Atelier

Créer une matrice de quatre rôles pour cinq actions : lire, proposer, qualifier, autoriser, publier. Ajouter les conditions propres à la publication. Effectuer six tests simulés, dont absence de rôle local, objet différent et permission révoquée.

### Exercice 1 — Identité et compte

Une identité commune donne-t-elle automatiquement accès à deux contextes ?

**Corrigé :** non. Chaque application effectue ses décisions locales ; vérifier compte, rôle, objet et action dans chacun des contextes.

### Exercice 2 — Matrice de rôle

Donner une ligne pour un relecteur étudiant qui commente un document fictif.

**Corrigé :** rôle relecteur, objet dossier pédagogique désigné, commentaire, contexte du cours, condition dossier visible selon règles, décision du propriétaire local. Pas de permission de publication implicite.

### Exercice 3 — Deux permissions différentes

Distinguer lire une projection et corriger un état source.

**Corrigé :** la lecture est une autorisation de consultation ; la correction appartient au propriétaire de l’état ou à une opération admissible prévue par son contrat.

### Exercice 4 — Preuve d’intégrité

Un candidat possède une empreinte identique à celle relevée à sa création. Est-il publiable ?

**Corrigé :** l’identité des octets ne prouve ni qualification, ni reconnaissance, ni permission de diffusion. Examiner les preuves et décisions propres au contexte.

### Exercice 5 — Capturer le refus

Une demande de publication vise un objet non autorisé. Que doit indiquer la fiche ?

**Corrigé :** objet, rôle, portée absente ou inadmissible, responsable de la décision et statut refusé, sans secrets ou données privées inutiles.

### Exercice 6 — Périmètre

L'autorisation d’un dossier texte couvre-t-elle automatiquement une nouvelle image ?

**Corrigé :** non si elle sort des catégories autorisées. Examiner la qualification exacte et soumettre le changement de portée au responsable.

### Exercice 7 — Publication et activation

Une version a été publiée. Peut-on la déclarer active ?

**Corrigé :** non. R-068 sépare ces actes. L'activation requiert sa décision et les contrôles propres au propriétaire de son état.

### Exercice 8 — Révocation

Une autorisation fictive a été retirée. Quelle différence entre une nouvelle publication et l’exposition déjà réalisée ?

**Corrigé :** arrêter la nouvelle diffusion ; la précédente ne redevient pas secrète par le retrait. Documenter les limites et la procédure prévue par le responsable.

### Exercice 9 — Documenter une erreur

Un rôle de cours a été confondu avec un rôle de modération. Comment corriger la matrice ?

**Corrigé :** retirer l’équivalence supposée, soumettre une nouvelle définition locale et tester sur fiches synthétiques une opération admise et une refusée.

### Exercice 10 — Vérifier le statut d’une décision

R-068 décrit D-001. Quelle formulation évite de promettre une capacité technique actuelle ?

**Corrigé :** « politique acceptée pour un Kristal spécifique, mécanisme non établi par ce document ». Indiquer les contrôles à confirmer sans prétendre les avoir exécutés.

## 5. Traces

Tableau initial et corrigé, cas positifs et négatifs, résultats attendus, responsable de chaque admission et question non résolue concernant la révocation.

## 6. Délibération

Un responsable absent impose-t-il une délégation temporaire ? Définir une durée, un domaine et une procédure de retrait qui ne confondent pas urgence et permission permanente.

### Évaluation formative 1 — Quatre lignes de droits

Rédiger quatre lignes de matrice, d'une part contexte académique, d'autre part contexte de travail. **Réponse attendue :** identités compatibles et permissions distinctes par objet, opération, portée et condition. Critères : chaque responsabilité située, refus possible et décision documentée. Rétroaction : supprimer les équivalences automatiques.

### Évaluation formative 2 — Le dossier change pendant la révision

Comparer candidat qualifié et candidat modifié dans une simulation. **Corrigé :** la qualification doit correspondre aux éléments exacts ; la portée exige un nouvel examen si nécessaire. Aucun reçu n’est fabriqué. Critères : distinction entre preuve, permission et acte ; expliquer l’arrêt prudent.

### Évaluation formative 3 — Tester une révocation

Représenter les droits avant et après le retrait d’une autorisation. **Réponse attendue :** dater le retrait, arrêter les opérations futures hors portée, conserver la trace autorisée, distinguer les éléments déjà rendus publics. Rétroaction : ne pas traiter la révocation comme effacement magique de l’exposition.

## 7. Livrable

Matrice d’autorisations, scénarios de vérification et diagramme simple montrant la décision du propriétaire qui réalise l’action.

### Projet d’application — Gouvernance d’une médiathèque synthétique

Concevoir trois contextes locaux et quatre objets fictifs, dont un document privé et sa projection publique. Fournir une matrice de quinze opérations, trois cas de refus, un dossier de qualification portant sur une version précise, une portée de diffusion, un changement de périmètre et une révocation. Présenter le diagramme des responsabilités et une trace de décision. Tester par jeu de rôles et dossiers papier uniquement.

**Grille formative proposée sur 20 :** séparation locale (4), opérations contextualisées (4), qualification et portée (4), décisions négatives et révision (4), provenance et limites (4). 4 = explicite, justifié et éprouvé en simulation ; 2 = partiel ; 0 = absent ou contradictoire ; 1 et 3 = intermédiaires motivés.

## 8. Révision

Vérifier que tout refus est motivé, que la fédération n’ouvre pas implicitement de permissions, que les conditions et la traçabilité sont testables et que R-068 reste une politique documentée.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Droits hérités à tort

Dans un service fictif, une personne reconnue comme enseignante peut consulter une projection. Un opérateur conclut qu’elle peut administrer les dossiers Orgo, modifie l’état source depuis la projection, publie une nouvelle annexe en invoquant l’ancienne qualification et déclare le paquet actif.

**Questions :** 1. distinguer identité et autorité locale (4) ; 2. rectifier les droits sur projection et source (4) ; 3. décrire les contrôles avant publication (4) ; 4. examiner la qualification antérieure et l’activation (4) ; 5. fournir une trace de refus et une voie de révision (4).

**Corrigé :** 1. rôle du campus sans équivalence Orgo ; 2. lecture locale, mutation chez propriétaire ; 3. droits, périmètre, qualification exacte et autorisation ; 4. nouvel examen, activation distincte ; 5. refus motivé sans secret, responsable et demande de décision. Pour chacune, attribuer quatre points pour rôle, distinction, justification, limite. Toutes les demandes sont fictives ; elles ne qualifient aucun système en exploitation et n'ouvrent aucun droit réel.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA103.

## 9. Archive

Conserver les données fictives et la version de règles testée. Toute modification future de la matrice doit indiquer quelles permissions et quels tests elle affecte.

### Références reliées à la matrice éditoriale

- **R-067 — Autorisation locale et identité fédérée.** Séparer identité fédérée et autorisation locale. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/40-integration/identity-oidc/local-authorization.md`.
- **R-036 — Principes et invariants de kOA.** Interdire le transfert implicite d’autorité. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Principles-and-invariants.md`.
- **R-068 — Décisions et conditions de publication.** Étudier une autorisation de publication circonscrite. Décision documentée, à distinguer de son déploiement. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/40-integration/orchestration-c0/decisions-and-gates.md`.

### Points ouverts avant publication

Matrice des permissions d’un exemple fictif et jeux de tests.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
