<?php
/** Import ciblé des questions rédactionnelles UCKK au moyen de Moodle XML. */
defined('MOODLE_INTERNAL') || die();

/** Accepte le reçu de la banque native, ou la catégorie Moodle elle-même. */
function uckk_question_categorie($native, ?object $course = null): array {
    global $DB;
    $data = (array)$native;
    $categoryid = (int)($data['categoryid'] ?? $data['id'] ?? 0);
    if ($categoryid <= 0) {
        throw new RuntimeException('Catégorie native de questions absente.');
    }
    $category = $DB->get_record('question_categories', ['id' => $categoryid], '*', MUST_EXIST);
    $context = context::instance_by_id((int)$category->contextid, MUST_EXIST);
    if ((int)$context->contextlevel !== CONTEXT_MODULE || (int)$category->parent <= 0) {
        throw new RuntimeException('Catégorie non rattachée à une activité de banque de questions.');
    }
    $cm = $DB->get_record('course_modules', ['id' => (int)$context->instanceid], '*', MUST_EXIST);
    $module = $DB->get_record('modules', ['id' => (int)$cm->module], 'id,name', MUST_EXIST);
    if ($module->name !== 'qbank' || !empty($cm->deletioninprogress)) {
        throw new RuntimeException('Contexte de banque native non reconnu.');
    }
    $instance = $DB->get_record('qbank', ['id' => (int)$cm->instance], '*', MUST_EXIST);
    if ((int)$instance->course !== (int)$cm->course ||
        ($course !== null && (int)$course->id !== (int)$cm->course) ||
        (isset($data['contextid']) && (int)$data['contextid'] !== (int)$context->id) ||
        (isset($data['cmid']) && (int)$data['cmid'] !== (int)$cm->id) ||
        (isset($data['instance']) && (int)$data['instance'] !== (int)$cm->instance)) {
        throw new RuntimeException('Identité du cours, du module ou du contexte incohérente.');
    }
    return [$category, $context];
}

/** Moodle XML normalise les fins de ligne, sans modifier le texte Markdown. */
function uckk_question_texte(string $value): string {
    return str_replace(["\r\n", "\r"], "\n", $value);
}

/** Vérifie l'identité des candidats et leurs empreintes éditoriales. */
function uckk_question_attendues(array $bank): array {
    $expected = [];
    foreach ($bank['questions'] ?? [] as $candidate) {
        $idnumber = $candidate['idnumber'] ?? '';
        if (!is_string($idnumber) || !preg_match('/^(?:UCKK-V2-Q-[A-Z0-9-]+|Q-RC-[A-Z0-9-]+)$/D', $idnumber) ||
                isset($expected[$idnumber]) || strlen($idnumber) > 100 ||
                ($candidate['format'] ?? '') !== 'markdown' ||
                !is_string($candidate['nom'] ?? null) || $candidate['nom'] === '' ||
                !is_string($candidate['enonce'] ?? null) || $candidate['enonce'] === '' ||
                !is_string($candidate['corrige'] ?? null) || $candidate['corrige'] === '' ||
                !isset($candidate['sha256']) || !preg_match('/^[a-f0-9]{64}$/D', $candidate['sha256']) ||
                (float)($candidate['defaultgrade'] ?? -1) !== 1.0 ||
                !hash_equals((string)($candidate['sha256_enonce'] ?? ''), hash('sha256', $candidate['enonce'])) ||
                !hash_equals((string)($candidate['sha256_corrige'] ?? ''), hash('sha256', $candidate['corrige']))) {
            throw new RuntimeException('Candidat de question invalide dans la banque ' . ($bank['code'] ?? '?'));
        }
        $expected[$idnumber] = $candidate;
    }
    if (!$expected) {
        throw new RuntimeException('Banque éditoriale de questions vide.');
    }
    return $expected;
}

