# UCKK-KOA305 — Sécurité, auditabilité et non-domination

> **Statut :** matière pédagogique V2 approfondie, proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Étudier les garde-fous de sécurité, d’audit, de protection des personnes, de transparence proportionnée et de non-domination.

Sécuriser un écosystème ne revient pas simplement à verrouiller une ressource. Il faut aussi rendre les détenteurs d’autorité identifiables, différencier leur mandat de leur capacité technique et offrir une voie de contestation. Une personne autorisée à agir ne dispose pas pour autant d’un mandat illimité.

**Objectifs du registre :**

- distinguer transparence et surveillance.
- concevoir des droits d’accès.
- prévenir la capture.
- rendre un système contestable.

## 2. Concepts

**Autorisation locale** : règle d’admission à une opération, déterminée par le propriétaire compétent dans un contexte. **Auditabilité** : possibilité de reconstruire les justifications d’un acte et les contrôles pertinents. **Révocabilité** : retrait de l’autorité future. **Réversibilité** : traitement des effets produits antérieurement. **Non-domination** : absence de pouvoir arbitraire impossible à inspecter, contester ou limiter.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Identifier n’est pas autoriser

Une identité fédérée facilite la reconnaissance d’une personne dans plusieurs systèmes. Elle ne lui attribue pas automatiquement les permissions de chaque contexte. Dans l’architecture kOA étudiée, l’organisation de travail et ses rôles relèvent du contexte local d’Orgo ; les règles de participation et de modération sont propres à Konnaxion ; les permissions d’apprentissage dépendent du contexte de cours dans UCKK Moodle. Confondre l’authentification partagée avec l’autorité locale permettrait de contourner des mandats qui ont précisément été confiés à des propriétaires différents.

R-067 présente une règle d'architecture normative kOA : la fédération répond à la question de l'identité qui s'authentifie ; chaque application détermine ce qu'un compte local peut faire. Le document attribue à Orgo les appartenances organisationnelles, l'accès aux tâches, aux cas et l'administration du travail ; à Konnaxion les permissions de participation, modération et délibération ; à UCKK-Moodle les inscriptions, rôles de contexte, capacités et permissions académiques. Il exclut une équivalence universelle des rôles ; une correspondance locale appartient à la politique applicative. Dans une simulation, deux lignes de la matrice peuvent désigner la même personne sans que leurs permissions s'additionnent. Décrire une opération précise et son contexte, et vérifier que l'autorité qui prétend décider en est le propriétaire. Une intégration de connexion ne constitue pas une démonstration de compatibilité complète ni de déploiement effectif.

### Leçon 2 — Auditer les actes sans instaurer une surveillance totale

Pour examiner un acte, on doit pouvoir retrouver le mandat applicable, le contexte, l’objet modifié et les résultats des validations nécessaires. Un registre de sécurité complet au sens opérationnel ne doit pas enregistrer sans discernement toutes les activités privées. On choisit des preuves proportionnées à l’acte et une durée de conservation justifiée. La contestabilité exige qu’un responsable puisse expliquer pourquoi la règle a été appliquée. La protection des traces exige qu’une personne n’obtienne pas, par la procédure de recours elle-même, les informations auxquelles elle n’avait pas accès.

Il faut distinguer la trace qui prouve une décision de celle qui divulgue inutilement une situation personnelle. Dans une fiche d'audit synthétique, conserver l'identifiant fictif d'opération, la version de la règle, le domaine de responsabilité et le résultat autorisé/refusé, ainsi qu'une raison intelligible lorsque la politique le permet. Les données de contexte qui ne sont pas nécessaires à l'examen n'appartiennent pas automatiquement au registre diffusé. Une personne ayant produit une décision peut aussi vouloir interpréter sa propre trace : prévoir une voie de révision qui attribue un mandat d'examen indépendant dans le scénario, sans proclamer un rôle universel de recours. R-105 distingue révoquer une autorité future et traiter ses effets antérieurs ; l'audit doit rendre ces deux actes séparément compréhensibles. Une simple conservation de données ne produit ni sécurité ni contestabilité sans règles d'accès, capacité d'interprétation, correction et durée proportionnée.

