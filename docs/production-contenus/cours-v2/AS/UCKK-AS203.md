# UCKK-AS203 — Systèmes déterministes et IA générative

**Voie :** Architecture sociotechnique. **Version :** V2 — rédaction pédagogique approfondie en français, à relire et valider. **Fiche de référence :** Complète.

Matière pédagogique approfondie en six leçons. Le registre et les ressources documentaires conservent leurs statuts. Les neuf sections suivent le format UCKK. Les leçons et activités proposées ne sont pas une instruction de déploiement ni une validation institutionnelle.

## 1. Orientation

Certaines activités exigent une réponse identique à partir d'entrées et de conventions identiques : calcul, identité de document, comparaison d'empreintes ou application d'une règle de classement. D'autres nécessitent une exploration ouverte, une reformulation ou la recherche de possibilités nouvelles. Ce cours apprend à répartir les fonctions d'un processus entre mécanismes déterministes et outils génératifs, en conservant la responsabilité de l'autorité qui décide ou agit.

**Objectifs du registre :**

- choisir le bon type de système
- garder la vérifiabilité
- encadrer l’IA
- construire des workflows stables

## 2. Concepts

- **Déterminisme :** propriété d'une opération dont le résultat est défini par les entrées et conventions spécifiées.
- **Reproductibilité :** possibilité de reproduire un résultat dans des conditions et une version déclarées.
- **IA générative :** modèle capable de proposer des textes ou autres contenus, dont les réponses peuvent varier selon leurs paramètres et leur contexte.
- **Entrée figée :** donnée dont la version exacte est identifiée pour l'opération.
- **Validation :** examen indépendant de la conformité ou de la qualité d'un résultat.
- **Exécution autorisée :** action effectuée dans un périmètre explicitement reconnu par le système responsable.

## 3. Matière canonique

### Leçon 1 — Décider où l'identité d'un résultat importe

Une opération demandée plusieurs fois peut être exécutée avec des résultats différents si une entrée non déclarée change. Le classement d'une liste peut varier selon la convention linguistique; une date dépend du calendrier et du fuseau de référence; un résultat peut aussi contenir un numéro aléatoire. Il faut donc déclarer les entrées pertinentes, les versions et les règles.

La politique de déterminisme [R-114] prévoit cette exigence notamment lorsque la définition d'un contenu normalisé, le calcul d'une empreinte ou l'identité d'une opération l'exigent. Elle distingue en outre la production déterministe d'une représentation de sa validation et de sa reconnaissance. Une transformation peut être reproductible et néanmoins produire une représentation dont le sens contredit la règle métier. Le déterminisme ne garantit ni la vérité ni l'autorisation.

La décision ADR-0002 repérée par [R-114] est indiquée comme acceptée et amendée par ADR-0008. Elle requiert le déterminisme pour les opérations dont le contrat définit canonisation, empreinte, sérialisation, ordre ou identité. La compilation déterministe peut produire un Working Exchange selon les conditions applicables ; elle ne fusionne pas validation, reconnaissance d'autorité, distribution et activation. L'ancienne règle universelle de validation avant compilation est explicitement remplacée. Une politique plus stricte peut porter sur une étape de production. Un résultat reproductible peut rester non reconnu et non admissible à la diffusion. Une décision d'architecture documentée n'est pas une qualification de tout logiciel.

### Leçon 2 — Réserver la génération aux étapes qui bénéficient de la variété

Un outil génératif peut proposer des formulations, découvrir des questions supplémentaires, comparer des explications ou imaginer plusieurs plans. Une proposition peut être utile même si elle n'est pas reproduite à l'identique. Mais une étape de génération ne doit pas être substituée sans contrôle à une règle dont les résultats ont des conséquences réglementées ou dont l'identité exacte importe.

Un processus de production peut donc comprendre quatre fonctions :
1. Présenter les sources et la question autorisées.
2. Générer des propositions d'amélioration explicites.
3. Examiner leur sens et sélectionner une proposition.
4. Enregistrer une version choisie et appliquer des règles déterministes de production et de vérification.

Les propositions non sélectionnées restent distinctes du résultat approuvé. On conserve les limites de l'analyse plutôt que de déclarer la sortie vraie parce que la formulation paraît précise.

La génération peut proposer un titre, une reformulation ou un schéma d'hypothèses ; elle ne doit pas devenir la source aléatoire d'une identité canonique qui exige une reproductibilité. Conserver la proposition générée avec source, contexte et statut. Après examen, un procédé déterministe peut construire une représentation à partir d'entrées déclarées, sans rendre vrai le contenu initial. Si un modèle produit des variantes, elles restent des propositions distinctes, non des corrections silencieuses. Un processus peut être non génératif pour les opérations contractuelles tout en conservant l'assistance à la recherche et à la formulation.

