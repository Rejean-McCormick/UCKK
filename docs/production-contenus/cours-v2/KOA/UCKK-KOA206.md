# UCKK-KOA206 — ethiKos : délibération structurée et décision civique

> **Statut :** matière pédagogique, version V2 approfondie proposée, non validée. Cours approfondi autonome ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Étudier la délibération comme pipeline : consultation, arguments structurés, drafting, décision, accountability.

Une discussion qui accumule des commentaires sans rendre visibles les options, les objections et l’autorité de décision risque de prolonger le conflit. Ici, on construit une délibération dont la décision peut être expliquée et contestée, puis suivie dans le temps.

**Objectifs du registre :**

- structurer un débat.
- produire une décision publiable.
- documenter la contestation.
- relier délibération et exécution.

## 2. Concepts

**Consultation** : collecte d’avis. **Argument** : justification délimitée d’une proposition. **Amendement** : modification soumise à examen. **Lecture** : résultat brut ou interprété d’une mesure de soutien. **Décision civique finalisée** : choix enregistré par le propriétaire compétent, distinct de la lecture et du travail qui en découle.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Transformer une discussion en matière examinable

R-086 présente la délibération comme une mise en forme du raisonnement collectif, sans lui donner la fonction de décider. La formulation d’un enjeu précède les options ; chaque option doit avoir des raisons, des objections identifiables et une description de ses contraintes. On garde les amendements et leurs auteurs dans un périmètre proportionné. Un désaccord ne se résout pas en fusionnant tous les textes : il faut préciser la question à laquelle chaque proposition répond et ce qu’il faudrait vérifier pour faire évoluer l’opinion.

Le document R-086, effectivement consulté, se présente comme une définition conceptuelle et non normative de la couche 06. Il décrit la succession des connaissances structurées, arguments, objections, alternatives, amendements, convergence ou divergence et matière prête pour décision. Ce vocabulaire aide à constituer un dossier dont le lecteur peut reconstruire la question. Il ne spécifie pas un format d'API pour un débat. Dans une séance fictive, attribuer un identifiant local à la question et aux options. Pour chaque argument, indiquer la proposition à laquelle il répond, sa source ou son statut d'hypothèse, et les conditions sous lesquelles il vaut. Un amendement ne doit pas effacer la version antérieure : il modifie un objet défini. Un tableau de convergences et de désaccords peut alors montrer ce qui demeure ouvert, sans produire artificiellement l'unanimité ni présenter une interprétation comme un fait vérifié.

### Leçon 2 — Distinguer les lectures du choix final

La décision d’architecture R-087 attribue la finalisation des décisions civiques de Konnaxion à eThikos après des lectures éventuelles, notamment Smart Vote ou EkoH. Le résultat d’une lecture est une aide à la décision, pas un acte final à lui seul. Une décision publiable doit donc préciser l’option retenue, la procédure et la justification de l’autorité compétente ; une lecture défavorable ne doit pas être supprimée pour rendre la décision plus consensuelle qu’elle ne l’est. Un choix qui suit une majorité et un choix qui s’en écarte demandent tous deux une procédure lisible.

Le texte accepté de l'ADR-0007 dans R-087 établit une frontière de conception précise : délibération Konnaxion/eThikos, lectures, étape de décision, DecisionRecord finalisé par son propriétaire. C'est ce dernier objet qui constitue l'événement source de la transmission opérationnelle. La décision d'architecture n'impose pas une formule politique générale, et ne prouve pas le fonctionnement d'un raccordement sur un site donné. L'atelier représente donc trois dossiers distincts : compte rendu de consultation, lectures comparables, dossier de décision finalisée. Dans ce dernier, on indique l'option, la règle effectivement applicable, l'autorité qui l'applique, les motifs et les contestations encore ouvertes. Si cette autorité n'est pas identifiable, la préparation du dossier s'arrête au projet de décision. L'apprenant doit pouvoir expliquer pourquoi une mesure de soutien peut éclairer le choix sans se substituer à la légitimité qui le rend recevable.

### Leçon 3 — Passer du choix au travail sans fusionner les rôles

