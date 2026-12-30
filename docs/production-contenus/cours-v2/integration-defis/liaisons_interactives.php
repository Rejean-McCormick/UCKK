<?php
/** Association native des questions UCKK déjà intégrées aux questionnaires. */
defined('MOODLE_INTERNAL') || die();

function uckk_qcm_liaison_verifier(string $champ, $observe, $attendu, string $code): void {
    if ($observe !== $attendu) {
        throw new RuntimeException('Questionnaire ' . $code . ' — ' . $champ .
            ' : attendu ' . json_encode($attendu, JSON_UNESCAPED_UNICODE) .
            ', observé ' . json_encode($observe, JSON_UNESCAPED_UNICODE));
    }
}

function uckk_qcm_liaison_api(): void {
    global $CFG;
    require_once($CFG->libdir . '/questionlib.php');
    require_once($CFG->dirroot . '/mod/quiz/locallib.php');
    if (!function_exists('quiz_add_quiz_question') || !function_exists('quiz_require_question_use') ||
            !class_exists('\\mod_quiz\\quiz_settings') ||
            !method_exists('\\mod_quiz\\quiz_settings', 'create') ||
            !method_exists('\\mod_quiz\\quiz_settings', 'get_structure') ||
            !method_exists('\\mod_quiz\\structure', 'update_slot_version') ||
            !method_exists('\\mod_quiz\\quiz_settings', 'get_grade_calculator') ||
            !method_exists('\\mod_quiz\\grade_calculator', 'recompute_quiz_sumgrades')) {
        throw new RuntimeException('API native Moodle des liaisons de questionnaire incomplète.');
    }
}

/** Identités issues du reçu des banques vérifiées, sans nouvelles questions. */
function uckk_qcm_liaison_attendues(array $plan, array $native, array $questions): array {
    global $DB;
    $code = (string)$plan['code'];
    $courseid = (int)($native['courseid'] ?? 0);
    if ($courseid <= 0 || empty($plan['questions']) || !is_array($plan['questions'])) {
        throw new RuntimeException('Plan de questions ou cours natif invalide : ' . $code);
    }
    $attendues = [];
    $seenentries = [];
    foreach ($plan['questions'] as $idnumber) {
        if (!is_string($idnumber) || $idnumber === '' || isset($attendues[$idnumber]) ||
                !isset($questions[$idnumber]) || !is_array($questions[$idnumber])) {
            throw new RuntimeException('Question absente ou dupliquée dans le plan : ' . $code);
        }
        $recu = $questions[$idnumber];
        $qid = (int)($recu['questionid'] ?? 0);
        $entryid = (int)($recu['entryid'] ?? 0);
        $versionid = (int)($recu['versionid'] ?? 0);
        if ($qid <= 0 || $entryid <= 0 || $versionid <= 0 || isset($seenentries[$entryid])) {
            throw new RuntimeException('Identifiants de banque invalides pour ' . $idnumber);
        }
        $sql = "SELECT q.id AS questionid, e.id AS entryid, e.idnumber AS idnumber,
                       v.id AS versionid, v.version AS version, v.status AS status,
                       q.qtype AS qtype, q.defaultmark AS defaultmark,
                       c.contextlevel AS contextlevel, cm.course AS courseid, m.name AS modulename
                  FROM {question} q
                  JOIN {question_versions} v ON v.questionid = q.id
                  JOIN {question_bank_entries} e ON e.id = v.questionbankentryid
                  JOIN {question_categories} qc ON qc.id = e.questioncategoryid
                  JOIN {context} c ON c.id = qc.contextid
                  JOIN {course_modules} cm ON cm.id = c.instanceid
                  JOIN {modules} m ON m.id = cm.module
                 WHERE q.id = :qid AND e.id = :entryid AND v.id = :versionid";
        $q = $DB->get_record_sql($sql, ['qid' => $qid, 'entryid' => $entryid, 'versionid' => $versionid], MUST_EXIST);
        uckk_qcm_liaison_verifier('idnumber', (string)$q->idnumber, $idnumber, $code);
        uckk_qcm_liaison_verifier('version ' . $idnumber, (int)$q->version, 1, $code);
        uckk_qcm_liaison_verifier('statut ' . $idnumber, (string)$q->status, 'ready', $code);
        uckk_qcm_liaison_verifier('type ' . $idnumber, (string)$q->qtype, 'multichoice', $code);
        uckk_qcm_liaison_verifier('point interne ' . $idnumber, (float)$q->defaultmark, 1.0, $code);
        uckk_qcm_liaison_verifier('niveau du contexte source ' . $idnumber,
            (int)$q->contextlevel, (int)CONTEXT_MODULE, $code);
        uckk_qcm_liaison_verifier('module source ' . $idnumber, (string)$q->modulename, 'qbank', $code);
        uckk_qcm_liaison_verifier('cours source ' . $idnumber, (int)$q->courseid, $courseid, $code);
        $seenentries[$entryid] = true;
        $attendues[$idnumber] = ['questionid' => $qid, 'entryid' => $entryid,
            'versionid' => $versionid, 'version' => 1];
    }
    return $attendues;
}

