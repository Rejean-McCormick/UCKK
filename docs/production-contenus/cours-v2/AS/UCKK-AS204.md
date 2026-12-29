# UCKK-AS204 — Développement doc-first avec IA

**Voie :** Architecture sociotechnique. **Version :** V2 — rédaction pédagogique approfondie en français, à relire et valider. **Fiche de référence :** Complète.

Matière pédagogique approfondie en six leçons. Le registre et les ressources documentaires conservent leurs statuts. Les neuf sections suivent le format UCKK. Les leçons et activités proposées ne sont pas une instruction de déploiement ni une validation institutionnelle.

## 1. Orientation

L'assistance par IA peut accélérer la réalisation d'un logiciel, mais la vitesse de production d'un fichier ne garantit pas la cohérence d'un ensemble de fichiers. Un changement dans une convention ou dans l'interaction de deux modules peut rendre plusieurs éléments incompatibles sans que le générateur immédiat ait accès à l'ensemble de la situation. Ce cours propose de mettre la documentation métier et technique en amont de la réalisation, suivant une démarche de production structurée.

**Objectifs du registre :**

- écrire un document source
- maintenir des contrats de cohérence
- gérer les limites de contexte
- piloter un développement assisté

## 2. Concepts

- **Document source :** document de référence explicitant les objectifs, conventions, contraintes et décisions d'un travail.
- **Contrat d'interface :** comportement attendu à la frontière de deux éléments, avec entrées, résultats et conditions d'erreur.
- **Exigence :** résultat ou propriété nécessaire que l'on peut formuler et vérifier.
- **Traçabilité :** lien entre une exigence, une réalisation, une preuve et ses versions.
- **Contexte :** informations effectivement disponibles pour une activité de conception ou de génération.
- **Critère d'acceptation :** observation permettant de déterminer si une exigence est satisfaite.

## 3. Matière canonique

### Leçon 1 — Écrire l'intention sous une forme exploitable

La méthode documentation d'abord part du besoin. Décrire les personnes concernées, le problème, le périmètre, les opérations attendues et les exclusions. Les exigences doivent permettre de distinguer un comportement correct d'un comportement incorrect : dire « le système est intuitif » nécessite encore une façon d'observer les difficultés des utilisateurs; dire « une fiche garde la référence de sa source même après révision » rend l'examen plus précis.

Documenter aussi les décisions de conception, les autorités responsables et les incertitudes. La fiche de référence devient un point d'appui commun entre équipes ou itérations. Elle n'est pas un remplacement du test ni une excuse pour ne jamais modifier la conception. Une exigence devenue inadéquate doit faire l'objet d'une révision motivée plutôt que d'être effacée silencieusement.

Le document d'abord ne signifie pas écrire une documentation exhaustive avant de travailler. Il consiste à fixer l'intention, les contraintes et les critères suffisamment clairement pour que la réalisation puisse être examinée. Dans le protocole de rédaction du livre [R-115], la question, la proposition, le mécanisme, le risque de mauvaise lecture et l'implication de conception sont précisés avant le brouillon. Transposer cette démarche à un prototype : décrire la fonction, son résultat observable, les opérations interdites et les hypothèses. Un contrat qui change doit être versionné et revu ; la documentation n'est pas un moyen de protéger une erreur contre les essais. L'article [R-002] demeure une notice, non une source intégralement traduite.

### Leçon 2 — Distribuer le contexte sans perdre l'ensemble

Un projet peut dépasser les informations qu'un outil IA traite utilement dans une seule demande. Il est préférable de répartir les questions, tout en fournissant les contrats et conventions pertinents à chaque sous-travail. Le protocole d'écriture de [R-115] illustre cette démarche : charger les références de cadrage et la spécification de la partie, délimiter sa contribution et signaler les preuves manquantes.

Pour un développement logiciel, donner au sous-travail son objectif, les interfaces à respecter, les données d'exemple, les effets autorisés, les critères d'acceptation et les conventions à ne pas modifier. Avant de demander une génération, inventaire des fichiers réellement concernés et des éléments à préserver. Lorsqu'une réponse propose un nouveau contrat, ne pas intégrer cette modification sans examiner ses conséquences sur les autres fonctions.

