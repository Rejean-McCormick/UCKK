<?php
declare(strict_types=1);
defined('MOODLE_INTERNAL') || die();
function sim_page_observer(object $c, object $module, array $p): array {
    global $DB;
    $sec=$DB->get_record('course_sections',['course'=>(int)$c->id,'section'=>$p['section']],'*',MUST_EXIST);
    return uckk_matiere_observer((int)$c->id,(int)$sec->id,(int)$module->id,$p,uckk_matiere_sequence((string)$sec->sequence));
}
function sim_page_creer(object $c, object $module, array $p):array {
    global $DB;
    $c=$DB->get_record('course',['id'=>(int)$c->id],'*',MUST_EXIST);
    $obs=sim_page_observer($c,$module,$p);
    if ($obs['etat']==='deja_integre') return $obs;
    $sec=$DB->get_record('course_sections',['course'=>(int)$c->id,'section'=>$p['section']],'*',MUST_EXIST);
    $seq=uckk_matiere_sequence((string)$sec->sequence);
    $info=(object)[
        'course'=>(int)$c->id,'module'=>(int)$module->id,'modulename'=>'page','add'=>'page','section'=>$p['section'],
        'visible'=>0,'visibleoncoursepage'=>0,'showdescription'=>0,'cmidnumber'=>$p['idnumber'],
        'groupmode'=>0,'groupingid'=>0,'name'=>$p['titre'],
        'intro'=>uckk_matiere_intro($p['usage']),'introformat'=>FORMAT_HTML,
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
    $obs=sim_page_observer($c,$module,$p);
    bq_exige($obs['etat']==='deja_integre'&&$obs['cmid']===$cmid,'Relecture de page de simulation différente : '.$p['idnumber']);
    $obs['etat']='cree';
    return $obs;
}
function sim_assign_observer(object $course,array $api,array $a):array {
    global $DB;
    $sec=$DB->get_record('course_sections',['course'=>(int)$course->id,'section'=>$a['section']],'*',MUST_EXIST);
    return uckk_devoirs_observer((int)$course->id,(int)$sec->id,(int)$api['module']->id,$a,
        uckk_matiere_sequence((string)$sec->sequence),$api['plugins'],$api['fichiers']);
}
function sim_assign_creer(object $course,array $api,array $a):array {
    global $DB;
    $course=$DB->get_record('course',['id'=>(int)$course->id],'*',MUST_EXIST);
    $obs=sim_assign_observer($course,$api,$a);
    if($obs['etat']==='deja_integre')return $obs;
    $sec=$DB->get_record('course_sections',['course'=>(int)$course->id,'section'=>$a['section']],'*',MUST_EXIST);
    $seq=uckk_matiere_sequence((string)$sec->sequence);
    $new=add_moduleinfo(uckk_devoirs_info($a,(int)$course->id,(int)$api['module']->id,$api['plugins'],$api['fichiers']),$course);
    $cmid=(int)($new->coursemodule??0);
    $seq[]=$cmid;
    $after=$DB->get_record('course_sections',['id'=>(int)$sec->id],'*',MUST_EXIST);
    bq_exige($cmid>0&&uckk_matiere_sequence((string)$after->sequence)===$seq&&
        uckk_matiere_hash_record($sec,['sequence','timemodified'])===uckk_matiere_hash_record($after,['sequence','timemodified']),
        'Placement natif différent : '.$a['idnumber']);
    $o=sim_assign_observer($course,$api,$a);
    bq_exige($o['etat']==='deja_integre'&&$o['cmid']===$cmid,'Relecture native du devoir de simulation différente : '.$a['idnumber']);
    $o['etat']='cree';return $o;
}
function sim_page(string $id,string $title,int $section,string $content,string $usage='apprenant'):array {
    return ['idnumber'=>$id,'titre'=>$title,'section'=>$section,'contenu'=>$content,'usage'=>$usage,
        'format'=>'markdown','sha256'=>hash('sha256',$content)];
}
function sim_assign(string $id,string $title,int $section,string $content):array {
    return ['idnumber'=>$id,'titre'=>$title,'section'=>$section,'description'=>$content,
        'sha256_description'=>hash('sha256',$content),'note_maximale'=>0,'format'=>'markdown'];
}
function sim_pages(array $case,array $sources):array {
    $n=$case['numero'];$prefix='UCKK-V2-SIM-'.$n.'-';
    $links=[];
    foreach($case['cours'] as $code){
        $x=$sources[$code];
        $links[]='- **'.$code.' — '.$x['titre'].'** : '.parcours_lien($x['guide'],'parcours').
            ' · '.parcours_lien($x['competences'],'compétences et preuves').' · '.parcours_lien($x['portefeuille'],'portefeuille');
    }
    $notice="**Simulation pédagogique fictive.** Le territoire, les organismes, les données et les événements ci-dessous sont inventés. ".
        "Les décisions sont à analyser sur papier ; aucune action ou modification d'un système réel n'est attendue.\n\n";
    $mission=$notice.$case['mission']."\n\n## Ressources pédagogiques à mobiliser\n\n".
        "Choisir les cours utiles à votre argumentation ; leur présence dans cette liste ne signifie ni inscription obligatoire ni prérequis.\n\n".
        implode("\n",$links)."\n";
    return [
        'MISSION'=>sim_page($prefix.'MISSION','Simulation '.$n.' — mission',3,$mission),
        'PIECES'=>sim_page($prefix.'PIECES','Simulation '.$n.' — dossier de pièces',3,$notice.$case['pieces']."\n"),
        'EVOLUTION'=>sim_page($prefix.'EVOLUTION','Simulation '.$n.' — évolution de la situation',5,$notice.$case['evolution']."\n"),
        'PERSONNEL'=>sim_page($prefix.'PERSONNEL','Simulation '.$n.' — guide du personnel',7,
            "Document réservé au personnel pédagogique. Ne pas communiquer comme solution obligatoire.\n\n".$notice.$case['personnel']."\n",'personnel'),
    ];
}
function sim_assign_case(array $case,array $pages):array {
    $n=$case['numero'];$links=[];
    foreach(['MISSION','PIECES','EVOLUTION'] as $k)
        $links[]=parcours_lien(['type'=>'page','cmid'=>$pages[$k]['cmid'],'titre'=>$pages[$k]['titre']]);
    $content="## Dossier intégrateur — ".$case['titre']."\n\n".
        "Cette activité repose sur une situation fictive ; n'utiliser aucune donnée confidentielle ni intervenir sur un système réel. ".
        "Consulter les trois documents dans l'ordre, puis revenir sur votre décision à la lumière des évolutions.\n\n".
        parcours_liste($links)."\n".$case['devoir']."\n\n".
        "Le dépôt est individuel, en texte ou en fichier ; en cas de travail collectif, expliciter sa contribution. La rétroaction est qualitative, sans note numérique, ".
        "sans échéance et sans attribution de compétence automatique. Les productions déjà déposées peuvent être référencées au lieu d'être recopiées.\n";
    return sim_assign('UCKK-V2-SIM-'.$n.'-DOSSIER','Simulation '.$n.' — dossier intégrateur',6,$content);
}
function sim_transversal(array $cases,array $dossiers,array $port):array {
    $links=[];
    foreach($cases as $c){
        $id=$c['numero'];
        $links[]=parcours_lien(['type'=>'assign','cmid'=>$dossiers[$id]['cmid'],'titre'=>$id.' — '.$c['titre']]);
    }
    $content="## Synthèse transversale des Trois-Lisières\n\n".
        "Les trois simulations sont des versions indépendantes d'un même territoire fictif. ".
        "Ne pas fusionner leurs chiffres ou leurs événements comme s'ils provenaient d'une source unique. ".
        "L'objectif est de comparer les démarches, pas de reconstruire une situation réelle.\n\n".
        parcours_liste($links)."\n".
        "## Production attendue\n\n".
        "1. Choisir trois traces, idéalement une par chantier : une qualification d'information, un arbitrage social ou économique, et un choix d'architecture. ".
        "Si une trace manque, préciser ce qu'il faudrait recueillir plutôt que d'inventer une réalisation.\n".
        "2. Pour chaque trace, indiquer la pièce ou la version qui la soutient, une hypothèse, une limite et une décision révisable.\n".
        "3. Construire une matrice d'interface : quel constat social devient une exigence du système, quel choix d'architecture modifie les possibilités d'action, ".
        "et quelle preuve permettrait de réexaminer la décision collective ?\n".
        "4. Proposer une mesure de suivi fictive avec responsable, source, condition de révision et règle de protection des données. ".
        "Ne pas traiter les personnes comme de simples données ni l'outil comme une autorité finale.\n\n".
        "## Réflexion\n\n".
        "Identifier une tension qui ne peut pas être résolue uniquement par la technique, une décision dépendant d'un choix de valeurs et un moyen de rendre le désaccord intelligible. ".
        "Les choix divergents sont recevables s'ils sont étayés. Le dépôt reste qualitatif, sans note ni reconnaissance automatique.\n\n".
        "Conserver une référence à cette synthèse dans ".parcours_lien($port,'le portefeuille transversal UCKK').", sans en dupliquer tous les fichiers.\n";
    return sim_assign('UCKK-V2-SIM-TRANSVERSAL','Simulations — synthèse transversale',7,$content);
}
