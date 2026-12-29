# UCKK-AS202 — Kristals : connaissance vérifiable et artefacts sémantiques

**Voie :** Architecture sociotechnique. **Version :** 0.1 — proposition pédagogique française à relire et valider. **Fiche de référence :** Complète.

Matière de cours préparatoire. Les neuf sections suivent le format UCKK. Les leçons et activités proposées ne sont pas une instruction de déploiement ni une validation institutionnelle.

## 1. Orientation

Une information utile peut devenir difficile à réutiliser lorsque son contexte, sa signification ou ses conditions de validation ont disparu. Une autre équipe peut lire le même texte et ne pas savoir s'il décrit un fait, une hypothèse, une recommandation ou une règle reconnue. Ce cours étudie les Kristals comme un modèle proposé de représentation structurée, vérifiable et réutilisable de connaissances dans un contexte sociotechnique.

Les documents techniques consultés appartiennent à des versions déterminées du cadre Kristal. La présente formation ne prétend pas que toute proposition de la documentation est déployée ni qu'un artefact bien formé constitue une vérité.

**Objectifs du registre :**

- comprendre les artefacts sémantiques
- relier preuve et structure
- documenter la portabilité
- préparer un usage institutionnel

## 2. Concepts

- **Artefact sémantique :** représentation structurée d'un contenu porteuse de sens explicite pour un domaine donné.
- **Référent :** élément de la réalité ou du modèle auquel une affirmation se rapporte.
- **Provenance épistémique :** raisons et sources à partir desquelles une affirmation est soutenue.
- **Provenance de production :** conditions dans lesquelles une représentation a été construite.
- **Intégrité :** propriété indiquant que le contenu n'a pas subi une modification non détectée selon une méthode.
- **Reconnaissance d'autorité :** reconnaissance d'un état ou d'une assertion dans un contexte et un périmètre définis.
- **Projection :** représentation dérivée de données de référence destinée à une lecture ou à un calcul.

## 3. Matière canonique

### Leçon 1 — Structurer un contenu afin que son sens reste discernable

Un compte rendu général peut mêler observations, estimations, règles, décisions et questions. Le structurer ne consiste pas à transformer automatiquement chaque phrase en vérité objective. Il faut établir les référents, décrire les relations et rendre visible le statut des affirmations. Deux personnes peuvent utiliser le même mot pour des concepts distincts; deux langues peuvent désigner le même concept par des expressions différentes.

Construire une fiche de connaissance minimale : objet concerné, assertion, contexte temporel, limites de son domaine, source et statut. Un système peut traiter explicitement certaines relations sans nécessairement résoudre les divergences d'interprétation. Il doit pouvoir conserver une information inconnue ou en révision sans inventer sa valeur. Le repère conceptuel de [R-075] aide à situer cette ambition; sa notice n'est pas une lecture intégrale.

### Leçon 2 — Distinguer intégrité, provenance et validité

Un document signé peut être authentique en un sens technique, mais contenir une estimation incorrecte. L'identité d'une source ne garantit pas son expertise sur le sujet. Une personne compétente peut aussi commettre une erreur. L'architecture doit donc conserver séparément les indications d'intégrité, d'authenticité, d'autorité, de validation et d'exactitude, comme le souligne la spécification v9 [R-077].

Une composition de documents ne fusionne pas automatiquement les mandats de leurs producteurs. Une référence préserve un lien avec un contenu; elle ne transfère pas à son utilisateur les responsabilités de la source. Lorsque plusieurs assertions se contredisent, la représentation doit permettre leur examen, avec les preuves et limites disponibles.

La provenance épistémique explique pourquoi une assertion est soutenue; la provenance de production explique comment son artefact a été fabriqué; la provenance de publication décrit la manière dont un instantané a été diffusé. Ces informations servent des vérifications différentes.

### Leçon 3 — Préserver la portabilité malgré les représentations multiples

Le document v9 [R-099] distingue l'état logique de son empaquetage portable et vérifiable. Plusieurs paquets peuvent représenter le même état. Des index ou projections de lecture facilitent l'exécution de requêtes et la présentation, mais restent dérivés et reconstructibles. Il faut indiquer l'état source auquel ils correspondent.

Imaginez une même connaissance présentée dans un tableau, dans un article de synthèse et dans une fiche portable. Les trois formes doivent conserver la possibilité de retrouver la source, le statut et les limites de ce qu'elles présentent. Une remise en page ne modifie pas la validité de la connaissance; une version devenue obsolète ne doit pas continuer à se présenter comme l'état courant.

### Exemple concret — Une ressource de médiathèque fictive

Un dossier indique qu'un atelier fournit trois guides d'apprentissage. La source précise cependant une date et que l'un des guides est à relire. Une fiche de connaissance conserve les trois références, leur statut individuel et la date du constat. Une projection publique montre « deux guides disponibles et un en préparation » plutôt que « trois guides validés ». Une autre interface peut offrir la même information en liste. Ni l'interface ni l'intégrité d'un fichier ne rendent eux-mêmes le troisième guide validé.

## 4. Atelier

Créer six fiches de connaissances fictives sur une médiathèque, dont deux hypothèses et une affirmation contestée. Relier chaque assertion à un objet, une date et une source fictive explicitement identifiée. Définir une vue publique ne présentant comme validé que ce qui dispose d'un statut approprié. Modifier une donnée source et expliquer quelles vues devraient être reconstruites.

## 5. Traces

Conserver les fiches, les règles de projection, les cas contradictoires, les versions et les résultats de comparaison. Identifier clairement ce qui relève d'un modèle didactique simplifié.

## 6. Délibération

Un document valide sur le plan technique peut-il contenir une conclusion erronée? Qui peut reconnaître une assertion et dans quelle limite? Quelles métadonnées sont nécessaires pour qu'une autre équipe puisse reprendre le contenu?

## 7. Livrable

Un dossier de connaissances structuré, ses sources simulées, deux représentations dérivées et une fiche décrivant la vérification de portabilité et les conditions de reconnaissance.

## 8. Révision

**Évaluation prévue au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Critères formatifs : distinction des référents et statuts, provenance complète, explicitation de l'autorité, indépendance de la représentation dérivée et gestion des révisions.

## 9. Archive

Archiver séparément les assertions sources et les vues calculées ainsi que les règles de transformation. Ne pas considérer le schéma pédagogique comme une spécification complète de Kristal ou une preuve de compatibilité réelle.

### Ressources documentaires et provenance

Références existantes de la matrice éditoriale. Une notice n’est pas une lecture intégrale. Les leçons sont une adaptation pédagogique originale en français, non une traduction officielle. Avant diffusion, vérifier les versions, le statut et les permissions des ressources.

- **[R-075] Kristal : infrastructure pour une connaissance fiable.** https://medium.com/@boatbuilder610/kristal-the-next-infrastructure-layer-for-reliable-knowledge-and-for-developing-knowledge-556f2926db51
  - Statut : Référence externe recensée ; texte et version française à vérifier avant publication
  - Apport : Donner le contexte conceptuel
- **[R-077] Autorité, provenance et confiance en v9.** `projets/kristal-framework-e1b4d9f9/documents/spec/v9/Authority-Provenance-and-Trust.md`
  - Statut : Version indiquée ; ne pas la présenter comme déployée actuellement
  - Apport : Étudier provenance et autorité
- **[R-099] Échanges et paquets d’exécution en v9.** `projets/kristal-framework-e1b4d9f9/documents/spec/v9/Exchange-and-Runtime.md`
  - Statut : Version indiquée ; ne pas la présenter comme déployée actuellement
  - Apport : Expliciter la portabilité et les modèles dérivés
