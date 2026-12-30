<?php
declare(strict_types=1);
defined('MOODLE_INTERNAL') || die();

// Devoirs natifs non notés, création par API Moodle. Le pilote détient le verrou
// et la transaction ; les outils de matière V2 contrôlent les invariants des cours.
const UCKK_DEVOIRS_SECTIONS=['formatif'=>3,'integrateur'=>6,'final'=>7];
const UCKK_DEVOIRS_PLUGINS=['assignsubmission'=>['onlinetext'=>1,'file'=>1],'assignfeedback'=>['comments'=>1]];
function uckk_devoirs_exige(bool $ok,string $motif):void {
    if(!$ok)throw new \RuntimeException($motif);
}
function uckk_devoirs_preparer_api():array {
    global $DB,$CFG;
    uckk_devoirs_exige(function_exists('uckk_matiere_etat')&&function_exists('uckk_matiere_hash_record'),'Adaptateur matière V2 absent.');
    foreach(['modules','course','course_sections','course_modules','course_format_options','page','assign',
        'assign_plugin_config','assign_submission','assign_grades','grade_items','grade_grades','event','context'] as $t)
        uckk_devoirs_exige($DB->get_manager()->table_exists(new \xmldb_table($t)),'Table absente : '.$t);
    $required=[
        'assign'=>['id','course','name','intro','introformat','grade','duedate','allowsubmissionsfromdate','cutoffdate',
            'gradingduedate','teamsubmission','completionsubmit','sendnotifications','sendlatenotifications','submissiondrafts'],
        'assign_plugin_config'=>['id','assignment','plugin','subtype','name','value'],
        'grade_items'=>['id','courseid','itemtype','itemmodule','iteminstance','itemnumber','gradetype'],
        'event'=>['id','courseid','modulename','instance'],
    ];
    foreach($required as $t=>$fields){
        $cols=$DB->get_columns($t);
        foreach($fields as $f)uckk_devoirs_exige(isset($cols[$f]),'Colonne Moodle absente : '.$t.'.'.$f);
    }
    $module=$DB->get_record('modules',['name'=>'assign'],'*',MUST_EXIST);
    uckk_devoirs_exige((int)$module->visible===1&&is_readable($CFG->dirroot.'/mod/assign/lib.php'),'Module Devoir absent ou désactivé.');
    require_once($CFG->dirroot.'/course/modlib.php');
    require_once($CFG->dirroot.'/mod/assign/lib.php');
    require_once($CFG->libdir.'/gradelib.php');
    uckk_devoirs_exige(defined('GRADE_TYPE_NONE')&&defined('GRADE_TYPE_TEXT'),'Types de carnet natifs indisponibles.');
    uckk_devoirs_exige(function_exists('add_moduleinfo')&&function_exists('assign_add_instance')&&defined('FORMAT_MARKDOWN'),'API Devoir native absente.');
    $plugins=[];
    foreach(UCKK_DEVOIRS_PLUGINS as $type=>$voulus){
        $installed=\core_component::get_plugin_list($type);
        foreach($voulus as $name=>$enabled){
            uckk_devoirs_exige(isset($installed[$name])&&is_dir($installed[$name]),'Greffon natif requis absent : '.$type.'_'.$name);
            $plugin=\core_plugin_manager::instance()->get_plugin_info($type.'_'.$name);
            uckk_devoirs_exige($plugin!==null&&$plugin->is_enabled()!==false,'Greffon natif requis désactivé : '.$type.'_'.$name);
        }
        ksort($installed,SORT_STRING);
        foreach($installed as $name=>$path)$plugins[$type][$name]=$voulus[$name]??0;
    }
    $maxfiles=get_config('assignsubmission_file','maxfiles');
    uckk_devoirs_exige($maxfiles===false||(int)$maxfiles>0,'Limite globale de fichiers incompatible.');
    $fichiers=['nombre'=>min(5,$maxfiles===false?1:(int)$maxfiles),
        'types'=>(string)(get_config('assignsubmission_file','filetypes')?:'')];
    return ['module'=>$module,'plugins'=>$plugins,'fichiers'=>$fichiers];
}
function uckk_devoirs_course(string $code,int $cid,string $titre):object {
    $c=uckk_matiere_identite($code,$cid,$titre);
    uckk_devoirs_exige(has_capability('mod/assign:addinstance',\context_course::instance($cid)),
        'Capacité de création Devoir insuffisante : '.$code);
    return $c;
}
function uckk_devoirs_normaliser(string $code,array $a):array {
    $type=$a['type']??null;$id=$a['idnumber']??null;$titre=$a['titre']??null;
    $desc=$a['description']??null;$sha=$a['sha256_description']??null;$section=$a['section']??null;
    uckk_devoirs_exige(is_string($type)&&isset(UCKK_DEVOIRS_SECTIONS[$type])&&$section===UCKK_DEVOIRS_SECTIONS[$type]
        &&$id==='UCKK-V2-ACT-'.$code.'-'.strtoupper($type)&&strlen($id)<=100,'Marqueur ou section du Devoir invalide : '.$code);
    uckk_devoirs_exige(is_string($titre)&&trim($titre)!==''&&preg_match('//u',$titre)===1
        &&\core_text::strlen($titre)<=255&&!str_contains($titre,"\x00")&&is_string($desc)&&trim($desc)!==''
        &&strlen($desc)<=2097152&&preg_match('//u',$desc)===1&&!str_contains($desc,"\x00")
        &&($a['octets_description']??null)===strlen($desc)&&is_string($sha)&&preg_match('/^[0-9a-f]{64}$/D',$sha)===1
        &&hash('sha256',$desc)===$sha&&($a['note_maximale']??null)===0&&($a['format']??null)==='markdown',
        'Contrat éditorial du Devoir différent : '.$id);
    // Le corrigé et ses indications réservées n'entrent pas dans les paramètres Moodle.
    return ['idnumber'=>$id,'titre'=>$titre,'type'=>$type,'section'=>$section,'description'=>$desc,
        'sha256_description'=>$sha,'format'=>'markdown','note_maximale'=>0];
}
function uckk_devoirs_etat(string $code,int $cid,string $titre):array {
    global $DB;
    uckk_devoirs_course($code,$cid,$titre);
    $base=uckk_matiere_etat($code,$cid,$titre);
    $base['devoirs']=uckk_matiere_hash_records($DB->get_records('assign',['course'=>$cid],'id ASC'));
    return $base;
}
function uckk_devoirs_marqueurs(int $cid,array $activites):void {
    global $DB;
    foreach($DB->get_records('course_modules',['course'=>$cid],'id ASC','id,idnumber') as $cm){
        $id=(string)$cm->idnumber;
        uckk_devoirs_exige(!str_starts_with($id,'UCKK-V2-ACT-')||isset($activites[$id]),'Marqueur de Devoir hors catalogue : '.$id);
    }
}
function uckk_devoirs_ids(array $rows):array {
    $ids=array_map(static fn($x)=>(int)$x->id,array_values($rows));sort($ids,SORT_NUMERIC);return $ids;
}
/** Relecture native (pas de note, de soumission ni d'échéance). */
function uckk_devoirs_observer(int $cid,int $sectionid,int $mid,array $a,array $seq,array $plugins,array $fichiers):array {
    global $DB;
    $id=$a['idnumber'];
    $cms=array_values($DB->get_records('course_modules',['idnumber'=>$id],'id ASC'));
    $assigns=array_values($DB->get_records('assign',['course'=>$cid,'name'=>$a['titre']],'id ASC'));
    uckk_devoirs_exige(count($cms)<=1&&count($assigns)===count($cms),'Collision ou ambiguïté native : '.$id);
    if(!$cms)return ['etat'=>'a_creer'];
    $cm=$cms[0];$d=$assigns[0];$did=(int)$d->id;
    uckk_devoirs_exige((string)$cm->idnumber===$id&&(int)$cm->course===$cid&&(int)$cm->module===$mid
        &&(int)$cm->instance===$did&&(int)$cm->section===$sectionid&&(int)$cm->visible===0
        &&(int)$cm->visibleoncoursepage===0&&(int)$cm->completion===0&&(int)$cm->showdescription===0
        &&(int)$cm->deletioninprogress===0&&in_array((int)$cm->id,$seq,true),
        'Identité, section ou visibilité différente : '.$id);
    $checks=['name'=>$a['titre'],'intro'=>$a['description'],'introformat'=>(string)FORMAT_MARKDOWN,
        'grade'=>'0','duedate'=>'0','allowsubmissionsfromdate'=>'0','cutoffdate'=>'0','gradingduedate'=>'0',
        'teamsubmission'=>'0','completionsubmit'=>'0','sendnotifications'=>'0','sendlatenotifications'=>'0','submissiondrafts'=>'1'];
    foreach(['sendstudentnotifications','timelimit','markingworkflow','markingallocation','blindmarking','hidegrader'] as $f)
        if(property_exists($d,$f))$checks[$f]='0';
    foreach($checks as $f=>$value){
        if(!property_exists($d,$f)||(string)$d->{$f}!==$value){
            if($f==='intro')throw new \RuntimeException('Description persistée différente : '.$id.' ; SHA-256 lu '.hash('sha256',(string)($d->intro??'')));
            throw new \RuntimeException('Champ natif différent : '.$f.' / '.$id);
        }
    }
    uckk_devoirs_exige(hash('sha256',(string)$d->intro)===$a['sha256_description'],'Empreinte de description différente : '.$id);
    $configs=$DB->get_records('assign_plugin_config',['assignment'=>$did],'id ASC');
    $enabled=[];$params=[];
    foreach($configs as $c){
        $type=(string)$c->subtype;$p=(string)$c->plugin;$param=(string)$c->name;
        uckk_devoirs_exige(!isset($params[$type][$p][$param]),'Configuration de greffon dupliquée : '.$id);
        $params[$type][$p][$param]=(string)$c->value;
        if($param!=='enabled')continue;
        uckk_devoirs_exige(!isset($enabled[$type][$p])&&isset($plugins[$type][$p]),'Configuration de greffon inattendue : '.$id);
        $enabled[$type][$p]=(int)$c->value;
        uckk_devoirs_exige((string)$c->value===(string)$plugins[$type][$p],
            'Activation de greffon native différente : '.$type.'_'.$p.' / '.$id);
    }
    foreach(UCKK_DEVOIRS_PLUGINS as $type=>$voulus)
        foreach($voulus as $p=>$value)uckk_devoirs_exige(($enabled[$type][$p]??null)===$value,'Greffon natif attendu non activé : '.$type.'_'.$p.' / '.$id);
    $file=$params['assignsubmission']['file']??[];
    uckk_devoirs_exige(($file['maxfilesubmissions']??null)===(string)$fichiers['nombre']
        &&($file['maxsubmissionsizebytes']??null)==='0'
        &&($file['filetypeslist']??'')===$fichiers['types'],'Limites natives de fichiers différentes : '.$id);
    $grades=$DB->get_records('grade_items',['courseid'=>$cid,'itemtype'=>'mod','itemmodule'=>'assign','iteminstance'=>$did],'id ASC');
    uckk_devoirs_exige(count($grades)<=1,'Devoir non noté avec éléments du carnet ambigus : '.$id);
    $notes=[];
    foreach($grades as $g){
        // Sans note numérique, Moodle prévoit NONE ou TEXT si la rétroaction est activée.
        // Aucun type valeur ou échelle, ni élément étudiant préexistant n'est autorisé.
        $nbNotes=$DB->count_records('grade_grades',['itemid'=>(int)$g->id]);
        $typeNote=(int)$g->gradetype;
        uckk_devoirs_exige((int)$d->grade===0&&
            in_array($typeNote,[(int)GRADE_TYPE_NONE,(int)GRADE_TYPE_TEXT],true)&&
            $g->itemnumber!==null&&(int)$g->itemnumber===0&&$nbNotes===0,
            'Élément du carnet non neutre ou noté : '.$id.' ; type='.$typeNote.
            ', itemnumber='.($g->itemnumber===null?'NULL':(string)$g->itemnumber).', lignes de notes='.$nbNotes.
            ', note du devoir='.(string)$d->grade);
        $notes[(int)$g->id]=uckk_matiere_hash_record($g,['needsupdate','timemodified']);
    }
    uckk_devoirs_exige($DB->count_records('assign_submission',['assignment'=>$did])===0
        &&$DB->count_records('assign_grades',['assignment'=>$did])===0,'Soumission ou notation préexistante : '.$id);
    $events=$DB->get_records('event',['modulename'=>'assign','instance'=>$did],'id ASC');
    uckk_devoirs_exige(count($events)===0,'Événement calendrier inattendu pour un Devoir sans échéance : '.$id);
    $ctx=$DB->get_record('context',['contextlevel'=>CONTEXT_MODULE,'instanceid'=>(int)$cm->id],'*',MUST_EXIST);
    uckk_devoirs_exige((int)$ctx->instanceid===(int)$cm->id&&(int)$ctx->contextlevel===(int)CONTEXT_MODULE,'Contexte de Devoir non reconnu : '.$id);
    return ['etat'=>'deja_integre','cmid'=>(int)$cm->id,'instance'=>$did,'contextid'=>(int)$ctx->id,
        'empreinte_module'=>uckk_matiere_hash_record($cm),'empreinte_devoir'=>uckk_matiere_hash_record($d),
        'configids'=>uckk_devoirs_ids($configs),'empreinte_config'=>hash('sha256',json_encode(uckk_matiere_hash_records($configs),JSON_THROW_ON_ERROR)),
        'gradeitemids'=>uckk_devoirs_ids($grades),'empreintes_elements_carnet'=>$notes,'eventids'=>uckk_devoirs_ids($events)];
}
/** Plan en lecture seule. Reprise reconnue seulement par cours complet. */
function uckk_devoirs_plan(array $catalogue,array $courses):array {
    $api=uckk_devoirs_preparer_api();$plan=[];$ids=[];
    foreach($catalogue as $item){
        $code=$item['code']??'';$titre=$item['titre']??'';
        uckk_devoirs_exige(is_string($code)&&preg_match('/^UCKK-(TC|EC|GJS|IS|SP|KOA|AS)[0-9]{3}$/D',$code)===1
            &&isset($courses[$code])&&!isset($plan[$code])&&is_string($titre)&&trim($titre)!==''
            &&is_string($item['fichier']??null)&&is_string($item['sha256']??null)&&preg_match('/^[a-f0-9]{64}$/D',$item['sha256'])===1
            &&is_array($item['activites']??null)&&count($item['activites'])===3,'Cours interactif non conforme : '.$code);
        $record=$courses[$code];$cid=is_object($record)?(int)$record->id:(is_array($record)?(int)$record['id']:(int)$record);
        $etat=uckk_devoirs_etat($code,$cid,$titre);$activites=[];$types=[];$titres=[];$deja=0;
        foreach($item['activites'] as $obj){
            $a=uckk_devoirs_normaliser($code,$obj);$id=$a['idnumber'];$type=$a['type'];$n=$a['section'];
            $nom=\core_text::strtolower($a['titre']);
            uckk_devoirs_exige(!isset($ids[$id])&&!isset($types[$type])&&!isset($titres[$nom]),'Marqueur, type ou titre dupliqué : '.$id);
            $ids[$id]=true;$types[$type]=true;$titres[$nom]=true;$sec=$etat['sections'][$n];
            $a['observation']=uckk_devoirs_observer($cid,$sec['sectionid'],(int)$api['module']->id,$a,$sec['sequence'],$api['plugins'],$api['fichiers']);
            if($a['observation']['etat']==='deja_integre')$deja++;
            $activites[$id]=$a;
        }
        uckk_devoirs_exige(count($types)===3&&($deja===0||$deja===3),'Cours interactif partiellement présent : '.$code);
        uckk_devoirs_marqueurs($cid,$activites);
        $plan[$code]=['code'=>$code,'titre'=>$titre,'fichier'=>$item['fichier'],'sha256'=>$item['sha256'],
            'courseid'=>$cid,'moduleid'=>(int)$api['module']->id,'plugins'=>$api['plugins'],'fichiers'=>$api['fichiers'],'etat_initial'=>$etat,'activites'=>$activites];
    }
    ksort($plan,SORT_STRING);
    uckk_devoirs_exige(count($plan)===71,'Le plan interactif doit reconnaître 71 cours.');return $plan;
}
/** Paramètres du formulaire de Devoir, sans note ni date ; soumission texte et fichiers. */
function uckk_devoirs_info(array $a,int $cid,int $mid,array $plugins,array $fichiers):object {
    $data=(object)['course'=>$cid,'module'=>$mid,'modulename'=>'assign','add'=>'assign','section'=>$a['section'],
        'visible'=>0,'visibleoncoursepage'=>0,'showdescription'=>0,'cmidnumber'=>$a['idnumber'],'groupmode'=>0,'groupingid'=>0,
        'name'=>$a['titre'],'intro'=>$a['description'],'introformat'=>FORMAT_MARKDOWN,
        'activity'=>'','activityformat'=>FORMAT_MARKDOWN,'completion'=>0,'completionview'=>0,'completionexpected'=>0,'completionsubmit'=>0,
        'availabilityconditionsjson'=>'{"op":"&","c":[],"showc":[]}',
        'alwaysshowdescription'=>1,'submissiondrafts'=>1,'requiresubmissionstatement'=>(int)(get_config('assign','requiresubmissionstatement')?:0),
        'sendnotifications'=>0,'sendlatenotifications'=>0,'sendstudentnotifications'=>0,
        'duedate'=>0,'allowsubmissionsfromdate'=>0,'cutoffdate'=>0,'gradingduedate'=>0,'timelimit'=>0,
        'grade'=>0,'gradepass'=>0,'teamsubmission'=>0,'requireallteammemberssubmit'=>0,'preventsubmissionnotingroup'=>0,
        'teamsubmissiongroupingid'=>0,'blindmarking'=>0,'hidegrader'=>0,'revealidentities'=>0,
        'attemptreopenmethod'=>'none','maxattempts'=>-1,'markingworkflow'=>0,'markingallocation'=>0,
        'assignsubmission_onlinetext_wordlimit_enabled'=>0,'assignsubmission_onlinetext_wordlimit'=>0,
        'assignsubmission_file_maxfiles'=>$fichiers['nombre'],'assignsubmission_file_maxsizebytes'=>0,'assignsubmission_file_filetypes'=>$fichiers['types'],
        'assignfeedback_comments_commentinline'=>0];
    foreach($plugins as $type=>$map)
        foreach($map as $name=>$enabled){$key=$type.'_'.$name.'_enabled';$data->{$key}=$enabled;}
    return $data;
}
/** Applique un groupe sous transaction externe ; contrôle l'intégrité des activités et Pages préexistantes. */
function uckk_devoirs_creer(array $plan):array {
    global $DB;
    uckk_devoirs_exige(method_exists($DB,'is_transaction_started')&&$DB->is_transaction_started(),
        'Création interactive sans transaction externe interdite.');
    $api=uckk_devoirs_preparer_api();$recus=[];
    foreach($plan as $code=>$c){
        $cid=(int)$c['courseid'];$mid=(int)$c['moduleid'];$titre=$c['titre'];
        uckk_devoirs_exige($code===$c['code']&&$mid===(int)$api['module']->id&&$api['plugins']===$c['plugins']&&$api['fichiers']===$c['fichiers'],
            'API ou greffons modifiés entre contrôle et création : '.$code);
        $attendu=$c['etat_initial'];
        uckk_devoirs_exige(uckk_devoirs_etat($code,$cid,$titre)===$attendu,'État du cours différent depuis contrôle : '.$code);
        uckk_devoirs_marqueurs($cid,$c['activites']);
        foreach($c['activites'] as $id=>$a){
            uckk_devoirs_exige($id===$a['idnumber']&&!isset($recus[$id])&&$a['observation']['etat']==='a_creer',
                'Activité non nouvelle ou entrée répétée : '.$id);
            $n=$a['section'];$sec=$attendu['sections'][$n];$sid=(int)$sec['sectionid'];
            $course=uckk_devoirs_course($code,$cid,$titre);
            $section=$DB->get_record('course_sections',['id'=>$sid,'course'=>$cid,'section'=>$n],'*',MUST_EXIST);
            uckk_devoirs_exige(uckk_matiere_hash_record($course,['cacherev','timemodified'])===$attendu['empreinte_cours']
                &&uckk_matiere_hash_record($section,['sequence','timemodified'])===$sec['empreinte_section']
                &&uckk_matiere_sequence((string)$section->sequence)===$sec['sequence'],'Dérive de section avant ajout : '.$id);
            $obs=uckk_devoirs_observer($cid,$sid,$mid,$a,$sec['sequence'],$api['plugins'],$api['fichiers']);
            uckk_devoirs_exige($obs===$a['observation'],'État différent avant création : '.$id);
            $ajout=add_moduleinfo(uckk_devoirs_info($a,$cid,$mid,$api['plugins'],$api['fichiers']),$course);
            $cmid=(int)($ajout->coursemodule??0);
            uckk_devoirs_exige($cmid>0&&!isset($attendu['modules'][$cmid]),'API native sans nouvel identifiant : '.$id);
            $seq=$sec['sequence'];$seq[]=$cmid;
            $section2=$DB->get_record('course_sections',['id'=>$sid],'*',MUST_EXIST);
            $course2=$DB->get_record('course',['id'=>$cid],'*',MUST_EXIST);
            uckk_devoirs_exige(uckk_matiere_sequence((string)$section2->sequence)===$seq
                &&uckk_matiere_hash_record($section2,['sequence','timemodified'])===$sec['empreinte_section']
                &&uckk_matiere_hash_record($course2,['cacherev','timemodified'])===$attendu['empreinte_cours'],
                'Modification collatérale du cours ou de la section : '.$id);
            $obs=uckk_devoirs_observer($cid,$sid,$mid,$a,$seq,$api['plugins'],$api['fichiers']);
            uckk_devoirs_exige($obs['etat']==='deja_integre'&&$obs['cmid']===$cmid&&!isset($attendu['devoirs'][$obs['instance']]),
                'Relecture native du Devoir divergente : '.$id);
            $attendu['sections'][$n]['sequence']=$seq;
            $attendu['modules'][$cmid]=$obs['empreinte_module'];$attendu['devoirs'][$obs['instance']]=$obs['empreinte_devoir'];
            $obs['etat']='cree';
            $recus[$id]=['code'=>$code,'type'=>$a['type'],'section'=>$n,'sectionid'=>$sid,'courseid'=>$cid,
                'idnumber'=>$id,'sha256_description'=>$a['sha256_description']]+$obs;
        }
        ksort($attendu['modules'],SORT_NUMERIC);ksort($attendu['devoirs'],SORT_NUMERIC);
        uckk_devoirs_exige(uckk_devoirs_etat($code,$cid,$titre)===$attendu,
            'Dérive du cours : options, sections, modules, Pages ou Devoirs historiques : '.$code);
        uckk_devoirs_marqueurs($cid,$c['activites']);
    }
    return $recus;
}
