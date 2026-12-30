<?php
/**
 * Sous-adaptateur des collections pédagogiques UCKK.
 * Aucun amorçage autonome ; inclusion après Moodle config.php.
 * La transaction, le verrou et la validation du manifeste sont pilotés par l'appelant.
 */
declare(strict_types=1);

defined('MOODLE_INTERNAL') || die();

use mod_uckkarchive\local\media_collection;
use mod_uckkarchive\local\media_policy;
use mod_uckkarchive\local\media_library_scope;

function uckk_collections_garde(bool $ok, string $motif): void {
    if (!$ok) {
        throw new \RuntimeException($motif);
    }
}

function uckk_collections_json($v): string {
    return json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}

function uckk_collections_ligne(object $o): string {
    $a = get_object_vars($o);
    ksort($a);
    return hash('sha256', uckk_collections_json($a));
}

function uckk_collections_hote(int $operateurid): object {
    global $CFG, $DB;
    // Protéger le contrat examiné, notamment le contrôle des accès aux collections.
    $hashes = [
        'classes/local/media_collection.php' => 'd8ae70049bcee5a108a22e48a9b827aaf2e3963e25f329c1e41c61c1532ecf09',
        'classes/local/media_policy.php' => 'c6718c2df88906bb92166856bde043e8652906e892c3d672c2a1a64c14487a13',
        'classes/local/media_library_scope.php' => '4abff7de5fc9ebb47c20d4d3c6545d724fd7ac96b2bb0ce09d6de06b7036d056',
        'classes/local/public_mediatheque_repository.php' => '278de0de28b4145788633ff6bc282978ce34049fa0baf65420f563dee05c4108',
        'media.php' => '0c100fd6da61d1833cf7f7d9b0e9a563226cc26ed632e3119d88ce9ca139998b',
        'classes/output/media_library.php' => '833bf05656e6763b7298f154dde216aa2f0d7c9291b51fba88fb06d45ce8bee1',
    ];
    foreach ($hashes as $rel => $hash) {
        $path = $CFG->dirroot . '/mod/uckkarchive/' . $rel;
        uckk_collections_garde(is_readable($path)
            && hash('sha256', str_replace("\r\n", "\n", file_get_contents($path))) === $hash,
            'Code natif des collections différent : ' . $rel);
    }
    $scope = new media_library_scope();
    $fond = $scope->resolve_by_slug('uckk');
    $sites = $DB->get_records('uckkarchive_library_site', ['sitekey' => 'uckk', 'status' => 'active', 'role' => 'primary']);
    uckk_collections_garde($fond && (int)$fond->id === 1 && count($sites) === 1
        && (int)reset($sites)->libraryid === 1, 'Fonds UCKK primaire 1 non confirmé.');
    $archive = $DB->get_record('uckkarchive', ['id' => 1], '*', MUST_EXIST);
    $module = $DB->get_record('modules', ['name' => 'uckkarchive'], 'id', MUST_EXIST);
    $cms = $DB->get_records('course_modules', ['module' => (int)$module->id, 'instance' => 1]);
    uckk_collections_garde(count($cms) === 1, 'Module hôte absent ou ambigu.');
    $cm = reset($cms);
    uckk_collections_garde((string)$archive->status === 'active' && (int)$archive->course === 2
        && (int)$cm->id === 3 && (int)$cm->course === 2 && empty($cm->deletioninprogress)
        && $DB->record_exists('course', ['id' => 2]), 'Hôte de la médiathèque déplacé ou inactif.');
    $contexts = $DB->get_records('context', ['contextlevel' => CONTEXT_MODULE, 'instanceid' => 3]);
    uckk_collections_garde(count($contexts) === 1 && (int)reset($contexts)->id === 35,
        'Contexte de l’archive différent du contexte 35.');
    $ctx = \context_module::instance(3);
    uckk_collections_garde((int)$ctx->id === 35, 'Contexte de module non confirmé.');
    $op = $DB->get_record('user', ['id' => $operateurid], '*', MUST_EXIST);
    uckk_collections_garde($operateurid === 2 && empty($op->deleted) && empty($op->suspended)
        && is_siteadmin($op), 'Opérateur 2 administrateur actif requis.');
    foreach (['viewmedia', 'viewrestrictedmedia', 'managemediacollections'] as $cap) {
        require_capability('mod/uckkarchive:' . $cap, $ctx, $op);
    }
    return (object)['context' => $ctx, 'operateur' => $op, 'archive' => $archive];
}

