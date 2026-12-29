# RC-ARC-030 — Traçabilité des exigences, réalisations et essais

**Statut :** proposition éditoriale française à qualifier · **Type :** methode · **Version :** 0.3

## Définition

Une matrice de traçabilité relie le besoin à une exigence vérifiable, à une réalisation proposée et à une observation qui peut la confirmer ou la contredire.

## Développement

Écrire chaque exigence sous une forme permettant de reconnaître sa non-satisfaction. Indiquer son contexte, son responsable, ses dépendances et les exclusions. R-098 associe besoins, exigences et tests notamment pour la continuité des connaissances. Dans le développement documentation d’abord, le contrat précède le travail d’implémentation et garde les conditions de son acceptation lisibles.

Ajouter une ligne pour chaque preuve de vérification : version examinée, scénario, résultat, limite et problème encore ouvert. Une exigence non testée reste visible. Lors d’un changement de besoin, revoir les lignes concernées, les essais et les conséquences pour les composants dépendants. Un résultat positif ne vaut que pour son périmètre. Pour une assistance générative, répartir les sous-travaux à partir des exigences plutôt que laisser chaque production introduire sa propre architecture.

## Application pédagogique

Une équipe fictive souhaite rendre consultable une fiche sans modifier son statut. L’essai compare le statut et la référence avant et après une lecture. Un second scénario tente une modification sans permission. La fiche d’exigence garde ces deux vérifications.

## Limites et contre-exemples

Un test qui confirme seulement un scénario idéal ne démontre pas le fonctionnement général. Prévoir des tests contradictoires et des exceptions; conserver les incertitudes constatées.

## Question de vérification

Comment décider si une réalisation répond à son besoin lorsqu’elle produit une belle interface?

## Ancrages dans les cours V2

- [UCKK-KOA301 — Mémoire institutionnelle et apprentissage réutilisable](../../../cours-v2/KOA/UCKK-KOA301.md) : Leçon 3 — Construire une chaîne de traçabilité.

- [UCKK-AS204 — Développement doc-first avec IA](../../../cours-v2/AS/UCKK-AS204.md) : Leçon 3 — Relier exigences, réalisation et essais.

- [UCKK-AS204 — Développement doc-first avec IA](../../../cours-v2/AS/UCKK-AS204.md) : Leçon 5 — Construire des tests qui peuvent contredire la proposition.

- [UCKK-KOA399 — Projet intégrateur : déployer un mini-écosystème kOA](../../../cours-v2/KOA/UCKK-KOA399.md) : Leçon 6 — Soutenir une réception contradictoire et proportionnée.

## Repères documentaires

Ces références proviennent de la matrice. Les notices ne valent pas lecture intégrale ; les fiches V2 sont des adaptations pédagogiques, pas des preuves indépendantes.

- **R-098 — Matrice de traçabilité des exigences et des tests** — Architecture ou protocole du livre, non manuscrit publié [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-115 — Protocole d’écriture assistée et de validation** — Architecture ou protocole du livre, non manuscrit publié [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-094 — Guide de tests de conformité** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

Correction conservée dans le dossier pédagogique distinct ; ne pas publier automatiquement les corrigés ni les documents de provenance.
