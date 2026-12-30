<?php
declare(strict_types=1);
defined('MOODLE_INTERNAL') || die();

// Sous-adaptateur de matière V2. Le pilote détient le verrou et la transaction.
// Aucune modification SQL directe; la création passe par l'API module Moodle.
// Tous les modules créés restent cachés, y compris les corrigés.
const UCKK_MATIERE_SECTION_KINDS = ['orientation','concepts','canon','atelier','preuves','deliberation','livrable','evaluation','archive'];
const UCKK_MATIERE_INTRO_APPRENANT = 'Matière pédagogique V2 en français. Document de travail non publié.';
const UCKK_MATIERE_INTRO_PERSONNEL = 'Réserve pédagogique V2 en français — corrigés et indications de correction. Document de travail non publié.';

function uckk_matiere_exige(bool $ok, string $motif): void {
    if (!$ok) { throw new \RuntimeException($motif); }
}
function uckk_matiere_hash_record(object $record, array $omettre = []): string {
    $a = get_object_vars($record);
    foreach ($omettre as $k) { unset($a[$k]); }
    ksort($a);
    return hash('sha256', json_encode($a, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
}
function uckk_matiere_hash_records(array $records): array {
    $map = [];
    foreach ($records as $o) {
        $id = (int)$o->id;
        uckk_matiere_exige($id > 0 && !isset($map[$id]), 'Identifiant natif incohérent.');
        $map[$id] = uckk_matiere_hash_record($o);
    }
    ksort($map, SORT_NUMERIC);
    return $map;
}
function uckk_matiere_sequence(string $s): array {
    if ($s === '') { return []; }
    $parts = explode(',', $s);
    foreach ($parts as $part) {
        uckk_matiere_exige(preg_match('/^[1-9][0-9]*$/D', $part) === 1, 'Séquence native invalide.');
    }
    $ids = array_map('intval', $parts);
    uckk_matiere_exige(count($ids) === count(array_unique($ids)), 'Séquence native dupliquée.');
    return $ids;
}
function uckk_matiere_module_page(): object {
    global $DB, $CFG;
    foreach (['modules','course','course_sections','course_modules','course_format_options','page'] as $t) {
        uckk_matiere_exige($DB->get_manager()->table_exists(new \xmldb_table($t)), 'Table Moodle manquante : ' . $t);
    }
    $module = $DB->get_record('modules', ['name'=>'page'], '*', MUST_EXIST);
    uckk_matiere_exige((int)$module->visible === 1 && is_readable($CFG->dirroot . '/mod/page/lib.php'),
        'Le module natif Page doit être installé et activé.');
    require_once($CFG->dirroot . '/course/modlib.php');
    require_once($CFG->libdir . '/resourcelib.php');
    uckk_matiere_exige(function_exists('add_moduleinfo') && defined('RESOURCELIB_DISPLAY_OPEN')
        && defined('FORMAT_HTML') && defined('FORMAT_MARKDOWN'), 'API Moodle de création ou formats indisponibles.');
    return $module;
}
function uckk_matiere_identite(string $code, int $courseid, string $titre): object {
    global $DB;
    $course = $DB->get_record('course', ['id'=>$courseid], '*', MUST_EXIST);
    uckk_matiere_exige((int)$course->id > 1 && (string)$course->idnumber === $code
        && (string)$course->shortname === $code && (string)$course->format === 'uckk'
        && (string)$course->fullname === $titre, 'Identité, titre ou format du cours différent : ' . $code);
    $ctx = \context_course::instance($courseid);
    uckk_matiere_exige(has_capability('moodle/course:manageactivities', $ctx)
        && has_capability('mod/page:addinstance', $ctx) && has_capability('moodle/course:activityvisibility', $ctx),
        'Capacité insuffisante pour gérer et cacher les activités : ' . $code);
    return $course;
}
function uckk_matiere_intro(string $usage): string {
    uckk_matiere_exige(in_array($usage, ['apprenant','personnel'], true), 'Usage de la Page inconnu.');
    return $usage === 'personnel' ? UCKK_MATIERE_INTRO_PERSONNEL : UCKK_MATIERE_INTRO_APPRENANT;
}
/** Etat sémantique du cours, des options, de toutes les sections et des activités/pages. */
function uckk_matiere_etat(string $code, int $courseid, string $titre): array {
    global $DB;
    $course = uckk_matiere_identite($code, $courseid, $titre);
    $opts = $DB->get_records('course_format_options', ['courseid'=>$courseid], 'id ASC');
    $kinds = [];
    foreach ($opts as $opt) {
        if ((string)$opt->format !== 'uckk' || (string)$opt->name !== 'uckksectionkind') { continue; }
        $sid = (int)$opt->sectionid;
        uckk_matiere_exige(!isset($kinds[$sid]), 'Type de section UCKK dupliqué : ' . $code);
        $kinds[$sid] = (string)$opt->value;
    }
    $sections = [];
    $vus = [];
    $records = $DB->get_records('course_sections', ['course'=>$courseid], 'section ASC, id ASC');
    foreach ($records as $s) {
        $n = (int)$s->section;
        $sid = (int)$s->id;
        uckk_matiere_exige($n >= 0 && $sid > 0 && !isset($sections[$n]), 'Section Moodle dupliquée ou invalide : ' . $code);
        $kind = $kinds[$sid] ?? '';
        if ($n <= 8) {
            uckk_matiere_exige(in_array($kind, ['', UCKK_MATIERE_SECTION_KINDS[$n]], true),
                'Type de la section canonique ' . $n . ' inattendu : ' . $code);
        }
        $seq = uckk_matiere_sequence((string)$s->sequence);
        foreach ($seq as $mid) {
            uckk_matiere_exige(!isset($vus[$mid]), 'Module référencé dans plusieurs sections : ' . $code);
            $vus[$mid] = true;
        }
        $sections[$n] = ['sectionid'=>$sid, 'sectionkind'=>$kind,
            'empreinte_section'=>uckk_matiere_hash_record($s, ['sequence','timemodified']), 'sequence'=>$seq];
    }
    foreach (range(0,8) as $n) {
        uckk_matiere_exige(isset($sections[$n]), 'Section canonique absente : ' . $code . '/' . $n);
    }
    ksort($sections, SORT_NUMERIC);
    return [
        'empreinte_cours'=>uckk_matiere_hash_record($course, ['cacherev','timemodified']),
        'options'=>uckk_matiere_hash_records($opts),
        'sections'=>$sections,
        'modules'=>uckk_matiere_hash_records($DB->get_records('course_modules', ['course'=>$courseid], 'id ASC')),
        'pages'=>uckk_matiere_hash_records($DB->get_records('page', ['course'=>$courseid], 'id ASC')),
    ];
}
/** Contrôles de schéma et d'intégrité de la projection éditoriale. */
function uckk_matiere_normaliser_page(string $code, array $p): array {
    $id = $p['idnumber'] ?? null;
    $nom = $p['titre'] ?? null;
    $n = $p['section'] ?? null;
    $usage = $p['usage'] ?? null;
    $txt = $p['contenu'] ?? null;
    $sha = $p['sha256'] ?? null;
    uckk_matiere_exige(is_string($id) && strlen($id) <= 100
        && preg_match('~^UCKK-V2-MAT-' . preg_quote($code, '~') . '-[A-Z0-9-]+$~D', $id) === 1,
        'Marqueur éditorial invalide : ' . $code);
    uckk_matiere_exige(is_string($nom) && trim($nom) !== '' && preg_match('//u', $nom) === 1
        && \core_text::strlen($nom) <= 255 && !str_contains($nom, "\x00")
        && is_int($n) && $n >= 0 && $n <= 8
        && is_string($usage) && in_array($usage, ['apprenant','personnel'], true)
        && ($usage !== 'personnel' || $n === 7)
        && ($p['format'] ?? null) === 'markdown', 'Titre, section, usage ou format invalide : ' . $id);
    uckk_matiere_exige(is_string($txt) && trim($txt) !== '' && strlen($txt) <= 2097152
        && preg_match('//u', $txt) === 1 && !str_contains($txt, "\x00")
        && is_string($sha) && preg_match('/^[0-9a-f]{64}$/D', $sha) === 1
        && hash('sha256', $txt) === $sha, 'Contenu ou empreinte éditoriale invalide : ' . $id);
    return ['idnumber'=>$id,'titre'=>$nom,'section'=>$n,'contenu'=>$txt,
        'format'=>'markdown','usage'=>$usage,'sha256'=>$sha];
}
/** Refuse homonymes, marqueurs dupliqués, orphelins, dérives de placements et d'intégrité. */
function uckk_matiere_observer(int $courseid, int $sectionid, int $moduleid, array $p, array $seq): array {
    global $DB;
    $id = $p['idnumber'];
    $matches = array_values($DB->get_records('course_modules', ['idnumber'=>$id], 'id ASC'));
    $homonymes = array_values($DB->get_records('page', ['course'=>$courseid, 'name'=>$p['titre']], 'id ASC'));
    uckk_matiere_exige(count($matches) <= 1 && count($homonymes) <= 1
        && count($homonymes) === count($matches), 'Collision Moodle de titre ou de marqueur : ' . $id);
    if (!$matches) { return ['etat'=>'a_creer']; }
    $cm = $matches[0];
    $page = $homonymes[0];
    uckk_matiere_exige((string)$cm->idnumber === $id && (int)$cm->course === $courseid
        && (int)$cm->section === $sectionid && (int)$cm->module === $moduleid
        && (int)$cm->instance === (int)$page->id && (int)$page->course === $courseid
        && (int)$cm->visible === 0 && (int)$cm->visibleoncoursepage === 0
        && (int)$cm->completion === 0 && (int)$cm->showdescription === 0
        && (int)($cm->deletioninprogress ?? 0) === 0
        && in_array((int)$cm->id, $seq, true), 'Module natif non conforme (identité, placement ou masquage) : ' . $id);
    $intro = uckk_matiere_intro($p['usage']);
    // FORMAT_HTML et FORMAT_MARKDOWN peuvent être déclarés comme des chaînes.
    // Moodle relit les colonnes numériques comme entiers ou chaînes selon le pilote.
    $checks = [
        'name' => (string)$page->name === $p['titre'],
        'intro' => (string)$page->intro === $intro,
        'introformat' => (string)$page->introformat === (string)FORMAT_HTML,
        'content' => (string)$page->content === $p['contenu'],
        'contentformat' => (string)$page->contentformat === (string)FORMAT_MARKDOWN,
        'sha256' => hash('sha256', (string)$page->content) === $p['sha256'],
    ];
    $ecarts = array_keys(array_filter($checks, static fn(bool $ok): bool => !$ok));
    if ($ecarts !== []) {
        $diag = ['champs'=>$ecarts];
        foreach (['introformat'=>(string)FORMAT_HTML, 'contentformat'=>(string)FORMAT_MARKDOWN] as $champ=>$attendu) {
            if (in_array($champ, $ecarts, true)) { $diag[$champ] = ['lu'=>(string)$page->{$champ},'attendu'=>$attendu]; }
        }
        foreach (['name'=>$p['titre'],'intro'=>$intro,'content'=>$p['contenu']] as $champ=>$attendu) {
            if (in_array($champ, $ecarts, true)) {
                $lu = (string)$page->{$champ};
                $diag[$champ] = ['octets_lus'=>strlen($lu),'octets_attendus'=>strlen($attendu),
                    'sha256_lu'=>hash('sha256',$lu),'sha256_attendu'=>hash('sha256',$attendu)];
            }
        }
        throw new \RuntimeException('Page relue non conforme : ' . $id . ' ; '
            . json_encode($diag, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    }
    return ['etat'=>'deja_integre','cmid'=>(int)$cm->id,'instance'=>(int)$page->id,
        'empreinte_module'=>uckk_matiere_hash_record($cm),'empreinte_page'=>uckk_matiere_hash_record($page)];
}
/** Aucun marqueur V2 matière inconnu ne doit déjà occuper le cours. */
function uckk_matiere_marqueurs_connus(int $courseid, array $pages): void {
    global $DB;
    foreach ($DB->get_records('course_modules', ['course'=>$courseid], 'id ASC', 'id,idnumber') as $cm) {
        $id = (string)$cm->idnumber;
        if (str_starts_with($id, 'UCKK-V2-MAT-')) {
            uckk_matiere_exige(isset($pages[$id]), 'Marqueur de matière Moodle hors catalogue : ' . $id);
        }
    }
}
/** Plan en lecture seule. Reprise autorisée par cours complet, jamais après une intégration partielle du même cours. */
function uckk_matiere_plan_pages(array $catalogueCours, array $coursParCode): array {
    $module = uckk_matiere_module_page();
    $plan = [];
    $ids = [];
    foreach ($catalogueCours as $item) {
        uckk_matiere_exige(is_array($item), 'Entrée du catalogue de matière invalide.');
        $code = $item['code'] ?? '';
        $titre = $item['titre'] ?? '';
        uckk_matiere_exige(is_string($code) && preg_match('/^UCKK-(TC|EC|GJS|IS|SP|KOA|AS)[0-9]{3}$/D', $code) === 1
            && !isset($plan[$code]) && isset($coursParCode[$code])
            && is_string($titre) && $titre !== '' && is_string($item['fichier'] ?? null)
            && preg_match('~^cours-v2/(?:TC|EC|GJS|IS|SP|KOA|AS)/' . preg_quote($code, '~') . '\.md$~D', $item['fichier']) === 1
            && is_string($item['sha256'] ?? null) && preg_match('/^[0-9a-f]{64}$/D', $item['sha256']) === 1
            && is_array($item['pages'] ?? null) && count($item['pages']) === 16,
            'Cours éditorial de matière non conforme : ' . (is_string($code) ? $code : 'code absent'));
        $record = $coursParCode[$code];
        $courseid = is_object($record) ? (int)$record->id : (is_array($record) ? (int)$record['id'] : (int)$record);
        $etat = uckk_matiere_etat($code, $courseid, $titre);
        $pages = [];
        $titres = [];
        $ordreSection = [];
        $effectifs = array_fill(0, 9, 0);
        $personnel = 0;
        $deja = 0;
        foreach ($item['pages'] as $brut) {
            uckk_matiere_exige(is_array($brut), 'Définition de Page invalide : ' . $code);
            $p = uckk_matiere_normaliser_page($code, $brut);
            $id = $p['idnumber'];
            $nom = \core_text::strtolower($p['titre']);
            uckk_matiere_exige(!isset($ids[$id]) && !isset($titres[$nom]), 'Marqueur ou titre de Page dupliqué : ' . $id);
            $ids[$id] = true;
            $titres[$nom] = true;
            $n = $p['section'];
            ++$effectifs[$n];
            if ($p['usage'] === 'personnel') { ++$personnel; }
            $sec = $etat['sections'][$n];
            $p['observation'] = uckk_matiere_observer($courseid, $sec['sectionid'], (int)$module->id, $p, $sec['sequence']);
            if ($p['observation']['etat'] === 'deja_integre') {
                ++$deja;
                $ordreSection[$n][] = $p['observation']['cmid'];
            }
            $pages[$id] = $p;
        }
        uckk_matiere_exige($effectifs === [1,1,7,1,1,1,1,2,1] && $personnel === 1,
            'Répartition des seize Pages différente du contrat : ' . $code);
        uckk_matiere_marqueurs_connus($courseid, $pages);
        uckk_matiere_exige($deja === 0 || $deja === count($pages), 'Cours de matière partiellement présent : ' . $code);
        foreach ($ordreSection as $n=>$attendu) {
            $lu = array_values(array_filter($etat['sections'][$n]['sequence'], static fn(int $mid): bool => in_array($mid, $attendu, true)));
            uckk_matiere_exige($lu === $attendu, 'Ordre canonique des pages déjà créées différent : ' . $code . '/' . $n);
        }
        $plan[$code] = ['code'=>$code,'titre'=>$titre,'courseid'=>$courseid,'moduleid'=>(int)$module->id,
            'fichier'=>$item['fichier'],'sha256'=>$item['sha256'],'etat_initial'=>$etat,'pages'=>$pages];
    }
    uckk_matiere_exige(count($plan) > 0, 'Aucun cours de matière dans le plan.');
    ksort($plan, SORT_STRING);
    return $plan;
}
/** Application de tout ou partie du plan, sous transaction externe; aucune validation interne. */
function uckk_matiere_creer_pages(array $plan): array {
    global $DB;
    uckk_matiere_exige(method_exists($DB, 'is_transaction_started') && $DB->is_transaction_started(),
        'Toute création de matière exige une transaction du pilote.');
    $module = uckk_matiere_module_page();
    $resultat = [];
    foreach ($plan as $code=>$c) {
        uckk_matiere_exige($code === $c['code'] && (int)$module->id === (int)$c['moduleid'],
            'Identité du plan de cours ou du module Page différente.');
        $courseid = (int)$c['courseid'];
        $attendu = $c['etat_initial'];
        $initial = uckk_matiere_etat($code, $courseid, $c['titre']);
        uckk_matiere_exige($initial === $attendu, 'Etat natif du cours modifié depuis le plan : ' . $code);
        uckk_matiere_marqueurs_connus($courseid, $c['pages']);
        foreach ($c['pages'] as $id=>$p) {
            uckk_matiere_exige($id === $p['idnumber'] && !isset($resultat[$id]), 'Canal de création dupliqué : ' . $id);
            uckk_matiere_normaliser_page($code, $p);
            $n = $p['section'];
            $sec = $attendu['sections'][$n];
            $course = uckk_matiere_identite($code, $courseid, $c['titre']);
            $section = $DB->get_record('course_sections', ['id'=>$sec['sectionid'], 'course'=>$courseid, 'section'=>$n], '*', MUST_EXIST);
            uckk_matiere_exige(uckk_matiere_hash_record($course, ['cacherev','timemodified']) === $attendu['empreinte_cours']
                && uckk_matiere_hash_record($section, ['sequence','timemodified']) === $sec['empreinte_section']
                && uckk_matiere_sequence((string)$section->sequence) === $sec['sequence'],
                'Etat du cours ou séquence évolutive inattendu : ' . $id);
            $obs = uckk_matiere_observer($courseid, $sec['sectionid'], (int)$module->id, $p, $sec['sequence']);
            uckk_matiere_exige($obs === $p['observation'], 'Etat de la page différent depuis le plan : ' . $id);
            if ($obs['etat'] === 'a_creer') {
                $intro = uckk_matiere_intro($p['usage']);
                $info = (object)[
                    'course'=>$courseid, 'module'=>(int)$module->id,
                    'modulename'=>'page', 'add'=>'page', 'section'=>$n,
                    'visible'=>0, 'visibleoncoursepage'=>0, 'showdescription'=>0,
                    'cmidnumber'=>$id, 'groupmode'=>0, 'groupingid'=>0,
                    'name'=>$p['titre'], 'intro'=>$intro, 'introformat'=>FORMAT_HTML,
                    'content'=>$p['contenu'], 'contentformat'=>FORMAT_MARKDOWN,
                    'page'=>['text'=>$p['contenu'], 'format'=>FORMAT_MARKDOWN, 'itemid'=>0],
                    'display'=>RESOURCELIB_DISPLAY_OPEN, 'printheading'=>1, 'printintro'=>0,
                    'printlastmodified'=>0, 'popupwidth'=>800, 'popupheight'=>600, 'revision'=>1,
                    'completion'=>0, 'completionview'=>0, 'completionexpected'=>0,
                    'availabilityconditionsjson'=>'{"op":"&","c":[],"showc":[]}',
                ];
                $ajout = add_moduleinfo($info, $course);
                $cmid = (int)($ajout->coursemodule ?? 0);
                uckk_matiere_exige($cmid > 0 && !isset($attendu['modules'][$cmid]),
                    'API Page sans nouvel identifiant : ' . $id);
                $nouvelleSeq = $sec['sequence'];
                $nouvelleSeq[] = $cmid;
                $sectionApres = $DB->get_record('course_sections', ['id'=>$sec['sectionid']], '*', MUST_EXIST);
                $courseApres = $DB->get_record('course', ['id'=>$courseid], '*', MUST_EXIST);
                uckk_matiere_exige(uckk_matiere_sequence((string)$sectionApres->sequence) === $nouvelleSeq
                    && uckk_matiere_hash_record($sectionApres, ['sequence','timemodified']) === $sec['empreinte_section']
                    && uckk_matiere_hash_record($courseApres, ['cacherev','timemodified']) === $attendu['empreinte_cours'],
                    'Modification collatérale du cours ou de la section : ' . $id);
                $obs = uckk_matiere_observer($courseid, $sec['sectionid'], (int)$module->id, $p, $nouvelleSeq);
                uckk_matiere_exige($obs['etat'] === 'deja_integre' && $obs['cmid'] === $cmid
                    && !isset($attendu['pages'][$obs['instance']]), 'Relecture de Page non conforme : ' . $id);
                $attendu['sections'][$n]['sequence'] = $nouvelleSeq;
                $attendu['modules'][$cmid] = $obs['empreinte_module'];
                $attendu['pages'][$obs['instance']] = $obs['empreinte_page'];
                $obs['etat'] = 'cree';
            }
            $resultat[$id] = ['code'=>$code,'section'=>$n,'sectionid'=>$sec['sectionid'],'courseid'=>$courseid,
                'idnumber'=>$id,'usage'=>$p['usage'],'sha256'=>$p['sha256']] + $obs;
        }
        ksort($attendu['modules'], SORT_NUMERIC);
        ksort($attendu['pages'], SORT_NUMERIC);
        $final = uckk_matiere_etat($code, $courseid, $c['titre']);
        uckk_matiere_exige($final === $attendu, 'Etat final natif différent (options, sections, modules, Pages) : ' . $code);
        uckk_matiere_marqueurs_connus($courseid, $c['pages']);
    }
    return $resultat;
}
