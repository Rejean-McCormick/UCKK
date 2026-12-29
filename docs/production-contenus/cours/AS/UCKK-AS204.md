# UCKK-AS204 — Développement doc-first avec IA

**Voie :** Architecture sociotechnique. **Version :** 0.1 — proposition pédagogique française à relire et valider. **Fiche de référence :** Complète.

Matière de cours préparatoire. Les neuf sections suivent le format UCKK. Les leçons et activités proposées ne sont pas une instruction de déploiement ni une validation institutionnelle.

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

### Leçon 2 — Distribuer le contexte sans perdre l'ensemble

Un projet peut dépasser les informations qu'un outil IA traite utilement dans une seule demande. Il est préférable de répartir les questions, tout en fournissant les contrats et conventions pertinents à chaque sous-travail. Le protocole d'écriture de [R-115] illustre cette démarche : charger les références de cadrage et la spécification de la partie, délimiter sa contribution et signaler les preuves manquantes.

Pour un développement logiciel, donner au sous-travail son objectif, les interfaces à respecter, les données d'exemple, les effets autorisés, les critères d'acceptation et les conventions à ne pas modifier. Avant de demander une génération, inventaire des fichiers réellement concernés et des éléments à préserver. Lorsqu'une réponse propose un nouveau contrat, ne pas intégrer cette modification sans examiner ses conséquences sur les autres fonctions.

### Leçon 3 — Relier exigences, réalisation et essais

Une table de traçabilité [R-098] permet de partir du problème et de suivre l'exigence vers une réponse et une observation. Dans un logiciel, chaque exigence importante devrait être associée à un essai ou à une autre vérification adaptée. Un test réussi ne signifie que ceci : les conditions testées ont produit le résultat constaté. Si une exigence n'est pas testée, le document de suivi doit le montrer clairement.

Prévoir des exemples de comportements interdits : prendre en charge une référence d'ouvrage vide, publier une version non autorisée, remplacer un identifiant lors d'une simple reformulation. Les règles et tests se modifient lorsque les objectifs évoluent. Le journal de méthode doit rendre visibles les décisions et les contributions générées qui ont été retenues ou rejetées.

### Exemple concret — Un petit registre pédagogique fictif

Un groupe veut réaliser un registre de ressources. Exigences : chaque ressource possède un identifiant déclaré, un titre, une référence et un statut connu; aucune consultation ne modifie la fiche; une modification du titre doit conserver la référence existante. La réalisation est décomposée en format des fiches, validation de données, présentation et tests. Le contrat du format établit les champs; celui de la présentation interdit toute modification lors d'une lecture. Un essai crée une fiche fictive, consulte son état puis compare avant et après. L'IA propose une amélioration de présentation mais la suggestion ne sera retenue que si elle respecte ce contrat.

## 4. Atelier

Écrire un document de conception de deux pages pour ce registre fictif. Définir cinq exigences identifiées, deux contrats d'interaction, trois contraintes et quatre observations attendues. Choisir une sous-fonction et simuler une demande à un outil IA. Comparer une proposition de réalisation avec les contrats; corriger ou rejeter les écarts. Il suffit d'un prototype local, même documentaire ou réalisé sur papier si le langage de programmation n'est pas imposé.

## 5. Traces

Conserver le document source, les conventions et décisions, la demande faite à l'outil, les extraits retenus, les tests et les points non vérifiés. Ne pas soumettre de secrets, données privées ou fichiers tiers confidentiels à un service externe.

## 6. Délibération

Quel niveau de détail documentaire est proportionné à un petit projet? Comment distinguer une correction locale d'une modification de contrat? Si la documentation et la réalisation sont en contradiction, qui tranche et comment cette décision est-elle intégrée aux deux?

## 7. Livrable

Un document source versionné, un prototype ou modèle opérationnel, une matrice d'exigences et d'essais avec résultats, et une note de synthèse des modifications proposées et des limites.

## 8. Révision

**Évaluation prévue au registre :**

- Prototype ou production principale : 40 %.
- Journal de méthode : 20 %.
- Présentation / soutenance : 20 %.
- Révision et archive : 20 %.

Critères formatifs : cohérence des exigences et du prototype, clarté des interfaces, qualité des essais, préservation du contexte pertinent et traçabilité des corrections.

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
