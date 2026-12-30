<?php
declare(strict_types=1);
defined('MOODLE_INTERNAL') || die();

// Une véritable banque Moodle par cours, ainsi qu'une banque dans le cours
// hôte de la médiathèque. Les banques natives ne sont pas des activités à
// afficher dans les sections pédagogiques : FEATURE_CAN_DISPLAY est faux.
// Seules les API Moodle créent des modules et catégories de questions.

function uckk_qbank_exige(bool $ok, string $motif): void {
    if (!$ok) {
        throw new \RuntimeException($motif);
    }
}

function uckk_qbank_preparer_api(): object {
    global $CFG, $DB;
    $module = $DB->get_record('modules', ['name' => 'qbank'], '*', MUST_EXIST);
    uckk_qbank_exige((int)$module->visible === 1, 'Module natif Banque de questions désactivé.');
    uckk_qbank_exige(is_readable($CFG->dirroot . '/mod/qbank/lib.php'), 'Le module natif Banque de questions est absent.');
    require_once($CFG->dirroot . '/course/modlib.php');
    require_once($CFG->dirroot . '/mod/qbank/lib.php');
    require_once($CFG->libdir . '/questionlib.php');
    uckk_qbank_exige(function_exists('add_moduleinfo') && function_exists('qbank_add_instance')
        && function_exists('question_get_default_category') && function_exists('qbank_supports'),
        'API de banque de questions indisponible.');
    uckk_qbank_exige(defined('FEATURE_CAN_DISPLAY') && qbank_supports(FEATURE_CAN_DISPLAY) === false,
        'Le comportement de la banque native diffère de celui prévu (banque non affichable dans les sections).');
    foreach (['qbank', 'question_categories'] as $table) {
        uckk_qbank_exige($DB->get_manager()->table_exists(new \xmldb_table($table)), 'Table native absente : ' . $table);
    }
    return $module;
}

/** Identité durable de la banque, indépendante du titre affiché. */
function uckk_qbank_identite(array $banque, object $course): array {
    global $DB;
    $code = (string)($banque['code'] ?? '');
    $type = (string)($banque['type'] ?? '');
    $titre = (string)($banque['titre'] ?? '');
    $cid = (int)($course->id ?? 0);
    uckk_qbank_exige(preg_match('/\AUCKK-[A-Z0-9-]+\z/', $code) === 1 && $titre !== ''
        && !str_contains($titre, "\0"), 'Identité de banque invalide : ' . $code);
    uckk_qbank_exige($cid > 1, 'Cours hôte invalide : ' . $code);
    if ($type === 'cours') {
        uckk_qbank_exige((string)($banque['course_shortname'] ?? '') === $code
            && (string)($course->shortname ?? '') === $code, 'Cours Moodle non reconnu : ' . $code);
    } elseif ($type === 'mediatheque') {
        uckk_qbank_exige($code === 'UCKK-MEDIATHEQUE' && (int)($banque['courseid_propose'] ?? 0) === 2
            && $cid === 2, 'Hôte de la médiathèque non reconnu.');
    } else {
        throw new \RuntimeException('Type de banque inconnu : ' . $code);
    }
    $marqueur = 'UCKK-V2-BQ-' . $code;
    uckk_qbank_exige(strlen($marqueur) <= 100, 'Identifiant Moodle de banque trop long.');
    // Refuser une installation incomplète, mais ne créer aucun contexte en lecture.
    $courscontexte = $DB->get_record('context', ['contextlevel' => CONTEXT_COURSE, 'instanceid' => $cid], '*', MUST_EXIST);
    $contexte = \context_course::instance($cid);
    uckk_qbank_exige((int)$contexte->id === (int)$courscontexte->id, 'Contexte de cours divergent : ' . $code);
    uckk_qbank_exige(has_capability('mod/qbank:addinstance', $contexte), 'Opérateur sans droit de création de banque : ' . $code);
    $section = $DB->get_record('course_sections', ['course' => $cid, 'section' => 0], '*', MUST_EXIST);
    return ['code' => $code, 'titre' => $titre, 'idnumber' => $marqueur, 'courseid' => $cid,
        'section' => 0, 'sectionid' => (int)$section->id];
}

/** Catégorie native dans le seul contexte du module. Aucun autre contexte touché. */
function uckk_qbank_categorie(int $contextid, bool $creer): ?object {
    global $DB;
    if ($contextid < 1) {
        return null;
    }
    $categorie = question_get_default_category($contextid, $creer);
    if (!$categorie) {
        uckk_qbank_exige(!$creer, 'Moodle n’a pas produit de catégorie de questions.');
        return null;
    }
    uckk_qbank_exige((int)$categorie->contextid === $contextid && (int)$categorie->parent > 0,
        'La catégorie standard ne correspond pas au contexte de la banque.');
    $parent = $DB->get_record('question_categories', ['id' => (int)$categorie->parent], '*', MUST_EXIST);
    uckk_qbank_exige((int)$parent->contextid === $contextid,
        'La catégorie standard dépend d’un autre contexte.');
    return $categorie;
}