### Leçon 3 — Éviter une souveraineté technique cachée

Une recommandation automatisée peut finir par imposer une décision quand personne ne sait comment elle a été produite, ne peut la mettre en doute, ni retrouver un processus alternatif. Le risque étudié n’est donc pas limité à la détention formelle du pouvoir. On vérifie si l’utilisateur peut demander les raisons, refuser une suggestion, recourir aux autorités responsables et poursuivre des activités essentielles autrement. La révocation retire une permission future ; le sort des effets déjà produits dépend d’un mécanisme de correction ou de réversibilité distinct. Prévoir la portabilité rend aussi la contestation plus effective.

R-073 décrit le risque d'une IA officiellement consultative mais de fait souveraine si l'institution ne peut comprendre, reproduire, contester ou remplacer ses résultats. Le document est un cas d'analyse, non une preuve empirique sur les composants kOA. Le cours transforme ces signaux en critères d'examen : recommandation automatiquement adoptée, règle de production inaccessible, absence de mode gouverné de reprise ou dépendance à une prestation distante. Si le lecteur ne peut obtenir toutes les informations privées d'un algorithme, la contestation peut néanmoins s'appuyer sur les critères appliqués, la provenance permise et une réévaluation humaine indépendante. Il faut signaler ce qui reste inaccessible. Le relecteur n'a pas à contourner des restrictions ni interroger un système réel. Mesurer si une autre voie raisonnable existe, si l'autorité peut refuser le résultat et si la responsabilité de la décision est intelligible.

### Leçon 4 — Dessiner une matrice de décisions plutôt qu'un tableau mondial de rôles

Une fonction « publier un document » paraît homogène, mais ses responsabilités varient selon le contexte. Le rôle éditorial d'un cours et le rôle civique d'une plateforme peuvent tous deux publier quelque chose, sans posséder le même objet. Identifier le domaine, l'opération, l'objet concerné et la politique de ce domaine. La matrice distingue un rôle qui propose, un rôle qui décide, un rôle qui exécute et un rôle qui examine un recours. Ces mandats peuvent appartenir à la même personne dans une petite organisation, mais leurs conditions restent séparées.

L'exercice s'appuie sur R-067 : une authentification commune ne fusionne pas les permissions. Construire une carte synthétique avec six opérations : consulter une vue, proposer un changement, modifier une tâche, valider une publication, contester un résultat et examiner des traces à accès limité. Pour chacune, noter propriétaire, rôle local, portée et conditions de décision. Une opération refusée est un résultat attendu lorsque le rôle est hors contexte. Tester les cas sans utiliser de comptes réels, ni tenter de changer des permissions effectives. Le but n'est pas de contourner la politique, mais de rendre vérifiable son application dans un jeu de rôle. Il reste nécessaire de vérifier les contrats et politiques actuels avant tout dispositif réel.

### Leçon 5 — Préparer révocation, correction et portabilité effectives

R-105 distingue le retrait d'autorité pour l'avenir de la réversibilité des effets passés. Une personne qui n'est plus membre d'un comité ne doit plus bénéficier de l'autorité liée à ce mandat ; cela ne transforme pas automatiquement toutes ses décisions antérieures en erreurs. Examiner leur validité au moment pertinent et prévoir la correction des décisions jugées inadéquates. La suspension d'un droit et la modification d'un objet nécessitent donc deux chemins documentés, avec leurs autorités respectives.

Le contre-pouvoir structurel ne s'arrête pas au droit de changer de système. R-105 énumère des formes de portabilité : données et artefacts, identité, titres et preuves de réputation, historique décisionnel, dossiers opérationnels, schémas et outils de déploiement. Une copie technique peut ne pas permettre la reprise institutionnelle si la reconnaissance des preuves ou l'accès au réseau disparaît. Dans une simulation, établir une « sortie effective » à partir d'une tâche concrète : retrouver un document autorisé, comprendre la décision précédente, reprendre une responsabilité dans un nouvel environnement. Consigner dépendances et coûts de formation sans présenter toute sortie comme forcément préférable. La contestabilité repose sur la possibilité d'action réelle et sur le droit de demander une correction proportionnée.

### Leçon 6 — Éprouver une dépendance automatisée sans devenir juge automatique