Le protocole [R-115] recommande une sélection de contexte selon le chapitre et la tâche, pas le chargement de toute la documentation par défaut. Il distingue les notions introduites, réutilisées et réservées. Dans un développement, cette séparation devient une carte de responsabilités : la sous-fonction peut modifier ses fichiers autorisés mais ne redéfinit pas une interface commune. Fournir un exemple accepté et un contre-exemple. Fixer l'état attendu du document de référence. Si l'IA rencontre une contradiction, elle doit signaler la question au propriétaire plutôt que choisir silencieusement une convention. La délégation de rédaction ou de code ne délègue pas l'acceptation de changements.

### Leçon 3 — Relier exigences, réalisation et essais

Une table de traçabilité [R-098] permet de partir du problème et de suivre l'exigence vers une réponse et une observation. Dans un logiciel, chaque exigence importante devrait être associée à un essai ou à une autre vérification adaptée. Un test réussi ne signifie que ceci : les conditions testées ont produit le résultat constaté. Si une exigence n'est pas testée, le document de suivi doit le montrer clairement.

Prévoir des exemples de comportements interdits : prendre en charge une référence d'ouvrage vide, publier une version non autorisée, remplacer un identifiant lors d'une simple reformulation. Les règles et tests se modifient lorsque les objectifs évoluent. Le journal de méthode doit rendre visibles les décisions et les contributions générées qui ont été retenues ou rejetées.

La matrice [R-098] part d'un problème ou d'une perte, le relie à une exigence et une réponse, puis à un observable et à un signal d'échec. Elle relève d'un projet de livre et ne constitue pas un rapport de tests. En transposant sa structure, chaque ligne d'un prototype comprend un identifiant, un besoin, une exigence, la fonction responsable, un test et son statut. Par exemple, une lecture qui modifie l'état serait un signal d'échec de la séparation consultation/modification. Noter les résultats effectivement constatés, y compris les essais non exécutés. Un tableau rempli de cases positives sans observation n'établit aucune conformité.

### Leçon 4 — Écrire un contrat de travail minimal

Un contrat de travail pour une sous-fonction fictive répond à six questions : quelle finalité, quelles entrées, quelles sorties, quels effets autorisés, quelles interdictions et comment vérifier ? Par exemple, consulter une fiche de médiathèque prend un identifiant autorisé et retourne une description avec statut de référence. Il est interdit de modifier la fiche lors d'une lecture. Ce contrat fonctionnel ne présume pas un protocole de communication ni une technologie. Les formats et conventions sont précisés uniquement dans le contexte choisi pour le prototype.

Préparer une demande de travail à un outil d'assistance : lui donner les extraits pertinents, la tâche, l'exemple attendu, les critères et les éléments à préserver. Les sources confidentielles et secrets n'ont pas à être envoyés. Si l'outil produit un changement non demandé de schéma, l'équipe évalue la conséquence au lieu de l'adopter automatiquement. Comparer la production au contrat, exécuter un essai local ou documentaire et décrire les limites. Cette approche préserve l'utilité de la génération sans laisser celle-ci déterminer l'architecture. Elle est inspirée du protocole [R-115], qui exige de marquer les états de réalisation à vérifier.

### Leçon 5 — Construire des tests qui peuvent contredire la proposition

Une exigence vague telle que « assurer la cohérence » ne fournit pas un signal d'échec. La rendre observable : consulter une fiche ne change ni le titre, ni la référence, ni le statut ; une modification de titre autorisée conserve l'identifiant et la référence. Décrire état initial, opération, résultat attendu et méthode de comparaison. Ajouter un cas de valeur manquante, un cas de rejet d'opération non autorisée et un cas de reprise. Les données sont entièrement synthétiques.

