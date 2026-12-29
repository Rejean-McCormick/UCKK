# UCKK-AS201 — Résilience et efficacité des systèmes sociotechniques

**Voie :** Architecture sociotechnique. **Version :** V2 — rédaction pédagogique approfondie en français, à relire et valider. **Fiche de référence :** Complète.

Matière pédagogique approfondie en six leçons. Le registre et les ressources documentaires conservent leurs statuts. Les neuf sections suivent le format UCKK. Les leçons et activités proposées ne sont pas une instruction de déploiement ni une validation institutionnelle.

## 1. Orientation

Un service efficace dans des conditions idéales peut cesser d'être utile dès qu'une personne est absente, qu'un réseau tombe en panne, qu'une demande change ou qu'une règle entre en vigueur. L'architecture sociotechnique vise à organiser ensemble le travail, les personnes, les ressources, les connaissances et les responsabilités. Ce cours étudie la capacité d'un service à continuer d'aider, ou à se replier sans dommage supplémentaire, lorsque ses conditions de fonctionnement changent.

**Objectifs du registre :**

- relier résilience et efficacité
- cartographier les responsabilités
- analyser les changements de conditions
- proposer un système robuste

## 2. Concepts

- **Résilience :** capacité à supporter une perturbation, à s'y adapter et à retrouver une situation acceptable.
- **Efficacité :** relation entre besoin satisfait, ressources mobilisées et contraintes respectées.
- **Fonction essentielle :** opération à préserver en priorité selon la finalité du service.
- **Mode dégradé :** fonctionnement temporaire qui maintient un sous-ensemble de résultats autorisés.
- **Reprise :** retour documenté à des conditions compatibles avec les règles et objectifs.
- **Autorité :** responsable habilité à décider du changement d'état considéré.

## 3. Matière canonique

### Leçon 1 — Identifier la fonction à préserver

La résilience n'est pas le maintien de chaque fonctionnalité à tout prix. Il faut identifier les besoins qui dépendent du système, les contraintes impératives et la partie dont l'interruption crée des risques majeurs. Une panne du tableau de présentation ne signifie pas nécessairement qu'une opération de fond n'est plus possible. Inversement, un tableau disponible ne prouve pas que les activités qu'il représente continuent réellement.

Cartographier les flux de demandes, les informations, les responsabilités et les capacités. Pour chaque transition, relever les dépendances : données accessibles, permissions, personnes disponibles, appareils nécessaires et protocoles d'interface. La grille de diagnostic [R-015] aide à décrire les obligations et les délais avant d'attribuer une cause aux difficultés observées. La mesure d'efficacité doit considérer le mérite de préserver la validité et la sécurité même lorsqu'il est tentant de favoriser une rapidité apparente.

La grille [R-015] ne limite pas l'analyse au temps d'arrêt : elle interroge besoin, pertinence, règles, information, compétences, ressources, jugement, coûts et rétroaction. Pour une bibliothèque fictive, classer les fonctions par finalité : rendre les ressources découvrables, confirmer les disponibilités, enregistrer une transaction et corriger une demande. Les données et responsabilités nécessaires ne sont pas identiques. Fixer le critère de service conservé avant de mesurer la disponibilité ; tenir compte de la qualité et de l'accessibilité. Une page qui s'affiche sans information vérifiable ne satisfait pas nécessairement le besoin.

### Leçon 2 — Prévoir des conditions d'adaptation sûres

Un mode dégradé doit être explicitement délimité. Lorsqu'une connexion est indisponible, une ressource locale validée peut permettre de poursuivre une lecture ou une consultation autorisée. Mais l'absence de connexion ne justifie pas d'inventer des confirmations ou de contourner des permissionnements existants. Le système doit signaler ce qui est disponible et ce qui est suspendu, et distinguer sources locales vérifiées et informations possiblement anciennes.

La couche conceptuelle de résilience [R-100] associe autonomie locale et vérification des artefacts, compatibilité, preuves de production et possibilité de retour arrière. Le contrôle qui bloque une activation dangereuse s'applique à la transition protégée : il n'interdit pas nécessairement une activité distincte de préparation. Une architecture robuste spécifie donc des conditions de passage pour chaque état plutôt qu'un verrou global ambigu.

