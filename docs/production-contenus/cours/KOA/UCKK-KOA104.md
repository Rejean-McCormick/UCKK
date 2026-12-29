# UCKK-KOA104 — Sémantique, graphes de connaissance et sens structuré

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Introduire les graphes de connaissance, les entités, relations, concepts, preuves, versions, définitions et mappings multilingues.

Une liste de mots ou un dossier de textes ne suffit pas à modéliser la connaissance. Apprendre à exprimer précisément les entités, les relations, les assertions et leurs justifications permet ensuite de préciser ce que l’on comprend et ce que l’on ignore.

**Objectifs du registre :**

- créer un mini-graphe de connaissance.
- distinguer mot et concept.
- relier source, claim et preuve.
- modéliser une définition contestable.

## 2. Concepts

**Entité** : élément distinct auquel on se réfère. **Concept** : unité de signification. **Propriété** : type de relation ou caractéristique. **Assertion** : énoncé explicite à évaluer. **Libellé** : manière d’exprimer une entité dans une langue. **Source** : objet documentaire identifiable qui étaye ou rapporte une assertion.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Une même graphie peut cacher plusieurs sens

Le mot « réseau » peut désigner un réseau informatique ou un ensemble de liens entre personnes. Deux mots peuvent aussi désigner le même concept à un moment donné sans être interchangeables dans tous leurs usages. La couche sémantique de R-069 vise à rendre ces distinctions explicites en reliant termes, entités, concepts, relations et contexte ; c’est un document d’orientation, non un schéma technique. Dans un graphe, la relation définit ce que les nœuds ont en commun et ce qui les distingue. On évite d’insérer une relation pour la seule raison que deux mots se ressemblent.

### Leçon 2 — L’identité, le libellé et la source

Le projet de spécification v11 11.0.0-draft.4 (R-070) distingue identifiants sémantiques, libellés lexicaux et identifiants externes. Il prévoit notamment des rôles structurels distincts pour KQ, KP, KA et KS. Ne pas prendre un mot traduit ou un identifiant externe pour une identité canonique protège contre les homonymies et les faux rapprochements. Dans un exercice pédagogique, des identifiants fictifs peuvent tenir lieu de repères provisoires. Ils ne sont pas des artefacts conformes : une production réelle doit suivre les règles et le namespace de la version retenue.

### Leçon 3 — Une assertion doit rester examinable

Un graphe n’est pas seulement un ensemble de relations attestées. Il peut représenter une proposition contestée sans lui accorder le statut d’un fait admis. Imaginons une assertion sur la fréquentation d’un atelier : une liste d’inscriptions et un comptage à la porte ne mesurent pas exactement la même chose. La mise en relation entre assertion, source et preuve exige donc un objet de mesure précis et un contexte. R-071 offre un contexte culturel de réseaux de connaissance à étudier, mais la notice d’un essai n’est pas une autorisation d’en dériver ou d’en publier une traduction.

### Exemple appliqué (simulation)

Dans un graphe fictif, « Atelier A » est organisé par « Association X » ; « Participant B » est inscrit à « Atelier A » ; « Liste L » rapporte l’inscription, alors que « Relevé R » ne constate aucune présence. La proposition « B assiste à l’atelier » reste non établie malgré une inscription vérifiée. La distinction entre « inscrit » et « présent » devient une propriété pédagogique centrale du graphe.

## 4. Atelier

Dessiner cinq nœuds, deux sources, trois types de relations et une assertion contestée. Ajouter deux libellés français à une même entité sans en créer une seconde. Écrire où placer le contexte de mesure et ce qui ferait changer l’état de l’assertion.

## 5. Traces

Préserver les libellés, les identifiants fictifs, les corrections de relation et le raisonnement sur les deux sources. Annoter toute relation inférée et toute preuve manquante.

## 6. Délibération

Doit-on fusionner des entités portant le même nom ? Comparer le coût d’une fusion incorrecte et celui d’une duplication provisoire, puis proposer un processus de résolution.

## 7. Livrable

Mini-graphe légendé, tableau assertion-source-contexte et glossaire où la définition discutée est explicitement contestable.

## 8. Révision

Évaluer la séparation des significations, l’origine des relations, le traitement des ambiguïtés et la capacité d’expliquer pourquoi le mini-graphe illustratif n’est pas une qualification v11.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Conserver une exportation lisible de la carte, la version de référence R-070 et les décisions des participants portant sur les concepts litigieux.

### Références reliées à la matrice éditoriale

- **R-069 — Sémantique et sens.** Clarifier termes, concepts et relations. Document d’orientation, non normatif. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/3-Layer-Model/layers/02_semantics_meaning.md`.
- **R-070 — Spécification d’identité sémantique v11, projet de version 4.** Expliquer la distinction identité, libellé et identifiant externe dans le projet v11. Version indiquée ; ne pas la présenter comme déployée actuellement. Référence : `projets/kristal-framework-e1b4d9f9/documents/spec/v11/01-core-spec/kristal-v11-core-spec.md`.
- **R-071 — De la parole au Web sémantique : réseaux de connaissance.** Contextualiser historiquement les réseaux de connaissances. Référence externe recensée ; texte et version française à vérifier avant publication. Référence : `https://medium.com/@boatbuilder610/from-the-first-spoken-words-to-the-semantic-web-how-humanity-built-knowledge-networks-that-can-a36577c88f68`.

### Points ouverts avant publication

Exemples simplifiés de graphes et distinctions multilingues.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
