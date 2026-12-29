# Chantier 02 — Schémas conceptuels V2

**Supports visuels éditables au format Mermaid, propositions pédagogiques à valider.** Ils illustrent les notions des cours, non des procédures institutionnelles ou systèmes déployés. Les descriptions en texte permettent une lecture indépendante du rendu. Aucune ressource de la médiathèque n’est écrasée ni aucun nouvel identifiant d’autorité attribué.

## UCKK-GJS101 — Cartographie du Grand Jeu

```mermaid
flowchart TD
 n1["Question et périmètre"]
 n2["Acteurs et rôles"]
 n3["Règles visibles"]
 n4["Hypothèses de règles implicites"]
 n5["Flux et dépendances"]
 n6["Carte vérifiable"]
 n7["Objections et révision"]
 n1 --> n2
 n1 --> n3
 n2 --> n5
 n3 --> n5
 n4 --> n6
 n5 --> n6
 n6 --> n7
 n7 --> n1
```

**Lecture :** La carte sépare observations et hypothèses ; les objections ouvrent une révision.

## UCKK-GJS102 — Rouages de la société

```mermaid
flowchart TD
 n1["Besoin collectif"]
 n2["Institution et mandat"]
 n3["Règles et ressources"]
 n4["Processus de service"]
 n5["Résultat observable"]
 n6["Effets et limites"]
 n7["Retour sur les rouages"]
 n1 --> n2
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n3
```

**Lecture :** Examiner les fonctions, dépendances et effets plutôt que juger une institution par sa seule activité.

## UCKK-GJS103 — Performance stratégique

```mermaid
flowchart TD
 n1["Situation et finalité"]
 n2["Contraintes légitimes"]
 n3["Capacités mobilisables"]
 n4["Options"]
 n5["Épreuve proportionnée"]
 n6["Résultat et effets"]
 n7["Ajustement"]
 n1 --> n2
 n1 --> n3
 n2 --> n4
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n4
```

**Lecture :** La performance se mesure par résultats autorisés, coûts et limites, non par la domination de personnes.

## UCKK-GJS104 — Enquête inquisitoriale

```mermaid
flowchart TD
 n1["Question vérifiable"]
 n2["Éléments accessibles et datés"]
 n3["Hypothèses concurrentes"]
 n4["Examen contradictoire"]
 n5["Conclusion qualifiée"]
 n6["Instance compétente"]
 n7["Trace et correction"]
 n1 --> n2
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n5 --> n7
 n7 --> n2
```

**Lecture :** L'enquête méthodologique sépare observation, hypothèse, interprétation et transmission ; aucun pouvoir d'intrusion ou de sanction.

## UCKK-GJS105 — Intelligence collective et assemblées

```mermaid
flowchart TD
 n1["Question commune"]
 n2["Contributions situées"]
 n3["Arguments vérifiables"]
 n4["Délibération et objections"]
 n5["Avis ou décision sous mandat"]
 n6["Suivi"]
 n7["Mémoire révisable"]
 n1 --> n2
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n1
```

**Lecture :** Une assemblée qualifie le résultat en distinguant consultation et décision.

## UCKK-GJS106 — Théâtre public et médias vivants

```mermaid
flowchart TD
 n1["Question pédagogique"]
 n2["Fiction et statut des faits"]
 n3["Scène ou média simulé"]
 n4["Participation volontaire"]
 n5["Retour de compréhension"]
 n6["Révision"]
 n7["Diffusion séparément autorisée"]
 n1 --> n2
 n2 --> n3
 n4 --> n3
 n3 --> n5
 n5 --> n6
 n6 --> n7
 n6 --> n2
```

**Lecture :** La médiation vise la compréhension ; participation, captation et diffusion sont distinctes.

## UCKK-GJS107 — Architecture d’opportunités

