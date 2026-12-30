# UCKK — Référentiel de compétences francophone V1

Livraison du 29 décembre 2026, suite à l'intégration des 74 guides de parcours.

## Référentiel

Un cadre Moodle natif masqué, dans le contexte système, contient 294 nœuds :
- 3 chantiers ;
- 7 voies ;
- 71 conteneurs de cours ;
- 213 compétences terminales (3 par cours).

Chaque compétence comporte une action observable, une description, une preuve
attendue et deux ou trois critères. Les 528 critères s'appuient sur les activités
déjà rédigées. Les conteneurs servent uniquement à classer les compétences ;
ils ne sont pas associés à des règles d'acquisition. Une échelle UCKK dédiée
en français (À consolider, En développement, Maîtrise démontrée) est ajoutée
au catalogue natif des échelles du site. Seul le troisième niveau est acquis.
Cette nouvelle échelle n'est appliquée à aucun élément de note.

## Pages de cours

71 pages masquées « Compétences et preuves » sont créées dans la section canonique
7 (évaluation), avec les critères, preuves, liens vers les trois devoirs et retour
au guide de parcours du cours. Ces liens de navigation sont réels mais ne créent
pas de liens natifs entre compétences et activités.

## Associations différées

L'API Moodle refuse l'ajout d'une compétence d'un cadre masqué à un cours.
Pour préserver la décision de ne rien publier, aucune association de compétence
n'est créée et le cadre ne devient jamais visible, même temporairement.
Le lot contient le plan de 213 associations aux cours et de 213 associations
aux devoirs. Le rapport d'intégration résout les identifiants Moodle réels
des compétences, cours et devoirs ; il conserve le détail des associations
différées hors du dépôt. Une publication autorisée ultérieurement sera nécessaire
avant de matérialiser ces associations par l'API native, sans règle automatique.

## Garanties et limites

Le pilote utilise les API natives Moodle ; les lignes précédentes sont préservées.
Le cadre et les Pages restent masqués. Aucun plan individuel, preuve d'utilisateur,
évaluation, note, inscription, achèvement, rôle ou attribution n'est créé.
Le contrôle de syntaxe PHP est réalisé par le PHP réellement installé avant
exécution. L'écriture se fait dans une transaction, sans sauvegarde si l'opérateur
confirme ce choix. Si les compétences Moodle sont désactivées, le pilote s'arrête
sans les activer globalement. Il ne remplace aucun cadre ni aucune échelle.