Pour une recommandation fictive, séparer la sortie d'un outil, la proposition qui la reprend, les preuves accessibles et la décision humaine. Un outil peut estimer la pertinence d'une demande, mais cette estimation ne doit pas par elle-même conférer ou retirer un droit. Définir des critères annoncés avant l'analyse, une procédure de traitement des incertitudes et une alternative non automatisée. Lorsque le résultat semble incohérent, la personne responsable peut suspendre sa prise en compte, demander une autre lecture ou reformuler le besoin. Documenter la décision et ce que l'observation n'établit pas.

Le cas R-073 invite à vérifier si les personnes peuvent contester, comprendre, reproduire ou remplacer les sorties. Pour l'atelier, organiser un jeu sur trois dossiers identiques : recommandations conformes, recommandation incorrecte, outil indisponible. Observer si l'instance conserve sa capacité de jugement et si une personne peut présenter une objection sans exposition disproportionnée. Le rapport décrit les conditions de remplacement et les points où une expertise est nécessaire. Il ne cherche pas à reconstruire un modèle privé ni à exploiter une vulnérabilité. La sécurité et la non-domination gagnent à être évaluées ensemble : une protection opaque impossible à examiner peut renforcer un pouvoir arbitraire, tandis qu'une transparence excessive peut réduire la protection de personnes.

### Étude de cas 1 — Analyse du scénario initial

Dans une association fictive, un responsable d’un groupe de travail est également animateur d’une discussion civique. Sa permission d’attribuer une tâche interne ne l’autorise pas à effacer les objections publiques. On inspecte chaque contexte séparément. Si son mandat de travail lui est retiré, les tâches qu’il a créées ne disparaissent pas automatiquement : leur devenir est examiné par l’autorité compétente avec des traces et un recours appropriés.

**Analyse :** l'authentification et les mandats locaux sont distincts. Le responsable ne reçoit pas une permission de modération en vertu de sa capacité d'attribuer une tâche. Le retrait du rôle de travail affecte les actes futurs ; la correction d'une tâche existante dépend de son propriétaire et d'un motif établi. Une trace permet l'examen sans exposer tout le dossier civique.

### Étude de cas 2 — Le recours qui dévoile le dossier

Dans un espace pédagogique fictif, une étudiante conteste l'évaluation d'une activité. Le dossier de recours contient des observations de plusieurs personnes dont les contributions sont privées. L'équipe propose de publier toute la trace pour démontrer la transparence.

**Analyse :** le recours a besoin d'une explication intelligible, des critères et d'un examen responsable ; il ne confère pas nécessairement l'accès aux contributions privées. Préparer une vue limitée aux éléments pertinents et une procédure pour l'autorité habilitée à examiner les pièces nécessaires. Les données de simulation sont inventées. Tester si le recours permet réellement de corriger une erreur sans omettre le résultat ou exposer un tiers. Expliquer les limites de la restitution et la responsabilité de l'examen. Les règles réelles d'accès et de conservation doivent être établies par les autorités compétentes.

### Étude de cas 3 — Une IA consultative qui impose la décision

Un groupe fictif classe des demandes d'accès à un atelier à l'aide d'un outil. Il ne connaît plus les critères qui expliquent les rangs, et toute demande mal classée est automatiquement écartée. Lorsque l'outil devient indisponible, le groupe ne peut traiter aucune demande.

**Analyse :** plusieurs indices du cas théorique R-073 sont réunis, sans que le scénario prouve un fait sur une application réelle. Séparer le classement suggéré du mandat de décision, publier des critères compréhensibles, proposer une procédure manuelle selon les mêmes contraintes et documenter les objections. Éprouver un dossier synthétique mal classé et un cas d'indisponibilité. La contestation ne doit pas devenir un accès aux données des autres personnes. La décision revient à l'instance habilitée ; les effets antérieurs nécessitent un examen distinct.

## 4. Atelier

Dessinez une matrice de quatre rôles et quatre opérations dans deux contextes distincts. Écrivez pour chaque opération l’autorité qui décide, le mandat attendu, la trace minimale et le mécanisme de recours. Construisez deux essais négatifs : authentification valide sans permission locale et permission révoquée. Décrivez séparément une procédure de correction pour l’effet d’un acte déjà exécuté.

