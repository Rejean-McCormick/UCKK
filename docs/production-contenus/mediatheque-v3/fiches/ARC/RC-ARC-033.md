# RC-ARC-033 — Autonomie hors ligne et refus ciblé

**Statut :** proposition éditoriale française à qualifier · **Type :** grille · **Version :** 0.3

## Définition

L’autonomie hors ligne préserve les fonctions compatibles avec les ressources et états disponibles; le refus de sécurité suspend l’opération dont les conditions ne sont pas vérifiables, sans interdire indistinctement toute activité.

## Développement

R-100 situe les responsabilités de vérification, d’état actif et de reprise dans l’orientation de résilience étudiée. Établir une matrice par fonction : besoin, objet de référence, dépendances, version localement vérifiée, fraîcheur requise, preuve d’autorisation et comportement lorsque la connexion manque. Une consultation locale déjà admise peut rester possible; une demande nécessitant un état récent ou une confirmation externe reste à suspendre.

Distinguer les observations saisies pendant la coupure de leur reconnaissance ultérieure chez le propriétaire. Conserver leurs références et leurs contraintes. Préparer les étapes de réconciliation et refuser les fusions automatiques de traces contradictoires. Tester la durée de continuité, les besoins non satisfaits, les reprises et l’accès des différents publics. Les résultats d’un essai circonscrit n’établissent pas une autonomie générale.

## Application pédagogique

Un site fictif perd sa connexion pendant une journée. Il consulte un manuel déjà vérifié et prépare des brouillons d’observations. Il suspend les réservations qui exigent la disponibilité courante d’une ressource partagée. Le retour du réseau permet de soumettre les brouillons au propriétaire.

## Limites et contre-exemples

La disponibilité locale ne garantit ni fraîcheur ni légitimité d’usage. Le refus ciblé doit rester observable; ne pas inventer une confirmation pour préserver une apparence de disponibilité.

## Question de vérification

Pourquoi ne faut-il pas désactiver indistinctement toute fonction lors d’une rupture?

## Ancrages dans les cours V2

- [UCKK-KOA302 — Runtime Packs, Kristal Exchange et distribution hors ligne](../../../cours-v2/KOA/UCKK-KOA302.md) : Leçon 3 — Préparer le fonctionnement hors connexion.

- [UCKK-KOA304 — Résilience hors ligne, fail-closed integrity et souveraineté numérique](../../../cours-v2/KOA/UCKK-KOA304.md) : Leçon 1 — Délimiter le refus de sécurité.

- [UCKK-KOA304 — Résilience hors ligne, fail-closed integrity et souveraineté numérique](../../../cours-v2/KOA/UCKK-KOA304.md) : Leçon 4 — Matrice de fonctions et seuils de décision.

- [UCKK-AS201 — Résilience et efficacité des systèmes sociotechniques](../../../cours-v2/AS/UCKK-AS201.md) : Leçon 2 — Prévoir des conditions d'adaptation sûres.

## Repères documentaires

Ces références proviennent de la matrice. Les notices ne valent pas lecture intégrale ; les fiches V2 sont des adaptations pédagogiques, pas des preuves indépendantes.

- **R-100 — Résilience et autonomie** — Document d’orientation, non normatif [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-101 — Kristals hors ligne et procédures** — Projet ou hypothèse ; ne prouve pas un déploiement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-103 — Dérivations et reproductibilité en v9** — Version indiquée ; ne pas la présenter comme déployée actuellement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

Correction conservée dans le dossier pédagogique distinct ; ne pas publier automatiquement les corrigés ni les documents de provenance.
