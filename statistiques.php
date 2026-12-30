<?php
require '../includes/config.php'; header('Content-Type: application/json');
$q=['a'=>$_GET['annee']??'','AIRLINE_CODE'=>$_GET['compagnie']??'','ORIGIN'=>$_GET['aeroport']??''];
$g=[];
foreach (lire_stats() as $l) {
  foreach ($q as $k=>$v) if ($v!=='' && $l[$k]!==$v) continue 2;
  $cles=[[$l['dim'],$l['v']]];
  if ($l['dim']==='mois') array_push($cles,['total',0],['compagnie',$l['AIRLINE_CODE']],['aeroport',$l['ORIGIN']]);
  foreach ($cles as [$d,$v]) { $g[$d][$v]??=['n'=>0,'r'=>0,'s'=>0,'m'=>0]; foreach(['n','r','s','m'] as $c) $g[$d][$v][$c]+=$l[$c]; }
}
echo json_encode($g ?: new stdClass);
