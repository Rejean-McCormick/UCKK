# Contrats natifs — préparation de l'intégration médiathèque UCKK

**29 décembre 2026 — analyse statique, aucune application.**

Périmètre : fonds UCKK sur Moodle local. Les références historiques et les fiches rédactionnelles V3 sont des lots de **candidats**, non un catalogue publié. Ce document repose sur les sources de `smartdump/UCKK_Code_snapshot.zip` dans le SMARTDUMP fourni et sur le diagnostic local transmis. Il ne démontre ni la version effectivement chargée par Moodle local, ni les capacités du compte qui effectuerait une publication. Les chemins ci-dessous sont relatifs à la racine du dépôt source.

## 1. Décision d'architecture à confirmer

| Ensemble constaté | Signification pour l'intégration |
|---|---|
| 129 références historiques, cohérentes entre les quatre catalogues et le registre | Conserver les identifiants et URL d'origine avec provenance. Ce ne sont pas 129 créations autorisées. 68 FR, 58 autres, 3 langues non renseignées : conserver ces données, mais ne préparer la diffusion initiale qu'en français après validation. |
| 102 fiches RC (24 TC, 36 SOC, 42 ARC) | Textes pédagogiques internes distincts des œuvres externes et des références historiques. Leur identité éditoriale est le code RC et leur empreinte. |
| 64 médias et 64 sources existants, sans URL HTTP lue | Ne pas les modifier ni les supprimer. L'absence d'URL n'exclut pas une identité avec un document local, un identifiant historique ou une source interne. |
| 0 œuvres externes, 0 collections, 0 rattachements de collections | Aucun historique d'objets de ces types n'a été trouvé par le diagnostic. Ce n'est pas un ordre de les créer. |
| 3 fonds actifs, UCKK=1, UCC=2, Math=3, sans pont | Aucun transfert, partage croisé ou rattachement implicite. Vérifier la partition réelle au moment de toute exécution. |

Recommandation : conserver les 129 références externes en tant que notices candidates, éventuellement matérialisées **après validation** sous forme d'œuvres externes liées à des médias de référence (un seul média par identité métier approuvée) ; conserver les 102 RC en tant que documents internes, versionnés. Les œuvres externes ne sont pas des copies des œuvres. Les 71 cours correspondent à des relations éditoriales explicites, pas à des duplications du fichier dans chaque cours. Les collections éventuelles (TC, SOC, ARC) sont une décision de classement et non un substitut aux associations pédagogiques.

Sont exclus : URL inventées pour les RC ; téléchargement, copie ou réhébergement de ressources tierces ; fusion automatique à partir de titres ou URL ; création de faux identifiants Moodle ; remontée automatique de droits ; ouverture automatique aux autres sites.

## 2. Identité et périmètre natifs

- `mod/uckkarchive/db/install.xml` : `uckkarchive_media` et `uckkarchive_media_collection` portent `libraryid`. La source, l'œuvre externe, la version et les étiquettes n'ont pas leur propre `libraryid` : on doit contrôler leur parent média et/ou leur activité archive. L'œuvre externe possède `archiveid, courseid, cmid, contextid` et un média peut la référencer avec `externalworkid`.
- `mod/uckkarchive/classes/local/media_library_scope.php:140` : `resolve_by_slug(string $slug): ?stdClass` interroge le fonds par son nom stable et son statut actif. À utiliser pour résoudre `uckk`, puis vérifier que l'identifiant retourné vaut **1 pour cette installation locale**, non recopier un identifiant universel. Vérifier également le rattachement primaire au site avec `get_site_libraries(string $sitekey): array` (ligne 172). Les contrats de séparation sont documentés dans `mod/uckkarchive/docs/27_media_library_partition_and_bridges.md`.
- Les quatre identifiants `archiveid/courseid/cmid/contextid` ne sont pas interchangeables avec le fonds. Il reste à désigner **l'activité archive hôte** de la médiathèque UCKK, à confirmer sa correspondance avec le cours et le contexte et à vérifier que le compte opérateur est autorisé à y écrire. Aucun choix du « premier cours » / « premier module » / « premier fonds » ne convient.
- `mod/uckkarchive/db/services.php` déclare les services natifs et le service groupé « UCKK archive service » (752–831). Sa déclaration indique `enabled=1, restrictedusers=0, uploadfiles=1, downloadfiles=1` : **cela ne prouve ni disponibilité réseau, ni authentification, ni autorisation effective**, et ne justifie pas de créer un jeton. Préférer l'interface Moodle et les services existants sur une instance isolée. Toute opération directe via une classe de domaine suppose une autorisation explicite dans le contexte et une transaction maîtrisée par l'appelant.

