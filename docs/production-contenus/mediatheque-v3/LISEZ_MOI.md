# UCKK — Médiathèque V3, première production canonique

**29 décembre 2026 — Français — chantier éditorial, non publié.**

Ce paquet complète les 71 cours prioritaires V2 dans un répertoire distinct de production documentaire. La matière est rédigée à partir des dossiers V2 qui eux-mêmes exploitent la matrice et le corpus fournis. Elle ne recrée pas la médiathèque de Moodle : le manifeste actif et les droits doivent être vérifiés avant toute publication.

## Bilan

- 102 fiches RC (24 culture commune, 36 société, 42 architecture) ; 26 922 mots environ de matière nouvelle, questions et réponses incluses, sans compter les projections.

- 347 relations cours–fiche distinctes et 418 ancrages exacts à une leçon/section, couvrant les 71 cours V2 ; 111 références R distinctes et 384 associations fiche–référence.

- 24 fiches spécialisées explicitement rattachées à des socles de méthode (33 liens), afin de distinguer un principe général de ses applications et réduire les redondances.

- 102 questions de vérification et 102 corrigés, séparés. Glossaire de 102 entrées et 12 parcours transversaux avec activités et schémas de consultation.

- Index des 71 schémas V2 existants, sans duplication des fichiers ; 12 nouveaux schémas Mermaid de consultation. Aucun rendu visuel, son, vidéo ni traduction intégrale des sources.

## Ouvrir les contenus

- [Catalogue des fiches](INDEX.md) : point d’entrée principal.

- [Glossaire](GLOSSAIRE.md) : définitions courtes et liens vers leurs fiches.

- [Index par cours](INDEX_PAR_COURS.md) : retrouver les ressources pour une leçon donnée.

- [Parcours transversaux](PARCOURS_TRANSVERSAUX.md) : exercices de liaison entre les trois chantiers.

- [Index documentaire](INDEX_REFERENCES.md) : provenance, statuts et localisateurs de la matrice.

- [Index des schémas](INDEX_VISUELS.md) : retrouver les diagrammes V2.

- [Banque de questions](BANQUE_QUESTIONS.md) et [corrigés](CORRIGES.md) : projets pédagogiques à valider et à diffuser séparément.

- [Catalogue source éditorial](ressources_canoniques.json) et [relations structurées](relations_editoriales.json) : fichiers de travail, pas des formats d’import UCKK ni des contrats Kristal.

## Avant de publier

- Lire l’[audit](AUDIT_MEDIATHEQUE.md) et la [gouvernance éditoriale proposée](GOUVERNANCE_EDITORIALE.md).

- Exécuter le [diagnostic en lecture seule](VERIFIER_MEDIATHEQUE_LOCALE.ps1) pour identifier l’état local du manifeste. Le script ne lit pas la base Moodle, ne consulte pas le réseau et ne modifie pas les fichiers.

- Qualifier et approuver la matière, les droits, les modalités d’évaluation et de diffusion ; ensuite seulement préparer une simulation selon les contrats existants. Les 43 autres cours du registre sont hors périmètre du lot.

L’installation de ce paquet ne modifie ni les cours V1/V2, ni la matrice, ni le registre, ni le code ou la base Moodle. Les données de travail doivent rester séparées des ressources effectivement admises à publication.