function uckk_qcm_liaison_instance(array $plan, array $native): object {
    global $DB;
    $code = (string)$plan['code'];
    $quizid = (int)($native['instance'] ?? 0);
    $cmid = (int)($native['cmid'] ?? 0);
    $courseid = (int)($native['courseid'] ?? 0);
    $contextid = (int)($native['contextid'] ?? 0);
    if ($quizid <= 0 || $cmid <= 0 || $courseid <= 0 || $contextid <= 0) {
        throw new RuntimeException('Questionnaire natif manquant pour ' . $code);
    }
    $quiz = $DB->get_record('quiz', ['id' => $quizid], '*', MUST_EXIST);
    $cm = $DB->get_record('course_modules', ['id' => $cmid], '*', MUST_EXIST);
    $mod = $DB->get_record('modules', ['id' => (int)$cm->module], 'id,name', MUST_EXIST);
    $context = context_module::instance($cmid);
    uckk_qcm_liaison_verifier('module cible', (string)$mod->name, 'quiz', $code);
    uckk_qcm_liaison_verifier('instance cible', (int)$cm->instance, $quizid, $code);
    uckk_qcm_liaison_verifier('cours instance', (int)$quiz->course, $courseid, $code);
    uckk_qcm_liaison_verifier('cours module', (int)$cm->course, $courseid, $code);
    uckk_qcm_liaison_verifier('contexte cible', (int)$context->id, $contextid, $code);
    uckk_qcm_liaison_verifier('visibilité', (int)$cm->visible, 0, $code);
    uckk_qcm_liaison_verifier('suppression en cours', (int)$cm->deletioninprogress, 0, $code);
    uckk_qcm_liaison_verifier('note finale de cours', (float)$quiz->grade, 0.0, $code);
    uckk_qcm_liaison_verifier('questions par page', (int)$quiz->questionsperpage, 1, $code);
    uckk_qcm_liaison_verifier('tentatives', (int)$DB->count_records('quiz_attempts', ['quiz' => $quizid]), 0, $code);
    uckk_qcm_liaison_verifier('résultats', (int)$DB->count_records('quiz_grades', ['quiz' => $quizid]), 0, $code);
    uckk_qcm_liaison_verifier('références aléatoires',
        (int)$DB->count_records('question_set_references', ['usingcontextid' => $contextid]), 0, $code);
    $quiz->cmid = $cmid;
    return $quiz;
}

/** Lecture stricte : vide ou ensemble complet, ordonné et épinglé à la V1. */
function uckk_qcm_quiz_observer_questions(array $plan, array $native, array $questions): array {
    global $DB;
    uckk_qcm_liaison_api();
    $code = (string)$plan['code'];
    $attendues = uckk_qcm_liaison_attendues($plan, $native, $questions);
    $n = count($attendues);
    $recu = [
        'etat' => 'a_creer',
        'nombre_prevues' => $n,
        'nombre_questions' => 0,
        'nombre_crees' => 0,
        'sumgrades' => 0.0,
        'questions' => []
    ];
    if (empty($native['instance']) && empty($native['cmid'])) {
        return $recu;
    }
    $quiz = uckk_qcm_liaison_instance($plan, $native);
    $slots = array_values($DB->get_records('quiz_slots', ['quizid' => (int)$quiz->id], 'slot ASC'));
    $refs = $DB->get_records('question_references', [
        'usingcontextid' => (int)$native['contextid'],
        'component' => 'mod_quiz',
        'questionarea' => 'slot'
    ]);
    if (!$slots) {
        uckk_qcm_liaison_verifier('références sans emplacement', count($refs), 0, $code);
        uckk_qcm_liaison_verifier('somme interne avant liaisons', (float)$quiz->sumgrades, 0.0, $code);
        return $recu;
    }
    uckk_qcm_liaison_verifier('nombre emplacements', count($slots), $n, $code);
    uckk_qcm_liaison_verifier('nombre références fixes', count($refs), $n, $code);
    uckk_qcm_liaison_verifier('somme interne des points', (float)$quiz->sumgrades, (float)$n, $code);
    $byitem = [];
    foreach ($refs as $ref) {
        $item = (int)$ref->itemid;
        if (isset($byitem[$item])) {
            throw new RuntimeException('Références multiples pour un emplacement : ' . $code . ' / ' . $item);
        }
        $byitem[$item] = $ref;
    }
    $position = 0;
    foreach ($attendues as $idnumber => $q) {
        $slot = $slots[$position++];
        $slotid = (int)$slot->id;
        if (!isset($byitem[$slotid])) {
            throw new RuntimeException('Emplacement dépourvu de référence de banque : ' . $code . ' / ' . $slotid);
        }
        $ref = $byitem[$slotid];
        uckk_qcm_liaison_verifier('ordre ' . $idnumber, (int)$slot->slot, $position, $code);
        uckk_qcm_liaison_verifier('page ' . $idnumber, (int)$slot->page, $position, $code);
        uckk_qcm_liaison_verifier('point interne ' . $idnumber, (float)$slot->maxmark, 1.0, $code);
        uckk_qcm_liaison_verifier('dépendance ' . $idnumber, (int)$slot->requireprevious, 0, $code);
        uckk_qcm_liaison_verifier('entrée de banque ' . $idnumber, (int)$ref->questionbankentryid, $q['entryid'], $code);
        // NULL signifie « version la plus récente » : ne pas l'accepter comme version explicite 1.
        uckk_qcm_liaison_verifier('version épinglée ' . $idnumber,
            $ref->version === null ? null : (int)$ref->version, $q['version'], $code);
        if (!empty($slot->quizgradeitemid)) {
            throw new RuntimeException('Point interne associé à une note distincte : ' . $code . ' / ' . $slotid);
        }
        $recu['questions'][$idnumber] = $q + [
            'slotid' => $slotid, 'referenceid' => (int)$ref->id,
            'slot' => $position, 'page' => $position, 'maxmark' => 1.0
        ];
    }
    $recu['etat'] = 'deja_integre';
    $recu['nombre_questions'] = $n;
    $recu['sumgrades'] = (float)$n;
    return $recu;
}