## 3. Notices externes : contrat réel, limites à traiter

### Œuvre externe (notice bibliographique)

Service `mod_uckkarchive_add_external_work`, classe `mod/uckkarchive/classes/external/add_external_work.php:123–271` :

```text
execute(int $cmid, string $title, string $worktype='other',
 string $creator='', string $publisher='', int $publicationyear=0,
 string $sourceurl='', string $identifier='', string $identifiertype='',
 string $citation='', string $subtitle='', string $language='',
 string $description='', string $rightsstatus='unknown',
 string $rightsstatement='', string $licensekey='', string $sourcenote='',
 string $teachingnote='', string $culturalprotocolnote='',
 string $visibility='course', string $status='draft',
 string $audiencesuitability='guided', array $metadata=[]): array
```

Le service résout l'activité depuis `cmid`, impose la connexion, valide le contexte et exige `mod/uckkarchive:manageexternalworks`. Il exige un titre et au moins un créateur, éditeur ou URL ; ainsi qu'une citation, URL ou identifiant. Il appelle en transaction `mod_uckkarchive\local\external_work::create($data, ?int $userid=null): stdClass` (classe `classes/local/external_work.php:265`), renvoie l'identité de la notice.

Types attestés dans `external_work.php:46–73` : `film, book, article, podcast, website, external_video, external_image, public_archive_item, third_party_pdf, other`. Exemple de correspondance à valider : YouTube → `external_video` ; article → `article` ; site technique → `website` selon la notice réelle ; audio → `podcast` uniquement si c'est réellement un balado (sinon `other`). Conserver le type d'origine indépendamment.

Droits possibles (91–109) : `unknown, third_party_copyright, licensed_external, public_domain, open_license, fair_use_reference, restricted_reference`. Ne pas déduire une licence des métadonnées non validées ou d'une adresse accessible. Un simple lien peut être documentaliste sans transfert de fichier. Statut de départ `draft`, droits `unknown` pour les inconnus ; la visibilité devra être contrôlée, `restricted` si appropriée et testée sur un environnement isolé. Une notice n'a pas de fonds natif propre : son confinement repose sur l'activité archive et le média associé.

### Média de référence (objet visible dans la médiathèque)

Service `mod_uckkarchive_add_media`, `classes/external/add_media.php:107–216` :

```text
execute(int $cmid, string $title, string $description='',
 string $mediatype='other', string $sourcetype='submitted_to_uckk',
 string $sourceownership='unknown_source', string $visibility='course',
 string $status='draft', string $audiencesuitability='guided',
 int $draftitemid=0, int $collectionid=0, array $metadata=[],
 string $libraryslug=media_library_scope::LIBRARY_UCKK): array
```

Le service exige `addmedia`, valide le fonds actif par `libraryslug`, et demande en plus `managelibraries` au contexte système pour un fonds non-UCKK. `mediatype='external_reference'` existe (classe `classes/local/media.php:153`), et les valeurs `external_reference_only` / `external_reference` sont définies respectivement pour type et propriété source dans `classes/local/media_source.php:51–99`.

**Important :** le contrat de création distant ne contient ni `sourceurl`, ni `externalworkid`, ni `rightsstatus`, ni UUID fourni. Le service `mod_uckkarchive_update_media` (classe `classes/external/update_media.php:147–151`) propose notamment description, statut, visibilité, licence, droits, langue et métadonnées, mais pas ces deux premiers champs. Les ranger en métadonnées uniquement ne crée pas de liaison native. De plus `sourceownership` est transmis par le service mais n'est pas un champ de la table déclarée du média : ne pas compter sur sa persistance comme décision de propriété.

