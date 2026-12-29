<?php
// Rapprochement local en lecture seule. Aucun appel de publication.
// Le rapport ne contient pas de titres, URL, descriptions ni personnes.
define('CLI_SCRIPT', true);
class UckkDiagException extends RuntimeException {}

function uckkdiag_rapport(array $r, int $code = 0): void {
    echo json_encode($r, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES |
        JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR), PHP_EOL;
    exit($code);
}
function uckkdiag_lire_json(string $path): array {
    if (!is_readable($path)) {
        throw new UckkDiagException('Fichier absent');
    }
    $d = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($d)) {
        throw new UckkDiagException('Objet JSON requis');
    }
    return $d;
}
function uckkdiag_ordonner($v) {
    if (is_array($v)) {
        if (!array_is_list($v)) {
            ksort($v, SORT_STRING);
        }
        foreach ($v as $k => $item) {
            $v[$k] = uckkdiag_ordonner($item);
        }
    }
    return $v;
}
function uckkdiag_url_http($url): bool {
    if (!is_string($url)) {
        return false;
    }
    $p = parse_url(trim($url));
    return is_array($p) && !empty($p['host']) &&
        in_array(strtolower($p['scheme'] ?? ''), ['http', 'https'], true) &&
        !isset($p['user']) && !isset($p['pass']);
}
// Même identifiant vidéo YouTube = indice seulement, pas fusion autorisée.
function uckkdiag_video_youtube(string $url): ?string {
    if (!uckkdiag_url_http($url)) {
        return null;
    }
    $p = parse_url($url);
    $host = strtolower($p['host']);
    $path = $p['path'] ?? '';
    $id = null;
    if ($host === 'youtu.be' && preg_match('~^/([A-Za-z0-9_-]{11})/?$~D', $path, $m)) {
        $id = $m[1];
    } elseif (in_array($host, ['youtube.com','www.youtube.com','m.youtube.com'], true)) {
        if ($path === '/watch') {
            parse_str($p['query'] ?? '', $q);
            $id = $q['v'] ?? null;
        } elseif (preg_match('~^/(?:shorts|embed|live)/([A-Za-z0-9_-]{11})/?$~D', $path, $m)) {
            $id = $m[1];
        }
    }
    return is_string($id) && preg_match('~^[A-Za-z0-9_-]{11}$~D', $id) ? $id : null;
}
function uckkdiag_liste_ids(array $set): array {
    $ids = array_map('intval', array_keys($set));
    sort($ids, SORT_NUMERIC);
    return $ids;
}
function uckkdiag_regrouper(array &$map, string $cle, int $id): void {
    $map[$cle][$id] = true;
}
function uckkdiag_libelle_site($value): string {
    return in_array($value, ['uckk','ucc','math'], true) ? $value : 'autre';
}
function uckkdiag_enum($v, array $allowed): ?string {
    if ($v === null) {
        return null;
    }
    return in_array($v, $allowed, true) ? $v : 'autre';
}
function uckkdiag_statut($v): ?string {
    return uckkdiag_enum($v, ['active','draft','archived','deleted','inactive','retired','withdrawn','disabled','pending']);
}
function uckkdiag_champs_lisibles($DB, string $table, array $obligatoires, array $optionnels): string {
    $cols = $DB->get_columns($table);
    foreach ($obligatoires as $name) {
        if (!array_key_exists($name, $cols)) {
            throw new UckkDiagException('Schema incompatible');
        }
    }
    return implode(',', array_merge($obligatoires,
        array_values(array_filter($optionnels, fn($c) => array_key_exists($c, $cols)))));
}
function uckkdiag_compte_table($DB, string $table): ?int {
    if (!$DB->get_manager()->table_exists(new xmldb_table($table))) {
        return null;
    }
    return (int)$DB->count_records($table);
}

