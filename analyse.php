<?php $titre='Analyse des données'; require __DIR__.'/includes/header.php'; $s=lire_stats(); ?>
<p>Jeu de test (octobre 2022 à août 2023). L’aéroport correspond au départ.</p>
<form id="filtres" class="row g-2 mb-3">
<?php foreach(['annee'=>['Toutes les années','a'],'compagnie'=>['Toutes les compagnies','AIRLINE_CODE'],'aeroport'=>['Tous les aéroports','ORIGIN']] as $id=>[$t,$k]): ?>
<div class="col-md-3"><select name="<?= $id ?>" class="form-select" aria-label="<?= $t ?>"><option value=""><?= $t ?></option><?php foreach(uniques($s,$k) as $o) echo "<option>$o</option>"; ?></select></div>
<?php endforeach ?><div class="col-md-3"><button type="reset" class="btn btn-principal">Réinitialiser</button></div></form>
<div id="vide" class="alert alert-info d-none">Aucune donnée pour ces filtres.</div>
<div id="tableau">
<div class="row g-3 mb-3"><?php foreach(['total'=>'Vols','taux'=>'Taux de retard','moyen'=>'Retard moyen (avances incluses)'] as $i=>$t) echo "<div class='col-md-4'><div class='carte'><div class='chiffre' id='$i'></div>$t</div></div>"; ?></div>
<div class="row g-3"><?php foreach(['mois'=>'Taux de retard par mois (%)','jour'=>'Par jour de la semaine (%)','heure'=>'Par heure de départ (%)','compagnie'=>'Par compagnie (%)','aeroport'=>'10 aéroports les plus fréquentés (%)','dist'=>'Distance (miles) et retard moyen (min)'] as $i=>$t) echo "<div class='col-xl-6'><div class='carte'><h2 class='h6'>$t</h2><div class='graphe'><canvas id='g_$i'></canvas></div></div></div>"; ?>
<div class="col-12"><div class="carte"><h2 class="h6">Causes de retard</h2>Données non fournies : les colonnes BTS des causes sont absentes du fichier reçu.</div></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script><script src="assets/js/charts.js"></script>
<?php require __DIR__.'/includes/footer.php';
