# UCKK — Intégration massive des ressources francophones

**29 décembre 2026 — instance réelle locale, deuxième lot, intégration additive.**

Ce lot prolonge la première transaction effectivement validée sur le Moodle local UCKK (médias 66 et 67, œuvre externe 1). Il ne crée ni instance de test, ni nouveau fonds, ni nouvelle activité archive. L'hôte confirmé est l'Archive du tronc commun, archive 1, cours 2, module 3, contexte 35, fonds UCKK 1. La source de développement demeure `C:\mycode\UCKK\uckk-moodle`.

## Périmètre

| Ensemble | Candidats du nouveau lot |
|---|---:|
| Références historiques explicitement marquées fr (hors référence témoin) | 67 |
| Fiches pédagogiques RC (hors RC-TC-006 déjà créée) | 101 |
| Total des nouveaux médias | 168 |
| Sources associées | 168 |
| Œuvres externes associées | 67 |

Les 61 références historiques non marquées fr sont conservées dans l'inventaire de préparation, hors intégration de ce lot. Une langue historique est une métadonnée déclarée, pas la certification du contenu de la ressource. Les titres propres, adresses et identifiants d'origine sont préservés, y compris lorsqu'un titre historique contient des mots dans une autre langue. Aucun contenu pédagogique anglais nouveau n'est produit.

Pour les 101 fiches, le texte de la définition jusqu'à la question de vérification est projeté dans la description native du média. Les ancrages pédagogiques restent des métadonnées de relations éditoriales. Les répertoires et fichiers d'origine restent dans la source V3. Aucun corrigé, document original tiers, fichier de version, illustration ou média audiovisuel n'est importé. Les notices historiques sont de simples références aux adresses fournies, sans lecteur ni téléchargement. Les catégories natives d'œuvres externes sont adaptées au type historique sans inférer de droit de diffusion.

## Deltas attendus

| Ensemble | Avant | Après |
|---|---:|---:|
| Médias | 66 | 234 |
| Sources | 66 | 234 |
| Œuvres externes | 1 | 68 |
| Versions média | 64 | 64 |
| Étiquettes média | 381 | 381 |
| Collections | 0 | 0 |
| Rattachements de collections | 0 | 0 |
| Fonds | 3 | 3 |
| Ponts entre fonds | 0 | 0 |

Les 170 nouveaux médias francophones au total, y compris les deux notices témoins, sont créés dans l'état `draft`, `restricted`, `staff_only`, avec indexation et publication désactivées. La qualification des droits et des langues réelles demeure distincte.

## Exécution

Le lanceur effectue un contrôle préalable et l'opération réelle après confirmation interactive. Le mode `-Appliquer -SansSauvegarde` respecte la décision de l'opérateur ; il conserve un reçu d'exécution hors dépôt, n'affirme pas la présence d'une sauvegarde et ne déclenche aucune restauration globale. En mode normal, les exigences de sauvegarde du précédent lanceur sont conservées.

Ne pas exécuter d'autre opération d'administration, d'importation ou de modification concurrente pendant le lot : le verrou propre au lot ne bloque pas tous les éditeurs Moodle. Le programme doit éviter les doublons, refuser les changements de périmètre, employer les classes natives qui ont fonctionné pour les premiers objets, et comparer les empreintes des lignes préexistantes avant validation. Si une collision est signalée, ne pas la contourner par une écriture SQL ni relancer en boucle. Conserver le rapport.

Le rapport de contrôle est signé et comparé au rapport d'application. Les UUID déterministes permettent de reconnaître un lot déjà complet et conforme. L'intégration n'écrase pas une fiche modifiée ni ne répare silencieusement un lot partiel. Un retrait éventuel après validation se fait séparément, via les mécanismes natifs et en préservant les fichiers existants. Sans sauvegarde, une transaction ne fournit pas une garantie de restauration après validation ou incident de stockage.

## Limites et vérification

Le chemin natif d'intégration des deux premiers éléments a réussi sur l'instance réelle ; le lot élargi est un nouvel adaptateur qui ne dispose pas encore d'un résultat d'exécution réelle. Vérifications statiques des sources et intégrité du paquet uniquement dans l'environnement de rédaction. Le lanceur valide la syntaxe PHP avec l'interpréteur réellement installé avant traitement.

Le problème structurel préexistant de résolution des identifiants media/version dans le contrôle des fichiers reste à traiter : le lot ne dépose pas de fichier. Il ne change pas la visibilité des cours, ne crée pas de liens Moodle dans les cours et n'active pas l'affichage public. Ces chantiers nécessitent une intégration spécifique et la validation des accès. Aucun serveur distant n'est contacté.
