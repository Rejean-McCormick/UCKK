# Atlas des schémas pédagogiques — Chantier 03 : Architecture des systèmes

**Statut : proposition V2 à valider.** Ces 34 schémas éditables illustrent les cours des voies KOA et AS. Les relations décrivent selon leur contexte des principes, des modèles conceptuels, des contrats documentés ou des exemples pédagogiques, et non des intégrations opérationnelles certifiées. Consulter les versions réelles des contrats propriétaires avant tout usage technique.

**Lecture :** les rectangles sont des acteurs, fonctions, états ou artefacts ; les losanges sont des points d’examen ou de décision ; les flèches pleines indiquent une relation dans le modèle représenté (et non nécessairement un flux automatisé) ; les flèches pointillées signalent une relation conditionnelle, dérivée ou conceptuelle. Les références permettent de retrouver les matières associées dans la matrice et le dossier du cours.

## UCKK-KOA101 — Introduction à l’écosystème digital kOA

Carte fonctionnelle des responsabilités. Acquisition, reconnaissance de la connaissance, décision, dossier de travail et apprentissage ont leurs propres cycles. Le retour des effets peut informer un nouvel examen civique ; les flèches indiquent des relations conceptuelles, non un raccord installé.

```mermaid
flowchart LR
    A["EncyKlopedia : acquisition"] --> B["Kristal : connaissance et statut"]
    B --> C["Konnaxion : état civique"]
    C --> D["Orgo : état du travail"]
    D --> E["Effets observés"]
    E --> C
    E --> F["UCKK : apprentissage"]
    B -.-> F
```

**Repères documentaires du cours :** R-033, R-037, R-064, R-065.

## UCKK-KOA102 — Systèmes sociotechniques et Grand Jeu numérique

Carte d’analyse sociotechnique : une interface exerce un pouvoir de présentation sans que cette influence soit identique au droit de décision. Le recours et la révision examinent les écarts entre action prescrite et action réelle.

```mermaid
flowchart TD
    A["Acteurs et mandats"] --> B["Règles et permissions"]
    B --> C["Processus de travail"]
    D["Interface et classement"] --> E["Choix et accès observés"]
    C --> E
    E --> F["Effets pour les groupes"]
    F --> G["Examen et recours"]
    G --> B
```

**Repères documentaires du cours :** R-020, R-036, R-065, R-066.

## UCKK-KOA103 — Plateformes, rôles, permissions et gouvernance

L’identité ne confère pas une autorisation. Le contexte local attribue le rôle et le propriétaire vérifie la permission pour l’opération précise ; les décisions positives et les refus sont tous deux traçables.

```mermaid
flowchart TD
    A["Identité établie"] --> B["Contexte du propriétaire"]
    B --> C["Rôle local et mandat"]
    C --> D{"Opération autorisée ?"}
    D -->|Oui| E["Transition admise par le propriétaire"]
    D -->|Non| F["Refus motivé"]
    E --> G["Trace minimale et examen"]
    F --> G
```

**Repères documentaires du cours :** R-036, R-067, R-068.

## UCKK-KOA104 — Sémantique, graphes de connaissance et sens structuré

Le brouillon Kristal v11 distingue identité opaque, libellé linguistique et identifiant externe. Le graphe garde l’assertion et sa source ; une correspondance avec un référentiel externe nécessite une décision étayée, non une égalité de chaînes.

```mermaid
flowchart TD
    A["Registre d'identités et espace de noms"] --> B["KQ : entité"]
    A --> C["KP : propriété"]
    B --> D["KA : assertion"]
    C --> D
    E["KS : source"] --> D
    F["Dictionnaire lexical et langue"] -.-> B
    F -.-> C
    G["Correspondance externe avec preuve"] -.-> A
```

**Repères documentaires du cours :** R-069, R-070, R-071.

## UCKK-KOA105 — IA comme outil d’analyse, jamais comme autorité finale

Une proposition générée conserve ses sources et ses incertitudes jusqu’à examen. Un mécanisme autorisé peut accepter une opération après contrôle ; ni la qualité de la formulation ni sa reproductibilité ne suffisent à conférer une autorité.