### Leçon 3 — Fixer les transformations et les frontières d'exécution

Le modèle de dérivation v9 [R-103] identifie la transformation, sa version, ses entrées, ses paramètres, son contexte d'outillage et la déclaration de déterminisme. Un résultat reproductible ne doit pas dépendre silencieusement d'une donnée externe mutable. Une date de consultation, la copie d'une donnée et une version de règle peuvent aider à reconstituer une opération.

La frontière entre connaissance et action est également essentielle. La spécification v6 sur la capacité d'action [R-074] distingue la représentation d'une activité pouvant être automatisée et la permission d'effectuer l'opération dans le système propriétaire. Déclarer qu'une action est prête pour exécution ne confère pas une autorisation. Le propriétaire établit encore leur admissibilité et la validité du contexte.

Les dérivations v9 [R-103] déclarent identité/version de transformation, entrées logiques exactes, paramètres, contexte d'outillage, sorties et affirmation de déterminisme. Un état externe mutable non fixé ne doit pas affecter une construction dite déterministe. La spécification v6 [R-074] distingue aptitude représentée à l'action et autorité effective : le mode `automatic` n'est pas une permission d'écriture chez un autre propriétaire. Construire deux fiches séparées : reproductibilité de transformation et admission d'action. Les versions v6 et v9 sont des documents distincts, sans présomption d'interchangeabilité.

### Leçon 4 — Déclarer les entrées et les transformations

Deux productions peuvent diverger si une entrée ou une règle d'ordre change sans être déclarée. Une construction reproductible définit les facteurs qui influencent le résultat : documents/version, paramètres, sélection, outil et environnement. Dans [R-103], la dérivation associe ces éléments à une identité, des sorties et une affirmation de déterminisme. Une déclaration est un engagement à examiner, pas la preuve que la mise en œuvre satisfait déjà le contrat.

Cas fictif : un atelier construit un catalogue trié. Si le tri utilise une catégorie obtenue d'une source distante mutable sans version identifiée, deux exécutions peuvent différer. Fixer le tableau d'entrée et la règle, traiter égalités et valeurs absentes, conserver les versions. Comparer deux sorties de mêmes entrées, puis une sortie après changement d'une entrée. Si les deux premières divergent, examiner le facteur non déclaré. Si la dernière reste identique, la modification n'affecte peut-être pas le résultat. Ce modèle n'est pas un algorithme officiel Kristal.

### Leçon 5 — Séparer construction et reconnaissance

Une compilation déterministe peut attester une production selon un procédé identifié si ses critères sont satisfaits. La validation examine d'autres règles. La reconnaissance indique qui adopte quel état dans quel domaine ; publication, distribution et activation poursuivent d'autres finalités. [R-114] indique que le blocage universel « validation positive avant compilation » appartient à une formulation historique remplacée ; une politique de production peut imposer des contrôles sur des transitions ciblées.

Construire un tableau : candidat, compilé selon procédé déclaré, validation non examinée ou résultat motivé, reconnaissance, diffusion, activation. Ces noms sont pédagogiques. Simuler un Working Exchange dont l'assemblage est satisfaisant mais dont le contenu demeure contesté. La compilation ne l'élève pas au canon ; une contestation ne rend pas automatiquement impossible une préparation distincte. Une transition échouée doit être interprétée dans le périmètre de son contrôle. Conserver raisons et conditions de réexamen, sans publier de résultat non admis. Ce modèle doit être vérifié contre la politique de l'environnement effectivement concerné.

### Leçon 6 — Gouverner le passage à l'action

Une proposition générée peut suggérer de corriger un catalogue ou d'attribuer une tâche. [R-074], en v6, décrit des modes d'aptitude : automatique, revue humaine, décision humaine, manuel, interdit ou information insuffisante. Le principe est que la qualification automatique ne confère pas l'autorisation d'altérer un autre système. Le propriétaire conserve la décision d'admission fondée sur le contrat et ses règles locales.

Dans une simulation, une fiche propose de remplacer une description. Le rôle éditorial examine le texte ; l'instance mandatée accepte éventuellement une révision ; le propriétaire du catalogue effectue sa transition. Une trace distingue demande, acceptation et résultat ; une réponse inconnue ne compte pas comme succès. Si la suggestion est ambiguë, sélectionner une revue humaine sans inventer d'information. Rendre visibles les règles déterministes et les moments de jugement plutôt qu'automatiser le pouvoir. Cette séquence est une méthode d'analyse, non une interface inventée. Toute connexion réelle demande validation de la version applicable.

### Étude de cas 1 — Générer un titre et attribuer un identifiant

