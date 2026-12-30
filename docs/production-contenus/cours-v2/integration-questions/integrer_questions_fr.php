<?php
declare(strict_types=1);
define('CLI_SCRIPT', true);
ob_start();
function bq_exige(bool $ok, string $message): void {
    if (!$ok) throw new RuntimeException($message);
}
function bq_json($v): string {
    return json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}
function bq_charge(string $p, string $sha): string {
    bq_exige(is_readable($p) && hash_file('sha256', $p) === $sha, 'Source absente ou modifiée : '.basename($p));
    $s = file_get_contents($p);
    bq_exige(is_string($s), 'Lecture impossible.');
    return $s;
}
function bq_local(string $host): bool {
    return in_array(strtolower(trim($host, '[] ')), ['localhost','127.0.0.1','::1'], true);
}
function bq_hash_table(string $table): string {
    global $DB;
    $h = hash_init('sha256');
    $rs = $DB->get_recordset($table, [], 'id ASC');
    try {
        foreach ($rs as $row) {
            $fields = get_object_vars($row); ksort($fields);
            hash_update($h, bq_json($fields)."\n");
        }
    } finally { $rs->close(); }
    return hash_final($h);
}
function bq_comptes(array $tables): array {
    global $DB;
    $o = [];
    foreach ($tables as $t) $o[$t] = $DB->count_records($t);
    return $o;
}
function bq_fin(array $r, int $exit): void {
    while (ob_get_level()) ob_end_clean();
    echo bq_json($r).PHP_EOL;
    exit($exit);
}
$r = ['mode'=>$argv[1]??'', 'succes'=>false, 'action'=>'bloque', 'phase'=>'Arguments',
    'decision'=>'Banques réservées aux droits natifs ; aucun questionnaire, aucune inscription ou publication.',
    'banques_creees_confirmees'=>0, 'questions_creees_confirmees'=>0, 'banques_validees'=>[]];