```mermaid
flowchart TD
 n1["Besoin et objectif"]
 n2["Capacités et obstacles"]
 n3["Ressources disponibles"]
 n4["Règles d'accès"]
 n5["Possibilité effective"]
 n6["Action consentie"]
 n7["Résultat et révision"]
 n1 --> n2
 n2 --> n3
 n2 --> n4
 n3 --> n5
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n2
```

**Lecture :** L'opportunité dépend des capacités, ressources et conditions d'accès, non d'une simple promesse.

## UCKK-GJS108 — Changer les règles

```mermaid
flowchart TD
 n1["Problème observé"]
 n2["Règle actuelle"]
 n3["Hypothèses et effets"]
 n4["Options de réforme"]
 n5["Simulation et consultation"]
 n6["Décision sous mandat"]
 n7["Retour et révision"]
 n1 --> n2
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n3
```

**Lecture :** Comparer plusieurs règles et leurs effets ; soumettre la proposition à l'instance compétente.

## UCKK-SP201 — Pouvoirs diffus : État, médias, réseaux, code et religion

```mermaid
flowchart TD
 n1["Espace de décision"]
 n2["État et mandat"]
 n3["Médias et information"]
 n4["Réseaux et code"]
 n5["Organisations et valeurs"]
 n6["Surfaces d'influence"]
 n7["Recours et contrôle"]
 n1 --> n2
 n1 --> n3
 n1 --> n4
 n1 --> n5
 n2 --> n6
 n3 --> n6
 n4 --> n6
 n5 --> n6
 n6 --> n7
```

**Lecture :** Cartographier les domaines d'influence sans assimiler influence, compétence légitime et intention.

## UCKK-SP202 — SmartVote, EkoH et gouvernance pondérée

```mermaid
flowchart TD
 n1["Question et population consultée"]
 n2["Voix brutes"]
 n3["Critères et pondération explicites"]
 n4["Lecture pondérée"]
 n5["Comparaison et limites"]
 n6["Instance mandatée"]
 n7["Résultat et recours"]
 n1 --> n2
 n1 --> n3
 n2 --> n4
 n3 --> n4
 n2 --> n5
 n4 --> n5
 n5 --> n6
 n6 --> n7
```

**Lecture :** Lectures brute et pondérée restent distinctes ; leur résultat n'est pas par lui-même une décision.

## UCKK-SP203 — Intelligence collective, expertise située et décision légitime

```mermaid
flowchart TD
 n1["Problème délimité"]
 n2["Expertises situées"]
 n3["Preuves et incertitudes"]
 n4["Délibération"]
 n5["Recommandation"]
 n6["Décision habilitée"]
 n7["Retour critique"]
 n1 --> n2
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n1
```

**Lecture :** L'expertise est susceptible d'examen ; l'autorité de décider dépend du mandat.

## UCKK-SP204 — Guerre, gouvernance et diplomatie d’exécution

```mermaid
flowchart TD
 n1["Désaccord et besoins civils"]
 n2["Canaux de dialogue"]
 n3["Mandats et contraintes"]
 n4["Médiation et options pacifiques"]
 n5["Accord ou désaccord qualifié"]
 n6["Protection et suivi civil"]
 n7["Réexamen et mémoire"]
 n1 --> n2
 n1 --> n3
 n2 --> n4
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n2
```

**Lecture :** La gouvernance de la paix examine dialogue, responsabilités civiles, protection et reprise.

## UCKK-SP205 — Institutions politiques et Grand Jeu social

```mermaid
flowchart TD
 n1["Mission publique"]
 n2["Compétence institutionnelle"]
 n3["Règles formelles"]
 n4["Pratiques et acteurs"]
 n5["Décision et exécution"]
 n6["Effets observés"]
 n7["Contre-pouvoirs et révision"]
 n1 --> n2
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n3
```

**Lecture :** Distinguer règle, pratique, résultat et contrôles sans confondre institution et agents.

## UCKK-SP206 — Assemblées, règles et décisions collectives

