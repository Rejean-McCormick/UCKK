# UCKK — intégration native de la matière francophone des 71 cours V2

Paquet du 29 décembre 2026. Il utilise la véritable instance Moodle locale configurée pour UCKK : fonds 1, archive du tronc commun 1, opérateur 2. Le raccordement précédent a été validé : 71 collections, 347 liaisons, 71 pages d'index.

## Contenu

- 1 136 pages Moodle natives, 16 par cours dans les neuf sections existantes.
- 1 065 pages de matière destinées aux apprenants et 71 pages de réserve pédagogique (corrigés).
- 426 leçons, 213 cas, 710 exercices, 213 activités formatives, 71 évaluations finales et 71 projets provenant des sources V2.
- Les segments source permettent la reconstruction octet par octet des 71 fichiers éditoriaux. Voir AUDIT_MATIERE_FR.md.
- Les pages sont toutes masquées. Ce lot ne publie aucun contenu, ne modifie aucune autorisation, ne crée pas de quiz, de devoir noté ni de paramètre du carnet de notes. Les corrigés restent masqués mais les rôles autorisés à voir les activités masquées peuvent y accéder.
- Les liens relatifs aux documents de schéma dans le dépôt devront être résolus avant la diffusion.

## Exécution

Installer dans docs/production-contenus/cours-v2/integration-matiere. Le lanceur vérifie la racine Moodle et la syntaxe PHP; le pilote contrôle les empreintes source, les reçus, l'hôte, les collections, les pages d'index et les objets préexistants. Ce paquet ne remplace aucun cours ou enregistrement éditorial existant.

Lancement sur la plateforme réelle, en commençant par le premier cours restant (TC101 lors d'une première exécution), puis par groupes de cinq. Chaque groupe est une transaction Moodle distincte; après validation du groupe, les écritures précédentes sont conservées. Si un groupe échoue, le pilote tente son annulation et vérifie les tables suivies. Une reprise exige un nouveau contrôle et le même état canonique par cours complet, sans écraser d'objet préexistant. Ne pas administrer simultanément les cours, archives ou droits concernés.

La décision de l'opérateur permet l'exécution sans sauvegarde; aucune restauration globale n'est garantie après validation. Le journal JSON est un reçu d'opérations, pas une sauvegarde.

Le contenu des pages utilise le format Markdown natif. Les APIs et transactions Moodle ont été rapprochées de la documentation fournie; les exécutables PHP et PowerShell de la machine réelle feront le contrôle syntaxique lors du lancement. Le lot n'a pas été exécuté sur la machine de production depuis l'environnement de préparation.

## Comptes attendus si toute l'intégration aboutit

| Objet | Avant | Après |
|---|---:|---:|
| Pages Moodle | 71 | 1207 |
| Modules de cours | 403 | 1539 |
| Médias | 234 | 234 |
| Sources de médias | 234 | 234 |
| Œuvres externes | 68 | 68 |
| Versions média | 64 | 64 |
| Étiquettes média | 381 | 381 |
| Collections | 71 | 71 |
| Liaisons de collection | 347 | 347 |

Conserver le rapport JSON complet du lancement. Il contient les identifiants et empreintes des pages vérifiées ainsi que les groupes validés.