La structure de [R-098] lie le problème à l'exigence, la réponse et l'observable, et prévoit un signal d'échec. La méthode contribue à éviter une architecture qui se confirme elle-même : si tous les résultats sont présentés comme des succès, le test n'a pas été suffisamment spécifié. Noter le statut : à faire, réussi dans les conditions décrites, échec constaté ou inconnu. Un test documentaire peut vérifier une règle de conception, mais ne prouve pas l'exécution du logiciel. Une preuve réelle exigerait une mise en œuvre identifiée et des observations. Le succès d'un cas ne garantit pas la robustesse à tous les cas.

### Leçon 6 — Gérer les modifications et la continuité du projet

Une équipe peut découvrir qu'une exigence initiale empêche une fonction utile. Elle doit pouvoir la réviser avec un motif et des conséquences, sans écraser l'ancien état. Créer une proposition de changement : version de référence, besoin nouveau, lignes concernées, risques et essais à refaire. Définir l'autorité de validation de la modification. Une fois acceptée, mettre à jour simultanément les documents et la réalisation prévue, puis vérifier les effets sur les dépendances.

Le protocole [R-115] comprend des examens de continuité, répétition, contre-exemples et distinction entre théorie et réalisation concrète. Un projet technique peut appliquer des contrôles analogues : lire le contrat de la fonction précédente et suivante, supprimer les règles redondantes, identifier les points encore hypothétiques, tester si le mécanisme reste explicable indépendamment du nom de produit. Un journal de méthode montre ce qui a été proposé par l'outil, accepté par l'équipe, rejeté ou reporté. Une modification purement esthétique ne doit pas entraîner un changement de contrat silencieux. Documenter un retour en arrière possible si les tests révèlent un problème.

### Étude de cas 1 — Un petit registre pédagogique fictif

Un groupe veut réaliser un registre de ressources. Exigences : chaque ressource possède un identifiant déclaré, un titre, une référence et un statut connu; aucune consultation ne modifie la fiche; une modification du titre doit conserver la référence existante. La réalisation est décomposée en format des fiches, validation de données, présentation et tests. Le contrat du format établit les champs; celui de la présentation interdit toute modification lors d'une lecture. Un essai crée une fiche fictive, consulte son état puis compare avant et après. L'IA propose une amélioration de présentation mais la suggestion ne sera retenue que si elle respecte ce contrat.

**Analyse du cas initial :** la consultation constitue un test de non-mutation, pas une déclaration générale de sécurité. La demande à l'IA doit préciser l'état à préserver. Réviser le contrat si une nouvelle nécessité est identifiée, sans accepter le changement automatiquement.

### Étude de cas 2 — L'outil réécrit le format

Une équipe fictive demande une amélioration de présentation des fiches. La proposition générée change l'identifiant et la manière de représenter les références. Elle est séduisante visuellement mais invalide les liens déjà utilisés.

Séparer exigence d'interface et contrat de contenu. Rejeter les changements non demandés, ou déposer une proposition distincte avec impacts, migration fictive, tests de reprise et décision autorisée. Vérifier que la version précédente peut être relue. Une amélioration apparente ne démontre pas la compatibilité. Le cas exerce l'examen de frontières et le contrôle de modifications, sans intervenir dans un dépôt réel.

### Étude de cas 3 — Matrice verte, essai absent

Une équipe fictive présente cinq exigences comme satisfaites, mais deux essais sont documentaires seulement et un autre n'a pas été exécuté. Le tableau affiche des résultats positifs identiques.

Distinguer conformité de conception, observation d'exécution et vérification absente. Relier chaque case à une preuve et son contexte, corriger les statuts et noter le signal d'échec à surveiller. La matrice [R-098] est une méthode d'articulation, pas une preuve de réalisation. Prévoir des essais distincts avant toute diffusion. L'honnêteté sur les lacunes est une qualité de conception.

## 4. Atelier

Écrire un document de conception de deux pages pour ce registre fictif. Définir cinq exigences identifiées, deux contrats d'interaction, trois contraintes et quatre observations attendues. Choisir une sous-fonction et simuler une demande à un outil IA. Comparer une proposition de réalisation avec les contrats; corriger ou rejeter les écarts. Il suffit d'un prototype local, même documentaire ou réalisé sur papier si le langage de programmation n'est pas imposé.

