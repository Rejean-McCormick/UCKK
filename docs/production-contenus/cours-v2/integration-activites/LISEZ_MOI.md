# UCKK — intégration des remises natives francophones

29 décembre 2026. Prolonge les 1 136 pages de matière et les 71 raccordements pédagogiques dont l'intégration a réussi sur le Moodle réel local.

## Contenu additif

213 devoirs natifs Moodle (module Devoir), trois par cours dans les sections canoniques déjà présentes.

| Section | Activité | Nombre |
|---|---|---:|
| 3 — Atelier | Remise de l'atelier, des dix exercices et des trois évaluations formatives | 71 |
| 6 — Livrable | Remise du projet d'application | 71 |
| 7 — Évaluation | Remise de l'évaluation finale | 71 |

Le corpus réemploie les consignes des 710 exercices, 213 évaluations formatives, 71 projets et 71 évaluations finales. Les descriptions sont reliées aux empreintes des pages effectivement présentes. Les corrections et indications réservées restent dans le corpus éditorial local et les pages de réserve déjà intégrées ; elles ne sont pas dans l'introduction publique des nouveaux devoirs. Aucun QCM n'est inventé à partir des questions ouvertes. Le barème éditorial d'origine est conservé lorsque présent, sans le transformer en notation native.

Chaque remise accepte du texte en ligne et des fichiers (jusqu’à cinq selon les limites du site, taille héritée). Rétroactions par commentaires. Pas de date arbitraire, pas de notification ni d'achèvement forcé. Les devoirs sont masqués et sans note native (grade=0). Moodle peut créer des éléments de carnet de type sans note et leurs indicateurs techniques, mais aucun poids officiel, note ou catégorie préexistants n'est réécrit. Les activités pourront être configurées et publiées dans un chantier distinct.

## Exécution

Le paquet s'installe sous docs/production-contenus/cours-v2/integration-activites. Le lanceur exige le rapport complet de matière déjà créé dans Downloads (pas une sauvegarde). Le pilote revalide les reçus antérieurs, les 1 136 pages, les 71 cours, les 71 collections, les 347 liaisons et le fonds UCKK. Il vérifie la présence des greffons Moodle requis et le caractère transactionnel des tables suivies. Il crée uniquement les devoirs prévus par l'API native. Le premier cours est traité dans sa propre transaction réelle, puis les autres par groupes de cinq. Chaque groupe est contrôlé avant sa validation. Les groupes déjà validés restent intégrés ; une reprise exige un nouveau contrôle et des cours entièrement intégrés ou entièrement absents du lot. Ne pas administrer en parallèle les cours, le fonds ou les droits.

Conformément à la décision de l'opérateur, exécution sans sauvegarde : aucune restauration globale après validation n'est garantie. Aucun élargissement des accès ni publication dans ce lot.

Le nombre de pages attendu reste 1207 ; le total course_modules passe de 1539 à 1752. Les comptes des médias, des sources, des collections et des liaisons restent identiques. Les comptes d'éléments de note sans note et des paramètres de greffon sont mesurés réellement, non supposés.

La syntaxe PHP et PowerShell sera contrôlée sur l'installation réelle ; l'adaptateur mod_assign n'a pas encore été exécuté ici. Le rapport inclut un diagnostic en lecture seule des composants de banque de questions pour une prochaine étape.

## Correctif — rétroaction textuelle sans note

Le lancement précédent a été annulé dès le premier devoir et le retour à l'état initial des tables surveillées a été confirmé. Le module Devoir peut créer un élément de carnet de type texte (GRADE_TYPE_TEXT) lorsque la note du devoir est zéro mais que la rétroaction est activée. Le contrôleur accepte désormais exactement les types natifs NONE ou TEXT avec note du devoir à zéro, numéro d'élément zéro et aucune ligne de note. Les éléments numériques et les échelles sont toujours refusés. Les pondérations et notes antérieures restent surveillées. L'affichage PowerShell du nombre d'objets issus d'un résultat vide est également corrigé. Les 213 consignes et le pilote des transactions n'ont pas changé.

## Reprise après le groupe 5

Le rapport du lancement du 29 décembre à 15 h 12 confirme 48 devoirs dans 16 cours (groupes 1 à 4), 1 207 pages et 1 587 modules. Le groupe 5 a été annulé intégralement sur les tables surveillées. Les devoirs précédents sont reconnus avant toute création. Les cinq prochains cours sont traités individuellement, puis les autres par groupes de cinq.

Le nouveau contrôle relit les éléments de carnet après toutes les créations du groupe, et distingue les éléments de rétroaction des devoirs des totaux structurels de cours et de catégories. Moodle peut initialiser un total de cours ou de catégorie absent. Seul un total lié à une catégorie réellement identifiée, absent avant création, sans note individuelle ni formule ou échelle, dont aucun poids précédent n'a changé, est admis. Si un carnet était entièrement vide, une unique nouvelle catégorie racine native et son total peuvent être reconnus. Aucun autre ajout de carnet n'est autorisé. Les anciennes données, notes et pondérations préexistantes restent protégées. Toute autre divergence bloque la transaction et le rapport fournit les IDs attendus, observés, manquants et inattendus, avec les métadonnées techniques du carnet.

Ce diagnostic correspond à une hypothèse étayée par l'API native Moodle ; le rapport précédent ne permet pas de déterminer la nature exacte des lignes surnuméraires. La relance sur la plateforme réelle confirmera leur nature. Aucune écriture directe dans les tables n'a été ajoutée.
