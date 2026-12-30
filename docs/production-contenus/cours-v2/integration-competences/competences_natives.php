<?php
declare(strict_types=1);
defined('MOODLE_INTERNAL') || die();

// API native des compétences. Aucune liaison de cours ou activité n'est écrite :
// Moodle interdit d'ajouter à un cours une compétence d'un cadre masqué.
// Le cadre reste masqué, y compris pendant sa création.
// Les règles d'acquisition sont désactivées, les nœuds héritent de l'échelle.
function comp_exige(bool $ok, string $message): void {
    if (!$ok) { throw new \RuntimeException($message); }
}
function comp_scale_description(): string {
    return '<p>Échelle UCKK dédiée à la reconnaissance des acquis. Seule la maîtrise démontrée est considérée comme acquise. Cette échelle ne modifie ni les notes ni les conditions d’achèvement des activités.</p>';
}
function comp_description(string $html): string {
    // Normalisation effectuée avant écriture et lors de la relecture,
    // selon le type PARAM_CLEANHTML des objets persistants natifs.
    return clean_param($html, PARAM_CLEANHTML);
}
function comp_title(string $txt): string {
    return clean_param($txt, PARAM_TEXT);
}
function comp_scale_configuration(int $scaleid, array $values): string {
    $data = [['scaleid'=>$scaleid]];
    foreach (array_values($values) as $i=>$value) {
        $data[] = ['name'=>$value, 'id'=>$i+1, 'scaledefault'=>(int)($i===0), 'proficient'=>(int)($i===2)];
    }
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}
function comp_taxonomies(): string {
    return 'domain,competency,competency,competency';
}
function comp_validate(array $cadre, array $nodes): void {
    global $CFG;
    require_once($CFG->libdir.'/gradelib.php');
    comp_exige(class_exists('\core_competency\api')
        && method_exists('\core_competency\api', 'create_framework')
        && method_exists('\core_competency\api', 'create_competency')
        && class_exists('grade_scale') && method_exists('grade_scale','insert'),
        'API native des référentiels indisponible.');
    comp_exige(\core_competency\api::is_enabled(), 'Compétences Moodle désactivées ; aucun réglage global ne sera modifié.');
    $ctx = \context_system::instance();
    require_capability('moodle/competency:competencymanage', $ctx);
    require_capability('moodle/course:managescales', $ctx);
    foreach (['idnumber','shortname','description','scale_name','scale_values'] as $key) {
        comp_exige(array_key_exists($key,$cadre),'Clé du cadre manquante : '.$key);
    }
    comp_exige(is_string($cadre['idnumber']) && preg_match('/^[A-Za-z0-9_-]{1,100}$/D',$cadre['idnumber'])===1
        && is_string($cadre['shortname']) && trim($cadre['shortname'])!=='' && \core_text::strlen($cadre['shortname'])<=100
        && is_string($cadre['description']) && trim($cadre['description'])!==''
        && is_string($cadre['scale_name']) && trim($cadre['scale_name'])!=='' && \core_text::strlen($cadre['scale_name'])<=255
        && $cadre['scale_values']===['À consolider','En développement','Maîtrise démontrée'],
        'Cadre ou échelle éditoriale invalide.');
    $kinds=['chantier'=>0,'voie'=>0,'cours'=>0,'competence'=>0];
    $parentkind=['voie'=>'chantier','cours'=>'voie','competence'=>'cours'];
    $seen=[];
    foreach ($nodes as $node) {
        foreach (['idnumber','shortname','description','kind','parent'] as $key) {
            comp_exige(array_key_exists($key,$node),'Clé de nœud manquante : '.$key);
        }
        $id=$node['idnumber'];
        $kind=$node['kind'];
        $parent=$node['parent'];
        comp_exige(is_string($id) && preg_match('/^[A-Za-z0-9_-]{1,100}$/D',$id)===1 && !isset($seen[$id])
            && is_string($node['shortname']) && trim($node['shortname'])!=='' && \core_text::strlen($node['shortname'])<=100
            && is_string($node['description']) && trim($node['description'])!==''
            && isset($kinds[$kind]), 'Nœud invalide ou dupliqué : '.(string)$id);
        if ($kind==='chantier') {
            comp_exige($parent===null, 'Racine invalide : '.$id);
        } else {
            comp_exige(is_string($parent) && ($seen[$parent]??null)===$parentkind[$kind],
                'Parent absent, hors ordre ou incompatible : '.$id);
        }
        $kinds[$kind]++;
        $seen[$id]=$kind;
    }
    comp_exige($kinds===['chantier'=>3,'voie'=>7,'cours'=>71,'competence'=>213], 'Hiérarchie éditoriale incomplète.');
}
function comp_assert_scale(object $row,array $cadre): void {
    comp_exige((int)$row->courseid===0 && (string)$row->name===$cadre['scale_name']
        && (string)$row->scale===implode(',', $cadre['scale_values'])
        && comp_description((string)$row->description)===comp_description(comp_scale_description())
        && (int)$row->descriptionformat===(int)FORMAT_HTML,
        'Le nom de l’échelle dédiée est occupé par une échelle différente.');
}
function comp_config_matches(string $config,int $scaleid,array $values): bool {
    $actual=json_decode($config,true,512,JSON_THROW_ON_ERROR);
    if (!is_array($actual) || count($actual)!==4 || (int)($actual[0]['scaleid']??0)!==$scaleid) return false;
    foreach ($values as $i=>$value) {
        $item=$actual[$i+1]??[];
        if ((string)($item['name']??'')!==$value || (int)($item['id']??0)!==$i+1
            || !in_array($item['scaledefault']??null,[0,1,'0','1',false,true],true)
            || !in_array($item['proficient']??null,[0,1,'0','1',false,true],true)
            || (int)$item['scaledefault']!==(int)($i===0)
            || (int)$item['proficient']!==(int)($i===2)) return false;
    }
    return true;
}
function comp_assert_framework(object $row,array $cadre,int $scaleid): void {
    comp_exige((int)$row->contextid===(int)\context_system::instance()->id
        && (string)$row->shortname===comp_title($cadre['shortname'])
        && (string)$row->idnumber===$cadre['idnumber']
        && comp_description((string)$row->description)===comp_description($cadre['description'])
        && (int)$row->descriptionformat===(int)FORMAT_HTML
        && (int)$row->visible===0 && (int)$row->scaleid===$scaleid
        && (string)$row->taxonomies===comp_taxonomies()
        && comp_config_matches((string)$row->scaleconfiguration,$scaleid,$cadre['scale_values']),
        'Le cadre existe mais sa définition, son échelle ou son état masqué diffère.');
}
function comp_assert_node(object $row,array $node,int $fid,int $parentid): void {
    comp_exige((int)$row->competencyframeworkid===$fid
        && (int)$row->parentid===$parentid
        && (string)$row->idnumber===$node['idnumber']
        && (string)$row->shortname===comp_title($node['shortname'])
        && comp_description((string)$row->description)===comp_description($node['description'])
        && (int)$row->descriptionformat===(int)FORMAT_HTML
        && (int)$row->ruleoutcome===(int)\core_competency\competency::OUTCOME_NONE
        && $row->ruletype===null && $row->ruleconfig===null
        && $row->scaleid===null && $row->scaleconfiguration===null,
        'Nœud existant différent, règle ou échelle propre non autorisée : '.$node['idnumber']);
}
/**
 * Lecture seule. Les nœuds existants doivent constituer exactement la hiérarchie voulue,
 * car create_competency met aussi à jour le parent. Aucun parent existant ne sera modifié.
 */
