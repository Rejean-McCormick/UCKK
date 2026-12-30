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
/** Les banques privées vides du questionnaire sont une initialisation native, pas des questions nouvelles. */
function uq_categories_snapshot(): array {
    global $DB;
    $out=[];
    $rs=$DB->get_recordset('question_categories',[],'id ASC');
    try {
        foreach ($rs as $row) {
            $v=get_object_vars($row); ksort($v);
            $out[(int)$row->id]=['contextid'=>(int)$row->contextid,'parent'=>(int)$row->parent,
                'sha256'=>hash('sha256',bq_json($v))];
        }
    } finally { $rs->close(); }
    return $out;
}
/** Autorise seulement un sommet et une catégorie vide, dans chaque contexte des quiz visés. */
function uq_categories_reconcilier(array $avant,array $contextes): array {
    global $DB;
    $apres=uq_categories_snapshot();
    foreach ($avant as $id=>$row) {
        bq_exige(($apres[$id]??null)===$row,'Catégorie préexistante modifiée ou absente : '.$id);
    }
    $ajouts=array_diff_key($apres,$avant);
    $parContexte=[];
    foreach ($ajouts as $id=>$row) {
        $ctxid=$row['contextid'];
        bq_exige(in_array($ctxid,$contextes,true),'Nouvelle catégorie hors contexte des questionnaires : '.$id.' / '.$ctxid);
        $ctx=$DB->get_record('context',['id'=>$ctxid,'contextlevel'=>CONTEXT_MODULE],'*',MUST_EXIST);
        $cm=$DB->get_record('course_modules',['id'=>(int)$ctx->instanceid],'*',MUST_EXIST);
        $mod=$DB->get_record('modules',['id'=>(int)$cm->module],'id,name',MUST_EXIST);
        bq_exige($mod->name==='quiz','Nouvelle catégorie dans un module non questionnaire : '.$id);
        bq_exige(!$DB->record_exists('question_bank_entries',['questioncategoryid'=>$id]),
            'Une nouvelle catégorie native contient des questions : '.$id);
        if ($row['parent']!==0) {
            $parent=$apres[$row['parent']]??null;
            bq_exige($parent && $parent['contextid']===$ctxid && $parent['parent']===0,
                'Parent de catégorie locale non reconnu : '.$id);
        }
        $parContexte[$ctxid][]=$id;
    }
    foreach ($parContexte as $ctxid=>$ids) {
        $local=array_filter($apres,fn($c)=>$c['contextid']===$ctxid);
        $tops=array_filter($local,fn($c)=>$c['parent']===0);
        bq_exige(count($ids)<=2 && count($local)<=2 && count($tops)===1,
            'Arborescence privée native inattendue : contexte '.$ctxid);
    }
    return ['instantane'=>$apres,'ajouts'=>array_keys($ajouts)];
}

/** Vérifier les réglages antérieurs de notation sans bloquer le réordonnancement technique. */
function uq_grade_snapshot(int $cid): array {
    global $DB;
    $out=['grade_items'=>[],'grade_categories'=>[]];
    foreach (array_keys($out) as $t) {
        foreach ($DB->get_records($t,['courseid'=>$cid],'id ASC') as $id=>$row) {
            $v=get_object_vars($row);
            unset($v['timemodified'],$v['needsupdate'],$v['sortorder']);
            ksort($v);
            $out[$t][(int)$id]=['row'=>$row,'sha256'=>hash('sha256', bq_json($v))];
        }
    }
    return $out;
}
function uq_grade_check(int $cid, int $qid, array $before): array {
    global $DB;
    $after=uq_grade_snapshot($cid);
    foreach ($before as $t=>$rows) {
        foreach ($rows as $id=>$x) {
            bq_exige(isset($after[$t][$id]),'Un élément de notation préexistant a disparu : '.$t.' / '.$id);
            // Les totaux de cours/catégorie peuvent être recalculés par le moteur natif.
            // Les réglages des autres activités ne doivent pas changer.
            if ($t==='grade_items' && in_array((string)$x['row']->itemtype,['course','category'],true)) continue;
            bq_exige($after[$t][$id]['sha256']===$x['sha256'],'Réglages de notation préexistants modifiés : '.$t.' / '.$id);
        }
    }
    $created=[];
    foreach (array_diff_key($after['grade_items'],$before['grade_items']) as $id=>$x) {
        $g=$x['row'];
        $quizitem=(string)$g->itemtype==='mod' && (string)$g->itemmodule==='quiz' &&
            (int)$g->iteminstance===$qid && (int)$g->gradetype===(int)GRADE_TYPE_NONE;
        $cat=$after['grade_categories'][(int)$g->iteminstance]['row']??null;
        $nativeTotal=in_array((string)$g->itemtype,['course','category'],true) && empty($g->itemmodule) &&
            $cat && (int)$cat->courseid===$cid && empty($g->calculation) && empty($g->weightoverride);
        bq_exige(($quizitem || $nativeTotal) && !$DB->record_exists('grade_grades',['itemid'=>$id]),
            'Nouvel élément de notation inattendu : '.$id);
        $created[]=['id'=>$id,'type'=>$g->itemtype,'grade_type'=>(int)$g->gradetype,'technique_sans_note'=>true];
    }
    foreach (array_diff_key($after['grade_categories'],$before['grade_categories']) as $id=>$x) {
        $c=$x['row'];
        bq_exige(empty($before['grade_categories']) && empty($c->parent) && (int)$c->courseid===$cid,
            'Nouvelle catégorie de notes inattendue : '.$id);
    }
    foreach ($DB->get_records('grade_items',['courseid'=>$cid,'itemmodule'=>'quiz','iteminstance'=>$qid]) as $g) {
        bq_exige((int)$g->gradetype===(int)GRADE_TYPE_NONE && !$DB->record_exists('grade_grades',['itemid'=>$g->id]),
            'Une note de cours est associée au questionnaire.');
    }
    return $created;
}