Chemin de domaine observé : `mod_uckkarchive\local\media::create($data, ?int $userid=null): stdClass` (262), `update(int $id,$data,?int $userid=null): stdClass` (322), génère/réutilise un UUID, normalise les champs et les filtre selon la table. Le contrôleur natif `mod/uckkarchive/media.php:640–672,972–985` transmet réellement `sourceurl` et `externalworkid` dans le dossier de création/mise à jour. Il ne passe pas `libraryid` au formulaire de création ; la classe de domaine résout alors le fonds UCKK par compatibilité. Pour un éventuel adaptateur additif, fournir le fonds résolu explicitement, les quatre identifiants de rattachement vérifiés, l'URL historique et l'ID de l'œuvre créée/validée. Confirmer sur une notice témoin l'affichage du lien et de l'œuvre dans les interfaces natives.

Une éventuelle source distincte utilise `mod_uckkarchive\local\media_source::create($data): stdClass` (classe `classes/local/media_source.php:209`) avec au minimum `contextid` requis, `mediaid`, rattachements de cours/activité, `sourceurl`, type et citation contrôlés, et droits conformes aux colonnes réelles. **Incohérence statique à résoudre avant import** : `prepare_record` (448–488) initialise notamment `ownership` et `externalworkid`, absents de la table source de cet `install.xml`. Le code expose même `get_for_external_work` (307) interrogeant ce dernier champ. Le contrat ne peut pas garantir ces données persistées. Si une source native est requise, tester les champs réellement installés et vérifier la lecture après écriture. Ne pas contourner ce problème avec du SQL brut. La liaison native principale attestée est `uckkarchive_media.externalworkid`.

## 4. Fiches RC : document interne versionné, aucun lien externe factice

La File API de Moodle est déjà encapsulée par `mod/uckkarchive/classes/local/media_file.php`.

| Contrat | Référence et comportement |
|---|---|
| `create_file_from_string(context\|int $context, string $filearea, int $itemid, string $filename, string $content, string $filepath='/', ?int $userid=null): stored_file` | 275–300. Crée le fichier via File API. L'appelant contrôle les permissions. |
| `create_file_from_pathname(context\|int $context, string $filearea, int $itemid, string $filename, string $sourcepath, string $filepath='/', ?int $userid=null): stored_file` | 319–348. Vérifie le chemin lisible et appelle la File API. |
| `save_draft_area_files(int $draftitemid, context\|int $context, string $filearea, int $itemid, array $options=[]): void` | 233–256. Transfère la zone de brouillon Moodle vers la zone autorisée via `file_save_draft_area_files`. |
| `get_file_url(stored_file $file, bool $forcedownload=false): moodle_url` | 458–469. Produit une URL `pluginfile`, non une URL publique sans autorisation. |

Zones natives : `media_original, media_preview, media_thumbnail, media_derivative, media_caption, media_transcript, media_attachment`. Options par défaut (688–696) : `media_thumbnail` images ; `media_caption` sous-titres ; `media_transcript` **.txt, .md, .pdf, .doc, .docx, .odt** ; autres zones `*`. Le gestionnaire de fichiers du formulaire principal (`classes/form/media_form.php:472–481`) et celui des versions (`classes/form/media_version_form.php:377–392`) sont également ouverts aux types `*` par défaut, dans les limites Moodle de taille, stockage, MIME et sécurité.

**Conclusion testable :** stocker un fichier interne Markdown ou PDF est possible en principe dans la zone originale d'un média document (`document` ou `pdf`), et en obtenir une URL Moodle contrôlée. Un HTML peut également être accepté comme fichier avec `*`, mais aucun contrat de rendu Markdown/HTML natif automatique n'est démontré : ne pas assimiler stockage et présentation dans la page. Ne pas injecter du HTML exécutable non assaini ; le PDF dérivé est une piste si l'on veut une lecture mise en forme. Conserver les fichiers `.md` comme sources éditoriales originales ; ne pas inventer des fichiers PDF ou HTML avant validation.