Le document [R-100], explicitement conceptuel, distingue le paquet d'exécution (Runtime Pack), l'ensemble de versions compatibles (Release Set), le composant local de vérification et de restauration et l'agent de nœud associé aux transitions privilégiées. Ce sont des responsabilités, non une preuve d'installation. Une projection de lecture ne doit pas être traitée comme une source d'autorisation. Un contrôle négatif d'activation interdit cette activation, pas automatiquement la préparation d'un artefact distinct. Dans la simulation, tracer la frontière de décision : l'équipe peut consulter une version préalablement vérifiée, mais pas déclarer une nouvelle version activée si les conditions de compatibilité sont inconnues.

### Leçon 3 — Tester l'adaptation plutôt que présumer la continuité

Réaliser une expérience limitée avec une perturbation simulée. Mesurer le délai avant détection, le résultat effectivement maintenu, les opérations suspendues, les erreurs éventuelles et le temps de reprise. Une moyenne ne suffit pas si certains publics ne peuvent plus accéder au service. Examiner la diversité des situations et les exceptions.

Il faut aussi éviter les effets cachés du retour à la normale : doublons de demandes, divergences entre les états locaux et distants, ou instructions anciennes reprises à tort. La reprise ne consiste pas à basculer vers la version la plus récente sans preuve. Elle suppose une vérification des états, un rapprochement des traces et une confirmation par les autorités concernées.

L'indicateur de délai de reprise doit préciser le service concerné et son niveau de qualité. Établir des points d'observation : perturbation détectée, état connu, fonctions essentielles maintenues, divergence détectée, reprise autorisée, résultat confirmé. Le retour des données peut ne pas coïncider avec le retour d'une capacité de service. [R-015] préconise d'examiner continuité et temps de reprise, charges transférées, qualité et accessibilité sans double comptage. Une comparaison fictive peut donc mesurer simultanément délai, demandes traitées et protection des utilisateurs, plutôt que récompenser une remise en ligne prématurée.

### Leçon 4 — Construire une matrice des perturbations

Une perturbation est un changement de condition : indisponibilité de réseau, ressource obsolète, rôle absent, règle modifiée ou conflit de versions. Pour chaque fonction essentielle, identifier des dépendances et des critères de passage. La matrice associe à la perturbation une observation fiable, une fonction maintenue, une fonction suspendue, un mode de secours et une condition de retour. Elle ne présume pas que toute panne exige le même repli.

Exemple : catalogue de bibliothèque lisible localement, registre distant non joignable. Consultation de descriptions vérifiées possible selon la politique fictive ; confirmation de prêt suspendue ; affichage de disponibilité marqué inconnu. Si la copie locale n'est pas identifiable ou validée, même la consultation doit être reconsidérée selon la règle applicable. Le choix d'une solution hors ligne doit respecter le propriétaire des données et les droits de lecture. Le tableau ne contient ni accès réel ni instruction de contournement. Vérifier aussi les capacités humaines : si la personne habilitée est absente, prévoir rôle suppléant explicitement autorisé ou ajournement. Le mode dégradé est une capacité définie avant l'incident, non un permis improvisé.

### Leçon 5 — Distinguer préparation, activation et retour arrière

Une version préparée n'est pas nécessairement admise pour l'usage opérationnel. Dans l'orientation [R-100], l'activation locale mobilise des artefacts vérifiés et compatibles, et le retour arrière restaure un état précédemment acceptable. Construire une machine d'états pédagogique : candidate, vérifiée dans un cadre déclaré, admissible, active, retirée. La préparation peut continuer alors que le passage à l'état actif reste interdit. Les noms de ces états sont ici un modèle didactique, pas une reproduction d'une interface réelle.

Un retour arrière ne garantit pas que toutes les conséquences d'une action sont annulées. Distinguer restauration d'une projection et rapprochement d'effets externes. Si une demande a déjà été enregistrée par un rôle autorisé pendant une transition, restaurer une version du catalogue ne doit pas la dupliquer. Conserver la dernière version acceptable, sa provenance, les critères appliqués et les résultats d'essai. Une nouvelle activation dépend de la vérification locale définie, de la compatibilité et du mandat. Ce modèle ne prescrit aucun appel technique ni accès privilégié. Tester les états au moyen de cartes ou fichiers factices, en explicitant ce qui n'a pas été vérifié.