function comp_plan(array $cadre,array $nodes): array {
    global $DB;
    comp_validate($cadre,$nodes);
    $scales=array_values($DB->get_records('scale',['name'=>$cadre['scale_name']]));
    comp_exige(count($scales)<=1, 'Nom d’échelle ambigu : '.$cadre['scale_name']);
    $sid=0;
    if ($scales) {
        comp_assert_scale($scales[0],$cadre);
        $sid=(int)$scales[0]->id;
    }
    $frameworks=array_values($DB->get_records('competency_framework',['idnumber'=>$cadre['idnumber']]));
    comp_exige(count($frameworks)<=1,'Identifiant ambigu du cadre.');
    $fid=0;
    $observed=[];
    if ($frameworks) {
        comp_exige($sid>0,'Cadre préexistant sans son échelle attendue.');
        $framework=$frameworks[0];
        $fid=(int)$framework->id;
        comp_assert_framework($framework,$cadre,$sid);
        $existing=$DB->get_records('competency',['competencyframeworkid'=>$fid], 'id ASC');
        $byidnumber=[];
        foreach($existing as $e){
            comp_exige(!isset($byidnumber[$e->idnumber]),'Identifiant de compétence dupliqué.');
            $byidnumber[$e->idnumber]=$e;
        }
        comp_exige(count($byidnumber)===count($nodes),
            'Le cadre préexistant ne contient pas exactement la hiérarchie du lot ; aucune modification.');
        foreach ($nodes as $node) {
            $id=$node['idnumber'];
            comp_exige(isset($byidnumber[$id]), 'Nœud préexistant manquant : '.$id);
            $row=$byidnumber[$id];
            $parentid=$node['parent']===null?0:$observed[$node['parent']];
            comp_assert_node($row,$node,$fid,$parentid);
            $observed[$id]=(int)$row->id;
        }
    }
    return ['scale_id'=>$sid,'framework_id'=>$fid,'created_nodes'=>0,'nodes_existing'=>$observed,
        'nodes_to_create'=>count($nodes)-count($observed),'scale_to_create'=>$sid===0,'framework_to_create'=>$fid===0];
}
/**
 * À appeler dans la transaction déléguée du pilote.
 * Relecture finale avant que le pilote autorise le commit.
 */
