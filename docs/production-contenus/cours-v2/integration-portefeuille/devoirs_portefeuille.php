<?php
declare(strict_types=1);
defined('MOODLE_INTERNAL') || die();

// Devoirs de synthèse non notés. L'adaptateur Devoir natif déjà éprouvé
// définit les options de soumission et les contrôles de relecture.
function port_action(string $id,string $title,string $desc):array {
    return ['idnumber'=>$id,'titre'=>$title,'section'=>7,'description'=>$desc,
        'sha256_description'=>hash('sha256',$desc),'note_maximale'=>0,'format'=>'markdown'];
}
function port_observer(object $course,array $api,array $a):array {
    global $DB;
    $sec=$DB->get_record('course_sections',['course'=>(int)$course->id,'section'=>7],'*',MUST_EXIST);
    return uckk_devoirs_observer((int)$course->id,(int)$sec->id,(int)$api['module']->id,$a,
        uckk_matiere_sequence((string)$sec->sequence),$api['plugins'],$api['fichiers']);
}
function port_creer(object $course,array $api,array $a):array {
    global $DB;
    $course=$DB->get_record('course',['id'=>(int)$course->id],'*',MUST_EXIST);
    $obs=port_observer($course,$api,$a);
    if($obs['etat']==='deja_integre')return $obs;
    $sec=$DB->get_record('course_sections',['course'=>(int)$course->id,'section'=>7],'*',MUST_EXIST);
    $seq=uckk_matiere_sequence((string)$sec->sequence);
    $new=add_moduleinfo(uckk_devoirs_info($a,(int)$course->id,(int)$api['module']->id,$api['plugins'],$api['fichiers']),$course);
    $cmid=(int)($new->coursemodule??0);
    $seq[]=$cmid;
    $after=$DB->get_record('course_sections',['id'=>(int)$sec->id],'*',MUST_EXIST);
    bq_exige($cmid>0&&uckk_matiere_sequence((string)$after->sequence)===$seq&&
        uckk_matiere_hash_record($sec,['sequence','timemodified'])===uckk_matiere_hash_record($after,['sequence','timemodified']),
        'Placement natif différent : '.$a['idnumber']);
    $o=port_observer($course,$api,$a);
    bq_exige($o['etat']==='deja_integre'&&$o['cmid']===$cmid,'Relecture native du portefeuille différente : '.$a['idnumber']);
    $o['etat']='cree';return $o;
}
function port_contenu(array $entry,array $c,array $links):string {
    $title=static fn($k)=>parcours_lien($links[$k]);
    $rows=[];
    foreach($c['competences'] as $comp){
        $rows[]='- **'.$comp['idnumber'].' — '.$comp['titre'].'** : '.$comp['preuve'].' — '.$title($comp['devoir']);
    }
    $parts=[
        "## Portefeuille de réalisations du cours\n\n".
        "Ce dépôt est un espace de synthèse, non un quatrième projet à produire. Sélectionnez des traces déjà constituées dans les activités du cours, ".
        "commentez-les et expliquez comment votre démarche a évolué. Aucun résultat ni compétence n'est attribué automatiquement. ".
        "Les références suffisent lorsque les productions sont déjà déposées dans Moodle ; joindre un extrait seulement si c'est nécessaire et autorisé.",
        "## Question de recul\n\n".$entry['question_reflexive'],
        "## 1. Choisir des traces significatives\n\n".$entry['trace_synthese']."\n\n".
        "Choisir une à trois preuves disponibles, sans multiplier les copies. Une preuve non encore constituée peut être signalée comme telle. ".
        "Les trois compétences ci-dessous servent à situer les traces ; il n'est pas nécessaire de remplir toutes les cases pour commencer.\n\n".
        implode("\n",$rows)."\n\n".$title('COMPETENCES')." · ".$title('GUIDE'),
        "## 2. Montrer l'évolution de la démarche\n\n".$entry['comparaison'],
        "## 3. Expliciter une limite\n\n".$entry['limite']."\n\n".
        "Ne pas confondre une compétence non encore documentée et une incapacité. Écarter les informations identifiantes ou confidentielles, ".
        "les données d'autres apprenants et les fichiers dont la diffusion n'est pas autorisée. Un extrait anonymisé ou un cas fictif suffit.",
        "## 4. Prévoir une réutilisation\n\n".$entry['reinvestissement'],
        "## Format du dépôt\n\n".
        "Pour chaque preuve choisie, préciser :\n\n".
        "- titre et référence de l'activité source ;\n- date ou version, si connue ;\n".
        "- compétence concernée et critère que la trace permet de discuter ;\n".
        "- contribution personnelle et modification apportée ;\n".
        "- limite ou question encore ouverte ;\n- statut de la donnée : partage autorisé, extrait anonymisé ou simple référence.\n\n".
        "Terminer par une courte action de progression. Le dépôt accepte une synthèse textuelle et, si utile, des fichiers. ".
        "Il ne requiert aucune donnée personnelle supplémentaire. La rétroaction est qualitative ; aucune note numérique, échéance ou condition d'achèvement n'est imposée.",
    ];
    return implode("\n\n",$parts)."\n";
}
function port_transversal(array $groups,array $ports):array {
    $parts=[
        "## Portefeuille transversal UCKK\n\n".
        "Ce dépôt relie les expériences et apprentissages de différents cours. Il ne remplace ni les devoirs, ni les preuves locales, ni la décision humaine de reconnaissance des acquis. ".
        "Il ne constitue pas une attestation officielle. Commencer avec une trace si nécessaire, puis sélectionner jusqu'à cinq réalisations significatives, idéalement provenant de plusieurs cours.",
        "## Construire une carte des réalisations\n\n".
        "- Pour chaque réalisation : indiquer le cours, le titre du portefeuille local, la référence de la preuve, sa version si connue, le rôle personnel et un critère observable.\n".
        "- Relier deux réalisations qui abordent un même problème sous des angles différents. Nommer ce qui est transférable et ce qui dépend du contexte.\n".
        "- Signaler une preuve manquante ou une difficulté, sans inventer une réalisation.\n".
        "- Formuler une prochaine action concrète et un moyen de vérifier sa progression.",
        "Les liens suivants conduisent aux espaces de dépôt de chaque cours. Ils n'ouvrent aucun droit ni inscription ; ils servent seulement à se repérer.",
    ];
    foreach($groups as $g){
        $parts[]="## ".$g['numero']." — ".$g['titre'];
        foreach($g['voies'] as $v){
            $items=[];
            foreach($v['codes'] as $code){
                bq_exige(isset($ports[$code]),'Portefeuille local absent : '.$code);
                $items[]=parcours_lien(['type'=>'assign','cmid'=>$ports[$code]['cmid'],'titre'=>$code.' — '.$ports[$code]['titre']]);
            }
            $parts[]="### ".$v['titre']."\n\n".parcours_liste($items);
        }
    }
    $parts[]="## Confidentialité et révision\n\n".
        "Ne pas joindre de données privées concernant des tiers, de documents confidentiels ou de contenus non autorisés. ".
        "Préférer la référence à une production existante à sa duplication. Conserver une version personnelle modifiable et une courte note expliquant les révisions. ".
        "Les activités sont individuelles ; les réalisations collectives peuvent être référencées en explicitant sa contribution.";
    return port_action('UCKK-V2-PORT-TRANSVERSAL','Portefeuille transversal — réalisations UCKK',implode("\n\n",$parts)."\n");
}