Le service `mod_uckkarchive_add_media` contient un chemin de brouillon conditionnel qui invoquerait `media::save_draft_files` (205–208), méthode absente de cette classe dans le snapshot. Le contrôleur `media.php` récupère `get_data()`, crée/modifie la notice et redirige, sans appel identifié à File API pour `mediafiles` dans cette action. **Ne pas utiliser ces chemins comme preuve qu'un fichier RC a été importé.**

Service versionné dédié `mod_uckkarchive_add_media_version`, classe `classes/external/add_media_version.php:129–249` :

```text
execute(int $cmid, int $mediaid=0, string $mediauuid='',
 int $draftitemid=0, string $filearea=self::DEFAULT_FILEAREA,
 string $label='', string $summary='', string $status=self::DEFAULT_STATUS,
 string $visibility='', string $audiencesuitability='', int $sourceversionid=0,
 bool $makecurrent=true, string $metadatajson='{}', array $metadata=[]): array
```

Exige `versionmedia` et appelle la politique de version si la méthode existe. Il résout le média dans cette archive, crée une version et transfère effectivement les brouillons dans la zone choisie, en utilisant l'ID de version comme `itemid`, puis relit les métadonnées du premier fichier. La version peut être mise courante. Classes de domaine : `media_version::create_initial(stdClass $media, ?stored_file $file=null, array $data=[]): stdClass` (231), une seule fois pour un média sans version ; `media_version::create(stdClass $media,array $data=[],?stored_file $file=null): stdClass` (255), crée une version avec métadonnées et met à jour le pointeur courant si demandé. Le service externe n'a pas de paramètre d'empreinte d'entrée ; vérifier le fichier téléchargé après stockage, en complément de l'empreinte SHA-256 éditoriale. Une nouvelle version doit rester traçable à l'ancienne, et non écraser son fichier.

Divergence statique : la classe de domaine initialise `fileitemid, summary, mediatype, audiencesuitability, sourceversionid` que l'`install.xml` de la table version n'énumère pas. Ne présumer de leur persistance ; contrôler schéma réel, chemin de fichier, nom, taille, MIME et contenu par l'API et l'interface. Attention aussi au choix de `makecurrent` : il affecte la version antérieure et le statut du média ; réservé aux créations/versions d'objets explicitement validés, jamais aux 64 objets inconnus.

### Autorisations de lecture des fichiers, point bloquant avant diffusion

`mod/uckkarchive/lib.php:400–463` (`uckkarchive_pluginfile`) exige contexte de module, connexion Moodle, contrôle d'accès à l'élément et autorisation de télécharger. Le fichier est servi par `send_stored_file`, sans rendu Markdown spécifique dans ce chemin. Les zones d'aperçu/vignette/caption/transcription acceptent `viewmedia` ou `downloadmedia` ; les autres zones média demandent `downloadmedia` (937–950). Aucune promesse de lecture anonyme.

Risque statique à couvrir impérativement par un test : `uckkarchive_can_view_filearea_item` (835–928) parcourt les tables média puis version par leur ID numérique et archive correspondante ; il ne montre pas dans ce chemin une vérification complète du média parent, du fonds, ni du statut de brouillon. Un ID de version peut coïncider avec un ID média. La présence de `draft`, `private`, `restricted` ou `searchable=0` n'est pas une preuve d'inaccessibilité par URL directe. Ne pas déposer de document confidentiel ni lancer le lot dans une base active tant que les tests de visibilité et de collision de propriétaire ne sont pas concluants ou que le défaut n'a pas été traité.

## 5. Classement, associations et étiquettes

### Étiquettes

Service `mod_uckkarchive_tag_media`, `classes/external/tag_media.php:99–155,184–204,438–447` :

```text
execute(int $cmid, int $mediaid, array $tags, bool $upsert=true): array
```

Chaque étiquette comporte `tagkey`, `label`, `tagtype`, `source`, `weight` et métadonnées optionnelles selon le schéma de paramètres ; 100 maximum par appel. Types annoncés : `topic, format, course_use, language, region, pedagogical_theme, source_category, review_state` ; sources `human, imported, system, ai_suggested`. Exige notamment `editmedia` et droits renforcés pour contenus restreints/culturels. Le service vérifie la correspondance média-activité. Les clés normalisées ne sont pas les libellés lisibles. Tester persistance des champs et doublons ; `upsert` peut modifier une étiquette existante, donc ne viser que les nouveaux objets validés. Les codes cours peuvent être des étiquettes de recherche, mais ce n'est pas une inscription native de la fiche dans un cours.