function uckk_collections_attendu(object $row, array $fields, string $nom): void {
    foreach ($fields as $k => $v) {
        uckk_collections_garde(property_exists($row, $k) && (string)$row->{$k} === (string)$v,
            'Enregistrement incohérent : ' . $nom . ' (' . $k . ').');
    }
}

function uckk_collections_metadonnees(object $row, array $attendu, string $nom): void {
    $md = json_decode((string)$row->metadata, true, 512, JSON_THROW_ON_ERROR);
    uckk_collections_garde($md === $attendu, 'Métadonnées différentes : ' . $nom . '.');
}

/** Retourne un état complet de la collection et de ses membres sans les modifier. */
function uckk_collections_lire(object $collection, array $attendu, int $operateurid, object $hote): array {
    global $DB;
    $id = (int)$collection->id;
    $nom = $attendu['code'];
    uckk_collections_attendu($collection, [
        'archiveid' => 1, 'courseid' => 2, 'cmid' => 3, 'contextid' => 35, 'libraryid' => 1,
        'title' => $attendu['titre_collection'], 'description' => $attendu['description'],
        'visibility' => 'restricted', 'status' => 'draft', 'createdby' => $operateurid,
        'modifiedby' => $operateurid,
    ], $nom);
    uckk_collections_garde($id > 0
        && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/D', (string)$collection->uuid) === 1
        && (int)$collection->timecreated > 0 && (int)$collection->timemodified === (int)$collection->timecreated
        && media_policy::can_view_collection($hote->context, $collection, $hote->operateur),
        'Collection native non conforme : ' . $nom);
    uckk_collections_metadonnees($collection, $attendu['metadata'], $nom);
    $membres = $DB->get_records('uckkarchive_media_collection_item', ['collectionid' => $id], 'sortorder ASC, id ASC');
    uckk_collections_garde(count($membres) === count($attendu['ressources']), 'Membres partiels ou supplémentaires : ' . $nom);
    $retour = [];
    foreach (array_values($membres) as $index => $row) {
        $r = $attendu['ressources'][$index];
        uckk_collections_attendu($row, ['collectionid' => $id, 'mediaid' => $r['mediaid'],
            'sortorder' => $index + 1, 'createdby' => $operateurid, 'modifiedby' => $operateurid], $nom . '/' . $r['code']);
        uckk_collections_garde((int)$row->timecreated > 0 && (int)$row->timecreated === (int)$row->timemodified,
            'Membre modifié après création : ' . $r['code']);
        // La méthode native ne remplit pas les colonnes hôte redondantes de la
        // jonction. Elles sont soit nulles/zéro, soit cohérentes avec sa collection.
        foreach (['archiveid' => 1, 'courseid' => 2, 'cmid' => 3, 'contextid' => 35] as $k => $v) {
            if (property_exists($row, $k)) {
                uckk_collections_garde(in_array((int)$row->{$k}, [0, $v], true),
                    'Hôte de jonction inattendu : ' . $nom . '/' . $r['code']);
            }
        }
        if (property_exists($row, 'status')) {
            uckk_collections_garde((string)$row->status === 'active', 'Statut natif de jonction inattendu.');
        }
        uckk_collections_metadonnees($row, $r['metadata'], $nom . '/' . $r['code']);
        $retour[$r['code']] = ['id' => (int)$row->id, 'mediaid' => (int)$row->mediaid,
            'empreinte_ligne' => uckk_collections_ligne($row)];
    }
    $attendu['collectionid'] = $id;
    $attendu['uuid_collection'] = (string)$collection->uuid;
    $attendu['empreinte_collection'] = uckk_collections_ligne($collection);
    $attendu['membres'] = $retour;
    return $attendu;
}