```mermaid
flowchart TD
    A["Question et sources autorisées"] --> B["Assistance par IA"]
    B --> C["Proposition et incertitudes"]
    C --> D["Vérification des preuves"]
    D --> E{"Décision du responsable"}
    E -->|Acceptée| F["Résultat admis et traçable"]
    E -->|Révision| C
    E -->|Refus| G["Justification conservée"]
```

**Repères documentaires du cours :** R-072, R-073, R-074.

## UCKK-KOA201 — Kristals : connaissance vérifiable et artefacts sémantiques

Un artefact Kristal conserve les liens entre assertion, preuve, contexte et provenance ; l’admission ne résulte pas de la simple mise en forme. L’emballage portable représente un engagement logique précis ; le contrôle d’intégrité ne garantit pas à lui seul la vérité.

```mermaid
flowchart TD
    A["Assertion proposée"] --> E["Artefact structuré"]
    B["Source et preuves"] --> E
    C["Contexte et limites"] --> E
    D["Provenance et révision"] --> E
    E --> F{"Examen par le propriétaire"}
    F -->|Admission| G["État logique référencé"]
    F -->|Non résolu| H["Proposition conservée"]
    G --> I["Emballage d'échange vérifiable"]
```

**Repères documentaires du cours :** R-075, R-076, R-077.

## UCKK-KOA202 — SemantiK Architect : architecture du sens

La structure des notions soutient des représentations multilingues distinctes de leur identité. Une classification contestée ou une ambiguïté doit pouvoir revenir à la définition et à la décision d’interprétation ; le rendu ne modifie jamais l’identité par sa seule formulation.

```mermaid
flowchart TD
    A["Mandat et contexte de sens"] --> B["Notions et relations"]
    B --> C["Définitions et identités typées"]
    C --> D["Dictionnaire lexical"]
    C --> E["Ambiguïtés et correspondances"]
    E --> F["Examen et décision située"]
    F -.-> B
    C --> G["Proposition de rendu"]
    D --> G
```

**Repères documentaires du cours :** R-069, R-070, R-078.

## UCKK-KOA203 — SenTient : ambiguïté, propositions incertaines et validation

Parcours candidat d’extraction linguistique : les interprétations conservent la polarité, les modalités, les alternatives et la provenance. Le parcours à partir de sources déjà structurées peut être distinct ; cette carte ne qualifie aucun moteur ni ne rend SenTient obligatoire.

```mermaid
flowchart TD
    A["Texte original et contexte"] --> B["SenTient : analyses candidates"]
    B --> C["Interprétations ancrées"]
    C --> D["Ambiguïtés et preuves"]
    E["Source déjà structurée"] --> F["Proposition de connaissance"]
    D --> F
    F --> G{"Examen par le propriétaire"}
    G -->|Admise| H["État de connaissance"]
    G -->|En suspens| I["Conflit ou lacune conservé"]
```

**Repères documentaires du cours :** R-079, R-080, R-081.

## UCKK-KOA204 — Provenance, preuve, contexte et traçabilité

Les provenances épistémique, de production et de publication répondent à des questions différentes. Une révision doit préserver les références à l’état précédent et les droits d’utilisation ; un contrôle d’empreinte vérifie des engagements, pas la justesse d’une assertion.

```mermaid
flowchart TD
    A["Source datée et versionnée"] --> B["Preuve et contexte"]
    B --> C["Assertion et statut"]
    D["Droits de consultation et de citation"] --> E["Publication autorisée"]
    C --> F["État logique révisé"]
    F --> E
    G["Historique et empreintes"] --> F
    E --> H["Chaîne d'audit"]
    G --> H
```

**Repères documentaires du cours :** R-077, R-082, R-083.

## UCKK-KOA205 — Konnaxion : espace public de contribution et collaboration

Le parcours public donne accès aux contributions selon les règles de visibilité et de participation. Konnaxion reste propriétaire de l’état civique ; les usages pédagogiques et les dossiers opérationnels suivent des cycles différents, même lorsqu’ils sont accessibles depuis une surface commune.

