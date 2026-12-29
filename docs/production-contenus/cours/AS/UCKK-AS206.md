# UCKK-AS206 — Systèmes d’exploitation sociotechniques

**Voie :** Architecture sociotechnique. **Version :** 0.1 — proposition pédagogique française à relire et valider. **Fiche de référence :** Complète.

Matière de cours préparatoire. Les neuf sections suivent le format UCKK. Les leçons et activités proposées ne sont pas une instruction de déploiement ni une validation institutionnelle.

## 1. Orientation

Un ensemble d'outils informatiques peut automatiser des opérations isolées sans pour autant rendre une organisation capable d'agir ensemble de manière responsable. Le concept de système d'exploitation sociotechnique met l'accent sur les conditions de coopération : rôles, règles, protocoles, décisions, ressources, tâches, preuves et capacité de reprendre le travail.

Le mot « système d'exploitation » est utilisé ici comme modèle fonctionnel de coordination collective, non comme affirmation qu'un logiciel remplace les institutions humaines.

**Objectifs du registre :**

- définir un runtime collectif
- concevoir un protocole
- relier gouvernance et workflow
- analyser un système opératoire social

## 2. Concepts

- **Système d'exploitation sociotechnique :** modèle de coordination entre acteurs humains, règles, connaissances et capacités techniques permettant des actions collectives organisées.
- **Protocole :** description partagée des échanges et responsabilités d'une opération.
- **Processus de travail :** séquence ou ensemble organisé de tâches et transitions.
- **Admission :** décision du propriétaire d'accepter une opération dans son contexte.
- **Reçu :** trace de ce qui a été traité ou refusé, distincte d'une promesse.
- **Idempotence :** propriété d'une opération permettant d'éviter qu'une répétition identifiée crée involontairement un résultat supplémentaire.

## 3. Matière canonique

### Leçon 1 — Expliciter les règles et les responsabilités du collectif

Le dispositif sociotechnique doit rendre visible la séparation des fonctions plutôt que renforcer une autorité générale indifférenciée. Une institution éducative établit ses méthodes et objectifs de transmission; une assemblée délibère dans un mandat; une infrastructure facilite des échanges; une archive conserve des traces. La couche conceptuelle de séparation des fonctions [R-065] distingue également mouvement, école, infrastructure, interface narrative, garde-fous et mécanismes de légitimité.

Pour concevoir un protocole, préciser son résultat, son responsable, ses conditions d'entrée, les étapes autorisées, les conséquences attendues et les cas d'arrêt. Lorsqu'une règle doit être modifiée, identifier l'autorité qui en a le mandat. Le statut d'une opération dans un logiciel ne remplace pas une décision humaine qui n'a pas été rendue ou un pouvoir qui n'a pas été attribué.

### Leçon 2 — Construire un travail suivi plutôt que déclarer des intentions

Une orientation collective peut être abstraite : « rendre les guides plus accessibles ». Pour la rendre opératoire, déterminer quelles tâches contribueront à cet objectif, leurs dépendances, les personnes responsables et les observations nécessaires à l'acceptation. Une tâche peut être en préparation, terminée, refusée ou en attente d'une condition. Ces états doivent correspondre à des événements ou décisions vérifiables, non à des attentes invisibles.

Dans la documentation [R-091], Orgo est décrit comme propriétaire des états du travail qu'il représente, non du contrôle global de tout l'écosystème. Le rapprochement et l'identification des opérations peuvent aider à traiter des confirmations tardives ou des répétitions sans attribuer à l'outil de nouvelles autorités. Une intégration proposée demande à être vérifiée avant toute mise en œuvre.

### Leçon 3 — Mettre à l'épreuve les procédures en situation inhabituelle

Un protocole n'est pas suffisant pour transformer une intention en résultat. Il faut tester plusieurs chemins : traitement normal, donnée manquante, permission insuffisante, erreur ou résultat incertain. Un message réémis après perte de sa confirmation peut produire un doublon si l'action n'est pas reconnue comme déjà traitée. Une solution consiste à identifier les demandes selon des règles explicites, puis à comparer les résultats avant de répéter une opération.

La communauté doit distinguer les opérations automatisables des cas requérant une décision compétente. Lors d'un problème non prévu, documenter l'exception, consulter l'autorité concernée et modifier le protocole si une règle est reconnue inadéquate. La mémoire des exceptions sert à l'amélioration, pas à introduire silencieusement des permissions nouvelles.

### Exemple concret — Demandes fictives de contribution documentaire

Une école simule un dispositif où les étudiants soumettent une nouvelle fiche de ressource. Le protocole reçoit une proposition, vérifie que les champs nécessaires sont présents et l'attribue à une personne qui examine sa pertinence. Une acceptation académique autorise ensuite un travail de publication selon les règles prévues. L'opérateur de publication ne décide pas lui-même du mérite de la ressource. Si une confirmation se perd, la demande est retrouvée avec son identifiant de travail; elle n'est pas renvoyée automatiquement comme une publication nouvelle. Les décisions et leurs motifs restent associés aux versions.

## 4. Atelier

Établir le protocole de contribution ci-dessus : le schématiser par quatre états au minimum et préciser leurs transitions, responsables et preuves. Tester la soumission valide, l'information manquante, le refus d'autorisation et la confirmation perdue. Choisir pour chaque cas l'état résultant et l'action de reprise.

## 5. Traces

Conserver les règles, les formulaires fictifs, les déclarations de rôle, les identifiants de simulation, les résultats observés et les changements proposés. Les tests sont réalisés sur papier ou avec un prototype isolé, non avec des états d'un système réel.

## 6. Délibération

Quelle fonction devrait être séparée des autres dans le protocole? Quelles décisions ne peuvent pas être déléguées au logiciel? Comment prévenir le contrôle arbitraire des transitions sans supprimer les contrôles légitimes? Quelle voie de correction maintiendrait la cohérence du travail en cas de problème?

## 7. Livrable

Un modèle de protocole, une carte des autorités, un tableau des états, quatre scénarios d'essai et une fiche d'amélioration issue de la simulation.

## 8. Révision

**Évaluation prévue au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Critères formatifs : précision des rôles et états, lisibilité des transitions, traitement des cas inhabituels, distinction entre état affiché et résultat constaté, preuve de reprise.

## 9. Archive

Archiver la version du protocole, les preuves de simulation et les propositions de modification. Une fiche de travail pédagogique ne définit pas des permissions ni des configurations techniques en production.

### Ressources documentaires et provenance

Références existantes de la matrice éditoriale. Une notice n’est pas une lecture intégrale. Les leçons sont une adaptation pédagogique originale en français, non une traduction officielle. Avant diffusion, vérifier les versions, le statut et les permissions des ressources.

- **[R-034] Systèmes d’exploitation sociotechniques : rendre l’intelligence collective opérationnelle.** https://medium.com/@boatbuilder610/sociotechnical-operating-systems-when-collective-intelligence-becomes-executable-d5d116a177e3
  - Statut : Notice vérifiée ; texte original en anglais à traduire et valider avant diffusion. Titre français de travail.
  - Apport : Poser la notion de système sociotechnique opérable
- **[R-065] Séparation des fonctions du mouvement et de ses outils.** `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/00_separation_of_functions.md`
  - Statut : Document d’orientation, non normatif
  - Apport : Séparer les fonctions institutionnelles
- **[R-091] Orgo, système opérationnel.** `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components-Orgo.md`
  - Statut : Description technique à dater et vérifier avant mise en pratique
  - Apport : Donner un exemple de gestion du travail
