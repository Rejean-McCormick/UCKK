# UCKK-KOA303 — Archives vivantes, post-mortems et mise à jour du canon

> **Statut :** matière pédagogique V2 approfondie, proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Apprendre à maintenir un canon documentaire vivant : versions, décisions éditoriales, corrections, post-mortems et révisions.

Une archive vivante conserve simultanément les traces du passé et les conditions de leur réutilisation. Pour un collectif, le défi n’est pas de choisir entre tout garder et actualiser : il faut savoir distinguer le document adopté qui sert à agir, les sources qui le justifient et les versions qui éclairent l’évolution de cette décision.

**Objectifs du registre :**

- tenir un registre.
- versionner un canon.
- documenter une correction.
- relier archive et apprentissage.

## 2. Concepts

**Canon** : version explicitement retenue comme référence pour un contexte donné. **Historique** : succession d’états, de changements et de justifications. **Révision** : nouvelle formulation ou correction, documentée. **Retour à une version antérieure** : choix d’une version précédemment connue sous des conditions déterminées ; ce n’est pas l’annulation de l’existence des versions intermédiaires.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Séparer récit, source et version normative

Un texte de synthèse peut aider le lecteur à comprendre une longue documentation sans devenir la source de toutes les prescriptions. La politique éditoriale étudiée du livre kOA distingue les couches de récit et les sources de référence. Lors d’une mise à jour pédagogique, on conserve la référence à la spécification et à sa version ; on vérifie si le passage vulgarisé la représente encore correctement. Une note de travail ou un scénario ne bénéficie pas automatiquement de l’autorité d’un document adopté.

Ancrage documentaire : R-083 expose une politique d'autorité éditoriale pour un ouvrage. La V2 de cet ouvrage gouverne les recherches V1 préservées ; un chapitre détaillé plus ancien peut conserver des pistes abandonnées et ne prévaut pas pour autant sur la décision ultérieure. Les récits de fiction établissent ce qu'un récit contient et peuvent servir de cas d'interprétation, mais ne démontrent pas l'efficacité d'un mécanisme dans le monde réel. R-083 exige aussi de consulter les sources techniques pertinentes lorsqu'une affirmation concerne l'implémentation actuelle. Dans un registre de cours, distinguer donc quatre champs : version de la source, version de l'adaptation pédagogique, état d'adoption, portée de la preuve. Une version source plus détaillée n'est pas automatiquement la plus autorisée ; une référence conservée peut rester utile sans être applicable. Le statut et les droits de reproduction sont des questions distinctes.

### Leçon 2 — Intégrer les enseignements d’un post-mortem

Le post-mortem indique les circonstances, faits et incertitudes d’une action ainsi que les suites proposées. Pour transformer une de ses recommandations en canon, il faut une décision de modification qui précise pourquoi la version précédente ne suffit plus. La discussion doit aussi déterminer si ce problème justifie une modification générale ou une simple exception locale. Un changement sans motif lisible constitue en pratique une perte de mémoire, même si l’historique logiciel des fichiers reste disponible.

R-096 précise que les sorties de la couche mémoire et apprentissage ne modifient pas automatiquement le canon. Un retour de terrain peut produire un bilan, une leçon réutilisable ou un candidat de mise à jour des connaissances. L'objet candidat doit repasser par provenance, structuration, validation et canon. Pour appliquer cette distinction, relever dans le bilan : contexte, intention formulée avant l'action, observation, écart, mesure disponible, inconnue, recommandation et responsable de la décision. Une recommandation non adoptée reste lisible et contestable sans se transformer silencieusement en règle. On peut utiliser une échelle de gravité ou un ordre de priorité comme outil pédagogique, mais pas comme preuve de cause. Le bilan doit permettre à un autre lecteur de distinguer l'événement, le jugement et la décision de changement.

### Leçon 3 — Réviser sans faire disparaître le passé