/** Vérifie le fichier dont Moodle assurera lui-même l'import. */
function uckk_question_verifier_xml(array $bank, string $xmlPath): void {
    $expected = uckk_question_attendues($bank);
    if (!is_file($xmlPath) || !is_readable($xmlPath) ||
            !hash_equals((string)($bank['sha256_xml'] ?? ''), hash_file('sha256', $xmlPath))) {
        throw new RuntimeException('Empreinte du fichier Moodle XML incorrecte : ' . ($bank['code'] ?? '?'));
    }
    $contents = file_get_contents($xmlPath);
    if (!is_string($contents) || preg_match('/<!\s*(DOCTYPE|ENTITY)\b/i', $contents)) {
        throw new RuntimeException('Fichier Moodle XML non autorisé.');
    }
    $old = libxml_use_internal_errors(true);
    try {
        $xml = simplexml_load_string($contents, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA);
        if ($xml === false || $xml->getName() !== 'quiz' || $xml->xpath('//file')) {
            throw new RuntimeException('Format Moodle XML inattendu.');
        }
        $seen = [];
        foreach ($xml->children() as $item) {
            $id = (string)$item->idnumber;
            if ($item->getName() !== 'question' || (string)$item['type'] !== 'essay' ||
                !isset($expected[$id]) || isset($seen[$id])) {
                throw new RuntimeException('Identifiant ou type non autorisé dans le fichier XML.');
            }
            $candidate = $expected[$id];
            if ((string)$item->name->text !== $candidate['nom'] ||
                uckk_question_texte((string)$item->questiontext->text) !== uckk_question_texte($candidate['enonce']) ||
                uckk_question_texte((string)$item->graderinfo->text) !== uckk_question_texte($candidate['corrige']) ||
                (string)$item->questiontext['format'] !== 'markdown' ||
                (string)$item->graderinfo['format'] !== 'markdown' ||
                (string)$item->generalfeedback->text !== '' || (string)$item->responsetemplate->text !== '' ||
                (string)$item->generalfeedback['format'] !== 'markdown' ||
                (float)$item->defaultgrade !== 1.0 || (float)$item->penalty !== 0.0 ||
                (string)$item->hidden !== '0' || (string)$item->responseformat !== 'editor' ||
                (string)$item->responserequired !== '1' || (string)$item->responsefieldlines !== '15' ||
                (string)$item->attachments !== '0' || (string)$item->attachmentsrequired !== '0') {
                throw new RuntimeException('XML différent du texte éditorial : ' . $id);
            }
            $seen[$id] = true;
        }
        if (count($seen) !== count($expected)) {
            throw new RuntimeException('Nombre de questions Moodle XML inattendu.');
        }
    } finally {
        libxml_clear_errors();
        libxml_use_internal_errors($old);
    }
}

/** Lecture stricte : catégorie vide ou corpus entier, sans doublon, avec corrigés réservés au correcteur. */
function uckk_question_observer(array $bank, $categorieNative): array {
    global $DB;
    [$category, $context] = uckk_question_categorie($categorieNative);
    $expected = uckk_question_attendues($bank);
    $entries = $DB->get_records('question_bank_entries', ['questioncategoryid' => (int)$category->id]);
    $receipt = ['etat' => 'a_creer', 'categoryid' => (int)$category->id, 'contextid' => (int)$context->id,
        'questions' => [], 'nombre_questions' => 0];
    if (!$entries) {
        return $receipt;
    }
    if (count($entries) !== count($expected)) {
        throw new RuntimeException('Catégorie partielle ou différente du corpus : ' . $bank['code']);
    }
    foreach ($entries as $entry) {
        $idnumber = (string)$entry->idnumber;
        if (!isset($expected[$idnumber]) || isset($receipt['questions'][$idnumber])) {
            throw new RuntimeException('Identité de question non prévue ou dupliquée dans ' . $bank['code']);
        }
        $versions = $DB->get_records('question_versions', ['questionbankentryid' => (int)$entry->id]);
        if (count($versions) !== 1) {
            throw new RuntimeException('Versions de question différentes du corpus : ' . $idnumber);
        }
        $version = reset($versions);
        if ((int)$version->version !== 1 || (string)$version->status !== 'ready') {
            throw new RuntimeException('Version de question non reconnue : ' . $idnumber);
        }
        $question = $DB->get_record('question', ['id' => (int)$version->questionid], '*', MUST_EXIST);
        $options = $DB->get_record('qtype_essay_options', ['questionid' => (int)$question->id], '*', MUST_EXIST);
        $candidate = $expected[$idnumber];
        if ($question->qtype !== 'essay' || (int)$question->parent !== 0 || (float)$question->defaultmark !== 1.0 ||
                (float)$question->penalty !== 0.0 ||
                $question->name !== $candidate['nom'] || (int)$question->questiontextformat !== (int)FORMAT_MARKDOWN ||
                uckk_question_texte((string)$question->questiontext) !== uckk_question_texte($candidate['enonce']) ||
                trim((string)$question->generalfeedback) !== '' ||
                (int)$options->graderinfoformat !== (int)FORMAT_MARKDOWN ||
                uckk_question_texte((string)$options->graderinfo) !== uckk_question_texte($candidate['corrige']) ||
                $options->responseformat !== 'editor' || (int)$options->responserequired !== 1 ||
                (int)$options->responsefieldlines !== 15 || (int)$options->attachments !== 0 ||
                (int)$options->attachmentsrequired !== 0 || trim((string)$options->responsetemplate) !== '') {
            throw new RuntimeException('Question ou corrigé différent du contenu attendu : ' . $idnumber);
        }
        $receipt['questions'][$idnumber] = ['questionid' => (int)$question->id, 'entryid' => (int)$entry->id,
            'versionid' => (int)$version->id, 'essayid' => (int)$options->id, 'sha256' => $candidate['sha256'],
            'sha256_enonce' => hash('sha256', uckk_question_texte($question->questiontext)),
            'sha256_corrige' => hash('sha256', uckk_question_texte($options->graderinfo))];
    }
    ksort($receipt['questions']);
    $receipt['etat'] = 'deja_integre';
    $receipt['nombre_questions'] = count($receipt['questions']);
    return $receipt;
}

