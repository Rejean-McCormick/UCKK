# RC-ARC-006 — Identité fédérée et autorisation de contexte

**Statut :** proposition éditoriale française à qualifier · **Type :** principe · **Version :** 0.3

## Définition

Une identité fédérée aide à reconnaître un acteur dans plusieurs domaines; une autorisation locale décide des opérations admises dans chacun de ces domaines.

## Développement

La matrice de permissions associe identité ou rôle, objet, opération, contexte, contraintes et durée de validité. La fédération ne crée pas un rôle mondial. UCKK peut reconnaître l’inscription d’un apprenant, Orgo un mandat de travail et Konnaxion une faculté de participer sous leurs règles respectives. Le document R-067 situe cette séparation, sans fournir une table universelle d’équivalences.

Tester les permissions au point qui réalise l’opération. Un bouton masqué prévient certaines erreurs d’usage, mais ne prouve pas que l’action est refusée lorsqu’elle est demandée directement. Une délégation à un agent doit identifier le mandat reçu, les opérations autorisées et les limites temporelles. Une correspondance entre rôles, si elle existe, relève d’une politique explicite.

## Application pédagogique

Un membre fictif possède une identité reconnue par le campus et le service de travail, mais il n’est inscrit que dans un cours. Le campus autorise la lecture de ce cours; le service de travail refuse une demande d’attribution qu’aucun mandat local ne soutient.

## Limites et contre-exemples

La preuve d’identité, l’authenticité d’une requête et le droit d’obtenir son effet sont des vérifications différentes. Une permission historique ne reste pas valide simplement parce que le jeton d’identité est encore reconnu.

## Question de vérification

Un acteur identifié et authentifié peut-il effectuer une opération absente de sa matrice d’autorisation?

## Ancrages dans les cours V2

- [UCKK-KOA103 — Plateformes, rôles, permissions et gouvernance](../../../cours-v2/KOA/UCKK-KOA103.md) : Leçon 1 — La fédération n’est pas une permission.

- [UCKK-KOA305 — Sécurité, auditabilité et non-domination](../../../cours-v2/KOA/UCKK-KOA305.md) : Leçon 1 — Identifier n’est pas autoriser.

- [UCKK-KOA211 — SwarmCraft : coordination distribuée humains-agents-outils](../../../cours-v2/KOA/UCKK-KOA211.md) : Leçon 1 — Découper des tâches sans distribuer l’autorité.

## Repères documentaires

Ces références proviennent de la matrice. Les notices ne valent pas lecture intégrale ; les fiches V2 sont des adaptations pédagogiques, pas des preuves indépendantes.

- **R-067 — Autorisation locale et identité fédérée** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-095 — Exécution gouvernée par SwarmCraft** — Description technique à dater et vérifier avant mise en pratique [Voir l’index documentaire](../../INDEX_REFERENCES.md).

- **R-074 — Capacité d’action et frontières humaines en v6** — Version indiquée ; ne pas la présenter comme déployée actuellement [Voir l’index documentaire](../../INDEX_REFERENCES.md).

Correction conservée dans le dossier pédagogique distinct ; ne pas publier automatiquement les corrigés ni les documents de provenance.