```mermaid
flowchart TD
 n1["Mandat et ordre du jour"]
 n2["Options et arguments"]
 n3["Participation et objection"]
 n4["Règle de conclusion"]
 n5["Avis ou décision"]
 n6["Actions et responsables"]
 n7["Procès-verbal révisable"]
 n1 --> n2
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n1
```

**Lecture :** Qualifier le résultat selon mandat et règles ; conserver l'objection et le suivi.

## UCKK-SP207 — Réforme des règles du jeu

```mermaid
flowchart TD
 n1["Diagnostic de la règle"]
 n2["Objectifs et critères"]
 n3["Solutions concurrentes"]
 n4["Analyse des risques"]
 n5["Essai réversible"]
 n6["Examen sous mandat"]
 n7["Révision argumentée"]
 n1 --> n2
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n2
```

**Lecture :** La réforme mérite un essai comparable et réversible, non une promesse de résultat.

## UCKK-SP251 — Le Bouffon, le Roi et la critique symbolique du pouvoir

```mermaid
flowchart TD
 n1["Contradiction du pouvoir"]
 n2["Personnages symboliques"]
 n3["Scène et statuts narratifs"]
 n4["Lecture critique plurielle"]
 n5["Délibération"]
 n6["Révision et diffusion autorisée"]
 n1 --> n2
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n2
```

**Lecture :** La critique symbolique ouvre des interprétations concurrentes sans confondre fiction, accusation et preuve.

## UCKK-SP252 — Mobilisation multi-corridor et coopération pratique

```mermaid
flowchart TD
 n1["Objectif commun"]
 n2["Corridor de connaissance"]
 n3["Corridor de coopération"]
 n4["Corridor de ressources et décision"]
 n5["Dépendances et mandats"]
 n6["Actions coordonnées"]
 n7["Retour partagé"]
 n1 --> n2
 n1 --> n3
 n1 --> n4
 n2 --> n5
 n3 --> n5
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n1
```

**Lecture :** Les corridors se soutiennent sans fusionner leurs mandats.

## UCKK-SP253 — Gouvernance des plateformes

```mermaid
flowchart TD
 n1["Conditions d'accès"]
 n2["Règles de classement"]
 n3["Services et coûts"]
 n4["Dépendance et risques"]
 n5["Transparence proportionnée"]
 n6["Recours et alternatives"]
 n7["Contrôle et retour"]
 n1 --> n3
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n4 --> n6
 n5 --> n7
 n6 --> n7
 n7 --> n2
```

**Lecture :** Examiner services, règles, possibilités de sortie et recours.

## UCKK-SP254 — Non-domination, transparence et vie privée

```mermaid
flowchart TD
 n1["Mission et périmètre"]
 n2["Information nécessaire"]
 n3["Information à accès limité"]
 n4["Règles et responsabilités"]
 n5["Trace proportionnée"]
 n6["Contestation et correction"]
 n7["Révision"]
 n1 --> n2
 n1 --> n3
 n2 --> n4
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n4
```

**Lecture :** Non-domination, auditabilité et vie privée demandent des accès justifiés et des voies de contestation.

## UCKK-SP399 — Dossier de passage : réforme du Grand Jeu politique

```mermaid
flowchart TD
 n1["Mécanisme politique"]
 n2["Cartes et règles"]
 n3["Pouvoirs, incitatifs et légitimité"]
 n4["Points de capture à vérifier"]
 n5["Options de réforme et risques"]
 n6["Consultation et contestation"]
 n7["Rapport et carte"]
 n8["Processus, présentation et réponses"]
 n9["Archive et suivi"]
 n1 --> n2
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n6 --> n8
 n7 --> n9
 n8 --> n9
 n9 --> n5
```

**Lecture :** Le dossier articule les douze exigences et cinq livrables du registre ; la réforme demeure une proposition.

## UCKK-EC201 — Société des flux : argent, information et pouvoir