### Exercice 1 — Authentifier ou autoriser

Un enseignant est reconnu par une identité commune et demande une opération de gouvernance civique.

**Corrigé :** l'identité fournit l'identification ; le droit doit être vérifié dans le contexte local compétent. Le rôle pédagogique n'établit pas le rôle civique, conformément à R-067.

### Exercice 2 — Propriétaire d'une tâche

Une tâche interne est présentée dans un espace public. Quel rôle peut modifier la tâche elle-même ?

**Corrigé :** le propriétaire opérationnel autorise la mutation selon ses propres règles ; une vue publique ne reçoit pas ce mandat par sa capacité d'affichage.

### Exercice 3 — Trace utile

Proposer quatre informations pour expliquer un refus d'admission synthétique.

**Corrigé :** opération fictive, domaine et objet, règle applicable versionnée, résultat et raison qualifiée. Conserver des éléments supplémentaires uniquement s'ils ont une finalité autorisée.

### Exercice 4 — Révocation

Un responsable perd son mandat à J3. Une décision valide prise à J2 disparaît-elle ?

**Corrigé :** non automatiquement. Le retrait concerne l'autorité future ; examiner les effets passés et le mécanisme de correction séparément.

### Exercice 5 — Réversibilité

Une publication reconnue contient une erreur établie. Que préserver lors de sa correction ?

**Corrigé :** état antérieur et statut, décision motivée de correction, nouvelle version et notifications nécessaires. L'accès aux pièces historiques demeure proportionné.

### Exercice 6 — Portabilité

Une personne peut télécharger ses documents mais pas ses preuves de compétences. Quelle limite ?

**Corrigé :** la migration du contenu ne suffit pas pour la reconnaissance. Examiner critères, métadonnées, formats autorisés et possibilité de réévaluation dans le nouvel environnement.

### Exercice 7 — Contestation

Une personne veut comprendre un classement mais le dossier contient des informations d'autrui. Proposer une restitution.

**Corrigé :** communiquer critères, éléments concernant sa propre situation et raison de décision dans la limite applicable ; permettre un examen habilité sans dévoiler les données d'autrui.

### Exercice 8 — Souveraineté cachée

Une recommandation automatisée est étiquetée « avis » mais jamais réexaminée. Quel test ?

**Corrigé :** simuler un résultat incohérent, vérifier si l'instance peut le rejeter selon critères explicites ; tester l'indisponibilité et une alternative gouvernée. Ne pas conclure à un abus intentionnel.

### Exercice 9 — Rôle de recours

Le rôle qui produit une décision prétend détenir par défaut le droit de juger toute contestation. Que vérifier ?

**Corrigé :** mandat, indépendance de l'examen, voie applicable et autorité compétente. Une responsabilité d'exécution ne confère pas automatiquement une compétence d'examen universelle.

### Exercice 10 — Résultat négatif

Dans un jeu de rôle, une opération hors contexte est refusée. Est-ce un échec du système ?

**Corrigé :** pas si le résultat attendu est précisément ce refus et que le motif est intelligible selon les règles. Documenter l'essai négatif et les limites de sa portée.

## 5. Traces

Conservez une matrice datée, les essais simulés, le résultat de chaque décision d’admission et une description de la protection des traces. Utilisez de faux identifiants. Notez les cas pour lesquels une procédure humaine est indispensable.

## 6. Délibération

Imaginez qu’une mesure de prévention empêche un participant autorisé d’exercer son mandat. Comment suspendre ou réexaminer la mesure sans créer un pouvoir de contournement sans contrôle ? Définissez une voie de recours et un délai.

### Évaluation formative 1 — Matrice locale

Établir les décisions d'accès de trois rôles locaux devant une tâche, une délibération et une publication académique fictives. **Réponse attendue :** chaque domaine conserve son autorité, aucune équivalence automatique. Rétroaction : relier chaque opération à sa politique et au résultat attendu. Critères : séparation identité/permission, propriétaire, méthode.

### Évaluation formative 2 — Mandat retiré et effets passés

