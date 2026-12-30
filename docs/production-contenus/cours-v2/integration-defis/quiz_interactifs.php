<?php
declare(strict_types=1);
defined('MOODLE_INTERNAL') || die();
function uckk_qcm_quiz_exige(bool $ok,string $message):void {
    if(!$ok)throw new \RuntimeException($message);
}
function uckk_qcm_quiz_api():object {
    global $DB,$CFG;
    static $m=null;
    if($m!==null)return $m;
    $m=$DB->get_record('modules',['name'=>'quiz'],'*',MUST_EXIST);
    uckk_qcm_quiz_exige((int)$m->visible===1,'Module Questionnaire désactivé.');
    require_once($CFG->dirroot.'/course/modlib.php');
    require_once($CFG->dirroot.'/mod/quiz/lib.php');
    require_once($CFG->dirroot.'/mod/quiz/locallib.php');
    require_once($CFG->libdir.'/gradelib.php');
    uckk_qcm_quiz_exige(function_exists('add_moduleinfo')&&function_exists('quiz_add_instance')&&
        defined('FORMAT_MARKDOWN')&&defined('GRADE_TYPE_NONE'),'API Questionnaire indisponible.');
    foreach(['quiz','quiz_sections','quiz_slots','quiz_attempts','quiz_grades','grade_items','grade_grades'] as $t)
        uckk_qcm_quiz_exige($DB->get_manager()->table_exists(new \xmldb_table($t)),'Table Moodle absente : '.$t);
    return $m;
}
function uckk_qcm_quiz_identite(array $quiz,object $course):array {
    global $DB;
    $code=(string)($quiz['code']??'');$titre=$quiz['titre']??null;$intro=$quiz['intro']??null;
    $idnumber=$quiz['idnumber']??null;$section=$quiz['section']??null;$cid=(int)($course->id??0);
    uckk_qcm_quiz_exige(preg_match('/\AUCKK-[A-Z0-9-]+\z/',$code)===1 &&
        $idnumber==='UCKK-V2-QCM-QUIZ-'.$code&&strlen($idnumber)<=100,'Identité Questionnaire invalide : '.$code);
    uckk_qcm_quiz_exige(is_string($titre)&&trim($titre)===$titre&&$titre!==''&&\core_text::strlen($titre)<=255&&
        !str_contains($titre,"\0")&&is_string($intro)&&trim($intro)!==''&&!str_contains($intro,"\0"),
        'Texte éditorial Questionnaire invalide : '.$code);
    if(preg_match('/^UCKK-MEDIATHEQUE-(TC|SOC|ARC)$/D',$code)){
        uckk_qcm_quiz_exige($cid===2&&(int)($quiz['courseid_propose']??0)===2&&$section===0,
            'Hôte de médiathèque incorrect : '.$code);
    }else{
        uckk_qcm_quiz_exige($section===3&&$cid>1&&($quiz['course_shortname']??null)===$code&&
            (string)($course->shortname??'')===$code&&(string)($course->idnumber??'')===$code,
            'Cours ou section incorrect : '.$code);
    }
    uckk_qcm_quiz_exige(is_array($quiz['questions']??null)&&count($quiz['questions'])>0&&
        count(array_unique($quiz['questions']))===count($quiz['questions']),'Liste de questions invalide : '.$code);
    $ctxrow=$DB->get_record('context',['contextlevel'=>CONTEXT_COURSE,'instanceid'=>$cid],'id',MUST_EXIST);
    $ctx=\context_course::instance($cid);
    uckk_qcm_quiz_exige((int)$ctxrow->id===(int)$ctx->id&&has_capability('mod/quiz:addinstance',$ctx),
        'Contexte ou capabilité Questionnaire absent : '.$code);
    $sec=$DB->get_record('course_sections',['course'=>$cid,'section'=>$section],'*',MUST_EXIST);
    return ['code'=>$code,'titre'=>$titre,'idnumber'=>$idnumber,'intro'=>$intro,'courseid'=>$cid,
        'section'=>$section,'sectionid'=>(int)$sec->id];
}
/** Lecture native, indépendante du rattachement ultérieur des questions. */
function uckk_qcm_quiz_observer(array $quiz,object $course):array {
    global $DB;
    $module=uckk_qcm_quiz_api();$ident=uckk_qcm_quiz_identite($quiz,$course);$mark=$ident['idnumber'];
    $base=$ident+['moduleid'=>(int)$module->id,'etat'=>'a_creer','cmid'=>0,'instance'=>0,'contextid'=>0,
        'grade_itemid'=>0,'creation_module'=>false];
    $cms=$DB->get_records('course_modules',['idnumber'=>$mark],'id ASC');
    $natives=$DB->get_records('quiz',['course'=>$ident['courseid'],'name'=>$ident['titre']],'id ASC');
    uckk_qcm_quiz_exige(count($cms)<=1&&count($natives)===count($cms),'Marqueur ou titre en conflit : '.$mark);
    if(!$cms)return $base;
    $cm=reset($cms);$native=reset($natives);$cmid=(int)$cm->id;$qid=(int)$native->id;
    $checks=['course'=>$ident['courseid'],'module'=>(int)$module->id,'section'=>$ident['sectionid'],
        'instance'=>$qid,'visible'=>0,'completion'=>0,'deletioninprogress'=>0];
    foreach($checks as $f=>$v)
        uckk_qcm_quiz_exige(isset($cm->{$f})&&(int)$cm->{$f}===$v,'Champ module '.$f.' différent : '.$mark.' ; lu='.(string)($cm->{$f}??'absent'));
    $sec=$DB->get_record('course_sections',['id'=>$ident['sectionid']],'sequence',MUST_EXIST);
    $seq=array_map('intval',array_filter(explode(',',(string)$sec->sequence),'strlen'));
    uckk_qcm_quiz_exige(count(array_keys($seq,$cmid,true))===1,'Séquence de section différente : '.$mark);
    $strings=['name'=>$ident['titre'],'intro'=>$ident['intro'],'introformat'=>(string)FORMAT_MARKDOWN,
        'preferredbehaviour'=>'immediatefeedback','navmethod'=>'free','password'=>'','subnet'=>''];
    foreach($strings as $f=>$v) {
        if(!property_exists($native,$f)||(string)$native->{$f}!==$v){
            $lu=$f==='intro'?hash('sha256',(string)($native->{$f}??'')):
                (in_array($f,['password','subnet'],true)?'non vide':(string)($native->{$f}??'absent'));
            throw new \RuntimeException('Champ natif '.$f.' différent : '.$mark.' ; lu='.$lu);
        }
    }
    $integer=['timeopen'=>0,'timeclose'=>0,'timelimit'=>0,'attempts'=>0,'questionsperpage'=>1,
        'delay1'=>0,'delay2'=>0,'reviewgeneralfeedback'=>0,'reviewoverallfeedback'=>0,'reviewmarks'=>0];
    foreach(['reviewmaxmarks','completionattemptsexhausted','completionminattempts'] as $f)
        if(property_exists($native,$f))$integer[$f]=0;
    foreach($integer as $f=>$v)
        uckk_qcm_quiz_exige(property_exists($native,$f)&&(int)$native->{$f}===$v,
            'Champ natif '.$f.' différent : '.$mark.' ; lu='.(string)($native->{$f}??'absent'));
    uckk_qcm_quiz_exige((float)$native->grade===0.0,'Note de cours non nulle : '.$mark);
    $attemptmask=(int)\mod_quiz\question\display_options::DURING|
        (int)\mod_quiz\question\display_options::IMMEDIATELY_AFTER|
        (int)\mod_quiz\question\display_options::LATER_WHILE_OPEN|
        (int)\mod_quiz\question\display_options::AFTER_CLOSE;
    uckk_qcm_quiz_exige((int)$native->reviewattempt===$attemptmask,
        'Revue des réponses incohérente : '.$mark.' ; lu='.(string)$native->reviewattempt);
    foreach(['reviewcorrectness','reviewspecificfeedback','reviewrightanswer'] as $f)
        uckk_qcm_quiz_exige((int)$native->{$f}===$attemptmask,
            'Rétroaction immédiate non confirmée : '.$f.' / '.$mark.' ; lu='.(string)($native->{$f}??'absent'));
    $sections=$DB->get_records('quiz_sections',['quizid'=>$qid],'firstslot ASC');
    $s=reset($sections);
    uckk_qcm_quiz_exige(count($sections)===1&&(int)$s->firstslot===1&&(int)$s->shufflequestions===0,
        'Section interne incohérente : '.$mark);
    uckk_qcm_quiz_exige(!$DB->record_exists('quiz_attempts',['quiz'=>$qid])&&
        !$DB->record_exists('quiz_grades',['quiz'=>$qid]),'Tentative ou note préexistante : '.$mark);
    $items=$DB->get_records('grade_items',['courseid'=>$ident['courseid'],'itemtype'=>'mod',
        'itemmodule'=>'quiz','iteminstance'=>$qid],'id ASC');
    uckk_qcm_quiz_exige(count($items)<=1,'Éléments du carnet ambigus : '.$mark);
    $gid=0;
    foreach($items as $g){
        $gid=(int)$g->id;
        uckk_qcm_quiz_exige((int)$g->gradetype===(int)GRADE_TYPE_NONE&&$g->itemnumber!==null&&(int)$g->itemnumber===0&&
            !$DB->record_exists('grade_grades',['itemid'=>$gid]),'Élément du carnet non neutre : '.$mark.' ; type='.(string)$g->gradetype);
    }
    $ctx=$DB->get_record('context',['contextlevel'=>CONTEXT_MODULE,'instanceid'=>$cmid],'id',MUST_EXIST);
    $base['etat']='deja_integre';$base['cmid']=$cmid;$base['instance']=$qid;
    $base['contextid']=(int)$ctx->id;$base['grade_itemid']=$gid;
    return $base;
}
/** Paramètres natifs de formulaire ; note de cours zéro, rétroaction générale absente. */
function uckk_qcm_quiz_info(array $obs):object {
    return (object)[
        'course'=>$obs['courseid'],'module'=>$obs['moduleid'],'modulename'=>'quiz','add'=>'quiz',
        'section'=>$obs['section'],'name'=>$obs['titre'],'intro'=>$obs['intro'],'introformat'=>FORMAT_MARKDOWN,
        'visible'=>0,'visibleoncoursepage'=>0,'showdescription'=>0,'cmidnumber'=>$obs['idnumber'],
        'groupmode'=>0,'groupingid'=>0,'completion'=>0,'completionview'=>0,'completionexpected'=>0,
        'completionusegrade'=>0,'completionpassgrade'=>0,'completionattemptsexhausted'=>0,
        'completionminattempts'=>0,'grade'=>0,'gradepass'=>0,'sumgrades'=>0,
        'timeopen'=>0,'timeclose'=>0,'timelimit'=>0,'overduehandling'=>'autosubmit','graceperiod'=>0,
        'preferredbehaviour'=>'immediatefeedback','canredoquestions'=>0,'attempts'=>0,'attemptonlast'=>0,
        'grademethod'=>1,'decimalpoints'=>2,'questiondecimalpoints'=>-1,
        'questionsperpage'=>1,'navmethod'=>'free','shuffleanswers'=>0,
        'quizpassword'=>'','subnet'=>'','browsersecurity'=>'-','delay1'=>0,'delay2'=>0,
        'showuserpicture'=>0,'showblocks'=>0,'allowofflineattempts'=>0,
        'seb_requiresafeexambrowser'=>0,
        // quiz_process_options compose les masques depuis ces champs du formulaire.
        'attemptduring'=>1,'attemptimmediately'=>1,'attemptopen'=>1,'attemptclosed'=>1,
        'correctnessduring'=>1,'correctnessimmediately'=>1,'correctnessopen'=>1,'correctnessclosed'=>1,
        'specificfeedbackduring'=>1,'specificfeedbackimmediately'=>1,'specificfeedbackopen'=>1,'specificfeedbackclosed'=>1,
        'rightanswerduring'=>1,'rightanswerimmediately'=>1,'rightansweropen'=>1,'rightanswerclosed'=>1,
        'reviewattempt'=>0,'reviewcorrectness'=>0,'reviewmaxmarks'=>0,'reviewmarks'=>0,
        'reviewspecificfeedback'=>0,'reviewgeneralfeedback'=>0,'reviewrightanswer'=>0,'reviewoverallfeedback'=>0,
    ];
}
function uckk_qcm_quiz_assurer(array $quiz,object $course):array {
    global $DB;
    uckk_qcm_quiz_exige($DB->is_transaction_started(),'Création Questionnaire sans transaction externe interdite.');
    $obs=uckk_qcm_quiz_observer($quiz,$course);
    if($obs['cmid'])return $obs;
    $ajout=add_moduleinfo(uckk_qcm_quiz_info($obs),$course);
    $cmid=(int)($ajout->coursemodule??0);
    uckk_qcm_quiz_exige($cmid>0,'Moodle ne renvoie aucun module : '.$obs['idnumber']);
    $recu=uckk_qcm_quiz_observer($quiz,$course);
    uckk_qcm_quiz_exige($recu['etat']==='deja_integre'&&$recu['cmid']===$cmid,'Relecture incohérente : '.$obs['idnumber']);
    $recu['creation_module']=true;$recu['etat']='cree';
    return $recu;
}