/**
 * Utilise la même API d'édition que l'interface Moodle :
 * quiz_add_quiz_question, structure::update_slot_version, grade_calculator.
 */
function uckk_qcm_quiz_ajouter_questions(array $plan, array $native, array $questions): array {
    global $DB;
    $code = (string)$plan['code'];
    $avant = uckk_qcm_quiz_observer_questions($plan, $native, $questions);
    if ($avant['etat'] === 'deja_integre') {
        return $avant;
    }
    if (!$DB->is_transaction_started()) {
        throw new RuntimeException('Liaison de questions sans transaction englobante interdite : ' . $code);
    }
    $quiz = uckk_qcm_liaison_instance($plan, $native);
    $context = context_module::instance((int)$native['cmid']);
    require_capability('mod/quiz:manage', $context);
    $attendues = uckk_qcm_liaison_attendues($plan, $native, $questions);
    // Créer tous les emplacements avant l'objet structure (chargement des slots en cache).
    $position = 0;
    foreach ($attendues as $idnumber => $q) {
        ++$position;
        quiz_require_question_use($q['questionid']);
        if (quiz_add_quiz_question($q['questionid'], $quiz, $position, 1.0) === false) {
            throw new RuntimeException('Moodle signale une question déjà liée : ' . $code . ' / ' . $idnumber);
        }
    }
    $settings = \mod_quiz\quiz_settings::create((int)$quiz->id);
    $structure = $settings->get_structure();
    $position = 0;
    foreach ($attendues as $idnumber => $q) {
        ++$position;
        $slot = $DB->get_record('quiz_slots', ['quizid' => (int)$quiz->id, 'slot' => $position], '*', MUST_EXIST);
        $ref = $DB->get_record('question_references', [
            'usingcontextid' => (int)$native['contextid'], 'component' => 'mod_quiz',
            'questionarea' => 'slot', 'itemid' => (int)$slot->id
        ], '*', MUST_EXIST);
        uckk_qcm_liaison_verifier('entrée avant épinglage ' . $idnumber,
            (int)$ref->questionbankentryid, $q['entryid'], $code);
        $structure->update_slot_version((int)$slot->id, $q['version']);
    }
    // Moodle conseille d'effacer les prévisualisations avant recalcul.
    // Aucune tentative, même prévisualisation, n'est autorisée : ne rien supprimer.
    uckk_qcm_liaison_verifier('tentatives avant recalcul',
        (int)$DB->count_records('quiz_attempts', ['quiz' => (int)$quiz->id]), 0, $code);
    $settings->get_grade_calculator()->recompute_quiz_sumgrades();
    $apres = uckk_qcm_quiz_observer_questions($plan, $native, $questions);
    if ($apres['etat'] !== 'deja_integre') {
        throw new RuntimeException('Vérification des liaisons incomplète : ' . $code);
    }
    $apres['etat'] = 'cree';
    $apres['nombre_crees'] = $apres['nombre_questions'];
    return $apres;
}
