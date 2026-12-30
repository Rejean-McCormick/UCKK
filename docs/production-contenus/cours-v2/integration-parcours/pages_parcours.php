<?php
declare(strict_types=1);
defined('MOODLE_INTERNAL') || die();

// Utilise les mêmes API et contrôles de Page que la matière V2 déjà intégrée.
function parcours_module(object $course, string $marker, string $type): array {
    global $DB;
    $records = array_values($DB->get_records('course_modules', ['idnumber'=>$marker]));
    bq_exige(count($records) === 1, 'Activité source absente ou ambiguë : '.$marker);
    $cm = $records[0];
    $m = $DB->get_record('modules', ['id'=>(int)$cm->module], '*', MUST_EXIST);
    bq_exige((int)$cm->course === (int)$course->id && (string)$m->name === $type &&
        empty($cm->deletioninprogress), 'Activité source différente : '.$marker);
    $instance = $DB->get_record($type, ['id'=>(int)$cm->instance,'course'=>(int)$course->id], '*', MUST_EXIST);
    $section = $DB->get_record('course_sections', ['id'=>(int)$cm->section,'course'=>(int)$course->id], '*', MUST_EXIST);
    bq_exige(in_array((int)$cm->id, uckk_matiere_sequence((string)$section->sequence), true),
        'Activité source hors de sa section : '.$marker);
    return ['cmid'=>(int)$cm->id,'instance'=>(int)$instance->id,'type'=>$type,'titre'=>(string)$instance->name,
        'visible'=>(int)$cm->visible,'section'=>(int)$section->section];
}
function parcours_lien(array $m, ?string $nom = null): string {
    $label = str_replace(['[',']'], ['(',')'], $nom ?? $m['titre']);
    $url = (new \moodle_url('/mod/'.$m['type'].'/view.php', ['id'=>$m['cmid']]))->out(false);
    return '['.$label.']('.$url.')';
}
function parcours_liste(array $liens): string {
    return implode("\n", array_map(static fn($l)=>'- '.$l, $liens))."\n";
}
function parcours_page(string $id,string $titre,string $content):array {
    return ['idnumber'=>$id,'titre'=>$titre,'section'=>0,'contenu'=>$content,
        'format'=>'markdown','usage'=>'apprenant','sha256'=>hash('sha256',$content)];
}
function parcours_observer(object $c, object $module, array $p): array {
    global $DB;
    $sec=$DB->get_record('course_sections',['course'=>(int)$c->id,'section'=>0],'*',MUST_EXIST);
    return uckk_matiere_observer((int)$c->id,(int)$sec->id,(int)$module->id,$p,uckk_matiere_sequence((string)$sec->sequence));
}
function parcours_creer(object $c, object $module, array $p):array {
    global $DB;
    $obs=parcours_observer($c,$module,$p);
    if ($obs['etat']==='deja_integre') return $obs;
    $sec=$DB->get_record('course_sections',['course'=>(int)$c->id,'section'=>0],'*',MUST_EXIST);
    $seq=uckk_matiere_sequence((string)$sec->sequence);
    $info=(object)[
        'course'=>(int)$c->id,'module'=>(int)$module->id,'modulename'=>'page','add'=>'page','section'=>0,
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
    $obs=parcours_observer($c,$module,$p);
    bq_exige($obs['etat']==='deja_integre'&&$obs['cmid']===$cmid,'Relecture de guide différente : '.$p['idnumber']);
    $obs['etat']='cree';
    return $obs;
}
function parcours_contenu(array $t,array $m): string {
    $link=static fn($k,$label=null)=>parcours_lien($m[$k],$label);
    $lesson=static fn($n)=>sprintf('LECON-%02d',$n);
    $desc=array_map(static fn($n)=>$link($lesson($n)),$t['lecons_decouverte']);
    $depth=array_map(static fn($n)=>$link($lesson($n)),$t['lecons_approfondissement']);
    $rest=array_diff(range(1,6),$t['lecons_decouverte'],$t['lecons_approfondissement']);
    $parts=[
        "## Choisir son itinéraire\n\n".$t['diagnostic']."\n\n".
        "Ces itinéraires sont des suggestions de travail, non des prérequis ni des conditions d'accès. ".
        "On peut changer d'itinéraire à tout moment selon ses acquis. Les activités restent soumises aux droits Moodle.",
        "## 1. Découvrir\n\n".$t['decouverte']."\n\n".
        parcours_liste(array_merge([$link('ORIENTATION'),$link('CONCEPTS')],$desc,[$link('QCM','Défi interactif : vérifier sa compréhension')])),
        "## 2. Approfondir\n\n".$t['approfondissement']."\n\n".
        parcours_liste(array_merge($depth,[$link('CAS'),$link('DELIBERATION'),$link('INDEX','Ressources de la médiathèque'),$link('QUIZ','Questionnaire rédactionnel : expliciter son raisonnement')])),
        "## 3. Mettre en pratique\n\n".$t['application']."\n\n".
        parcours_liste([$link('ATELIER'),$link('FORMATIF','Devoir formatif'),$link('TRACES'),$link('LIVRABLE'),
            $link('INTEGRATEUR','Devoir intégrateur'),$link('FINAL','Devoir final')]),
        "## Faire le point\n\n**Trace attendue :** ".$t['preuve']."\n\n".
        "Utiliser cette trace pour décider ce qui mérite une seconde lecture. ".
        "Elle n'est ni une note automatique ni une condition d'achèvement.\n\n".
        parcours_liste(array_merge(array_map(static fn($n)=>$link($lesson($n)),$rest),[$link('REVISION'),$link('ARCHIVE')]))
    ];
    return implode("\n\n",$parts)."\n";
}
function parcours_chantier(array $group,array $guides):array {
    $parts=["## ".$group['titre']."\n\n".$group['intention']."\n\n".
        "Les liens conduisent aux guides de chaque cours. L'ordre proposé permet d'explorer progressivement les thèmes ; ".
        "il n'impose ni inscription, ni prérequis, ni calendrier. Choisir une voie en fonction de la question à résoudre."];
    foreach($group['voies'] as $voie){
        $l=[];
        foreach($voie['codes'] as $code){
            bq_exige(isset($guides[$code]),'Guide de parcours absent : '.$code);
            $g=$guides[$code];
            $l[]=parcours_lien(['cmid'=>$g['cmid'],'type'=>'page','titre'=>$code.' — '.$g['titre']]);
        }
        $parts[]="## ".$voie['titre']."\n\n".$voie['intention']."\n\n".parcours_liste($l);
    }
    $parts[]="## Relier les acquis\n\n".$group['preuve']."\n\n".
        "Conserver les traces dans les activités prévues par les cours, selon les droits en vigueur. Aucun dépôt supplémentaire n'est créé ici.";
    return parcours_page('UCKK-V2-PARCOURS-CHANTIER-'.$group['numero'],'Parcours — '.$group['titre'],implode("\n\n",$parts)."\n");
}