### Collections

Services `mod_uckkarchive_add_media_collection` et `mod_uckkarchive_add_media_to_collection` dans `classes/external/add_media_collection.php` et `add_media_to_collection.php:94–160`.

```text
add_media_collection::execute(int $cmid, string $title, string $description='',
 string $purpose='', string $visibility='course', string $status='draft',
 array $metadata=[], string $libraryslug=media_library_scope::LIBRARY_UCKK): array
add_media_to_collection::execute(int $cmid,int $collectionid,int $mediaid,
 int $sortorder=-1,array $metadata=[]): array
```

`managemediacollections` et contrôles d'activité pour les services, avec `viewmedia` pour rattacher un média ; `managelibraries` si fonds non-UCKK. Domaine : `media_collection::create($data,int $userid): stdClass` (96), `media_collection::add_media(int $collectionid,int $mediaid,int $userid,?int $sortorder=null,$metadata=null): stdClass` (231). Ce dernier vérifie l'existence des deux objets, mais pas explicitement l'égalité des fonds et peut mettre à jour un rattachement préexistant. Le service d'association vérifie la même archive et l'accès aux objets ; pas de preuve suffisante d'une interdiction croisée de collections pour une archive partagée. Imposer explicitement égalité `libraryid=1` pour les deux, aucun pont. Ne pas passer `collectionid` à `add_media` pour esquiver ces contrôles. La table de membres a une relation avec les médias, pas une relation avec les cours.

### Relations d'archive et cours

Service `mod_uckkarchive_add_media_relation`, `classes/external/add_media_relation.php:111` :

```text
execute(int $cmid,string $fromtype,int $fromid,string $totype,int $toid,
 string $relationtype,int $sortorder=0,string $metadatajson='{}'): array
```

Domaines autorisés documentés dans `classes/local/media_relation.php:39–102` : média, version média, élément archive, preuve, kristal, collection, membre de collection, marqueur de contenu, œuvre externe. Exemple native : `references_external_work` (99), en complément éventuel de `media.externalworkid`. Le service vérifie les objets de l'archive et exige les capacités correspondantes, dont `manageexternalworks`, `managemediacollections`, `manageadvisories`, `editmedia` selon les objets. Aucun type « course » dans cette relation. Ne pas entrer un numéro de cours dans `fromid` ou `toid` sous un faux type.

Le dépôt contient les contrats spécialisés UCC et Math :
- `local/uckk/atlas/ucc_mediatheque_course_links.json` et `ucc_mediatheque_reference_registry.json` ; `local/uckk/classes/local/atlas/ucc_mediatheque_registry.php:25,58,76,126,145` lit le registre et les liens explicitement par identifiant de cours.
- `local/uckk/atlas/math_mediatheque_course_links.json` et `math_mediatheque_reference_registry.json`.

