# Questionnaires formatifs UCKK — lot francophone

## Périmètre

Le lot assemble les 812 questions déjà vérifiées dans 72 banques natives Moodle.
Il ne crée ni ne modifie de question.

- 71 questionnaires, dix exercices par cours, en section 3.
- Trois questionnaires thématiques dans le cours hôte de la médiathèque (cours 2, section 0) : culture commune (24 questions), société (36), architecture des systèmes (42).
- Total : 74 questionnaires, 812 liaisons fixes vers les entrées de banques existantes, version 1.

Paramètres communs : module masqué, navigation libre, une question rédactionnelle par page, sans limite de temps ni échéance, tentatives non limitées lors d'une éventuelle ouverture ultérieure. Les réponses sont destinées à une correction manuelle. Les indications de correction demeurent dans les questions natives, réservées au correcteur. La revue apprenant des réponses est permise, sans affichage des corrigés ni des notes.

Le point intrinsèque par question permet la correction pédagogique interne. Le maximum du questionnaire dans le carnet de notes est zéro ; Moodle peut initialiser un élément technique de type aucune note. Aucun résultat d'apprenant, tentative, inscription ou publication n'est créé.

## Application

À installer dans le dépôt `docs/production-contenus/cours-v2/integration-questionnaires`.
Exécuter `INTEGRER_QUESTIONNAIRES_FR.ps1` avec le reçu complet de la création des 812 questions, identifiants archive 1 et opérateur 2. Le contrôle précède automatiquement l'application à la vraie plateforme. Le choix sans sauvegarde est explicite.

Chaque questionnaire et ses liaisons sont créés dans une transaction propre. En cas d'interruption, les questionnaires déjà complets sont reconnus par identifiant et relus ; aucune duplication. Les éléments antérieurs (pages, devoirs, banques, questions, médias, remises, notes) sont contrôlés en préservation.

Le corpus a été validé : références exhaustives, uniques, dans l'ordre éditorial d'origine. Les signatures des API de Moodle ont été examinées ; aucun interpréteur PHP ni PowerShell n'est disponible dans l'environnement de préparation, donc le lanceur valide la syntaxe et la plateforme locale confirme l'exécution.
