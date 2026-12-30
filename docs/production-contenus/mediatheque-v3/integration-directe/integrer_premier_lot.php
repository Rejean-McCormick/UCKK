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
    uckk_lot_garde(is_readable($p)&&hash_file('sha256',$p)===$sha,'Référence éditoriale absente ou modifiée.');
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
function uckk_lot_collision(int $id,bool $isMedia):void {
    global $DB;
    if($isMedia){
        uckk_lot_garde(!$DB->record_exists('uckkarchive_media_version',['id'=>$id]),'Collision média/version : arrêt, ne pas relancer à répétition.');
        uckk_lot_garde(!$DB->record_exists('files',['component'=>'mod_uckkarchive','itemid'=>$id]),'Numéro déjà utilisé dans File API.');
    }else{
        uckk_lot_garde(!$DB->record_exists('files',['component'=>'mod_uckkarchive','itemid'=>$id,'filearea'=>'external_work_reference_files']),'Collision fichier d’œuvre externe.');
    }
}
function uckk_lot_loopback(string $host):bool{return in_array(strtolower(trim($host,'[] ')),['localhost','127.0.0.1','::1'],true);}

$r=['mode'=>$argv[1]??'','succes'=>false,'action'=>'bloque','phase'=>'Arguments','decision'=>'Aucune mise à disposition.'];
$tx=null;$lock=null;$commis=false;
try {
    uckk_lot_garde($argc===7,'Arguments CLI incomplets.');
    [,$mode,$root,$v3,$archiveArg,$opArg,$signatureArg]=$argv;
    uckk_lot_garde(in_array($mode,['controle','appliquer'],true)&&ctype_digit($archiveArg)&&ctype_digit($opArg),'Arguments invalides.');
    uckk_lot_garde($mode==='controle'||((int)$archiveArg>0&&(int)$opArg>0&&preg_match('/^[a-f0-9]{64}$/D',$signatureArg)===1),'Application sans périmètre confirmé.');
    $r['phase']='Vérification éditoriale';
    $pre=$v3.'/preparation-integration';
    $hist=json_decode(uckk_lot_charge($pre.'/inventaire_externe_candidat.json','22a2e984f7afbcddbf55c501bc4a5bb911ef5fb3bfa6f8c8d243e8a87708b834'),true,512,JSON_THROW_ON_ERROR);
    $fiches=json_decode(uckk_lot_charge($pre.'/staging_fiches_rc.json','047db85128c2d3c237d2739dcd7bce49a4b327f21e190e8ce05e04074b2b7dcd'),true,512,JSON_THROW_ON_ERROR);
    $idH='youtube_video-03-intelligence-collective-organis-e-b255d969';$idR='RC-TC-006';
    $hc=uckk_lot_choix($hist['candidats_historiques'],'identifiant_historique',$idH);$h=$hc['projection_editoriale_proposee'];
    $rc=uckk_lot_choix($fiches['fiches_candidates'],'id',$idR);
    $texte=uckk_lot_charge($v3.'/fiches/TC/RC-TC-006.md','effcb124bf09a66a61778b9815c5333da3b4f1a3bba0078bb02638dc97f075ef');
    uckk_lot_garde($h['langue_historique']==='fr'&&$rc['langue']==='fr'&&$h['adresse_historique']==='https://www.youtube.com/watch?v=XWWvI6bZEgE','Candidat hors périmètre.');
    // Projection textuelle : de la définition à la question, sans corrigé ni
    // liens relatifs au dépôt. Le fichier Markdown reste la source éditoriale.
    $i=strpos($texte,'## Définition');$f=strpos($texte,'## Ancrages dans les cours V2');
    uckk_lot_garde($i!==false&&$f!==false&&$f>$i,'Structure de fiche modifiée.');
    $html='';
    foreach(preg_split('/\r?\n\s*\r?\n/u',trim(substr($texte,$i,$f-$i))) as $bloc){
        $head=str_starts_with($bloc,'## ');
        $html.=($head?'<h3>':'<p>').htmlspecialchars($head?substr($bloc,3):$bloc,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8').($head?'</h3>':'</p>');
    }
    $lot='UCKK-FR-INTEGRATION-01-2026-12-29';
    $mh=['lot'=>$lot,'integration_id'=>$idH,'langue'=>'fr','catalogue_origine'=>$hc['catalogue_origine'],'droits'=>'à qualifier','fichier'=>'aucun'];
    $mr=['lot'=>$lot,'integration_id'=>$idR,'langue'=>'fr','empreinte_editoriale'=>$rc['sha256'],'fichier_editorial'=>$rc['fichier'],
        'version_editoriale'=>$rc['version_candidate'],'cours_lies'=>$rc['cours_lies'],'ancrages'=>$rc['ancrages'],
        'references'=>$rc['references'],'version_moodle'=>'non déposée'];
    $uids=['w'=>'fdd67691-b6a0-51c4-abb5-58918ff8e95b','h'=>'4529a714-9d44-53d1-ba54-d043d12904a0',
        'r'=>'1f991307-c315-5cd4-8809-cfcbaf6b68c6','s'=>'5c5484a9-7f51-5794-9fd4-5c573b3f4e54','t'=>'ef709fb9-450d-51ee-a437-09f774079d0b'];
    $r['phase']='Vérification de la cible réelle locale';
    uckk_lot_garde(is_file($root.'/config.php'),'Configuration Moodle absente.');
    require_once($root.'/config.php');
    global $DB,$CFG;
    uckk_lot_garde(uckk_lot_loopback((string)parse_url($CFG->wwwroot,PHP_URL_HOST))&&uckk_lot_loopback((string)$CFG->dbhost),'Cible non locale : arrêt.');
    uckk_lot_garde(in_array((string)$CFG->dbtype,['mariadb','mysqli'],true),'Moteur non qualifié.');
    $hashes=[
        'classes/local/media.php'=>'9dee859b92c42320cba6dabd8d82eaf1ae84dc1816c7201303f67eb11c384a8c',
        'classes/local/external_work.php'=>'2af65504942b99673640fcceae65672974afe43b1b2f9a8cdd5768170198f66d',
        'classes/local/media_source.php'=>'4443a8b5a92720c05fbc456e35f047f8f702e905ec507fb21c2c9fdaed8065a0',
        'classes/local/media_policy.php'=>'c6718c2df88906bb92166856bde043e8652906e892c3d672c2a1a64c14487a13',
        'classes/local/media_library_scope.php'=>'4abff7de5fc9ebb47c20d4d3c6545d724fd7ac96b2bb0ce09d6de06b7036d056',
        'classes/local/public_mediatheque_repository.php'=>'278de0de28b4145788633ff6bc282978ce34049fa0baf65420f563dee05c4108',
        'lib.php'=>'9be957e62c22d61d6026a56b11f8f1da2f0033d48f045e8b86343163a12de9ca'];
    foreach($hashes as $p=>$hash){
        $path=$CFG->dirroot.'/mod/uckkarchive/'.$p;
        uckk_lot_garde(is_readable($path)&&hash('sha256',str_replace("\r\n","\n",file_get_contents($path)))===$hash,'Code actif différent du code examiné : '.$p);
    }
    $r['phase']='Hôte, fonds, opérateur et schéma';
    $tables=['uckkarchive_media','uckkarchive_media_source','uckkarchive_external_work','uckkarchive_media_version','uckkarchive_media_tag',
        'uckkarchive_media_collection','uckkarchive_media_collection_item','uckkarchive_library','uckkarchive_library_site','uckkarchive_library_bridge'];
    foreach($tables as $t){
        $engine=$DB->get_field_sql('SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',['t'=>$CFG->prefix.$t]);
        uckk_lot_garde(strtolower((string)$engine)==='innodb','Moteur transactionnel non confirmé : '.$t);
    }
    $scope=new media_library_scope();
    $lib=$scope->resolve_by_slug('uckk');
    $site=$DB->get_records('uckkarchive_library_site',['sitekey'=>'uckk','status'=>'active','role'=>'primary']);
    uckk_lot_garde($lib&&(int)$lib->id===1&&count($site)===1&&(int)reset($site)->libraryid===1,'Fonds primaire UCKK non confirmé.');
    // Le code archivecode est facultatif ; identifier l'hôte par les médias
    // effectivement présents. Aucune création d'archive ni choix arbitraire.
    $mediasHotes=$DB->get_records('uckkarchive_media',['libraryid'=>(int)$lib->id],'id ASC',
        'id,archiveid,courseid,cmid,contextid');
    $r['fonds_id']=(int)$lib->id;
    $r['nombre_medias_fonds']=count($mediasHotes);
    uckk_lot_garde(in_array(count($mediasHotes),[64,66],true),'Nombre de médias du fonds différent de la référence.');
    $groupes=[];
    foreach($mediasHotes as $m){
        $hote=['archiveid'=>(int)$m->archiveid,'courseid'=>(int)$m->courseid,
            'cmid'=>(int)$m->cmid,'contextid'=>(int)$m->contextid];
        $cle=implode(':',$hote);
        if(!isset($groupes[$cle])){$groupes[$cle]=$hote+['nombre_medias'=>0];}
        $groupes[$cle]['nombre_medias']++;
    }
    foreach($groupes as &$g){
        $ar=$g['archiveid']>0?$DB->get_record('uckkarchive',['id'=>$g['archiveid']],
            'id,course,name,archivecode,status'):false;
        $g['archive_existe']=(bool)$ar;
        $g['code_archive']=$ar?(string)$ar->archivecode:null;
        $g['nom_archive']=$ar?(string)$ar->name:null;
        $g['statut_archive']=$ar?(string)$ar->status:null;
        $g['cours_archive']=$ar?(int)$ar->course:null;
    }
    unset($g);
    $r['hotes_observes']=array_values($groupes);
    uckk_lot_garde(count($groupes)===1,'Plusieurs rattachements des médias UCKK : décision requise, aucune archive choisie.');
    $g=reset($groupes);
    uckk_lot_garde($g['archive_existe']&&$g['archiveid']>0&&$g['courseid']>0&&$g['cmid']>0&&$g['contextid']>0,
        'Rattachement incomplet ou archive introuvable.');
    $a=$DB->get_record('uckkarchive',['id'=>$g['archiveid']],'*',MUST_EXIST);
    uckk_lot_garde((string)$a->status==='active'&&((int)$archiveArg===0||(int)$archiveArg===(int)$a->id),
        'Archive inactive ou hôte différent de celui confirmé.');
    $module=$DB->get_record('modules',['name'=>'uckkarchive'],'id',MUST_EXIST);
    $cms=$DB->get_records('course_modules',['module'=>(int)$module->id,'instance'=>(int)$a->id],
        'id ASC','id,course,instance,module,deletioninprogress');
    uckk_lot_garde(count($cms)===1,'Module d’activité archive manquant ou ambigu.');
    $cm=reset($cms);
    uckk_lot_garde((int)$cm->deletioninprogress===0&&(int)$cm->course===(int)$a->course&&
        $DB->record_exists('course',['id'=>(int)$a->course]),'Cours hôte absent ou activité en cours de suppression.');
    $ctxs=$DB->get_records('context',['contextlevel'=>CONTEXT_MODULE,'instanceid'=>(int)$cm->id],'id ASC','id,contextlevel,instanceid');
    uckk_lot_garde(count($ctxs)===1,'Contexte de module manquant ou ambigu.');
    $ctxrow=reset($ctxs);
    $cd=['archiveid'=>(int)$a->id,'courseid'=>(int)$cm->course,'cmid'=>(int)$cm->id,'contextid'=>(int)$ctxrow->id];
    foreach($cd as $cle=>$valeur){
        uckk_lot_garde($g[$cle]===$valeur,'Rattachement incohérent entre archive, cours, module et contexte : '.$cle);
    }
    // Résoudre uniquement le contexte dont l'existence a été confirmée.
    $ctx=context_module::instance((int)$cm->id);
    uckk_lot_garde((int)$ctx->id===$cd['contextid'],'Contexte actif différent du contexte attendu.');
    $r['archiveid']=(int)$a->id;$r['hote']=$cd;$r['code_archive']=(string)$a->archivecode;
    $r['nom_archive']=(string)$a->name;$r['fonds_id']=(int)$lib->id;
    $op=(int)$opArg===0?get_admin():$DB->get_record('user',['id'=>(int)$opArg,'deleted'=>0,'suspended'=>0],'*',MUST_EXIST);
    uckk_lot_garde($op&&empty($op->deleted)&&empty($op->suspended)&&is_siteadmin($op),'Administrateur actif requis.');
    $uid=(int)$op->id;$r['operateur_id']=$uid;
    \core\session\manager::set_user($op);
    media_policy::require_add_media($ctx);
    foreach(['editmedia','manageexternalworks','viewrestrictedmedia'] as $cap){require_capability('mod/uckkarchive:'.$cap,$ctx,$op);}
    $restrict=['status'=>'draft','visibility'=>'restricted','audiencesuitability'=>'staff_only'];
    $mb=$cd+$restrict+['libraryid'=>1,'rightsstatus'=>'unknown','searchable'=>0,'restricted'=>1];
    $wdata=$cd+$restrict+['uuid'=>$uids['w'],'worktype'=>'external_video','title'=>$h['titre_historique'],'sourceurl'=>$h['adresse_historique'],
        'identifier'=>$idH,'identifiertype'=>'uckk_play_registry','language'=>'fr','rightsstatus'=>'unknown','description'=>$h['resume_historique']];
    $hdata=$mb+['uuid'=>$uids['h'],'title'=>$h['titre_historique'],'mediatype'=>'external_reference','source'=>'external',
        'sourcetype'=>'external_reference_only','sourceurl'=>$h['adresse_historique'],'description'=>$h['resume_historique']];
    $rdata=$mb+['uuid'=>$uids['r'],'title'=>$rc['titre'],'mediatype'=>'document','source'=>'uckk','sourcetype'=>'produced_by_uckk',
        'summary'=>'Compétence située, pluralité des connaissances et décision collective.','description'=>$html];
    $sb=$cd+['status'=>'draft','visibility'=>'restricted','rightsstatus'=>'unknown'];
    $sdata=$sb+['uuid'=>$uids['s'],'sourcetype'=>'external_reference_only','sourceurl'=>$h['adresse_historique']];
    $tdata=$sb+['uuid'=>$uids['t'],'sourcetype'=>'produced_by_uckk'];
    $map=['w'=>'uckkarchive_external_work','h'=>'uckkarchive_media','r'=>'uckkarchive_media','s'=>'uckkarchive_media_source','t'=>'uckkarchive_media_source'];
    foreach(['w'=>$wdata,'h'=>$hdata+['externalworkid'=>0,'currentversionid'=>0],'r'=>$rdata+['externalworkid'=>0,'currentversionid'=>0],
        's'=>$sdata+['mediaid'=>0],'t'=>$tdata+['mediaid'=>0]] as $k=>$fields){
        $cols=$DB->get_columns($map[$k]);foreach(array_keys($fields+['metadata'=>null]) as $col){
            uckk_lot_garde(isset($cols[$col]),'Schéma incompatible : '.$map[$k].'.'.$col);
        }
    }
    if($mode==='appliquer'){
        $lock=\core\lock\lock_config::get_lock_factory('uckk_integration_editoriale')->get_lock('premier_lot_20261229',10);
        uckk_lot_garde((bool)$lock,'Une intégration est déjà en cours.');
        $tx=$DB->start_delegated_transaction();
    }
    $r['phase']='Contrôle des identités et de l’état de référence';
    $avant=uckk_lot_snapshot($tables);$r['comptes_avant']=array_map('count',$avant);
    $nbfiles=$DB->count_records('files',['component'=>'mod_uckkarchive']);
    $objects=[];
    foreach($map as $k=>$table){$objects[$k]=$DB->get_record($table,['uuid'=>$uids[$k]]);}
    $present=count(array_filter($objects));
    uckk_lot_garde($present===0||$present===5,'Lot incomplet déjà présent. Aucun changement.');
    $counts=[64+($present?2:0),64+($present?2:0),($present?1:0),64,381,0,0,3,3,0];
    foreach($tables as $i=>$t){uckk_lot_garde(count($avant[$t])===$counts[$i],'État de référence différent : '.$t);}
    foreach(['uckkarchive_media','uckkarchive_media_source','uckkarchive_external_work','uckkarchive_media_version'] as $table){
        foreach($DB->get_records($table,[],'id ASC') as $o){
            if($table==='uckkarchive_media'){uckk_lot_verify($o,$cd+['libraryid'=>1]);}
            if(in_array((string)($o->uuid??''),array_values($uids),true)){continue;}
            $t=\core_text::strtolower(trim((string)($o->title??'')));$meta=(string)($o->metadata??'');
            uckk_lot_garde($t!==\core_text::strtolower($h['titre_historique'])&&$t!==\core_text::strtolower($rc['titre'])&&
                !str_contains($meta,$idH)&&!str_contains($meta,$idR)&&!str_contains($meta,'XWWvI6bZEgE')&&
                !str_contains((string)($o->sourceurl??''),'XWWvI6bZEgE')&&
                !in_array((string)($o->identifier??''),[$idH,$idR],true)&&
                !str_contains($meta,$rc['sha256'])&&!in_array((string)($o->contenthash??''),[$rc['sha256'],sha1($texte)],true),
                'Indice de doublon : examen requis.');
        }
    }
    uckk_lot_garde(!$DB->record_exists('files',['component'=>'mod_uckkarchive','contenthash'=>sha1($texte)]),'Fiche RC déjà trouvée dans File API.');
    $signature=uckk_lot_empreinte([$avant,$nbfiles,$cd,uckk_lot_ligne($a),$uid,$hashes,$uids,$rc['sha256'],$idH]);
    $r['signature']=$signature;
    $r['candidats']=[['code'=>$idH,'titre'=>$h['titre_historique']],['code'=>$idR,'titre'=>$rc['titre'],'cours_editoriaux'=>$rc['cours_lies']]];
    $r['etat_prevu']='draft / restricted / staff_only, non indexé, aucun fichier ni version.';
    if($mode==='appliquer'){uckk_lot_garde(hash_equals($signature,$signatureArg),'État changé depuis le contrôle.');}
    if(!$present&&$mode==='controle'){
        $r['action']='a_creer';$r['succes']=true;$r['phase']='Contrôle terminé';
    }else{
        if(!$present){
            $r['phase']='Création native transactionnelle';
            $objects['w']=external_work::create($wdata+['metadata'=>$mh],$uid);
            uckk_lot_collision((int)$objects['w']->id,false);
            $objects['h']=media::create($hdata+['externalworkid'=>(int)$objects['w']->id,'metadata'=>$mh],$uid);
            uckk_lot_collision((int)$objects['h']->id,true);
            $objects['r']=media::create($rdata+['metadata'=>$mr],$uid);
            uckk_lot_collision((int)$objects['r']->id,true);
            $objects['s']=media_source::create($sdata+['mediaid'=>(int)$objects['h']->id,'ownership'=>'external_reference',
                'externalworkid'=>(int)$objects['w']->id,'metadata'=>$mh]);
            $objects['t']=media_source::create($tdata+['mediaid'=>(int)$objects['r']->id,'ownership'=>'unknown_source','metadata'=>$mr]);
        }
        [$w,$m1,$m2,$s1,$s2]=[$objects['w'],$objects['h'],$objects['r'],$objects['s'],$objects['t']];
        foreach([[$w,$wdata,$mh],[$m1,$hdata+['externalworkid'=>(int)$w->id],$mh],[$m2,$rdata,$mr],
            [$s1,$sdata+['mediaid'=>(int)$m1->id],$mh],[$s2,$tdata+['mediaid'=>(int)$m2->id],$mr]] as [$o,$fields,$md]){
            uckk_lot_verify($o,$fields);uckk_lot_verifmeta($o,$md);
        }
        uckk_lot_garde(empty($m1->currentversionid)&&empty($m2->currentversionid)&&empty($m2->sourceurl)&&empty($m2->externalworkid)&&
            !media_policy::can_be_publicly_listed($m1)&&!media_policy::can_be_publicly_listed($m2),'Accès ou lien natif inattendu.');
        uckk_lot_collision((int)$m1->id,true);uckk_lot_collision((int)$m2->id,true);uckk_lot_collision((int)$w->id,false);
        $r['phase']='Vérification des deltas';
        $apres=uckk_lot_snapshot($tables);
        uckk_lot_delta($avant,$apres,$present?[]:['uckkarchive_media'=>[(int)$m1->id,(int)$m2->id],
            'uckkarchive_external_work'=>[(int)$w->id],'uckkarchive_media_source'=>[(int)$s1->id,(int)$s2->id]]);
        uckk_lot_garde($DB->count_records('files',['component'=>'mod_uckkarchive'])===$nbfiles,'Stockage Moodle modifié.');
        $r['comptes_apres']=array_map('count',$apres);
        foreach($objects as $k=>$o){$r['objets'][$k]=['id'=>(int)$o->id,'uuid'=>$o->uuid,'empreinte_ligne'=>uckk_lot_ligne($o)];}
        if($tx){$tx->allow_commit();$tx=null;$commis=true;}
        $r['action']=$present?'deja_integre':'cree';$r['succes']=true;$r['phase']=$present?'Lot déjà conforme':'Transaction validée';
    }
}catch(Throwable $e){
    if($tx){try{$tx->rollback($e);}catch(Throwable $ignore){}$tx=null;}
    $r['action']='bloque';$r['succes']=false;$r['erreur']=$e instanceof LotInterrompu?$e->getMessage():'Exception Moodle : '.get_class($e);
    $r['validation_confirmee']=$commis;$r['decision']='Arrêt : examiner l’état réel avant de relancer.';
}finally{
    if($lock){$lock->release();}
}
echo uckk_lot_j($r),PHP_EOL;
exit($r['succes']?0:1);
