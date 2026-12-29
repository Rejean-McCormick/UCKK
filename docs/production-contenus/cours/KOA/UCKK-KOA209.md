# UCKK-KOA209 — Orgo : tâches, cases, responsabilités et exécution gouvernée

> **Statut :** matière pédagogique, version 0.1 proposée, non validée. Cours autonome de première lecture ; atelier de simulation, sans accès à un système en production. Les exemples portent sur des cas fictifs. Les descriptions de kOA se fondent sur les sources localisées ci-dessous et ne certifient aucun déploiement.

## 1. Orientation

Comprendre Orgo comme couche d’exécution : tâches, cases, assignation, escalade, clôture, logs et mémoire opérationnelle.

L’exécution ne se résume pas à la réception d’une décision. Il faut répartir les tâches, accepter ou refuser l’admission du travail, suivre des résultats et conserver une preuve de clôture compréhensible.

**Objectifs du registre :**

- transformer une décision en tâches.
- définir des responsabilités.
- suivre une clôture.
- conserver un historique.

## 2. Concepts

**Signal** : entrée reconnue dans un parcours opérationnel. **Dossier** : regroupement de travail pour un périmètre. **Tâche** : action attribuée, avec un objectif. **Reçu** : trace retournée d’une interaction. **Idempotence** : répétition d’une demande identique sans effet logique supplémentaire. **Réconciliation** : constat de l’état réel après échanges, erreurs et reprises.

## 3. Matière canonique

Le texte suivant est une adaptation pédagogique proposée. Les orientations conceptuelles, décisions et spécifications datées gardent leur statut propre. Consulter leurs versions sources pour les contrats techniques.

### Leçon 1 — Transformer l’intention en travail opérationnel

R-091 présente Orgo comme interface opérationnelle et propriétaire de ses signaux, versions de procédure, dossiers, tâches et opérations d’intégration. L’intention autorisée reçue doit être reliée à des responsabilités, critères et conditions de succès. Le dossier ne réécrit pas la décision civique source. R-087 précise le parcours de transmission envisagé après finalisation par Konnaxion/eThikos. Il faut distinguer ce parcours documenté de la preuve qu’un adaptateur natif est effectivement qualifié.

### Leçon 2 — Réception et réalisation sont deux états

Une interface peut confirmer qu’un travail a été reçu sans certifier qu’il a été exécuté. R-092 distingue l’état opérationnel transactionnel des artefacts de connaissance et autres états propriétaires. R-091 demande une fiabilité par nouvelle tentative, idempotence et réconciliation, avec conflit lorsque la même clé transporte un contenu divergent. Une reprise du message d’origine ne doit pas créer deux dossiers pour une intention identique. Le dossier conserve l’état du travail et le responsable de sa clôture.

### Leçon 3 — Clore par un constat contrôlé

Une tâche achevée selon son exécutant n’est pas forcément une opération réussie du point de vue du propriétaire. Pour clore, préciser la preuve requise, la règle de validation du résultat, les effets réellement observés et les incidents restant ouverts. Si une action externe est demandée, le système receveur garde la propriété de sa transition. Un retour d’impact vers l’état de responsabilité civique ne transfère pas la base opérationnelle à cet acteur. La clôture doit distinguer une réussite, un échec terminal ou une annulation motivée.

### Exemple appliqué (simulation)

Un établissement fictif décide de publier un calendrier. Le dossier comprend « vérifier dates » et « préparer publication ». Un service externe accepte la seconde demande mais ne la réalise pas en raison d’une condition manquante. Le dossier reste ouvert : réception n’est pas succès. Une demande identique reprise doit retrouver la conséquence du premier envoi, sans créer une seconde publication.

## 4. Atelier

Construire deux tâches et un dossier source, avec responsable, échéance indicative et critère terminal. Simuler un rejet, un reçu de réception, une reprise identique et un résultat terminal. Écrire une règle de clôture.

## 5. Traces

Table des demandes et reçus, identifiants fictifs, état du dossier à chaque étape, preuve attendue, conflit injecté et motif de réconciliation.

## 6. Délibération

L’urgence pousse à marquer « terminé » dès que le message est accepté. Quels effets pourraient être invisibilisés et quel état intermédiaire serait plus précis ?

## 7. Livrable

Fiche de dossier, deux fiches de tâche, journal d’interaction et rapport final avec motif de clôture ou non-clôture.

## 8. Révision

Vérifier responsabilité, preuve terminale, reprise sans duplication et séparation entre état de travail, autorisation externe et connaissance produite.

**Évaluation inscrite au registre :**

- Travaux courts : 25 %.
- Analyse appliquée : 25 %.
- Exercice de cartographie ou méthode : 25 %.
- Synthèse finale : 25 %.

Les activités et critères proposés ci-dessus restent à faire valider par l’équipe pédagogique.

## 9. Archive

Archiver la décision source fictive, journal, reçus et le tableau des effets ; dater la référence de l’architecture Orgo utilisée.

### Références reliées à la matrice éditoriale

- **R-091 — Orgo, système opérationnel.** Distinguer dossiers, tâches et états. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Components-Orgo.md`.
- **R-092 — Artefacts d’intégration opérationnelle.** Séparer état de travail et connaissance. Description technique à dater et vérifier avant mise en pratique. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/1-Overview/Artifacts-Operational.md`.
- **R-087 — Décision d’architecture sur la finalisation civique.** Situer l’origine de l’intention autorisée. Décision documentée, à distinguer de son déploiement. Référence : `projets/koa-digital-ecosystem-3f25a9af/documents/docs/2-Technical-Reference/90-reference/adr/adr-0007-konnaxion-ethikos-decision-authority.md`.

### Points ouverts avant publication

Jeu d’exemples de dossier, tâche, escalade et clôture.
Les notices publiques éventuellement citées n’attestent pas d’une traduction intégrale autorisée. Aucun contrat technique ni résultat de test supplémentaire n’est déduit de ces références.
