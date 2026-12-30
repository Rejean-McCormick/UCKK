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
    'decision'=>'Dépôts de portefeuille individuels masqués, sans note, échéance, attribution ni modification des droits.',
    'portefeuilles_crees_confirmes'=>0,'cours_valides'=>[]];
$tx=null;$lock=null;
try {
    bq_exige($argc===8,'Arguments CLI incomplets.');
    [,$mode,$root,$v3,$archiveArg,$opArg,$signatureArg,$recuCompetences]=$argv;
    bq_exige(in_array($mode,['controle','appliquer'],true)&&ctype_digit($archiveArg)&&ctype_digit($opArg),'Arguments invalides.');
    bq_exige($mode==='controle'?(in_array((int)$archiveArg,[0,1],true)&&in_array((int)$opArg,[0,2],true)):
        ((int)$archiveArg===1&&(int)$opArg===2&&preg_match('/^[a-f0-9]{64}$/D',$signatureArg)===1),'Périmètre non confirmé.');
    $r['phase']='Corpus et reçu des compétences';
    $production=dirname($v3);
    $helper=$production.'/cours-v2/integration-matiere/pages_matiere.php';
    $guidehelper=$production.'/cours-v2/integration-parcours/pages_parcours.php';
    $devoirhelper=$production.'/cours-v2/integration-activites/devoirs_fr.php';
    bq_charge($helper,'4216637b605a85461949a7cba52313f04a20247ed2b59a1f10d947d9ff049e0a');
    bq_charge($guidehelper,'df8cd154c52b195d15bb828da8e64ac9f5b12d3469e2c835cc762c5f0eafcedf');
    bq_charge($devoirhelper,'865461a16243842c7570bd3f1ea78bd8211726cca50bd341dc84d56a295a5210');
    $comp=json_decode(bq_charge($production.'/cours-v2/integration-competences/COMPETENCES_FR.json','ceaa58109f798ee544761d75d7c0cb9ea5847414fd5a75bbc4a9fa4bd3b1e921'),true,512,JSON_THROW_ON_ERROR);
    $guide=json_decode(bq_charge($production.'/cours-v2/integration-parcours/PARCOURS_FR.json','74aa4f5601f853d6fea7272374075d000ab72d3a365c291b4f0bfdf8fbf652c7'),true,512,JSON_THROW_ON_ERROR);
    $catalogue=json_decode(bq_charge(__DIR__.'/PORTEFEUILLES_FR.json','1b33a3a04d5bbb2031924ee36e9bf0dbcff50e2a4cc08ec02d0a0b93f1efc022'),true,512,JSON_THROW_ON_ERROR);
    bq_exige(is_readable($recuCompetences)&&filesize($recuCompetences)>0&&filesize($recuCompetences)<20000000,'Reçu des compétences introuvable.');
    $recu=json_decode(file_get_contents($recuCompetences),true,512,JSON_THROW_ON_ERROR)['application']??[];
    bq_exige(($recu['succes']??false)===true&&($recu['validation_confirmee']??false)===true&&
        ($recu['signature']??'')==='7cdb1340bf9c7d0447df8a48d76df009a39be8d38bb17b14876e79cce260b464'&&
        ($recu['noeuds_total']??0)===294&&($recu['competences_feuilles_total']??0)===213&&($recu['pages_total']??0)===71&&
        count($recu['objets']??[])===71&&count($recu['associations_differees_detail']??[])===213,
        'Reçu des compétences non reconnu.');
    $sources=[];foreach($comp['cours'] as $c)$sources[$c['code']]=$c;
    bq_exige(count($sources)===71&&count($catalogue['cours'])===71,'Catalogue incomplet.');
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
    require_once(__DIR__.'/devoirs_portefeuille.php');
    $api=uckk_devoirs_preparer_api();
    $r['archiveid']=1;$r['fonds_id']=1;$r['operateur_id']=2;
    if($mode==='appliquer'){
        $lock=\core\lock\lock_config::get_lock_factory('uckk_integration_editoriale')->get_lock('premier_lot_20261229',10);
        bq_exige((bool)$lock,'Intégration déjà en cours.');
    }
    $r['phase']='Référentiel et périmètre natif';
    $fid=(int)($recu['cadre_id']??0);
    $fw=$DB->get_record('competency_framework',['id'=>$fid,'idnumber'=>'UCKK-COMP-FR-V1'],'*',MUST_EXIST);
    bq_exige($fid===1&&(int)$fw->visible===0&&(int)$fw->scaleid===(int)$recu['echelle_id']&&
        (int)$DB->count_records('competency',['competencyframeworkid'=>$fid])===294,'Référentiel ou masquage différent.');
    $protected=['uckkarchive_media','uckkarchive_media_source','uckkarchive_external_work','uckkarchive_media_version',
        'uckkarchive_media_tag','uckkarchive_media_collection','uckkarchive_media_collection_item','uckkarchive_library',
        'uckkarchive_library_site','uckkarchive_library_bridge','page','assign_submission','assign_grades',
        'grade_grades','qbank','qtype_essay_options','quiz_attempts','quiz_grades','question_usages','question_attempts',
        'question_set_references','question_categories','question_bank_entries','question_versions','question','question_answers',
        'qtype_multichoice_options','quiz','quiz_slots','quiz_sections','question_references','scale',
        'competency_framework','competency','competency_coursecomp','competency_modulecomp','competency_usercomp',
        'competency_usercompcourse','competency_usercompplan','competency_evidence','competency_plan','competency_template',
        'event','role_assignments','role_capabilities','user_enrolments'];
    foreach(['competency_plancomp','competency_templatecomp','competency_templatecohort','competency_relatedcomp',
        'competency_userevidence','competency_userevidencecomp','course_completion_crit_compl','course_modules_completion'] as $t)
        if($DB->get_manager()->table_exists(new \xmldb_table($t)))$protected[]=$t;
    $additive=['assign','assign_plugin_config','course_modules','context','grade_items','grade_categories'];
    $tracked=array_merge($protected,$additive);
    foreach($tracked as $t)bq_exige($DB->get_manager()->table_exists(new \xmldb_table($t)),'Table native absente : '.$t);
    $before=bq_comptes($tracked);$r['comptes_avant']=$before;
    bq_exige($before['page']>=1352&&$before['assign']>=213&&$before['question']>=1167&&
        $before['quiz']>=145&&$before['uckkarchive_media']>=234,'Contenu des chantiers précédents incomplet.');
    if(in_array((string)$CFG->dbtype,['mariadb','mysqli'],true))
        foreach(array_merge($tracked,['course','course_sections','course_format_options']) as $t){
            $engine=$DB->get_field_sql('SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',['t'=>$CFG->prefix.$t]);
            bq_exige(strtolower((string)$engine)==='innodb','Table non transactionnelle : '.$t);
        }
    $r['phase']='Reconnaissance des preuves et préparation des dépôts';
    $courses=[];$cids=[];$plans=[];$observations=[];$sourceLinks=[];$ports=[];$leaves=[];
    foreach($catalogue['cours'] as $entry){
        $code=$entry['code'];$src=$sources[$code]??null;
        bq_exige($src!==null&&!isset($courses[$code])&&count($src['competences'])===3,'Cours incohérent : '.$code);
        $c=$DB->get_record('course',['shortname'=>$code,'idnumber'=>$code],'*',MUST_EXIST);
        $c=uckk_devoirs_course($code,(int)$c->id,$src['titre']);
        $courses[$code]=$c;$cids[(int)$c->id]=true;
        $links=['GUIDE'=>parcours_module($c,'UCKK-V2-PARCOURS-'.$code,'page'),
            'COMPETENCES'=>parcours_module($c,'UCKK-V2-COMP-PAGE-'.$code,'page')];
        $rr=$recu['objets'][$code]??[];
        bq_exige($links['COMPETENCES']['cmid']===(int)($rr['cmid']??0)&&$links['COMPETENCES']['instance']===(int)($rr['instance']??0),
            'Page de compétences différente : '.$code);
        foreach($src['competences'] as $x){
            $id=$x['idnumber'];$key=$x['devoir'];$map=$recu['associations_differees_detail'][$id]??[];
            bq_exige(!isset($leaves[$id])&&in_array($key,['FORMATIF','INTEGRATEUR','FINAL'],true),
                'Compétence ou devoir en double : '.$id);
            $links[$key]=parcours_module($c,'UCKK-V2-ACT-'.$code.'-'.$key,'assign');
            $node=$DB->get_record('competency',['id'=>(int)($map['competencyid']??0),'idnumber'=>$id,'competencyframeworkid'=>$fid],'id',MUST_EXIST);
            bq_exige((int)$c->id===(int)($map['courseid']??0)&&$links[$key]['cmid']===(int)($map['cmid']??0)&&
                $links[$key]['instance']===(int)($map['instance_devoir']??0),'Correspondance de preuve différente : '.$id);
            $leaves[$id]=(int)$node->id;
        }
        bq_exige(count($links)===5,'Nombre de liens du portefeuille différent : '.$code);
        $sourceLinks[$code]=$links;
        $a=port_action('UCKK-V2-PORT-'.$code,'Portefeuille de réalisations',port_contenu($entry,$src,$links));
        $plans[$code]=$a;$observations[$code]=port_observer($c,$api,$a);
        if($observations[$code]['etat']==='deja_integre')$ports[$code]=['cmid'=>$observations[$code]['cmid'],'titre'=>$src['titre']];
    }
    bq_exige(count($courses)===71&&count($leaves)===213&&isset($courses['UCKK-TC101'])&&(int)$courses['UCKK-TC101']->id===2,'Périmètre incomplet.');
    $host=$courses['UCKK-TC101'];
    $trans=['etat'=>'a_creer'];
    if(count($ports)===71){
        $a=port_transversal($guide['chantiers'],$ports);
        $trans=port_observer($host,$api,$a);
    }else{
        bq_exige(!$DB->record_exists('course_modules',['idnumber'=>'UCKK-V2-PORT-TRANSVERSAL'])&&
            !$DB->record_exists('assign',['course'=>2,'name'=>'Portefeuille transversal — réalisations UCKK']),
            'Portefeuille transversal présent avant les portefeuilles de cours.');
    }
    $n=count($ports)+(int)($trans['etat']==='deja_integre');
    $r['portefeuilles_prevus']=72;$r['portefeuilles_cours_prevus']=71;$r['portefeuille_transversal_prevu']=1;
    $r['competences_sources_verifiees']=213;$r['devoirs_sources_verifies']=213;$r['pages_sources_verifiees']=142;
    $r['liens_transversaux_prevus']=71;$r['portefeuilles_deja_presents']=$n;$r['portefeuilles_a_creer']=72-$n;
    $r['signature']=hash('sha256',bq_json([hash_file('sha256',__DIR__.'/PORTEFEUILLES_FR.json'),$before,$sourceLinks,$observations,$trans,$api['plugins'],$api['fichiers']]));
    $r['phase']='Contrôle terminé';
    if($mode==='controle'||$n===72){
        $r['succes']=true;$r['action']=$n===72?'deja_integre':'a_creer';
        if($n===72){$r['portefeuilles_total']=72;$r['validation_confirmee']=true;$r['cours_valides']=array_keys($courses);$r['objets']=$observations+['TRANSVERSAL'=>$trans];}
        if($lock)$lock->release();bq_fin($r,0);
    }
    bq_exige($signatureArg===$r['signature'],'État différent depuis le contrôle.');
    $snapshot=port_snapshot($protected,$additive,$cids);
    $tx=$DB->start_delegated_transaction();
    $created=[];$all=[];$ncreated=0;
    foreach($plans as $code=>$a){
        $r['phase']='Portefeuille '.$code;
        $o=port_creer($courses[$code],$api,$a);
        if($o['etat']==='cree'){$created[$code]=true;$ncreated++;}
        $ports[$code]=['cmid'=>$o['cmid'],'titre'=>$sources[$code]['titre']];
        $all[$code]=['course'=>$courses[$code],'plan'=>$a];
    }
    $r['phase']='Portefeuille transversal';
    $a=port_transversal($guide['chantiers'],$ports);
    $o=port_creer($host,$api,$a);
    if($o['etat']==='cree'){$created['TRANSVERSAL']=true;$ncreated++;}
    $all['TRANSVERSAL']=['course'=>$host,'plan'=>$a];
    bq_exige($ncreated===72-$n&&count($all)===72,'Nombre de créations différent du plan.');
    $r['phase']='Relecture intégrale et conservation des objets précédents';
    $new=['assign'=>[],'assign_plugin_config'=>[],'course_modules'=>[],'context'=>[],'grade_items'=>[],'grade_categories'=>[]];
    $receipts=[];
    foreach($all as $code=>$v){
        $o=port_observer($v['course'],$api,$v['plan']);
        bq_exige($o['etat']==='deja_integre','Relecture finale divergente : '.$code);
        $receipts[$code]=['courseid'=>(int)$v['course']->id,'idnumber'=>$v['plan']['idnumber'],'sha256_description'=>$v['plan']['sha256_description']]+$o;
        if(isset($created[$code])){
            $new['assign'][]=$o['instance'];$new['course_modules'][]=$o['cmid'];$new['context'][]=$o['contextid'];
            foreach($o['configids'] as $id)$new['assign_plugin_config'][]=$id;
            foreach($o['gradeitemids'] as $id)$new['grade_items'][]=$id;
        }
    }
    port_preserver($snapshot,port_snapshot($protected,$additive,$cids),$new);
    $after=bq_comptes($tracked);
    $tx->allow_commit();$tx=null;
    $r['portefeuilles_crees_confirmes']=$ncreated;$r['portefeuilles_cours_crees_confirmes']=$ncreated-(int)isset($created['TRANSVERSAL']);
    $r['portefeuille_transversal_cree_confirme']=(int)isset($created['TRANSVERSAL']);$r['portefeuilles_total']=72;
    $r['elements_neutres_carnet_crees']=count($new['grade_items']);$r['comptes_apres']=$after;
    $r['cours_valides']=array_keys($courses);$r['objets']=$receipts;
    $r['succes']=true;$r['action']='cree';$r['validation_confirmee']=true;$r['phase']='Tous les portefeuilles vérifiés';
    if($lock)$lock->release();bq_fin($r,0);
}catch(\Throwable $e){
    if($tx!==null){try{$tx->rollback($e);}catch(\Throwable $ignore){}}
    if($lock){try{$lock->release();}catch(\Throwable $ignore){}}
    $r['erreur']=$e->getMessage();$r['validation_confirmee']=false;bq_fin($r,1);
}