$tx = null; $lock = null;
try {
    bq_exige($argc===8, 'Arguments CLI incomplets.');
    [, $mode, $root, $v3, $archiveArg, $opArg, $signatureArg, $recuActivites] = $argv;
    bq_exige(in_array($mode,['controle','appliquer'],true) && ctype_digit($archiveArg) && ctype_digit($opArg), 'Arguments invalides.');
    bq_exige($mode==='controle' ? (in_array((int)$archiveArg,[0,1],true) && in_array((int)$opArg,[0,2],true)) :
        ((int)$archiveArg===1 && (int)$opArg===2 && preg_match('/^[a-f0-9]{64}$/D',$signatureArg)===1), 'Périmètre non confirmé.');
    $r['phase'] = 'Sources pédagogiques et dernier reçu';
    $production = dirname($v3);
    $bundle = json_decode(bq_charge(__DIR__.'/QUESTIONS_FR.json','50ea46295ec3e3e5056ae6e8fe2995fdb5554e9cf0bd9b9591a186812e12eb4a'), true, 512, JSON_THROW_ON_ERROR);
    $matiere = json_decode(bq_charge($production.'/cours-v2/integration-matiere/MATIERE_COURS_FR.json', $bundle['source_sha256']['matiere']), true, 512, JSON_THROW_ON_ERROR);
    $mediaSources = [
        'BANQUE_QUESTIONS.md'=>bq_charge($v3.'/BANQUE_QUESTIONS.md',$bundle['source_sha256']['banque_mediatheque']),
        'CORRIGES.md'=>bq_charge($v3.'/CORRIGES.md',$bundle['source_sha256']['corriges_mediatheque'])];
    bq_exige(is_readable($recuActivites) && filesize($recuActivites)>0 && filesize($recuActivites)<20000000, 'Reçu des devoirs introuvable.');
    $recu = json_decode(file_get_contents($recuActivites), true, 512, JSON_THROW_ON_ERROR)['application']??[];
    bq_exige(($recu['succes']??false)===true && ($recu['signature']??'')==='150dea776b171eb646b7e4611afb96f2b5a558387df54c68e9b9ab4d37d40899' &&
        ($recu['cours_complets']??0)===71 && ($recu['devoirs_total']??0)===213, 'Le dernier reçu de devoirs ne correspond pas au succès confirmé.');
    $coursesources = [];
    foreach ($matiere['cours'] as $c) {
        $pages=[];
        foreach ($c['pages'] as $p) $pages[$p['idnumber']]=$p;
        $coursesources[$c['code']]=['titre'=>$c['titre'],'sha256'=>$c['sha256'],'pages'=>$pages];
    }
    bq_exige(count($bundle['banques'])===72 && count($coursesources)===71, 'Périmètre éditorial inattendu.');
    $banks=[]; $questionids=[]; $questioncount=0;
    foreach ($bundle['banques'] as $b) {
        $code=$b['code']; $isMedia=$b['type']==='mediatheque';
        bq_exige(!isset($banks[$code]) && ($isMedia ? $code==='UCKK-MEDIATHEQUE' : isset($coursesources[$code])) &&
            count($b['questions'])===($isMedia?102:10) && $b['fichier_xml']==='xml/'.$code.'.xml', 'Banque éditoriale inattendue : '.$code);
        foreach ($b['questions'] as $q) {
            $s=$q['source']; $id=$q['idnumber'];
            bq_exige(!isset($questionids[$id]) && hash('sha256',$q['enonce']."\0".$q['corrige'])===$q['sha256'], 'Identité ou empreinte de question invalide : '.$id);
            if ($isMedia) {
                bq_exige($s['type']==='question_mediatheque' && preg_match('~^fiches/(TC|SOC|ARC)/RC-[A-Z]+-[0-9]+\.md$~D',$s['fiche'])===1, 'Fiche hors périmètre.');
                bq_charge($v3.'/'.$s['fiche'],$s['sha256_fiche']);
            } else {
                bq_exige($s['type']==='exercice_v2' && $s['course_code']===$code && $s['source_cours_sha256']===$coursesources[$code]['sha256'], 'Source cours divergente : '.$id);
            }
            foreach (['enonce','corrige'] as $k) {
                $ref=$s[$k];
                if ($isMedia) {
                    $text=$mediaSources[$ref['fichier']]??'';
                    $sha=$ref['sha256_fichier'];
                } else {
                    $p=$coursesources[$code]['pages'][$ref['idnumber']]??[];
                    $text=$p['contenu']??''; $sha=$ref['sha256_page'];
                }
                bq_exige(hash('sha256',$text)===$sha &&
                    $ref['debut_octet']>=0 && $ref['fin_octet']>$ref['debut_octet'] &&
                    substr($text,$ref['debut_octet'],$ref['fin_octet']-$ref['debut_octet'])===$q[$k], 'Source du texte divergente : '.$id);
            }
            $questionids[$id]=true; ++$questioncount;
        }
        $banks[$code]=$b;
    }
    bq_exige($questioncount===812, 'Nombre de questions inattendu.');
    // Le tronc commun ouvre le traitement, la médiathèque le termine.
    uksort($banks, static function($x,$y) {
        $rank=static fn($s)=>$s==='UCKK-MEDIATHEQUE'?2:(str_starts_with($s,'UCKK-TC')?0:1);
        return ($rank($x)<=>$rank($y)) ?: strcmp($x,$y);
    });
    $r['phase']='Instance Moodle et droits';
    bq_exige(is_file($root.'/config.php'), 'Configuration Moodle absente.');
    require_once($root.'/config.php');
    global $DB, $CFG;
    bq_exige(bq_local((string)parse_url($CFG->wwwroot, PHP_URL_HOST)) && bq_local((string)$CFG->dbhost), 'Hôte réel local non confirmé.');
    $a=$DB->get_record('uckkarchive',['id'=>1,'course'=>2],'*',MUST_EXIST);
    $m=$DB->get_record('modules',['name'=>'uckkarchive'],'id',MUST_EXIST);
    $cm=$DB->get_record('course_modules',['id'=>3,'course'=>2,'module'=>(int)$m->id,'instance'=>1],'*',MUST_EXIST);
    $ctx=$DB->get_record('context',['id'=>35,'contextlevel'=>CONTEXT_MODULE,'instanceid'=>3],'id',MUST_EXIST);
    bq_exige($a->status==='active' && $a->name==='Archive du tronc commun' && empty($cm->deletioninprogress), 'Archive hôte différente.');
    $site=$DB->get_records('uckkarchive_library_site',['sitekey'=>'uckk','status'=>'active','role'=>'primary']);
    bq_exige(count($site)===1 && (int)reset($site)->libraryid===1,'Fonds UCKK non confirmé.');
    $op=$DB->get_record('user',['id'=>2,'deleted'=>0,'suspended'=>0],'*',MUST_EXIST);
    bq_exige(is_siteadmin($op), 'Opérateur 2 non administrateur actif.');
    \core\session\manager::set_user($op);
    $r['archiveid']=1; $r['fonds_id']=1; $r['operateur_id']=2;
    require_once(__DIR__.'/banques_fr.php');
    require_once(__DIR__.'/import_questions_fr.php');
    if ($mode==='appliquer') {
        $lock=\core\lock\lock_config::get_lock_factory('uckk_integration_editoriale')->get_lock('premier_lot_20261229',10);
        bq_exige((bool)$lock,'Intégration déjà en cours.');
    }
    $protected=['uckkarchive_media','uckkarchive_media_source','uckkarchive_external_work','uckkarchive_media_version',
        'uckkarchive_media_tag','uckkarchive_media_collection','uckkarchive_media_collection_item','uckkarchive_library',
        'uckkarchive_library_site','uckkarchive_library_bridge','page','assign','assign_plugin_config','assign_submission',
        'assign_grades','grade_grades','quiz','quiz_slots','question_references'];
    $tracked=array_merge($protected,['course_modules','qbank','question_categories','question_bank_entries','question_versions',
        'question','qtype_essay_options','context','grade_items','grade_categories']);
    $r['phase']='Qualification native des 72 banques';
    $before=bq_comptes($tracked);
    $r['comptes_avant']=$before;
    bq_exige($before['page']>=1207 && $before['assign']>=213 && $before['uckkarchive_media']>=234 &&
        $before['uckkarchive_media_collection']>=71 && $before['uckkarchive_media_collection_item']>=347,
        'Le contenu intégré précédemment est incomplet.');
    foreach ($tracked as $t) {
        if (in_array((string)$CFG->dbtype,['mariadb','mysqli'],true)) {
            $engine=$DB->get_field_sql('SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',['t'=>$CFG->prefix.$t]);
            bq_exige(strtolower((string)$engine)==='innodb','Table non transactionnelle : '.$t);
        }
    }
    $courses=[]; $plan=[]; $existing=0; $bankExisting=0;
    foreach ($banks as $code=>$b) {
        if ($b['type']==='mediatheque') $course=$DB->get_record('course',['id'=>2],'*',MUST_EXIST);
        else {
            $course=$DB->get_record('course',['shortname'=>$code,'idnumber'=>$code],'*',MUST_EXIST);
            bq_exige($course->format==='uckk' && $course->fullname===$coursesources[$code]['titre'], 'Cours hors catalogue : '.$code);
        }
        $courses[$code]=$course;
        uckk_question_verifier_xml($b,__DIR__.'/'.$b['fichier_xml']);
        $bn=uckk_qbank_observer_course($b,$course);
        $qu=$bn['categoryid']?uckk_question_observer($b,$bn):['etat'=>'a_creer','nombre_questions'=>0,'questions'=>[]];
        $existing+=$qu['nombre_questions']; $bankExisting+=(int)($bn['cmid']>0);
        $plan[$code]=['banque'=>$bn,'questions'=>$qu];
    }
    $r['banques_prevues']=72; $r['questions_prevues']=812; $r['questions_cours']=710; $r['questions_mediatheque']=102;
    $r['banques_deja_presentes']=$bankExisting; $r['questions_deja_presentes']=$existing;
    $r['banques_a_creer']=72-$bankExisting; $r['questions_a_creer']=812-$existing;
    $r['signature']=hash('sha256',bq_json(['corpus'=>$bundle['bilan'],'comptes'=>$before,'plan'=>$plan]));
    $r['phase']='Contrôle terminé';
    if ($mode==='controle' || $existing===812) {
        $r['succes']=true; $r['action']=$existing===812?'deja_integre':'a_creer';
        if ($existing===812) {$r['banques_total']=72; $r['questions_total']=812; $r['objets']=$plan;}
        if ($lock) $lock->release();
        bq_fin($r,0);
    }
    bq_exige(hash_equals($r['signature'],$signatureArg),'Le plan a changé depuis le contrôle.');
    $originalHashes=[];
    foreach ($protected as $t) $originalHashes[$t]=bq_hash_table($t);
    $beforeProtected=array_intersect_key($before,array_flip($protected));
    $receipts=[];
    foreach ($banks as $code=>$b) {
        $r['phase']='Banque '.$code;
        $course=$courses[$code];
        if ($plan[$code]['questions']['etat']==='deja_integre') {
            $receipts[$code]=$plan[$code]; $r['banques_validees'][]=$code; continue;
        }
        $tx=$DB->start_delegated_transaction();
        try {
            $bn=uckk_qbank_assurer($b,$course);
            $qu=uckk_question_importer($b,$bn,__DIR__.'/'.$b['fichier_xml'],$course);
            bq_exige($qu['nombre_questions']===count($b['questions']), 'Import incomplet : '.$code);
            bq_exige(bq_comptes($protected)===$beforeProtected, 'Une table hors du périmètre a changé.');
            // Une banque native ne doit pas acquérir d'élément de notation.
            bq_exige(!$DB->record_exists('grade_items',['courseid'=>(int)$course->id,'itemmodule'=>'qbank','iteminstance'=>$bn['instance']]),
                'La banque a acquis un élément de notation inattendu.');
            $tx->allow_commit(); $tx=null;
        } catch (Throwable $e) {
            if ($tx && $DB->is_transaction_started()) {
                try {$tx->rollback($e);} catch(Throwable $rolled) {}
            }
            $tx=null;
            throw $e;
        }
        $receipts[$code]=['banque'=>$bn,'questions'=>$qu];
        $r['banques_validees'][]=$code;
        $r['banques_creees_confirmees']+=(int)$bn['creation_module'];
        $r['questions_creees_confirmees']+=$qu['nombre_crees'];
    }
    $r['phase']='Relecture des 812 questions et contrôles de préservation';
    $n=0;
    foreach ($banks as $code=>$b) {
        $bn=uckk_qbank_observer_course($b,$courses[$code]);
        $qu=uckk_question_observer($b,$bn);
        bq_exige($bn['etat']==='deja_integre' && $qu['etat']==='deja_integre', 'Banque non confirmée : '.$code);
        $receipts[$code]=['banque'=>$bn,'questions'=>$qu]; $n+=$qu['nombre_questions'];
    }
    bq_exige($n===812 && count($receipts)===72, 'Total final inattendu.');
    foreach ($protected as $t) bq_exige(bq_hash_table($t)===$originalHashes[$t], 'Table préexistante modifiée : '.$t);
    $r['comptes_apres']=bq_comptes($tracked);
    $r['banques_total']=72; $r['questions_total']=$n; $r['objets']=$receipts;
    $r['succes']=true; $r['action']='cree'; $r['phase']='Toutes les banques vérifiées';
    $r['validation_confirmee']=true;
    if ($lock) $lock->release();
    bq_fin($r,0);
} catch (Throwable $e) {
    if ($tx && isset($DB) && $DB->is_transaction_started()) {
        try {$tx->rollback($e);} catch(Throwable $rolled) {}
    }
    if ($lock) $lock->release();
    $r['validation_confirmee']=false;
    $r['erreur']=$e instanceof RuntimeException ? substr($e->getMessage(),0,500) : (get_class($e).(isset($e->errorcode)?' : '.$e->errorcode:''));
    bq_fin($r,1);
}