```mermaid
flowchart TD
    A["Enjeu et règles publiques"] --> B["Contributions recevables"]
    B --> C["Recherche des travaux et capacités"]
    B --> D["Consultation civique"]
    C --> D
    D --> E["Konnaxion : état civique"]
    E -.-> F["UCKK : projection pédagogique"]
    E -.-> G["Orgo : demande de travail autorisée"]
```

**Repères documentaires du cours :** R-007, R-084, R-085.

## UCKK-KOA206 — ethiKos : délibération structurée et décision civique

ethiKos structure la délibération et finalise, dans son périmètre, l’état civique de Konnaxion. Les lectures de Smart Vote ou EkoH restent distinctes du choix final ; un DecisionRecord finalisé peut devenir une demande de travail dans le parcours d’architecture documenté.

```mermaid
flowchart TD
    A["Enjeu et critères"] --> B["Options et arguments"]
    B --> C["Objections et amendements"]
    C --> D["Lectures consultatives éventuelles"]
    D --> E["ethiKos : décision finalisée"]
    C --> E
    E --> F["DecisionRecord civique"]
    F -.-> G["Orgo : admission du travail"]
    F --> H["Justification et contestation"]
```

**Repères documentaires du cours :** R-010, R-086, R-087.

## UCKK-KOA207 — EkoH : expertise, éthique et crédibilité située

EkoH rend une capacité mobilisable dans une portée précise à partir de preuves. La contestation peut mener à une révision ; une lecture d’expertise ne se convertit ni en note globale de souveraineté ni en permission.

```mermaid
flowchart TD
    A["Contribution observée"] --> B["Preuves de capacité"]
    C["Domaine, contexte et date"] --> D["Expertise située"]
    B --> D
    D --> E["Lecture consultative explicite"]
    D --> F["Question ou contestation"]
    F --> G["Examen de la preuve"]
    G -.-> D
    E -.-> H["Décision par autorité distincte"]
```

**Repères documentaires du cours :** R-008, R-088, R-089.

## UCKK-KOA208 — Smart Vote : lectures brutes, pondérées et comparables

Deux lectures du même ensemble de bulletins peuvent orienter des analyses différentes. La lecture pondérée indique notamment les poids et leurs justifications. Les deux résultats se comparent ; l’autorité prévue par la règle civique finalise la décision.

```mermaid
flowchart TD
    A["Bulletins selon la règle commune"] --> B["Lecture brute"]
    A --> C["Lecture pondérée consultative"]
    D["Poids documentés et contestables"] --> C
    B --> E["Comparaison des résultats"]
    C --> E
    E --> F["Examen des écarts"]
    G["Règle et autorité de décision"] --> H["Décision justifiée"]
    F --> H
```

**Repères documentaires du cours :** R-007, R-009, R-090.

## UCKK-KOA209 — Orgo : tâches, cases, responsabilités et exécution gouvernée

La réception et l’admission opérationnelle ne prouvent pas la réalisation. Orgo tient l’état de son dossier et de ses tâches ; les reprises doivent éviter les effets dupliqués, et une clôture exige un état terminal et une preuve appropriée.

```mermaid
flowchart TD
    A["Intention autorisée"] --> B["Orgo : réception identifiée"]
    B --> C{"Admission du dossier ?"}
    C -->|Oui| D["Dossier, tâches et responsables"]
    C -->|Non| E["Refus ou conflit"]
    D --> F["Travail et traces"]
    F --> G{"Résultat vérifié ?"}
    G -->|Non| D
    G -->|Oui| H["Clôture et résultat observable"]
```

**Repères documentaires du cours :** R-087, R-091, R-092.

## UCKK-KOA210 — Workflows, gates, escalades et clôture

Exemple pédagogique d’une procédure avec des transitions conditionnées. La reprise suppose un traitement explicite des exceptions ; une notification ou un reçu initial reste distinct du critère terminal vérifié.