/** Observation en lecture seule ; n'adopte aucune banque non marquée.
 *  `a_creer` peut indiquer que seul le dossier de questions standard manque.
 */
function uckk_qbank_observer_course(array $banque, object $course): array {
    global $DB;
    $module = uckk_qbank_preparer_api();
    $identite = uckk_qbank_identite($banque, $course);
    $obs = $identite + ['etat' => 'a_creer', 'cmid' => 0, 'instance' => 0,
        'contextid' => 0, 'categoryid' => 0, 'moduleid' => (int)$module->id];
    $modules = $DB->get_records('course_modules', ['course' => $identite['courseid'],
        'idnumber' => $identite['idnumber']], 'id ASC');
    uckk_qbank_exige(count($modules) <= 1, 'Marqueur de banque ambigu : ' . $identite['idnumber']);
    if (!$modules) {
        return $obs;
    }
    $cm = reset($modules);
    uckk_qbank_exige((string)$cm->idnumber === $identite['idnumber']
        && (int)$cm->module === (int)$module->id && (int)$cm->section === $identite['sectionid']
        && empty($cm->deletioninprogress), 'Module existant incompatible : ' . $identite['idnumber']);
    uckk_qbank_exige((int)$cm->visible === 0,
        'Banque déjà ouverte ou visible ; son état ne sera pas modifié : ' . $identite['idnumber']);
    $instance = $DB->get_record('qbank', ['id' => (int)$cm->instance, 'course' => $identite['courseid']], '*', MUST_EXIST);
    $contexte = $DB->get_record('context', ['contextlevel' => CONTEXT_MODULE, 'instanceid' => (int)$cm->id], '*', MUST_EXIST);
    $categorie = uckk_qbank_categorie((int)$contexte->id, false);
    $obs['cmid'] = (int)$cm->id;
    $obs['instance'] = (int)$instance->id;
    $obs['contextid'] = (int)$contexte->id;
    $obs['categoryid'] = $categorie ? (int)$categorie->id : 0;
    $obs['etat'] = $obs['categoryid'] ? 'deja_integre' : 'a_creer';
    return $obs;
}

/** Créer la banque ou compléter sa catégorie standard, dans une transaction du pilote. */
function uckk_qbank_assurer(array $banque, object $course): array {
    global $DB;
    uckk_qbank_exige($DB->is_transaction_started(), 'Création de banque sans transaction externe interdite.');
    $obs = uckk_qbank_observer_course($banque, $course);
    if ($obs['etat'] === 'deja_integre') {
        return $obs + ['creation_module' => false, 'creation_categorie' => false];
    }
    $creationmodule = false;
    if (!$obs['cmid']) {
        $info = (object)[
            'course' => $obs['courseid'], 'module' => $obs['moduleid'],
            'modulename' => 'qbank', 'add' => 'qbank', 'section' => 0,
            'name' => $obs['titre'], 'intro' => '', 'introformat' => FORMAT_HTML,
            'visible' => 0, 'visibleoncoursepage' => 0, 'showdescription' => 0,
            'cmidnumber' => $obs['idnumber'], 'groupmode' => 0, 'groupingid' => 0,
            'completion' => 0, 'completionview' => 0, 'completionexpected' => 0,
        ];
        $resultat = add_moduleinfo($info, $course);
        $cmid = (int)($resultat->coursemodule ?? 0);
        uckk_qbank_exige($cmid > 0, 'Moodle ne renvoie aucun module de banque : ' . $obs['code']);
        $obs = uckk_qbank_observer_course($banque, $course);
        uckk_qbank_exige($obs['cmid'] === $cmid, 'Relire la banque créée a échoué : ' . $obs['code']);
        $creationmodule = true;
    }
    $creationcategorie = !$obs['categoryid'];
    if ($creationcategorie) {
        $categorie = uckk_qbank_categorie($obs['contextid'], true);
        uckk_qbank_exige($categorie !== null && (int)$categorie->id > 0,
            'La catégorie standard n’a pas été créée : ' . $obs['code']);
    }
    $recu = uckk_qbank_observer_course($banque, $course);
    uckk_qbank_exige($recu['etat'] === 'deja_integre' && $recu['cmid'] === $obs['cmid']
        && $recu['instance'] === $obs['instance'] && $recu['contextid'] === $obs['contextid'],
        'La banque ou sa catégorie est incohérente après création : ' . $obs['code']);
    $recu['etat'] = 'cree';
    return $recu + ['creation_module' => $creationmodule, 'creation_categorie' => $creationcategorie];
}
