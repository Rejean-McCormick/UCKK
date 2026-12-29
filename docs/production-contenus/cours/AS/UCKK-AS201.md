# UCKK-AS201 — Résilience et efficacité des systèmes sociotechniques

**Voie :** Architecture sociotechnique. **Version :** 0.1 — proposition pédagogique française à relire et valider. **Fiche de référence :** Complète.

Matière de cours préparatoire. Les neuf sections suivent le format UCKK. Les leçons et activités proposées ne sont pas une instruction de déploiement ni une validation institutionnelle.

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

### Leçon 2 — Prévoir des conditions d'adaptation sûres

Un mode dégradé doit être explicitement délimité. Lorsqu'une connexion est indisponible, une ressource locale validée peut permettre de poursuivre une lecture ou une consultation autorisée. Mais l'absence de connexion ne justifie pas d'inventer des confirmations ou de contourner des permissionnements existants. Le système doit signaler ce qui est disponible et ce qui est suspendu, et distinguer sources locales vérifiées et informations possiblement anciennes.

La couche conceptuelle de résilience [R-100] associe autonomie locale et vérification des artefacts, compatibilité, preuves de production et possibilité de retour arrière. Le contrôle qui bloque une activation dangereuse s'applique à la transition protégée : il n'interdit pas nécessairement une activité distincte de préparation. Une architecture robuste spécifie donc des conditions de passage pour chaque état plutôt qu'un verrou global ambigu.

### Leçon 3 — Tester l'adaptation plutôt que présumer la continuité

Réaliser une expérience limitée avec une perturbation simulée. Mesurer le délai avant détection, le résultat effectivement maintenu, les opérations suspendues, les erreurs éventuelles et le temps de reprise. Une moyenne ne suffit pas si certains publics ne peuvent plus accéder au service. Examiner la diversité des situations et les exceptions.

Il faut aussi éviter les effets cachés du retour à la normale : doublons de demandes, divergences entre les états locaux et distants, ou instructions anciennes reprises à tort. La reprise ne consiste pas à basculer vers la version la plus récente sans preuve. Elle suppose une vérification des états, un rapprochement des traces et une confirmation par les autorités concernées.

### Exemple concret — Une bibliothèque de quartier fictive

Un catalogue public et un registre de prêt sont distincts. Lorsque le réseau tombe en panne, un catalogue local antérieurement vérifié permet encore de consulter les ouvrages, mais ne garantit pas leur disponibilité immédiate. Un prêt nécessitant une confirmation centrale peut rester suspendu selon la politique applicable. L'accueil fournit des informations et peut orienter l'usager vers une demande à traiter plus tard. Lors de la reprise, le service compare les demandes en attente avec les confirmations réelles : aucune demande déjà exécutée n'est répétée. La résilience consiste ici à préserver une fonction de consultation sans créer de fausse assurance sur les prêts.

## 4. Atelier

Cartographier les quatre dépendances du service fictif : catalogue, identité, registre et connexion. Construire une matrice de trois perturbations (panne réseau, version de catalogue inconnue, agent indisponible) et définir pour chaque cas les fonctions maintenues, suspendues et soumises à vérification. Simuler la reprise de deux demandes dont une confirmation est incertaine. Proposer des mesures de continuité et de qualité.

## 5. Traces

Conserver le schéma de départ, les hypothèses de disponibilité, les résultats de chaque test, la condition d'arrêt ainsi que les vérifications de reprise. Distinguer les chiffres simulés des mesures réelles.

## 6. Délibération

Une amélioration de disponibilité est-elle utile si elle fait perdre des garanties de confidentialité ou de validité? Quelle personne décide du mode dégradé? Comparer deux dispositions de continuité et examiner les personnes qu'elles favorisent ou désavantagent.

## 7. Livrable

Une carte des dépendances, une matrice de perturbations et de reprises, un petit registre d'essais et une recommandation d'organisation justifiée.

## 8. Révision

**Évaluation prévue au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Critères formatifs : fonctions essentielles identifiées, responsabilité explicite, proportionnalité du mode dégradé, vérification des résultats plutôt que de l'affichage, qualité du protocole de reprise.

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