R-087 prévoit, pour une décision civique de ce périmètre, une transmission directe du DecisionRecord finalisé de Konnaxion vers Orgo. La conséquence opérationnelle relève d’Orgo ; Konnaxion conserve l’état civique, et UCKK peut, indépendamment, exploiter la décision pour sa fonction de diffusion. Une transmission documentée ne prouve pas qu’un raccord natif soit déployé. R-010, document de cadrage d’Orphée, rappelle que la couche de gouvernance ne se confond pas avec l’autorité humaine, pédagogique ou institutionnelle.

Pour le cas de transmission, R-087 décrit des frontières : contrat authentifié, versionné et idempotent ; aucun accès direct de Konnaxion aux tables d'Orgo ; Orgo conserve ses Signaux, versions de flux de travail, dossiers et tâches. Une même demande transmise deux fois ne signifie pas deux autorisations politiques distinctes. Le retour d'impact durable relève d'une opération d'intégration, d'une boîte d'envoi et d'un reçu terminal dans la direction Orgo vers Konnaxion. On représente ces obligations sur papier, sans déduire un point d'accès, une configuration ou une qualification. R-010, document de cadrage version 0.1 d'Orphée, donne un exemple de séparation des formations, de la gouvernance collective, de l'autorité humaine et de la mémoire. Dans cet exemple, une priorité pédagogique peut être discutée collectivement sans que Konnaxion puisse lui-même reconnaître un diplôme ou décider d'un mandat institutionnel.

### Leçon 4 — Constituer une matière prête pour décision

Une assemblée fictive doit examiner l'usage d'une salle communautaire. Avant de demander un choix, elle écrit une question qui précise la ressource, les personnes concernées et la durée du pilote. Un dossier comporte les options non incompatibles avec le mandat, les prérequis, les effets attendus et les raisons de désaccord. L'animateur distingue une objection sur la faisabilité d'un désaccord sur la valeur accordée à un objectif. La première peut demander une vérification ; le second nécessite souvent une discussion du critère de choix.

Préparer la matière pour décision signifie rendre les conditions de chaque option compréhensibles. Une option conditionnelle doit préciser ce qui la rend recevable, et non masquer une impossibilité derrière une rédaction vague. Le document R-086 invite à organiser le raisonnement de façon examinable. On peut obtenir un état commun des désaccords sans conclure à une préférence partagée. Le facilitateur conserve les objections résiduelles et soumet à l'instance habilitée un dossier daté, portant clairement le statut « proposition ». Cette précaution protège les personnes qui n'ont pas les mêmes moyens d'expression.

### Leçon 5 — Finalisation et contestation

Une décision publiable doit avoir un objet, une portée, un auteur ou une instance compétente, une procédure appliquée et une justification. Une fois un dossier finalisé, une nouvelle objection ne devrait pas réécrire silencieusement le passé : elle peut ouvrir une demande de correction, une nouvelle délibération ou une nouvelle décision selon les règles prévues. Préserver les raisons archivées permet de répondre à la question « pourquoi ce choix? » même si la règle évolue.

Dans un exercice, définir une durée de validité du choix et une voie de recours. Il peut s'agir d'un pilote à réexaminer après quatre semaines. Un message d'information au collectif distingue décision retenue et possibilité de révision. Les motifs peuvent être accessibles sans divulguer tous les éléments de preuve ou données personnelles ; préciser les limites d'accès. La décision d'architecture R-087 traite de la finalisation de l'état civique, pas d'une compétence universelle de la plateforme. Une instance humaine dont le mandat est absent ou dépassé ne devient pas légitime en enregistrant un DecisionRecord.

### Leçon 6 — Rendre la mise en œuvre contrôlable

Une décision peut demander une conséquence opérationnelle sans que celle-ci soit encore exécutée. La transmission décrite par R-087 sépare événement source finalisé et travail chez Orgo. Un dossier d'atelier indique le responsable pressenti, les conditions de déclenchement, les critères de résultat et le chemin de retour. Le choix de lancer un pilote n'établit pas que les ressources sont disponibles ni que le travail est achevé. Les accusés de réception de l'exercice sont donc classés comme états intermédiaires : demande préparée, acceptée, en attente ou non confirmée. La preuve de résultat répond à une autre question.

Simuler une interruption après acceptation : l'équipe découvre que la salle n'a pas été réservée. Elle ne marque pas le pilote achevé ; elle documente le blocage et renvoie à l'autorité compétente si une modification du choix est nécessaire. Une nouvelle tentative ne doit pas multiplier les conséquences. Le lecteur du dossier peut retrouver la décision source et le résultat opérationnel sans prendre l'un pour l'autre. Le retour d'expérience nourrit une nouvelle délibération plutôt qu'une modification silencieuse de l'état civique.