/**
 * Lecture seule. Un état vide ou exactement complet est accepté.
 * Les ressources entrantes portent la preuve d'identité du précédent lot.
 * Retour : cours indexés par code, action, compteurs, signature et entrées.
 */
function uckk_collections_plan(array $cours, int $operateurid = 2): array {
    global $DB;
    $hote = uckk_collections_hote($operateurid);
    $champs = [
        'uckkarchive_media_collection' => ['id', 'uuid', 'archiveid', 'courseid', 'cmid', 'contextid',
            'libraryid', 'title', 'description', 'visibility', 'status', 'metadata',
            'createdby', 'modifiedby', 'timecreated', 'timemodified'],
        'uckkarchive_media_collection_item' => ['id', 'collectionid', 'mediaid', 'sortorder', 'metadata',
            'createdby', 'modifiedby', 'timecreated', 'timemodified'],
    ];
    foreach ($champs as $table => $cles) {
        $colonnes = $DB->get_columns($table);
        foreach ($cles as $cle) {
            uckk_collections_garde(isset($colonnes[$cle]), 'Colonne native absente : ' . $table . '.' . $cle);
        }
    }
    uckk_collections_garde(count($cours) === 71, '71 cours distincts attendus.');
    $entrees = array_values($cours);
    $plan = [];
    $mediaVerifies = [];
    $codesRC = [];
    $nbLiens = 0;
    $nbAncrages = 0;
    $coursDb = $DB->get_records('course', [], 'id ASC', 'id,idnumber,shortname,fullname,format');
    $medias = $DB->get_records('uckkarchive_media', [], 'id ASC');
    uckk_collections_garde(count($medias) === 234, 'Nombre de médias réel différent du rapport validé.');
    foreach ($entrees as $c) {
        $code = (string)($c['code'] ?? '');
        uckk_collections_garde(preg_match('/^UCKK-[A-Z]+[0-9]{3}$/D', $code) === 1 && !isset($plan[$code])
            && is_string($c['titre'] ?? null) && trim($c['titre']) !== '',
            'Code ou titre de cours absent, invalide ou en double.');
        $trouves = [];
        foreach ($coursDb as $reel) {
            if ((string)$reel->idnumber === $code || (string)$reel->shortname === $code) {
                $trouves[] = $reel;
            }
        }
        uckk_collections_garde(count($trouves) === 1 && (string)$trouves[0]->idnumber === $code
            && (string)$trouves[0]->shortname === $code && (string)$trouves[0]->format === 'uckk',
            'Cours Moodle absent ou identité ambiguë : ' . $code);
        $coursid = (int)$trouves[0]->id;
        if (isset($c['courseid'])) {
            uckk_collections_garde((int)$c['courseid'] === $coursid, 'Identifiant du cours différent : ' . $code);
        }
        $refs = $c['ressources'] ?? [];
        uckk_collections_garde(is_array($refs) && count($refs) >= 3 && count($refs) <= 9,
            'Nombre de ressources hors contrat : ' . $code);
        $vus = [];
        $ressources = [];
        foreach (array_values($refs) as $ref) {
            $rc = (string)($ref['code'] ?? '');
            $id = (int)($ref['mediaid'] ?? 0);
            $uuid = (string)($ref['uuid_media'] ?? '');
            $sha = (string)($ref['empreinte_ligne'] ?? '');
            $ancrages = $ref['ancrages'] ?? [];
            uckk_collections_garde(preg_match('/^RC-(ARC|SOC|TC)-[0-9]{3}$/D', $rc) === 1 && !isset($vus[$rc])
                && $id > 0 && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-5[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/D', $uuid) === 1
                && preg_match('/^[0-9a-f]{64}$/D', $sha) === 1 && is_array($ancrages) && count($ancrages) >= 1,
                'Ressource ou ancrages invalides ou répétés : ' . $code . '/' . $rc);
            $vus[$rc] = true;
            $sections = [];
            foreach ($ancrages as $ancrage) {
                if (is_array($ancrage)) {
                    uckk_collections_garde((!isset($ancrage['ressource']) || $ancrage['ressource'] === $rc)
                        && (!isset($ancrage['cours']) || $ancrage['cours'] === $code),
                        'Ancrage éditorial rattaché ailleurs : ' . $code . '/' . $rc);
                    $section = $ancrage['section'] ?? '';
                } else {
                    $section = $ancrage;
                }
                uckk_collections_garde(is_string($section) && trim($section) !== '' && !isset($sections[$section]),
                    'Ancrage vide, invalide ou répété : ' . $code . '/' . $rc);
                $sections[$section] = true;
            }
            if (!isset($mediaVerifies[$id])) {
                $m = $medias[$id] ?? null;
                uckk_collections_garde(is_object($m) && uckk_collections_ligne($m) === $sha,
                    'Empreinte du média réel différente : ' . $rc);
                uckk_collections_attendu($m, [
                    'uuid' => $uuid, 'archiveid' => 1, 'courseid' => 2, 'cmid' => 3, 'contextid' => 35,
                    'libraryid' => 1, 'status' => 'draft', 'visibility' => 'restricted',
                    'audiencesuitability' => 'staff_only', 'searchable' => 0, 'restricted' => 1,
                    'mediatype' => 'document', 'source' => 'uckk',
                ], $rc);
                $md = json_decode((string)$m->metadata, true, 512, JSON_THROW_ON_ERROR);
                uckk_collections_garde(is_array($md) && ($md['integration_id'] ?? '') === $rc
                    && ($md['langue'] ?? '') === 'fr' && ($md['version_moodle'] ?? '') === 'non déposée'
                    && empty($m->sourceurl) && empty($m->externalworkid) && empty($m->currentversionid)
                    && media_policy::can_view_media($hote->context, $m, $hote->operateur)
                    && !media_policy::can_be_publicly_listed($m),
                    'État média non conforme ou inaccessible : ' . $rc);
                $mediaVerifies[$id] = ['code' => $rc, 'mediaid' => $id, 'uuid_media' => $uuid,
                    'empreinte_ligne' => $sha, 'cours_lies' => $md['cours_lies'] ?? []];
            }
            $identite = $mediaVerifies[$id];
            uckk_collections_garde($identite['code'] === $rc && $identite['uuid_media'] === $uuid
                && $identite['empreinte_ligne'] === $sha
                && in_array($code, $identite['cours_lies'], true)
                && (!isset($codesRC[$rc]) || $codesRC[$rc] === $id),
                'Identité ou rattachement du média contradictoire : ' . $code . '/' . $rc);
            $codesRC[$rc] = $id;
            $nbLiens++;
            $nbAncrages += count($sections);
            $ressources[] = ['code' => $rc, 'mediaid' => $id, 'uuid_media' => $uuid,
                'empreinte_ligne' => $sha, 'ancrages' => array_keys($sections),
                'metadata' => ['gestionnaire' => 'uckk.editorial.collections.v3', 'cours' => $code,
                    'courseid_cible' => $coursid, 'ressource' => $rc, 'uuid_media' => $uuid,
                    'ancrages' => array_keys($sections), 'role' => 'ressource_pedagogique']];
        }
        $plan[$code] = ['code' => $code, 'titre' => $c['titre'], 'courseid_cible' => $coursid,
            // La liste interne des collections ne filtre pas toutes les enveloppes
            // selon les permissions. Ne jamais inclure de matière dans ces champs.
            'titre_collection' => 'UCKK — ' . $code . ' — Ressources V3 (préparation)',
            'description' => 'Ensemble documentaire en préparation.',
            'metadata' => ['gestionnaire' => 'uckk.editorial.collections.v3', 'cours' => $code,
                'courseid_cible' => $coursid, 'ressources' => array_column($ressources, 'code'),
                'etat_editorial' => 'a_valider', 'langue' => 'fr'],
            'ressources' => $ressources, 'collectionid' => null];
    }
    ksort($plan);
    uckk_collections_garde($nbLiens === 347 && count($codesRC) === 102 && count($mediaVerifies) === 102
        && $nbAncrages === 418, 'Totaux de couverture différents du registre de relations V3.');
    $collections = $DB->get_records('uckkarchive_media_collection', [], 'id ASC');
    $membresTotal = $DB->count_records('uckkarchive_media_collection_item');
    $total = count($collections);
    uckk_collections_garde(in_array($total, [0, 71], true)
        && $membresTotal === ($total ? 347 : 0),
        'Collections ou jonctions existantes hors du lot complet : aucun ajout, aucune fusion.');
    $deja = [];
    foreach ($collections as $collection) {
        $md = json_decode((string)$collection->metadata, true, 512, JSON_THROW_ON_ERROR);
        $code = (string)($md['cours'] ?? '');
        uckk_collections_garde(($md['gestionnaire'] ?? '') === 'uckk.editorial.collections.v3'
            && isset($plan[$code]) && !isset($deja[$code]), 'Collection inconnue, modifiée ou dupliquée.');
        $deja[$code] = true;
        $plan[$code] = uckk_collections_lire($collection, $plan[$code], $operateurid, $hote);
    }
    $signature = hash('sha256', uckk_collections_json($plan));
    return ['action' => $total ? 'deja_integre' : 'a_creer', 'cours' => $plan,
        'nombre_collections' => count($plan), 'nombre_liaisons' => $nbLiens,
        'nombre_ancrages' => $nbAncrages, 'signature' => $signature, 'entrees' => $entrees];
}

/**
 * Mutation en transaction externe uniquement. Le plan intégral est reconstitué
 * avant la première écriture, puis les 418 lignes ajoutées sont relues.
 */
function uckk_collections_apply(array $plan, int $operateurid = 2): array {
    global $DB;
    uckk_collections_garde(method_exists($DB, 'is_transaction_started') && $DB->is_transaction_started(),
        'Transaction externe obligatoire pour les collections.');
    $controle = uckk_collections_plan($plan['entrees'], $operateurid);
    uckk_collections_garde(hash_equals((string)$plan['signature'], $controle['signature'])
        && $plan['action'] === $controle['action'],
        'État des collections différent du contrôle initial.');
    if ($controle['action'] === 'deja_integre') {
        return $controle;
    }
    foreach ($controle['cours'] as $c) {
        $collection = media_collection::create([
            'archiveid' => 1, 'courseid' => 2, 'cmid' => 3, 'contextid' => 35, 'libraryid' => 1,
            'title' => $c['titre_collection'], 'description' => $c['description'],
            'visibility' => 'restricted', 'status' => 'draft', 'metadata' => $c['metadata'],
        ], $operateurid);
        $id = (int)$collection->id;
        uckk_collections_garde($id > 0 && !$DB->record_exists('uckkarchive_media_collection_item', ['collectionid' => $id]),
            'Collection nouvelle invalide ou déjà pourvue de membres.');
        foreach ($c['ressources'] as $index => $r) {
            // add_media réalise un upsert. Interdire impérativement son chemin de mise à jour.
            uckk_collections_garde(!$DB->record_exists('uckkarchive_media_collection_item',
                ['collectionid' => $id, 'mediaid' => $r['mediaid']]), 'Jonction concurrente détectée.');
            $membership = media_collection::add_media($id, $r['mediaid'], $operateurid, $index + 1, $r['metadata']);
            uckk_collections_garde((int)$membership->id > 0 && (int)$membership->collectionid === $id
                && (int)$membership->mediaid === $r['mediaid'], 'Jonction native différente de la demande.');
        }
    }
    $apres = uckk_collections_plan($plan['entrees'], $operateurid);
    uckk_collections_garde($apres['action'] === 'deja_integre' && $apres['nombre_collections'] === 71
        && $apres['nombre_liaisons'] === 347, 'Validation transactionnelle des collections incomplète.');
    $apres['action'] = 'cree';
    return $apres;
}
