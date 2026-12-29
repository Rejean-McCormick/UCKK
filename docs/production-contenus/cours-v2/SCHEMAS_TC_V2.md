# Tronc commun UCKK — Schémas conceptuels V2

Dix ressources visuelles de travail, une par cours. Les diagrammes sont éditables au format Mermaid ; les textes qui les accompagnent servent de description accessible. Ils illustrent des modèles pédagogiques proposés, pas une architecture technique déployée ni des procédures institutionnelles approuvées. Les identifiants de référence de la médiathèque restent ceux de la matrice éditoriale existante. Cet ensemble pourra être catalogué comme une nouvelle ressource après validation, sans lui attribuer ici d'identifiant d'autorité.

## UCKK-TC101 — Cartographie et jugement

```mermaid
flowchart TD
 Q["Question et périmètre"] --> S["Sources et données accessibles"]
 S --> M["Cartes alternatives avec assistance de l'IA"]
 M --> C["Critique : liens, omissions, incertitudes"]
 C --> V{"Affirmations vérifiables ?"}
 V -- "Non ou incertain" --> S
 V -- "Oui, dans les limites établies" --> H["Interprétation et jugement humain"]
 H --> T["Carte datée et journal de révision"]
```

**Lecture :** une carte proposée par l'IA n'est pas une preuve. Le jugement humain reste responsable de la sélection, de l'interprétation et de la révision.

## UCKK-TC102 — Expertise, participation, décision

```mermaid
flowchart LR
 Q["Question"] --> A["Participants et personnes concernées"]
 Q --> E["Expertises situées"]
 A --> P["Avis et arguments"]
 E --> P
 P --> C["Examen critique et objections"]
 C --> R["Recommandations consultatives"]
 R --> D{"Instance mandatée ?"}
 D -- "Non" --> T["Transmettre ou ajourner"]
 D -- "Oui" --> J["Décision motivée sous les règles applicables"]
 J --> M["Suivi et mémoire"]
```

**Lecture :** avis, expertise et délibération éclairent la décision ; seule une instance située dans un mandat peut décider selon les règles applicables.

## UCKK-TC103 — Activité et utilité réelle

```mermaid
flowchart LR
 B["Besoin documenté"] --> I["Intervention"]
 I --> A["Activités et produits"]
 A --> E["Effets observables"]
 E --> C["Comparer au besoin initial"]
 C --> R{"Utilité étayée ?"}
 R -- "Insuffisante ou incertaine" --> D["Examiner les coûts et obstacles"]
 D --> I
 R -- "Oui, avec limites" --> M["Conserver et réévaluer"]
```

**Lecture :** mesurer un volume de travail ne suffit pas à établir une amélioration. Examiner les effets, les coûts, les limites et les conséquences non prévues.

## UCKK-TC104 — Flux et pouvoir

```mermaid
flowchart LR
 P["Producteurs de ressources"] -->|Argent, biens, connaissances| N["Intermédiaires et règles d'accès"]
 N -->|Distribution et information| C["Destinataires"]
 C -->|Retours et contributions| N
 N -->|Conditions et incitatifs| P
 V["Décisions et contre-pouvoirs"] --> N
 N --> T["Traces et effets à examiner"]
 T --> V
```

**Lecture :** les flux ne circulent pas indépendamment des intermédiaires et des règles. Cartographier ce qui circule, qui décide, qui bénéficie et qui peut contester.

## UCKK-TC105 — Fiction et vérité morale

```mermaid
flowchart TD
 F["Récit symbolique"] --> O["Images, personnages, conflits de valeurs"]
 O --> I["Interprétations possibles"]
 I --> D["Délibération et objections"]
 F --> S["Énoncés sur le réel"]
 S --> V["Vérification indépendante"]
 D --> J["Jugement moral argumenté"]
 V --> J
 J --> R["Révision du récit ou de l'interprétation"]
```

**Lecture :** la fiction permet de poser des questions morales ; elle ne dispense pas de vérifier ses affirmations factuelles ni ne force l'adhésion.

## UCKK-TC106 — Mobilisation multi-corridor

```mermaid
flowchart TD
 Q["Problème et objectif commun"] --> A["Corridor : connaissance"]
 Q --> B["Corridor : coopération locale"]
 Q --> C["Corridor : décision et ressources"]
 A --> D["Coordination : rôles, dépendances"]
 B --> D
 C --> D
 D --> E["Actions volontaires et autorisées"]
 E --> F["Résultats et retours"]
 F --> G["Ajustement collectif"]
 G --> Q
```

**Lecture :** plusieurs voies d'action peuvent se soutenir sans fusionner leurs responsabilités. La coordination doit préserver l'autonomie et rendre les dépendances visibles.

## UCKK-TC107 — kOA : de la connaissance à la mémoire

```mermaid
flowchart LR
 S["Connaissances et preuves"] --> V["Validation et provenance"]
 V --> D["Délibération et décision humaine"]
 D --> A["Action attribuée sous mandat"]
 A --> R["Résultats et traces"]
 R --> M["Mémoire et apprentissage"]
 M --> S
 V --> X["Incertitudes à examiner"]
 X --> S
```

**Lecture :** le cycle connaissance, décision, action et mémoire repose sur une validation explicite. Les composants numériques soutiennent ce cycle sans constituer une autorité autonome.

## UCKK-TC108 — Intégrité et recours

```mermaid
flowchart TD
 F["Signalement ou doute"] --> S["Séparer observé et supposé"]
 S --> C["Cadre, mandat, confidentialité"]
 C --> E["Examen contradictoire des éléments"]
 E --> R{"Constat suffisamment étayé ?"}
 R -- "Non" --> I["Incertitude : vérifier ou clôturer avec motif"]
 R -- "Oui" --> J["Transmission à l'instance compétente"]
 J --> A["Recours et rectification"]
 I --> T["Trace proportionnée"]
 A --> T
```

**Lecture :** l'intégrité est une méthode d'examen et de correction, pas une autorisation d'accuser, d'enquêter sur des personnes ou de sanctionner hors mandat.

## UCKK-TC109 — Théâtre responsable

```mermaid
flowchart TD
 Q["Question pédagogique"] --> F["Fiche du défi et fiction explicite"]
 F --> C{"Participation volontaire et cadre clair ?"}
 C -- "Non" --> F
 C -- "Oui" --> S["Scène ou lecture simulée"]
 S --> M["Retour de compréhension"]
 M --> R["Réviser et documenter"]
 R --> D{"Diffusion distinctement autorisée ?"}
 D -- "Non" --> A["Archive pédagogique non publique"]
 D -- "Oui" --> P["Diffusion selon le cadre approuvé"]
```

**Lecture :** participation à une scène, captation et diffusion sont des décisions distinctes ; aucun résultat de formation ne requiert une publication réelle.

## UCKK-TC110 — Assemblée et mémoire collective

```mermaid
flowchart TD
 M["Mandat et ordre du jour"] --> P["Options, sources, critères"]
 P --> D["Délibération et objections"]
 D --> V{"Règle de décision et données suffisantes ?"}
 V -- "Non" --> J["Ajourner ou transmettre"]
 J --> P
 V -- "Oui" --> R["Résultat qualifié : avis ou décision"]
 R --> A["Actions, responsabilités, échéances"]
 A --> E["Retour d'expérience"]
 E --> T["Procès-verbal, archive et versions"]
 T --> M
```

**Lecture :** l'assemblée produit une mémoire qui permet de reprendre, contester ou réviser la décision dans les limites du mandat.