### Exercice 1 — Exigence observable

Réécrire « le catalogue doit fonctionner correctement ».

**Corrigé :** pour une fiche identifiée, une consultation retourne titre et statut attendus sans modifier l'état. Définir conditions, données synthétiques et comparaison.

### Exercice 2 — Effet autorisé

Une sous-fonction de présentation modifie un identifiant. Comment qualifier ?

**Corrigé :** modification hors du périmètre déclaré. Rejeter ou proposer une évolution du contrat à la personne mandatée ; vérifier liens et compatibilité.

### Exercice 3 — Contexte pertinent

Que transmettre à l'outil pour une modification de présentation ?

**Corrigé :** fonction, conventions, extraits autorisés, exemples anonymes, limites d'effets et tests. Aucun secret ni accès à l'environnement réel.

### Exercice 4 — Traçabilité

Compléter la chaîne « besoin → exigence → ? → observation ».

**Corrigé :** besoin, exigence, réponse ou réalisation, test/observation et signal d'échec. Conserver identifiants et version.

### Exercice 5 — Signal d'échec

Pour l'exigence de lecture sans mutation, proposer un signal.

**Corrigé :** état initial et final divergent sur des champs qui doivent rester stables. Mesurer seulement le périmètre défini et noter la méthode de comparaison.

### Exercice 6 — Test non exécuté

Une fiche décrit un test mais aucun résultat. Quel statut ?

**Corrigé :** planifié ou non vérifié ; pas réussi. Distinguer cohérence du scénario et preuve d'exécution.

### Exercice 7 — Contre-exemple

Une règle exige une référence présente. Construire un cas négatif.

**Corrigé :** fiche fictive de référence absente ; l'atelier attend le rejet ou un statut incomplet explicite selon le contrat, sans inventer une référence.

### Exercice 8 — Version

Une exigence devient incompatible avec un besoin nouveau. Que conserver ?

**Corrigé :** ancienne version, proposition motivée, impact et tests, décision autorisée, version révisée. Ne pas modifier silencieusement la norme.

### Exercice 9 — Relecture indépendante

Quel test de transmission du contexte proposer ?

**Corrigé :** un pair explique la fonction, les limites et l'expérience à partir du dossier seul ; il signale les informations manquantes. La reproduction documentaire n'est pas qualification logicielle.

### Exercice 10 — Statut de preuve

Un prototype local satisfait un test sur deux exemples. Peut-on annoncer le déploiement ?

**Corrigé :** non. Deux essais limités établissent seulement les résultats observés. Vérifications, environnement, autorisations et conditions de publication sont distincts.

## 5. Traces

Conserver le document source, les conventions et décisions, la demande faite à l'outil, les extraits retenus, les tests et les points non vérifiés. Ne pas soumettre de secrets, données privées ou fichiers tiers confidentiels à un service externe.

## 6. Délibération

Quel niveau de détail documentaire est proportionné à un petit projet? Comment distinguer une correction locale d'une modification de contrat? Si la documentation et la réalisation sont en contradiction, qui tranche et comment cette décision est-elle intégrée aux deux?

### Évaluation formative 1 — Contrat minimal

Rédiger l'entrée, sortie, effets, interdictions et critères d'une consultation. **Corrigé :** identifiant synthétique, résultat qualifié, lecture sans mutation, preuve et limite. Rétroaction : éliminer effets non demandés. Critères : vérifiabilité, portée et proportionnalité.

### Évaluation formative 2 — Matrice d'essais

Relier trois exigences à leurs observables et signaux d'échec. **Réponse indicative :** lignes identifiées, cas positif, négatif et résultat effectivement observé ; test non fait marqué inconnu. Critères : traçabilité et possibilité de contradiction.

### Évaluation formative 3 — Révision majorée

Une proposition change le contrat du catalogue. **Corrigé :** évaluer nécessité, dépendances, alternatives, essais et décision par rôle autorisé, archiver la version. Critères : continuité, cohérence et justification. Le changement peut être rejeté sans condamner l'objectif.

