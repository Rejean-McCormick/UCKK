<?php
declare(strict_types=1);
define('CLI_SCRIPT',true);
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
function port_snapshot(array $fixed,array $additive,array $cids):array {
    global $DB;
    $ret=['fixes'=>[],'additifs'=>[],'ordre'=>[]];
    foreach($fixed as $t)$ret['fixes'][$t]=bq_hash_table($t);
    foreach($additive as $t){
        $rows=[];
        foreach($DB->get_records($t,[],'id ASC') as $id=>$o){
            $omit=(in_array($t,['grade_items','grade_categories'],true)&&isset($cids[(int)$o->courseid]))?['sortorder','needsupdate','timemodified']:[];
            $rows[(int)$id]=uckk_matiere_hash_record($o,$omit);
        }
        $ret['additifs'][$t]=$rows;
    }
    foreach($cids as $cid=>$v){
        $rows=$DB->get_records('grade_items',['courseid'=>$cid],'sortorder ASC, id ASC','id,sortorder');
        $ret['ordre'][$cid]=array_map('intval',array_keys($rows));
    }
    return $ret;
}
function port_preserver(array $a,array $b,array $new):void {
    foreach($a['fixes'] as $t=>$h)bq_exige($b['fixes'][$t]===$h,'Table protégée modifiée : '.$t);
    foreach($a['additifs'] as $t=>$rows){
        foreach($rows as $id=>$h)bq_exige(($b['additifs'][$t][$id]??null)===$h,'Ligne préexistante modifiée : '.$t.'/'.$id);
        $ids=array_keys(array_diff_key($b['additifs'][$t],$rows));$att=$new[$t]??[];
        sort($ids,SORT_NUMERIC);sort($att,SORT_NUMERIC);
        bq_exige($ids===$att,'Nouvelles lignes inattendues : '.$t.' ; attendues '.count($att).' ; observées '.count($ids));
    }
    foreach($a['ordre'] as $cid=>$ids){
        $apres=array_values(array_filter($b['ordre'][$cid],static fn($i)=>isset($a['additifs']['grade_items'][$i])));
        bq_exige($apres===$ids,'Ordre des éléments de note préexistants modifié : '.$cid);
    }
}
$r=['mode'=>$argv[1]??'','succes'=>false,'action'=>'bloque','phase'=>'Arguments',
    'decision'=>'Trois simulations et une synthèse transversale masquées, sans note, échéance, attribution ni modification des droits.',
    'pages_creees_confirmees'=>0,'devoirs_crees_confirmes'=>0,'cours_valides'=>[]];