### Étude de cas 1 — Analyse du scénario initial

Un groupe fictif hésite entre ouvrir un local en soirée, ouvrir le samedi ou tester une formule hybride. Les raisons portent sur l’accès, les coûts et la présence de responsables. Un amendement limite le pilote à quatre semaines. La décision motivée retient le pilote hybride et demande une évaluation après la dernière semaine ; la tâche de collecte revient à une équipe distincte.

**Analyse.** Le groupe conserve les trois options, les contraintes, la version du pilote, la raison du choix et les éventuels désaccords. La décision indique sa durée et le retour attendu. L'équipe de collecte reçoit un mandat spécifique et une responsabilité de rapport ; elle ne décide pas un changement de durée à elle seule.

### Étude de cas 2 — Un choix et un avis divergent

Des participants fictifs souhaitent ouvrir un atelier plus longtemps. Une lecture courante favorise les soirées ; une lecture fondée sur la disponibilité des responsables fait ressortir le samedi. Les deux lectures reposent sur des populations et des critères différents. L'instance compétente retient une alternance provisoire, car la disponibilité est incertaine.

La justification doit distinguer le désaccord exprimé, l'incertitude matérielle et la règle du pilote. On ne présente pas l'alternance comme résultat mathématique des lectures. La contestation d'une estimation de disponibilité est conservée avec un besoin de vérification ; la procédure fixe une réévaluation. La fiche de décision et le retour d'exécution sont des objets séparés. Une note de cours tirée de ce cas concerne le raisonnement, non une autorité réelle sur un local.

### Étude de cas 3 — Un dossier confirmé à moitié

Une décision fictive finalisée autorise la préparation d'un guide. Le message transmis au propriétaire opérationnel indique que le travail est accepté. Un autre participant annonce déjà le guide livré, alors que la rédaction a été interrompue par une contrainte de disponibilité.

L'analyse utilise R-087 : Konnaxion conserve la décision ; l'acceptation par Orgo ne constitue pas la livraison d'un résultat. On corrige l'état affiché en distinguant demande, traitement et résultat constaté. La conséquence doit être reliée à l'événement source, et les nouvelles tentatives ne doivent pas multiplier le même travail. Le groupe conserve un reçu fictif d'acceptation et une observation de blocage, puis définit qui décide d'un amendement éventuel. Aucun raccordement réel n'est exécuté.

## 4. Atelier

Distribuer les rôles de participant, modérateur, décideur et responsable de travail. Rédiger une question, trois options, six arguments et un amendement. Simuler une décision et un refus de mise en œuvre si une condition attendue n’est pas remplie.

### Exercice 1 — Formuler l'enjeu

Transformer « faut-il améliorer l'atelier? » en question exploitable pour quatre semaines.

**Corrigé :** proposer une question portant sur les horaires, la ressource, les contraintes et la durée du test. Nommer les personnes concernées et l'autorité qui peut choisir. Une question précise limite les divergences d'interprétation sans empêcher une contestation du périmètre.

### Exercice 2 — Distinguer preuve et préférence

Une participante fictive dit préférer les soirées ; un document indique que la salle ferme à dix-sept heures. Comment structurer ces éléments ?

**Corrigé :** la préférence devient contribution ou argument lié à l'option ; le document devient preuve à vérifier avec sa date. Les deux sont pertinents mais n'ont pas le même statut. Une conclusion doit expliquer la contrainte et le besoin, plutôt que qualifier la préférence d'erreur.

### Exercice 3 — Décrire un amendement

Une option prévoyait huit semaines ; on demande un pilote de quatre. Quelle trace garder ?

**Corrigé :** référence à l'option initiale, modification proposée, motif, auteur ou rôle, état d'examen et décision de retenir ou rejeter. Conserver les versions. Le remplacement silencieux empêcherait de reconstruire le raisonnement collectif.

### Exercice 4 — Qualifier deux lectures

Une option reçoit neuf soutiens bruts contre six. Une lecture consultative différente privilégie l'autre option. Peut-on déduire le choix final ?