Dans la proposition de fonctionnement de Kristal en version 6, sélectionner une version n’équivaut pas à modifier l’histoire, et le retour à un état antérieur obéit à des vérifications : intégrité, état du cycle de vie, références de validation et reconnaissance, conditions d’applicabilité et politique du propriétaire. Ces distinctions sont utiles en dehors du logiciel : un collectif peut revenir à une procédure éprouvée tout en reconnaissant l’essai suivant et sa conclusion. Il faut néanmoins vérifier que le retour n’introduit pas d’incompatibilité avec des décisions ou obligations entrées en vigueur depuis.

R-102 décrit la sélection d'une version de contenu, projection ou politique pour un consommateur dans la spécification historique v6. Elle distingue cette activation de l'histoire canonique. La vérification d'une ancienne projection suppose d'identifier le contenu source, son état de cycle de vie, les références de validation ou reconnaissance, la politique de lecture, l'environnement d'application, la compatibilité et la politique du propriétaire opérationnel. Un retour ne dispense pas de ces conditions. Une permission de consommation ancienne peut être devenue incompatible avec une règle ultérieure. Pour un cours, conserver une fiche d'admissibilité datée à côté du journal des versions. La procédure d'exécution reste sous l'autorité du système responsable ; activer un contenu de référence n'accorde pas les permissions opérationnelles correspondantes. Il ne s'agit pas ici d'une commande de retour réelle.

### Leçon 4 — Tenir un registre des affirmations et des décisions

Un journal de modifications textuelles répond à « qu'a-t-on écrit ? » mais pas nécessairement à « que peut-on affirmer ? ». Pour une proposition de connaissance, détailler le périmètre, la qualité et le statut de la preuve, la version du texte qui l'utilise et la décision éditoriale qui l'accepte. Par exemple, « trois exercices d'un atelier fictif présentaient une ambiguïté » est une observation de simulation ; « tous les usagers préfèrent cette méthode » ne suit pas de cette observation. La nouvelle formulation doit préserver la première distinction.

R-083 demande de propager certaines décisions dans les registres de l'ouvrage : état canonique, registre de décisions, registre des affirmations, matrice de traçabilité et textes pertinents selon la portée. Transposer prudemment cette politique : un identifiant stable relie une décision aux artefacts affectés, et la révision n'est considérée complète qu'une fois ces liens examinés. L'exercice propose une liste de vérification, sans attribuer aux outils de l'ouvrage une automatisation non documentée. Un état antérieur n'est pas supprimé parce que son affirmation devient insuffisante ; une mention de remplacement indique la décision et la raison. Un lecteur peut ainsi comprendre l'évolution et retrouver la preuve de chaque changement, sans prendre un brouillon pour le canon.

### Leçon 5 — Concevoir une boucle de retour avec responsabilités

Le bilan doit induire une prochaine action observable. Si la difficulté est une provenance manquante, attribuer la tâche de retrouver la source autorisée. Si l'ancienne règle est trop large, proposer une rédaction conditionnelle et un essai comparable. Si un écart est local, éviter la modification générale tant que son champ n'est pas établi. Le responsable de validation ne doit pas être un simple automate de clôture : il doit identifier ce qui reste incertain et les limites de son mandat.

R-096 décrit un cycle allant de l'action aux traces et au retour, puis à l'apprentissage et à la capacité mise à jour. La réutilisation implique le passage vers d'autres fonctions, notamment structuration et validation des connaissances, délibération, exécution et apprentissage. Pour une simulation, inscrire sur chaque flèche le propriétaire, le statut de l'objet reçu et le résultat réputé établi. Le candidat de correction n'est pas une action exécutée. L'enregistrement de la décision distingue adoption, demande de révision, refus motivé ou exception locale. Un retour ultérieur compare résultat attendu et résultat observé ; sans comparaison, l'archive accumule des récits mais ne démontre pas une amélioration.

### Leçon 6 — Assurer l'accès à l'historique sans exposer les personnes

Une archive vivante contient assez d'informations pour rendre un changement intelligible et assez peu pour éviter une collecte sans finalité. Par exemple, un retour pédagogique peut signaler qu'un gabarit était ambigu sans recopier tous les messages privés des participants. Définir une vue de consultation de l'état actuellement adopté, une vue des décisions de révision et une vue des pièces dont l'accès reste limité. Chaque vue indique ce qu'elle ne contient pas ; l'omission justifiée d'un détail n'autorise pas à inventer un consensus.

