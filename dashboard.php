<?php $titre='Flight Prediction Dashboard'; $soustitre='Monitor flight performance and predict potential delays using Machine Learning.';
require __DIR__.'/includes/header.php';
$d=json_decode(file_get_contents(__DIR__.'/data/dashboard.json'),true);
$t=array_sum($d['total']); $r=array_sum($d['retard']); $n=fn($x)=>number_format($x,0,',',' ');
$ok=array_map(fn($a,$b)=>$a-$b,$d['total'],$d['retard']); $L=count($ok)-1;
$evo=fn($s)=>sprintf('%+.1f %% sur un mois',100*($s[$L]/$s[$L-1]-1)); ?>
<p class="gris small">Indicateurs réels du jeu de test (octobre 2022 à août 2023).</p>
<div class="row g-3 mb-3">
<?php foreach([['plane','Total Flights Analysed',$n($t),$evo($d['total']),$d['total']],['circle-check','On-Time Flights',$n($t-$r),$evo($ok),$ok],['clock','Delayed Flights',$n($r),$evo($d['retard']),$d['retard']],['bullseye','Prediction Accuracy','59,8 %','Arbre de décision, sur le test',null]] as [$i,$nom,$val,$e,$serie]): ?>
<div class="col-sm-6 col-xl-3"><div class="carte"><span class="pastille"><i class="fa-solid fa-<?= $i ?>"></i></span><div class="chiffre mt-2"><?= $val ?></div><div><?= $nom ?></div><div class="gris small"><?= $e ?></div>
<div class="mini"><?php if($serie) echo "<canvas class='tendance' data-s='".json_encode($serie)."'></canvas>"; ?></div></div></div>
<?php endforeach ?></div>
<div class="row g-3 mb-3"><div class="col-xl-6"><div class="carte"><h2 class="h5">Delay Trend</h2><div class="graphe" style="height:360px"><canvas id="evolution"></canvas></div></div></div>
<div class="col-xl-6"><?php require __DIR__.'/includes/form.php'; ?></div></div>
<div class="mb-3"><?php require __DIR__.'/includes/flights.php'; ?></div>
<div class="row g-3">
<?php foreach(['Most Delayed Airlines'=>$d['compagnies'],'Most Affected Airports'=>$d['aeroports']] as $nom=>$liste): ?>
<div class="col-md-6 col-xl-3"><div class="carte"><h2 class="h6">
<?= $nom ?></h2><?php foreach($liste as $k=>$v) echo "<div class='d-flex justify-content-between small mt-2'><span>$k</span><b>$v %</b></div><div class='progress' style='height:5px'><div class='progress-bar' style='width:$v%;background:var(--turquoise)'></div></div>"; ?><div class="gris small mt-2">Min. 1 000 vols</div></div></div>
<?php endforeach ?>
<div class="col-md-6 col-xl-3"><div class="carte"><h2 class="h6">Average Delay Duration</h2><div class="chiffre"><?= number_format($d['moyen'],1,',',' ') ?> min</div><div class="gris small">Vols en retard de plus de 15 min</div></div></div>
<div class="col-md-6 col-xl-3"><div class="carte"><h2 class="h6">Delay Distribution</h2><div class="graphe" style="height:220px"><canvas id="repartition"></canvas></div></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>const D = <?= json_encode($d) ?>;</script><script src="assets/js/dashboard.js"></script>
<?php require __DIR__.'/includes/footer.php';
