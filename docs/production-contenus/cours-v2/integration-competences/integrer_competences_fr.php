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
function comp_snapshot(array $fixed,array $additive):array {
    global $DB;
    $snap=['fixes'=>[],'additifs'=>[]];
    foreach($fixed as $t)$snap['fixes'][$t]=bq_hash_table($t);
    foreach($additive as $t)$snap['additifs'][$t]=uckk_matiere_hash_records($DB->get_records($t,[],'id ASC'));
    return $snap;
}
function comp_preservation(array $a,array $b,array $deltas):void {
    foreach($a['fixes'] as $t=>$h)bq_exige($b['fixes'][$t]===$h,'Table protégée modifiée : '.$t);
    foreach($a['additifs'] as $t=>$rows){
        bq_exige(count($b['additifs'][$t])===count($rows)+$deltas[$t],'Écart de quantité : '.$t);
        foreach($rows as $id=>$hash)bq_exige(($b['additifs'][$t][$id]??null)===$hash,'Ligne préexistante modifiée : '.$t.'/'.$id);
    }
}
$r=['mode'=>$argv[1]??'','succes'=>false,'action'=>'bloque','phase'=>'Arguments',
    'decision'=>'Cadre et pages masqués, associations natives différées, aucune attribution ni modification des droits.',
    'cadres_crees_confirmes'=>0,'noeuds_crees_confirmes'=>0,'pages_creees_confirmees'=>0,'cours_valides'=>[]];