$r=['mode'=>$argv[1]??'', 'succes'=>false, 'action'=>'bloque', 'phase'=>'Arguments',
    'decision'=>'Questionnaires formatifs masqués, correction manuelle, note de cours nulle. Aucun changement des droits.',
    'questionnaires_crees_confirmes'=>0,'liaisons_creees_confirmees'=>0,'questionnaires_valides'=>[]];
$tx=null; $lock=null;
try {
    bq_exige($argc===8,'Arguments CLI incomplets.');
    [, $mode,$root,$v3,$archiveArg,$opArg,$signatureArg,$recuBanques]=$argv;
    bq_exige(in_array($mode,['controle','appliquer'],true) && ctype_digit($archiveArg) && ctype_digit($opArg),'Arguments invalides.');
    bq_exige($mode==='controle' ? (in_array((int)$archiveArg,[0,1],true) && in_array((int)$opArg,[0,2],true)) :
        ((int)$archiveArg===1 && (int)$opArg===2 && preg_match('/^[a-f0-9]{64}$/D',$signatureArg)===1),'Périmètre non confirmé.');
    $r['phase']='Corpus et reçu des 812 questions';
    $production=dirname($v3); $questionsDir=$production.'/cours-v2/integration-questions';
    $planData=json_decode(bq_charge(__DIR__.'/QUESTIONNAIRES_FR.json','f1cc5ed8bfacedfe3d123cba2e502faa22c2d9f3c5a976f631da8ef09815c71d'),true,512,JSON_THROW_ON_ERROR);
    $banks=json_decode(bq_charge($questionsDir.'/QUESTIONS_FR.json',$planData['source_sha256']),true,512,JSON_THROW_ON_ERROR)['banques'];
    bq_charge($questionsDir.'/banques_fr.php','b6068fe6678b8761f1b54f851ca6393676de4e694258c7a5b1b72178a1334f03');
    bq_charge($questionsDir.'/import_questions_fr.php','4f2a48bcd7c2d56067716c2214e3e752963ad81c26d45ea082eb1eb881153751');
    bq_exige(is_readable($recuBanques) && filesize($recuBanques)>0 && filesize($recuBanques)<20000000,'Reçu des banques introuvable.');
    $recu=json_decode(file_get_contents($recuBanques),true,512,JSON_THROW_ON_ERROR)['application']??[];
    bq_exige(($recu['succes']??false)===true && ($recu['validation_confirmee']??false)===true &&
        ($recu['signature']??'')==='85492ef009232d2e95e9e8ba43481a066168fc01be3e7dc818726e866ab46056' &&
        ($recu['banques_total']??0)===72 && ($recu['questions_total']??0)===812 && count($recu['objets']??[])===72,
        'Le reçu des 812 questions ne correspond pas à la validation confirmée.');
    $plan=[]; $sourceQuestion=[]; $bankCodes=[];
    foreach ($banks as $b) {
        bq_exige(!isset($bankCodes[$b['code']]),'Banque dupliquée.');
        $bankCodes[$b['code']]=$b;
        foreach ($b['questions'] as $q) {
            bq_exige(!isset($sourceQuestion[$q['idnumber']]),'Question source dupliquée.');
            $sourceQuestion[$q['idnumber']]=['bank'=>$b['code'],'sha256'=>$q['sha256']];
        }
    }
    $plannedQuestions=[];
    foreach ($planData['questionnaires'] as $p) {
        $code=$p['code']; $media=$p['banque_code']==='UCKK-MEDIATHEQUE';
        bq_exige(!isset($plan[$code]) && isset($bankCodes[$p['banque_code']]) &&
            $p['idnumber']==='UCKK-V2-QUIZ-'.$code && ($media ? ($p['courseid_propose']===2 && $p['section']===0 &&
            in_array($code,['UCKK-MEDIATHEQUE-TC','UCKK-MEDIATHEQUE-SOC','UCKK-MEDIATHEQUE-ARC'],true)) :
            ($p['course_shortname']===$code && $p['banque_code']===$code && $p['section']===3 && count($p['questions'])===10)), 
            'Questionnaire éditorial hors périmètre : '.$code);
        foreach ($p['questions'] as $id) {
            bq_exige(isset($sourceQuestion[$id]) && $sourceQuestion[$id]['bank']===$p['banque_code'] && !isset($plannedQuestions[$id]),'Question dupliquée ou hors banque : '.$id);
            $plannedQuestions[$id]=true;
        }
        $plan[$code]=$p;
    }
    bq_exige(count($plan)===74 && count($sourceQuestion)===812 && count($plannedQuestions)===812,'Périmètre éditorial inattendu.');
    uksort($plan,static function($a,$b) {
        $rank=static fn($s)=>str_starts_with($s,'UCKK-MEDIATHEQUE-')?2:(str_starts_with($s,'UCKK-TC')?0:1);
        return ($rank($a)<=>$rank($b)) ?: strcmp($a,$b);
    });
    $r['phase']='Instance réelle et fonds UCKK';
    bq_exige(is_file($root.'/config.php'),'Configuration Moodle absente.');
    require_once($root.'/config.php');
    global $DB,$CFG;
    bq_exige(bq_local((string)parse_url($CFG->wwwroot,PHP_URL_HOST)) && bq_local((string)$CFG->dbhost),'Hôte local non confirmé.');
    $a=$DB->get_record('uckkarchive',['id'=>1,'course'=>2],'*',MUST_EXIST);
    $m=$DB->get_record('modules',['name'=>'uckkarchive'],'id',MUST_EXIST);
    $cm=$DB->get_record('course_modules',['id'=>3,'course'=>2,'module'=>(int)$m->id,'instance'=>1],'*',MUST_EXIST);
    $ctx=$DB->get_record('context',['id'=>35,'contextlevel'=>CONTEXT_MODULE,'instanceid'=>3],'id',MUST_EXIST);
    bq_exige($a->status==='active' && $a->name==='Archive du tronc commun' && empty($cm->deletioninprogress),'Archive hôte différente.');
    $site=$DB->get_records('uckkarchive_library_site',['sitekey'=>'uckk','status'=>'active','role'=>'primary']);
    bq_exige(count($site)===1 && (int)reset($site)->libraryid===1,'Fonds UCKK non confirmé.');
    $op=$DB->get_record('user',['id'=>2,'deleted'=>0,'suspended'=>0],'*',MUST_EXIST);
    bq_exige(is_siteadmin($op),'Opérateur 2 non administrateur actif.');
    \core\session\manager::set_user($op);
    $r['archiveid']=1;$r['fonds_id']=1;$r['operateur_id']=2;
    require_once($questionsDir.'/banques_fr.php');
    require_once($questionsDir.'/import_questions_fr.php');
    require_once(__DIR__.'/quiz_natifs.php');
    require_once(__DIR__.'/liaisons_quiz.php');
    if ($mode==='appliquer') {
        $lock=\core\lock\lock_config::get_lock_factory('uckk_integration_editoriale')->get_lock('premier_lot_20261229',10);
        bq_exige((bool)$lock,'Intégration déjà en cours.');
    }
    $protected=['uckkarchive_media','uckkarchive_media_source','uckkarchive_external_work','uckkarchive_media_version',
        'uckkarchive_media_tag','uckkarchive_media_collection','uckkarchive_media_collection_item','uckkarchive_library',
        'uckkarchive_library_site','uckkarchive_library_bridge','page','assign','assign_plugin_config','assign_submission','assign_grades',
        'grade_grades','qbank','question_bank_entries','question_versions','question','qtype_essay_options',
        'quiz_attempts','quiz_grades','question_usages','question_attempts','question_set_references'];
    $tracked=array_merge($protected,['question_categories','course_modules','context','quiz','quiz_slots','quiz_sections','question_references','grade_items','grade_categories']);
    $before=bq_comptes($tracked);$r['comptes_avant']=$before;
    bq_exige($before['page']>=1207 && $before['assign']>=213 && $before['uckkarchive_media']>=234 &&
        $before['uckkarchive_media_collection']>=71 && $before['uckkarchive_media_collection_item']>=347 &&
        $before['qbank']>=72 && $before['question']>=812,'Le contenu précédemment intégré est incomplet.');
    if (in_array((string)$CFG->dbtype,['mariadb','mysqli'],true)) {
        foreach ($tracked as $t) {
            $engine=$DB->get_field_sql('SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',['t'=>$CFG->prefix.$t]);
            bq_exige(strtolower((string)$engine)==='innodb','Table non transactionnelle : '.$t);
        }
    }
    $r['phase']='Vérification des questions natives déjà intégrées';
    $bankCourses=[];$questionReceipts=[];
    foreach ($bankCodes as $code=>$b) {
        $course=$b['type']==='mediatheque'?$DB->get_record('course',['id'=>2],'*',MUST_EXIST):
            $DB->get_record('course',['shortname'=>$code,'idnumber'=>$code],'*',MUST_EXIST);
        $bn=uckk_qbank_observer_course($b,$course);
        bq_exige($bn['etat']==='deja_integre','Banque non reconnue : '.$code);
        $qu=uckk_question_observer($b,$bn);
        $old=$recu['objets'][$code]??[];
        bq_exige($qu['etat']==='deja_integre' && (int)$old['banque']['cmid']===$bn['cmid'] &&
            (int)$old['banque']['categoryid']===$bn['categoryid'] && (int)$old['banque']['contextid']===$bn['contextid'],
            'Banque différente du reçu validé : '.$code);
        foreach ($qu['questions'] as $id=>$q) {
            $oldq=$old['questions']['questions'][$id]??[];
            bq_exige(isset($oldq['questionid'],$oldq['entryid'],$oldq['versionid'],$oldq['sha256']) &&
                (int)$oldq['questionid']===$q['questionid'] && (int)$oldq['entryid']===$q['entryid'] &&
                (int)$oldq['versionid']===$q['versionid'] && $oldq['sha256']===$q['sha256'],
                'Question différente du reçu validé : '.$id);
            $questionReceipts[$id]=$q;
        }
        $bankCourses[$code]=$course;
    }
    bq_exige(count($questionReceipts)===812,'Les 812 questions ne sont pas toutes reconnues.');
    $r['questions_existantes_verifiees']=812;
    $r['phase']='Contrôle natif des questionnaires';
    $observed=[];$nExisting=0;$qExisting=0;
    foreach ($plan as $code=>$p) {
        $course=$bankCourses[$p['banque_code']];
        $native=uckk_quiz_observer($p,$course);
        $links=uckk_quiz_observer_questions($p,$native,$questionReceipts);
        $nExisting+=(int)($native['cmid']>0);
        $qExisting+=$links['nombre_questions'];
        $observed[$code]=['questionnaire'=>$native,'liaisons'=>$links];
    }
    $r['questionnaires_prevus']=74;$r['liaisons_prevues']=812;
    $r['questionnaires_deja_presents']=$nExisting;$r['liaisons_deja_presentes']=$qExisting;
    $r['questionnaires_a_creer']=74-$nExisting;$r['liaisons_a_creer']=812-$qExisting;
    $r['signature']=hash('sha256',bq_json(['corpus'=>$planData['bilan'],'comptes'=>$before,'observations'=>$observed]));
    $r['phase']='Contrôle terminé';
    if ($mode==='controle' || $qExisting===812) {
        $r['succes']=true;$r['action']=$qExisting===812?'deja_integre':'a_creer';
        if ($qExisting===812) {$r['questionnaires_total']=74;$r['liaisons_total']=812;$r['objets']=$observed;}
        if ($lock) $lock->release();
        bq_fin($r,0);
    }
    bq_exige(hash_equals($r['signature'],$signatureArg),'Le plan a changé depuis le contrôle.');
    $originalHashes=[];
    foreach ($protected as $t) $originalHashes[$t]=bq_hash_table($t);
    $beforeProtected=array_intersect_key($before,array_flip($protected));
    $categoriesInitiales=uq_categories_snapshot();
    $categoriesCourantes=$categoriesInitiales;
    $r['categories_privees_vides_creees_confirmees']=0;
    $r['elements_techniques_carnet_crees']=[];
    $receipts=[];
    foreach ($plan as $code=>$p) {
        $r['phase']='Questionnaire '.$code;
        $course=$bankCourses[$p['banque_code']];
        if ($observed[$code]['liaisons']['etat']==='deja_integre') {
            $receipts[$code]=$observed[$code];$r['questionnaires_valides'][]=$code;continue;
        }
        $tx=$DB->start_delegated_transaction();
        try {
            $gradeBefore=uq_grade_snapshot((int)$course->id);
            $native=uckk_quiz_assurer($p,$course);
            $links=uckk_quiz_ajouter_questions($p,$native,$questionReceipts);
            $checked=uckk_quiz_observer($p,$course);
            bq_exige($checked['cmid']===$native['cmid'] && $links['nombre_questions']===count($p['questions']),'Questionnaire incomplet : '.$code);
            $technical=uq_grade_check((int)$course->id,(int)$native['instance'],$gradeBefore);
            $categoriesReconnues=uq_categories_reconcilier($categoriesCourantes,[(int)$native['contextid']]);
            $observes=bq_comptes($protected);
            $deltas=[];
            foreach ($protected as $t) {
                if ((int)$observes[$t] !== (int)$beforeProtected[$t]) {
                    $deltas[]=$t.' : '.$beforeProtected[$t].' -> '.$observes[$t];
                }
            }
            bq_exige(!$deltas,'Table protégée modifiée : '.implode('; ',$deltas));
            $tx->allow_commit();$tx=null;
        } catch (Throwable $e) {
            if ($tx && $DB->is_transaction_started()) {
                try {$tx->rollback($e);} catch(Throwable $rolled) {}
            }
            $tx=null;throw $e;
        }
        $categoriesCourantes=$categoriesReconnues['instantane'];
        $r['categories_privees_vides_creees_confirmees']+=count($categoriesReconnues['ajouts']);
        foreach ($technical as $t) $r['elements_techniques_carnet_crees'][]=$t;
        $receipts[$code]=['questionnaire'=>$checked,'liaisons'=>$links];
        $r['questionnaires_valides'][]=$code;
        $r['questionnaires_crees_confirmes']+=(int)$native['creation_module'];
        $r['liaisons_creees_confirmees']+=(int)$links['nombre_crees'];
    }
    $r['phase']='Relecture des questionnaires et des 812 références';
    $n=0;
    foreach ($plan as $code=>$p) {
        $native=uckk_quiz_observer($p,$bankCourses[$p['banque_code']]);
        $links=uckk_quiz_observer_questions($p,$native,$questionReceipts);
        bq_exige($links['etat']==='deja_integre','Questionnaire non confirmé : '.$code);
        $receipts[$code]=['questionnaire'=>$native,'liaisons'=>$links];$n+=$links['nombre_questions'];
    }
    bq_exige(count($receipts)===74 && $n===812,'Total final inattendu.');
    foreach ($protected as $t) bq_exige(bq_hash_table($t)===$originalHashes[$t],'Table protégée modifiée : '.$t);
    $quizContexts=array_map(fn($x)=>(int)$x['questionnaire']['contextid'],$receipts);
    $finalCats=uq_categories_reconcilier($categoriesInitiales,array_values($quizContexts));
    bq_exige($finalCats['instantane']===$categoriesCourantes,'Catégories modifiées depuis le dernier questionnaire validé.');
    $r['comptes_apres']=bq_comptes($tracked);
    $r['questionnaires_total']=74;$r['liaisons_total']=$n;$r['objets']=$receipts;
    $r['succes']=true;$r['action']='cree';$r['phase']='Tous les questionnaires vérifiés';
    $r['validation_confirmee']=true;
    if ($lock) $lock->release();
    bq_fin($r,0);
} catch (Throwable $e) {
    if ($tx && isset($DB) && $DB->is_transaction_started()) {
        try {$tx->rollback($e);} catch(Throwable $rolled) {}
    }
    if ($lock) $lock->release();
    $r['validation_confirmee']=false;
    $r['erreur']=($e instanceof RuntimeException || $e instanceof Error) ? substr($e->getMessage(),0,800) :
        (get_class($e).(isset($e->errorcode)?' : '.$e->errorcode:''));
    bq_fin($r,1);
}