Un rôle perd son accès après une décision contestée. **Corrigé :** revocation future, examen des effets antérieurs distinct, décision de correction et trace responsable. Critères : chronologie, motif et protection de la contestation ; aucune suppression automatique de l'histoire.

### Évaluation formative 3 — Alternative à une recommandation

Un outil consultatif devient indisponible. L'organisation ne connaît plus ses propres critères. **Réponse indicative :** reconstruire des critères gouvernés, prévoir une décision humaine, tester une alternative avec cas synthétiques et signaler les inconnues. Critères : contestabilité, dépendance, portabilité et provenance des décisions.

## 7. Livrable

Rapport de sécurité et de non-domination comprenant la matrice d’autorité, les résultats de vérification et une analyse de la révocation, de la réversibilité et de la possibilité de quitter les dépendances.

### Projet d’application — Audit défensif et contestabilité

Concevoir une association fictive à deux domaines de responsabilité et trois rôles locaux. Produire matrice de permissions par opération, règle de journalisation et vue d'audit, procédure de révocation et de correction, exercice de recours avec donnée synthétique limitée, audit de sortie et exemple d'avis automatisé contesté. Jouer six décisions d'admission, dont deux refus attendus et un résultat à examiner. Documenter l'écart et la correction, sans utiliser de comptes, accès, données ou infrastructure réels.

**Grille pédagogique proposée sur 20 :** frontières et mandat (4), trace proportionnée (4), révocation/correction (4), recours et alternatives (4), preuves de simulation et limites (4). 4 = cohérent et éprouvé, 2 = partiel, 0 = absent ou contradictoire ; 1 et 3 = niveaux intermédiaires justifiés. Le barème ne modifie aucune pondération officielle.

## 8. Révision

Démontrez par les essais qu’un rôle n’agit pas hors de son contexte, qu’une révocation ne réécrit pas l’historique et que la contestation n’expose pas les traces privées.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Le pouvoir indirect d'un rôle

Une organisation fictive utilise une connexion commune. Un responsable de tâches tente une publication académique sans permission spécifique ; une lecture d'IA classe les demandes et est adoptée sans examen. Une personne privée de son ancien rôle réclame un historique des décisions qui la concernent.

**Questions :** 1. distinguer identité et autorité selon les domaines (4) ; 2. définir une trace d'admission proportionnée (4) ; 3. distinguer révocation et correction (4) ; 4. qualifier le risque de souveraineté cachée et proposer une alternative (4) ; 5. décrire un recours et une sortie effective (4).

**Corrigé :** 1. l'identité commune ne fournit pas un droit local ; vérifier le propriétaire et le mandat ; 2. identifiant synthétique, règle, contexte, résultat, motif qualifié ; 3. retrait futur, examen séparé des effets passés ; 4. risque de dépendance au classement non contesté, critères gouvernés, possibilité de refus et réévaluation ; 5. examen habilité avec vue limitée, format et preuves portables autorisés, estimer les fonctions réutilisables.

**Grille proposée :** quatre points par question pour distinction, justification, mise en pratique synthétique et limites. Les modalités officielles restent celles du registre.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA305.

## 9. Archive

Les analyses de profils et d’autorité sont des descriptions conditionnelles des documents datés. Conservez les décisions de sécurité étudiées, les exceptions proposées et leurs justifications ; un rapport simulé n’équivaut pas à un audit d’une installation réelle.

### Références reliées à la matrice éditoriale

- **R-067 — Autorisation locale et identité fédérée.** Définir les autorisations locales. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/40-integration/identity-oidc/local-authorization.md`.
- **R-105 — Révocabilité, réversibilité et portabilité.** Évaluer révocation et réversibilité. Reconstruction analytique du corpus ; propositions à discuter. Référence : `projets/power-dynamics-31578de7/documents/constitution/revocability-exit-portability.md`.
- **R-073 — Cas analytique de souveraineté cachée de l’IA.** Identifier la capture par les valeurs par défaut. Scénario ou cas analytique, non preuve empirique. Référence : `projets/power-dynamics-31578de7/documents/cases/ai-hidden-sovereignty.md`.

### Points ouverts avant publication

Scénario concret de transparence proportionnée, données personnelles fictives.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