La qualité de la transmission se mesure par un essai de reprise : remettre à un lecteur fictif la version courante, la version remplacée, la décision et deux sources, puis lui demander de reconstruire la raison du changement. S'il confond la date du fichier et l'autorité de la version, clarifier les métadonnées. S'il doit lire une pièce privée sans justification, revoir la vue ou le dossier. Si un retour doit être examiné, noter les conditions de compatibilité et la décision responsable dans un nouveau registre. L'objectif est de maintenir la mémoire de l'apprentissage plutôt que conserver indifféremment toute information. Les politiques d'accès et de durée relèvent des autorités réelles compétentes.

### Étude de cas 1 — Analyse du scénario initial

Le guide d’accueil fictif d’une maison communautaire a deux versions : la première donne une marche à suivre orale, la seconde prévoit uniquement un formulaire. Un bilan documente l’impossibilité d’accès au formulaire pour certains usagers. L’équipe élabore une troisième version offrant les deux voies, désigne explicitement cette version comme actuelle et conserve l’explication des deux versions antérieures. Une personne consultant un ancien guide peut découvrir qu’il n’est plus celui qui s’applique.

**Analyse :** l'ancienne règle reste intelligible mais ne doit pas s'appliquer comme règle courante. La deuxième version et ses difficultés sont préservées. La troisième doit satisfaire le besoin et être explicitement adoptée, pas seulement écrite. Une fiche courte explique les modalités et une vue de synthèse renvoie aux décisions et éléments de preuve.

### Étude de cas 2 — Le chapitre séduisant mais dépassé

Un manuel fictif comporte une spécification adoptée datée J2 et un ancien chapitre J1 plus détaillé. Le chapitre affirme qu'une projection prend elle-même la décision ; la spécification attribue la décision à un rôle humain habilité. L'éditeur propose de conserver le chapitre parce qu'il est pédagogique, en remplaçant simplement deux phrases sans note.

**Analyse :** une incohérence de statut demeure. Préserver le chapitre original comme recherche historique, rédiger l'adaptation actuelle selon la décision J2 et relier les affirmations affectées à leurs sources. Une note de version indique pourquoi l'ancienne description ne doit plus être appliquée. Vérifier les exemples et évaluations qui dépendent de cette affirmation. Le dossier ne prouve pas que l'architecture J2 est effectivement déployée. Après revue, un lecteur doit pouvoir distinguer récit, prescription de conception et essai de fonctionnement observé.

### Étude de cas 3 — Retour refusé lorsque la portée a changé

Un espace documentaire fictif utilise une vue actuelle V3. V2 est intacte et connue. Après une erreur de mise en forme, un responsable envisage de revenir à V2, mais les règles d'accès du contexte ont changé depuis son adoption. V2 révèle une pièce désormais limitée.

**Analyse :** l'intégrité de V2 n'établit pas son admissibilité présente. Suspendre le retour de ce contexte, traiter le défaut par une correction candidate et examiner une vue antérieure compatible. Documenter l'identité de l'artefact, les conditions devenues différentes et la décision. Conserver V2 à accès approprié dans l'histoire, sans l'exposer automatiquement. Un nouvel essai doit vérifier la vue et son contrôle d'accès avant toute adoption. La correction de présentation et la modification de contenu sont deux actes différents.

## 4. Atelier

Écrivez une première version de dix lignes d’une règle locale fictive. Simulez un incident qui révèle sa limite, rédigez un court post-mortem et proposez une nouvelle version. Séparez dans votre dossier les sources, les versions du texte, la décision d’adoption, les annotations du lecteur et les procédures antérieures. Ajoutez les conditions d’un éventuel retour, avec un cas où il faudrait le refuser.

### Exercice 1 — Version et autorité

Deux versions datées J1 et J2 existent. J2 est un brouillon. Laquelle sert de référence ?

**Corrigé :** celle adoptée dans le contexte, éventuellement J1. La chronologie seule ne détermine pas le statut. Noter la version active et la décision d'adoption.

### Exercice 2 — Qualifier une source

