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

/** Empreintes des lignes préexistantes dans les tables qui accueillent des ajouts. */
function ud_snapshot(array $tables):array {
    global $DB;
    $r=[];
    foreach($tables as $t){
        $r[$t]=[];$rs=$DB->get_recordset($t,[],'id ASC');
        try {foreach($rs as $row){$v=get_object_vars($row);ksort($v);$r[$t][(int)$row->id]=hash('sha256',bq_json($v));}}
        finally {$rs->close();}
    }
    return $r;
}
function ud_preserver(array $avant,array $apres):void {
    foreach($avant as $t=>$rows)foreach($rows as $id=>$h)
        bq_exige(($apres[$t][$id]??null)===$h,'Ligne antérieure modifiée : '.$t.' / '.$id);
}
$r=['mode'=>$argv[1]??'','succes'=>false,'action'=>'bloque','phase'=>'Arguments',
    'decision'=>'Défis interactifs masqués, rétroaction immédiate, note finale de cours nulle, sans changement de droits.',
    'activites_creees_confirmees'=>0,'qcm_crees_confirmes'=>0,'liaisons_creees_confirmees'=>0,'cours_valides'=>[]];
$tx=null;$lock=null;
try {
    bq_exige($argc===8,'Arguments CLI incomplets.');
    [,$mode,$root,$v3,$archiveArg,$opArg,$signatureArg,$recuQuestionnaires]=$argv;
    bq_exige(in_array($mode,['controle','appliquer'],true)&&ctype_digit($archiveArg)&&ctype_digit($opArg),'Arguments invalides.');
    bq_exige($mode==='controle'?(in_array((int)$archiveArg,[0,1],true)&&in_array((int)$opArg,[0,2],true)):
        ((int)$archiveArg===1&&(int)$opArg===2&&preg_match('/^[a-f0-9]{64}$/D',$signatureArg)===1),'Périmètre non confirmé.');
    $r['phase']='Corpus éditorial et reçu des questionnaires';
    $production=dirname($v3);$qd=$production.'/cours-v2/integration-questions';$zd=$production.'/cours-v2/integration-questionnaires';
    $corpus=json_decode(bq_charge(__DIR__.'/DEFIS_INTERACTIFS_FR.json','a7fb6d371441e6fee471f3571a3d4d3eaf407c2fb3ad79786830d00546d612e5'),true,512,JSON_THROW_ON_ERROR);
    $matiere=json_decode(bq_charge($production.'/cours-v2/integration-matiere/MATIERE_COURS_FR.json',$corpus['source_sha256']),true,512,JSON_THROW_ON_ERROR);
    $sourceQuestions=json_decode(bq_charge($qd.'/QUESTIONS_FR.json','50ea46295ec3e3e5056ae6e8fe2995fdb5554e9cf0bd9b9591a186812e12eb4a'),true,512,JSON_THROW_ON_ERROR);
    $sourceQuiz=json_decode(bq_charge($zd.'/QUESTIONNAIRES_FR.json','f1cc5ed8bfacedfe3d123cba2e502faa22c2d9f3c5a976f631da8ef09815c71d'),true,512,JSON_THROW_ON_ERROR);
    bq_charge($qd.'/banques_fr.php','b6068fe6678b8761f1b54f851ca6393676de4e694258c7a5b1b72178a1334f03');
    bq_charge($qd.'/import_questions_fr.php','4f2a48bcd7c2d56067716c2214e3e752963ad81c26d45ea082eb1eb881153751');
    bq_charge($zd.'/quiz_natifs.php','e82598084c3fd8a5211f3903f2ed3212702fed3f062e633f2499bf05bde74c6f');
    bq_charge($zd.'/liaisons_quiz.php','36765170dfa893431224faa2d333bfe808c51c05eff6683925a5c21b1903803e');
    bq_exige(is_readable($recuQuestionnaires)&&filesize($recuQuestionnaires)>0&&filesize($recuQuestionnaires)<20000000,'Reçu des questionnaires introuvable.');
    $recu=json_decode(file_get_contents($recuQuestionnaires),true,512,JSON_THROW_ON_ERROR)['application']??[];
    bq_exige(($recu['succes']??false)===true&&($recu['validation_confirmee']??false)===true&&
        ($recu['signature']??'')==='89cb4ceac924f366dc87456459ba3d470258e9ac26f01005ff2d575578475e15'&&
        ($recu['questionnaires_total']??0)===74&&($recu['liaisons_total']??0)===812&&count($recu['objets']??[])===74,
        'Reçu des 74 questionnaires non reconnu.');
    $pages=[];$titles=[];
    foreach($matiere['cours'] as $c){$titles[$c['code']]=$c['titre'];foreach($c['pages'] as $v)$pages[$v['idnumber']]=['code'=>$c['code'],'sha256'=>$v['sha256']];}
    $lots=[];$ids=[];
    foreach($corpus['cours'] as $lot){
        $code=$lot['code'];$p=$lot['quiz'];
        bq_exige(isset($titles[$code])&&!isset($lots[$code])&&$lot['titre_cours']===$titles[$code]&&count($lot['questions'])===5&&
            $p['code']===$code&&$p['course_shortname']===$code&&$p['section']===3&&$p['idnumber']==='UCKK-V2-QCM-QUIZ-'.$code&&
            $lot['fichier_xml']==='xml/'.$code.'.xml','Défi éditorial inattendu : '.$code);
        $qid=[];
        foreach($lot['questions'] as $q){
            $id=$q['idnumber'];$src=$pages[$q['source_page_idnumber']]??null;
            bq_exige(!isset($ids[$id])&&$src&&$src['code']===$code&&$src['sha256']===$q['source_sha256']&&count($q['choix'])===3,
                'Source ou identité de QCM invalide : '.$id);
            $choices=[];$correct=0;
            foreach($q['choix'] as $a){
                bq_exige(is_bool($a['correct'])&&is_string($a['texte'])&&trim($a['texte'])!==''&&is_string($a['retroaction'])&&trim($a['retroaction'])!=='','Choix incomplet : '.$id);
                $correct+=(int)$a['correct'];$choices[]=[$a['texte'],$a['correct'],$a['retroaction']];
            }
            bq_exige($correct===1&&$q['sha256']===hash('sha256',bq_json([$q['titre'],$q['enonce'],$choices])),'Empreinte ou choix ambigu : '.$id);
            $qid[]=$id;$ids[$id]=true;
        }
        bq_exige($p['questions']===$qid,'Ordre des questions différent : '.$code);$lots[$code]=$lot;
    }
    bq_exige(count($lots)===71&&count($ids)===355&&count($titles)===71,'Périmètre éditorial inattendu.');
    uksort($lots,static function($a,$b){$rank=static fn($s)=>str_starts_with($s,'UCKK-TC')?0:1;return ($rank($a)<=>$rank($b))?:strcmp($a,$b);});
    $r['phase']='Instance Moodle réelle';
    bq_exige(is_file($root.'/config.php'),'Configuration Moodle absente.');
    require_once($root.'/config.php');
    global $DB,$CFG;
    bq_exige(bq_local((string)parse_url($CFG->wwwroot,PHP_URL_HOST))&&bq_local((string)$CFG->dbhost),'Hôte local non confirmé.');
    $a=$DB->get_record('uckkarchive',['id'=>1,'course'=>2],'*',MUST_EXIST);
    $m=$DB->get_record('modules',['name'=>'uckkarchive'],'id',MUST_EXIST);
    $cm=$DB->get_record('course_modules',['id'=>3,'course'=>2,'module'=>(int)$m->id,'instance'=>1],'*',MUST_EXIST);
    $ctx=$DB->get_record('context',['id'=>35,'contextlevel'=>CONTEXT_MODULE,'instanceid'=>3],'id',MUST_EXIST);
    bq_exige($a->status==='active'&&$a->name==='Archive du tronc commun'&&empty($cm->deletioninprogress),'Archive hôte différente.');
    $site=$DB->get_records('uckkarchive_library_site',['sitekey'=>'uckk','status'=>'active','role'=>'primary']);
    bq_exige(count($site)===1&&(int)reset($site)->libraryid===1,'Fonds UCKK non confirmé.');
    $op=$DB->get_record('user',['id'=>2,'deleted'=>0,'suspended'=>0],'*',MUST_EXIST);
    bq_exige(is_siteadmin($op),'Opérateur non reconnu.');
    \core\session\manager::set_user($op);
    $r['archiveid']=1;$r['fonds_id']=1;$r['operateur_id']=2;
    require_once($qd.'/banques_fr.php');require_once($qd.'/import_questions_fr.php');
    require_once($zd.'/quiz_natifs.php');require_once($zd.'/liaisons_quiz.php');
    require_once(__DIR__.'/importer_qcm.php');require_once(__DIR__.'/quiz_interactifs.php');require_once(__DIR__.'/liaisons_interactives.php');
    if($mode==='appliquer'){
        $lock=\core\lock\lock_config::get_lock_factory('uckk_integration_editoriale')->get_lock('premier_lot_20261229',10);
        bq_exige((bool)$lock,'Intégration déjà en cours.');
    }
    $protected=['uckkarchive_media','uckkarchive_media_source','uckkarchive_external_work','uckkarchive_media_version',
        'uckkarchive_media_tag','uckkarchive_media_collection','uckkarchive_media_collection_item','uckkarchive_library',
        'uckkarchive_library_site','uckkarchive_library_bridge','page','assign','assign_plugin_config','assign_submission','assign_grades',
        'grade_grades','qbank','qtype_essay_options','quiz_attempts','quiz_grades','question_usages','question_attempts','question_set_references'];
    $additive=['question_categories','question_bank_entries','question_versions','question','question_answers','qtype_multichoice_options',
        'quiz','quiz_slots','quiz_sections','question_references'];
    $tracked=array_merge($protected,$additive,['course_modules','context','grade_items','grade_categories']);
    $before=bq_comptes($tracked);$r['comptes_avant']=$before;
    bq_exige($before['page']>=1207&&$before['assign']>=213&&$before['uckkarchive_media']>=234&&$before['qbank']>=72&&
        $before['question']>=812&&$before['quiz']>=74&&$before['question_references']>=812,'Contenu précédent incomplet.');
    if(in_array((string)$CFG->dbtype,['mariadb','mysqli'],true))foreach($tracked as $t){
        $engine=$DB->get_field_sql('SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',['t'=>$CFG->prefix.$t]);
        bq_exige(strtolower((string)$engine)==='innodb','Table non transactionnelle : '.$t);
    }
    $r['phase']='Contrôle des banques et questionnaires précédents';
    $courses=[];$banks=[];$oldQuestions=[];
    foreach($sourceQuestions['banques'] as $b){
        $code=$b['code'];
        $course=$b['type']==='mediatheque'?$DB->get_record('course',['id'=>2],'*',MUST_EXIST):$DB->get_record('course',['shortname'=>$code,'idnumber'=>$code],'*',MUST_EXIST);
        $bn=uckk_qbank_observer_course($b,$course);
        bq_exige($bn['etat']==='deja_integre','Banque rédactionnelle non reconnue : '.$code);
        $obs=uckk_question_observer($b,$bn);
        bq_exige($obs['etat']==='deja_integre','Questions rédactionnelles non reconnues : '.$code);
        $courses[$code]=$course;$banks[$code]=$bn;
        foreach($obs['questions'] as $id=>$q)$oldQuestions[$id]=$q;
    }
    bq_exige(count($banks)===72&&count($oldQuestions)===812,'Banques rédactionnelles incomplètes.');
    foreach($sourceQuiz['questionnaires'] as $old){
        $code=$old['code'];$course=$courses[$old['banque_code']];
        $native=uckk_quiz_observer($old,$course);$links=uckk_quiz_observer_questions($old,$native,$oldQuestions);
        $rr=$recu['objets'][$code]??[];
        bq_exige($links['etat']==='deja_integre'&&$native['cmid']===(int)($rr['questionnaire']['cmid']??0)&&
            $native['instance']===(int)($rr['questionnaire']['instance']??0),'Questionnaire précédent différent : '.$code);
        foreach($links['questions'] as $id=>$l)
            bq_exige($l['slotid']===(int)($rr['liaisons']['questions'][$id]['slotid']??0)&&
                $l['referenceid']===(int)($rr['liaisons']['questions'][$id]['referenceid']??0),'Liaison précédente différente : '.$id);
    }
    $r['questionnaires_preexistants_verifies']=74;$r['questions_redactionnelles_verifiees']=812;
    $r['phase']='Préparation native des défis interactifs';
    bq_exige(class_exists('\\core_question\\category_manager')&&method_exists('\\core_question\\category_manager','add_category'),'API native des catégories indisponible.');
    uckk_qcm_liaison_api();
    $observed=[];$nQ=0;$nQuiz=0;$nLinks=0;
    foreach($lots as $code=>$lot){
        uqcm_xml($lot,__DIR__.'/'.$lot['fichier_xml']);
        $cat=uqcm_categorie($lot,$banks[$code],false);$qs=uqcm_observer($lot,$cat);
        $native=uckk_qcm_quiz_observer($lot['quiz'],$courses[$code]);
        if($qs['etat']==='deja_integre'){
            $links=uckk_qcm_quiz_observer_questions($lot['quiz'],$native,$qs['questions']);
        }else{
            bq_exige(!$native['cmid']||!$DB->record_exists('quiz_slots',['quizid'=>(int)$native['instance']]),'Activité présente sans ses QCM : '.$code);
            $links=['etat'=>'a_creer','nombre_questions'=>0,'questions'=>[]];
        }
        $nQ+=$qs['nombre_questions'];$nQuiz+=(int)($native['cmid']>0);$nLinks+=$links['nombre_questions'];
        $observed[$code]=['qcm'=>$qs,'activite'=>$native,'liaisons'=>$links];
    }
    $r['cours_prevus']=71;$r['qcm_prevus']=355;$r['activites_prevues']=71;$r['liaisons_prevues']=355;
    $r['qcm_deja_presents']=$nQ;$r['activites_deja_presentes']=$nQuiz;$r['liaisons_deja_presentes']=$nLinks;
    $r['qcm_a_creer']=355-$nQ;$r['activites_a_creer']=71-$nQuiz;$r['liaisons_a_creer']=355-$nLinks;
    $r['signature']=hash('sha256',bq_json(['corpus'=>$corpus['bilan'],'comptes'=>$before,'observations'=>$observed]));
    $r['phase']='Contrôle terminé';
    if($mode==='controle'||$nLinks===355){
        $r['succes']=true;$r['action']=$nLinks===355?'deja_integre':'a_creer';
        if($nLinks===355){$r['activites_total']=71;$r['qcm_total']=355;$r['liaisons_total']=355;$r['objets']=$observed;}
        if($lock)$lock->release();bq_fin($r,0);
    }
    bq_exige(hash_equals($r['signature'],$signatureArg),'Le plan a changé depuis le contrôle.');
    $strictHashes=[];foreach($protected as $t)$strictHashes[$t]=bq_hash_table($t);
    $strictCounts=array_intersect_key($before,array_flip($protected));
    $initialRows=ud_snapshot($additive);
    $currentCategories=$initialRows['question_categories'];
    $receipts=[];$r['categories_natives_creees_confirmees']=0;
    foreach($lots as $code=>$lot){
        $r['phase']='Défi '.$code;
        if($observed[$code]['liaisons']['etat']==='deja_integre'){
            $receipts[$code]=$observed[$code];$r['cours_valides'][]=$code;continue;
        }
        $course=$courses[$code];$bn=$banks[$code];
        $tx=$DB->start_delegated_transaction();
        try{
            $counts=bq_comptes($tracked);$gradeBefore=uq_grade_snapshot((int)$course->id);
            $cat=uqcm_categorie($lot,$bn,true);
            $qs=uqcm_importer($lot,$cat,__DIR__.'/'.$lot['fichier_xml'],$course);
            $native=uckk_qcm_quiz_assurer($lot['quiz'],$course);
            $links=uckk_qcm_quiz_ajouter_questions($lot['quiz'],$native,$qs['questions']);
            $checked=uckk_qcm_quiz_observer($lot['quiz'],$course);
            bq_exige($checked['cmid']===$native['cmid']&&$qs['nombre_questions']===5&&$links['nombre_questions']===5,'Défi incomplet : '.$code);
            $technical=uq_grade_check((int)$course->id,(int)$native['instance'],$gradeBefore);
            $now=bq_comptes($tracked);$diff=[];
            foreach($protected as $t)if((int)$now[$t]!==(int)$strictCounts[$t])$diff[]=$t.' : '.$strictCounts[$t].' -> '.$now[$t];
            bq_exige(!$diff,'Table protégée modifiée : '.implode('; ',$diff));
            $n=(int)$qs['nombre_crees'];$m=(int)$native['creation_module'];$l=(int)$links['nombre_crees'];
            $deltas=['question_bank_entries'=>$n,'question_versions'=>$n,'question'=>$n,'question_answers'=>3*$n,
                'qtype_multichoice_options'=>$n,'quiz'=>$m,'quiz_slots'=>$l,'quiz_sections'=>$m,'question_references'=>$l];
            foreach($deltas as $t=>$want)bq_exige((int)$now[$t]-(int)$counts[$t]===$want,
                'Delta inattendu '.$t.' : attendu '.$want.', observé '.((int)$now[$t]-(int)$counts[$t]));
            // Catégorie réutilisable du QCM et banque privée vide du quiz : deux effets distincts, contrôlés par contexte.
            $afterCats=ud_snapshot(['question_categories'])['question_categories'];
            ud_preserver(['question_categories'=>$currentCategories],['question_categories'=>$afterCats]);
            $addedCats=array_diff_key($afterCats,$currentCategories);
            $quizcatids=[];
            foreach($addedCats as $id=>$hash){
                $row=$DB->get_record('question_categories',['id'=>$id],'*',MUST_EXIST);
                if($id===(int)$cat->id){
                    bq_exige((int)$row->contextid===(int)$bn['contextid']&&(int)$row->parent===(int)$bn['categoryid'],'Catégorie QCM dans un autre contexte.');
                    continue;
                }
                bq_exige((int)$row->contextid===(int)$native['contextid']&&
                    !$DB->record_exists('question_bank_entries',['questioncategoryid'=>$id]),'Nouvelle catégorie hors contexte ou non vide : '.$id);
                if(!empty($row->parent)){
                    $par=$DB->get_record('question_categories',['id'=>(int)$row->parent],'*',MUST_EXIST);
                    bq_exige((int)$par->contextid===(int)$native['contextid']&&(int)$par->parent===0,'Parent privé inattendu.');
                }
                $quizcatids[]=$id;
            }
            bq_exige(count($quizcatids)<=2&&count($addedCats)<=3,'Nombre de catégories locales inattendu.');
            $tx->allow_commit();$tx=null;
        }catch(Throwable $e){
            if($tx&&$DB->is_transaction_started()){try{$tx->rollback($e);}catch(Throwable $rolled){}}
            $tx=null;throw $e;
        }
        $currentCategories=$afterCats;
        $r['categories_natives_creees_confirmees']+=count($addedCats);
        $r['qcm_crees_confirmes']+=$n;$r['activites_creees_confirmees']+=$m;$r['liaisons_creees_confirmees']+=$l;
        $r['cours_valides'][]=$code;$receipts[$code]=['qcm'=>$qs,'activite'=>$checked,'liaisons'=>$links];
    }
    $r['phase']='Relecture finale et préservation';
    $qtotal=0;$ltotal=0;
    foreach($lots as $code=>$lot){
        $bn=$banks[$code];$cat=uqcm_categorie($lot,$bn,false);$qs=uqcm_observer($lot,$cat);
        $native=uckk_qcm_quiz_observer($lot['quiz'],$courses[$code]);$links=uckk_qcm_quiz_observer_questions($lot['quiz'],$native,$qs['questions']);
        bq_exige($qs['etat']==='deja_integre'&&$links['etat']==='deja_integre','Défi non confirmé : '.$code);
        $qtotal+=$qs['nombre_questions'];$ltotal+=$links['nombre_questions'];$receipts[$code]=['qcm'=>$qs,'activite'=>$native,'liaisons'=>$links];
    }
    bq_exige(count($receipts)===71&&$qtotal===355&&$ltotal===355,'Total final inattendu.');
    foreach($protected as $t)bq_exige(bq_hash_table($t)===$strictHashes[$t],'Table protégée modifiée : '.$t);
    ud_preserver($initialRows,ud_snapshot($additive));
    $r['comptes_apres']=bq_comptes($tracked);$r['qcm_total']=$qtotal;$r['liaisons_total']=$ltotal;$r['activites_total']=71;
    $r['objets']=$receipts;$r['succes']=true;$r['action']='cree';$r['validation_confirmee']=true;$r['phase']='Tous les défis interactifs vérifiés';
    if($lock)$lock->release();bq_fin($r,0);
}catch(Throwable $e){
    if($tx&&isset($DB)&&$DB->is_transaction_started()){try{$tx->rollback($e);}catch(Throwable $rolled){}}
    if($lock)$lock->release();$r['validation_confirmee']=false;
    $r['erreur']=($e instanceof RuntimeException||$e instanceof Error)?substr($e->getMessage(),0,800):(get_class($e).(isset($e->errorcode)?' : '.$e->errorcode:''));
    bq_fin($r,1);
}