$tx=null;$lock=null;
try {
    bq_exige($argc===8,'Arguments CLI incomplets.');
    [,$mode,$root,$v3,$archiveArg,$opArg,$signatureArg,$recuPortefeuille]=$argv;
    bq_exige(in_array($mode,['controle','appliquer'],true)&&ctype_digit($archiveArg)&&ctype_digit($opArg),'Arguments invalides.');
    bq_exige($mode==='controle'?(in_array((int)$archiveArg,[0,1],true)&&in_array((int)$opArg,[0,2],true)):
        ((int)$archiveArg===1&&(int)$opArg===2&&preg_match('/^[a-f0-9]{64}$/D',$signatureArg)===1),'Périmètre non confirmé.');
    $r['phase']='Corpus et reçu des portefeuilles';
    $production=dirname($v3);
    $helper=$production.'/cours-v2/integration-matiere/pages_matiere.php';
    $guidehelper=$production.'/cours-v2/integration-parcours/pages_parcours.php';
    $devoirhelper=$production.'/cours-v2/integration-activites/devoirs_fr.php';
    bq_charge($helper,'4216637b605a85461949a7cba52313f04a20247ed2b59a1f10d947d9ff049e0a');
    bq_charge($guidehelper,'df8cd154c52b195d15bb828da8e64ac9f5b12d3469e2c835cc762c5f0eafcedf');
    bq_charge($devoirhelper,'865461a16243842c7570bd3f1ea78bd8211726cca50bd341dc84d56a295a5210');
    $comp=json_decode(bq_charge($production.'/cours-v2/integration-competences/COMPETENCES_FR.json','ceaa58109f798ee544761d75d7c0cb9ea5847414fd5a75bbc4a9fa4bd3b1e921'),true,512,JSON_THROW_ON_ERROR);
    $catalogue=json_decode(bq_charge(__DIR__.'/SIMULATIONS_FR.json','2db363f62f97e0ab3b314b0a380ec0ab0f65f895f838cb6a3679fbe3f3085ddc'),true,512,JSON_THROW_ON_ERROR);
    bq_exige(is_readable($recuPortefeuille)&&filesize($recuPortefeuille)>0&&filesize($recuPortefeuille)<20000000,'Reçu des portefeuilles introuvable.');
    $recu=json_decode(file_get_contents($recuPortefeuille),true,512,JSON_THROW_ON_ERROR)['application']??[];
    bq_exige(($recu['succes']??false)===true&&($recu['validation_confirmee']??false)===true&&
        ($recu['signature']??'')==='e238f0e21062b830325d2110dc2370ef514e9b0473148b0e96a9ff2557f889c2'&&
        ($recu['portefeuilles_total']??0)===72&&count($recu['objets']??[])===72,
        'Reçu des portefeuilles non reconnu.');
    $sources=[];foreach($comp['cours'] as $c)$sources[$c['code']]=$c;
    bq_exige(count($sources)===71&&count($catalogue['simulations'])===3,'Catalogue incomplet.');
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
    require_once($helper);
    require_once($guidehelper);
    require_once($devoirhelper);
    require_once(__DIR__.'/modules_simulations.php');
    $api=uckk_devoirs_preparer_api();
    $pagemodule=uckk_matiere_module_page();
    $r['archiveid']=1;$r['fonds_id']=1;$r['operateur_id']=2;
    if($mode==='appliquer'){
        $lock=\core\lock\lock_config::get_lock_factory('uckk_integration_editoriale')->get_lock('premier_lot_20261229',10);
        bq_exige((bool)$lock,'Intégration déjà en cours.');
    }
    $r['phase']='Périmètre natif et liens sources';
    $protected=['uckkarchive_media','uckkarchive_media_source','uckkarchive_external_work','uckkarchive_media_version',
        'uckkarchive_media_tag','uckkarchive_media_collection','uckkarchive_media_collection_item','uckkarchive_library',
        'uckkarchive_library_site','uckkarchive_library_bridge','assign_submission','assign_grades',
        'grade_grades','qbank','qtype_essay_options','quiz_attempts','quiz_grades','question_usages','question_attempts',
        'question_set_references','question_categories','question_bank_entries','question_versions','question','question_answers',
        'qtype_multichoice_options','quiz','quiz_slots','quiz_sections','question_references','scale',
        'competency_framework','competency','competency_coursecomp','competency_modulecomp','competency_usercomp',
        'competency_usercompcourse','competency_usercompplan','competency_evidence','competency_plan','competency_template',
        'event','role_assignments','role_capabilities','user_enrolments'];
    foreach(['competency_plancomp','competency_templatecomp','competency_templatecohort','competency_relatedcomp',
        'competency_userevidence','competency_userevidencecomp','course_completion_crit_compl','course_modules_completion'] as $t)
        if($DB->get_manager()->table_exists(new \xmldb_table($t)))$protected[]=$t;
    $additive=['page','assign','assign_plugin_config','course_modules','context','grade_items','grade_categories'];
    $tracked=array_merge($protected,$additive);
    foreach($tracked as $t)bq_exige($DB->get_manager()->table_exists(new \xmldb_table($t)),'Table native absente : '.$t);
    $before=bq_comptes($tracked);$r['comptes_avant']=$before;
    bq_exige($before['page']>=1352&&$before['assign']>=285&&$before['question']>=1167&&
        $before['quiz']>=145&&$before['uckkarchive_media']>=234&&$before['competency']>=294,'Chantiers précédents incomplets.');
    if(in_array((string)$CFG->dbtype,['mariadb','mysqli'],true))
        foreach(array_merge($tracked,['course','course_sections','course_format_options']) as $t){
            $engine=$DB->get_field_sql('SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',['t'=>$CFG->prefix.$t]);
            bq_exige(strtolower((string)$engine)==='innodb','Table non transactionnelle : '.$t);
        }
    $cases=$catalogue['simulations'];
    $expected=['01'=>'UCKK-TC101','02'=>'UCKK-GJS101','03'=>'UCKK-KOA101'];
    $hosts=[];$cids=[];$sourceLinks=[];$plans=[];$observations=[];$dossiers=[];$newPageCount=0;$newAssignCount=0;
    foreach($cases as $case){
        $n=(string)$case['numero'];
        bq_exige(isset($expected[$n])&&!isset($hosts[$n])&&$case['host']===$expected[$n],'Hôte de simulation incohérent.');
        $code=$case['host'];$src=$sources[$code];
        $c=$DB->get_record('course',['shortname'=>$code,'idnumber'=>$code],'*',MUST_EXIST);
        $c=uckk_devoirs_course($code,(int)$c->id,$src['titre']);
        $hosts[$n]=$c;$cids[(int)$c->id]=true;
        $links=[];
        foreach($case['cours'] as $code){
            $src=$sources[$code]??null;
            bq_exige($src!==null&&$src['chantier']===$n&&!isset($links[$code]),'Cours source hors périmètre : '.$code);
            $sc=$DB->get_record('course',['shortname'=>$code,'idnumber'=>$code],'*',MUST_EXIST);
            bq_exige((string)$sc->fullname===$src['titre']&&(int)$sc->id>1,'Cours source différent : '.$code);
            $rr=$recu['objets'][$code]??[];
            $port=parcours_module($sc,'UCKK-V2-PORT-'.$code,'assign');
            bq_exige($port['cmid']===(int)($rr['cmid']??0)&&$port['instance']===(int)($rr['instance']??0),'Portefeuille source différent : '.$code);
            $links[$code]=['titre'=>$src['titre'],'guide'=>parcours_module($sc,'UCKK-V2-PARCOURS-'.$code,'page'),
                'competences'=>parcours_module($sc,'UCKK-V2-COMP-PAGE-'.$code,'page'),'portefeuille'=>$port];
        }
        $sourceLinks[$n]=$links;$pages=sim_pages($case,$links);
        $obs=[];$pageRefs=[];
        foreach($pages as $k=>$p){
            $o=sim_page_observer($c,$pagemodule,$p);$obs[$k]=$o;
            if($o['etat']==='deja_integre')$pageRefs[$k]=['cmid'=>$o['cmid'],'titre'=>$p['titre']];
            else $newPageCount++;
        }
        $assignObs=['etat'=>'a_creer'];
        if(count($pageRefs)===4){
            $a=sim_assign_case($case,$pageRefs);
            $assignObs=sim_assign_observer($c,$api,$a);
            if($assignObs['etat']==='deja_integre')$dossiers[$n]=$assignObs;
        }else{
            bq_exige(!$DB->record_exists('course_modules',['idnumber'=>'UCKK-V2-SIM-'.$n.'-DOSSIER'])&&
                !$DB->record_exists('assign',['course'=>(int)$c->id,'name'=>'Simulation '.$n.' — dossier intégrateur']),
                'Dossier de simulation présent avant ses quatre pages : '.$n);
        }
        $newAssignCount+=(int)($assignObs['etat']==='a_creer');
        $plans[$n]=$pages;$observations[$n]=['pages'=>$obs,'devoir'=>$assignObs];
    }
    bq_exige(count($hosts)===3&&(int)$hosts['01']->id===2,'Cours hôte transversal non reconnu.');
    $host=$hosts['01'];$port=parcours_module($host,'UCKK-V2-PORT-TRANSVERSAL','assign');
    $rr=$recu['objets']['TRANSVERSAL']??[];
    bq_exige($port['cmid']===(int)($rr['cmid']??0)&&$port['instance']===(int)($rr['instance']??0),'Portefeuille transversal différent.');
    $trans=['etat'=>'a_creer'];
    if(count($dossiers)===3){
        $a=sim_transversal($cases,$dossiers,$port);
        $trans=sim_assign_observer($host,$api,$a);
    }else{
        bq_exige(!$DB->record_exists('course_modules',['idnumber'=>'UCKK-V2-SIM-TRANSVERSAL'])&&
            !$DB->record_exists('assign',['course'=>2,'name'=>'Simulations — synthèse transversale']),
            'Synthèse présente avant les dossiers de simulation.');
    }
    $newAssignCount+=(int)($trans['etat']==='a_creer');
    $r['simulations_prevues']=3;$r['pages_prevues']=12;$r['pages_apprenants_prevues']=9;$r['pages_personnel_prevues']=3;
    $r['devoirs_prevus']=4;$r['pages_a_creer']=$newPageCount;$r['devoirs_a_creer']=$newAssignCount;
    $r['cours_sources_verifies']=array_sum(array_map('count',$sourceLinks));
    $r['liens_sources_verifies']=3*$r['cours_sources_verifies']+1;
    $r['signature']=hash('sha256',bq_json([hash_file('sha256',__DIR__.'/SIMULATIONS_FR.json'),$before,$sourceLinks,$observations,$trans,$port,$api['plugins'],$api['fichiers']]));
    $r['phase']='Contrôle terminé';
    if($mode==='controle'||($newPageCount+$newAssignCount)===0){
        $r['succes']=true;$r['action']=($newPageCount+$newAssignCount)===0?'deja_integre':'a_creer';
        if($r['action']==='deja_integre'){$r['pages_total']=12;$r['devoirs_total']=4;$r['validation_confirmee']=true;
            $r['cours_valides']=array_values($expected);$flat=[];
            foreach($observations as $num=>$ob) {
                foreach($ob['pages'] as $key=>$o)$flat['UCKK-V2-SIM-'.$num.'-'.$key]=$o;
                $flat['UCKK-V2-SIM-'.$num.'-DOSSIER']=$ob['devoir'];
            }
            $flat['UCKK-V2-SIM-TRANSVERSAL']=$trans;$r['objets']=$flat;}
        if($lock)$lock->release();bq_fin($r,0);
    }
    bq_exige($signatureArg===$r['signature'],'État différent depuis le contrôle.');
    $snapshot=port_snapshot($protected,$additive,$cids);
    $tx=$DB->start_delegated_transaction();
    $newPages=[];$newAssign=[];$allPages=[];$allAssign=[];$ncreatedPages=0;$ncreatedAssign=0;
    foreach($cases as $case){
        $n=(string)$case['numero'];$c=$hosts[$n];$pageRefs=[];
        foreach($plans[$n] as $k=>$p){
            $r['phase']='Simulation '.$n.' — '.$k;
            $o=sim_page_creer($c,$pagemodule,$p);
            if($o['etat']==='cree'){$newPages[$p['idnumber']]=true;$ncreatedPages++;}
            $pageRefs[$k]=['cmid'=>$o['cmid'],'titre'=>$p['titre']];
            $allPages[$p['idnumber']]=['course'=>$c,'plan'=>$p];
        }
        $r['phase']='Simulation '.$n.' — dossier intégrateur';
        $a=sim_assign_case($case,$pageRefs);$o=sim_assign_creer($c,$api,$a);
        if($o['etat']==='cree'){$newAssign[$a['idnumber']]=true;$ncreatedAssign++;}
        $dossiers[$n]=$o;
        $allAssign[$a['idnumber']]=['course'=>$c,'plan'=>$a];
    }
    $r['phase']='Synthèse transversale';
    $a=sim_transversal($cases,$dossiers,$port);$o=sim_assign_creer($host,$api,$a);
    if($o['etat']==='cree'){$newAssign[$a['idnumber']]=true;$ncreatedAssign++;}
    $allAssign[$a['idnumber']]=['course'=>$host,'plan'=>$a];
    bq_exige(count($allPages)===12&&count($allAssign)===4&&$ncreatedPages===$newPageCount&&$ncreatedAssign===$newAssignCount,'Créations différentes du plan.');
    $r['phase']='Relecture de l’ensemble et conservation des objets précédents';
    $new=['page'=>[],'assign'=>[],'assign_plugin_config'=>[],'course_modules'=>[],'context'=>[],'grade_items'=>[],'grade_categories'=>[]];
    $receipts=[];
    foreach($allPages as $id=>$v){
        $o=sim_page_observer($v['course'],$pagemodule,$v['plan']);
        bq_exige($o['etat']==='deja_integre','Relecture finale divergente : '.$id);
        $receipts[$id]=['courseid'=>(int)$v['course']->id,'usage'=>$v['plan']['usage'],'sha256'=>$v['plan']['sha256']]+$o;
        if(isset($newPages[$id])){
            $new['page'][]=$o['instance'];$new['course_modules'][]=$o['cmid'];
            $ctx=$DB->get_record('context',['contextlevel'=>CONTEXT_MODULE,'instanceid'=>$o['cmid']],'id',MUST_EXIST);
            $new['context'][]=(int)$ctx->id;
        }
    }
    foreach($allAssign as $id=>$v){
        $o=sim_assign_observer($v['course'],$api,$v['plan']);
        bq_exige($o['etat']==='deja_integre','Relecture finale divergente : '.$id);
        $receipts[$id]=['courseid'=>(int)$v['course']->id,'sha256_description'=>$v['plan']['sha256_description']]+$o;
        if(isset($newAssign[$id])){
            $new['assign'][]=$o['instance'];$new['course_modules'][]=$o['cmid'];$new['context'][]=$o['contextid'];
            foreach($o['configids'] as $i)$new['assign_plugin_config'][]=$i;
            foreach($o['gradeitemids'] as $i)$new['grade_items'][]=$i;
        }
    }
    port_preserver($snapshot,port_snapshot($protected,$additive,$cids),$new);
    $after=bq_comptes($tracked);
    $tx->allow_commit();$tx=null;
    $r['pages_creees_confirmees']=$ncreatedPages;$r['devoirs_crees_confirmes']=$ncreatedAssign;
    $r['pages_total']=12;$r['devoirs_total']=4;$r['simulations_total']=3;
    $r['elements_neutres_carnet_crees']=count($new['grade_items']);$r['comptes_apres']=$after;
    $r['cours_valides']=array_values($expected);$r['objets']=$receipts;
    $r['succes']=true;$r['action']='cree';$r['validation_confirmee']=true;$r['phase']='Toutes les simulations vérifiées';
    if($lock)$lock->release();bq_fin($r,0);
}catch(\Throwable $e){
    if($tx!==null){try{$tx->rollback($e);}catch(\Throwable $ignore){}}
    if($lock){try{$lock->release();}catch(\Throwable $ignore){}}
    $r['erreur']=$e->getMessage();$r['validation_confirmee']=false;bq_fin($r,1);
}
