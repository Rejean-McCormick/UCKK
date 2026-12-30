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
function parcours_snapshot(array $protected,array $additive):array {
    global $DB;
    $out=['fixes'=>[],'additifs'=>[]];
    foreach($protected as $t)$out['fixes'][$t]=bq_hash_table($t);
    foreach($additive as $t)$out['additifs'][$t]=uckk_matiere_hash_records($DB->get_records($t,[],'id ASC'));
    return $out;
}
function parcours_preserver(array $a,array $b,int $n):void {
    foreach($a['fixes'] as $t=>$h)bq_exige($b['fixes'][$t]===$h,'Table hors périmètre modifiée : '.$t);
    foreach($a['additifs'] as $t=>$rows){
        $after=$b['additifs'][$t];
        bq_exige(count($after)===count($rows)+$n,'Nombre de nouvelles lignes inattendu : '.$t);
        foreach($rows as $id=>$hash)bq_exige(($after[$id]??null)===$hash,'Ligne préexistante modifiée : '.$t.'/'.$id);
    }
}
$r=['mode'=>$argv[1]??'','succes'=>false,'action'=>'bloque','phase'=>'Arguments',
    'decision'=>'Guides de parcours masqués, itinéraires au choix, aucun changement de droits ni d’achèvement.',
    'guides_crees_confirmes'=>0,'guides_cours_crees_confirmes'=>0,'guides_chantiers_crees_confirmes'=>0,'cours_valides'=>[]];
