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

// Lot massif, uniquement notices restreintes. Aucune activité Moodle, aucun fichier.
function uckk_lot_uuid(string $s):bool {return preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-5[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/D',$s)===1;}
function uckk_lot_titre(string $s):string {return \core_text::strtolower(trim(preg_replace('/\s+/u',' ',$s)??$s));}
function uckk_lot_url(string $s):string {
    $s=trim($s);
    $u=parse_url($s);
    if(!is_array($u)||empty($u['host']))return $s;
    $host=strtolower($u['host']);$host=preg_replace('/^www\./','',$host);
    $path=rtrim($u['path']??'','/');
    $q=[];parse_str($u['query']??'',$q);
    if(in_array($host,['youtube.com','m.youtube.com','music.youtube.com','youtu.be','youtube-nocookie.com'],true)){
        $token=($host==='youtu.be')?trim($path,'/'):($q['v']??null);
        if(!is_string($token)&&preg_match('~^/(?:shorts|embed|live)/([a-zA-Z0-9_-]+)$~D',$path,$m))$token=$m[1];
        if(is_string($token)&&preg_match('/^[a-zA-Z0-9_-]{11}$/D',$token))return 'youtube:'.$token;
    }
    if(preg_match('/^amazon\.(?:ca|com|fr|co\.uk|de|it|es)$/D',$host)&&preg_match('~/(?:dp|gp/product)/([A-Za-z0-9]{10})(?:/|$)~',$path,$m))return 'amazon:'.strtoupper($m[1]);
    foreach(array_keys($q) as $k){if(str_starts_with($k,'utm_')||in_array($k,['si','feature','ref','ref_','fbclid','gclid'],true))unset($q[$k]);}
    ksort($q);
    return $host.$path.($q?'?'.http_build_query($q):'');
}
function uckk_lot_file_snapshot():array {
    global $DB;
    $filter=['component'=>'mod_uckkarchive'];
    uckk_lot_garde($DB->count_records('files',$filter)<=10000,'Périmètre de fichiers inattendu.');
    $out=[];foreach($DB->get_records('files',$filter,'id ASC') as $id=>$o)$out[(int)$id]=uckk_lot_ligne($o);
    return $out;
}
function uckk_lot_projection(string $texte):array {
    $i=strpos($texte,'## Définition');$f=strpos($texte,'## Ancrages dans les cours V2');
    uckk_lot_garde($i!==false&&$f!==false&&$f>$i,'Structure de fiche modifiée.');
    $html='';$summary='';
    foreach(preg_split('/\r?\n\s*\r?\n/u',trim(substr($texte,$i,$f-$i))) as $bloc){
        $head=str_starts_with($bloc,'## ');
        if(!$head&&$summary==='')$summary=$bloc;
        $html.=($head?'<h3>':'<p>').htmlspecialchars($head?substr($bloc,3):$bloc,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8').($head?'</h3>':'</p>');
    }
    uckk_lot_garde($summary!=='','Définition absente.');
    return [$summary,$html];
}

$r=['mode'=>$argv[1]??'','succes'=>false,'action'=>'bloque','phase'=>'Arguments','decision'=>'Aucune mise à disposition.'];
$tx=null;$lock=null;$commis=false;
try {
    uckk_lot_garde($argc===7,'Arguments CLI incomplets.');
    [,$mode,$root,$v3,$archiveArg,$opArg,$signatureArg]=$argv;
    uckk_lot_garde(in_array($mode,['controle','appliquer'],true)&&ctype_digit($archiveArg)&&ctype_digit($opArg),'Arguments invalides.');
    uckk_lot_garde($mode==='controle'?(in_array((int)$archiveArg,[0,1],true)&&in_array((int)$opArg,[0,2],true)):
        ((int)$archiveArg===1&&(int)$opArg===2&&preg_match('/^[a-f0-9]{64}$/D',$signatureArg)===1),'Application sans périmètre confirmé.');
    $r['phase']='Vérification éditoriale et des empreintes';
    $lotHash='0b1d7b7e61bafb07c69973673f9976c274209592c85bbe30a398c977321783dd';
    $lotData=json_decode(uckk_lot_charge(__DIR__.'/LOTS_FR.json',$lotHash),true,512,JSON_THROW_ON_ERROR);
    $lot='UCKK-FR-INTEGRATION-MASSIVE-02-2026-12-29';
    $deps=[
        ['fichier'=>'preparation-integration/inventaire_externe_candidat.json','sha256'=>'22a2e984f7afbcddbf55c501bc4a5bb911ef5fb3bfa6f8c8d243e8a87708b834'],
        ['fichier'=>'preparation-integration/staging_fiches_rc.json','sha256'=>'047db85128c2d3c237d2739dcd7bce49a4b327f21e190e8ce05e04074b2b7dcd']];
    uckk_lot_garde(($lotData['lot']??null)===$lot&&($lotData['dependances']??null)===$deps,'Lot ou dépendances éditoriales hors périmètre.');
    $hist=json_decode(uckk_lot_charge($v3.'/'.$deps[0]['fichier'],$deps[0]['sha256']),true,512,JSON_THROW_ON_ERROR);
    $fiches=json_decode(uckk_lot_charge($v3.'/'.$deps[1]['fichier'],$deps[1]['sha256']),true,512,JSON_THROW_ON_ERROR);
    $pilotH='youtube_video-03-intelligence-collective-organis-e-b255d969';$pilotR='RC-TC-006';
    $origH=[];$origR=[];
    foreach($hist['candidats_historiques'] as $x){
        $id=$x['identifiant_historique'];$lang=$x['projection_editoriale_proposee']['langue_historique'];
        if($lang==='fr'&&$id!==$pilotH){uckk_lot_garde(!isset($origH[$id]),'Identifiant historique répété.');$origH[$id]=$x;}
    }
    foreach($fiches['fiches_candidates'] as $x){
        $id=$x['id'];
        if($x['langue']==='fr'&&$id!==$pilotR){uckk_lot_garde(!isset($origR[$id]),'Identifiant de fiche répété.');$origR[$id]=$x;}
    }
    uckk_lot_garde(count($origH)===67&&count($origR)===101&&count($lotData['historiques'])===67&&count($lotData['fiches'])===101,'Nombre de ressources différent du lot francophone prévu.');
    $workTypes=['youtube_video'=>'external_video','spotify_podcast'=>'podcast','soundcloud_set'=>'other','amazon_book'=>'book','github_wiki'=>'website'];
    $uids=[];$candidats=[];
    foreach($lotData['historiques'] as $c){
        $id=$c['id'];uckk_lot_garde(isset($origH[$id])&&!isset($candidats[$id]),'Notice historique inconnue ou répétée.');
        $x=$origH[$id];$y=$x['projection_editoriale_proposee'];
        uckk_lot_garde($c['langue']==='fr'&&$c['titre']===$y['titre_historique']&&$c['url']===$y['adresse_historique']&&
            $c['description']===$y['resume_historique']&&$c['origine']===$x['catalogue_origine']&&$c['type_historique']===$y['type_historique']&&
            $c['worktype']===($workTypes[$y['type_historique']]??null)&&$c['themes']===$y['themes_tags_historiques']&&
            $c['classements']===$y['classements_historiques'],'Notice historique différente : '.$id);
        uckk_lot_garde(is_string($c['titre'])&&trim($c['titre'])!==''&&is_string($c['description'])&&
            filter_var($c['url'],FILTER_VALIDATE_URL)!==false&&parse_url($c['url'],PHP_URL_SCHEME)==='https','Notice externe invalide : '.$id);
        foreach(['uuid_media','uuid_source','uuid_oeuvre'] as $k){$u=$c[$k];uckk_lot_garde(uckk_lot_uuid($u)&&!isset($uids[$u]),'UUID répété ou invalide.');$uids[$u]=$id;}
        $candidats[$id]=$c+['genre'=>'historique'];
    }
    foreach($lotData['fiches'] as $c){
        $id=$c['id'];uckk_lot_garde(isset($origR[$id])&&!isset($candidats[$id]),'Fiche inconnue ou répétée.');
        $x=$origR[$id];
        uckk_lot_garde($c['langue']==='fr'&&$c['titre']===$x['titre']&&$c['sha256']===$x['sha256']&&
            $c['fichier']==='fiches/'.$c['famille'].'/'.$id.'.md'&&$x['fichier']==='mediatheque-v3/'.$c['fichier']&&
            preg_match('~^fiches/(TC|SOC|ARC)/RC-(TC|SOC|ARC)-[0-9]{3}\.md$~D',$c['fichier'])===1&&
            $c['version']===$x['version_candidate']&&$c['famille']===$x['famille_editoriale']&&
            $c['cours_lies']===$x['cours_lies']&&$c['ancrages']===$x['ancrages']&&$c['references']===$x['references'],'Fiche différente : '.$id);
        foreach(['uuid_media','uuid_source'] as $k){$u=$c[$k];uckk_lot_garde(uckk_lot_uuid($u)&&!isset($uids[$u]),'UUID répété ou invalide.');$uids[$u]=$id;}
        $texte=uckk_lot_charge($v3.'/'.$c['fichier'],$c['sha256']);
        [$summary,$html]=uckk_lot_projection($texte);
        $candidats[$id]=$c+['genre'=>'fiche','sha1'=>sha1($texte),'summary'=>$summary,'html'=>$html];
    }
    uckk_lot_garde(count($candidats)===168&&count($uids)===403,'Périmètre incomplet.');
    $r['lot']=$lot;$r['nombre_candidats']=168;$r['historiques']=67;$r['fiches']=101;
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
    if($mode==='appliquer'){
        // Même verrou que le premier lot : aucun import concurrent par cet adaptateur.
        $lock=\core\lock\lock_config::get_lock_factory('uckk_integration_editoriale')->get_lock('premier_lot_20261229',10);
        uckk_lot_garde((bool)$lock,'Une intégration est déjà en cours.');
        $tx=$DB->start_delegated_transaction();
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
    uckk_lot_garde(in_array(count($mediasHotes),[66,234],true),'Nombre de médias du fonds différent de la référence.');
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
    uckk_lot_garde($cd===['archiveid'=>1,'courseid'=>2,'cmid'=>3,'contextid'=>35],'Hôte différent du rattachement validé lors du premier lot.');
    // Résoudre uniquement le contexte dont l'existence a été confirmée.
    $ctx=context_module::instance((int)$cm->id);
    uckk_lot_garde((int)$ctx->id===$cd['contextid'],'Contexte actif différent du contexte attendu.');
    $r['archiveid']=(int)$a->id;$r['hote']=$cd;$r['code_archive']=(string)$a->archivecode;
    $r['nom_archive']=(string)$a->name;$r['fonds_id']=(int)$lib->id;
    $op=$DB->get_record('user',['id'=>2,'deleted'=>0,'suspended'=>0],'*',MUST_EXIST);
    uckk_lot_garde($op&&empty($op->deleted)&&empty($op->suspended)&&is_siteadmin($op),'Administrateur actif requis.');
    $uid=(int)$op->id;$r['operateur_id']=$uid;
    \core\session\manager::set_user($op);
    media_policy::require_add_media($ctx);
    foreach(['editmedia','manageexternalworks','viewrestrictedmedia'] as $cap){require_capability('mod/uckkarchive:'.$cap,$ctx,$op);}
    // Préparer les enregistrements natifs, champs et métadonnées réellement attendus.
    $restrict=['status'=>'draft','visibility'=>'restricted','audiencesuitability'=>'staff_only'];
    $mb=$cd+$restrict+['libraryid'=>1,'rightsstatus'=>'unknown','searchable'=>0,'restricted'=>1];
    $sb=$cd+['status'=>'draft','visibility'=>'restricted','rightsstatus'=>'unknown'];
    $plans=[];$expected=[];$titres=[];$urls=[];$refs=[];$hashRc=[];$videoTokens=[];
    $tableMedia='uckkarchive_media';$tableSource='uckkarchive_media_source';$tableOeuvre='uckkarchive_external_work';
    foreach($candidats as $id=>$c){
        $t=uckk_lot_titre($c['titre']);uckk_lot_garde(!isset($titres[$t]),'Titre candidat répété : '.$id);$titres[$t]=$id;
        $refs[$id]=$id;
        $dm=$mb+['uuid'=>$c['uuid_media'],'title'=>$c['titre']];
        $ds=$sb+['uuid'=>$c['uuid_source']];
        $dw=null;
        if($c['genre']==='historique'){
            $u=uckk_lot_url($c['url']);uckk_lot_garde(!isset($urls[$u]),'Adresse historique répétée : '.$id);$urls[$u]=$id;
            if(str_starts_with($u,'youtube:'))$videoTokens[substr($u,8)]=$id;
            $md=['lot'=>$lot,'integration_id'=>$id,'langue'=>'fr','langue_declaree'=>'fr','catalogue_origine'=>$c['origine'],
                'type_historique'=>$c['type_historique'],'themes'=>$c['themes'],'classements'=>$c['classements'],'droits'=>'à qualifier','fichier'=>'aucun'];
            $dw=$cd+$restrict+['uuid'=>$c['uuid_oeuvre'],'worktype'=>$c['worktype'],'title'=>$c['titre'],'sourceurl'=>$c['url'],
                'identifier'=>$id,'identifiertype'=>'uckk_play_registry','language'=>'fr','rightsstatus'=>'unknown','description'=>$c['description']];
            $dm+=['mediatype'=>'external_reference','source'=>'external','sourcetype'=>'external_reference_only',
                'sourceurl'=>$c['url'],'description'=>$c['description']];
            $ds+=['sourcetype'=>'external_reference_only','sourceurl'=>$c['url']];
            $expected[$c['uuid_oeuvre']]=['table'=>$tableOeuvre,'id'=>$id];
        }else{
            $hashRc[$c['sha256']]=$id;$hashRc[$c['sha1']]=$id;
            $md=['lot'=>$lot,'integration_id'=>$id,'langue'=>'fr','empreinte_editoriale'=>$c['sha256'],'fichier_editorial'=>'mediatheque-v3/'.$c['fichier'],
                'version_editoriale'=>$c['version'],'famille_editoriale'=>$c['famille'],'cours_lies'=>$c['cours_lies'],'ancrages'=>$c['ancrages'],
                'references'=>$c['references'],'version_moodle'=>'non déposée'];
            $dm+=['mediatype'=>'document','source'=>'uckk','sourcetype'=>'produced_by_uckk','summary'=>$c['summary'],'description'=>$c['html']];
            $ds+=['sourcetype'=>'produced_by_uckk'];
        }
        $expected[$c['uuid_media']]=['table'=>$tableMedia,'id'=>$id];$expected[$c['uuid_source']]=['table'=>$tableSource,'id'=>$id];
        $plans[$id]=['m'=>$dm,'s'=>$ds,'w'=>$dw,'metadata'=>$md,'genre'=>$c['genre']];
    }
    // Vérifier les colonnes avant la moindre tentative d'écriture.
    $columnes=[];
    foreach([$tableMedia,$tableSource,$tableOeuvre] as $table)$columnes[$table]=$DB->get_columns($table);
    foreach($plans as $plan){
        $fields=[$tableMedia=>$plan['m']+['externalworkid'=>0,'currentversionid'=>0],$tableSource=>$plan['s']+['mediaid'=>0]];
        if($plan['w'])$fields[$tableOeuvre]=$plan['w'];
        foreach($fields as $table=>$f){foreach(array_keys($f+['metadata'=>null]) as $col)uckk_lot_garde(isset($columnes[$table][$col]),'Schéma incompatible : '.$table.'.'.$col);}
    }

    $r['phase']='Contrôle du premier lot, des doublons et du socle réel';
    $avant=uckk_lot_snapshot($tables);$r['comptes_avant']=array_map('count',$avant);
    $filesAvant=uckk_lot_file_snapshot();$r['fichiers_archive_avant']=count($filesAvant);
    // Empreintes exactes fournies par le reçu du premier lot validé.
    $pilote=[
        [$tableOeuvre,1,'fdd67691-b6a0-51c4-abb5-58918ff8e95b','20b7a8e2be55baa554a2ec9777c4acf2ed938acaf085da9e47fb1ed85c1db137'],
        [$tableMedia,66,'4529a714-9d44-53d1-ba54-d043d12904a0','8ef8f0554edb79694f02b6690f648ecbaa86b05a957bb8897823cce42bca2d93'],
        [$tableMedia,67,'1f991307-c315-5cd4-8809-cfcbaf6b68c6','c0612209f9e504675a953ed576465628e9b2511c41c9999c64c722a7dc3fa04f'],
        [$tableSource,66,'5c5484a9-7f51-5794-9fd4-5c573b3f4e54','91cf6f9a3e58a4c5af2231876dc27457f3d5980b1df814a288e1e8effee90723'],
        [$tableSource,67,'ef709fb9-450d-51ee-a437-09f774079d0b','087f32817d063528be5636af8161a91a99a63e9f5177fa83dce4686a18c55163']];
    foreach($pilote as [$table,$id,$u,$hash]){
        uckk_lot_garde(!isset($expected[$u]),'UUID déjà réservé au lot pilote.');
        $o=$DB->get_record($table,['id'=>$id]);
        uckk_lot_garde($o&&(string)$o->uuid===$u&&($avant[$table][$id]??null)===$hash,'Le lot pilote a changé : '.$table.' / '.$id);
    }
    $r['pilote_verifie']=count($pilote);
    $objects=[];$conflits=[];$nbConflits=0;
    foreach([$tableMedia,$tableSource,$tableOeuvre,'uckkarchive_media_version'] as $table){
        foreach($DB->get_records($table,[],'id ASC') as $o){
            if($table===$tableMedia)uckk_lot_verify($o,$cd+['libraryid'=>1]);
            $uuid=(string)($o->uuid??'');
            if(isset($expected[$uuid])){
                uckk_lot_garde($expected[$uuid]['table']===$table&&!isset($objects[$uuid]),'Collision UUID dans une table non attendue.');
                $objects[$uuid]=$o;continue;
            }
            // Jamais de fusion. Une seule identité incertaine arrête le lot entier.
            $idO=(int)$o->id;$t=uckk_lot_titre((string)($o->title??''));$meta=(string)($o->metadata??'');
            $url=(string)($o->sourceurl??'');$ident=(string)($o->identifier??'');$h=(string)($o->contenthash??'');
            $idC=$titres[$t]??null;$raison='titre';
            if(!$idC&&isset($refs[$ident])){$idC=$ident;$raison='identifiant';}
            if(!$idC&&$url!==''&&isset($urls[uckk_lot_url($url)])){$idC=$urls[uckk_lot_url($url)];$raison='adresse normalisée';}
            if(!$idC&&isset($hashRc[$h])){$idC=$hashRc[$h];$raison='empreinte de fiche';}
            if(!$idC)foreach($refs as $k=>$v)if(str_contains($meta,$k)){$idC=$v;$raison='identifiant dans les métadonnées';break;}
            if(!$idC)foreach($videoTokens as $k=>$v)if(str_contains($meta,$k)||str_contains($url,$k)){$idC=$v;$raison='identifiant vidéo';break;}
            if(!$idC)foreach($hashRc as $k=>$v)if(str_contains($meta,$k)){$idC=$v;$raison='empreinte dans les métadonnées';break;}
            if(!$idC&&$meta!==''){
                // Vérification des adresses exactes y compris chaînes JSON échappées.
                $decoded=json_decode($meta,true);
                if(is_array($decoded)){
                    $iter=new RecursiveIteratorIterator(new RecursiveArrayIterator($decoded));
                    foreach($iter as $v){
                        if(!is_string($v))continue;
                        if(isset($urls[uckk_lot_url($v)])){$idC=$urls[uckk_lot_url($v)];$raison='adresse dans les métadonnées';break;}
                    }
                }
            }
            if($idC){$nbConflits++;if(count($conflits)<25)$conflits[]=['candidat'=>$idC,'table'=>$table,'id_existant'=>$idO,'raison'=>$raison];}
        }
    }
    foreach($hashRc as $hash=>$id){
        if(strlen($hash)===40&&$DB->record_exists('files',['component'=>'mod_uckkarchive','contenthash'=>$hash])){
            $nbConflits++;if(count($conflits)<25)$conflits[]=['candidat'=>$id,'table'=>'files','raison'=>'fichier RC déjà trouvé'];
        }
    }
    if($nbConflits){$r['conflits']=$conflits;$r['nombre_conflits']=$nbConflits;}
    uckk_lot_garde($nbConflits===0,'Indices de doublons : examen requis avant tout ajout.');
    $present=count($objects);
    uckk_lot_garde($present===0||$present===403,'Lot massif incomplet déjà présent. Aucun changement.');
    $counts=[66+($present?168:0),66+($present?168:0),1+($present?67:0),64,381,0,0,3,3,0];
    foreach($tables as $i=>$t)uckk_lot_garde(count($avant[$t])===$counts[$i],'État de référence différent : '.$t);
    $signature=uckk_lot_empreinte([$avant,$filesAvant,$cd,uckk_lot_ligne($a),$uid,$hashes,$lotHash,$deps]);
    $r['signature']=$signature;
    $r['candidats']=['historiques'=>67,'fiches'=>101,'total'=>168,'lignes_natives'=>403];
    $r['etat_prevu']='draft / restricted / staff_only, non indexé, aucun fichier, version ou liaison de cours.';
    if($mode==='appliquer')uckk_lot_garde(hash_equals($signature,$signatureArg),'État changé depuis le contrôle.');
    if(!$present&&$mode==='controle'){
        $r['action']='a_creer';$r['succes']=true;$r['phase']='Contrôle terminé';
    }else{
        $delta=[$tableMedia=>[],$tableSource=>[],$tableOeuvre=>[]];
        $recus=[];
        foreach($plans as $id=>$p){
            $r['phase']=$present?'Vérification du lot présent : '.$id:'Création native transactionnelle : '.$id;
            $md=$p['metadata'];$dmedia=$p['m'];$dsource=$p['s'];$doeuvre=$p['w'];$w=null;
            if($doeuvre){
                $w=$present?$objects[$doeuvre['uuid']]:external_work::create($doeuvre+['metadata'=>$md],$uid);
                uckk_lot_verify($w,$doeuvre);uckk_lot_verifmeta($w,$md);uckk_lot_collision((int)$w->id,false);
                $dmedia['externalworkid']=(int)$w->id;
                $recus[$id]['oeuvre']=['id'=>(int)$w->id,'uuid'=>$w->uuid,'empreinte_ligne'=>uckk_lot_ligne($w)];
                if(!$present)$delta[$tableOeuvre][]=(int)$w->id;
            }
            $m=$present?$objects[$dmedia['uuid']]:media::create($dmedia+['metadata'=>$md],$uid);
            uckk_lot_verify($m,$dmedia);uckk_lot_verifmeta($m,$md);uckk_lot_collision((int)$m->id,true);
            uckk_lot_garde(empty($m->currentversionid)&&!media_policy::can_be_publicly_listed($m)&&
                ($w!==null||empty($m->externalworkid))&&($w!==null||empty($m->sourceurl)),'Lien natif ou visibilité inattendu : '.$id);
            $dsource['mediaid']=(int)$m->id;
            $extra=['ownership'=>$w?'external_reference':'unknown_source'];
            if($w)$extra['externalworkid']=(int)$w->id;
            $s=$present?$objects[$dsource['uuid']]:media_source::create($dsource+$extra+['metadata'=>$md]);
            uckk_lot_verify($s,$dsource);uckk_lot_verifmeta($s,$md);
            if($w&&property_exists($s,'externalworkid'))uckk_lot_garde((int)$s->externalworkid===(int)$w->id,'Œuvre non liée à la source : '.$id);
            $recus[$id]['media']=['id'=>(int)$m->id,'uuid'=>$m->uuid,'empreinte_ligne'=>uckk_lot_ligne($m)];
            $recus[$id]['source']=['id'=>(int)$s->id,'uuid'=>$s->uuid,'empreinte_ligne'=>uckk_lot_ligne($s)];
            if(!$present){$delta[$tableMedia][]=(int)$m->id;$delta[$tableSource][]=(int)$s->id;}
        }
        $r['phase']='Vérification finale des deltas';
        $apres=uckk_lot_snapshot($tables);
        uckk_lot_delta($avant,$apres,$present?[]:$delta);
        $filesApres=uckk_lot_file_snapshot();uckk_lot_garde($filesApres===$filesAvant,'Stockage Moodle modifié.');
        $hoteApres=$DB->get_record('uckkarchive',['id'=>1],'*',MUST_EXIST);
        uckk_lot_garde(uckk_lot_ligne($hoteApres)===uckk_lot_ligne($a),'Archive hôte modifiée pendant le lot.');
        $final=[234,234,68,64,381,0,0,3,3,0];
        foreach($tables as $i=>$t)uckk_lot_garde(count($apres[$t])===$final[$i],'Comptes finaux inattendus : '.$t);
        $r['comptes_apres']=array_map('count',$apres);$r['fichiers_archive_apres']=count($filesApres);$r['objets']=$recus;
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
