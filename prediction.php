<?php
session_start(); require '../includes/config.php'; header('Content-Type: application/json');
function stop(int $c,string $m){ http_response_code($c); echo json_encode(['erreur'=>$m]); exit; }
if ($_SERVER['REQUEST_METHOD']!=='POST' || !hash_equals($_SESSION['csrf']??'', (string)($_POST['csrf']??'')) || empty($_SESSION['csrf'])) stop(403,'Session expirée, rechargez la page.');
// Validation côté serveur
$d=[];
foreach (['compagnie'=>'/^[A-Z0-9]{2}$/','origine'=>'/^[A-Z]{3}$/','destination'=>'/^[A-Z]{3}$/','date'=>'/^\d{4}-\d{2}-\d{2}$/','depart'=>'/^([01]\d|2[0-3]):[0-5]\d$/','arrivee'=>'/^([01]\d|2[0-3]):[0-5]\d$/'] as $k=>$re) {
  $v=$_POST[$k]??''; if (!is_string($v)||!preg_match($re,$v)) stop(422,"Champ invalide : $k"); $d[$k]=$v;
}
$d['distance']=(float)($_POST['distance']??0);
if ($d['origine']===$d['destination']) stop(422,'Les deux aéroports doivent être différents.');
if (DEMO_MODE) $r=['probability_delay'=>0.78,'predicted_delay'=>32];   // SIMULATION
else {
  $c=curl_init(API_URL);
  curl_setopt_array($c,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>json_encode($d),CURLOPT_HTTPHEADER=>['Content-Type: application/json'],CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>10]);
  $rep=curl_exec($c); $r=json_decode((string)$rep,true);
  if (curl_getinfo($c,CURLINFO_HTTP_CODE)!==200 || !isset($r['probability_delay'],$r['predicted_delay'])) stop(502, $r['erreur'] ?? 'L’API Python est indisponible : lancez api_python/lancer_api.bat.');
}
$p=$r['probability_delay'];
$r['niveau']=$p<RISK_LOW?'faible':($p<RISK_HIGH?'moyen':'eleve');
$r['classification']=['faible'=>'À l’heure / risque faible','moyen'=>'Retard faible','eleve'=>'Retard important'][$r['niveau']];
$r['simulation']=DEMO_MODE;
echo json_encode($r);