Une médiathèque fictive veut produire des titres français descriptifs pour des fiches. L'IA suggère cinq titres; un responsable retient une formulation qui décrit correctement le document. Ensuite une opération déterministe dérive un identifiant de référence à partir d'une représentation normalisée dont la convention est fixée. Un changement de titre suivi d'une mise à jour dûment autorisée n'est pas une erreur aléatoire : il constitue un nouvel état à tracer selon les règles du contexte.

Le processus doit aussi prévoir qu'une proposition soit rejetée si elle introduit un fait inexistant. Ni la génération ni le calcul d'identifiant ne publient automatiquement la ressource.

**Analyse du cas initial :** le titre généré peut être utile, mais une identité reproductible ne doit pas varier au gré d'une réponse générative. Examiner les entrées ; ne pas confondre résultat stable, proposition vraie et droit de publier.

### Étude de cas 2 — Construction stable, non reconnue

Un atelier fictif réalise deux sorties identiques à partir d'un jeu fixé. Une proposition critique demeure à examiner. Quelqu'un conclut que l'identité des résultats remplace la validation.

La stabilité montre un résultat d'essai de reproductibilité limité. [R-114] distingue compilation et reconnaissance ; la politique de diffusion peut demander validation. Conserver le résultat et le statut contesté. Examiner les preuves avec l'instance habilitée. Ne pas bloquer indistinctement toute activité préparatoire ni diffuser comme reconnu.

### Étude de cas 3 — Action automatique refusée

Une représentation fictive indique qu'une mise à jour pourrait être automatique. Le catalogue destinataire refuse l'admission faute de mandat valide. Une équipe veut relancer avec un autre rôle.

Le mode [R-074] porte sur la capacité d'action, pas l'autorisation. Le refus doit rester visible ; ne pas contourner le contrôle. Identifier la règle propriétaire, corriger le dossier ou soumettre une décision par la voie prévue. Une action non exécutée ne démontre pas une erreur factuelle du contenu.

## 4. Atelier

Décrire un processus fictif de six opérations de production d'un document. Classer les opérations en trois catégories : règle déterministe, proposition générative à relire, décision ou exécution autorisée. Choisir une transformation simple, définir les données et conventions attendues puis répéter un test sur deux entrées identiques et une entrée changée. Simuler une réponse générative incorrecte et préciser son mécanisme de rejet.

### Exercice 1 — Choisir le procédé

Classer production de variantes de titre et calcul d'identité canonique.

**Corrigé :** génération envisageable pour variantes, procédé contractuel déterministe pour identité. Proposition à examiner ; stabilité d'identité ne confère pas de vérité.

### Exercice 2 — Entrée mutable

Un tri lit une liste externe sans version. Quelle limite ?

**Corrigé :** entrée non fixée pouvant affecter la sortie. Déclarer un jeu identifiable et la règle, ou ne pas promettre la reproductibilité.

### Exercice 3 — Dérivation

Nommer les éléments d'une fiche inspirée de [R-103].

**Corrigé :** identité/version, entrées exactes, paramètres, contexte d'outillage, sorties et affirmation de déterminisme. Ce n'est pas une sérialisation officielle.

### Exercice 4 — Test

Deux exécutions de même jeu ont des sorties différentes. Que conclure ?

**Corrigé :** divergence observée ; vérifier ordre, paramètres, environnement et entrées. La cause reste à établir. Ne pas masquer la différence.

### Exercice 5 — Compilation et validation

Un Working Exchange candidat est compilé sans reconnaissance finale. Est-ce automatiquement interdit ?

**Corrigé :** non, selon [R-114] et les politiques applicables. Distinguer compilation, validation, reconnaissance, publication, activation.

### Exercice 6 — Contrôle ciblé

Une règle bloque la publication d'un résultat non validé. Bloque-t-elle le brouillon ?

**Corrigé :** non sauf règle distincte. Le contrôle protège la transition définie ; le brouillon conserve son statut et n'est pas publié automatiquement.

### Exercice 7 — Action automatique

Une proposition porte le mode `automatic`. Peut-elle modifier directement le destinataire ?

**Corrigé :** non. [R-074] maintient contrat, admission et autorité du propriétaire. Un mode n'est pas une permission.

### Exercice 8 — Réponse inconnue

Une demande est acceptée mais aucun résultat confirmé. Quel état ?

**Corrigé :** acceptée selon sa trace, résultat inconnu. Examiner par procédure autorisée ; ne pas annoncer succès ni répéter aveuglément.

### Exercice 9 — Incertitude

Une IA donne une règle plausible dont la source manque. Que garder ?

**Corrigé :** proposition à vérifier, source absente, question et contexte ; elle ne devient ni règle reconnue ni déclaration d'autorité.

### Exercice 10 — Version historique

Un ancien guide prescrit toujours validation avant compilation. Comment gérer le conflit ?

**Corrigé :** dater les références, relever l'amendement [R-114], vérifier version et politique applicables ; ne pas universaliser une règle historique.

## 5. Traces

