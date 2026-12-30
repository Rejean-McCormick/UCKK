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
    global $DB,$uckk_devoirs_cours_autorises;$r=[];
    foreach($tables as $t){
        uckk_lot_garde($DB->count_records($t)<=10000,'Périmètre inattendu.');
        $r[$t]=[];
        foreach($DB->get_records($t,[],'id ASC') as $id=>$o){
            // Indicateurs techniques du recalcul des totaux des 71 cours, sans changement de pondération.
            if($t==='grade_items'&&in_array((int)$o->courseid,$uckk_devoirs_cours_autorises??[],true)&&
                in_array((string)$o->itemtype,['course','category'],true)){
                unset($o->needsupdate,$o->timemodified);
            }
            $r[$t][(int)$id]=uckk_lot_ligne($o);
        }
    }return $r;
}
function uckk_lot_verify(object $o,array $fields):void {
    foreach($fields as $k=>$v){uckk_lot_garde(property_exists($o,$k)&&(string)$o->$k===(string)$v,'Champ natif non persisté : '.$k);}
}
function uckk_lot_verifmeta(object $o,array $metadata):void {
    uckk_lot_garde(json_decode((string)$o->metadata,true,512,JSON_THROW_ON_ERROR)===$metadata,'Métadonnées persistées différentes.');
}
/** Champs techniques uniquement, sans données d'apprenant. */
function uckk_lot_grade_diag(string $table,array $ids):array {
    global $DB;$out=[];
    foreach($ids as $id){
        if($table==='grade_items'){
            $v=$DB->get_record('grade_items',['id'=>(int)$id],
                'id,courseid,categoryid,itemtype,itemmodule,iteminstance,itemnumber,gradetype,scaleid,outcomeid,weightoverride',IGNORE_MISSING);
            if($v)$out[]=(array)$v+['nombre_lignes_notes'=>$DB->count_records('grade_grades',['itemid'=>(int)$id])];
        }elseif($table==='grade_categories'){
            $v=$DB->get_record('grade_categories',['id'=>(int)$id],'id,courseid,parent,path,depth',IGNORE_MISSING);
            if($v)$out[]=(array)$v;
        }
    }
    return $out;
}
function uckk_lot_delta(array $a,array $b,array $new,array &$rapport):void {
    foreach($a as $t=>$rows){
        foreach($rows as $id=>$h){
            if(($b[$t][$id]??null)!==$h){
                $rapport['diagnostic_delta']=['table'=>$t,'id_preexistant'=>(int)$id,
                    'etat'=>isset($b[$t][$id])?'modifie':'absent'];
                throw new LotInterrompu('Ligne préexistante modifiée : '.$t.' / '.$id);
            }
        }
        $x=array_keys(array_diff_key($b[$t],$rows));$y=$new[$t]??[];sort($x);sort($y);
        if($x!==$y){
            $extras=array_values(array_diff($x,$y));$manquants=array_values(array_diff($y,$x));
            $rapport['diagnostic_delta']=['table'=>$t,'ids_attendus'=>$y,'ids_observes'=>$x,
                'ids_inattendus'=>$extras,'ids_manquants'=>$manquants,
                'lignes_inattendues'=>uckk_lot_grade_diag($t,$extras)];
            throw new LotInterrompu('Delta non prévu : '.$t.' ; attendus='.count($y).', observés='.count($x));
        }
    }
}
/** Lecture directe des catégories et totaux sans API d'initialisation paresseuse. */
function uckk_lot_grade_structure(array $g,array $courses):array {
    global $DB;$out=[];
    foreach($g as $code){
        $cid=(int)$courses[$code]->id;
        $cats=$DB->get_records('grade_categories',['courseid'=>$cid],'id ASC');
        $racines=[];$totaux=[];
        foreach($cats as $cat)if(empty($cat->parent))$racines[]=(int)$cat->id;
        foreach($DB->get_records('grade_items',['courseid'=>$cid],'id ASC') as $item){
            if(in_array((string)$item->itemtype,['course','category'],true)){
                $k=(int)$item->iteminstance;$totaux[$k][]=$item;
            }
        }
        uckk_lot_garde(count($racines)<=1,'Racine du carnet ambiguë : '.$code);
        $out[$cid]=['code'=>$code,'categories'=>$cats,'racines'=>$racines,'totaux'=>$totaux,
            'nombre_elements'=>$DB->count_records('grade_items',['courseid'=>$cid])];
    }
    return $out;
}
/** Reconnaît exclusivement les totaux natifs initialisés par l'API pour le cours concerné. */
function uckk_lot_grade_reconcilier(array $structAvant,array $structApres,array $avant,array $apres,
                                   array &$new,array &$rapport):array {
    global $DB;
    $extraItems=array_values(array_diff(array_keys(array_diff_key($apres['grade_items'],$avant['grade_items'])),$new['grade_items']));
    $extraCats=array_keys(array_diff_key($apres['grade_categories'],$avant['grade_categories']));
    $rapport['diagnostic_grade_groupe']=['extras_avant_reconnaissance'=>uckk_lot_grade_diag('grade_items',$extraItems),
        'categories_ajoutees'=>uckk_lot_grade_diag('grade_categories',$extraCats)];
    $valides=[];$catValides=[];
    foreach($extraItems as $id){
        $g=$DB->get_record('grade_items',['id'=>(int)$id],'*',MUST_EXIST);
        $cid=(int)$g->courseid;$catid=(int)$g->iteminstance;
        $a=$structAvant[$cid]??null;$b=$structApres[$cid]??null;
        if(!$a||!$b||!isset($b['categories'][$catid])||isset($a['totaux'][$catid])||
            count($b['totaux'][$catid]??[])!==1||(int)$b['totaux'][$catid][0]->id!==(int)$id)continue;
        $cat=$b['categories'][$catid];$racine=empty($cat->parent);
        $type=$racine?'course':'category';
        if((string)$g->itemtype!==$type||!empty($g->itemmodule)||!empty($g->itemnumber)||
            (!empty($g->categoryid)&&(int)$g->categoryid!==(int)$cat->parent)||
            (int)$g->gradetype!==(int)GRADE_TYPE_VALUE||!empty($g->scaleid)||!empty($g->outcomeid)||
            !empty($g->calculation)||!empty($g->weightoverride)||(float)$g->gradepass!==0.0||
            (float)$g->multfactor!==1.0||(float)$g->plusfactor!==0.0||
            $DB->count_records('grade_grades',['itemid'=>(int)$id])!==0)continue;
        if(isset($a['categories'][$catid])){
            if(!isset($avant['grade_categories'][$catid])||
                $avant['grade_categories'][$catid]!==($apres['grade_categories'][$catid]??null))continue;
            if(!$racine&&!isset($a['categories'][(int)$cat->parent]))continue;
        }else{
            // Un carnet entièrement vide peut être initialisé par Moodle. Une seule
            // racine native est tolérée, jamais une catégorie nouvelle arbitraire.
            if(!$racine||count($a['categories'])!==0||$a['nombre_elements']!==0||
                count($b['categories'])!==1||!in_array($catid,$extraCats,true)||
                (int)$cat->depth!==1||!in_array((string)$cat->path,['/'.$catid,'/'.$catid.'/'],true))continue;
            $catValides[$catid]=true;
        }
        $valides[]=['cours'=>$a['code'],'courseid'=>$cid,'grade_item_id'=>(int)$id,
            'categorie_id'=>$catid,'categorie_creee'=>!isset($a['categories'][$catid]),'type'=>$type];
        $new['grade_items'][]=(int)$id;
    }
    $new['grade_categories']=array_keys($catValides);
    $rapport['diagnostic_grade_groupe']['totaux_reconnus']=$valides;
    return $valides;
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
// Premier cours réel, puis groupes de cinq cours : créations de devoirs uniquement.
$r=['mode'=>$argv[1]??'','succes'=>false,'action'=>'bloque','phase'=>'Arguments',
    'decision'=>'Devoirs masqués, sans notation native ; aucune publication.','groupes_valides'=>[],
    'devoirs_crees_confirmes'=>0,'cours_crees_confirmes'=>0];
$tx=null;$lock=null;$avantGroupe=null;$dernierEtat=null;
try {
    uckk_lot_garde($argc===8,'Arguments CLI incomplets.');
    [,$mode,$root,$v3,$archiveArg,$opArg,$signatureArg,$recuMatiere]=$argv;
    uckk_lot_garde(in_array($mode,['controle','appliquer'],true)&&ctype_digit($archiveArg)&&ctype_digit($opArg),'Arguments invalides.');
    uckk_lot_garde($mode==='controle'?(in_array((int)$archiveArg,[0,1],true)&&in_array((int)$opArg,[0,2],true)):
        ((int)$archiveArg===1&&(int)$opArg===2&&preg_match('/^[a-f0-9]{64}$/D',$signatureArg)===1),'Périmètre non confirmé.');
    $r['phase']='Corpus et reçus précédents';
    $production=dirname($v3);$matiereDir=$production.'/cours-v2/integration-matiere';
    uckk_lot_charge($matiereDir.'/MANIFESTE_MATIERE_FR.json','91d61ead5f95acb61b8a92d829b0d12d4fcd6abce375d2460ffc8e5cbdc4a75c');
    uckk_lot_charge($matiereDir.'/pages_matiere.php','4216637b605a85461949a7cba52313f04a20247ed2b59a1f10d947d9ff049e0a');
    $data=json_decode(uckk_lot_charge($matiereDir.'/MATIERE_COURS_FR.json','edff1c9defc445e4848218abd22cb9c10ec0af216a1087830f7e965b95ced799'),true,512,JSON_THROW_ON_ERROR);
    $receipt=json_decode(uckk_lot_charge($matiereDir.'/RECU_RACCORDEMENT.json','069311455d5e1f16146e2340e2e06a92c129e18c9ae861962c22990471f1b4cd'),true,512,JSON_THROW_ON_ERROR)['recu'];
    $priorDir=$v3.'/raccordement-cours';
    uckk_lot_charge($priorDir.'/MANIFESTE_RACCORDEMENT_COURS.json','66bcdf3e8227cf726fa0dfa5ac65eaa41c1142565fc561fe66256e4388f670c0');
    $prior=json_decode(uckk_lot_charge($priorDir.'/CORPUS_COURS_FR.json','7e646ecadaf6c6d10db60cf1cf6449e49a9d2f3d7f8eaf3e56c6dd8d9108ad95'),true,512,JSON_THROW_ON_ERROR);
    uckk_lot_charge($priorDir.'/collections_cours.php','6f243967af4639cf22438303aa613b2e1a0c94ed0f2853dbaf28b41c41d308ae');
    uckk_lot_charge($priorDir.'/pages_cours.php','8071f592d12439180cf749ae5187a43e70daa6a671814c7f4883602745a56a15');
    uckk_lot_garde($receipt['succes']===true&&$receipt['action']==='cree'&&count($receipt['cours'])===71,'Reçu de raccordement incomplet.');
    $cours=$data['cours'];$old=[];foreach($prior['cours'] as $c)$old[$c['code']]=$c;
    uckk_lot_garde(count($cours)===71&&count($old)===71,'Nombre de cours différent.');
    foreach($prior['dependances'] as $d)uckk_lot_charge(rpc_rel($production,$d['fichier']),$d['sha256']);
    $codes=[];$idnumbers=[];$total=0;$reserve=0;$parSection=array_fill(0,9,0);
    foreach($cours as $c){
        $code=$c['code'];
        uckk_lot_garde(isset($old[$code],$receipt['cours'][$code])&&!isset($codes[$code])&&
            $c['titre']===$old[$code]['titre']&&$c['fichier']===$old[$code]['fichier']&&$c['sha256']===$old[$code]['sha256'],
            'Identité éditoriale différente : '.$code);
        $codes[$code]=true;uckk_lot_charge(rpc_rel($production,$c['fichier']),$c['sha256']);
        uckk_lot_garde(count($c['pages'])===16,'Nombre de pages différent pour '.$code);
        $personnel=0;
        foreach($c['pages'] as $p){
            $id=$p['idnumber'];$section=$p['section'];
            uckk_lot_garde(is_string($id)&&strlen($id)<=100&&!isset($idnumbers[$id])&&
                is_int($section)&&$section>=0&&$section<=8&&$p['format']==='markdown'&&
                in_array($p['usage'],['apprenant','personnel'],true)&&is_string($p['contenu'])&&trim($p['contenu'])!=='','Page hors contrat : '.$code);
            uckk_lot_garde(hash('sha256',$p['contenu'])===$p['sha256'],'Empreinte page différente : '.$id);
            $idnumbers[$id]=true;$total++;$parSection[$section]++;
            if($p['usage']==='personnel'){$personnel++;$reserve++;}
        }
        uckk_lot_garde($personnel===1,'Réserve de corrigés différente : '.$code);
    }
    uckk_lot_garde($total===1136,'Nombre de pages prévu différent.');
    $r['pages_matiere_reference']=$total;$r['pages_reserve_pedagogique']=$reserve;
    uckk_lot_garde(is_file($recuMatiere)&&is_readable($recuMatiere)&&filesize($recuMatiere)>0&&filesize($recuMatiere)<20000000,
        'Journal complet de matière introuvable ou invalide.');
    $recuBrut=file_get_contents($recuMatiere);
    $journal=json_decode($recuBrut,true,512,JSON_THROW_ON_ERROR);
    $recuMat=$journal['application']??null;
    uckk_lot_garde(is_array($recuMat)&&($recuMat['succes']??false)===true&&($recuMat['action']??'')==='cree'&&
        $recuMat['archiveid']===1&&$recuMat['operateur_id']===2&&$recuMat['fonds_id']===1&&
        ($recuMat['cours_complets']??0)===71&&($recuMat['pages_matieres_total']??0)===1136&&count($recuMat['objets']??[])===1136,
        'Journal de matière incomplet ou non confirmé.');
    uckk_lot_garde($recuMat['signature']==='7f2dda146a0cebf0f30017ee7142e354f205d825cad0fb8abc458cfbc9253e0a',
        'Reçu de matière différent du rapport réel transmis.');
    $activites=json_decode(uckk_lot_charge(__DIR__.'/ACTIVITES_FR.json','cd60a481591cc58fe834461a8a4d4a5837d2fa0743779fae46b9efd4b727752f'),true,512,JSON_THROW_ON_ERROR);
    uckk_lot_garde(($activites['source_matiere_sha256']??'')==='edff1c9defc445e4848218abd22cb9c10ec0af216a1087830f7e965b95ced799'
        && count($activites['cours']??[])===71,'Corpus d’activités hors référence.');
    $r['phase']='Instance locale réelle';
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
    require_once($priorDir.'/collections_cours.php');
    require_once($priorDir.'/pages_cours.php');
    require_once($matiereDir.'/pages_matiere.php');
    require_once(__DIR__.'/devoirs_fr.php');
    if($mode==='appliquer'){
        $lock=\core\lock\lock_config::get_lock_factory('uckk_integration_editoriale')->get_lock('premier_lot_20261229',10);
        uckk_lot_garde((bool)$lock,'Une intégration est déjà en cours.');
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
    $allTables=array_merge($archiveTables,['course_modules','page','course_format_options',
        'assign','assign_plugin_config','assign_submission','assign_grades','grade_items','grade_categories','grade_grades','event','context']);
    foreach(array_merge($allTables,['course','course_sections','context','files']) as $t){
        $e=$DB->get_field_sql('SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',['t'=>$CFG->prefix.$t]);
        uckk_lot_garde(strtolower((string)$e)==='innodb','Moteur transactionnel non confirmé : '.$t);
    }
    $r['phase']='Vérification des transactions précédentes';
    $filesBefore=rpc_files();
    $initial=uckk_lot_snapshot(array_merge($archiveTables,['course_modules','page','course_format_options']));
    $r['comptes_avant']=array_map('count',$initial);$r['fichiers_archive_avant']=count($filesBefore);
    foreach(array_merge($archiveTables,['course_format_options']) as $t)
        uckk_lot_garde(count($initial[$t])===(int)$receipt['comptes_apres'][$t],'Compte du reçu différent : '.$t);
    uckk_lot_garde(count($filesBefore)===(int)$receipt['fichiers_archive_apres'],'Stockage d’archive différent.');
    $seen=[];uckk_lot_garde(count($prior['recu_import'])===408,'Reçu des médias incomplet.');
    foreach($prior['recu_import'] as $v){
        $t=$v['table'];$id=(int)$v['id'];$k=$t.':'.$id;
        uckk_lot_garde(in_array($t,array_slice($archiveTables,0,3),true)&&!isset($seen[$k])&&
            ($initial[$t][$id]??null)===$v['empreinte_ligne'],'Média antérieur différent : '.$k);
        $seen[$k]=true;$row=$DB->get_record($t,['id'=>$id],'id,uuid',MUST_EXIST);
        uckk_lot_garde($row->uuid===$v['uuid'],'UUID antérieur différent : '.$k);
    }
    $r['lignes_import_verifiees']=count($seen);
    $courses=[];
    foreach(array_keys($codes) as $code){
        $s=$DB->get_records('course',['shortname'=>$code]);$n=$DB->get_records('course',['idnumber'=>$code]);
        uckk_lot_garde(count($s)===1&&count($n)===1,'Cours absent ou ambigu : '.$code);
        $c=reset($s);$c2=reset($n);
        uckk_lot_garde((int)$c->id===(int)$c2->id&&$c->shortname===$code&&$c->idnumber===$code&&$c->format==='uckk'&&
            $c->fullname===$old[$code]['titre'],'Identité différente : '.$code);
        $courses[$code]=$c;
        foreach(range(0,8) as $k)uckk_lot_garde($DB->count_records('course_sections',['course'=>(int)$c->id,'section'=>$k])===1,'Section canonique absente ou ambiguë : '.$code.' / '.$k);
    }
    uckk_lot_garde(count(array_unique(array_map(fn($x)=>(int)$x->id,$courses)))===71,'Cours Moodle répété.');
    $uckk_devoirs_cours_autorises=array_values(array_map(fn($c)=>(int)$c->id,$courses));
    $initial=uckk_lot_snapshot($allTables);
    $r['comptes_avant']=array_map('count',$initial);
    $cp=uckk_collections_plan($prior['cours'],2);$ip=uckk_rpc_plan_pages($prior['cours'],$courses,[]);
    uckk_lot_garde($cp['action']==='deja_integre'&&count($ip)===71,'Raccordement antérieur non conforme.');
    foreach($receipt['cours'] as $code=>$rec){
        $col=$cp['cours'][$code];$index=$ip[$code]['observation'];
        uckk_lot_garde((int)$col['collectionid']===(int)$rec['collectionid']&&$col['uuid_collection']===$rec['uuid_collection']&&
            $index['etat']==='deja_integre'&&(int)$index['cmid']===(int)$rec['cmid']&&
            (int)$index['instance']===(int)$rec['pageid']&&$index['empreinte_page']===$rec['empreinte_page'],
            'Raccordement différent du reçu réel : '.$code);
    }
    $r['raccordements_verifies']=71;$r['cours_reconnus']=71;
    $r['phase']='Vérification des 1136 pages de matière';
    $planMatiere=uckk_matiere_plan_pages($cours,$courses);
    $basePages=[];foreach($planMatiere as $code=>$pc)foreach($pc['pages'] as $id=>$pp){
        $o=$pp['observation'];$rr=$recuMat['objets'][$id]??null;
        uckk_lot_garde(is_array($rr)&&$o['etat']==='deja_integre'&&$rr['code']===$code&&
            $rr['sha256']===$pp['sha256']&&(int)$rr['cmid']===$o['cmid']&&(int)$rr['instance']===$o['instance']&&
            $rr['empreinte_page']===$o['empreinte_page']&&$rr['empreinte_module']===$o['empreinte_module'],
            'Page de matière différente du reçu : '.$id);
        $basePages[$id]=['code'=>$code,'sha256'=>$pp['sha256'],'usage'=>$pp['usage']];
    }
    uckk_lot_garde(count($basePages)===1136&&count($initial['page'])===1207,'Matière native différente du contrat.');
    $r['pages_matiere_verifiees']=count($basePages);
    $r['phase']='Validation des consignes et parcours';
    $codesAct=[];$idAct=[];$totalAct=0;$natures=['formatif'=>3,'integrateur'=>6,'final'=>7];$bilanAct=array_fill_keys(array_keys($natures),0);
    foreach($activites['cours'] as $ac){
        $code=$ac['code'];
        uckk_lot_garde(isset($old[$code])&&!isset($codesAct[$code])&&$ac['titre']===$old[$code]['titre']&&
            $ac['fichier']===$old[$code]['fichier']&&$ac['sha256']===$old[$code]['sha256']&&count($ac['activites'])===3,
            'Cours activité hors catalogue : '.$code);
        $codesAct[$code]=true;$types=[];
        foreach($ac['activites'] as $act){
            $id=$act['idnumber'];$type=$act['type'];
            uckk_lot_garde(isset($natures[$type])&&!isset($types[$type])&&!isset($idAct[$id])&&$id==='UCKK-V2-ACT-'.$code.'-'.strtoupper($type)&&
                $act['section']===$natures[$type]&&$act['note_maximale']===0&&$act['format']==='markdown'&&is_string($act['description'])&&
                trim($act['description'])!==''&&strlen($act['description'])===$act['octets_description']&&
                hash('sha256',$act['description'])===$act['sha256_description']&&is_array($act['sources'])&&count($act['sources'])>=1,
                'Consigne ou identifiant différent : '.$id);
            foreach($act['sources'] as $s){
                $p=$basePages[$s['idnumber']]??null;
                uckk_lot_garde($p&&$p['code']===$code&&$p['sha256']===$s['sha256'],'Référence de matière invalide : '.$id);
            }
            $idAct[$id]=true;$types[$type]=true;++$totalAct;++$bilanAct[$type];
        }
        uckk_lot_garde(count($types)===3,'Types de devoirs incomplets.');
    }
    uckk_lot_garde(count($codesAct)===71&&$totalAct===213,'Périmètre d’activités inattendu.');
    $r['cours_prevus']=71;$r['devoirs_prevus']=$totalAct;$r['types_devoirs']=$bilanAct;
    $r['phase']='Contrôle natif des devoirs';
    $plan=uckk_devoirs_plan($activites['cours'],$courses);
    $restants=[];$deja=[];$recus=[];
    uckk_lot_garde(count($plan)===71,'Plan de devoirs incomplet.');
    foreach($plan as $code=>$pc){
        uckk_lot_garde(isset($codesAct[$code])&&count($pc['activites'])===3,'Plan de cours non conforme : '.$code);
        $existants=0;
        foreach($pc['activites'] as $id=>$pp){
            $o=$pp['observation'];
            uckk_lot_garde(in_array($o['etat'],['a_creer','deja_integre'],true),'État devoir inconnu : '.$id);
            if($o['etat']==='deja_integre'){
                ++$existants;
                $recus[$id]=['code'=>$code,'idnumber'=>$id,'section'=>$pp['section'],'sha256_description'=>$pp['sha256_description']]+$o;
            }
        }
        uckk_lot_garde(in_array($existants,[0,3],true),'Cours partiellement enrichi : '.$code);
        if($existants===3)$deja[]=$code;else $restants[]=$code;
    }
    uckk_lot_garde(count($initial['course_modules'])===1539+count($recus),'Activité Moodle hors état confirmé.');
    $rang=['TC'=>0,'GJS'=>1,'SP'=>2,'EC'=>3,'IS'=>4,'KOA'=>5,'AS'=>6];
    usort($restants,static function(string $a,string $b)use($rang):int{
        preg_match('/^UCKK-([A-Z]+)[0-9]+$/D',$a,$ma);preg_match('/^UCKK-([A-Z]+)[0-9]+$/D',$b,$mb);
        return ($rang[$ma[1]]<=>$rang[$mb[1]])?:strcmp($a,$b);
    });
    $r['cours_deja_enrichis']=count($deja);$r['devoirs_deja_integres']=count($recus);
    $r['structures_carnet_manquantes']=[];
    foreach(uckk_lot_grade_structure($restants,$courses) as $gr){
        $sansTotal=[];
        foreach($gr['categories'] as $catid=>$cat)if(!isset($gr['totaux'][(int)$catid]))$sansTotal[]=(int)$catid;
        if(!$gr['racines']||$sansTotal)$r['structures_carnet_manquantes'][]=['cours'=>$gr['code'],
            'racine_absente'=>!$gr['racines'],'categories_sans_total'=>$sansTotal];
    }
    $r['totaux_natifs_reconnus']=[];
    $r['cours_restants']=count($restants);$r['devoirs_restants']=3*count($restants);
    $r['site_reel']='UCKK local';
    $r['qualification_banque_questions']=['mode'=>'lecture seule','modules'=>[],'tables'=>[],'types_questions'=>[]];
    foreach(['quiz','qbank']as $nom){
        $m=$DB->get_record('modules',['name'=>$nom],'id,name,visible');
        $r['qualification_banque_questions']['modules'][$nom]=['present'=>(bool)$m,'active'=>$m?(int)$m->visible===1:false];
    }
    foreach(['question_categories','question_bank_entries','question_versions','question_references','question','quiz','quiz_slots'] as $nom)
        $r['qualification_banque_questions']['tables'][$nom]=$DB->get_manager()->table_exists(new \xmldb_table($nom));
    foreach(['essay','numerical'] as $nom)
        $r['qualification_banque_questions']['types_questions'][$nom]=is_dir($CFG->dirroot.'/question/type/'.$nom);
    $r['signature']=uckk_lot_empreinte([hash('sha256',$recuBrut),hash_file('sha256',__DIR__.'/ACTIVITES_FR.json'),
        $initial,$filesBefore,uckk_lot_ligne($a),$cp['signature'],$plan,$restants]);
    $r['phase']='Contrôle terminé';
    if($mode==='controle'){
        $r['succes']=true;$r['action']=$restants===[]?'deja_integre':'a_creer';
        if($restants===[])$r['objets']=$recus;
    }else{
        uckk_lot_garde(hash_equals($r['signature'],$signatureArg),'État différent du contrôle confirmé.');
        uckk_lot_garde($restants!==[],'Lot déjà complet : refaire un contrôle.');
        $dernierEtat=$initial;
        // Reprise : isoler les cinq prochains cours, puis reprendre les groupes habituels.
        $tailleIsolee=min(5,count($restants));$groupes=array_chunk(array_slice($restants,0,$tailleIsolee),1);
        foreach(array_chunk(array_slice($restants,$tailleIsolee),5)as $g)$groupes[]=$g;
        foreach($groupes as $num=>$g){
            $r['phase']='Groupe '.($num+1).' : '.implode(', ',$g);
            $tx=$DB->start_delegated_transaction();
            $avantGroupe=uckk_lot_snapshot($allTables);
            uckk_lot_garde($avantGroupe===$dernierEtat&&rpc_files()===$filesBefore,'État modifié entre deux groupes.');
            $structAvant=uckk_lot_grade_structure($g,$courses);
            $sousPlan=[];foreach($g as $code)$sousPlan[$code]=$plan[$code];
            $ajouts=uckk_devoirs_creer($sousPlan);
            uckk_lot_garde(count($ajouts)===3*count($g),'Nombre de devoirs du groupe différent.');
            $new=['course_modules'=>[],'assign'=>[],'assign_plugin_config'=>[],'grade_items'=>[],'event'=>[],'context'=>[]];
            foreach($ajouts as $id=>$p){
                uckk_lot_garde(!isset($recus[$id])&&in_array($p['code'],$g,true)&&$p['etat']==='cree'&&
                    isset($sousPlan[$p['code']]['activites'][$id])&&
                    $p['sha256_description']===$sousPlan[$p['code']]['activites'][$id]['sha256_description'],'Devoir du groupe différent du plan : '.$id);
                // Relire à la fin du groupe : un élément textuel peut apparaître
                // lors du recalcul natif déclenché par un autre devoir du même cours.
                $pc=$sousPlan[$p['code']];$aa=$pc['activites'][$id];
                $seq=$DB->get_field('course_sections','sequence',['id'=>(int)$p['sectionid']],MUST_EXIST);
                $obs=uckk_devoirs_observer((int)$p['courseid'],(int)$p['sectionid'],(int)$pc['moduleid'],
                    $aa,uckk_matiere_sequence((string)$seq),$pc['plugins'],$pc['fichiers']);
                uckk_lot_garde($obs['etat']==='deja_integre'&&$obs['cmid']===$p['cmid']&&$obs['instance']===$p['instance']&&
                    $obs['empreinte_devoir']===$p['empreinte_devoir']&&$obs['empreinte_module']===$p['empreinte_module']&&
                    $obs['empreinte_config']===$p['empreinte_config'],'Relecture du devoir différente : '.$id);
                $p=array_replace($p,$obs,['etat'=>'cree']);$ajouts[$id]=$p;
                $new['course_modules'][]=(int)$p['cmid'];$new['assign'][]=(int)$p['instance'];$new['context'][]=(int)$p['contextid'];
                foreach(['assign_plugin_config'=>'configids','grade_items'=>'gradeitemids','event'=>'eventids'] as $table=>$champ)
                    foreach($p[$champ]??[] as $nid)$new[$table][]=(int)$nid;
            }
            $apres=uckk_lot_snapshot($allTables);
            $structApres=uckk_lot_grade_structure($g,$courses);
            $totaux=uckk_lot_grade_reconcilier($structAvant,$structApres,$avantGroupe,$apres,$new,$r);
            uckk_lot_delta($avantGroupe,$apres,$new,$r);
            uckk_lot_garde(rpc_files()===$filesBefore,'Stockage archive modifié.');
            uckk_lot_garde(uckk_lot_ligne($DB->get_record('uckkarchive',['id'=>1],'*',MUST_EXIST))===uckk_lot_ligne($a),'Archive modifiée.');
            $tx->allow_commit();$tx=null;$avantGroupe=null;$dernierEtat=$apres;
            $recus+=$ajouts;
            foreach($totaux as $totalNatif)$r['totaux_natifs_reconnus'][]=$totalNatif;
            unset($r['diagnostic_grade_groupe']);
            $r['groupes_valides'][]=['numero'=>$num+1,'cours'=>$g,'devoirs'=>count($ajouts)];
            $r['devoirs_crees_confirmes']+=count($ajouts);$r['cours_crees_confirmes']+=count($g);
            $r['devoirs_restants']=$totalAct-count($recus);$r['cours_restants']=intdiv($r['devoirs_restants'],3);
            $r['comptes_apres']=array_map('count',$apres);$r['fichiers_archive_apres']=count($filesBefore);
        }
        $r['phase']='Vérification finale des devoirs';
        $final=uckk_devoirs_plan($activites['cours'],$courses);
        uckk_lot_garde(count($final)===71&&count($recus)===$totalAct,'Nombre de reçus final différent.');
        foreach($final as $code=>$pc)foreach($pc['activites'] as $id=>$pp){
            $o=$pp['observation'];$rr=$recus[$id];
            uckk_lot_garde($o['etat']==='deja_integre'&&$o['cmid']===$rr['cmid']&&$o['instance']===$rr['instance']&&
                $o['empreinte_devoir']===$rr['empreinte_devoir']&&$o['empreinte_module']===$rr['empreinte_module'],
                'Devoir final différent : '.$id);
        }
        $finalEtat=uckk_lot_snapshot($allTables);
        uckk_lot_garde($finalEtat===$dernierEtat&&rpc_files()===$filesBefore,'État final différent du dernier groupe.');
        uckk_lot_garde(count($finalEtat['page'])===1207&&count($finalEtat['course_modules'])===1752,'Comptes globaux finaux différents.');
        $r['objets']=$recus;$r['devoirs_total']=count($recus);$r['cours_complets']=71;
        $r['succes']=true;$r['action']='cree';$r['phase']='Tous les groupes validés';
    }
}catch(Throwable $e){
    if($tx){
        try{$tx->rollback($e);}catch(Throwable $ignore){}
        $tx=null;$r['annulation_groupe_verifiee']=false;
        try{
            if(isset($avantGroupe,$allTables,$filesBefore)&&!$DB->is_transaction_started()){
                $relues=uckk_lot_snapshot($allTables);
                $r['comptes_apres_annulation']=array_map('count',$relues);
                $r['annulation_groupe_verifiee']=($relues===$avantGroupe&&rpc_files()===$filesBefore);
            }
        }catch(Throwable $ignore){}
    }
    if(isset($recus))$r['objets']=$recus;
    $r['succes']=false;$r['action']='bloque';
    $r['erreur']=$e instanceof LotInterrompu||get_class($e)===RuntimeException::class?$e->getMessage():'Exception Moodle : '.get_class($e);
    $r['decision']='Arrêt du groupe en cours ; les groupes déjà validés restent intégrés. Refaire un contrôle avant toute relance.';
}finally{if($lock)$lock->release();}
echo uckk_lot_j($r),PHP_EOL;exit($r['succes']?0:1);