/** Écrit exclusivement par l'API native qformat_xml ; aucune insertion SQL dans cet adaptateur. */
function uckk_question_importer(array $bank, $categorieNative, string $xmlPath, object $course): array {
    global $CFG, $DB;
    uckk_question_verifier_xml($bank, $xmlPath);
    [$category, $context] = uckk_question_categorie($categorieNative, $course);
    $observed = uckk_question_observer($bank, $category);
    if ($observed['etat'] === 'deja_integre') {
        $observed['nombre_crees'] = 0;
        return $observed;
    }
    if (!$DB->is_transaction_started()) {
        throw new RuntimeException('Import de questions sans transaction externe interdit.');
    }
    require_capability('moodle/question:add', $context);
    require_once($CFG->libdir . '/questionlib.php');
    require_once($CFG->dirroot . '/question/format.php');
    require_once($CFG->dirroot . '/question/format/xml/format.php');
    $format = new qformat_xml();
    $format->setContexts([$context]);
    $format->setCategory($category);
    $format->setCourse($course);
    $format->setFilename($xmlPath);
    $format->setRealfilename(basename($xmlPath));
    $format->setMatchgrades('error');
    $format->setCatfromfile(0);
    $format->setContextfromfile(0);
    $format->setStoponerror(1);
    $format->set_display_progress(false);
    // L'import natif peut émettre des notifications HTML. Ne pas les mêler au rapport JSON.
    $outputlevel = ob_get_level();
    ob_start();
    try {
        if (!$format->importpreprocess() || !$format->importprocess() || !$format->importpostprocess() ||
            (int)$format->importerrors !== 0 || count($format->questionids) !== count($bank['questions'])) {
            throw new RuntimeException('Import Moodle XML refusé dans la banque ' . $bank['code']);
        }
    } finally {
        while (ob_get_level() > $outputlevel) {
            ob_end_clean();
        }
    }
    // Le retour booléen ne suffit pas : Moodle peut réinterpréter les identifiants ou les formats.
    $after = uckk_question_observer($bank, $category);
    if ($after['etat'] !== 'deja_integre') {
        throw new RuntimeException('Import natif incomplet : ' . $bank['code']);
    }
    $importids = array_map('intval', $format->questionids);
    $observedids = array_column($after['questions'], 'questionid');
    sort($importids);
    sort($observedids);
    if ($importids !== $observedids) {
        throw new RuntimeException('Les identifiants Moodle/import ne correspondent pas : ' . $bank['code']);
    }
    // Même événement agrégé que l'interface native d'import de questions.
    $event = \core\event\questions_imported::create([
        'contextid' => (int)$context->id,
        'other' => ['format' => 'xml', 'categoryid' => (int)$category->id],
    ]);
    $event->trigger();
    $after['etat'] = 'cree';
    $after['nombre_crees'] = $after['nombre_questions'];
    return $after;
}