```mermaid
flowchart TD
    A["Demande et identifiant de reprise"] --> B{"Conditions d'entrée remplies ?"}
    B -->|Oui| C["Travail autorisé"]
    B -->|Non| D["Attente ou refus motivé"]
    C --> E{"Effet vérifié ?"}
    E -->|Oui| F["Clôture de réussite"]
    E -->|Non| G["Exception et escalade"]
    G --> H["Réconciliation ou décision d'arrêt"]
    H -->|Reprise autorisée| B
    H -->|Arrêt| I["Clôture sans réussite"]
```

**Repères documentaires du cours :** R-068, R-093, R-094.

## UCKK-KOA211 — SwarmCraft : coordination distribuée humains-agents-outils

La coordination distribuée décompose le travail sans distribuer la souveraineté. Les agents et outils retournent leurs produits au responsable du travail ; l’examen et les conditions d’arrêt évitent de transformer les suggestions en transitions automatiquement autorisées.

```mermaid
flowchart TD
    A["Mandat et responsable du travail"] --> B["Plan borné et dépendances"]
    B --> C["Personne"]
    B --> D["Agent"]
    B --> E["Outil"]
    C --> F["Résultats, sources et traces"]
    D --> F
    E --> F
    F --> G{"Examen par le responsable"}
    G -->|Conflit| H["Arrêt ou nouvelle attribution"]
    G -->|Validé| I["Résultat de travail constaté"]
```

**Repères documentaires du cours :** R-074, R-091, R-095.

## UCKK-KOA301 — Mémoire institutionnelle et apprentissage réutilisable

Une mémoire réutilisable conserve l’objectif, les observations, les hypothèses et leurs limites. La proposition de leçon nécessite un examen ; une consultation ultérieure alimente de nouveaux choix sans imposer l’application aveugle du précédent.

```mermaid
flowchart TD
    A["Décision et objectif initial"] --> B["Action et résultat"]
    B --> C["Observations et contexte"]
    C --> D["Post-mortem et hypothèses"]
    D --> E["Leçon proposée"]
    E --> F["Examen et portée applicable"]
    F --> G["Mémoire versionnée"]
    G -.-> H["Nouvelle action contextualisée"]
    H --> B
```

**Repères documentaires du cours :** R-096, R-097, R-098.

## UCKK-KOA302 — Runtime Packs, Kristal Exchange et distribution hors ligne

Le modèle Kristal v9 distingue l’état logique de son emballage d’échange et de ses dérivations reconstructibles. Dans la répartition documentée, le runtime vérifie les entrées avant une éventuelle activation ; la préparation ou la réception du paquet ne vaut ni reconnaissance ni activation.

```mermaid
flowchart TD
    A["État logique référencé"] --> B["Paquet d'échange portable"]
    A --> C["Dérivations reconstructibles"]
    B --> D["Paquet et preuves de production"]
    C --> D
    D --> E{"Vérification et compatibilité"}
    E -->|Conformes| F["Runtime : activation autorisée"]
    E -->|Échec| G["Refus de nouvelle activation"]
    F --> H["Lecture locale de l'état actif"]
```

**Repères documentaires du cours :** R-099, R-100, R-101.

## UCKK-KOA303 — Archives vivantes, post-mortems et mise à jour du canon

L’archive ne se substitue pas à la version normative. Les observations du post-mortem suscitent une proposition de révision ; le propriétaire décide de l’accepter ou non, en conservant les versions, leurs liens et leurs motifs.

```mermaid
flowchart TD
    A["Canon de référence"] --> B["Action documentée"]
    B --> C["Observations et écarts"]
    C --> D["Post-mortem"]
    D --> E["Proposition de révision"]
    E --> F{"Décision éditoriale"}
    F -->|Acceptée| G["Nouvelle version déclarée"]
    F -->|Refusée| H["Motif et proposition conservés"]
    A --> I["Archive des versions"]
    G --> I
    H --> I
```

**Repères documentaires du cours :** R-083, R-096, R-102.

## UCKK-KOA304 — Résilience hors ligne, fail-closed integrity et souveraineté numérique

L’intégrité à refus par défaut protège une transition particulière. Un fichier non vérifiable bloque la nouvelle activation ; l’état antérieur vérifié peut servir dans les limites de sa validité. L’autonomie exige encore des ressources, des vérifications et des procédures de reprise.

