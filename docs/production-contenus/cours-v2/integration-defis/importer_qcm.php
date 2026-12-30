<?php
/** Catégorie réutilisable et import natif des questions interactives à réponse unique. */
defined('MOODLE_INTERNAL') || die();
function uqcm_exige(bool $ok,string $message):void {if(!$ok)throw new RuntimeException($message);}
function uqcm_texte(string $s):string {return trim(str_replace(["\r\n","\r"],"\n",$s));}
function uqcm_categorie(array $lot,array $bn,bool $creer):?object {
    global $DB;
    $ctx=(int)$bn['contextid'];$parent=(int)$bn['categoryid'];
    $mark='UCKK-V2-QCM-CAT-'.$lot['code'];$name='Défis interactifs';
    uqcm_exige($ctx>0&&$parent>0,'Contexte de banque non reconnu : '.$lot['code']);
    $p=$DB->get_record('question_categories',['id'=>$parent,'contextid'=>$ctx],'*',MUST_EXIST);
    uqcm_exige((int)$p->parent>0,'Catégorie de banque non reconnue.');
    $context=context::instance_by_id($ctx,MUST_EXIST);
    require_capability('moodle/question:managecategory',$context);
    $rows=$DB->get_records('question_categories',['contextid'=>$ctx,'idnumber'=>$mark]);
    uqcm_exige(count($rows)<=1,'Catégorie interactive dupliquée : '.$lot['code']);
    if (!$rows && $creer) {
        uqcm_exige($DB->is_transaction_started(),'Création de catégorie hors transaction.');
        $m=new \core_question\category_manager();
        $id=$m->add_category($parent.','.$ctx,$name,'Questions à choix unique avec correction immédiate.',(string)FORMAT_MARKDOWN,$mark);
        $rows=$DB->get_records('question_categories',['contextid'=>$ctx,'idnumber'=>$mark]);
        uqcm_exige(count($rows)===1,'Catégorie interactive non créée : '.$lot['code']);
    }
    if (!$rows) return null;
    $cat=reset($rows);
    uqcm_exige((int)$cat->parent===$parent&&(string)$cat->name===$name,'Catégorie interactive incompatible : '.$lot['code']);
    return $cat;
}
function uqcm_xml(array $lot,string $path):void {
    uqcm_exige(is_readable($path)&&hash_file('sha256',$path)===$lot['sha256_xml'],'XML QCM incorrect : '.$lot['code']);
    $raw=file_get_contents($path);
    uqcm_exige(is_string($raw)&&!preg_match('/<!\s*(DOCTYPE|ENTITY)\b/i',$raw),'XML QCM non autorisé.');
    $old=libxml_use_internal_errors(true);
    try {
        $xml=simplexml_load_string($raw,'SimpleXMLElement',LIBXML_NONET|LIBXML_NOCDATA);
        uqcm_exige($xml!==false&&$xml->getName()==='quiz'&&!$xml->xpath('//file'),'XML QCM inattendu.');
        $items=array_values(iterator_to_array($xml->children(),false));
        uqcm_exige(count($items)===count($lot['questions']),'Nombre de QCM XML différent.');
        foreach ($lot['questions'] as $i=>$q) {
            $x=$items[$i];
            uqcm_exige($x->getName()==='question'&&(string)$x['type']==='multichoice'&&
                (string)$x->idnumber===$q['idnumber']&&(string)$x->name->text===$q['titre']&&
                uqcm_texte((string)$x->questiontext->text)===uqcm_texte($q['enonce'])&&
                (string)$x->questiontext['format']==='markdown'&&(string)$x->single==='true'&&
                (string)$x->shuffleanswers==='true'&&(float)$x->defaultgrade===1.0&&
                (float)$x->penalty===0.0&&count($x->answer)===3,'Question XML différente : '.$q['idnumber']);
            foreach ($q['choix'] as $j=>$a) {
                $v=$x->answer[$j];
                uqcm_exige((float)$v['fraction']===($a['correct']?100.0:0.0)&&
                    (string)$v['format']==='markdown'&&(string)$v->feedback['format']==='markdown'&&
                    uqcm_texte((string)$v->text)===uqcm_texte($a['texte'])&&
                    uqcm_texte((string)$v->feedback->text)===uqcm_texte($a['retroaction']),
                    'Choix XML différent : '.$q['idnumber'].' / '.($j+1));
            }
        }
    } finally {libxml_clear_errors();libxml_use_internal_errors($old);}
}
function uqcm_observer(array $lot,?object $cat):array {
    global $DB;
    $r=['etat'=>'a_creer','categoryid'=>$cat?(int)$cat->id:0,'nombre_questions'=>0,'nombre_crees'=>0,'questions'=>[]];
    if (!$cat)return $r;
    $byid=[];foreach($lot['questions'] as $q)$byid[$q['idnumber']]=$q;
    $entries=$DB->get_records('question_bank_entries',['questioncategoryid'=>(int)$cat->id]);
    if (!$entries)return $r;
    uqcm_exige(count($entries)===count($byid),'Catégorie interactive partielle ou différente : '.$lot['code']);
    foreach ($entries as $e) {
        $id=(string)$e->idnumber;
        uqcm_exige(isset($byid[$id])&&!isset($r['questions'][$id]),'Question interactive non reconnue : '.$id);
        $q=$byid[$id];
        $vs=$DB->get_records('question_versions',['questionbankentryid'=>(int)$e->id]);
        uqcm_exige(count($vs)===1,'Versions inattendues : '.$id);
        $v=reset($vs);
        uqcm_exige((int)$v->version===1&&(string)$v->status==='ready','Version non prête : '.$id);
        $n=$DB->get_record('question',['id'=>(int)$v->questionid],'*',MUST_EXIST);
        $o=$DB->get_record('qtype_multichoice_options',['questionid'=>(int)$n->id],'*',MUST_EXIST);
        $checks=[
            'type'=>$n->qtype==='multichoice','parent'=>(int)$n->parent===0,'point'=>(float)$n->defaultmark===1.0,
            'penalite'=>(float)$n->penalty===0.0,'titre'=>(string)$n->name===trim(clean_param($q['titre'],PARAM_TEXT)),
            'format_enonce'=>(int)$n->questiontextformat===(int)FORMAT_MARKDOWN,
            'enonce'=>uqcm_texte((string)$n->questiontext)===uqcm_texte($q['enonce']),
            'retroaction_generale'=>uqcm_texte((string)$n->generalfeedback)==='',
            'reponse_unique'=>(int)$o->single===1,'melange'=>(int)$o->shuffleanswers===1,
            'numerotation'=>(string)$o->answernumbering==='abc'];
        foreach($checks as $k=>$ok)uqcm_exige($ok,'QCM différent : '.$id.' / '.$k);
        $choices=array_values($DB->get_records('question_answers',['question'=>(int)$n->id],'id ASC'));
        uqcm_exige(count($choices)===3,'Nombre de choix différent : '.$id);
        $aids=[];
        foreach($q['choix'] as $i=>$a) {
            $x=$choices[$i];
            $checks=[
                'fraction'=>(float)$x->fraction===($a['correct']?1.0:0.0),
                'format_choix'=>(int)$x->answerformat===(int)FORMAT_MARKDOWN,
                'format_retroaction'=>(int)$x->feedbackformat===(int)FORMAT_MARKDOWN,
                'texte_choix'=>uqcm_texte((string)$x->answer)===uqcm_texte($a['texte']),
                'retroaction'=>uqcm_texte((string)$x->feedback)===uqcm_texte($a['retroaction'])];
            foreach($checks as $k=>$ok)uqcm_exige($ok,'QCM différent : '.$id.' / choix '.($i+1).' / '.$k);
            $aids[]=(int)$x->id;
        }
        $r['questions'][$id]=['questionid'=>(int)$n->id,'entryid'=>(int)$e->id,'versionid'=>(int)$v->id,
            'optionid'=>(int)$o->id,'answerids'=>$aids,'sha256'=>$q['sha256']];
    }
    ksort($r['questions']);$r['etat']='deja_integre';$r['nombre_questions']=count($r['questions']);return $r;
}
function uqcm_importer(array $lot,object $cat,string $path,object $course):array {
    global $DB,$CFG;
    uqcm_xml($lot,$path);
    $prior=uqcm_observer($lot,$cat);
    if($prior['etat']==='deja_integre')return $prior;
    uqcm_exige($DB->is_transaction_started(),'Import QCM hors transaction.');
    $ctx=context::instance_by_id((int)$cat->contextid,MUST_EXIST);
    require_capability('moodle/question:add',$ctx);
    require_once($CFG->libdir.'/questionlib.php');
    require_once($CFG->dirroot.'/question/format.php');
    require_once($CFG->dirroot.'/question/format/xml/format.php');
    $f=new qformat_xml();
    $f->setContexts([$ctx]);$f->setCategory($cat);$f->setCourse($course);
    $f->setFilename($path);$f->setRealfilename(basename($path));$f->setMatchgrades('error');
    $f->setCatfromfile(0);$f->setContextfromfile(0);$f->setStoponerror(1);$f->set_display_progress(false);
    $level=ob_get_level();ob_start();
    try {
        uqcm_exige($f->importpreprocess()&&$f->importprocess()&&$f->importpostprocess()&&
            (int)$f->importerrors===0&&count($f->questionids)===count($lot['questions']),'Import XML QCM incomplet : '.$lot['code']);
    } finally {while(ob_get_level()>$level)ob_end_clean();}
    $after=uqcm_observer($lot,$cat);
    uqcm_exige($after['etat']==='deja_integre','QCM non vérifiés après import : '.$lot['code']);
    $ids=array_map('intval',$f->questionids);$observed=array_column($after['questions'],'questionid');sort($ids);sort($observed);
    uqcm_exige($ids===$observed,'Identifiants QCM importés divergents.');
    $evt=\core\event\questions_imported::create(['contextid'=>(int)$ctx->id,'other'=>['format'=>'xml','categoryid'=>(int)$cat->id]]);
    $evt->trigger();
    $after['etat']='cree';$after['nombre_crees']=$after['nombre_questions'];return $after;
}