Ce sont des pistes de modèle pour la couche pédagogique, pas des autorisations d'y ranger les cours UCKK. L'équivalent UCKK générique n'est pas établi par cette inspection. Le `courseid` présent dans le média est le cours hôte de l'activité archive, non un lien plusieurs cours vers un média. **Une association pédagogique native aux 71 cours doit être identifiée ou conçue et validée** (p. ex. registre UCKK séparé consommé explicitement par ses interfaces, ou ressource de cours Moodle faisant référence au média via un contrat d'accès vérifié). En attendant : conserver le graphe éditorial des codes cours/RC dans le dépôt et hors de la base. Ne pas détourner les tables spécifiques UCC/Math, ni simuler des associations par simple tag.

## 6. Anciennes voies d'importation à ne pas réutiliser aveuglément

- `tools/Import-UckkPlayExternalRefs.ps1` : import ancien fondé sur des hypothèses de champs et d'identifiants de son époque ; écritures directes et absence de sélection explicite du fonds moderne dans ce chemin. Non démontré compatible avec la séparation actuelle.
- `tools/uckk-ops/import/import_uckkarchive_media.php` : pipeline antérieur de médias/fichiers locaux (notamment documents). La présence de fonctionnalités File API ne signifie pas contrat compatible pour références, notices, droits ou fonds. Le choix automatique de l'archive n'est pas acceptable ici.
- Le catalogue configuré dans la console Ops (`content/mediatheque/mediatheque.catalog.json`) est absent localement et n'est pas suivi dans le Git inspecté selon le retour utilisateur. Les catalogues historiques trouvés (`data/play_inventory/`) sont vérifiés mais ne remplacent pas implicitement le contrat moderne attendu par l'Ops.

Le chemin moderne est **possible par composition des services natifs et classes de domaine**, pas un appel d'import ancien prêt à appliquer. Prévoir un adaptateur versionné séparé après correction/validation des écarts indiqués. Celui-ci devra appeler les politiques et services natifs, journaliser, refuser toute ambiguïté et garantir l'atomicité. Aucune exécution de ces voies n'a été tentée dans ce travail.

## 7. Plan d'acceptation avant toute application additive

1. Reproduire sur un clone local isolé avec base et Moodledata sauvegardés, vérifier versions du dépôt et du plugin, schéma réellement installé, contexte de module et capacités du compte opérateur (ajout, édition, versions, gestion des œuvres, collections, étiquettes, lecture et téléchargement). Ne pas activer des droits supplémentaires automatiquement.
2. Relever les 64 objets sans afficher ni transmettre leur contenu sensible : fonds, archive, activité, identifiants de provenance, fichier éventuellement présent, version courante et empreinte lorsque disponible. Comparer avec les clés historiques et clés RC ; arrêter sur les collisions et décisions manquantes. Ne toucher à aucune entrée existante à ce stade.
3. Dans l'instance isolée, vérifier sur une notice externe francophone explicitement approuvée : droits, identité historique, source URL, création/lien natif de l'œuvre et du média, provenance, vue de médiathèque. Tester les valeurs réellement persistées plutôt que les seuls codes de retour.
4. Sur une RC de test explicitement approuvée : créer un média interne de type document, déposer le Markdown versionné dans la File API par le chemin de version, retrouver le fichier et sa SHA-256, tester version courante, MIME, téléchargement. Éprouver aussi le PDF si on choisit ce rendu, sans considérer un HTML ou Markdown comme rendu en ligne automatiquement.
5. Tester séparément : utilisateur autorisé, lecteur de cours, utilisateur UCC, utilisateur Math, utilisateur sans droits, utilisateur non connecté ; recherche, listes, fiches, URL `pluginfile` directe et collision d'identifiants média/version. Aucun contenu interdit ne doit être révélé, y compris hors du catalogue courant. Vérifier les trois fonds et l'absence de ponts.
6. Éprouver une collection UCKK et une association cours uniquement si le contrat retenu est explicitement approuvé, tracer le code cours, l'UUID et le fonds du média. Vérifier la navigation et le contrôle d'accès dans le cours réel.
7. Rejouer le même test sur le clone : aucune deuxième notice, aucun média en double, aucune modification non planifiée, aucune étiquette mutée. Simuler une erreur intermédiaire : pas de notice, source, version, fichier logique ou rattachement orphelins. Contrôler le delta des comptes **par fonds** avant/après ; la base globale ne suffit pas.
8. Après validation humaine des candidats/droits/langues, préparer un véritable plan d'import additif (liste exacte des objets, parentés, actions et empreintes ; arrêt sur tout changement de l'instantané). Une autre autorisation sera nécessaire pour exécuter ce plan, même sur Moodle local, puis une décision distincte pour la mise à disposition.

**Restent non démontrés :** identité des 64 médias actuels ; activité archive hôte ; schéma/patches réellement exécutés ; décisions sur les droits et langues ; visibilité sécurisée des fichiers/version ; consommateur de relations UCKK par cours ; contrat d'idempotence du futur adaptateur. Cette analyse indique les contrats à éprouver, ne certifie pas leur comportement sur la base locale.
