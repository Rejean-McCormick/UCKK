<?php
declare(strict_types=1);
defined('MOODLE_INTERNAL') || die();

// Sous-adaptateur : pages masquées, sans fichier. Le pilote possède la transaction et le verrou.
const UCKK_RPC_PAGE_TITRE = 'Matériel pédagogique V2 — index et ressources';
const UCKK_RPC_PAGE_INTRO = 'Repères éditoriaux de la version française V2. Document de travail non publié.';

function uckk_rpc_page_exige(bool $ok, string $message): void {
    if (!$ok) { throw new \RuntimeException($message); }
}
function uckk_rpc_page_hash(object $record, array $omettre = []): string {
    $a = get_object_vars($record);
    foreach ($omettre as $champ) { unset($a[$champ]); }
    ksort($a);
    return hash('sha256', json_encode($a, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
}
function uckk_rpc_page_sequence(string $sequence): array {
    if ($sequence === '') { return []; }
    $ids = explode(',', $sequence);
    foreach ($ids as $id) {
        uckk_rpc_page_exige(preg_match('/^[1-9][0-9]*$/D', $id) === 1, 'Séquence native invalide.');
    }
    $ids = array_map('intval', $ids);
    uckk_rpc_page_exige(count($ids) === count(array_unique($ids)), 'Séquence native dupliquée.');
    return $ids;
}
function uckk_rpc_page_module(): object {
    global $DB, $CFG;
    foreach (['modules', 'course', 'course_sections', 'course_modules', 'course_format_options', 'page'] as $table) {
        uckk_rpc_page_exige($DB->get_manager()->table_exists(new \xmldb_table($table)), 'Table Moodle manquante : ' . $table);
    }
    $module = $DB->get_record('modules', ['name' => 'page'], '*', MUST_EXIST);
    uckk_rpc_page_exige((int)$module->visible === 1 && is_readable($CFG->dirroot . '/mod/page/lib.php'),
        'Le module natif Page doit être installé et activé.');
    require_once($CFG->dirroot . '/course/modlib.php');
    require_once($CFG->libdir . '/resourcelib.php');
    uckk_rpc_page_exige(function_exists('add_moduleinfo') && defined('RESOURCELIB_DISPLAY_OPEN'),
        'API Moodle de création des modules indisponible.');
    return $module;
}
/** Lecture stricte du cours et de la section 8, option vide = type canonique par défaut. */
function uckk_rpc_page_cible(string $code, int $courseid, string $titre): array {
    global $DB;
    $course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
    uckk_rpc_page_exige((int)$course->id > 1 && (string)$course->idnumber === $code
        && (string)$course->shortname === $code && (string)$course->format === 'uckk',
        'Identité / format du cours non confirmé : ' . $code);
    uckk_rpc_page_exige((string)$course->fullname === $titre, 'Titre natif différent : ' . $code);
    $ctx = \context_course::instance($courseid);
    uckk_rpc_page_exige(has_capability('moodle/course:manageactivities', $ctx) && has_capability('mod/page:addinstance', $ctx),
        'Capacité insuffisante pour ce cours : ' . $code);
    $section = $DB->get_record('course_sections', ['course' => $courseid, 'section' => 8], '*', MUST_EXIST);
    $option = $DB->get_record('course_format_options', [
        'courseid' => $courseid, 'format' => 'uckk', 'sectionid' => (int)$section->id, 'name' => 'uckksectionkind',
    ], '*', IGNORE_MISSING);
    $kind = $option ? (string)$option->value : '';
    uckk_rpc_page_exige(in_array($kind, ['', 'archive'], true), "La section 8 est d'un type inattendu : " . $code);
    uckk_rpc_page_sequence((string)$section->sequence);
    return [$course, $section, $kind];
}
/** HTML échappé, liens natifs autorisés, références R-xxx non rapprochées en texte. */
function uckk_rpc_page_contenu(array $item): string {
    global $DB;
    $code = $item['code'];
    $html = '<h3>' . s($code . ' — ' . $item['titre']) . '</h3>'
        . '<p>Version française V2, repères pour l’équipe pédagogique. Cette page ne donne pas accès à des ressources restreintes au-delà des droits Moodle en vigueur.</p>'
        . '<p>Source éditoriale : <code>' . s($item['fichier']) . '</code><br>Empreinte SHA-256 : <code>' . s($item['sha256']) . '</code>.</p>'
        . '<h4>Ressources canoniques du cours</h4><ul>';
    $seen = [];
    foreach ($item['ressources'] as $r) {
        $rc = (string)($r['code'] ?? '');
        $medid = (int)($r['mediaid'] ?? 0);
        $uuid = (string)($r['uuid_media'] ?? '');
        $empreinte = (string)($r['empreinte_ligne'] ?? '');
        $rtitre = (string)($r['titre'] ?? '');
        uckk_rpc_page_exige(preg_match('/^RC-(TC|SOC|ARC)-[0-9]{3}$/D', $rc) === 1 && $medid > 0
            && preg_match('/^[0-9a-f-]{36}$/D', $uuid) === 1 && preg_match('/^[0-9a-f]{64}$/D', $empreinte) === 1
            && trim($rtitre) !== '' && !isset($seen[$rc]), 'Ressource éditoriale invalide : ' . $code);
        $seen[$rc] = true;
        $media = $DB->get_record('uckkarchive_media', ['id' => $medid], '*', MUST_EXIST);
        uckk_rpc_page_exige((string)$media->uuid === $uuid && (string)$media->title === $rtitre
            && (int)$media->libraryid === 1 && (int)$media->archiveid === 1
            && (string)$media->status === 'draft' && (string)$media->visibility === 'restricted'
            && (string)$media->audiencesuitability === 'staff_only'
            && uckk_rpc_page_hash($media) === $empreinte, 'Ressource native modifiée ou non conforme : ' . $rc);
        $url = new \moodle_url('/mod/uckkarchive/media.php', ['mediaid' => $medid, 'action' => 'view']);
        $html .= '<li><a href="' . $url->out(true) . '">' . s($rc . ' — ' . $rtitre) . '</a>';
        $ancrages = $r['ancrages'] ?? [];
        uckk_rpc_page_exige(is_array($ancrages), 'Ancrages invalides : ' . $rc);
        if ($ancrages !== []) {
            $labels = [];
            foreach ($ancrages as $a) {
                uckk_rpc_page_exige(is_array($a) && isset($a['section'], $a['type'])
                    && is_string($a['section']) && is_string($a['type'])
                    && trim($a['section']) !== '' && $a['type'] === 'approfondissement_editorial', 'Ancrage invalide : ' . $rc);
                $labels[] = $a['section'] . ' (approfondissement éditorial)';
            }
            $html .= '<br>' . s(implode(' ; ', array_values(array_unique($labels))));
        }
        $html .= '</li>';
    }
    $html .= '</ul>';
    $refs = $item['references'] ?? [];
    uckk_rpc_page_exige(is_array($refs), 'Références invalides : ' . $code);
    if ($refs !== []) {
        foreach ($refs as $ref) {
            uckk_rpc_page_exige(is_string($ref) && preg_match('/^R-[0-9]{3}$/D', $ref) === 1,
                'Référence éditoriale invalide : ' . $code);
        }
        $html .= '<h4>Références de la matrice éditoriale</h4>'
            . '<p>Identifiants documentaires à rapprocher séparément : ' . s(implode(', ', array_values(array_unique($refs)))) . '.</p>';
    }
    return $html;
}
/** Reconnaît une page uniquement par marqueur, contenu et état exacts ; refuser les homonymes. */
function uckk_rpc_page_observer(object $course, object $section, object $module, string $idnumber, string $html): array {
    global $DB;
    $matches = array_values($DB->get_records('course_modules', ['idnumber' => $idnumber], 'id ASC'));
    uckk_rpc_page_exige(count($matches) <= 1, 'Marqueur de page dupliqué : ' . $idnumber);
    $homonymes = array_values($DB->get_records_sql(
        "SELECT cm.id AS cmid, p.id, p.name
           FROM {page} p JOIN {course_modules} cm ON cm.instance = p.id AND cm.module = :modid
          WHERE p.course = :courseid AND p.name = :titre",
        ['modid' => (int)$module->id, 'courseid' => (int)$course->id, 'titre' => UCKK_RPC_PAGE_TITRE]));
    uckk_rpc_page_exige(count($homonymes) === count($matches), 'Collision de titre de page : ' . $idnumber);
    if ($matches === []) { return ['etat' => 'a_creer']; }
    $cm = $matches[0];
    uckk_rpc_page_exige((int)$cm->course === (int)$course->id && (int)$cm->section === (int)$section->id
        && (int)$cm->module === (int)$module->id && (int)$cm->visible === 0
        && (int)$cm->visibleoncoursepage === 0 && (int)$cm->completion === 0
        && (int)($cm->deletioninprogress ?? 0) === 0
        && (int)$homonymes[0]->cmid === (int)$cm->id
        && in_array((int)$cm->id, uckk_rpc_page_sequence((string)$section->sequence), true),
        'Le marqueur désigne un module non conforme : ' . $idnumber);
    $page = $DB->get_record('page', ['id' => (int)$cm->instance], '*', MUST_EXIST);
    // Les constantes de format Moodle peuvent être des chaînes, les colonnes des entiers.
    // L'égalité des textes reste stricte, sans normalisation ni écriture de réparation.
    $verifications = [
        'course' => (int)$page->course === (int)$course->id,
        'name' => (string)$page->name === UCKK_RPC_PAGE_TITRE,
        'intro' => (string)$page->intro === UCKK_RPC_PAGE_INTRO,
        'introformat' => (string)$page->introformat === (string)FORMAT_HTML,
        'content' => (string)$page->content === $html,
        'contentformat' => (string)$page->contentformat === (string)FORMAT_HTML,
    ];
    $ecarts = array_keys(array_filter($verifications, static fn(bool $ok): bool => !$ok));
    if ($ecarts !== []) {
        $diagnostic = ['champs' => $ecarts, 'type_constante' => get_debug_type(FORMAT_HTML)];
        foreach (['introformat', 'contentformat'] as $champ) {
            if (in_array($champ, $ecarts, true)) {
                $diagnostic[$champ] = ['lu' => (string)$page->{$champ}, 'attendu' => (string)FORMAT_HTML];
            }
        }
        foreach (['name' => UCKK_RPC_PAGE_TITRE, 'intro' => UCKK_RPC_PAGE_INTRO, 'content' => $html] as $champ => $attendu) {
            if (in_array($champ, $ecarts, true)) {
                $lu = (string)$page->{$champ};
                $diagnostic[$champ] = ['octets_lus' => strlen($lu), 'octets_attendus' => strlen($attendu),
                    'sha256_lu' => hash('sha256', $lu), 'sha256_attendu' => hash('sha256', $attendu)];
            }
        }
        throw new \RuntimeException('Page relue non conforme : ' . $idnumber . ' ; ' .
            json_encode($diagnostic, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    }
    return [
        'etat' => 'deja_integre', 'cmid' => (int)$cm->id, 'instance' => (int)$page->id,
        'empreinte_module' => uckk_rpc_page_hash($cm), 'empreinte_page' => uckk_rpc_page_hash($page),
    ];
}
/** Lecture seule : plan indexé par code. Les collections sont traitées séparément. */
function uckk_rpc_plan_pages(array $catalogueCours, array $coursParCode, array $collectionsParCode = []): array {
    $module = uckk_rpc_page_module();
    $plan = [];
    foreach ($catalogueCours as $item) {
        uckk_rpc_page_exige(is_array($item), 'Définition de cours invalide.');
        $code = (string)($item['code'] ?? '');
        $titre = (string)($item['titre'] ?? '');
        uckk_rpc_page_exige(preg_match('/^UCKK-(TC|EC|GJS|IS|SP|KOA|AS)[0-9]{3}$/D', $code) === 1
            && $titre !== '' && !isset($plan[$code]) && isset($coursParCode[$code])
            && is_array($item['ressources'] ?? null) && $item['ressources'] !== []
            && is_string($item['fichier'] ?? null)
            && preg_match('~^cours-v2/(?:TC|EC|GJS|IS|SP|KOA|AS)/' . preg_quote($code, '~') . '\\.md$~D', $item['fichier']) === 1
            && preg_match('/^[0-9a-f]{64}$/D', (string)($item['sha256'] ?? '')) === 1,
            'Définition de cours non conforme : ' . $code);
        $record = $coursParCode[$code];
        $courseid = is_object($record) ? (int)$record->id : (is_array($record) ? (int)$record['id'] : (int)$record);
        [$course, $section, $kind] = uckk_rpc_page_cible($code, $courseid, $titre);
        $idnumber = 'UCKK-V2-INDEX-' . $code;
        $html = uckk_rpc_page_contenu($item);
        $observ = uckk_rpc_page_observer($course, $section, $module, $idnumber, $html);
        $plan[$code] = [
            'code' => $code, 'titre' => $titre, 'courseid' => $courseid, 'sectionid' => (int)$section->id,
            'sectionkind' => $kind, 'moduleid' => (int)$module->id, 'idnumber' => $idnumber,
            'contenu' => $html, 'empreinte_contenu' => hash('sha256', $html),
            'empreinte_cours' => uckk_rpc_page_hash($course), 'empreinte_section' => uckk_rpc_page_hash($section),
            'sequence' => (string)$section->sequence, 'observation' => $observ,
        ];
    }
    uckk_rpc_page_exige(count($plan) === 71, 'Le lot de pages doit contenir 71 cours distincts.');
    ksort($plan);
    return $plan;
}
/** Application sous transaction du pilote principal. */
function uckk_rpc_creer_pages(array $plan): array {
    global $DB;
    $module = uckk_rpc_page_module();
    $resultat = [];
    foreach ($plan as $code => $p) {
        [$course, $section, $kind] = uckk_rpc_page_cible($code, (int)$p['courseid'], $p['titre']);
        uckk_rpc_page_exige((int)$section->id === (int)$p['sectionid'] && $kind === $p['sectionkind']
            && (int)$module->id === (int)$p['moduleid']
            && uckk_rpc_page_hash($course) === $p['empreinte_cours']
            && uckk_rpc_page_hash($section) === $p['empreinte_section']
            && hash('sha256', $p['contenu']) === $p['empreinte_contenu'],
            'État modifié depuis le plan : ' . $code);
        $obs = uckk_rpc_page_observer($course, $section, $module, $p['idnumber'], $p['contenu']);
        uckk_rpc_page_exige($obs === $p['observation'], 'État de la page modifié depuis le plan : ' . $code);
        if ($obs['etat'] === 'deja_integre') { $resultat[$code] = $obs; continue; }
        $info = (object)[
            'course' => (int)$course->id, 'module' => (int)$module->id,
            'modulename' => 'page', 'add' => 'page', 'section' => 8,
            'visible' => 0, 'visibleoncoursepage' => 0, 'showdescription' => 0,
            'cmidnumber' => $p['idnumber'], 'groupmode' => 0, 'groupingid' => 0,
            'name' => UCKK_RPC_PAGE_TITRE, 'intro' => UCKK_RPC_PAGE_INTRO, 'introformat' => FORMAT_HTML,
            'content' => $p['contenu'], 'contentformat' => FORMAT_HTML,
            'page' => ['text' => $p['contenu'], 'format' => FORMAT_HTML, 'itemid' => 0],
            'display' => RESOURCELIB_DISPLAY_OPEN, 'printheading' => 1, 'printintro' => 0,
            'printlastmodified' => 0, 'popupwidth' => 800, 'popupheight' => 600, 'revision' => 1,
            'completion' => 0, 'completionview' => 0, 'completionexpected' => 0,
            'availabilityconditionsjson' => '{"op":"&","c":[],"showc":[]}',
        ];
        $ajout = add_moduleinfo($info, $course);
        $nouveaucmid = (int)($ajout->coursemodule ?? 0);
        uckk_rpc_page_exige($nouveaucmid > 0, 'API Page sans id de module : ' . $code);
        $sectionApres = $DB->get_record('course_sections', ['id' => (int)$section->id], '*', MUST_EXIST);
        $courseApres = $DB->get_record('course', ['id' => (int)$course->id], '*', MUST_EXIST);
        $seq = uckk_rpc_page_sequence((string)$p['sequence']);
        $seq[] = $nouveaucmid;
        // Cache et champs temporels sont gérés par Moodle, pas par l'adaptateur.
        uckk_rpc_page_exige(uckk_rpc_page_sequence((string)$sectionApres->sequence) === $seq
            && uckk_rpc_page_hash($sectionApres, ['sequence', 'timemodified']) === uckk_rpc_page_hash($section, ['sequence', 'timemodified'])
            && uckk_rpc_page_hash($courseApres, ['cacherev', 'timemodified']) === uckk_rpc_page_hash($course, ['cacherev', 'timemodified']),
            'Modification collatérale du cours/section détectée : ' . $code);
        $lu = uckk_rpc_page_observer($courseApres, $sectionApres, $module, $p['idnumber'], $p['contenu']);
        uckk_rpc_page_exige($lu['etat'] === 'deja_integre' && $lu['cmid'] === $nouveaucmid,
            'Relecture du module Page non conforme : ' . $code);
        $lu['etat'] = 'cree';
        $resultat[$code] = $lu;
    }
    return $resultat;
}
