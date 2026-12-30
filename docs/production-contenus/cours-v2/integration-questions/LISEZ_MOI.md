# Banques de questions francophones UCKK — 29 décembre 2026

Ce lot enrichit directement l'instance Moodle locale réelle utilisée lors de l'intégration précédente. Il ne crée pas de site de test et ne publie rien.

- 71 banques de cours : dix questions chacune, soit 710 exercices.
- Une banque de la médiathèque dans le cours hôte de l'archive (cours 2) : 102 questions.
- Total : 72 banques, 812 questions rédactionnelles, 812 indications de correction.
- Les énoncés et les corrigés proviennent des pages ATELIER et PERSONNEL des cours et de la banque éditoriale de la médiathèque. Les empreintes et les positions des textes sont dans `QUESTIONS_FR.json`.
- Les fichiers `xml/*.xml` sont au format Moodle XML. La catégorie est choisie par l'importateur ; aucun contexte ni catégorie n'est imposé par le XML.
- Les corrigés sont dans les indications de correction (`graderinfo`), et non dans la rétroaction générale destinée à l'apprenant.
- Le point par défaut appartient au format natif de la question ; aucun questionnaire, barème de cours, résultat ni tentative n'est créé.
- Les banques natives `mod_qbank` sont masquées, dans la section générale technique ; accès selon les capacités Moodle existantes, sans changement de rôles ou de droits. Elles ne sont pas des ressources à afficher dans les sections pédagogiques.

## Exécution

Depuis PowerShell 7 : lancer `INTEGRER_QUESTIONS_FR.ps1` avec le reçu de l'intégration des 213 devoirs, l'archive 1, l'opérateur 2, et un nouveau fichier de rapport. Le contrôle est automatique. Le paramètre `-Appliquer -SansSauvegarde` correspond à la décision de l'opérateur de travailler directement sans sauvegarde.

La syntaxe PHP est contrôlée avec le moteur de la véritable plateforme avant son démarrage. Chaque banque est importée avec les API Moodle dans sa propre transaction. En cas d'interruption les banques déjà validées restent acquises ; la relance reconnaît les banques et questions complètes par identifiant stable et contenu, sans les dupliquer. Aucune nouvelle banque n'est adoptée arbitrairement. Les médias, pages, devoirs, remises et notes sont contrôlés en préservation. Les banques ne génèrent pas d'élément de notation propre.

Le rapport final contient les identifiants natifs et empreintes des 812 questions, ainsi que les nombres avant/après. Il n'est pas une sauvegarde de la base.

## Qualification

Les 812 éléments et les 72 fichiers XML ont été rapprochés du corpus, avec validation des textes, des formats, des identifiants et des empreintes. Le PHP et PowerShell ne sont pas exécutables dans l'environnement de préparation ; leur validation syntaxique et l'exécution native sont effectuées localement par le lanceur. Le volume réel final ne sera confirmé qu'après le rapport Moodle.