```mermaid
flowchart TD
    A["État local vérifié antérieur"] --> B["Lecture locale dans son périmètre"]
    C["Nouvel artefact et manifeste"] --> D{"Intégrité et compatibilité vérifiées ?"}
    D -->|Non| E["Activation refusée"]
    E -.-> B
    E --> F["Réparation et nouvelle vérification"]
    F --> D
    D -->|Oui| G["Candidat à l'activation autorisée"]
    G --> H["État actif et preuve de reprise"]
```

**Repères documentaires du cours :** R-100, R-103, R-104.

## UCKK-KOA305 — Sécurité, auditabilité et non-domination

Un contrôle de sécurité proportionné sépare identification, autorisation et audit. Les traces nécessaires sont accessibles à des examinateurs habilités ; les personnes disposent d’une voie de contestation sans exposition publique systématique de leurs informations.

```mermaid
flowchart TD
    A["Identité et contexte"] --> B["Permissions locales"]
    B --> C{"Acte autorisé ?"}
    C -->|Oui| D["Opération bornée"]
    C -->|Non| E["Refus motivé"]
    D --> F["Trace proportionnée"]
    E --> F
    F --> G["Audit à accès contrôlé"]
    G --> H["Examen ou recours"]
    H -.-> B
```

**Repères documentaires du cours :** R-067, R-073, R-105.

## UCKK-KOA306 — Infrastructure distribuée et Kristal Farms

Le modèle conceptuel des infrastructures distribuées doit être éprouvé à partir de réalités territoriales. Conditions physiques, usages locaux, maintenance et coût total servent à décider si un nœud et des tâches différables sont pertinents. Aucun rendement ni site opérationnel n’est présupposé.

```mermaid
flowchart TD
    A["Besoin et consentements locaux"] --> D["Étude du nœud distribué"]
    B["Ressources et variations"] --> D
    C["Matériel, maintenance et lien réseau"] --> D
    D --> E["Tâches selon contraintes"]
    E --> F["Simulation des interruptions"]
    F --> G["Mesures de coûts et utilité"]
    G --> H["Décision de poursuite ou arrêt"]
```

**Repères documentaires du cours :** R-106, R-107, R-108.

## UCKK-KOA307 — Mimic vs Annex : intégration sans contamination

La stratégie part d’un besoin indépendant de tout produit externe. Reconstituer une fonction propre ou annexer un outil isolable sont deux choix à examiner. Un contrat maintient les états sous leurs propriétaires ; une solution dont la révocation détruit le cœur est à réévaluer.

```mermaid
flowchart TD
    A["Besoin fonctionnel"] --> B{"Isolation acceptable ?"}
    B -->|Oui| C["Annexer par contrat explicite"]
    B -->|Non| D["Imiter la fonction utile"]
    C --> E["Frontière du propriétaire"]
    D --> E
    E --> F["Essais de dépendance et de rupture"]
    F --> G{"Réversibilité suffisante ?"}
    G -->|Oui| H["Choix documenté"]
    G -->|Non| A
```

**Repères documentaires du cours :** R-036, R-105, R-109.

## UCKK-KOA308 — Design d’un écosystème de systèmes

Système de systèmes représenté par quelques frontières : composition, présentation, exécution et états métiers ne sont pas synonymes. Le parcours direct Konnaxion–Orgo est une relation d’architecture documentée ; le schéma ne postule pas un orchestrateur obligatoire pour toutes les interactions.

```mermaid
flowchart TD
    A["EncyKlopedia : acquisition"] --> B["Kristal : états de connaissance"]
    B -.-> C["Konnaxion : états civiques"]
    C -.-> D["Orgo : états de travail"]
    E["kOA-Linux : composition de plateforme"] --> F["kristal_runtime : activation"]
    F -.-> B
    C -.-> G["Koali Spaces : présentation"]
    D -.-> G
    B -.-> H["UCKK : apprentissage"]
```

**Repères documentaires du cours :** R-036, R-037, R-064.

## UCKK-KOA309 — Déploiement local-global : du pilote communautaire au réseau fédéré