**Corrigé :** non. Présenter les deux résultats avec leur périmètre, leur règle et leurs limites, puis identifier la procédure de décision et l'autorité compétente. Le choix ne résulte pas automatiquement d'une formule de combinaison.

### Exercice 5 — Décrire un désaccord résiduel

Le coût d'un pilote est contesté et aucune preuve complète n'est disponible. Comment préparer le dossier ?

**Corrigé :** conserver les estimations et leurs hypothèses, signaler l'incertitude et proposer une vérification ou une décision conditionnelle si le mandat le permet. Ne pas fabriquer une estimation consensuelle. Une décision motivée peut expliciter les limites qui demeurent.

### Exercice 6 — Identifier la finalisation

Une consultation se termine et la page affiche « prête pour décision ». Est-ce le DecisionRecord finalisé de R-087 ?

**Corrigé :** non nécessairement. Le statut de préparation indique que la matière est soumise à une décision. Seul le processus compétent finalise le document. La source de l'événement opérationnel doit être le dossier finalisé, conformément à la décision d'architecture décrite.

### Exercice 7 — Décrire une conséquence opérationnelle

Une décision autorise la production d'un guide. Rédiger une fiche de travail.

**Corrigé :** identifier la décision source, le périmètre du guide, le responsable pressenti à confirmer, la contrainte de délai et le critère d'achèvement accepté. Le propriétaire opérationnel suit les tâches ; la fiche ne lui attribue pas la décision politique.

### Exercice 8 — Tester le rejeu

Un même événement finalisé est présenté deux fois au propriétaire opérationnel. Quel résultat attendre dans le modèle ?

**Corrigé :** une conséquence métier dédupliquée, si l'événement et son contenu correspondent. Une divergence de contenu doit être examinée comme conflit, non un second mandat implicite. Le test est simulé et ne prouve pas l'implémentation du contrat.

### Exercice 9 — Situer UCKK

Un groupe demande que le cours publie la décision avant que le travail puisse commencer. Est-ce un passage obligatoire selon R-087?

**Corrigé :** non. UCKK peut exploiter indépendamment la décision pour publication, formation ou présentation. La transmission documentée vers Orgo est directe dans ce périmètre. Une règle supplémentaire demanderait un mandat explicite, et ne doit pas être inventée à partir d'une projection.

### Exercice 10 — Qualifier une révision

Le pilote est interrompu après deux semaines. L'exécutant doit-il changer le DecisionRecord?

**Corrigé :** conserver le constat et le retourner au chemin de suivi. Si la portée du choix doit changer, demander un examen à l'autorité civique ; la nouvelle décision, si elle existe, sera reliée à l'ancienne. L'opération et la décision ne sont pas le même état.

## 5. Traces

Conserver la question initiale, les arguments numérotés, les différentes lectures, l’option choisie, les contestations non résolues et la condition d’exécution.

## 6. Délibération

La décision motivée peut-elle s’écarter d’un avis majoritaire pour une raison procédurale ou matérielle ? Dans cette simulation, quelles conditions empêchent l’exception de devenir un pouvoir discrétionnaire ?

### Évaluation formative 1 — Lire un dossier incomplet

Une option ne comporte ni objection ni information de périmètre. Rédiger les questions nécessaires avant finalisation. **Réponse indicative :** qui est concerné, quelles contraintes, quelles alternatives, quelle provenance, quel désaccord subsiste et qui peut décider? **Rétroaction :** si l'apprenant suppose qu'absence d'objection signifie accord, rappeler les limites de participation. Les critères sont l'identification des informations manquantes et la capacité de les distinguer d'une décision.

### Évaluation formative 2 — Relier lectures et justification

Présenter deux lectures divergentes avec des règles fictives transparentes, et expliquer un choix conditionnel. **Corrigé :** restituer les deux résultats et leurs limites ; appliquer la procédure annoncée, préciser le mandat et répondre aux objections. Si aucune règle ne permet de finaliser, conserver le statut de proposition. **Critères :** aucune pondération cachée, aucune suppression du désaccord, pas de décision automatique inventée.

### Évaluation formative 3 — Vérifier la conséquence

Comparer un reçu fictif d'acceptation du travail et un compte rendu incomplet. **Réponse attendue :** séparer décision finalisée, acceptation opérationnelle et résultat non encore démontré. Prévoir une vérification, une attribution de blocage et un retour relié à la décision source. **Rétroaction :** une annonce de succès exige une preuve de résultat, pas seulement le transport. Le dessin de transmission n'est pas une démonstration d'intégration réelle.

