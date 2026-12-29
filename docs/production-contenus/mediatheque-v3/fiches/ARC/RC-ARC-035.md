# RC-ARC-035 — Préparation, activation et retour à un état antérieur

**Statut :** proposition éditoriale française à qualifier · **Type :** concept · **Version :** 0.3

## Définition

La préparation produit ou conserve un candidat; l’activation admise rend un état applicable dans un contexte; le retour restaure un état antérieur dont les conditions d’usage restent acceptables.

## Développement

Une version téléchargée ou construite ne devient pas active par son seul stockage. R-102 étudie l’activation et le retour dans la version 6, et R-100 les responsabilités locales de vérification et d’état actif. Prévoir les critères d’intégrité, de compatibilité, de reconnaissance appropriée, les conditions d’autorisation et la preuve du résultat du changement.

Préserver l’information sur l’état précédent et les conditions de retour avant la transition. Vérifier qu’un retour ne réutilise pas des autorisations expirées, des dépendances absentes ou une version devenue incompatible. Maintenir un historique montrant les versions effectivement utilisées. Une restauration technique ne supprime pas les effets externes déjà réalisés; la correction de ces effets peut nécessiter un processus distinct.

## Application pédagogique

Dans un atelier fictif, une mise à jour du guide local est disponible mais ses références ne sont pas vérifiables. Le guide actuellement utilisé demeure consultable s’il reste admissible. Une fois le candidat examiné, l’équipe simule son activation puis teste sa condition de retour.

## Limites et contre-exemples

La disponibilité d’un ancien paquet n’établit pas qu’il peut encore être activé. Les étapes exactes relèvent de la version documentée et du contexte réel; ne pas déduire leur fonctionnement d’un exercice papier.

## Question de vérification

Un retour à la version précédente efface-t-il les décisions prises lorsque la nouvelle version était active?

## Ancrages dans les cours V2

- [UCKK-KOA303 — Archives vivantes, post-mortems et mise à jour du canon](../../../cours-v2/KOA/UCKK-KOA303.md) : Leçon 3 — Réviser sans faire disparaître le passé.

- [UCKK-KOA304 — Résilience hors ligne, fail-closed integrity et souveraineté numérique](../../../cours-v2/KOA/UCKK-KOA304.md) : Leçon 1 — Délimiter le refus de sécurité.

- [UCKK-AS201 — Résilience et efficacité des systèmes sociotechniques](../../../cours-v2/AS/UCKK-AS201.md) : Leçon 5 — Distinguer préparation, activation et retour arrière.

- [UCKK-KOA302 — Runtime Packs, Kristal Exchange et distribution hors ligne](../../../cours-v2/KOA/UCKK-KOA302.md) : Leçon 5 — Maintenir une version locale et organiser le retour.

## Socle commun et portée spécialisée

Activation technique contrôlée et retour d’état. Cette fiche approfondit un usage particulier plutôt que de redéfinir le principe général. Consulter : [RC-TC-013 — Concevoir un essai réversible](../TC/RC-TC-013.md).

## Repères documentaires

Ces références proviennent de la matrice. Les notices ne valent pas lecture intégrale ; les fiches V2 sont des adaptations pédagogiques, pas des preuves indépendantes.

- **R-102 — Activation et retour à un état antérieur en v6** — Version indiquée ; ne pas la présenter comme déployée actuellement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-100 — Résilience et autonomie** — Document d’orientation, non normatif [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-103 — Dérivations et reproductibilité en v9** — Version indiquée ; ne pas la présenter comme déployée actuellement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

Correction conservée dans le dossier pédagogique distinct ; ne pas publier automatiquement les corrigés ni les documents de provenance.