## 7. Livrable

Un document source versionné, un prototype ou modèle opérationnel, une matrice d'exigences et d'essais avec résultats, et une note de synthèse des modifications proposées et des limites.

### Projet d’application — Spécification d'un registre pédagogique

Concevoir un registre fictif avec cinq exigences, deux contrats, format de données synthétiques, exemple de demande d'assistance, propositions acceptées/refusées, quatre essais dont un négatif et un non exécuté, matrice de traçabilité, modification de contrat proposée et historique de décision. Un modèle sur papier est recevable ; si du code est produit, il demeure local sur données fictives. Expliquer quelles validations seraient nécessaires pour l'adapter au véritable système UCKK.

**Grille proposée sur 20 :** exigences et objectifs (4), interfaces et limites (4), tests et preuves (4), contexte et revue (4), versionnement et transmission (4). 4 = cohérent, documenté et éprouvé selon le format choisi, 2 = partiel, 0 = absent/contradictoire, 1 et 3 = intermédiaires motivés. Les pondérations officielles du registre restent distinctes.

## 8. Révision

**Évaluation prévue au registre :**

- Prototype ou production principale : 40 %.
- Journal de méthode : 20 %.
- Présentation / soutenance : 20 %.
- Révision et archive : 20 %.

Critères formatifs : cohérence des exigences et du prototype, clarté des interfaces, qualité des essais, préservation du contexte pertinent et traçabilité des corrections.

### Évaluation finale — Une amélioration non vérifiée

Un outil propose de changer le format des fiches pour faciliter une recherche. Le changement brise une référence, le contrat n'a pas été mis à jour, et le tableau annonce « tests réussis » bien qu'un test ait été uniquement prévu. L'équipe souhaite publier aussitôt.

Questions : 1. formuler deux exigences vérifiables (4) ; 2. identifier les effets non demandés (4) ; 3. proposer une matrice et deux tests (4) ; 4. corriger les statuts de preuves (4) ; 5. définir la révision, la décision et l'archive (4).

**Corrigé :** 1. consultation sans mutation, référence conservée lors d'une modification autorisée ; 2. changement de contrat et rupture de lien ; 3. essai de lecture, cas négatif de référence absente ou modification ; 4. prévu n'est pas exécuté, résultat limité ; 5. version de référence, proposition et impact, examen par rôle compétent, revue avant diffusion et conservation de la version.

**Grille proposée :** quatre points par question pour précision, distinction, justification et limites. Pondérations officielles inchangées.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-AS204.

## 9. Archive

Archiver la version de référence utilisée, la réalisation, les tests reproductibles et les décisions d'évolution. Ne pas considérer un prototype ou un essai local comme un déploiement validé.

### Ressources documentaires et provenance

Références existantes de la matrice éditoriale. Une notice n’est pas une lecture intégrale. Les leçons sont une adaptation pédagogique originale en français, non une traduction officielle. Avant diffusion, vérifier les versions, le statut et les permissions des ressources.

- **[R-002] Le document d’abord : développer avec l’IA en maintenant la cohérence.** https://medium.com/@boatbuilder610/doc-first-building-software-with-ai-with-maximum-coherence-8b11ea12523d
  - Statut : Notice vérifiée ; texte original en anglais à traduire et valider avant diffusion. Titre français de travail.
  - Apport : Présenter l’approche documentation d’abord
- **[R-115] Protocole d’écriture assistée et de validation.** `projets/book-civilizational-coherence-7d59ee3b/documents/book-definition/core/12_AI_WRITING_PROTOCOL.md`
  - Statut : Architecture ou protocole du livre, non manuscrit publié
  - Apport : Illustrer la segmentation du contexte
- **[R-098] Matrice de traçabilité des exigences et des tests.** `projets/book-civilizational-coherence-7d59ee3b/documents/book-definition/core/19_TRACEABILITY_MATRIX.md`
  - Statut : Architecture ou protocole du livre, non manuscrit publié
  - Apport : Relier exigence, réalisation et test