$r = [
    'mode' => 'Rapprochement local en lecture seule',
    'succes' => false,
    'phase' => 'Inventaire',
    'avertissements' => [],
    'decision' => 'Aucune application. Examiner le rapprochement et les droits.'
];
try {
    if ($argc !== 3) {
        throw new UckkDiagException('Parametres requis');
    }
    $root = $argv[1];
    $inventory = $argv[2];
    $snapshots = [
        'inventory.youtube.catalog.json' => 'b5fd1c3a479f976ded3e5146c71c7b86aaa5978c334d9b72fd05fce5fc6b300c',
        'inventory.articles.catalog.json' => 'c7ffd5ca4537fb5eefb801783529c444986009b59fa38e321a4f451ed177afe1',
        'inventory.audio.catalog.json' => 'ebb19e7873461de28a244a12f80582618b9c9abfc7aa24aa4d15a5897536df14',
        'inventory.code-tech.catalog.json' => 'f9f2d86dcbe9cf84fd3ad33ffb3a945adc596141b7a9ead942c2a3f69a6b2909',
        'uckk_play_reference_registry.json' => '5d4af4fb618ccd02ee2f683fbfdf93e96c79c854f8010329c3b8c1982fb2d7bc'
    ];
    $catalogs = [];
    $sources = [];
    $ids = [];
    $urls = [];
    foreach ($snapshots as $name => $oldhash) {
        $path = $inventory . DIRECTORY_SEPARATOR . $name;
        $d = uckkdiag_lire_json($path);
        $hash = hash_file('sha256', $path);
        $isregistry = $name === 'uckk_play_reference_registry.json';
        $items = $d[$isregistry ? 'references' : 'items'] ?? null;
        if (!is_array($items) || !array_is_list($items)) {
            throw new UckkDiagException('Enveloppe inconnue');
        }
        $sources[] = [
            'fichier' => $name, 'entrees' => count($items),
            'sha256' => $hash, 'instantane_identique' => $hash === $oldhash
        ];
        if ($isregistry) {
            $registry = $items;
            continue;
        }
        foreach ($items as $item) {
            if (!is_array($item) || !is_string($item['id'] ?? null) ||
                !preg_match('~^[A-Za-z0-9_.:-]{1,160}$~D', $item['id']) || !is_string($item['title'] ?? null) ||
                trim($item['title']) === '' || !uckkdiag_url_http($item['url'] ?? null)) {
                throw new UckkDiagException('Entree historique invalide');
            }
            $id = $item['id'];
            $url = trim($item['url']);
            if (isset($ids[$id]) || isset($urls[$url])) {
                throw new UckkDiagException('Doublon historique');
            }
            $ids[$id] = $name;
            $urls[$url] = true;
            $catalogs[$id] = $item;
        }
    }
    $r['inventaire'] = ['fichiers' => $sources, 'total_catalogues' => count($catalogs),
        'total_registre' => count($registry), 'coherent' => false];
    $seen = [];
    $history = [];
    $langues = ['fr' => 0, 'autre' => 0, 'non_renseignee' => 0];
    foreach ($registry as $item) {
        if (!is_array($item) || !is_string($item['id'] ?? null)) {
            throw new UckkDiagException('Registre non conforme');
        }
        $id = $item['id'];
        if (isset($seen[$id]) || !isset($catalogs[$id]) ||
            ($item['_source_catalog'] ?? null) !== $ids[$id]) {
            throw new UckkDiagException('Registre et catalogues non concordants');
        }
        $seen[$id] = true;
        unset($item['_source_catalog']);
        if (uckkdiag_ordonner($item) !== uckkdiag_ordonner($catalogs[$id])) {
            throw new UckkDiagException('Metadonnees historiques divergentes');
        }
        $history[$id] = trim($item['url']);
        $langue = $item['language'] ?? null;
        if (!is_string($langue) || $langue === '') {
            $langues['non_renseignee']++;
        } elseif (preg_match('/^fr(?:[-_]|$)/i', $langue)) {
            $langues['fr']++;
        } else {
            $langues['autre']++;
        }
    }
    if (count($history) !== count($catalogs) || count($history) === 0) {
        throw new UckkDiagException('Registre incomplet');
    }
    $r['inventaire']['coherent'] = true;
    $r['inventaire']['langues'] = $langues;
    if (count($history) !== 129 || in_array(false, array_column($sources, 'instantane_identique'), true)) {
        $r['avertissements'][] = 'Inventaire courant différent de l’instantané fourni ; la comparaison utilise les fichiers locaux cohérents, sans présumer leur exhaustivité.';
    }

    $r['phase'] = 'Lecture Moodle locale';
    $config = $root . DIRECTORY_SEPARATOR . 'config.php';
    if (!is_readable($config)) {
        throw new UckkDiagException('Configuration Moodle absente');
    }
    require_once($config);
    global $DB;
    $mt = 'uckkarchive_media';
    $st = 'uckkarchive_media_source';
    $mf = uckkdiag_champs_lisibles($DB, $mt, ['id','sourceurl'],
        ['libraryid','archiveid','externalworkid','status','visibility',
         'audiencesuitability','searchable','restricted','culturalprotocol']);
    $sf = uckkdiag_champs_lisibles($DB, $st, ['id','mediaid','sourceurl'], []);
    $medias = $DB->get_records($mt, [], 'id ASC', $mf);
    $mediaSources = $DB->get_records($st, [], 'id ASC', $sf);
    $r['moodle'] = ['comptes' => []];
    foreach (['uckkarchive_media','uckkarchive_media_source','uckkarchive_external_work',
        'uckkarchive_media_tag','uckkarchive_media_collection','uckkarchive_media_collection_item',
        'uckkarchive_library','uckkarchive_library_site','uckkarchive_library_bridge'] as $table) {
        $r['moodle']['comptes'][$table] = uckkdiag_compte_table($DB, $table);
    }
    $r['moodle']['champs_media_lus'] = explode(',', $mf);
    $r['moodle']['champs_source_lus'] = explode(',', $sf);
    $r['moodle']['fonds'] = [];
    if ($r['moodle']['comptes']['uckkarchive_library'] !== null) {
        $f = uckkdiag_champs_lisibles($DB, 'uckkarchive_library', ['id','slug'], ['status']);
        foreach ($DB->get_records('uckkarchive_library', [], 'id ASC', $f) as $item) {
            $r['moodle']['fonds'][] = [
                'id' => (int)$item->id,
                'fonds_connu' => uckkdiag_libelle_site($item->slug),
                'statut' => uckkdiag_statut($item->status ?? null)
            ];
        }
    }
    $r['moodle']['rattachements_sites'] = [];
    if ($r['moodle']['comptes']['uckkarchive_library_site'] !== null) {
        $f = uckkdiag_champs_lisibles($DB, 'uckkarchive_library_site',
            ['id','libraryid','sitekey','role','status'], []);
        foreach ($DB->get_records('uckkarchive_library_site', [], 'id ASC', $f) as $item) {
            $r['moodle']['rattachements_sites'][] = [
                'site' => uckkdiag_libelle_site($item->sitekey),
                'fonds_id' => (int)$item->libraryid,
                'role' => uckkdiag_enum($item->role, ['primary','shared']),
                'statut' => uckkdiag_statut($item->status)
            ];
        }
    }
    if (!in_array('libraryid', explode(',', $mf), true)) {
        $r['avertissements'][] = 'Colonne de fonds absente : aucune attribution à UCKK ne peut être déduite.';
    }

    $r['phase'] = 'Comparaison des adresses';
    $mediaById = [];
    $addressSets = [];
    $contexts = [];
    $invalidMedia = 0;
    $invalidSource = 0;
    $orphanSources = [];
    $parFonds = [];
    foreach ($medias as $m) {
        $mid = (int)$m->id;
        $mediaById[$mid] = $m;
        $addressSets[$mid] = [];
        $u = trim((string)($m->sourceurl ?? ''));
        if (uckkdiag_url_http($u)) {
            $addressSets[$mid][$u] = true;
        } elseif ($u !== '') {
            $invalidMedia++;
        }
        $fid = isset($m->libraryid) ? (int)$m->libraryid : null;
        $key = $fid === null ? 'non_renseigne' : 'fonds_' . $fid;
        if (!isset($parFonds[$key])) {
            $parFonds[$key] = [
                'fonds_id' => $fid, 'medias' => 0, 'exactes' => 0, 'variantes_seulement' => 0,
                'hors_rapprochement' => 0, 'sans_url_http' => 0
            ];
        }
        $parFonds[$key]['medias']++;
        $contexts[$mid] = [
            'id' => $mid, 'fonds_id' => $fid,
            'archive_id' => isset($m->archiveid) ? (int)$m->archiveid : null,
            'oeuvre_externe_id' => isset($m->externalworkid) ? (int)$m->externalworkid : null,
            'statut' => uckkdiag_statut($m->status ?? null),
            'visibilite' => uckkdiag_enum($m->visibility ?? null, ['public','private','course','restricted','hidden','unlisted']),
            'public_filtre_de_base' => null
        ];
        // Indice de qualification, pas décision de la politique publique.
        if (isset($m->status, $m->visibility, $m->audiencesuitability,
            $m->searchable, $m->restricted, $m->culturalprotocol)) {
            $contexts[$mid]['public_filtre_de_base'] =
                $m->status === 'active' && $m->visibility === 'public' &&
                $m->audiencesuitability === 'general' &&
                (int)$m->searchable === 1 && (int)$m->restricted === 0 &&
                (int)$m->culturalprotocol === 0;
        }
    }
    foreach ($mediaSources as $s) {
        $mid = (int)$s->mediaid;
        if (!isset($mediaById[$mid])) {
            $orphanSources[] = (int)$s->id;
            continue;
        }
        $u = trim((string)($s->sourceurl ?? ''));
        if (uckkdiag_url_http($u)) {
            $addressSets[$mid][$u] = true;
        } elseif ($u !== '') {
            $invalidSource++;
        }
    }
    $exactIndex = [];
    $ytIndex = [];
    $sansUrl = [];
    foreach ($addressSets as $mid => $set) {
        if (!$set) {
            $sansUrl[$mid] = true;
        }
        foreach (array_keys($set) as $url) {
            uckkdiag_regrouper($exactIndex, $url, $mid);
            $vid = uckkdiag_video_youtube($url);
            if ($vid !== null) {
                uckkdiag_regrouper($ytIndex, $vid, $mid);
            }
        }
    }

    $exacts = [];
    $variantes = [];
    $nonRetrouves = [];
    $ambigus = [];
    $exactMedia = [];
    $variantMedia = [];
    $historyPerMedia = [];
    foreach ($history as $hid => $url) {
        $a = $exactIndex[$url] ?? [];
        $vid = uckkdiag_video_youtube($url);
        $b = $vid !== null ? ($ytIndex[$vid] ?? []) : [];
        // Les variantes n'incluent pas le même média déjà trouvé exactement.
        $b = array_diff_key($b, $a);
        if ($a) {
            $exacts[$hid] = uckkdiag_liste_ids($a);
            $exactMedia += $a;
        }
        if ($b) {
            $variantes[$hid] = uckkdiag_liste_ids($b);
            $variantMedia += $b;
        }
        if (!$a && !$b) {
            $nonRetrouves[] = $hid;
        }
        $candidates = $a + $b;
        if (count($candidates) > 1) {
            $ambigus[] = $hid;
        }
        foreach ($candidates as $mid => $_) {
            $historyPerMedia[$mid][$hid] = true;
        }
    }
    $variantOnly = array_diff_key($variantMedia, $exactMedia);
    $hors = [];
    foreach ($addressSets as $mid => $set) {
        $fid = $contexts[$mid]['fonds_id'];
        $key = $fid === null ? 'non_renseigne' : 'fonds_' . $fid;
        if (isset($exactMedia[$mid])) {
            $parFonds[$key]['exactes']++;
        } elseif (isset($variantOnly[$mid])) {
            $parFonds[$key]['variantes_seulement']++;
        } elseif (isset($sansUrl[$mid])) {
            $parFonds[$key]['sans_url_http']++;
        } else {
            $parFonds[$key]['hors_rapprochement']++;
            $hors[$mid] = true;
        }
    }
    $multis = [];
    foreach ($historyPerMedia as $mid => $hh) {
        if (count($hh) > 1) {
            $multis[$mid] = array_keys($hh);
        }
    }
    $r['moodle']['medias_par_fonds'] = array_values($parFonds);
    $r['moodle']['sources_orphelines_ids'] = $orphanSources;
    $r['moodle']['adresses_non_http'] = ['medias' => $invalidMedia, 'sources' => $invalidSource];
    $r['rapprochement'] = [
        'historique_total' => count($history),
        'historique_avec_url_exacte' => count($exacts),
        'historique_variantes_youtube_seulement' => count(array_diff_key($variantes, $exacts)),
        'historique_non_retrouve_par_ce_test' => count($nonRetrouves),
        'historique_ambigu' => count($ambigus),
        'medias_avec_url_exacte' => count($exactMedia),
        'medias_variantes_seulement' => count($variantOnly),
        'medias_hors_rapprochement_avec_url_http' => count($hors),
        'medias_sans_url_http' => count($sansUrl),
        'groupes_url_exacte_sur_plusieurs_medias' => count(array_filter($exactIndex, fn($s) => count($s) > 1)),
        'medias_associes_a_plusieurs_references_historiques' => count($multis)
    ];
    $r['details'] = [
        'historiques_et_medias_exacts' => (object)$exacts,
        'historiques_et_medias_variantes_youtube' => (object)$variantes,
        'historiques_non_retrouves' => $nonRetrouves,
        'historiques_ambigus' => $ambigus,
        'medias_hors_rapprochement_ids' => uckkdiag_liste_ids($hors),
        'medias_sans_url_http_ids' => uckkdiag_liste_ids($sansUrl),
        'medias_multireferences' => (object)$multis,
        'contextes_medias' => array_values($contexts)
    ];
    if (count($medias) !== $r['moodle']['comptes'][$mt] ||
        count($mediaSources) !== $r['moodle']['comptes'][$st]) {
        $r['avertissements'][] = 'Les comptes ont changé pendant la lecture : refaire un diagnostic avant toute décision.';
    }
    $r['avertissements'][] = 'Adresse identique ne signifie pas identité métier, mêmes droits, ni fonds de destination autorisé. Une variante YouTube reste un indice. Ne supprimer ni importer automatiquement les éléments non rapprochés.';
    $r['avertissements'][] = 'Les comptes Moodle sont globaux ; le filtre de base n’est pas le service public ni une décision d’accès. Les ponts entre fonds ne sont pas résolus par ce diagnostic.';
    $r['phase'] = 'Terminé';
    $r['succes'] = true;
    uckkdiag_rapport($r);
} catch (Throwable $e) {
    // Ne jamais recopier un message d'erreur Moodle susceptible de contenir
    // des valeurs de configuration, du SQL ou des données privées.
    $r['avertissements'][] = 'Rapprochement arrêté : vérifier les fichiers ou le schéma local à la phase indiquée.';
    $r['type_erreur'] = get_class($e);
    if ($e instanceof UckkDiagException) {
        $r['controle_arrete'] = $e->getMessage();
    }
    uckkdiag_rapport($r, 2);
}
