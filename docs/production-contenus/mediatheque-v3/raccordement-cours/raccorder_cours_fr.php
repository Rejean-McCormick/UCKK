<?php
declare(strict_types=1);
define('CLI_SCRIPT', true);
use mod_uckkarchive\local\{media, media_source, external_work, media_policy, media_library_scope};

final class LotInterrompu extends RuntimeException {}
function uckk_lot_garde(bool $ok,string $msg):void {if(!$ok)throw new LotInterrompu($msg);}
function uckk_lot_j($v):string {return json_encode($v,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);}
function uckk_lot_empreinte($v):string {return hash('sha256',uckk_lot_j($v));}
function uckk_lot_ligne(object $o):string {$a=get_object_vars($o);ksort($a);return uckk_lot_empreinte($a);}
function uckk_lot_charge(string $p,string $sha):string {
    uckk_lot_garde(is_readable($p)&&hash_file('sha256',$p)===$sha,'Référence éditoriale absente ou modifiée : '.basename($p));
    $s=file_get_contents($p);uckk_lot_garde(is_string($s),'Lecture impossible.');return $s;
}
function uckk_lot_choix(array $items,string $key,string $id):array {
    $a=array_values(array_filter($items,fn($x)=>($x[$key]??null)===$id));
    uckk_lot_garde(count($a)===1,'Identité éditoriale ambiguë.');return $a[0];
}
function uckk_lot_snapshot(array $tables):array {
    global $DB;$r=[];
    foreach($tables as $t){
        uckk_lot_garde($DB->count_records($t)<=10000,'Périmètre inattendu.');
        $r[$t]=[];
        foreach($DB->get_records($t,[],'id ASC') as $id=>$o){$r[$t][(int)$id]=uckk_lot_ligne($o);}
    }return $r;
}
function uckk_lot_verify(object $o,array $fields):void {
    foreach($fields as $k=>$v){uckk_lot_garde(property_exists($o,$k)&&(string)$o->$k===(string)$v,'Champ natif non persisté : '.$k);}
}
function uckk_lot_verifmeta(object $o,array $metadata):void {
    uckk_lot_garde(json_decode((string)$o->metadata,true,512,JSON_THROW_ON_ERROR)===$metadata,'Métadonnées persistées différentes.');
}
function uckk_lot_delta(array $a,array $b,array $new):void {
    foreach($a as $t=>$rows){
        foreach($rows as $id=>$h){uckk_lot_garde(($b[$t][$id]??null)===$h,'Ligne préexistante modifiée : '.$t);}
        $x=array_keys(array_diff_key($b[$t],$rows));$y=$new[$t]??[];sort($x);sort($y);
        uckk_lot_garde($x===$y,'Delta non prévu : '.$t);
    }
}
function rpc_rel(string $base,string $rel):string {
    uckk_lot_garde(!str_contains($rel,'\\')&&!str_contains($rel,':')&&!str_starts_with($rel,'/')&&
        !in_array('..',explode('/',$rel),true)&&!in_array('',explode('/',$rel),true),'Chemin éditorial hors périmètre.');
    return $base.'/'.$rel;
}
function rpc_loopback(string $host):bool {return in_array(strtolower(trim($host,'[] ')),['localhost','127.0.0.1','::1'],true);}
function rpc_files():array {
    global $DB;$out=[];
    foreach($DB->get_records('files',['component'=>'mod_uckkarchive'],'id ASC') as $id=>$o)$out[(int)$id]=uckk_lot_ligne($o);
    return $out;
}
$r=['mode'=>$argv[1]??'','succes'=>false,'action'=>'bloque','phase'=>'Arguments','decision'=>'Aucune publication ni ouverture des accès.'];
$tx=null;$lock=null;$commis=false;
try {
    uckk_lot_garde($argc===7,'Arguments CLI incomplets.');
    [,$mode,$root,$v3,$archiveArg,$opArg,$signatureArg]=$argv;
    uckk_lot_garde(in_array($mode,['controle','appliquer'],true)&&ctype_digit($archiveArg)&&ctype_digit($opArg),'Arguments invalides.');
    uckk_lot_garde($mode==='controle'?(in_array((int)$archiveArg,[0,1],true)&&in_array((int)$opArg,[0,2],true)):
        ((int)$archiveArg===1&&(int)$opArg===2&&preg_match('/^[a-f0-9]{64}$/D',$signatureArg)===1),'Périmètre non confirmé.');
    $r['phase']='Source éditoriale et reçu d’intégration';
    $data=json_decode(uckk_lot_charge(__DIR__.'/CORPUS_COURS_FR.json','7e646ecadaf6c6d10db60cf1cf6449e49a9d2f3d7f8eaf3e56c6dd8d9108ad95'),true,512,JSON_THROW_ON_ERROR);
    $cours=$data['cours'];$production=dirname($v3);
    uckk_lot_garde(is_array($cours)&&count($cours)===71,'Nombre de cours différent.');
    foreach($data['dependances'] as $d)uckk_lot_charge(rpc_rel($production,$d['fichier']),$d['sha256']);
    $codes=[];$liens=0;
    foreach($cours as $c){
        $code=$c['code'];
        uckk_lot_garde(is_string($code)&&preg_match('/^UCKK-(?:TC|GJS|SP|EC|IS|AS|KOA)[0-9]{3}$/D',$code)===1&&
            !isset($codes[$code])&&is_array($c['ressources'])&&count($c['ressources'])>0,'Cours éditorial absent ou répété.');
        $codes[$code]=true;uckk_lot_charge(rpc_rel($production,$c['fichier']),$c['sha256']);$liens+=count($c['ressources']);
    }
    uckk_lot_garde($liens===347,'Nombre de relations RC différent.');
    foreach($data['fiches'] as $f)uckk_lot_charge(rpc_rel($production,$f['fichier']),$f['sha256']);
    $r['cours_prevus']=count($codes);$r['liaisons_prevues']=$liens;
    $r['phase']='Cible locale réelle';
    uckk_lot_garde(is_file($root.'/config.php'),'Configuration Moodle absente.');
    require_once($root.'/config.php');
    global $DB,$CFG;
    uckk_lot_garde(rpc_loopback((string)parse_url($CFG->wwwroot,PHP_URL_HOST))&&rpc_loopback((string)$CFG->dbhost),'Cible non locale.');
    uckk_lot_garde(in_array((string)$CFG->dbtype,['mariadb','mysqli'],true),'Moteur de base non qualifié.');
    $hashes=[
        'mod/uckkarchive/classes/local/media_collection.php'=>'d8ae70049bcee5a108a22e48a9b827aaf2e3963e25f329c1e41c61c1532ecf09',
        'mod/uckkarchive/classes/local/media_policy.php'=>'c6718c2df88906bb92166856bde043e8652906e892c3d672c2a1a64c14487a13',
        'mod/uckkarchive/classes/local/context_resolver.php'=>'87b2ffcd4d92ba16f34788b8a9928d18bd2d76a368a9ae5119f52af6db33f695',
        'mod/uckkarchive/classes/local/media_library_scope.php'=>'4abff7de5fc9ebb47c20d4d3c6545d724fd7ac96b2bb0ce09d6de06b7036d056',
        'mod/uckkarchive/media.php'=>'0c100fd6da61d1833cf7f7d9b0e9a563226cc26ed632e3119d88ce9ca139998b',
        'course/format/uckk/classes/local/sectionmap.php'=>'3598aac7015c3059c816d8197d51ffd9783baf64a224d12f5c3c6cea632f3dde'];
    foreach($hashes as $p=>$h){
        $path=$CFG->dirroot.'/'.$p;
        uckk_lot_garde(is_readable($path)&&hash('sha256',str_replace("\r\n","\n",file_get_contents($path)))===$h,'Code actif différent : '.$p);
    }
    require_once(__DIR__.'/collections_cours.php');require_once(__DIR__.'/pages_cours.php');
    if($mode==='appliquer'){
        $lock=\core\lock\lock_config::get_lock_factory('uckk_integration_editoriale')->get_lock('premier_lot_20261229',10);
        uckk_lot_garde((bool)$lock,'Une intégration est déjà en cours.');$tx=$DB->start_delegated_transaction();
    }
    $r['phase']='Hôte, fonds et opérateur';
    $a=$DB->get_record('uckkarchive',['id'=>1],'*',MUST_EXIST);
    uckk_lot_garde((int)$a->course===2&&$a->status==='active'&&$a->name==='Archive du tronc commun','Archive hôte différente.');
    $mod=$DB->get_record('modules',['name'=>'uckkarchive'],'id',MUST_EXIST);
    $cm=$DB->get_record('course_modules',['id'=>3,'course'=>2,'module'=>(int)$mod->id,'instance'=>1],'*',MUST_EXIST);
    uckk_lot_garde((int)$cm->deletioninprogress===0,'Archive en cours de suppression.');
    $ctx=context_module::instance(3);uckk_lot_garde((int)$ctx->id===35,'Contexte archive différent.');
    $scope=new media_library_scope();
    $lib=$scope->resolve_by_slug('uckk');
    $site=$DB->get_records('uckkarchive_library_site',['sitekey'=>'uckk','status'=>'active','role'=>'primary']);
    uckk_lot_garde($lib&&(int)$lib->id===1&&count($site)===1&&(int)reset($site)->libraryid===1,'Fonds UCKK non confirmé.');
    $op=$DB->get_record('user',['id'=>2,'deleted'=>0,'suspended'=>0],'*',MUST_EXIST);
    uckk_lot_garde(is_siteadmin($op),'Administrateur actif requis.');
    \core\session\manager::set_user($op);
    uckk_lot_garde(media_policy::can_manage_collections($ctx,$op),'Gestion des collections non autorisée.');
    require_capability('mod/uckkarchive:viewrestrictedmedia',$ctx,$op);
    $r['archiveid']=1;$r['operateur_id']=2;$r['fonds_id']=1;$r['hote']=['archiveid'=>1,'courseid'=>2,'cmid'=>3,'contextid'=>35];
    $archiveTables=['uckkarchive_media','uckkarchive_media_source','uckkarchive_external_work','uckkarchive_media_version',
        'uckkarchive_media_tag','uckkarchive_media_collection','uckkarchive_media_collection_item','uckkarchive_library',
        'uckkarchive_library_site','uckkarchive_library_bridge'];
    $allTables=array_merge($archiveTables,['course_modules','page','course_format_options']);
    foreach(array_merge($allTables,['course','course_sections','context','files']) as $t){
        $e=$DB->get_field_sql('SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',['t'=>$CFG->prefix.$t]);
        uckk_lot_garde(strtolower((string)$e)==='innodb','Moteur transactionnel non confirmé : '.$t);
    }
    $r['phase']='Contrôle des médias réellement intégrés';
    $avant=uckk_lot_snapshot($allTables);
    $expected=[234,234,68,64,381,null,null,3,3,0];
    foreach($archiveTables as $i=>$t)if($expected[$i]!==null)uckk_lot_garde(count($avant[$t])===$expected[$i],'Compte réel différent : '.$t);
    $filesBefore=rpc_files();uckk_lot_garde(count($filesBefore)===128,'Le stockage archive diffère du reçu.');
    uckk_lot_garde($DB->count_records('uckkarchive_media',['archiveid'=>1,'courseid'=>2,'cmid'=>3,'contextid'=>35,'libraryid'=>1])===234,'Hôte des médias différent.');
    $seen=[];uckk_lot_garde(count($data['recu_import'])===408,'Reçu incomplet.');
    foreach($data['recu_import'] as $v){
        $t=$v['table'];$id=(int)$v['id'];$k=$t.':'.$id;
        uckk_lot_garde(in_array($t,array_slice($archiveTables,0,3),true)&&!isset($seen[$k])&&
            ($avant[$t][$id]??null)===$v['empreinte_ligne'],'Ligne réelle différente du reçu : '.$k);
        $seen[$k]=true;
        $row=$DB->get_record($t,['id'=>$id],'id,uuid',MUST_EXIST);
        uckk_lot_garde($row->uuid===$v['uuid'],'UUID réel différent : '.$k);
    }
    $r['lignes_import_verifiees']=count($seen);
    $r['phase']='Résolution exacte des 71 cours';
    $courses=[];
    foreach(array_keys($codes) as $code){
        $s=$DB->get_records('course',['shortname'=>$code]);$n=$DB->get_records('course',['idnumber'=>$code]);
        uckk_lot_garde(count($s)===1&&count($n)===1,'Cours absent ou ambigu : '.$code);
        $c=reset($s);$c2=reset($n);
        uckk_lot_garde((int)$c->id===(int)$c2->id&&$c->shortname===$code&&$c->idnumber===$code&&$c->format==='uckk','Identité différente : '.$code);
        $courses[$code]=$c;
        foreach(range(0,8) as $k)uckk_lot_garde($DB->count_records('course_sections',['course'=>(int)$c->id,'section'=>$k])===1,'Section canonique absente ou ambiguë : '.$code.' / '.$k);
    }
    uckk_lot_garde(count(array_unique(array_map(fn($x)=>(int)$x->id,$courses)))===71,'Cours Moodle répété.');
    $r['cours_reconnus']=count($courses);
    $r['phase']='Plan des collections et des pages';
    $cp=uckk_collections_plan($cours,2);$pp=uckk_rpc_plan_pages($cours,$courses,[]);
    $present=0;foreach($pp as $p)if($p['observation']['etat']==='deja_integre')++$present;
    uckk_lot_garde(count($pp)===71&&in_array($present,[0,71],true),'Lot de pages partiel : arrêt.');
    $deja=$present===71;
    uckk_lot_garde(($cp['action']==='deja_integre')===$deja,'Collections et pages en états différents : arrêt.');
    uckk_lot_garde(count($avant['uckkarchive_media_collection'])===($deja?71:0)&&count($avant['uckkarchive_media_collection_item'])===($deja?347:0),'Collections non prévues.');
    $r['comptes_avant']=array_map('count',$avant);$r['fichiers_archive_avant']=count($filesBefore);
    // Confirmer le retour au périmètre constaté avant la tentative non validée.
    $comptesReprise=['course_modules'=>332,'page'=>0,'course_format_options'=>4675,
        'uckkarchive_media_collection'=>0,'uckkarchive_media_collection_item'=>0];
    $r['format_html']=['type'=>get_debug_type(FORMAT_HTML),'valeur'=>(string)FORMAT_HTML];
    if(!$deja){
        foreach($comptesReprise as $t=>$n)uckk_lot_garde(count($avant[$t])===$n,'État différent du reçu avant la reprise : '.$t);
        $r['etat_avant_reprise']='Comptes initiaux retrouvés, aucune collection ou page résiduelle.';
    }else{
        $r['etat_avant_reprise']='Lot complet reconnu, aucune écriture nécessaire.';
    }
    $r['plan']=['collections'=>71,'liaisons'=>347,'pages'=>71,'section'=>8];
    $r['signature']=uckk_lot_empreinte([hash_file('sha256',__DIR__.'/CORPUS_COURS_FR.json'),$avant,$filesBefore,
        uckk_lot_ligne($a),uckk_lot_ligne($cm),$cp['signature'],$pp]);
    $r['phase']='Contrôle terminé';
    if($mode==='controle'){$r['succes']=true;$r['action']=$deja?'deja_integre':'a_creer';}
    else{
        uckk_lot_garde(hash_equals($r['signature'],$signatureArg),'État différent du contrôle confirmé.');
        uckk_lot_garde(!$deja,'Lot déjà complet : refaire un contrôle.');
        $r['phase']='Création native des collections';$collections=uckk_collections_apply($cp,2);
        $r['phase']='Création native des pages';$pages=uckk_rpc_creer_pages($pp);
        uckk_lot_garde(count($pages)===71,'Création des pages incomplète.');
        $r['phase']='Vérification des deltas';$apres=uckk_lot_snapshot($allTables);
        $new=['uckkarchive_media_collection'=>[], 'uckkarchive_media_collection_item'=>[], 'course_modules'=>[], 'page'=>[]];
        $recus=[];
        foreach($pages as $code=>$p){
            $c=$collections['cours'][$code];
            uckk_lot_garde($p['etat']==='cree'&&count($c['membres'])===count($c['ressources']),'Cours non confirmé : '.$code);
            $new['uckkarchive_media_collection'][]=(int)$c['collectionid'];
            $new['course_modules'][]=(int)$p['cmid'];$new['page'][]=(int)$p['instance'];
            $recus[$code]=['collectionid'=>$c['collectionid'],'uuid_collection'=>$c['uuid_collection'],'cmid'=>$p['cmid'],
                'pageid'=>$p['instance'],'empreinte_page'=>$p['empreinte_page']];
        }
        // Les jonctions ont été intégralement relues par le sous-adaptateur.
        $new['uckkarchive_media_collection_item']=array_keys(array_diff_key($apres['uckkarchive_media_collection_item'],$avant['uckkarchive_media_collection_item']));
        uckk_lot_garde(count($new['uckkarchive_media_collection_item'])===347,'Nombre de jonctions différent.');
        uckk_lot_delta($avant,$apres,$new);
        uckk_lot_garde(rpc_files()===$filesBefore,'Stockage archive modifié.');
        // Le cours hôte reçoit lui aussi une page, l’activité archive reste intacte.
        uckk_lot_garde(uckk_lot_ligne($DB->get_record('uckkarchive',['id'=>1],'*',MUST_EXIST))===uckk_lot_ligne($a),'Archive hôte modifiée.');
        $r['comptes_apres']=array_map('count',$apres);$r['fichiers_archive_apres']=count($filesBefore);
        $r['collections_creees']=71;$r['liaisons_creees']=347;$r['pages_creees']=71;$r['cours']=$recus;
        $tx->allow_commit();$tx=null;$commis=true;
        $r['succes']=true;$r['action']='cree';$r['phase']='Transaction validée';
    }
}catch(Throwable $e){
    if($tx){
        try{$tx->rollback($e);}catch(Throwable $ignore){}
        $tx=null;
        // Vérification de l'annulation sur les tables suivies, pas une restauration globale.
        $r['annulation_tables_suivies_verifiee']=false;
        try{
            if(isset($avant,$allTables,$filesBefore)&&!$DB->is_transaction_started()){
                $relues=uckk_lot_snapshot($allTables);
                $r['comptes_apres_annulation']=array_map('count',$relues);
                $r['annulation_tables_suivies_verifiee']=($relues===$avant&&rpc_files()===$filesBefore);
            }
        }catch(Throwable $ignore){}
    }
    $r['succes']=false;$r['action']='bloque';
    $r['erreur']=$e instanceof LotInterrompu||get_class($e)===RuntimeException::class?$e->getMessage():'Exception Moodle : '.get_class($e);
    $r['validation_confirmee']=$commis;$r['decision']='Arrêt : examiner le rapport réel avant toute relance.';
}finally{if($lock)$lock->release();}
echo uckk_lot_j($r),PHP_EOL;exit($r['succes']?0:1);
