<?php $titre='Accueil'; require __DIR__.'/includes/header.php';
$s=array_filter(lire_stats(),fn($r)=>$r['dim']==='mois');
$n=array_sum(array_column($s,'n')); ?>
<p class="lead">Estimer le risque et la durée du retard d’un vol à partir de l’historique BTS.</p>
<p>Les retards aériens perturbent passagers et compagnies. La <b>classification</b> prédit si un vol arrivera avec plus de 15 minutes de retard ; la <b>régression</b> estime ce retard en minutes.</p>
<div class="row g-3 mb-3">
<?php foreach (['Vols au total (à confirmer)'=>'≈ 3 M','Vols du jeu de test'=>number_format($n,0,',',' '),'Taux de retard (test)'=>number_format(100*array_sum(array_column($s,'r'))/$n,1,',',' ').' %','Compagnies (test)'=>count(uniques($s,'AIRLINE_CODE'))] as $k=>$v): ?>
<div class="col-6 col-xl-3"><div class="carte"><div class="chiffre"><?= $v ?></div><?= $k ?></div></div>
<?php endforeach ?></div>
<div class="carte mb-3"><h2 class="h5">Fonctionnement</h2><p class="mb-0">Données BTS → Prétraitement → Machine Learning → Prédiction → Résultats</p></div>
<div class="row g-3"><div class="col-md-6"><div class="carte"><h2 class="h5">Équipe</h2><?= implode('<br>',EQUIPE) ?><p class="mt-2 mb-0">Encadrant : <?= ENCADRANT ?></p></div></div>
<div class="col-md-6"><div class="carte"><h2 class="h5">Jeu de données</h2>Bureau of Transportation Statistics. Jeu de test fourni : octobre 2022 à août 2023.</div></div></div>
<?php require __DIR__.'/includes/footer.php';