Un roman décrit un mécanisme efficace. Peut-on le présenter comme résultat expérimental ?

**Corrigé :** non. R-083 distingue contenu narratif et preuve externe. La fiction soutient interprétation et exploration de cas, non affirmation empirique. Une mesure externe reste à rechercher et vérifier.

### Exercice 3 — Écrire un constat

Reformuler « cette règle est mauvaise » dans le cas du formulaire inaccessible.

**Corrigé :** « Dans la simulation, deux rôles n'ont pas pu obtenir le document à travers la modalité prévue ; la cause exacte reste à examiner. » Distinguer observation, hypothèse et appréciation.

### Exercice 4 — Décision traçable

Quatre objets existent : proposition P, preuve E, décision D, version V. Définir les liens.

**Corrigé :** P cite E ; D statue explicitement sur P et ses conditions ; V représente le contenu adopté par D. Les objets remplacés et leur portée restent identifiables.

### Exercice 5 — Candidat ou canon

Un bilan propose une modification de règle. Le logiciel peut-il la publier immédiatement comme obligation ?

**Corrigé :** non. Selon R-096, la mémoire peut fournir un candidat ; la validation et l'adoption restent distinctes. La proposition est signalée comme ouverte et transmise à l'autorité compétente.

### Exercice 6 — Retour à un état

Une vieille version est disponible mais sa politique d'accès n'est pas compatible avec le contexte. Que conclure ?

**Corrigé :** la disponibilité ne suffit pas. Suspendre le retour, vérifier admissibilité, compatibilité et politique du responsable. Conserver l'historique.

### Exercice 7 — Révision proportionnée

Un cas local montre que le texte est insuffisant dans un seul contexte. Que proposer ?

**Corrigé :** examiner une exception locale documentée ou une formulation conditionnelle, et comparer à une règle globale. Ne pas généraliser un seul cas sans preuve.

### Exercice 8 — Conserver utilement

Un retour pédagogique comprend un commentaire privé et une difficulté reproductible. Proposer une trace partagée.

**Corrigé :** décrire anonymement la difficulté, le contexte fictif, la preuve utile et les limites ; protéger le commentaire selon la finalité et les permissions. La vue partagée ne doit pas révéler un contenu privé.

### Exercice 9 — Corriger une affirmation

Un document indique qu'un dispositif est déployé, alors que la source est une spécification candidate. Réviser.

**Corrigé :** écrire « la spécification propose ce dispositif ; l'état de déploiement n'est pas établi ». Relier la correction à la source, identifier les consommateurs de l'affirmation et revoir les documents dépendants.

### Exercice 10 — Vérifier la reprise

Un lecteur reçoit trois fichiers sans indication d'état. Quels compléments ?

**Corrigé :** identifiants, version de chaque objet, décision d'adoption ou remplacement, portée, liens sources et statut. Ajouter note de procédure et faire reprendre la situation sans explication orale.

## 5. Traces

Consignez l’identifiant de la règle, les dates et responsables fictifs, la version de référence, les versions remplacées, les enjeux d’applicabilité et les preuves qui ont justifié la révision. Identifiez le statut des propositions encore en discussion.

## 6. Délibération

Une ancienne version conserve-t-elle une valeur pédagogique même lorsqu’elle ne doit plus être appliquée ? Débattez des avantages du maintien des erreurs passées et des nécessités de confidentialité.

### Évaluation formative 1 — Classer trois objets

Présenter une procédure adoptée, une annotation et un résultat de simulation. **Réponse attendue :** la première sert de référence dans le contexte, l'annotation représente une perspective, le résultat établit seulement un fait de simulation. Rétroaction : si l'annotation est plus récente, elle ne remplace pas la procédure. Critères : statuts explicites, versions et portée.

### Évaluation formative 2 — Bilan et décision

Un groupe fictif constate quatre erreurs de saisie parmi neuf fiches. Il propose une grille plus claire. **Corrigé :** documenter dénominateur et critères, formuler une hypothèse sur les ambiguïtés, décrire un candidat de correction, désigner une validation et une reprise comparable. Le bilan ne démontre ni cause universelle ni modification effective. Critères : preuve, décision distincte, réexamen.