## 7. Livrable

Dossier de décision et fiche de transmission du travail comportant l’objet, le responsable, le critère de résultat et les raisons conservées.

### Projet d’application — Dossier de délibération d'un atelier fictif

Construire un enjeu collectif non sensible, trois options et huit arguments justifiés, dont deux accompagnés d'une objection. Donner un exemple de modification de proposition et deux lectures dont la comparaison reste explicite. Simuler l'application d'une procédure par une instance compétente fictive. Documenter l'autorité, la décision retenue ou l'absence de décision, les objections résiduelles, le recours et la durée du pilote. Si la décision est finalisée, préparer une fiche de conséquence opérationnelle, avec référence source, responsabilité, condition et preuve d'achèvement. Simuler une acceptation, une interruption et un retour motivé. Ne publier aucune décision réelle et ne déclarer aucune intégration technique qualifiée.

**Grille proposée sur 20 :** formulation et structure des options (4) ; preuves, arguments et amendements (4) ; lectures et justification légitime (4) ; transmission et frontières (4) ; contestabilité, retour et archive (4). Pour chaque dimension, 4 = complète et cohérente, 2 = partielle, 0 = absente ou contradiction ; 1 et 3 selon justification. Les barèmes sont pédagogiques et ne modifient pas les pondérations du registre.

## 8. Révision

Contrôler que la consultation ne se confond pas avec la décision, que celle-ci reste reliée au raisonnement public et que l’exécutant n’est pas déclaré simple propriétaire de l’autorité civique.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

### Évaluation finale — De l'avis à la conséquence

Un groupe fictif clôt une consultation sur un nouveau guide de formation. Douze membres soutiennent A, huit soutiennent B. Une lecture d'expertise privilégie B. Le modérateur déclare B adopté, sans montrer de mandat. Deux messages opérationnels identiques sont envoyés. Après réception, le groupe annonce le guide prêt à publier.

**Questions :** 1. qualifier les lectures et expliquer leurs limites (4) ; 2. identifier ce qui manque pour finaliser (4) ; 3. construire une contestation et une justification documentée (4) ; 4. décrire la transmission prévue par R-087 et le traitement conceptuel du rejeu (4) ; 5. distinguer acceptation, réalisation et retour d'impact (4).

**Corrigé indicatif :** 1. lecture brute et lecture consultative distinctes, ni l'une ni l'autre décision universelle ; 2. autorité, règle, portée et dossier finalisé à établir, sinon aucune conséquence autorisée par ce choix ; 3. présenter objections, motifs, possibilité de réexamen, version et décision motivée ; 4. événement source finalisé Konnaxion vers Orgo sous contrat adopté, une seule conséquence pour événement identique, pas de modification directe des tables, aucune preuve de déploiement ; 5. réception intermédiaire, travail constaté, preuve de résultat et retour relié à l'état détenu par le propriétaire. UCKK ne devient pas le passage obligatoire.

**Grille proposée :** quatre points par question pour identification, distinction, justification et limites. Toutes les données sont synthétiques ; les sources R-086 et R-010 sont conceptuelles ou de cadrage, R-087 une décision d'architecture documentée.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-KOA206.

## 9. Archive

Verser les pièces fictives à l’archive du cours ; conserver la version de la décision d’architecture et le statut de simulation de la transmission.

### Références reliées à la matrice éditoriale

- **R-086 — Délibération structurée.** Structurer arguments et objections. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/06_deliberation.md`.
- **R-087 — Décision d’architecture sur la finalisation civique.** Situer la finalisation par eThikos et le transfert à Orgo. Décision documentée, à distinguer de son déploiement. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/90-reference/adr/adr-0007-konnaxion-ethikos-decision-authority.md`.
- **R-010 — Orphée — Gouvernance Ethikos et Konnaxion.** Questionner l’autorité humaine dans un projet concret. Projet ou hypothèse ; ne prouve pas un déploiement. Référence : `projets/projet-orphee-walk-straight-6d4a52e5/documents/08_gouvernance-ethikos-konnaxion.md`.

### Points ouverts avant publication

Jeu de profils contradictoires et gabarit d’enregistrement de décision.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