La fédération ne doit pas remplacer les responsabilités propres aux communautés. Un premier pilote apprend de ses observations. Les annuaires aident à découvrir des lieux d’hébergement, tandis qu’une référence à un état doit désigner un engagement précis et vérifiable.

```mermaid
flowchart TD
    A["Besoin dans une communauté"] --> B["Pilote et critères de réussite"]
    B --> C["Essais et retours locaux"]
    C --> D["Accords de compatibilité"]
    D --> E["Communauté autonome A"]
    D --> F["Communauté autonome B"]
    E -.-> G["Annuaire de découverte"]
    F -.-> G
    E -.-> H["Références à des états vérifiables"]
    F -.-> H
```

**Repères documentaires du cours :** R-110, R-111, R-112.

## UCKK-KOA399 — Projet intégrateur : déployer un mini-écosystème kOA

Le projet intégrateur reste un prototype conceptuel : la chaîne proposée relie les propriétaires et les vérifications, puis conserve les limites et l’apprentissage de l’essai. Un refus de transition est lui aussi un résultat pédagogique.

```mermaid
flowchart TD
    A["Besoin, critères et mandat"] --> B["Connaissance et preuves"]
    B --> C["Délibération et choix"]
    C --> D["Travail gouverné"]
    D --> E["Effets observés"]
    E --> F["Mémoire et apprentissage"]
    F -.-> A
    G["Permissions et contrats"] --> C
    G --> D
    H["Essais de résilience et d'intégrité"] --> I["Dossier de validation pédagogique"]
    E --> I
    F --> I
```

**Repères documentaires du cours :** R-064, R-094, R-113.

## UCKK-AS201 — Résilience et efficacité des systèmes sociotechniques

Les objectifs essentiels guident les choix de service normal ou dégradé. Il faut examiner les dépendances, prévoir une perturbation, puis mesurer les effets et les garanties réellement maintenues, plutôt que maximiser chaque fonctionnalité.

```mermaid
flowchart TD
    A["Fonctions essentielles"] --> B["Dépendances et responsables"]
    B --> C["Perturbation simulée"]
    C --> D{"Seuil de service maintenu ?"}
    D -->|Oui| E["Service contrôlé"]
    D -->|Non| F["Mode dégradé autorisé"]
    E --> G["Mesures de qualité et de coût"]
    F --> G
    G --> H["Révision des dispositions"]
    H -.-> B
```

**Repères documentaires du cours :** R-013, R-015, R-100.

## UCKK-AS202 — Kristals : connaissance vérifiable et artefacts sémantiques

Le schéma insiste sur l’usage institutionnel d’un artefact sémantique portable : l’intégrité des fichiers et la provenance de la production sont vérifiées séparément de la validité de la connaissance et de l’admission locale.

```mermaid
flowchart TD
    A["Assertion, source et contexte"] --> B["État logique structuré"]
    C["Examen épistémique"] --> B
    B --> D["Emballage portable"]
    D --> E["Vérification d'intégrité"]
    F["Provenance de production"] --> E
    E --> G{"Usage institutionnel admissible ?"}
    G -->|Oui| H["Consultation contextualisée"]
    G -->|Non| I["Refus ou examen complémentaire"]
```

**Repères documentaires du cours :** R-075, R-077, R-099.

## UCKK-AS203 — Systèmes déterministes et IA générative

Le caractère déterministe est une propriété attendue de certaines transformations, et non un certificat de vérité. Le travail génératif propose des alternatives ; après sélection et versionnement, une règle déclarée produit des résultats reproductibles qui restent soumis à validation.

```mermaid
flowchart TD
    A["Besoin et entrées déclarées"] --> B["Génération de propositions"]
    B --> C["Examen et choix humain"]
    C --> D["Entrée retenue et versionnée"]
    D --> E["Transformation déterministe déclarée"]
    E --> F["Résultat et empreinte"]
    F --> G{"Test et validation métier"}
    G -->|Conforme| H["Résultat accepté"]
    G -->|Échec| C
```

**Repères documentaires du cours :** R-074, R-103, R-114.

## UCKK-AS204 — Développement doc-first avec IA

