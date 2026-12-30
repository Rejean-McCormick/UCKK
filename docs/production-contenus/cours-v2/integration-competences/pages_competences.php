<?php
declare(strict_types=1);
defined('MOODLE_INTERNAL') || die();
function comp_page_observer(object $c, object $module, array $p): array {
    global $DB;
    $sec=$DB->get_record('course_sections',['course'=>(int)$c->id,'section'=>7],'*',MUST_EXIST);
    return uckk_matiere_observer((int)$c->id,(int)$sec->id,(int)$module->id,$p,uckk_matiere_sequence((string)$sec->sequence));
}
function comp_page_creer(object $c, object $module, array $p):array {
    global $DB;
    $obs=comp_page_observer($c,$module,$p);
    if ($obs['etat']==='deja_integre') return $obs;
    $sec=$DB->get_record('course_sections',['course'=>(int)$c->id,'section'=>7],'*',MUST_EXIST);
    $seq=uckk_matiere_sequence((string)$sec->sequence);
    $info=(object)[
        'course'=>(int)$c->id,'module'=>(int)$module->id,'modulename'=>'page','add'=>'page','section'=>7,
        'visible'=>0,'visibleoncoursepage'=>0,'showdescription'=>0,'cmidnumber'=>$p['idnumber'],
        'groupmode'=>0,'groupingid'=>0,'name'=>$p['titre'],
        'intro'=>uckk_matiere_intro('apprenant'),'introformat'=>FORMAT_HTML,
        'content'=>$p['contenu'],'contentformat'=>FORMAT_MARKDOWN,
        'page'=>['text'=>$p['contenu'],'format'=>FORMAT_MARKDOWN,'itemid'=>0],
        'display'=>RESOURCELIB_DISPLAY_OPEN,'printheading'=>1,'printintro'=>0,
        'printlastmodified'=>0,'popupwidth'=>800,'popupheight'=>600,'revision'=>1,
        'completion'=>0,'completionview'=>0,'completionexpected'=>0,
        'availabilityconditionsjson'=>'{"op":"&","c":[],"showc":[]}',
    ];
    $result=add_moduleinfo($info,$c);
    $cmid=(int)($result->coursemodule??0);
    $seq[]=$cmid;
    $after=$DB->get_record('course_sections',['id'=>(int)$sec->id],'*',MUST_EXIST);
    bq_exige($cmid>0 && uckk_matiere_sequence((string)$after->sequence)===$seq &&
        uckk_matiere_hash_record($sec,['sequence','timemodified'])===uckk_matiere_hash_record($after,['sequence','timemodified']),
        'Séquence ou section inattendue : '.$p['idnumber']);
    $obs=comp_page_observer($c,$module,$p);
    bq_exige($obs['etat']==='deja_integre'&&$obs['cmid']===$cmid,'Relecture de page de compétences différente : '.$p['idnumber']);
    $obs['etat']='cree';
    return $obs;
}
function comp_page_contenu(array $cours,array $links):array {
    $parts=[
        "## Compétences et preuves attendues\n\n".
        "Ce document relie les trois compétences de ce cours aux activités existantes. ".
        "Les critères sont des repères pour l'autoévaluation et la lecture des preuves, non un barème de notes. ".
        "Aucune compétence n'est attribuée par la soumission d'un devoir ou la lecture d'une page. ".
        "La reconnaissance des acquis exige un jugement explicite par une personne autorisée.\n\n".
        parcours_lien($links['GUIDE'],'Revenir au parcours à la carte'),
    ];
    $noms=['FORMATIF'=>'Démarche formative','INTEGRATEUR'=>'Mise en relation et application','FINAL'=>'Mobilisation et justification'];
    foreach($cours['competences'] as $c){
        $key=$c['devoir'];
        $parts[]="## ".$noms[$key]." — ".$c['titre']."\n\n".
            "**Code :** ".$c['idnumber']."\n\n".$c['description']."\n\n".
            "**Preuve attendue :** ".$c['preuve']."\n\n".
            "**Critères d'observation :**\n\n".parcours_liste($c['criteres'])."\n".
            "**Activité correspondante :** ".parcours_lien($links[$key])."\n";
    }
    $parts[]="## Lire les preuves sans confondre évaluation et attribution\n\n".
        "- **À consolider :** la preuve ne permet pas encore de justifier les critères, ou des éléments décisifs manquent.\n".
        "- **En développement :** certains critères sont documentés, mais des lacunes ou limites restent à traiter.\n".
        "- **Maîtrise démontrée :** les critères pertinents sont étayés par des traces explicites et la démarche est justifiée.\n\n".
        "Ces trois niveaux ne constituent ni une équivalence chiffrée ni une attestation automatique. ".
        "Une preuve non remise n'autorise pas à conclure sur les capacités d'une personne.";
    $content=implode("\n\n",$parts)."\n";
    return ['idnumber'=>'UCKK-V2-COMP-PAGE-'.$cours['code'],'titre'=>'Compétences et preuves','section'=>7,
        'contenu'=>$content,'format'=>'markdown','usage'=>'apprenant','sha256'=>hash('sha256',$content)];
}