$tx=null;$lock=null;
try {
    bq_exige($argc===8,'Arguments CLI incomplets.');
    [,$mode,$root,$v3,$archiveArg,$opArg,$signatureArg,$recuParcours]=$argv;
    bq_exige(in_array($mode,['controle','appliquer'],true)&&ctype_digit($archiveArg)&&ctype_digit($opArg),'Arguments invalides.');
    bq_exige($mode==='controle'?(in_array((int)$archiveArg,[0,1],true)&&in_array((int)$opArg,[0,2],true)):
        ((int)$archiveArg===1&&(int)$opArg===2&&preg_match('/^[a-f0-9]{64}$/D',$signatureArg)===1),'Périmètre non confirmé.');
    $r['phase']='Corpus et reçu des parcours';
    $production=dirname($v3);
    $matrice=$production.'/cours-v2/integration-matiere/MATIERE_COURS_FR.json';
    $helper=$production.'/cours-v2/integration-matiere/pages_matiere.php';
    $guidehelper=$production.'/cours-v2/integration-parcours/pages_parcours.php';
    $matiere=json_decode(bq_charge($matrice,'edff1c9defc445e4848218abd22cb9c10ec0af216a1087830f7e965b95ced799'),true,512,JSON_THROW_ON_ERROR);
    bq_charge($helper,'4216637b605a85461949a7cba52313f04a20247ed2b59a1f10d947d9ff049e0a');
    bq_charge($guidehelper,'df8cd154c52b195d15bb828da8e64ac9f5b12d3469e2c835cc762c5f0eafcedf');
    $catalogue=json_decode(bq_charge(__DIR__.'/COMPETENCES_FR.json','ceaa58109f798ee544761d75d7c0cb9ea5847414fd5a75bbc4a9fa4bd3b1e921'),true,512,JSON_THROW_ON_ERROR);
    bq_exige(is_readable($recuParcours)&&filesize($recuParcours)>0&&filesize($recuParcours)<20000000,'Reçu des parcours introuvable.');
    $recu=json_decode(file_get_contents($recuParcours),true,512,JSON_THROW_ON_ERROR)['application']??[];
    bq_exige(($recu['succes']??false)===true&&($recu['validation_confirmee']??false)===true&&
        ($recu['signature']??'')==='7b8aedf73f21e383a6ea89762a2ae5430370afe52f87d8718bb7f6e815986626'&&
        ($recu['guides_total']??0)===74&&($recu['guides_cours_total']??0)===71&&count($recu['objets']??[])===74,
        'Reçu des 74 parcours non reconnu.');
    $sources=[];foreach($matiere['cours'] as $c)$sources[$c['code']]=$c;
    bq_exige(count($sources)===71&&count($catalogue['cours'])===71&&count($catalogue['nodes'])===294,'Catalogue incomplet.');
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
    require_once(__DIR__.'/pages_competences.php');
    require_once(__DIR__.'/competences_natives.php');
    $module=uckk_matiere_module_page();
    $r['archiveid']=1;$r['fonds_id']=1;$r['operateur_id']=2;
    if($mode==='appliquer'){
        $lock=\core\lock\lock_config::get_lock_factory('uckk_integration_editoriale')->get_lock('premier_lot_20261229',10);
        bq_exige((bool)$lock,'Intégration déjà en cours.');
    }
    $r['phase']='Vérification du périmètre natif';
    $protected=['uckkarchive_media','uckkarchive_media_source','uckkarchive_external_work','uckkarchive_media_version',
        'uckkarchive_media_tag','uckkarchive_media_collection','uckkarchive_media_collection_item','uckkarchive_library',
        'uckkarchive_library_site','uckkarchive_library_bridge','assign','assign_plugin_config','assign_submission','assign_grades',
        'grade_grades','qbank','qtype_essay_options','quiz_attempts','quiz_grades','question_usages','question_attempts',
        'question_set_references','question_categories','question_bank_entries','question_versions','question','question_answers',
        'qtype_multichoice_options','quiz','quiz_slots','quiz_sections','question_references',
        'competency_coursecomp','competency_modulecomp','competency_usercomp','competency_usercompcourse',
        'competency_usercompplan','competency_evidence','competency_plan','competency_template'];
    foreach(['competency_plancomp','competency_templatecomp','competency_templatecohort','competency_relatedcomp',
        'competency_userevidence','competency_userevidencecomp','course_completion_crit_compl','course_modules_completion',
        'role_assignments','role_capabilities','user_enrolments'] as $t)
        if($DB->get_manager()->table_exists(new \xmldb_table($t)))$protected[]=$t;
    $additive=['page','course_modules','scale','competency_framework','competency'];
    $tracked=array_merge($protected,$additive,['context','grade_items','grade_categories']);
    foreach($tracked as $t)bq_exige($DB->get_manager()->table_exists(new \xmldb_table($t)),'Table native absente : '.$t);
    $before=bq_comptes($tracked);$r['comptes_avant']=$before;
    bq_exige($before['page']>=1281&&$before['assign']>=213&&$before['uckkarchive_media']>=234&&
        $before['uckkarchive_media_collection']>=71&&$before['uckkarchive_media_collection_item']>=347&&
        $before['question']>=1167&&$before['quiz']>=145&&$before['question_references']>=1167,'Chantiers précédents incomplets.');
    if(in_array((string)$CFG->dbtype,['mariadb','mysqli'],true))
        foreach(array_merge($tracked,['course','course_sections','course_format_options']) as $t){
            $engine=$DB->get_field_sql('SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',['t'=>$CFG->prefix.$t]);
            bq_exige(strtolower((string)$engine)==='innodb','Table non transactionnelle : '.$t);
        }
    $r['phase']='Référentiel Moodle masqué';
    $nativePlan=comp_plan($catalogue['cadre'],$catalogue['nodes']);
    $r['phase']='Reconnaissance des 213 devoirs et des 71 parcours';
    $courses=[];$plans=[];$observations=[];$links=[];$mapping=[];$known=[];
    foreach($catalogue['nodes'] as $node)$known[$node['idnumber']]=$node;
    foreach($catalogue['cours'] as $entry){
        $code=$entry['code'];$src=$sources[$code]??null;
        bq_exige($src!==null&&!isset($courses[$code])&&count($entry['competences'])===3,'Cours incohérent : '.$code);
        $c=$DB->get_record('course',['shortname'=>$code,'idnumber'=>$code],'*',MUST_EXIST);
        $c=uckk_matiere_identite($code,(int)$c->id,$src['titre']);
        $courses[$code]=$c;
        $m=['GUIDE'=>parcours_module($c,'UCKK-V2-PARCOURS-'.$code,'page')];
        $rr=$recu['objets'][$code]??[];
        bq_exige($m['GUIDE']['cmid']===(int)($rr['cmid']??0)&&$m['GUIDE']['instance']===(int)($rr['instance']??0),
            'Guide de parcours différent du reçu : '.$code);
        foreach(['FORMATIF','INTEGRATEUR','FINAL'] as $key)$m[$key]=parcours_module($c,'UCKK-V2-ACT-'.$code.'-'.$key,'assign');
        $links[$code]=$m;$used=[];
        foreach($entry['competences'] as $x){
            $id=$x['idnumber'];$key=$x['devoir'];
            bq_exige(isset($known[$id])&&$known[$id]['kind']==='competence'&&!isset($mapping[$id])&&
                in_array($key,['FORMATIF','INTEGRATEUR','FINAL'],true)&&!isset($used[$key]),
                'Compétence ou devoir incohérent : '.$id);
            $used[$key]=true;
            $mapping[$id]=['competence'=>$id,'code_cours'=>$code,'courseid'=>(int)$c->id,
                'idnumber_devoir'=>'UCKK-V2-ACT-'.$code.'-'.$key,'cmid'=>$m[$key]['cmid'],'instance_devoir'=>$m[$key]['instance'],
                'regle_automatique'=>0,'etat'=>'differee_cadre_masque'];
        }
        $p=comp_page_contenu($entry,$m);$plans[$code]=$p;
        $observations[$code]=comp_page_observer($c,$module,$p);
    }
    bq_exige(count($courses)===71&&count($mapping)===213,'Plan incomplet.');
    $npage=count(array_filter($observations,static fn($o)=>$o['etat']==='deja_integre'));
    $nnode=(int)$nativePlan['nodes_to_create'];$nscale=(int)$nativePlan['scale_to_create'];$nframework=(int)$nativePlan['framework_to_create'];
    $r['cadres_prevus']=1;$r['echelles_dediees_prevues']=1;$r['conteneurs_prevus']=81;$r['competences_feuilles_prevues']=213;
    $r['noeuds_prevus']=294;$r['pages_prevues']=71;$r['devoirs_verifies']=213;$r['guides_verifies']=71;
    $r['associations_cours_preparees']=213;$r['associations_activites_preparees']=213;
    $r['associations_natives_creees']=0;$r['associations_differees']=426;
    $r['cadres_a_creer']=$nframework;$r['echelles_a_creer']=$nscale;$r['noeuds_a_creer']=$nnode;$r['pages_a_creer']=71-$npage;
    $r['signature']=hash('sha256',bq_json([hash_file('sha256',__DIR__.'/COMPETENCES_FR.json'),$before,$nativePlan,$links,$observations]));
    $r['phase']='Contrôle terminé';
    if($mode==='controle'||($nframework+$nscale+$nnode+71-$npage)===0){
        $r['succes']=true;$r['action']=($nframework+$nscale+$nnode+71-$npage)===0?'deja_integre':'a_creer';
        if($r['action']==='deja_integre'){
            foreach($mapping as $id=>&$x)$x['competencyid']=$nativePlan['nodes_existing'][$id];
            unset($x);
            $r['cadre_id']=$nativePlan['framework_id'];$r['pages_total']=71;$r['noeuds_total']=294;
            $r['objets']=$observations;$r['associations_differees_detail']=$mapping;$r['validation_confirmee']=true;
            $r['cours_valides']=array_keys($courses);
        }
        if($lock)$lock->release();bq_fin($r,0);
    }
    bq_exige($signatureArg===$r['signature'],'État différent depuis le contrôle.');
    $snapshot=comp_snapshot($protected,$additive);
    $tx=$DB->start_delegated_transaction();
    $r['phase']='Création du cadre, de l’échelle et des compétences masqués';
    $native=comp_apply($catalogue['cadre'],$catalogue['nodes'],$nativePlan);
    bq_exige((int)$native['created_nodes']===$nnode&&(int)$native['created_scale']===$nscale&&
        (int)$native['created_framework']===$nframework&&count($native['node_ids'])===294,'Résultat natif inattendu.');
    foreach($mapping as $id=>&$x){
        bq_exige(isset($native['node_ids'][$id]),'Compétence native absente : '.$id);
        $x['competencyid']=$native['node_ids'][$id];
    }
    unset($x);
    $created=0;$receipts=[];
    foreach($plans as $code=>$p){
        $r['phase']='Page de compétences '.$code;
        $o=comp_page_creer($courses[$code],$module,$p);
        $created+=(int)($o['etat']==='cree');
        $receipts[$code]=['courseid'=>(int)$courses[$code]->id,'idnumber'=>$p['idnumber'],'sha256'=>$p['sha256']]+$o;
    }
    $r['phase']='Conservation des objets précédents et des données des utilisateurs';
    bq_exige($created===71-$npage&&count($receipts)===71,'Nombre de pages différent.');
    comp_preservation($snapshot,comp_snapshot($protected,$additive),
        ['page'=>$created,'course_modules'=>$created,'scale'=>$nscale,'competency_framework'=>$nframework,'competency'=>$nnode]);
    $after=bq_comptes($tracked);
    foreach(['grade_items','grade_categories'] as $t)bq_exige($after[$t]===$before[$t],'Carnet modifié : '.$t);
    bq_exige($after['context']===$before['context']+$created,'Nombre de contextes différent.');
    $tx->allow_commit();$tx=null;
    $r['cadres_crees_confirmes']=$nframework;$r['echelles_creees_confirmees']=$nscale;
    $r['noeuds_crees_confirmes']=$nnode;$r['pages_creees_confirmees']=$created;
    $r['cadre_id']=$native['framework_id'];$r['echelle_id']=$native['scale_id'];
    $r['noeuds_total']=294;$r['competences_feuilles_total']=213;$r['pages_total']=71;
    $r['comptes_apres']=$after;$r['cours_valides']=array_keys($courses);$r['objets']=$receipts;
    $r['identifiants_competences']=$native['node_ids'];$r['associations_differees_detail']=$mapping;
    $r['succes']=true;$r['action']='cree';$r['validation_confirmee']=true;
    $r['phase']='Référentiel et preuves intégrés ; associations natives différées';
    if($lock)$lock->release();bq_fin($r,0);
}catch(\Throwable $e){
    if($tx!==null){try{$tx->rollback($e);}catch(\Throwable $ignore){}}
    if($lock){try{$lock->release();}catch(\Throwable $ignore){}}
    $r['erreur']=$e->getMessage();$r['validation_confirmee']=false;bq_fin($r,1);
}