### Leçon 6 — Qualifier une amélioration de résilience

Une architecture peut offrir plus de continuité au prix d'une maintenance supplémentaire. Comparer deux scénarios à besoin, période et contraintes identiques : sans copie locale et avec une copie vérifiée destinée à une consultation limitée. Mesurer les demandes satisfaites, le nombre de résultats incertains, le temps de synchronisation et le travail de contrôle. Certaines charges peuvent être déplacées d'une équipe vers une autre. La grille [R-015] impose d'examiner les coûts complets, les protections et l'utilité réelle avant d'étendre un changement.

Supposons que 20 consultations fictives soient attendues pendant une indisponibilité. Le premier modèle en permet cinq et le second douze, sous une même définition de consultation utile. Le gain de sept ne prouve ni une réduction du coût global ni une amélioration de prêts. Il faut distinguer opérations suspendues, erreurs éventuelles et charge de préparation. Prévoir un essai réversible ; si la nouvelle copie est périmée ou si l'accès devient incertain, appliquer la règle de suspension annoncée. Une recommandation est conditionnelle aux résultats de la simulation et aux vérifications encore nécessaires. L'apprentissage porte sur le dispositif et non la performance supposée des personnes.

### Étude de cas 1 — Une bibliothèque de quartier fictive

Un catalogue public et un registre de prêt sont distincts. Lorsque le réseau tombe en panne, un catalogue local antérieurement vérifié permet encore de consulter les ouvrages, mais ne garantit pas leur disponibilité immédiate. Un prêt nécessitant une confirmation centrale peut rester suspendu selon la politique applicable. L'accueil fournit des informations et peut orienter l'usager vers une demande à traiter plus tard. Lors de la reprise, le service compare les demandes en attente avec les confirmations réelles : aucune demande déjà exécutée n'est répétée. La résilience consiste ici à préserver une fonction de consultation sans créer de fausse assurance sur les prêts.

**Analyse du cas initial :** l'affichage local atteste uniquement la disponibilité d'une projection identifiable. Une disponibilité d'ouvrage ou une confirmation de transaction est une information différente. Vérifier la condition de reprise et la prévention des traitements répétés ; ne pas conclure à une continuité complète.

### Étude de cas 2 — Le paquet incompatible

Dans un laboratoire fictif, un paquet de lecture préparé porte une empreinte attendue mais la compatibilité avec l'ensemble de versions locales n'est pas établie. L'équipe souhaite le reconnaître comme actif pour maintenir le rythme.

La preuve d'intégrité ne détermine pas la compatibilité ni l'autorité d'activation. Appliquer une règle d'arrêt sur la transition concernée. Conserver la version antérieure acceptable si les conditions le permettent ; sinon suspendre la fonction. Consigner le motif, les critères manquants et une vérification future. Le paquet peut rester candidat sans être déclaré inutilisable pour toute autre finalité. Le cas traduit le principe conceptuel de [R-100], sans affirmer une qualification réelle du logiciel.

### Étude de cas 3 — L'absence d'un rôle essentiel

Un service fictif de documentation a reçu 15 demandes. Un seul rôle peut valider les modifications du catalogue. Pendant son absence, les demandes de lecture restent accessibles, mais six modifications attendent. Une équipe propose de donner cette autorité à n'importe quel contributeur.

Examiner la finalité et les limites. Une suppléance explicitement mandatée, avec mêmes critères et traces, peut être testée ; à défaut, préparer les propositions sans les publier. Comparer délais, charge de validation et risque d'incohérence, pas seulement nombre de modifications. Le mode de secours préserve les pouvoirs distincts. Il peut autoriser moins de fonctions afin de conserver la qualité de service. L'essai est purement simulé.

## 4. Atelier

Cartographier les quatre dépendances du service fictif : catalogue, identité, registre et connexion. Construire une matrice de trois perturbations (panne réseau, version de catalogue inconnue, agent indisponible) et définir pour chaque cas les fonctions maintenues, suspendues et soumises à vérification. Simuler la reprise de deux demandes dont une confirmation est incertaine. Proposer des mesures de continuité et de qualité.