function comp_apply(array $cadre,array $nodes,array $plan): array {
    global $DB,$USER;
    comp_exige($DB->is_transaction_started(),'Une transaction Moodle est nécessaire.');
    comp_exige(comp_plan($cadre,$nodes)===$plan,'Le plan du cadre ou de l’échelle a changé.');
    $sid=$plan['scale_id'];
    $fid=$plan['framework_id'];
    $createdScale=0;
    $createdFramework=0;
    $createdNodes=0;
    $nodeids=$plan['nodes_existing'];
    if ($plan['scale_to_create']) {
        $scale=new \grade_scale();
        $scale->courseid=0;
        $scale->userid=(int)$USER->id;
        $scale->name=$cadre['scale_name'];
        $scale->scale=implode(',',$cadre['scale_values']);
        $scale->description=comp_description(comp_scale_description());
        $scale->descriptionformat=(int)FORMAT_HTML;
        $sid=(int)$scale->insert('manual');
        comp_exige($sid>0, 'Création native de l’échelle échouée.');
        comp_assert_scale($DB->get_record('scale',['id'=>$sid],'*',MUST_EXIST),$cadre);
        $createdScale=1;
    }
    if ($plan['framework_to_create']) {
        $record=(object)[
            'idnumber'=>$cadre['idnumber'],
            'shortname'=>comp_title($cadre['shortname']),
            'description'=>comp_description($cadre['description']),
            'descriptionformat'=>(int)FORMAT_HTML,
            'contextid'=>(int)\context_system::instance()->id,
            'visible'=>0,
            'scaleid'=>$sid,
            'scaleconfiguration'=>comp_scale_configuration($sid,$cadre['scale_values']),
            'taxonomies'=>comp_taxonomies()
        ];
        $framework=\core_competency\api::create_framework($record);
        $fid=(int)$framework->get('id');
        comp_exige($fid>0, 'Création native du cadre échouée.');
        comp_assert_framework($DB->get_record('competency_framework',['id'=>$fid],'*',MUST_EXIST),$cadre,$sid);
        $createdFramework=1;
        foreach ($nodes as $node) {
            $id=$node['idnumber'];
            $pid=$node['parent']===null?0:$nodeids[$node['parent']];
            $record=(object)[
                'competencyframeworkid'=>$fid,
                'idnumber'=>$id,'shortname'=>comp_title($node['shortname']),
                'description'=>comp_description($node['description']),
                'descriptionformat'=>(int)FORMAT_HTML,'parentid'=>$pid,
                'ruleoutcome'=>\core_competency\competency::OUTCOME_NONE
            ];
            $comp=\core_competency\api::create_competency($record);
            $nodeid=(int)$comp->get('id');
            comp_exige($nodeid>0, 'Création native du nœud échouée : '.$id);
            comp_assert_node($DB->get_record('competency',['id'=>$nodeid],'*',MUST_EXIST),$node,$fid,$pid);
            $nodeids[$id]=$nodeid;
            $createdNodes++;
        }
    }
    $after=comp_plan($cadre,$nodes);
    comp_exige($after['scale_id']===$sid && $after['framework_id']===$fid
        && $after['nodes_to_create']===0 && $after['nodes_existing']===$nodeids,
        'Relecture finale du cadre ou de sa hiérarchie incohérente.');
    return ['scale_id'=>$sid,'framework_id'=>$fid,'node_ids'=>$nodeids,
        'created_nodes'=>$createdNodes,'created_scale'=>$createdScale,'created_framework'=>$createdFramework];
}
