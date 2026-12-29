# RC-ARC-032 — État logique, emballage d’échange et projection

**Statut :** proposition éditoriale française à qualifier · **Type :** concept · **Version :** 0.3

## Définition

L’état logique représente le contenu et ses relations; l’emballage permet de transporter ou vérifier des artefacts; la projection produit une représentation dérivée pour la consultation ou une fonction ciblée.

## Développement

R-099 distingue l’état logique et les emballages d’échange dans la version 9 étudiée. Plusieurs emballages peuvent porter le même état. Les index, tableaux préparés et vues de lecture sont dérivés pour des usages précis; leur présence n’autorise pas la correction directe de l’état propriétaire.

Pour identifier un changement, préciser s’il modifie le contenu reconnu, sa matérialisation ou le transport. Documenter les entrées et les transformations d’une vue destinée à être reconstruite. Vérifier la compatibilité, le statut et les conditions locales de réception du paquet. La validité de sa structure et la fidélité de la représentation ne remplacent pas l’examen du contenu ni la reconnaissance appropriée à son contexte. La version de référence utilisée par une projection doit rester visible.

## Application pédagogique

Un groupe fictif reçoit un même catalogue dans deux emballages : une version avec index par sujet et une version avec index alphabétique. Le choix de méthode de lecture ne modifie pas la relation entre les concepts reconnue dans l’état logique.

## Limites et contre-exemples

Un paquet reçu n’est pas nécessairement admissible, reconnu ou actif. Les termes et formats exacts dépendent de la version du contrat; l’exemple d’index ne vaut pas spécification de l’Exchange réel.

## Question de vérification

Comment corriger une définition erronée dans un état dont la projection est affichée?

## Ancrages dans les cours V2

- [UCKK-KOA302 — Runtime Packs, Kristal Exchange et distribution hors ligne](../../../cours-v2/KOA/UCKK-KOA302.md) : Leçon 1 — Distinguer contenu, transport et matérialisation.

- [UCKK-KOA302 — Runtime Packs, Kristal Exchange et distribution hors ligne](../../../cours-v2/KOA/UCKK-KOA302.md) : Leçon 2 — Calculer localement sans établir une deuxième autorité.

- [UCKK-AS202 — Kristals : connaissance vérifiable et artefacts sémantiques](../../../cours-v2/AS/UCKK-AS202.md) : Leçon 3 — Préserver la portabilité malgré les représentations multiples.

- [UCKK-AS202 — Kristals : connaissance vérifiable et artefacts sémantiques](../../../cours-v2/AS/UCKK-AS202.md) : Leçon 6 — Distinguer identité logique, emballage et projection.

- [UCKK-KOA201 — Kristals : connaissance vérifiable et artefacts sémantiques](../../../cours-v2/KOA/UCKK-KOA201.md) : Leçon 5 — Construire une projection reproductible.

## Repères documentaires

Ces références proviennent de la matrice. Les notices ne valent pas lecture intégrale ; les fiches V2 sont des adaptations pédagogiques, pas des preuves indépendantes.

- **R-099 — Échanges et paquets d’exécution en v9** — Version indiquée ; ne pas la présenter comme déployée actuellement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-076 — Artefacts Kristal et statuts distincts en version 6** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-077 — Autorité, provenance et confiance en v9** — Version indiquée ; ne pas la présenter comme déployée actuellement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

Correction conservée dans le dossier pédagogique distinct ; ne pas publier automatiquement les corrigés ni les documents de provenance.