La documentation d’abord relie le besoin aux contrats et aux critères d’acceptation. Un sous-travail assisté par IA reçoit un contexte borné ; l’essai et l’examen d’intégration peuvent conduire à réviser la réalisation ou à rouvrir le contrat de manière motivée.

```mermaid
flowchart TD
    A["Besoin et exclusions"] --> B["Document source versionné"]
    B --> C["Contrats et critères d'acceptation"]
    C --> D["Sous-travail et contexte borné"]
    D --> E["Réalisation assistée"]
    E --> F["Essais liés aux exigences"]
    F --> G{"Examen de cohérence"}
    G -->|Conforme| H["Intégration documentée"]
    G -->|Écart| I["Proposition de révision motivée"]
    I -.-> B
```

**Repères documentaires du cours :** R-002, R-098, R-115.

## UCKK-AS205 — Écosystème numérique kOA : de la connaissance à l’action

Cycle de connaissance vers action vu du point de vue d’une institution utilisatrice. Les échanges contiennent des conditions d’admission et des preuves d’effet ; l’enseignement demeure une projection distincte des états civiques, opérationnels et de connaissance.

```mermaid
flowchart LR
    A["Source et acquisition EncyKlopedia"] --> B["Kristal : proposition puis reconnaissance"]
    B -.-> C["Konnaxion : examen et décision civique"]
    C -.-> D["Orgo : admission et suivi du travail"]
    D --> E["Résultat vérifié"]
    E --> F["Retour d'expérience"]
    F --> G["Mémoire"]
    G -.-> H["UCKK : enseignement"]
    G -.-> C
```

**Repères documentaires du cours :** R-033, R-037, R-096.

## UCKK-AS206 — Systèmes d’exploitation sociotechniques

Le système opératoire social est un ensemble de mandats, protocoles, transitions contrôlées et observations. Une procédure définit ce qui se passe lorsqu’une condition manque ; le retour des résultats donne matière à révision par les responsables compétents.

```mermaid
flowchart TD
    A["Mandats et règles communes"] --> B["Protocole et conditions"]
    B --> C{"Travail admis ?"}
    C -->|Oui| D["Dossier et responsabilité"]
    C -->|Non| E["Attente ou refus"]
    D --> F["Exécution et observation"]
    F --> G["Résultat et reçu contrôlé"]
    E --> H["Examen de la procédure"]
    G --> H
    H -.-> B
```

**Repères documentaires du cours :** R-034, R-065, R-091.

## UCKK-AS251 — Boucles de rétroaction clinique et apprentissage institutionnel

Schéma de continuité administrative dans une simulation fictive. Le registre distingue réception, disponibilité et examen par un rôle habilité ; il ne constitue ni une procédure de diagnostic ni une validation clinique. Le retour d’expérience porte sur les ruptures du processus.

```mermaid
flowchart TD
    A["Document transmis"] --> B["Réception confirmée"]
    B --> C["Disponibilité pour le rôle habilité"]
    C --> D["Examen par l'autorité compétente"]
    D --> E["Suivi administratif documenté"]
    E --> F["Constat de clôture ou d'écart"]
    F --> G["Analyse des ruptures"]
    G --> H["Proposition d'amélioration"]
    H -.-> B
```

**Repères documentaires du cours :** R-116, R-117, R-118.

## UCKK-AS252 — Agitation institutionnelle et mesure de l’utilité réelle

La valeur d’un événement se mesure en examinant sa transformation et ses résultats observables, non son seul volume de participation. Les produits possibles incluent une décision, des tâches ou des questions nouvelles ; la mesure de l’utilité doit conserver les coûts et la qualité.

```mermaid
flowchart TD
    A["Question et ressources avant événement"] --> B["Échange et délibération"]
    B --> C["Clarifications et questions ouvertes"]
    B --> D["Décision si autorisée"]
    D --> E["Tâches et critères d'acceptation"]
    C --> F["Mémoire exploitable"]
    E --> G["Effets observables"]
    G --> F
    F --> H["Examen d'utilité et de coûts"]
    H -.-> A
```

**Repères documentaires du cours :** R-012, R-014, R-015.