```mermaid
flowchart TD
 n1["Stocks et capacités"]
 n2["Flux monétaires"]
 n3["Tâches et information"]
 n4["Intermédiaires et règles"]
 n5["Coûts complets et effets"]
 n6["Répartition et retour"]
 n7["Révision"]
 n1 --> n2
 n1 --> n3
 n2 --> n4
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n1
```

**Lecture :** Les flux, unités, dépendances et droits d'allocation éclairent la répartition.

## UCKK-EC202 — Capitalisme, extraction et contre-pouvoirs

```mermaid
flowchart TD
 n1["Contributions et actifs"]
 n2["Service et rémunération"]
 n3["Règles d'accès"]
 n4["Dépendance et sortie"]
 n5["Hypothèse d'extraction à vérifier"]
 n6["Contre-pouvoir et commun"]
 n7["Essai et contrôle"]
 n1 --> n2
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n3
```

**Lecture :** Distinguer contribution et contrôle ; examiner alternatives et recours.

## UCKK-EC203 — IA, erreurs, emploi et moyens de production

```mermaid
flowchart TD
 n1["Tâche et critères"]
 n2["Procédé initial"]
 n3["Procédé assisté"]
 n4["Temps, contrôle et reprises"]
 n5["Qualité et dépendances"]
 n6["Allocation de capacité"]
 n7["Retour et correction"]
 n1 --> n2
 n1 --> n3
 n2 --> n4
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n1
```

**Lecture :** Comparer les coûts complets sans assimiler réduction de temps, emploi et partage des gains.

## UCKK-EC251 — Éducation ouverte et légitimité sociale

```mermaid
flowchart TD
 n1["Ressources et accès"]
 n2["Voies d'apprentissage"]
 n3["Production observable"]
 n4["Grille commune"]
 n5["Validation et portée"]
 n6["Repère transférable"]
 n7["Recours et révision"]
 n1 --> n2
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n4
```

**Lecture :** L'accès au savoir, la preuve et la reconnaissance sont distincts ; coûts, critères et limites doivent être explicites.

## UCKK-IS201 — Boucles de rétroaction clinique et apprentissage institutionnel

```mermaid
flowchart TD
 n1["Demande administrative synthétique"]
 n2["Attribution confirmée"]
 n3["Action et événement"]
 n4["Réponse administrative"]
 n5["Résultat confirmé ou contesté"]
 n6["Retour agrégé"]
 n7["Révision du processus"]
 n1 --> n2
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n2
```

**Lecture :** La continuité repose sur responsabilités et résultats administratifs, sans donnée ni conclusion clinique.

## UCKK-IS202 — Éducation ouverte et mobilité sociale

```mermaid
flowchart TD
 n1["Besoin et barrière observée"]
 n2["Modalité accompagnée"]
 n3["Modalité autonome accessible"]
 n4["Même tâche et critères"]
 n5["Preuve et retour"]
 n6["Repère limité"]
 n7["Révision des obstacles"]
 n1 --> n2
 n1 --> n3
 n2 --> n4
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n5 --> n7
 n7 --> n1
```

**Lecture :** Plusieurs voies mènent à la même compétence ; ne promettre aucun titre ou emploi.

## UCKK-IS203 — Agitation institutionnelle et utilité réelle

```mermaid
flowchart TD
 n1["Besoin documenté"]
 n2["Activité et protections"]
 n3["Résultat vérifié"]
 n4["Écarts et charge"]
 n5["Alternative réversible"]
 n6["Comparaison et avis"]
 n7["Décision et mémoire"]
 n1 --> n2
 n2 --> n3
 n3 --> n4
 n4 --> n5
 n5 --> n6
 n6 --> n7
 n7 --> n2
```

**Lecture :** La mesure de l'utilité examine résultats, protections et charges ; une réduction d'activité n'est pas nécessairement un meilleur résultat.
