<?php
// Vérification complémentaire des médias du seul fonds UCKK, sans import.
define('CLI_SCRIPT', true);
class UckkQcException extends RuntimeException {}
function uq_out(array $r, int $code=0): void {
    echo json_encode($r, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES |
        JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR), PHP_EOL;
    exit($code);
}
function uq_json(string $path): array {
    if (!is_readable($path)) throw new UckkQcException('Fichier de référence absent');
    $v=json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($v)) throw new UckkQcException('JSON de référence invalide');
    return $v;
}
function uq_hash(string $path, string $expected): void {
    if (!is_readable($path) || hash_file('sha256',$path) !== $expected) {
        throw new UckkQcException('Empreinte d’une référence différente du lot qualifié');
    }
}
function uq_fields($DB,string $table,array $required,array $optional=[]): string {
    $cols=$DB->get_columns($table);
    foreach ($required as $c) {
        if (!isset($cols[$c])) {
            throw new UckkQcException('Colonne obligatoire absente ; ne pas interpréter un résultat partiel');
        }
    }
    return implode(',',array_merge($required,array_values(array_filter($optional,fn($c)=>isset($cols[$c])))));
}
function uq_enum($value,array $accepted): string {
    if ($value===null || $value==='') return 'non_renseigne';
    return in_array($value,$accepted,true) ? $value : 'autre';
}
function uq_inc(array &$stats,string $k): void {
    $stats[$k]=($stats[$k] ?? 0)+1;
}
function uq_scan($value, array $hist, array $rc, array &$hit, int $depth=0): void {
    if ($depth>40) return;
    if (is_array($value)) {
        foreach ($value as $v) uq_scan($v,$hist,$rc,$hit,$depth+1);
    } elseif (is_string($value)) {
        $v=trim($value);
        if (isset($hist[$v])) {
            foreach ($hist[$v] as $k=>$_) $hit['historique'][$k]=true;
        }
        if (isset($rc[$v])) $hit['rc'][$v]=true;
    }
}
function uq_metadata($value,array $hist,array $rc,array &$hit,array &$stats): void {
    if ($value===null || $value==='') {
        uq_inc($stats,'vide_ou_absent'); return;
    }
    if (!is_string($value) || strlen($value)>1048576) {
        uq_inc($stats,'non_inspecte'); return;
    }
    try {
        $decoded=json_decode($value,true,50,JSON_THROW_ON_ERROR);
        uq_inc($stats,'json_examine');
        uq_scan($decoded,$hist,$rc,$hit);
    } catch (JsonException $e) {
        uq_inc($stats,'non_json_ou_profondeur_excessive');
    }
}
function uq_hits(): array { return ['historique'=>[], 'rc'=>[]]; }
$r=[
    'mode'=>'Qualification des médias locaux en lecture seule',
    'succes'=>false,'phase'=>'Vérification éditoriale',
    'avertissements'=>[],
    'decision'=>'Aucune création, modification, visibilité ou import.'
];
try {
    if ($argc!==4) throw new UckkQcException('Quatre arguments CLI requis');
    [$script,$root,$inventory,$production]=$argv;
    $ds=DIRECTORY_SEPARATOR;
    $reg=$inventory.$ds.'uckk_play_reference_registry.json';
    uq_hash($reg,'5d4af4fb618ccd02ee2f683fbfdf93e96c79c854f8010329c3b8c1982fb2d7bc');
    $h=uq_json($reg);
    $hist=[];
    foreach ($h['references'] as $v) {
        $id=$v['id'];
        if (!is_string($id)||!preg_match('/^[A-Za-z0-9_.:-]{1,160}$/D',$id)) throw new UckkQcException('Identifiant historique inattendu');
        $hist[$id][$id]=true;
        $hist[trim($v['url'])][$id]=true;
    }
    if (count($h['references'])!==129) throw new UckkQcException('Nombre historique inattendu');
    $manifestpath=$production.$ds.'MANIFESTE_MEDIATHEQUE_V3.json';
    uq_hash($manifestpath,'21d93749ed8d95c99ac6d5b1f72a38b5977abb79acb8de0c3afb67327bc1d79c');
    $man=uq_json($manifestpath);
    $hashes=[];
    foreach ($man['fichiers'] as $entry) $hashes[$entry['fichier']]=$entry['sha256'];
    $catpath=$production.$ds.'ressources_canoniques.json';
    uq_hash($catpath,$hashes['ressources_canoniques.json']);
    $cat=uq_json($catpath);
    $rc=[]; $rcSha1=[]; $rcSha256=[];
    foreach ($cat['ressources'] as $v) {
        $id=$v['id']; $file=$v['fichier'];
        if (!is_string($id)||!preg_match('/^RC-(TC|SOC|ARC)-\d{3}$/D',$id) ||
            !preg_match('~^fiches/(TC|SOC|ARC)/RC-(TC|SOC|ARC)-\d{3}\.md$~D',$file) ||
            basename($file)!==$id.'.md' || !isset($hashes[$file]) || isset($rc[$id])) {
            throw new UckkQcException('Identité RC inattendue');
        }
        $p=$production.$ds.str_replace('/',$ds,$file);
        uq_hash($p,$hashes[$file]);
        $rc[$id]=true;
        $rcSha1[sha1_file($p)][$id]=filesize($p);
        $rcSha256[$hashes[$file]][$id]=filesize($p);
    }
    if (count($rc)!==102) throw new UckkQcException('Nombre RC inattendu');
    $r['edition']=['references_historiques_verifiees'=>129,'fiches_rc_verifiees'=>102];
    $r['phase']='Moodle local';
    if (!is_readable($root.$ds.'config.php')) throw new UckkQcException('Configuration Moodle absente');
    require_once($root.$ds.'config.php');
    global $DB;
    // Vérifier le fonds primaire, ne pas lire les métadonnées des fonds spécialisés.
    $site=$DB->get_records('uckkarchive_library_site',
        ['sitekey'=>'uckk','role'=>'primary','status'=>'active'],'id ASC','id,libraryid');
    if (count($site)!==1 || (int)reset($site)->libraryid!==1) {
        throw new UckkQcException('Le fonds primaire UCKK local ne correspond plus à la valeur vérifiée');
    }
    $library=$DB->get_records('uckkarchive_library',['id'=>1,'slug'=>'uckk','status'=>'active'],'id ASC','id');
    if (count($library)!==1) throw new UckkQcException('Fonds UCKK non confirmé');

    $mf=uq_fields($DB,'uckkarchive_media',['id','libraryid','contextid','currentversionid'],
        ['mediatype','source','sourcetype','status','visibility','metadata']);
    $sf=uq_fields($DB,'uckkarchive_media_source',['id','mediaid'],['metadata','sourcetype']);
    $vf=uq_fields($DB,'uckkarchive_media_version',['id','mediaid','contextid','filearea','contenthash','filesize'],
        ['fileitemid','iscurrent','metadata']);
    $medias=$DB->get_records('uckkarchive_media',['libraryid'=>1],'id ASC',$mf);
    $ids=array_map('intval',array_keys($medias));
    if (count($ids)>5000) throw new UckkQcException('Périmètre trop vaste pour ce diagnostic');
    $sources=$ids ? $DB->get_records_list('uckkarchive_media_source','mediaid',$ids,'id ASC',$sf) : [];
    $versions=$ids ? $DB->get_records_list('uckkarchive_media_version','mediaid',$ids,'id ASC',$vf) : [];
    $r['moodle']=['fonds_id'=>1,'medias'=>count($medias),'sources'=>count($sources),'versions'=>count($versions)];
    if (count($medias)!==64 || count($sources)!==64) {
        $r['avertissements'][]='Le nombre actuel diffère du précédent diagnostic (64 médias, 64 sources). Le rapport décrit le nouvel état, sans autoriser d’action.';
    }
    $hits=[]; $stats=[]; $types=[]; $origines=[]; $statuts=[]; $visibilites=[];
    foreach ($medias as $m) {
        $mid=(int)$m->id;
        $hits[$mid]=uq_hits();
        uq_inc($types,uq_enum($m->mediatype??null,['document','pdf','video','audio','image','text','external','external_link','link','website','article','book','other']));
        uq_inc($origines,uq_enum($m->source??null,['uckk','external','internal','upload','file','local','reference','youtube','medium','github','spotify','soundcloud']));
        uq_inc($statuts,uq_enum($m->status??null,['draft','submitted','active','restricted','superseded','archived','deleted_soft']));
        uq_inc($visibilites,uq_enum($m->visibility??null,['private','user','group','course','cohort','program','institution','institutional','public','restricted','restricted_integrity','restricted_cultural','staff_only']));
        uq_metadata($m->metadata??null,$hist,$rc,$hits[$mid],$stats);
    }
    foreach ($sources as $s) {
        if (isset($hits[(int)$s->mediaid])) {
            uq_metadata($s->metadata??null,$hist,$rc,$hits[(int)$s->mediaid],$stats);
        }
    }
    $versionsById=[];
    foreach ($versions as $v) {
        $mid=(int)$v->mediaid;
        if (isset($hits[$mid])) {
            $versionsById[(int)$v->id]=$v;
            uq_metadata($v->metadata??null,$hist,$rc,$hits[$mid],$stats);
        }
    }
    $r['phase']='Examen des versions et fichiers originaux';
    $fs=get_file_storage();
    $fileStats=[
        'medias_version_courante_reconnue'=>0,'medias_sans_version_courante_reconnue'=>0,
        'medias_zone_originale_examinee'=>0,'medias_zone_non_examinee'=>0,
        'medias_avec_fichier_original'=>0,'medias_sans_fichier_dans_zone_examinee'=>0,
        'medias_erreur_lecture_zone'=>0,'fichiers_originaux_observes'=>0
    ];
    $versionClues=[]; $fileClues=[]; $mime=[];
    foreach ($medias as $m) {
        $mid=(int)$m->id;
        $vid=(int)($m->currentversionid??0);
        $v=$versionsById[$vid]??null;
        if (!$v || (int)$v->mediaid!==$mid) {
            $fileStats['medias_sans_version_courante_reconnue']++;
            $fileStats['medias_zone_non_examinee']++;
            continue;
        }
        $fileStats['medias_version_courante_reconnue']++;
        // Empreinte déclarée dans la version, distincte du File API.
        $vh=strtolower((string)($v->contenthash??''));
        $expected=$rcSha1[$vh]??$rcSha256[$vh]??[];
        foreach ($expected as $id=>$size) {
            if ((int)$v->filesize===$size) $versionClues[$mid][$id]=true;
        }
        $context=(int)($v->contextid??0);
        if ($context<=0) $context=(int)$m->contextid;
        // Contrat d'import historique : media_original associé à l'id de version.
        // Si le schéma fournit un fileitemid positif, le respecter.
        $item=(int)($v->fileitemid??0);
        if ($item<=0) $item=$vid;
        if ($context<=0 || $item<=0 || $v->filearea!=='media_original') {
            $fileStats['medias_zone_non_examinee']++;
            continue;
        }
        try {
            $files=$fs->get_area_files($context,'mod_uckkarchive','media_original',$item,'id ASC',false);
            $fileStats['medias_zone_originale_examinee']++;
            if ($files) {
                $fileStats['medias_avec_fichier_original']++;
            } else {
                $fileStats['medias_sans_fichier_dans_zone_examinee']++;
            }
            foreach ($files as $file) {
                // Métadonnées File API seulement, aucune lecture des octets.
                if ($file->is_directory()) continue;
                $fileStats['fichiers_originaux_observes']++;
                $mt=(string)$file->get_mimetype();
                $kind=uq_enum($mt,['application/pdf','text/markdown','text/plain','text/html',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document']);
                if ($kind==='autre') {
                    foreach (['audio/','video/','image/'] as $prefix) {
                        if (str_starts_with($mt,$prefix)) $kind=rtrim($prefix,'/').'/autre';
                    }
                }
                uq_inc($mime,$kind);
                $sha=strtolower((string)$file->get_contenthash());
                foreach ($rcSha1[$sha]??[] as $id=>$size) {
                    if ((int)$file->get_filesize()===$size) $fileClues[$mid][$id]=true;
                }
            }
        } catch (Throwable $f) {
            $fileStats['medias_erreur_lecture_zone']++;
        }
    }
    $metadataHistorical=[]; $metadataRC=[];
    foreach ($hits as $mid=>$hit) {
        if ($hit['historique']) $metadataHistorical[$mid]=array_keys($hit['historique']);
        if ($hit['rc']) $metadataRC[$mid]=array_keys($hit['rc']);
    }
    $r['moodle']['types_medias']=$types;
    $r['moodle']['origines_medias']=$origines;
    $r['moodle']['statuts_medias']=$statuts;
    $r['moodle']['visibilites_medias']=$visibilites;
    $r['controle_metadonnees']=$stats;
    $r['controle_fichiers']=$fileStats+['types_mime'=>$mime];
    $r['indices_historique_et_rc']=[
        'medias_avec_indice_historique_dans_metadonnees'=>count($metadataHistorical),
        'medias_avec_identifiant_rc_dans_metadonnees'=>count($metadataRC),
        'medias_avec_empreinte_version_rc'=>count($versionClues),
        'medias_avec_empreinte_file_api_rc'=>count($fileClues)
    ];
    $r['details']=[
        'indices_historiques_par_media'=>(object)$metadataHistorical,
        'indices_rc_par_media'=>(object)$metadataRC,
        'indices_version_rc_par_media'=>(object)array_map('array_keys',$versionClues),
        'indices_file_api_rc_par_media'=>(object)array_map('array_keys',$fileClues)
    ];
    $r['avertissements'][]='Indices de métadonnées : égalité de valeurs JSON seulement, sans lecture de texte libre ni présomption d’identité.';
    $r['avertissements'][]='Une empreinte SHA-1 File API avec même taille indique une correspondance de fichier possible, non une autorisation de réutilisation. Une zone vide ne prouve pas l’absence de fichier hors du modèle reconnu.';
    if ($fileStats['medias_zone_non_examinee']>0 || $fileStats['medias_erreur_lecture_zone']>0) {
        $r['avertissements'][]='Qualification des fichiers partielle : des zones originales restent non examinées ou en erreur.';
    }
    if (count($medias)!==(int)$DB->count_records('uckkarchive_media',['libraryid'=>1])) {
        $r['avertissements'][]='Le nombre de médias a changé pendant la lecture. Refaire le diagnostic avant décision.';
    }
    $r['phase']='Terminé';
    $r['succes']=true;
    uq_out($r);
} catch (Throwable $e) {
    $r['type_erreur']=get_class($e);
    if ($e instanceof UckkQcException) $r['controle_arrete']=$e->getMessage();
    $r['avertissements'][]='Qualification arrêtée. Aucun message Moodle brut ni valeur de métadonnée n’est affiché.';
    uq_out($r,2);
}