Conserver les entrées et versions, la règle de transformation, les propositions utiles, leur validation ou rejet et la fiche de test. Distinguer erreurs techniques, questions sémantiques et absence d'autorisation.

## 6. Délibération

Un classement déterministe peut-il reproduire un biais? Quand une variation générative est-elle utile? Quels éléments de contrôle seraient perdus si une proposition devenait silencieusement une action?

### Évaluation formative 1 — Dérivation

Décrire une construction fictive de tableau trié, comparer deux résultats. **Corrigé :** entrée/version, règle, paramètres, outil, sortie et limites ; écart identifié. Rétroaction : compléter facteurs non déclarés. Critères : clarté et reproductibilité testée, sans conformité proclamée.

### Évaluation formative 2 — États indépendants

Classer compilation réussie, validation non examinée, reconnaissance absente, diffusion suspendue. **Réponse attendue :** quatre faits séparés, politique de diffusion à vérifier ; aucune équivalence. Critères : étapes et portée du contrôle. Préserver candidat et trace si autorisé.

### Évaluation formative 3 — Mandat

Une proposition automatique reçoit un refus d'admission. **Corrigé :** conserver refus, examiner mandat et pertinence, revue humaine autorisée, pas de contournement. Critères : responsabilités, trace et distinction capacité/autorité.

## 7. Livrable

Un diagramme d'opérations, un tableau de classification, trois scénarios de test et une justification des frontières d'autorité.

### Projet d’application — Deux procédés, une frontière de décision

Concevoir un atelier fictif de catalogue : variantes générées, sélection humaine motivée, construction déterministe d'une représentation à entrées fixées, fiche de dérivation, simulation de statuts indépendants et demande de modification soumise à admission fictive. Montrer deux essais, une divergence, une proposition non reconnue et un refus. Distinguer critères étudiés et tests réels des versions.

**Grille proposée sur 20 :** génération/déterminisme (4), dérivation et essais (4), compilation et reconnaissance (4), aptitude et autorité (4), traces et limites (4). 4 = documenté et éprouvé, 2 = partiel, 0 = absent/contradictoire, 1 et 3 = intermédiaires motivés.

## 8. Révision

**Évaluation prévue au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Critères formatifs : pertinence de la répartition des tâches, explicitation des entrées, tests de réexécution cohérents, séparation entre génération, validation et autorisation.

### Évaluation finale — Processus mal qualifié

Un groupe fait générer un identifiant, produit une représentation stable mais non revue, invoque une ancienne règle de compilation et considère une action automatique comme autorisée. Aucun résultat d'exécution confirmé.

Questions : 1. distinguer génération et identité contractuelle (4) ; 2. proposer une fiche de dérivation (4) ; 3. corriger confusion compilation/validation (4) ; 4. traiter aptitude et autorité (4) ; 5. qualifier traces et résultats (4).

**Corrigé :** 1. variantes proposées, identité déterministe selon contrat ; 2. entrées exactes, transformation, version, paramètres, outil et sortie ; 3. règle historique remplacée selon [R-114], politiques ciblées ; 4. propriétaire décide de l'admission, `automatic` n'autorise pas l'écriture ; 5. résultat inconnu, décision et réexamen sans action réelle.

**Grille proposée :** quatre points par question pour exactitude, distinction, justification et limites. Pondération officielle préservée.

**Support visuel complémentaire :** [schémas du chantier 03](../SCHEMAS_ARCHITECTURE_V2.md) — repérer la section UCKK-AS203.

## 9. Archive

Archiver le processus et ses données de test non sensibles, en différenciant résultats reproduits, résultats simulés et résultats simplement attendus. Aucune démonstration simplifiée ne certifie un composant kOA.

### Ressources documentaires et provenance

Références existantes de la matrice éditoriale. Une notice n’est pas une lecture intégrale. Les leçons sont une adaptation pédagogique originale en français, non une traduction officielle. Avant diffusion, vérifier les versions, le statut et les permissions des ressources.

- **[R-114] Politique de déterminisme.** `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/90-reference/adr/adr-0002-determinism-policy.md`
  - Statut : Décision documentée, à distinguer de son déploiement
  - Apport : Définir les exigences de déterminisme
- **[R-103] Dérivations et reproductibilité en v9.** `projets/kristal-framework-e1b4d9f9/documents/spec/v9/Derivations-and-Reproducibility.md`
  - Statut : Version indiquée ; ne pas la présenter comme déployée actuellement
  - Apport : Identifier les entrées figées
- **[R-074] Capacité d’action et frontières humaines en v6.** `projets/kristal-framework-e1b4d9f9/documents/spec/v6/Actionability-and-Human-Boundaries.md`
  - Statut : Version indiquée ; ne pas la présenter comme déployée actuellement
  - Apport : Maintenir le contrôle de l’exécution