### Exercice 1 — Nommer la fonction essentielle

Une page publique est indisponible mais le catalogue local vérifié demeure lisible. Distinguer la panne de présentation de la fonction.

**Corrigé :** la page est une surface ; la consultation peut être préservée autrement si le mandat, la provenance et les conditions locales le permettent. Ne pas déduire l'état du service d'un écran seul.

### Exercice 2 — Dépendances

Lister les conditions nécessaires pour confirmer un prêt fictif.

**Corrigé :** identité autorisée, disponibilité vérifiée, accès au registre compétent, règle de validation, rôle responsable et confirmation. La seule lecture d'un catalogue ne suffit pas.

### Exercice 3 — Projection périmée

Un affichage local montre une offre dont la date est inconnue. Que faire ?

**Corrigé :** qualifier l'information d'incertaine, suspendre les conclusions qui exigent une fraîcheur vérifiée, chercher la provenance et proposer une alternative autorisée.

### Exercice 4 — Contrôle négatif

Une vérification de compatibilité échoue. Cela interdit-il toute préparation de document ?

**Corrigé :** non ; bloquer le passage protégé, ici l'activation. La préparation distincte peut rester possible si ses règles l'autorisent. Le statut candidat ne vaut pas activation.

### Exercice 5 — Calculer la continuité

Sur 20 demandes de consultation fictives, 12 reçoivent le résultat attendu. Taux ?

**Corrigé :** 12/20 = 60 %, selon la définition et période déclarées. Aucun résultat sur les transactions ni les utilisateurs absents ne se déduit automatiquement.

### Exercice 6 — Reprise

Une demande a été envoyée avant la panne ; son résultat est inconnu. Que noter ?

**Corrigé :** statut indéterminé, identifiant fictif et source de la trace. Vérifier auprès du système propriétaire avant de répéter. Ne pas inventer de confirmation.

### Exercice 7 — Retour arrière

Le retour à une ancienne version de lecture efface-t-il les actes exécutés ailleurs ?

**Corrigé :** non. La restauration locale et le rapprochement des effets externes sont distincts. Conserver et qualifier les traces.

### Exercice 8 — Suppléance

Un rôle habilité manque. Quel choix entre ouverture totale et ajournement ?

**Corrigé :** examiner la suppléance explicitement autorisée ; sinon préparer ou ajourner les actions exigeant le rôle. Continuer les fonctions indépendantes qui gardent leurs garanties.

### Exercice 9 — Mesure déplacée

Le délai de reprise baisse de dix minutes mais les vérifications ajoutent 25 minutes à un autre rôle. Quelle conclusion ?

**Corrigé :** deux mesures distinctes, temps écoulé et travail. Comparer le coût complet et le résultat. L'amélioration locale ne garantit pas un bénéfice global.

### Exercice 10 — Limite d'essai

Proposer une condition d'arrêt pour une simulation de copie hors ligne.

**Corrigé :** si la provenance, compatibilité ou autorisation nécessaire est indéterminée, suspendre la fonction concernée, garder les traces autorisées, examiner la correction. Pas de contournement.

## 5. Traces

Conserver le schéma de départ, les hypothèses de disponibilité, les résultats de chaque test, la condition d'arrêt ainsi que les vérifications de reprise. Distinguer les chiffres simulés des mesures réelles.

## 6. Délibération

Une amélioration de disponibilité est-elle utile si elle fait perdre des garanties de confidentialité ou de validité? Quelle personne décide du mode dégradé? Comparer deux dispositions de continuité et examiner les personnes qu'elles favorisent ou désavantagent.

### Évaluation formative 1 — Matrice de résilience

Construire quatre lignes (catalogue, registre, identité, connexion) pour trois perturbations. **Corrigé indicatif :** fonctions, dépendances, critères, maintien/suspension et responsabilité. Rétroaction : corriger une matrice qui maintient toutes les actions sous prétexte de continuité. Critères : périmètre, proportionnalité, distinction des propriétaires.

### Évaluation formative 2 — Qualifier les états

Examiner un paquet candidat, un résultat de vérification, une activation non autorisée et une version antérieure acceptable. **Réponse attendue :** séparer préparation, vérification, autorité d'activation et restauration ; ne pas confondre intégrité et compatibilité. Critères : qualification et condition de retour. Le test ne porte que sur artefacts fictifs.