### Évaluation formative 3 — Retour admissible

Une ancienne projection est intacte, mais une règle actuelle interdit sa consultation dans un contexte. **Réponse attendue :** ne pas activer automatiquement ; contrôler la portée et la politique actuelle, conserver l'histoire et proposer une alternative révisée. Rétroaction : ajouter les conditions de retour et l'instance habilitée. Critères : intégrité, applicabilité, autorité, mémoire.

## 7. Livrable

Dossier d’évolution d’un article canonique : version initiale, post-mortem, nouvelle rédaction, journal de révision, statut de chaque objet et stratégie de retour documentée.

### Projet d’application — Registre d'évolution d'une règle

Créer le dossier fictif d'un guide contenant une première règle, un bilan, deux hypothèses concurrentes, une proposition V2 et une décision motivée. Définir au moins trois cas de lecture : version actuelle, ancien texte pédagogique, candidat non adopté. Produire un tableau de propagation pour les fiches et évaluations affectées, un protocole de retour avec un cas refusé et une vue de consultation proportionnée. Faire reprendre le dossier par un pair fictif, puis corriger les ambiguïtés constatées. Indiquer les références utilisées et ce que l'exercice ne démontre pas.

**Grille pédagogique proposée sur 20 :** statut et provenance (4), bilan et liens (4), décision et propagation (4), conditions de retour (4), archive et reprise (4). Pour chaque dimension : 4 = lisible et éprouvée ; 2 = partielle ; 0 = absente ou contraire au périmètre ; 1 et 3 = appréciations intermédiaires motivées. Cette grille ne modifie pas les pondérations officielles du registre.

## 8. Révision

Faites identifier par une autre équipe, sans assistance, le texte actuel, la raison du changement et l’état de la version antérieure. Si un de ces éléments est ambigu, améliorez le dossier.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — Révision d'une règle et retour

Situation fictive : un guide V1 était adopté. Un retour d'atelier note deux ambiguïtés et recommande V2. Le brouillon V2 est diffusé sans décision. Plus tard, une précision du contexte rend l'ancien V1 non admissible pour un groupe.

**Questions :** 1. distinguer versions, faits et propositions (4) ; 2. écrire les liens de traçabilité d'une décision de révision (4) ; 3. expliquer où le bilan rejoint la validation (4) ; 4. proposer les conditions de retour ou refus (4) ; 5. concevoir un essai de reprise et une vue proportionnée (4).

**Corrigé indicatif :** 1. V1 adoptée dans sa portée d'origine, observation limitée, V2 candidate ; 2. preuve vers proposition, décision et version, consommateurs affectés ; 3. candidat structuré, provenance, validation humaine selon mandat, décision ; 4. état exact, politique, contexte, compatibilité, responsable, refus si incompatibilité ; 5. remettre des objets synthétiques identifiés à un lecteur, mesurer identification de l'état et raison de modification, protéger pièces non nécessaires.

**Grille proposée :** quatre points par question pour distinctions exactes, références ou preuves, justification et limites. Les pondérations inscrites au registre restent inchangées.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA303.

## 9. Archive

L’archive du dossier indique la politique de conservation applicable, ses références, le statut de validité de chaque texte et un index des liens. Elle conserve les divergences significatives plutôt que de réécrire les traces comme si tous avaient toujours été d’accord.

### Références reliées à la matrice éditoriale

- **R-083 — Politique de sources et de versions.** Séparer sources, versions et couches narratives. Architecture ou protocole du livre, non manuscrit publié. Référence : `projets/book-civilizational-coherence-7d59ee3b/documents/book-definition/core/14_SOURCE_AND_VERSION_POLICY.md`.
- **R-096 — Mémoire et apprentissage.** Transformer les incidents en leçons. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/09_memory_learning.md`.
- **R-102 — Activation et retour à un état antérieur en v6.** Montrer qu’un retour arrière ne réécrit pas l’historique. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v6/Workflow-Activate-Rollback-Downgrade.md`.

### Points ouverts avant publication

Gabarit de registre de révision avec responsabilité et justification.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