$tx=null;$lock=null;
try {
    bq_exige($argc===8,'Arguments CLI incomplets.');
    [,$mode,$root,$v3,$archiveArg,$opArg,$signatureArg,$recuDefis]=$argv;
    bq_exige(in_array($mode,['controle','appliquer'],true)&&ctype_digit($archiveArg)&&ctype_digit($opArg),'Arguments invalides.');
    bq_exige($mode==='controle'?(in_array((int)$archiveArg,[0,1],true)&&in_array((int)$opArg,[0,2],true)):
        ((int)$archiveArg===1&&(int)$opArg===2&&preg_match('/^[a-f0-9]{64}$/D',$signatureArg)===1),'Périmètre non confirmé.');
    $r['phase']='Corpus et reçu des défis interactifs';
    $production=dirname($v3);
    $matierePath=$production.'/cours-v2/integration-matiere/MATIERE_COURS_FR.json';
    $helper=$production.'/cours-v2/integration-matiere/pages_matiere.php';
    $matiere=json_decode(bq_charge($matierePath,'edff1c9defc445e4848218abd22cb9c10ec0af216a1087830f7e965b95ced799'),true,512,JSON_THROW_ON_ERROR);
    bq_charge($helper,'4216637b605a85461949a7cba52313f04a20247ed2b59a1f10d947d9ff049e0a');
    $catalogue=json_decode(bq_charge(__DIR__.'/PARCOURS_FR.json','74aa4f5601f853d6fea7272374075d000ab72d3a365c291b4f0bfdf8fbf652c7'),true,512,JSON_THROW_ON_ERROR);
    bq_exige(is_readable($recuDefis)&&filesize($recuDefis)>0&&filesize($recuDefis)<20000000,'Reçu des défis introuvable.');
    $recu=json_decode(file_get_contents($recuDefis),true,512,JSON_THROW_ON_ERROR)['application']??[];
    bq_exige(($recu['succes']??false)===true&&($recu['validation_confirmee']??false)===true&&
        ($recu['signature']??'')==='574676b4acf69e7210d85c4a8c092ce31766cd4e49b846422fca875b9215f82d'&&
        ($recu['activites_total']??0)===71&&($recu['qcm_total']??0)===355&&($recu['liaisons_total']??0)===355&&
        count($recu['objets']??[])===71,'Reçu des 71 défis non reconnu.');
    $sources=[];foreach($matiere['cours'] as $c)$sources[$c['code']]=$c;
    bq_exige(count($sources)===71&&count($catalogue['cours'])===71&&count($catalogue['chantiers'])===3,'Catalogue incomplet.');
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
    require_once(__DIR__.'/pages_parcours.php');
    $module=uckk_matiere_module_page();
    $r['archiveid']=1;$r['fonds_id']=1;$r['operateur_id']=2;
    if($mode==='appliquer'){
        $lock=\core\lock\lock_config::get_lock_factory('uckk_integration_editoriale')->get_lock('premier_lot_20261229',10);
        bq_exige((bool)$lock,'Intégration déjà en cours.');
    }
    $protected=['uckkarchive_media','uckkarchive_media_source','uckkarchive_external_work','uckkarchive_media_version',
        'uckkarchive_media_tag','uckkarchive_media_collection','uckkarchive_media_collection_item','uckkarchive_library',
        'uckkarchive_library_site','uckkarchive_library_bridge','assign','assign_plugin_config','assign_submission','assign_grades',
        'grade_grades','qbank','qtype_essay_options','quiz_attempts','quiz_grades','question_usages','question_attempts',
        'question_set_references','question_categories','question_bank_entries','question_versions','question','question_answers',
        'qtype_multichoice_options','quiz','quiz_slots','quiz_sections','question_references'];
    $additive=['page','course_modules'];
    $tracked=array_merge($protected,$additive,['context','grade_items','grade_categories']);
    $before=bq_comptes($tracked);$r['comptes_avant']=$before;
    bq_exige($before['page']>=1207&&$before['assign']>=213&&$before['uckkarchive_media']>=234&&
        $before['uckkarchive_media_collection']>=71&&$before['uckkarchive_media_collection_item']>=347&&
        $before['question']>=1167&&$before['quiz']>=145&&$before['question_references']>=1167,'Contenu des chantiers précédents incomplet.');
    if(in_array((string)$CFG->dbtype,['mariadb','mysqli'],true))
        foreach(array_merge($tracked,['course','course_sections','course_format_options']) as $t){
            $engine=$DB->get_field_sql('SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',['t'=>$CFG->prefix.$t]);
            bq_exige(strtolower((string)$engine)==='innodb','Table non transactionnelle : '.$t);
        }
    $r['phase']='Raccordement des liens natifs';
    $courses=[];$plans=[];$obs=[];$guides=[];$sourceLinks=[];$nLinks=0;
    foreach($catalogue['cours'] as $t){
        $code=$t['code'];
        bq_exige(isset($sources[$code])&&!isset($courses[$code]),'Cours de parcours absent ou dupliqué : '.$code);
        $src=$sources[$code];
        $c=$DB->get_record('course',['shortname'=>$code,'idnumber'=>$code],'*',MUST_EXIST);
        $c=uckk_matiere_identite($code,(int)$c->id,$src['titre']);
        $courses[$code]=$c;
        $links=[];$prefix='UCKK-V2-MAT-'.$code.'-';
        foreach($src['pages'] as $p){
            if($p['usage']!=='apprenant')continue;
            $key=substr($p['idnumber'],strlen($prefix));
            $links[$key]=parcours_module($c,$p['idnumber'],'page');
        }
        $links['INDEX']=parcours_module($c,'UCKK-V2-INDEX-'.$code,'page');
        foreach(['FORMATIF','INTEGRATEUR','FINAL'] as $key)
            $links[$key]=parcours_module($c,'UCKK-V2-ACT-'.$code.'-'.$key,'assign');
        $links['QUIZ']=parcours_module($c,'UCKK-V2-QUIZ-'.$code,'quiz');
        $links['QCM']=parcours_module($c,'UCKK-V2-QCM-QUIZ-'.$code,'quiz');
        $rr=$recu['objets'][$code]['activite']??[];
        bq_exige($links['QCM']['cmid']===(int)($rr['cmid']??0)&&$links['QCM']['instance']===(int)($rr['instance']??0)&&
            (int)$DB->count_records('quiz_slots',['quizid'=>$links['QCM']['instance']])===5,'Défi interactif différent : '.$code);
        bq_exige(count($links)===21,'Nombre de liens éditoriaux inattendu : '.$code);
        $nLinks+=count($links);$sourceLinks[$code]=$links;
        $p=parcours_page('UCKK-V2-PARCOURS-'.$code,'Parcours à la carte',parcours_contenu($t,$links));
        $plans[$code]=$p;$obs[$code]=parcours_observer($c,$module,$p);
        if($obs[$code]['etat']==='deja_integre')$guides[$code]=['cmid'=>$obs[$code]['cmid'],'titre'=>$src['titre']];
    }
    bq_exige(count($courses)===71&&isset($courses['UCKK-TC101'])&&(int)$courses['UCKK-TC101']->id===2,'Cours hôte ou périmètre différent.');
    $host=$courses['UCKK-TC101'];
    $programme=[];$presentChantiers=0;
    foreach($catalogue['chantiers'] as $g){
        $id='UCKK-V2-PARCOURS-CHANTIER-'.$g['numero'];
        if(count($guides)===71){
            $p=parcours_chantier($g,$guides);
            $o=parcours_observer($host,$module,$p);
            $programme[$id]=$o;
            $presentChantiers+=(int)($o['etat']==='deja_integre');
        } else {
            bq_exige(!$DB->record_exists('course_modules',['idnumber'=>$id])&&
                !$DB->record_exists('page',['course'=>2,'name'=>'Parcours — '.$g['titre']]),'Chantier présent avant ses guides : '.$id);
            $programme[$id]=['etat'=>'a_creer'];
        }
    }
    $n=count($guides)+$presentChantiers;
    $r['guides_cours_prevus']=71;$r['guides_chantiers_prevus']=3;$r['guides_prevus']=74;
    $r['itineraires_cours_prevus']=213;$r['activites_sources_verifiees']=$nLinks;$r['liens_intercours_prevus']=71;
    $r['guides_deja_presents']=$n;$r['guides_a_creer']=74-$n;
    $r['signature']=hash('sha256',bq_json([hash_file('sha256',__DIR__.'/PARCOURS_FR.json'),$before,$sourceLinks,$obs,$programme]));
    $r['phase']='Contrôle terminé';
    if($mode==='controle'||$n===74){
        $r['succes']=true;$r['action']=$n===74?'deja_integre':'a_creer';
        if($n===74){$r['guides_total']=74;$r['guides_cours_total']=71;$r['guides_chantiers_total']=3;$r['validation_confirmee']=true;$r['cours_valides']=array_keys($courses);$r['objets']=$obs+$programme;}
        if($lock)$lock->release();bq_fin($r,0);
    }
    bq_exige($signatureArg===$r['signature'],'État du périmètre changé depuis le contrôle.');
    $r['phase']='Création native des guides';
    $snapshot=parcours_snapshot($protected,$additive);
    $tx=$DB->start_delegated_transaction();
    $receipts=[];$createdCourses=0;$createdChantiers=0;
    foreach($plans as $code=>$p){
        $r['phase']='Guide '.$code;
        $o=parcours_creer($courses[$code],$module,$p);
        $createdCourses+=(int)($o['etat']==='cree');
        $guides[$code]=['cmid'=>$o['cmid'],'titre'=>$sources[$code]['titre']];
        $receipts[$code]=['courseid'=>(int)$courses[$code]->id,'idnumber'=>$p['idnumber'],'sha256'=>$p['sha256']]+$o;
    }
    foreach($catalogue['chantiers'] as $g){
        $r['phase']='Chantier '.$g['numero'];
        $p=parcours_chantier($g,$guides);
        $o=parcours_creer($host,$module,$p);
        $createdChantiers+=(int)($o['etat']==='cree');
        $receipts[$p['idnumber']]=['courseid'=>2,'idnumber'=>$p['idnumber'],'sha256'=>$p['sha256']]+$o;
    }
    $r['phase']='Vérification de la conservation des objets précédents';
    $created=$createdCourses+$createdChantiers;
    bq_exige($created===74-$n&&count($receipts)===74,'Nombre de guides créés différent du plan.');
    parcours_preserver($snapshot,parcours_snapshot($protected,$additive),$created);
    $after=bq_comptes($tracked);
    foreach(['grade_items','grade_categories'] as $t)bq_exige($after[$t]===$before[$t],'Carnet modifié : '.$t);
    bq_exige($after['context']===$before['context']+$created,'Nombre de contextes différent.');
    $tx->allow_commit();$tx=null;
    $r['guides_crees_confirmes']=$created;$r['guides_cours_crees_confirmes']=$createdCourses;
    $r['guides_chantiers_crees_confirmes']=$createdChantiers;$r['comptes_apres']=$after;
    $r['guides_total']=74;$r['guides_cours_total']=71;$r['guides_chantiers_total']=3;
    $r['cours_valides']=array_keys($courses);$r['objets']=$receipts;
    $r['succes']=true;$r['action']='cree';$r['validation_confirmee']=true;
    $r['phase']='Tous les parcours vérifiés';
    if($lock)$lock->release();bq_fin($r,0);
}catch(\Throwable $e){
    if($tx!==null){try{$tx->rollback($e);}catch(\Throwable $ignore){}}
    if($lock){try{$lock->release();}catch(\Throwable $ignore){}}
    $r['erreur']=$e->getMessage();$r['validation_confirmee']=false;bq_fin($r,1);
}