### Évaluation formative 3 — Retour critique

Un test conserve plus de lectures mais crée des réponses périmées. **Corrigé :** mesurer ces deux effets, revoir les conditions de fraîcheur, signaler l'incertitude, comparer la charge et refaire le test. Critères : résultat réel du test, protections et révision ; ne pas réduire le jugement au volume.

## 7. Livrable

Une carte des dépendances, une matrice de perturbations et de reprises, un petit registre d'essais et une recommandation d'organisation justifiée.

### Projet d’application — Architecture de continuité d'une bibliothèque

Concevoir un service fictif de consultation et de demandes. Produire carte de fonctions et propriétaires, matrice de dépendances, trois perturbations, modèle d'états d'une projection, critères de vérification, trace de demande incertaine, procédure de reprise simulée, comparaison et décision révisable. Décrire les limites de la transposition à kOA, et identifier les vérifications nécessaires dans un dépôt et un environnement effectivement autorisé.

**Grille proposée sur 20 :** finalité et responsabilités (4), matrice et dépendances (4), maintien/suspension des fonctions (4), reprise et réconciliation (4), qualité des traces, limites et comparaison (4). 4 = cohérent et éprouvé sur données fictives, 2 = partiel, 0 = absent ou contradictoire, 1 et 3 = appréciations motivées. Aucune action réelle sur une infrastructure.

## 8. Révision

**Évaluation prévue au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Critères formatifs : fonctions essentielles identifiées, responsabilité explicite, proportionnalité du mode dégradé, vérification des résultats plutôt que de l'affichage, qualité du protocole de reprise.

### Évaluation finale — Une reprise en deux temps

Une bibliothèque fictive a une projection locale datée, un registre indisponible et sept demandes sur douze pour lesquelles elle peut fournir l'information de consultation. Un paquet candidat est préparé, mais sa compatibilité n'est pas établie. Une demande précédente a un résultat inconnu.

Questions : 1. définir les fonctions conservées et suspendues (4) ; 2. calculer la continuité déclarée et ses limites (4) ; 3. distinguer préparation, vérification, activation (4) ; 4. traiter la demande incertaine et la reprise (4) ; 5. recommander une amélioration avec essai réversible (4).

**Corrigé :** 1. lecture vérifiable éventuellement maintenue, confirmation suspendue ; 2. 7/12 ≈ 58,3 % de consultations du scénario, pas mesure de prêts ; 3. candidat non actif, compatibilité à établir, décision par rôle habilité ; 4. vérifier état propriétaire, éviter répétition, conserver trace ; 5. matrice de perturbations, coût et qualité, critères de retour, révision. 

**Grille proposée :** quatre points par question, pour identification, distinction, justification et limites. Pondérations officielles préservées.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-AS201.

## 9. Archive

Archiver la version utilisée du schéma, les perturbations simulées, les résultats et les améliorations proposées. Ne pas enregistrer d'identifiants ou de secrets techniques. Une simulation ne certifie aucun système opérationnel.

### Ressources documentaires et provenance

Références existantes de la matrice éditoriale. Une notice n’est pas une lecture intégrale. Les leçons sont une adaptation pédagogique originale en français, non une traduction officielle. Avant diffusion, vérifier les versions, le statut et les permissions des ressources.

- **[R-013] Résilience et efficacité : des systèmes capables d’aider malgré les changements.** https://medium.com/@boatbuilder610/resilience-and-efficiency-designing-systems-that-continue-to-help-when-conditions-change-a4f0829aaf2f
  - Statut : Notice vérifiée ; texte original en anglais à traduire et valider avant diffusion. Titre français de travail.
  - Apport : Introduire le problème de l’utilité sous changement
- **[R-015] Méthode et indicateurs.** `projets/construire-efficacite-quebec-79fdff8c/documents/docs/04-referentiels/methodologie.md`
  - Statut : Grille de travail ; version française consultée.
  - Apport : Diagnostiquer les obligations, informations, ressources et temporalités
- **[R-100] Résilience et autonomie.** `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/10_resilience_autonomy.md`
  - Statut : Document d’orientation, non normatif
  - Apport : Relier autonomie et continuité sûre
