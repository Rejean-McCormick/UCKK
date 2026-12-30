# UCKK — Guides de parcours francophones

Livraison du 29 décembre 2026. Elle prolonge la matière V2, les 213 devoirs,
les 812 questions rédactionnelles et les 355 questions interactives intégrées.

## Contenu

- 71 pages « Parcours à la carte », une par cours, en section 0 (orientation).
- 3 pages transversales pour les chantiers 01 (10 cours), 02 (27) et 03 (34),
  également en section 0 du cours hôte UCKK-TC101.
- 213 itinéraires au choix : découvrir, approfondir, mettre en pratique.
- Un diagnostic ciblé et une trace observable propres à chaque cours.
- 1 491 liens vers les activités existantes et 71 liens des chantiers vers les guides.
  Les liens sont résolus sur les identifiants Moodle réels, non précalculés.

Les guides proposent un ordre, sans imposer de prérequis, de durée ni de seuil
de réussite. Aucune personnalisation par profil ou décision algorithmique.
Les corrigés réservés au personnel ne figurent pas parmi les liens.

## Intégration

Le lanceur PowerShell 7 utilise le moteur PHP de la configuration Ops existante
et les API natives Moodle. Il exige le reçu des défis interactifs confirmés.
Il vérifie le périmètre, rassemble les identifiants des activités, affiche un
plan, demande la confirmation, crée les pages masquées puis relit les objets.
Il ne crée ni cours, ni évaluation, ni devoir, ni autorisation, ni inscription.

Ce lot ajoute uniquement des Pages masquées, sans reprise des contenus
existants. Une relance reconnaît les pages déjà intégrées, à condition que leur
contenu et leur placement soient identiques. Le choix d'appliquer sans
sauvegarde appartient à l'opérateur ; les écritures sont transactionnelles.
Le contrôle de syntaxe PHP est effectué dans l'environnement Moodle réel avant
l'exécution. La validation finale dépend de cette exécution locale.

Le rapport complet reste hors du dépôt. Une décision distincte sera nécessaire
pour rendre les guides et les activités consultables par les apprenants.
